<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{GalleryItem, Post, Service, Setting, Testimonial};

/**
 * Public read-only API v1 — the future React Native app consumes this same data
 * the website uses. Versioned (/api/v1) so mobile apps in the wild never break.
 */
class V1Controller extends Controller
{
    public function settings()
    {
        return response()->json([
            'name' => setting('site.name'), 'tagline' => setting('site.tagline'),
            'contact' => ['email' => setting('contact.email'), 'phone' => setting('contact.phone'), 'whatsapp' => setting('contact.whatsapp'), 'address' => setting('contact.address'), 'hours' => setting('contact.hours')],
            'social' => ['instagram' => setting('social.instagram'), 'facebook' => setting('social.facebook'), 'tiktok' => setting('social.tiktok')],
            'theme' => ['primary' => setting('theme.primary'), 'accent' => setting('theme.accent')],
            'logo' => setting_url('site.logo'),
        ]);
    }

    public function services()
    {
        return Service::active()->with('media')->get()->map(fn ($s) => [
            'id' => $s->id, 'slug' => $s->slug, 'name' => $s->name, 'category' => $s->category,
            'summary' => $s->short_description, 'price_from' => $s->price_from, 'duration_minutes' => $s->duration_minutes,
            'image' => $s->getFirstMediaUrl('image', 'card') ?: null,
        ]);
    }

    public function gallery()
    {
        return GalleryItem::active()->with(['media', 'album'])->get()->map(fn ($g) => [
            'id' => $g->id, 'title' => $g->title, 'album' => $g->album?->title,
            'thumb' => $g->getFirstMediaUrl('image', 'thumb'), 'full' => $g->getFirstMediaUrl('image', 'large'),
            'before' => $g->getFirstMediaUrl('before', 'large') ?: null,
        ]);
    }

    public function posts()
    {
        return Post::published()->with(['media', 'category'])->paginate(10)->through(fn ($p) => [
            'id' => $p->id, 'slug' => $p->slug, 'title' => $p->title, 'excerpt' => $p->excerpt, 'category' => $p->category?->name,
            'published_at' => $p->published_at, 'reading_time' => $p->reading_time, 'cover' => $p->getFirstMediaUrl('cover', 'card') ?: null,
        ]);
    }

    public function post(string $slug)
    {
        $p = Post::published()->where('slug', $slug)->with(['media', 'category'])->firstOrFail();

        return ['id' => $p->id, 'slug' => $p->slug, 'title' => $p->title, 'content_html' => $p->content, 'category' => $p->category?->name,
            'published_at' => $p->published_at, 'cover' => $p->getFirstMediaUrl('cover', 'hero') ?: null];
    }

    public function testimonials()
    {
        return Testimonial::published()->get(['name', 'role', 'quote', 'rating']);
    }
}
