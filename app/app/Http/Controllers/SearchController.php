<?php

namespace App\Http\Controllers;

use App\Models\{Album, GalleryItem, Location, Package, Page, Post, Service};
use Illuminate\Http\Request;

/**
 * Site-wide search. One endpoint, two faces: JSON for the live overlay (Ctrl+K or "/"), and a plain page for
 * no-JS visitors and for "see all results". Only public, published content is ever searched.
 */
class SearchController extends Controller
{
    /** [title, subtitle, route-or-path, keywords] — so "prices", "address" or "login" find the right page. */
    private const LINKS = [
        ['Book a session', 'Choose a package or build a custom price', 'book', 'book booking appointment reserve schedule quote price request'],
        ['Services & prices', 'Everything we offer, with starting prices', 'services', 'services price prices cost rates menu offer'],
        ['Gallery', 'Our work, up close — with before & after', 'gallery', 'gallery photos pictures portfolio work looks before after'],
        ['Our shops & locations', 'Find us and see how long it takes to arrive', 'locations', 'locations location shop studio address map directions where find travel kigali'],
        ['The journal', 'Beauty tips and skincare advice', 'blog', 'blog journal articles tips advice skincare tutorials'],
        ['About us', 'Our story and the artists', 'about', 'about team story artists who'],
        ['Contact us', 'Email, phone, WhatsApp or send a message', 'contact', 'contact email phone call whatsapp message help support hours'],
        ['Sign in', 'Access your bookings and account', 'login', 'login sign in signin account password'],
        ['Create an account', 'Join GenBeauty — it takes a minute', 'register', 'register signup sign up create account join google'],
        ['Privacy Policy', 'How we protect your information', '/privacy-policy', 'privacy data cookies protection personal information'],
        ['Terms of Service', 'Booking rules and cancellations', '/terms', 'terms conditions cancellation policy rules refund'],
    ];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $groups = mb_strlen($q) >= 2 ? $this->search($q) : $this->suggestions();

        if ($request->expectsJson() || $request->boolean('json')) {
            return response()->json(['q' => $q, 'groups' => $groups, 'total' => collect($groups)->sum(fn ($g) => count($g['items']))]);
        }

