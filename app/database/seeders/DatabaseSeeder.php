<?php

namespace Database\Seeders;

use App\Models\{Album, Artist, Location, Package, Page, PersonRole, Post, PostCategory, Service, ServiceLevel, Setting, Testimonial, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'editor', 'artist', 'accountant'] as $r) {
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
            'travel.fee_kigali' => 5000,
            'travel.fee_outside' => 25000,
            'currency.usd_rate' => 1450,
            'pricing.group_discounts' => [['min_people' => 4, 'percent' => 5], ['min_people' => 8, 'percent' => 10]],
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
                ['Bridal Make-up', 'Bridal', 'Your wedding-day look, tested in a trial and made to last from vows to the last dance.', 150000, 120],
                ['Soft Glam', 'Everyday', 'Radiant skin, defined eyes and a polished finish for dinners and dates.', 30000, 60],
                ['Photoshoot & Editorial', 'Creative', 'Camera-ready make-up designed for lighting, lenses and long shoot days.', 60000, 90],
                ['Event & Party Glam', 'Events', 'Bold or beautiful, a full-face look for galas, graduations and celebrations.', 45000, 75],
                ['Make-up Lessons', 'Learn', 'One-to-one lessons to master your own face, products and techniques.', 70000, 120],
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

        if (Location::count() === 0) {
            Location::create(['type' => 'shop', 'name' => 'GenBeauty Studio — Kigali Heights', 'address' => 'KG 7 Ave, Kimihurura, Kigali', 'city' => 'Kigali', 'lat' => -1.9536, 'lng' => 30.0927, 'phone' => '+250 700 000 000', 'hours' => 'Mon–Sat, 8am – 6pm', 'description' => 'Our flagship studio. Relaxed, well-lit and fully equipped.', 'sort_order' => 0]);
            Location::create(['type' => 'shop', 'name' => 'GenBeauty Nyamirambo', 'address' => 'Nyamirambo, Nyarugenge, Kigali', 'city' => 'Kigali', 'lat' => -1.9760, 'lng' => 30.0440, 'phone' => '+250 700 000 001', 'hours' => 'Mon–Sat, 9am – 6pm', 'sort_order' => 1]);
            Location::create(['type' => 'site', 'name' => 'Wedding Pop-up — Kigali Convention Centre', 'address' => 'KG 2 Roundabout, Kigali', 'city' => 'Kigali', 'lat' => -1.9540, 'lng' => 30.0938, 'description' => 'Seasonal pop-up site for wedding parties.', 'sort_order' => 2]);
        }

        if (Package::count() === 0) {
            Package::create(['name' => 'Glow Essentials', 'tagline' => 'Fresh, polished, everyday', 'price' => 35000, 'people_included' => 1, 'duration_minutes' => 60, 'includes' => ['Skin prep & primer', 'Full-face soft glam', 'Lashes', 'Touch-up kit'], 'sort_order' => 0]);
            Package::create(['name' => 'Bridal Signature', 'tagline' => 'The full wedding-day experience', 'price' => 180000, 'people_included' => 1, 'extra_person_price' => 40000, 'duration_minutes' => 150, 'includes' => ['Bridal trial session', 'Full bridal make-up', 'Premium lashes', 'Touch-up kit', 'Photo-ready finish'], 'is_featured' => true, 'sort_order' => 1]);
            Package::create(['name' => 'Bridal Party', 'tagline' => 'Bride + 4 — everyone camera-ready', 'price' => 320000, 'people_included' => 5, 'extra_person_price' => 35000, 'duration_minutes' => 300, 'includes' => ['Bridal make-up', '4 bridesmaid / family looks', 'Lashes for everyone', 'Two artists on the day'], 'sort_order' => 2]);
        }

        if (ServiceLevel::count() === 0) {
            ServiceLevel::create(['name' => 'Basic', 'description' => 'Natural, quick and fresh.', 'price' => 25000, 'duration_minutes' => 45, 'sort_order' => 0]);
            ServiceLevel::create(['name' => 'Advanced', 'description' => 'Full glam with contour, lashes and detail.', 'price' => 45000, 'duration_minutes' => 75, 'sort_order' => 1]);
            ServiceLevel::create(['name' => 'Ceremony', 'description' => 'Long-wear, photo-ready finish for your big moment.', 'price' => 70000, 'duration_minutes' => 105, 'sort_order' => 2]);
        }

        if (PersonRole::count() === 0) {
            PersonRole::create(['name' => 'Bride', 'multiplier' => 2.0, 'surcharge' => 0, 'sort_order' => 0]);
            PersonRole::create(['name' => 'Bridesmaid', 'multiplier' => 1.0, 'sort_order' => 1]);
            PersonRole::create(['name' => 'Mother / family', 'multiplier' => 1.0, 'sort_order' => 2]);
            PersonRole::create(['name' => 'Guest', 'multiplier' => 1.0, 'sort_order' => 3]);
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
