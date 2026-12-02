<?php

namespace App\Http\Controllers;

use App\Models\{Album, Artist, GalleryItem, Location, Package, Page, Post, PostCategory, Service, Testimonial};

class SiteController extends Controller
{
    public function home()
    {
        return view('home', [
            'services' => Service::active()->where('is_featured', true)->with('media')->take(6)->get(),
            'featured' => GalleryItem::active()->where('is_featured', true)->with('media')->take(8)->get(),
            'testimonials' => Testimonial::published()->get(),
            'posts' => Post::published()->with(['media', 'category'])->take(3)->get(),
            'artists' => Artist::active()->with('media')->take(6)->get(),
            'packages' => Package::active()->take(3)->get(),
            'locations' => Location::active()->get(),
            'beforeAfter' => GalleryItem::active()->whereHas('media', fn ($q) => $q->where('collection_name', 'before'))->with('media')->first(),
        ]);
    }

    public function services()
    {
        $services = Service::active()->with('media')->get();

        return view('services.index', ['services' => $services, 'groups' => $services->groupBy(fn ($s) => $s->category ?: 'Services')]);
    }

    public function service(string $slug)
    {
        $service = Service::active()->where('slug', $slug)->with('media')->firstOrFail();

        return view('services.show', ['service' => $service, 'others' => Service::active()->where('id', '!=', $service->id)->with('media')->take(3)->get()]);
    }

    public function gallery(?string $album = null)
    {
        $current = $album ? Album::active()->where('slug', $album)->firstOrFail() : null;
        $items = GalleryItem::active()->with('media')->when($current, fn ($q) => $q->where('album_id', $current->id))->get();

        return view('gallery', ['items' => $items, 'albums' => Album::active()->has('items')->get(), 'current' => $current]);
    }

    public function about()
    {
        return view('about', ['artists' => Artist::active()->with('media')->get(), 'page' => Page::where('slug', 'about')->where('is_published', true)->first()]);
    }

    public function page(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('page', compact('page'));
    }

    public function blog(?string $category = null)
    {
        $current = $category ? PostCategory::where('slug', $category)->firstOrFail() : null;
        $posts = Post::published()->with(['media', 'category'])
            ->when($current, fn ($q) => $q->where('post_category_id', $current->id))
            ->paginate(9)->withQueryString();

        return view('blog.index', ['posts' => $posts, 'categories' => PostCategory::has('posts')->get(), 'current' => $current]);
    }

    public function post(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->with(['media', 'category', 'author'])->firstOrFail();
        $post->increment('views');
        $related = Post::published()->where('id', '!=', $post->id)->with('media')
            ->when($post->post_category_id, fn ($q) => $q->where('post_category_id', $post->post_category_id))->take(3)->get();

        return view('blog.show', compact('post', 'related'));
    }
}