        return view('search', ['q' => $q, 'groups' => $groups, 'isSuggestion' => mb_strlen($q) < 2]);
    }

    private function terms(string $q): array
    {
        return array_values(array_filter(preg_split('/\s+/', mb_strtolower($q)), fn ($t) => mb_strlen($t) >= 1));
    }

    /** Every word must match at least one of the columns (so "bridal price" narrows instead of widening). */
    private function matching($query, array $columns, array $terms)
    {
        foreach ($terms as $term) {
            $like = '%'.addcslashes($term, '%_\\').'%';
            $query->where(function ($w) use ($columns, $like) {
                foreach ($columns as $i => $col) {
                    $i === 0 ? $w->where($col, 'like', $like) : $w->orWhere($col, 'like', $like);
                }
            });
        }

        return $query;
    }

    private function link(array $l): array
    {
        return ['title' => $l[0], 'subtitle' => $l[1], 'url' => str_starts_with($l[2], '/') ? url($l[2]) : route($l[2]), 'kind' => 'link'];
    }

    private function suggestions(): array
    {
        $top = collect(self::LINKS)->whereIn(2, ['book', 'services', 'gallery', 'locations', 'contact'])->map(fn ($l) => $this->link($l))->values()->all();
        $services = Service::active()->where('is_featured', true)->take(4)->get()->map(fn ($s) => [
            'title' => $s->name, 'subtitle' => $s->price_from ? 'From '.rwf($s->price_from) : ($s->category ?? ''), 'url' => route('services.show', $s->slug), 'kind' => 'service',
        ])->all();

        return array_values(array_filter([
            ['label' => 'Popular', 'items' => $top],
            ['label' => 'Services', 'items' => $services],
        ], fn ($g) => $g['items']));
    }

    private function search(string $q): array
    {
        $terms = $this->terms($q);
        $groups = [];

        $services = $this->matching(Service::active()->with('media'), ['name', 'category', 'short_description', 'description'], $terms)->take(5)->get();
        $groups[] = ['label' => 'Services', 'items' => $services->map(fn ($s) => [
            'title' => $s->name, 'subtitle' => trim(($s->price_from ? 'From '.rwf($s->price_from).' · ' : '').($s->category ?? ''), ' ·'),
            'url' => route('services.show', $s->slug), 'image' => $s->getFirstMediaUrl('image', 'card') ?: null, 'kind' => 'service',
        ])->all()];

        $packages = $this->matching(Package::active(), ['name', 'tagline', 'description'], $terms)->take(4)->get();
        $groups[] = ['label' => 'Packages', 'items' => $packages->map(fn ($p) => [
            'title' => $p->name, 'subtitle' => rwf($p->price).' · '.$p->people_included.' '.str('person')->plural($p->people_included), 'url' => route('book', ['package' => $p->id]), 'kind' => 'package',
        ])->all()];

        $posts = $this->matching(Post::published()->with('media'), ['title', 'excerpt', 'content'], $terms)->take(5)->get();
        $groups[] = ['label' => 'Journal', 'items' => $posts->map(fn ($p) => [
            'title' => $p->title, 'subtitle' => $p->published_at->format('M j, Y').' · '.$p->reading_time.' min read', 'url' => route('blog.show', $p->slug),
            'image' => $p->getFirstMediaUrl('cover', 'card') ?: null, 'kind' => 'post',
        ])->all()];

        $albums = $this->matching(Album::active(), ['title', 'description'], $terms)->take(3)->get();
        $photos = $this->matching(GalleryItem::active()->with(['media', 'album']), ['title', 'alt_text', 'caption'], $terms)->take(4)->get();
        $groups[] = ['label' => 'Gallery', 'items' => $albums->map(fn ($a) => [
            'title' => $a->title.' album', 'subtitle' => 'Browse the album', 'url' => route('gallery.album', $a->slug), 'kind' => 'album',
        ])->concat($photos->map(fn ($g) => [
            'title' => $g->title ?: 'Gallery photo', 'subtitle' => $g->album?->title ?? 'Gallery', 'url' => $g->album ? route('gallery.album', $g->album->slug) : route('gallery'),
            'image' => $g->getFirstMediaUrl('image', 'thumb') ?: null, 'kind' => 'photo',
        ]))->all()];

        $places = $this->matching(Location::active(), ['name', 'address', 'city', 'description'], $terms)->take(4)->get();
        $groups[] = ['label' => 'Shops & sites', 'items' => $places->map(fn ($l) => [
            'title' => $l->name, 'subtitle' => $l->address ?? $l->city, 'url' => route('locations'), 'kind' => 'location',
        ])->all()];

        $pages = $this->matching(Page::where('is_published', true), ['title'], $terms)->take(4)->get();
        $groups[] = ['label' => 'Pages', 'items' => $pages->map(fn ($p) => [
            'title' => $p->title, 'subtitle' => '', 'url' => $p->slug === 'about' ? route('about') : route('page', $p->slug), 'kind' => 'page',
        ])->all()];

        $links = collect(self::LINKS)->filter(function ($l) use ($terms) {
            $hay = mb_strtolower($l[0].' '.$l[1].' '.$l[3]);
            foreach ($terms as $t) {
                if (! str_contains($hay, $t)) {
                    return false;
                }
            }

            return true;
        })->take(4)->map(fn ($l) => $this->link($l))->values()->all();
        // Quick links first when they match: "contact", "login" or "prices" should land on the page immediately.
        array_unshift($groups, ['label' => 'Go to', 'items' => $links]);

        return array_values(array_filter($groups, fn ($g) => $g['items']));
    }
}
