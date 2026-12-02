<?php

namespace App\Http\Controllers;

use App\Models\{Album, Page, Post, PostCategory, Service};
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    /** Dynamic sitemap — always current, no cron job needed on cPanel. Cached for an hour. */
    public function sitemap()
    {
        $xml = Cache::remember('sitemap.xml', 3600, function () {
            $urls = [
                [route('home'), now(), '1.0'], [route('services'), now(), '0.9'], [route('gallery'), now(), '0.8'],
                [route('blog'), now(), '0.9'], [route('about'), now(), '0.7'], [route('locations'), now(), '0.8'], [route('book'), now(), '0.9'], [route('contact'), now(), '0.7'],
            ];
            foreach (Service::active()->get() as $s) { $urls[] = [route('services.show', $s->slug), $s->updated_at, '0.8']; }
            foreach (Album::active()->get() as $a) { $urls[] = [route('gallery.album', $a->slug), $a->updated_at, '0.6']; }
            foreach (PostCategory::has('posts')->get() as $c) { $urls[] = [route('blog.category', $c->slug), $c->updated_at, '0.5']; }
            foreach (Post::published()->get() as $p) { $urls[] = [route('blog.show', $p->slug), $p->updated_at, '0.8']; }
            foreach (Page::where('is_published', true)->where('slug', '!=', 'about')->get() as $pg) { $urls[] = [route('page', $pg->slug), $pg->updated_at, '0.5']; }

            return view('sitemap', compact('urls'))->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        return response("User-agent: *\nDisallow: /admin\nDisallow: /api\nAllow: /\n\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
