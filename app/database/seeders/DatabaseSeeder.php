<?php

namespace Database\Seeders;

use App\Models\{Album, Artist, Page, Post, PostCategory, Service, Setting, Testimonial, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'editor'] as $r) {
            Role::findOrCreate($r, 'web');
        }

        $admin = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@genbeauty.test')],
            ['name' => 'Administrator', 'password' => Hash::make(env('ADMIN_PASSWORD', 'ChangeMe!123'))]
        );
        $admin->assignRole('admin');

        // Default site settings (the manager edits all of this in the admin portal)
        $defaults = [
            'site.name' => 'GenBeauty',
            'site.tagline' => 'Make-up artistry that reveals you',
            'site.description' => 'GenBeauty — professional make-up artists for weddings, events, photoshoots and everyday glam.',
            'home.hero_title' => 'Beauty, beautifully done.',
            'home.hero_subtitle' => 'Professional make-up artistry for brides, events and shoots. Book your transformation today.',
            'home.hero_cta_label' => 'Book a session',
            'contact.email' => 'hello@genbeauty.test',
            'contact.phone' => '',
            'contact.whatsapp' => '',
            'contact.address' => '',
            'contact.hours' => 'Mon–Sat, 8am – 6pm',
            'social.instagram' => '',
            'social.facebook' => '',
            'social.tiktok' => '',
            'theme.primary' => '#b4577a',
            'theme.accent' => '#c9a36b',
        ];
        foreach ($defaults as $k => $v) {
            if (Setting::where('key', $k)->doesntExist()) {
                Setting::put($k, $v);
            }
        }

        if (Service::count() === 0) {
            foreach ([
                ['Bridal Make-up', 'Bridal', 'Your wedding-day look, tested in a trial and made to last from vows to the last dance.', 150, 120],
                ['Soft Glam', 'Everyday', 'Radiant skin, defined eyes and a polished finish for dinners and dates.', 60, 60],
                ['Photoshoot & Editorial', 'Creative', 'Camera-ready make-up designed for lighting, lenses and long shoot days.', 90, 90],
                ['Event & Party Glam', 'Events', 'Bold or beautiful, a full-face look for galas, graduations and celebrations.', 70, 75],
                ['Make-up Lessons', 'Learn', 'One-to-one lessons to master your own face, products and techniques.', 80, 120],
            ] as $i => [$n, $c, $d, $p, $m]) {
                Service::create(['name' => $n, 'category' => $c, 'short_description' => $d, 'price_from' => $p, 'duration_minutes' => $m, 'is_featured' => $i < 3, 'sort_order' => $i, 'description' => '<p>'.$d.'</p>']);
            }
        }

        if (Testimonial::count() === 0) {
            foreach ([
                ['Amina K.', 'Bride', 'My make-up lasted all day and looked flawless in every photo. I felt like the best version of me.'],
                ['Linda M.', 'Photoshoot client', 'Professional, punctual and so talented. The team understood the brief perfectly.'],
                ['Grace T.', 'Event guest', 'I get compliments every time. I will not trust anyone else with my face!'],
            ] as $i => [$n, $r, $q]) {
                Testimonial::create(['name' => $n, 'role' => $r, 'quote' => $q, 'sort_order' => $i]);
            }
        }

        if (Artist::count() === 0) {
            Artist::create(['name' => 'Lead Artist', 'role' => 'Founder & Make-up Artist', 'bio' => 'Update this biography in the admin portal.', 'sort_order' => 0]);
        }

        Album::firstOrCreate(['slug' => 'bridal'], ['title' => 'Bridal', 'sort_order' => 0]);
        Album::firstOrCreate(['slug' => 'editorial'], ['title' => 'Editorial', 'sort_order' => 1]);

        $cat = PostCategory::firstOrCreate(['slug' => 'skincare'], ['name' => 'Skincare']);
        PostCategory::firstOrCreate(['slug' => 'make-up-tips'], ['name' => 'Make-up Tips']);

        if (Post::count() === 0) {
            Post::create([
                'post_category_id' => $cat->id, 'user_id' => $admin->id, 'status' => 'published', 'published_at' => now()->subDay(),
                'title' => '5 Skincare Steps Every Make-up Artist Swears By',
                'excerpt' => 'Great make-up starts with great skin. Here is the routine professionals trust.',
                'content' => '<p>Great make-up starts with healthy skin. Cleanse, tone, treat, moisturise and protect — every single day.</p><h2>1. Cleanse</h2><p>Remove make-up and dirt without stripping your skin.</p><h2>2. Moisturise</h2><p>Hydrated skin holds foundation better and looks smoother.</p><h2>3. Protect</h2><p>Daily SPF is the best anti-ageing step you can take.</p>',
            ]);
        }

        Page::firstOrCreate(['slug' => 'about'], ['title' => 'About Us', 'blocks' => [
            ['type' => 'text', 'data' => ['heading' => 'About GenBeauty', 'body' => '<p>Tell your story here — edit this page from the admin portal.</p>']],
        ]]);
    }
}
