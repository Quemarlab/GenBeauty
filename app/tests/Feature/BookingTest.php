<?php

namespace Tests\Feature;

use App\Models\{Booking, Location, Package, PersonRole, ServiceLevel, User};
use App\Services\{Geo, PriceCalculator};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $role): User
    {
        $u = User::factory()->create();
        $u->assignRole($role);

        return $u;
    }

    private function payload(array $over = []): array
    {
        $pkg = Package::where('name', 'Bridal Signature')->first();

        return array_merge([
            'mode' => 'studio', 'location_id' => Location::first()->id, 'pricing_type' => 'package', 'package_id' => $pkg->id,
            'kind' => 'booking', 'consent' => true, 'customer_name' => 'Aline Uwase', 'customer_email' => 'aline@example.com', 'customer_phone' => '+250788000000',
            'event_date' => now()->addDays(10)->toDateString(),
        ], $over);
    }

    public function test_kigali_detection(): void
    {
        $geo = new Geo();
        $this->assertTrue($geo->inKigali(-1.9441, 30.0619));   // Kigali centre
        $this->assertTrue($geo->inKigali(-1.9536, 30.0927));   // Kimihurura
        $this->assertFalse($geo->inKigali(-2.6000, 29.7400));  // Huye
        $this->assertFalse($geo->inKigali(-1.5000, 29.6300));  // Musanze
        $this->assertFalse($geo->inRwanda(48.85, 2.35));       // Paris
    }

    public function test_custom_price_uses_level_role_multiplier_and_group_discount(): void
    {
        $adv = ServiceLevel::where('name', 'Advanced')->first();   // 45,000
        $bride = PersonRole::where('name', 'Bride')->first();      // ×2
        $guest = PersonRole::where('name', 'Guest')->first();      // ×1
        $people = [['role_id' => $bride->id, 'level_id' => $adv->id]];
        for ($i = 0; $i < 3; $i++) { $people[] = ['role_id' => $guest->id, 'level_id' => $adv->id]; }

        $q = app(PriceCalculator::class)->quote(['pricing_type' => 'custom', 'people' => $people, 'mode' => 'studio']);

        $this->assertSame(90000 + 3 * 45000, $q['subtotal']);       // 225,000
        $this->assertSame(5.0, $q['discount_percent']);             // 4 people → 5%
        $this->assertSame(11250, $q['discount']);
        $this->assertSame(225000 - 11250, $q['total']);
    }

    public function test_home_service_travel_fee_depends_on_kigali(): void
    {
        $base = ['pricing_type' => 'package', 'package_id' => Package::first()->id, 'mode' => 'home'];
        $in = app(PriceCalculator::class)->quote($base + ['lat' => -1.9441, 'lng' => 30.0619]);
        $out = app(PriceCalculator::class)->quote($base + ['lat' => -2.6000, 'lng' => 29.7400]);

        $this->assertTrue($in['in_kigali']);
        $this->assertSame(5000, $in['travel_fee']);
        $this->assertFalse($out['in_kigali']);
        $this->assertSame(25000, $out['travel_fee']);
        $this->assertSame($in['subtotal'] + 5000, $in['total']);
    }

    public function test_quote_endpoint_and_location_endpoint(): void
    {
        $this->postJson('/book/location', ['lat' => -1.9441, 'lng' => 30.0619])->assertOk()->assertJson(['in_kigali' => true, 'fee' => 5000]);
        $this->postJson('/book/location', ['lat' => 48.85, 'lng' => 2.35])->assertOk()->assertJson(['in_rwanda' => false]);
        $this->postJson('/book/quote', $this->payload())->assertOk()->assertJsonPath('total', 180000);
        $this->postJson('/book/quote', ['mode' => 'home', 'pricing_type' => 'package', 'package_id' => Package::first()->id])->assertStatus(422); // no pin
    }

    public function test_booking_is_priced_by_server_not_client(): void
    {
        $res = $this->postJson('/book', $this->payload(['total' => 1, 'subtotal' => 1, 'travel_fee' => 0]))->assertOk();
        $this->assertStringContainsString('/book/thanks/', $res->json('redirect'));

        $b = Booking::firstOrFail();
        $this->assertSame(180000, $b->total);                      // client-supplied "total: 1" ignored
        $this->assertMatchesRegularExpression('/^GB-[A-Z2-9]{6}$/', $b->reference);
        $this->assertSame('pending', $b->status);
        $this->assertSame('unpaid', $b->payment_status);
        $this->assertGreaterThan(0, (float) $b->usd_rate);
    }

    public function test_home_booking_records_kigali_flag_and_validates_input(): void
    {
        $this->postJson('/book', $this->payload(['mode' => 'home', 'location_id' => null, 'lat' => -1.9441, 'lng' => 30.0619, 'address' => 'Kacyiru']))->assertOk();
        $b = Booking::firstOrFail();
        $this->assertTrue($b->in_kigali);
        $this->assertSame(5000, $b->travel_fee);

        $this->postJson('/book', $this->payload(['event_date' => now()->subDay()->toDateString()]))->assertStatus(422)->assertJsonValidationErrors('event_date');
        $this->postJson('/book', $this->payload(['customer_email' => 'nope']))->assertStatus(422)->assertJsonValidationErrors('customer_email');
        $this->postJson('/book', $this->payload(['mode' => 'home', 'location_id' => null, 'lat' => 48.8, 'lng' => 2.3]))->assertStatus(422);
        $this->assertSame(1, Booking::count());
    }

    public function test_thanks_page_requires_signed_url_and_honeypot_blocks_bots(): void
    {
        $this->postJson('/book', $this->payload(['website' => 'http://spam.test']));
        $this->assertSame(0, Booking::count());

        $this->postJson('/book', $this->payload());
        $ref = Booking::firstOrFail()->reference;
        $this->get("/book/thanks/$ref")->assertForbidden();
        $this->get(URL::signedRoute('book.thanks', ['reference' => $ref]))->assertOk()->assertSee($ref);
    }

    public function test_payments_update_booking_balance(): void
    {
        $this->postJson('/book', $this->payload());
        $b = Booking::firstOrFail();
        $cashier = $this->user('accountant');

        $b->payments()->create(['amount' => 80000, 'method' => 'cash', 'received_by' => $cashier->id, 'paid_at' => now()]);
        $this->assertSame('partial', $b->fresh()->payment_status);
        $this->assertSame(100000, $b->fresh()->balance);

        $b->payments()->create(['amount' => 100000, 'method' => 'momo', 'received_by' => $cashier->id, 'paid_at' => now()]);
        $this->assertSame('paid', $b->fresh()->payment_status);
        $this->assertSame(0, $b->fresh()->balance);
    }

    public function test_role_access_to_admin_areas(): void
    {
        $this->postJson('/book', $this->payload());
        $b = Booking::firstOrFail();
        $artist = $this->user('artist');
        $other = $this->user('artist');
        $b->staff()->attach($artist->id);

        // artist: sees bookings but not management areas
        $this->actingAs($artist)->get('/admin/bookings')->assertOk()->assertSee($b->reference);
        $this->actingAs($artist)->get('/admin/users')->assertForbidden();
        $this->actingAs($artist)->get('/admin/locations')->assertForbidden();
        $this->actingAs($artist)->get('/admin/posts')->assertForbidden();
        // another artist can't see a booking not assigned to them
        $this->actingAs($other)->get('/admin/bookings')->assertOk()->assertDontSee($b->reference);
        $this->actingAs($other)->get("/admin/bookings/{$b->id}/edit")->assertNotFound();

        $cashier = $this->user('accountant');
        $this->actingAs($cashier)->get('/admin/bookings')->assertOk()->assertSee($b->reference);
        $this->actingAs($cashier)->get('/admin/users')->assertForbidden();
        $this->actingAs($cashier)->get('/admin/packages')->assertForbidden();

        $manager = $this->user('manager');
        foreach (['/bookings', "/bookings/{$b->id}/edit", '/locations', '/locations/create', '/packages', '/packages/create', '/service-levels', '/person-roles', '/users', '/users/create', '/site-settings'] as $p) {
            $this->actingAs($manager)->get('/admin'.$p)->assertOk();
        }
    }

    public function test_public_booking_pages_render(): void
    {
        foreach (['/book', '/locations', '/sitemap.xml'] as $p) {
            $this->get($p)->assertOk();
        }
        $this->get('/book')->assertSee('Bridal Signature', false)->assertSee('data-maps', false);
    }
}
