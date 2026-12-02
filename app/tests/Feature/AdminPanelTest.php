<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('email', env('ADMIN_EMAIL', 'admin@genbeauty.test'))->firstOrFail();
    }

    public function test_guests_cannot_open_admin(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_users_without_role_are_forbidden(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_every_admin_screen_renders_for_admin(): void
    {
        $this->actingAs($this->admin());
        foreach (['', '/posts', '/posts/create', '/post-categories', '/services', '/services/create', '/pages', '/pages/create',
                  '/artists', '/albums', '/gallery-items', '/gallery-items/create', '/testimonials', '/enquiries', '/subscribers', '/site-settings'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/services', '/gallery', '/blog', '/about', '/contact', '/sitemap.xml', '/robots.txt', '/api/v1/settings'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_contact_form_stores_enquiry_and_blocks_bots(): void
    {
        $this->post('/contact', ['name' => 'Jane', 'email' => 'jane@example.com', 'message' => 'I would like to book bridal make-up.', 'consent' => 1])->assertRedirect('/contact');
        $this->assertDatabaseHas('enquiries', ['email' => 'jane@example.com']);

        $this->post('/contact', ['name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'spam spam spam spam', 'website' => 'http://spam', 'consent' => 1])->assertRedirect();
        $this->assertDatabaseMissing('enquiries', ['email' => 'bot@example.com']);
    }
}
