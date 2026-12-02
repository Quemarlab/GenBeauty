@extends('layouts.app')
@section('title', $post->meta_title ?: $post->title)
@section('description', $post->description())
@section('og_type', 'article')
@section('og_image', $post->getFirstMediaUrl('cover', 'hero'))
@section('content')
<article>
    <header class="bg-blush pb-14 pt-40 sm:pt-48">
        <div class="wrap max-w-4xl">
            <p class="eyebrow" data-reveal><a href="{{ route('blog') }}" class="hover:underline">Journal</a>@if($post->category) · <a href="{{ route('blog.category', $post->category->slug) }}" class="hover:underline">{{ $post->category->name }}</a>@endif</p>
            <h1 class="mt-4 font-display text-5xl leading-[1.05] sm:text-7xl" data-split>{{ $post->title }}</h1>
            <p class="mt-6 text-ink/60" data-reveal data-delay="0.4">By {{ $post->author?->name ?? setting('site.name') }} · <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('F j, Y') }}</time> · {{ $post->reading_time }} min read</p>
        </div>
    </header>
    <div class="wrap max-w-4xl">
        @if($post->getFirstMediaUrl('cover'))<div class="mt-10 aspect-[16/9] overflow-hidden rounded-3xl shadow-xl" data-reveal="scale"><x-media :model="$post" collection="cover" conversion="hero" :alt="$post->title" :eager="true" /></div>@endif
        <div class="prose-gb mt-12" data-reveal>{!! $post->content !!}</div>
        <div class="mt-12 flex flex-wrap items-center gap-3 border-t border-ink/10 pt-8 text-sm">
            <span class="font-semibold">Share:</span>
            <a class="btn btn-ghost !px-5 !py-2" target="_blank" rel="noopener" href="https://wa.me/?text={{ urlencode($post->title.' '.url()->current()) }}">WhatsApp</a>
            <a class="btn btn-ghost !px-5 !py-2" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}">Facebook</a>
            <a class="btn btn-ghost !px-5 !py-2" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}">X</a>
        </div>
    </div>
</article>
@if($related->count())
<section class="wrap pt-24"><h2 class="h-lg" data-reveal>Keep reading</h2><div class="mt-10 grid gap-8 md:grid-cols-3" data-stagger>@foreach($related as $p)<x-post-card :post="$p" />@endforeach</div></section>
@endif
@push('schema')
<script type="application/ld+json">{!! jsonld(array_filter(['@type' => 'Article', 'headline' => $post->title, 'description' => $post->description(), 'image' => $post->getFirstMediaUrl('cover', 'hero') ?: null, 'datePublished' => $post->published_at->toIso8601String(), 'dateModified' => $post->updated_at->toIso8601String(), 'author' => ['@type' => 'Person', 'name' => $post->author?->name ?? setting('site.name')], 'publisher' => ['@type' => 'Organization', 'name' => setting('site.name')], 'mainEntityOfPage' => url()->current()])) !!}</script>
<script type="application/ld+json">{!! jsonld(['@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')], ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog')], ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title]]]) !!}</script>
@endpush
@endsection
