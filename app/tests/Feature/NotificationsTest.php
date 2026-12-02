<?php

namespace Tests\Feature;

use App\Mail\BrandedMail;
use App\Models\{Booking, Location, Package, User};
use App\Services\Notices;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Mail::fake();
    }

    private function book(array $over = []): Booking
    {
        $this->postJson('/book', array_merge([
            'mode' => 'studio', 'location_id' => Location::first()->id, 'pricing_type' => 'package', 'package_id' => Package::first()->id,
            'kind' => 'booking', 'consent' => true, 'customer_name' => 'Aline Uwase', 'customer_email' => 'aline@example.com', 'customer_phone' => '+250788000000',
            'event_date' => now()->addDays(5)->toDateString(),
        ], $over))->assertOk();

        return Booking::latest('id')->firstOrFail();
    }

    public function test_new_booking_emails_customer_and_staff_and_rings_the_admin_bell(): void
    {
        $this->book();

        Mail::assertSent(BrandedMail::class, fn ($m) => $m->hasTo('aline@example.com') && str_contains($m->subjectLine, 'GB-'));
        Mail::assertSent(BrandedMail::class, fn ($m) => $m->hasTo('admin@genbeauty.test') && str_contains($m->subjectLine, 'New booking'));

        $admin = User::where('email', 'admin@genbeauty.test')->first();
        $this->assertSame(1, $admin->unreadNotifications()->count());            // queue is sync → delivered immediately, no worker needed
        $this->assertStringContainsString('New booking', $admin->unreadNotifications()->first()->data['title']);
    }

    public function test_alert_endpoint_reports_unread_count_for_staff_only(): void
    {
        $this->book();
        $admin = User::where('email', 'admin@genbeauty.test')->first();

        $this->getJson('/admin/alerts/count')->assertUnauthorized();
        $this->actingAs($admin)->getJson('/admin/alerts/count')->assertOk()->assertJsonPath('count', 1)->assertJsonPath('latest.title', fn ($t) => str_contains($t, 'New booking'));

        $customer = User::factory()->create();   // no staff role
        $this->actingAs($customer)->getJson('/admin/alerts/count')->assertForbidden();
    }

    public function test_status_change_and_payment_email_the_customer(): void
    {
        $b = $this->book();
        Mail::fake(); // ignore the creation emails

        $b->update(['status' => 'confirmed']);
        Mail::assertSent(BrandedMail::class, fn ($m) => $m->hasTo('aline@example.com') && str_contains($m->subjectLine, 'confirmed'));

        $b->payments()->create(['amount' => 50000, 'method' => 'cash', 'paid_at' => now()]);
        Mail::assertSent(BrandedMail::class, fn ($m) => $m->hasTo('aline@example.com') && str_contains($m->subjectLine, 'Payment receipt'));
    }

    public function test_enquiry_sends_auto_reply_and_alerts_staff(): void
    {
        $this->post('/contact', ['name' => 'Jane', 'email' => 'jane@example.com', 'message' => 'I would like to book bridal make-up please.', 'consent' => 1])->assertRedirect();
        Mail::assertSent(BrandedMail::class, fn ($m) => $m->hasTo('jane@example.com'));
        Mail::assertSent(BrandedMail::class, fn ($m) => $m->hasTo('admin@genbeauty.test') && str_contains($m->subjectLine, 'New enquiry'));
    }

    public function test_assignment_notifies_the_artist(): void
    {
        $b = $this->book();
        $artist = User::factory()->create();
        $artist->assignRole('artist');
        Notices::assigned($b, $artist);

        $this->assertSame(1, $artist->unreadNotifications()->count());
        Mail::assertSent(BrandedMail::class, fn ($m) => $m->hasTo($artist->email));
    }

    public function test_mail_failure_never_breaks_the_booking(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));
        $this->book();
        $this->assertSame(1, Booking::count());
    }
}
