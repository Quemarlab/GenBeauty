<?php

namespace Tests\Feature;

use App\Models\{Booking, Location, Package, Page, Subscriber, User};
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialUser;
use Tests\TestCase;

class AccountsAndPrivacyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Mail::fake();
    }

    private function registerPayload(array $over = []): array
    {
        return array_merge(['name' => 'Aline Uwase', 'email' => 'aline@example.com', 'phone' => '+250788000000', 'password' => 'Str0ngPassw0rd', 'password_confirmation' => 'Str0ngPassw0rd', 'consent' => 1], $over);
    }

    private function bookAsGuest(string $email): Booking
    {
        $this->postJson('/book', ['mode' => 'studio', 'location_id' => Location::first()->id, 'pricing_type' => 'package', 'package_id' => Package::first()->id,
            'kind' => 'booking', 'consent' => true, 'customer_name' => 'Aline', 'customer_email' => $email, 'customer_phone' => '+250788000000', 'event_date' => now()->addDays(4)->toDateString()])->assertOk();

        return Booking::latest('id')->firstOrFail();
    }

    /* ------------------------------------------------ pages */
    public function test_auth_pages_render_and_use_bare_layout(): void
    {
        foreach (['/login', '/register', '/forgot-password'] as $p) {
            $this->get($p)->assertOk()->assertSee('Powered by Devs Team of', false)->assertSee('https://spota.rw', false)->assertDontSee('id="site-header"', false);
        }
        $this->get('/account')->assertRedirect('/login');
    }

    public function test_spota_credit_is_in_site_footer_and_errors(): void
    {
        $this->get('/')->assertSee('Powered by Devs Team of', false)->assertSee('spota.rw', false);
        $this->get('/does-not-exist')->assertNotFound()->assertSee('Powered by Devs Team of', false);
    }

    /* ------------------------------------------------ registration & login */
    public function test_register_requires_consent_and_strong_password(): void
    {
        $this->postJson('/register', $this->registerPayload(['consent' => null]))->assertStatus(422)->assertJsonValidationErrors('consent');
        $this->postJson('/register', $this->registerPayload(['password' => 'short', 'password_confirmation' => 'short']))->assertStatus(422)->assertJsonValidationErrors('password');
        $this->postJson('/register', $this->registerPayload(['password' => 'alllowercaseletters', 'password_confirmation' => 'alllowercaseletters']))->assertStatus(422);
        $this->assertSame(0, User::where('email', 'aline@example.com')->count());
    }

    public function test_register_creates_account_logs_in_and_sends_verification(): void
    {
        $this->postJson('/register', $this->registerPayload())->assertOk()->assertJsonPath('redirect', route('account'));
        $u = User::where('email', 'aline@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($u);
        $this->assertNotNull($u->consent_at);
        $this->assertNotSame('Str0ngPassw0rd', $u->password);
        $this->assertFalse($u->isStaff());
        Mail::assertSent(\App\Mail\BrandedMail::class, fn ($m) => $m->hasTo('aline@example.com') && str_contains($m->subjectLine, 'verify'));
        $this->get('/account')->assertOk()->assertSee('Aline Uwase');
    }

    public function test_duplicate_email_and_honeypot(): void
    {
        $this->postJson('/register', $this->registerPayload())->assertOk();
        auth()->logout();
        $this->postJson('/register', $this->registerPayload())->assertStatus(422)->assertJsonValidationErrors('email');
        $this->postJson('/register', $this->registerPayload(['email' => 'bot@example.com', 'website' => 'x']));
        $this->assertSame(0, User::where('email', 'bot@example.com')->count());
    }

    public function test_login_logout_and_lockout(): void
    {
        User::factory()->create(['email' => 'client@example.com', 'password' => 'Str0ngPassw0rd']);
        $this->postJson('/login', ['email' => 'client@example.com', 'password' => 'wrong-one'])->assertStatus(422)->assertJsonValidationErrors('email');
        $this->postJson('/login', ['email' => 'client@example.com', 'password' => 'Str0ngPassw0rd'])->assertOk()->assertJsonPath('redirect', route('account'));
        $this->assertAuthenticated();
        $this->postJson('/logout')->assertOk();
        $this->assertGuest();

        for ($i = 0; $i < 5; $i++) { $this->postJson('/login', ['email' => 'lock@example.com', 'password' => 'nope']); }
        $this->postJson('/login', ['email' => 'lock@example.com', 'password' => 'nope'])->assertStatus(422)->assertJsonPath('errors.email.0', fn ($m) => str_contains($m, 'Too many'));
    }

    public function test_staff_login_goes_to_admin(): void
    {
        $manager = User::factory()->create(['email' => 'boss@example.com', 'password' => 'Str0ngPassw0rd']);
        $manager->assignRole('manager');
        $this->postJson('/login', ['email' => 'boss@example.com', 'password' => 'Str0ngPassw0rd'])->assertOk()->assertJsonPath('redirect', url('/admin'));
    }

    /* ------------------------------------------------ password reset */
    public function test_forgot_password_never_reveals_whether_an_account_exists(): void
    {
        User::factory()->create(['email' => 'real@example.com']);
        $a = $this->postJson('/forgot-password', ['email' => 'real@example.com'])->assertOk()->json('message');
        $b = $this->postJson('/forgot-password', ['email' => 'ghost@example.com'])->assertOk()->json('message');
        $this->assertSame($a, $b);
        Mail::assertSent(\App\Mail\BrandedMail::class, fn ($m) => $m->hasTo('real@example.com') && str_contains($m->subjectLine, 'Reset'));
    }

    public function test_password_can_be_reset_with_a_valid_token(): void
    {
        $u = User::factory()->create(['email' => 'r@example.com', 'email_verified_at' => null]);
        $token = app('auth.password.broker')->createToken($u);
        $this->postJson('/reset-password', ['token' => $token, 'email' => 'r@example.com', 'password' => 'Br4ndNewPassword', 'password_confirmation' => 'Br4ndNewPassword'])->assertOk();
        $this->assertTrue(\Hash::check('Br4ndNewPassword', $u->fresh()->password));
        $this->assertNotNull($u->fresh()->email_verified_at);
        $this->postJson('/reset-password', ['token' => 'bad', 'email' => 'r@example.com', 'password' => 'Br4ndNewPassword', 'password_confirmation' => 'Br4ndNewPassword'])->assertStatus(422);
    }

    /* ------------------------------------------------ guest bookings only claimed by VERIFIED emails */
    public function test_guest_bookings_are_not_claimed_until_email_is_verified(): void
    {
        $this->bookAsGuest('victim@example.com');

        $this->postJson('/register', $this->registerPayload(['email' => 'victim@example.com']))->assertOk();
        $u = User::where('email', 'victim@example.com')->first();
        $this->assertSame(0, $u->bookings()->count());                      // attacker registering with someone else's email sees nothing

        $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $u->id, 'hash' => sha1($u->email)]);
        $this->actingAs($u)->get($url)->assertRedirect(route('account'));
        $this->assertSame(1, $u->fresh()->bookings()->count());             // after proving the inbox, the booking appears
    }

    public function test_logged_in_booking_is_linked_to_the_account(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u);
        $b = $this->bookAsGuest($u->email);
        $this->assertSame($u->id, $b->user_id);
        $this->get('/account')->assertOk()->assertSee($b->reference);
    }

    /* ------------------------------------------------ Google */
    public function test_google_button_is_always_visible_on_login_and_register(): void
    {
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);
        foreach (['/login' => 'Continue with Google', '/register' => 'Sign up with Google'] as $url => $label) {
            $html = $this->get($url)->assertOk()->assertSee($label)->getContent();
            $this->assertLessThan(strpos($html, 'type="email"'), strpos($html, $label));   // Google comes BEFORE the email form
        }
        // not configured → friendly "coming soon" instead of a dead link or an error page
        $this->get('/login')->assertSee('being set up', false);
        $this->get('/auth/google')->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->get('/auth/google/callback')->assertRedirect(route('login'));
    }

    public function test_configured_google_button_links_to_google(): void
    {
        config(['services.google.client_id' => 'id.apps.googleusercontent.com', 'services.google.client_secret' => 'secret']);
        $this->get('/login')->assertSee(route('auth.google'), false)->assertDontSee('being set up', false);
        $this->get('/auth/google')->assertRedirectContains('accounts.google.com');
    }

    public function test_manager_can_switch_google_on_from_admin_and_secret_is_stored_encrypted(): void
    {
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);
        $this->assertFalse(\App\Http\Controllers\SocialController::enabled());

        $manager = User::factory()->create();
        $manager->assignRole('manager');
        $this->actingAs($manager);
        \Livewire\Livewire::test(\App\Filament\Pages\SiteSettings::class)
            ->fillForm(['google_client_id' => '123-abc.apps.googleusercontent.com', 'google_client_secret' => 'GOCSPX-supersecret'])
            ->call('save')->assertHasNoFormErrors();

        $stored = \App\Models\Setting::where('key', 'auth.google_client_secret')->value('value');
        $this->assertStringNotContainsString('GOCSPX', (string) $stored);                       // not readable in the database
        $this->assertTrue(\App\Http\Controllers\SocialController::enabled());
        $this->assertSame('GOCSPX-supersecret', \App\Http\Controllers\SocialController::credentials()['client_secret']);

        auth()->logout();
        $this->get('/login')->assertDontSee('being set up', false)->assertSee(route('auth.google'), false);

        // saving again with a blank secret keeps the existing one
        $this->actingAs($manager);
        \Livewire\Livewire::test(\App\Filament\Pages\SiteSettings::class)->fillForm(['google_client_secret' => ''])->call('save');
        $this->assertSame('GOCSPX-supersecret', \App\Http\Controllers\SocialController::credentials()['client_secret']);
    }

    public function test_editors_cannot_open_the_sign_in_settings(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole('editor');
        $this->actingAs($editor)->get('/admin/site-settings')->assertForbidden();
    }

    private function fakeGoogle(array $over = []): void
    {
        $g = (new SocialUser)->setRaw([])->map(['id' => 'g-123', 'name' => 'Grace T', 'email' => 'grace@gmail.com', 'avatar' => 'https://x/a.png']);
        $g->user = array_merge(['email_verified' => true], $over);
        Socialite::shouldReceive('driver->user')->andReturn($g);
    }

    public function test_google_sign_in_creates_verified_account(): void
    {
        config(['services.google.client_id' => 'id', 'services.google.client_secret' => 'secret']);
        $this->bookAsGuest('grace@gmail.com');
        $this->fakeGoogle();

        $this->get('/auth/google/callback')->assertRedirect(route('account'));
        $u = User::where('email', 'grace@gmail.com')->firstOrFail();
        $this->assertSame('g-123', $u->google_id);
        $this->assertNotNull($u->email_verified_at);
        $this->assertNull($u->password);
        $this->assertSame(1, $u->bookings()->count());                      // verified by Google → earlier guest booking claimed
        $this->assertAuthenticatedAs($u);
    }

    public function test_google_cannot_take_over_an_unverified_password_account(): void
    {
        config(['services.google.client_id' => 'id', 'services.google.client_secret' => 'secret']);
        $pre = User::factory()->create(['email' => 'grace@gmail.com', 'password' => 'AttackerKnows123', 'email_verified_at' => null]);
        $this->fakeGoogle();
        $this->get('/auth/google/callback');
        $this->assertNull($pre->fresh()->password);                         // attacker's password wiped
    }

    public function test_google_with_unverified_email_is_refused(): void
    {
        config(['services.google.client_id' => 'id', 'services.google.client_secret' => 'secret']);
        $this->fakeGoogle(['email_verified' => false]);
        $this->get('/auth/google/callback')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    /* ------------------------------------------------ privacy */
    public function test_privacy_and_terms_pages_exist_and_describe_collection(): void
    {
        $this->get('/privacy-policy')->assertOk()->assertSee('What we collect', false)->assertSee('Your rights', false)->assertSee('Law No. 058/2021', false)->assertSee('Cookie settings', false);
        $this->get('/terms')->assertOk()->assertSee('Prices and currency', false);
        $this->assertTrue(Page::where('slug', 'privacy-policy')->exists());
    }

    public function test_forms_refuse_to_store_data_without_consent_and_record_it_with_consent(): void
    {
        $this->postJson('/contact', ['name' => 'Jane', 'email' => 'jane@example.com', 'message' => 'Please call me about bridal.'])->assertStatus(422)->assertJsonValidationErrors('consent');
        $this->assertDatabaseCount('enquiries', 0);

        $this->postJson('/contact', ['name' => 'Jane', 'email' => 'jane@example.com', 'message' => 'Please call me about bridal.', 'consent' => 1])->assertOk();
        $e = \App\Models\Enquiry::first();
        $this->assertNotNull($e->consent_at);
        $this->assertSame(config('genbeauty.privacy_version'), $e->consent_version);

        $this->postJson('/book', ['mode' => 'studio', 'location_id' => Location::first()->id, 'pricing_type' => 'package', 'package_id' => Package::first()->id, 'kind' => 'booking',
            'customer_name' => 'A', 'customer_email' => 'a@example.com', 'customer_phone' => '+250788000000', 'event_date' => now()->addDay()->toDateString()])->assertStatus(422)->assertJsonValidationErrors('consent');

        $this->postJson('/subscribe', ['email' => 'News@Example.com'])->assertOk();
        $this->assertNotNull(Subscriber::first()->consent_at);
    }

    public function test_user_can_export_and_delete_their_data(): void
    {
        $u = User::factory()->create(['password' => 'Str0ngPassw0rd']);
        $this->actingAs($u);
        $b = $this->bookAsGuest($u->email);

        $export = $this->get('/account/export')->assertOk();
        $json = json_decode($export->streamedContent(), true);
        $this->assertSame($u->email, $json['account']['email']);
        $this->assertSame($b->reference, $json['bookings'][0]['reference']);
        $this->assertArrayNotHasKey('password', $json['account']);

        $this->postJson('/account/delete', ['confirm' => 'nope', 'password' => 'Str0ngPassw0rd'])->assertStatus(422);
        $this->postJson('/account/delete', ['confirm' => 'DELETE', 'password' => 'wrong'])->assertStatus(422);
        $this->postJson('/account/delete', ['confirm' => 'DELETE', 'password' => 'Str0ngPassw0rd'])->assertOk();
        $this->assertNull(User::find($u->id));
        $this->assertNull($b->fresh()->user_id);                             // booking kept for accounting, unlinked
        $this->assertGuest();
    }

    public function test_staff_cannot_self_delete_via_account(): void
    {
        $m = User::factory()->create(['password' => 'Str0ngPassw0rd']);
        $m->assignRole('manager');
        $this->actingAs($m)->postJson('/account/delete', ['confirm' => 'DELETE', 'password' => 'Str0ngPassw0rd'])->assertForbidden();
    }

    /* ------------------------------------------------ errors */
    public function test_branded_error_pages(): void
    {
        $this->get('/nope-nope')->assertNotFound()->assertSee('We can’t find that page', false)->assertSee('Back to home', false);

        config(['app.debug' => false]);
        \Route::get('/_boom', fn () => throw new \RuntimeException('kaboom'));
        $this->get('/_boom')->assertStatus(500)->assertSee('Something went wrong', false)->assertDontSee('kaboom');

        $this->get('/admin/users')->assertRedirect(); // guests bounce to login rather than leaking a 403 page
    }

    public function test_forbidden_page_is_branded(): void
    {
        $artist = User::factory()->create();
        $artist->assignRole('artist');
        $this->actingAs($artist)->get('/admin/users')->assertForbidden();
    }

    /* ------------------------------------------------ gallery filter */
    public function test_gallery_renders_every_photo_once_and_filter_url_still_works(): void
    {
        $all = $this->get('/gallery')->assertOk()->assertSee('x-data="gallery', false)->getContent();
        $bridal = $this->get('/gallery/bridal')->assertOk()->getContent();
        $this->assertSame(substr_count($all, 'x-show="matches('), substr_count($bridal, 'x-show="matches('));  // same photos, JS filters
        $this->get('/gallery/not-an-album')->assertNotFound();
    }
}
