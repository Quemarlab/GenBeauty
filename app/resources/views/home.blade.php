@extends('layouts.app')
@section('description', setting('site.description'))
@section('content')
{{-- HERO --}}
<section class="relative flex min-h-[100svh] items-center overflow-hidden pt-24">
    <div class="pointer-events-none absolute -left-40 top-20 h-[34rem] w-[34rem] rounded-full bg-brand/15 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-40 bottom-0 h-[30rem] w-[30rem] rounded-full bg-accent/25 blur-3xl"></div>
    <div class="wrap relative grid items-center gap-12 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <p class="eyebrow" data-reveal>{{ setting('site.tagline') }}</p>
            <h1 class="h-xl mt-5" data-split>{{ setting('home.hero_title', 'Beauty, beautifully done.') }}</h1>
            <p class="mt-7 max-w-xl text-lg text-ink/70" data-reveal data-delay="0.5">{{ setting('home.hero_subtitle') }}</p>
            <div class="mt-10 flex flex-wrap gap-4" data-reveal data-delay="0.7">
                <a href="{{ route('contact') }}" class="btn btn-primary" data-magnetic>{{ setting('home.hero_cta_label', 'Book a session') }}</a>
                <a href="{{ route('gallery') }}" class="btn btn-ghost" data-magnetic>View our work</a>
            </div>
        </div>
        <div class="relative lg:col-span-5" data-reveal="scale" data-delay="0.3">
            <div class="relative mx-auto aspect-[4/5] max-w-md overflow-hidden rounded-[3rem] shadow-2xl shadow-plum/30">
                @if($hero = setting_url('home.hero_image'))
                    <img src="{{ $hero }}" alt="{{ setting('site.name') }} make-up artistry" class="h-[115%] w-full object-cover" data-parallax="6" fetchpriority="high">
                @else
                    <div class="placeholder-art h-full w-full"></div>
                @endif
            </div>
            <div class="absolute -bottom-6 -left-4 rounded-3xl bg-white px-6 py-4 shadow-xl sm:-left-10">
                <p class="font-display text-4xl text-brand" data-count="500" data-suffix="+">500+</p>
                <p class="text-xs uppercase tracking-widest text-ink/60">Happy clients</p>
            </div>
        </div>
    </div>
</section>

{{-- MARQUEE --}}
<div class="overflow-hidden border-y border-ink/10 bg-white py-5" aria-hidden="true">
    <div class="marquee font-display text-3xl italic text-ink/70">
        @for($i = 0; $i < 2; $i++)
            @foreach(['Bridal', 'Soft Glam', 'Editorial', 'Events', 'Lessons', 'Skincare'] as $w)
                <span class="mx-8 flex items-center gap-8">{{ $w }} <span class="text-accent">✦</span></span>
            @endforeach
        @endfor
    </div>
</div>

{{-- SERVICES --}}
<section class="wrap pt-28">
    <div class="flex flex-wrap items-end justify-between gap-6">
        <div data-reveal><p class="eyebrow">What we do</p><h2 class="h-lg mt-3 max-w-2xl">Looks crafted around you</h2></div>
        <a href="{{ route('services') }}" class="btn btn-ghost" data-reveal>All services</a>
    </div>
    <div class="mt-14 grid gap-8 md:grid-cols-2 lg:grid-cols-3" data-stagger>
        @foreach($services as $service)<x-service-card :service="$service" />@endforeach
    </div>
</section>

{{-- GALLERY STRIP --}}
@if($featured->count())
<section class="pt-28" x-data="lightbox" x-init="items = {{ Js::from($featured->map(fn($g) => ['src' => $g->getFirstMediaUrl('image', 'large'), 'alt' => $g->alt_text ?: $g->title])) }}">
    <div class="wrap flex flex-wrap items-end justify-between gap-6">
        <div data-reveal><p class="eyebrow">Portfolio</p><h2 class="h-lg mt-3">Recent transformations</h2></div>
        <a href="{{ route('gallery') }}" class="btn btn-ghost" data-reveal>Full gallery</a>
    </div>
    <div class="wrap mt-14 columns-2 gap-5 md:columns-4" data-stagger>
        @foreach($featured as $i => $g)
            <button type="button" @click="show({{ $i }})" class="mb-5 block w-full overflow-hidden rounded-2xl" aria-label="Open photo">
                <x-media :model="$g" collection="image" conversion="thumb" :alt="$g->alt_text ?: $g->title ?: 'Make-up look'" class="w-full transition duration-700 hover:scale-105 {{ $i % 3 == 0 ? 'aspect-[3/4]' : 'aspect-square' }} object-cover" />
            </button>
        @endforeach
    </div>
    @include('partials.lightbox')
</section>
@endif

{{-- WHY US --}}
<section class="wrap pt-28">
    <div class="grid gap-6 md:grid-cols-3" data-stagger>
        @foreach([['Premium products', 'Only skin-kind, long-wear professional brands, matched to your skin tone and type.'], ['Trained artists', 'Certified, experienced and constantly refining technique with the latest trends.'], ['Comes to you', 'Studio sessions or on-location for weddings, shoots and events.']] as $n => [$t, $d])
            <div class="rounded-3xl bg-white p-10 shadow-sm"><p class="font-display text-6xl text-accent">0{{ $n + 1 }}</p><h3 class="mt-4 text-3xl">{{ $t }}</h3><p class="mt-3 text-ink/70">{{ $d }}</p></div>
        @endforeach
    </div>
</section>

{{-- TESTIMONIALS --}}
@if($testimonials->count())
<section class="mt-28 bg-plum py-28 text-white">
    <div class="wrap">
        <p class="eyebrow !text-accent" data-reveal>Kind words</p>
        <h2 class="h-lg mt-3" data-reveal>Loved by our clients</h2>
        <div class="mt-14 grid gap-6 md:grid-cols-3" data-stagger>
            @foreach($testimonials as $t)
                <figure class="rounded-3xl border border-white/10 bg-white/5 p-8">
                    <div class="text-accent" aria-label="{{ $t->rating }} out of 5 stars">{{ str_repeat('★', $t->rating) }}</div>
                    <blockquote class="mt-4 font-display text-2xl leading-snug">“{{ $t->quote }}”</blockquote>
                    <figcaption class="mt-6 text-sm text-white/60">{{ $t->name }}@if($t->role) · {{ $t->role }}@endif</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- BLOG --}}
@if($posts->count())
<section class="wrap pt-28">
    <div class="flex flex-wrap items-end justify-between gap-6">
        <div data-reveal><p class="eyebrow">The journal</p><h2 class="h-lg mt-3">Beauty tips &amp; care</h2></div>
        <a href="{{ route('blog') }}" class="btn btn-ghost" data-reveal>All articles</a>
    </div>
    <div class="mt-14 grid gap-8 md:grid-cols-3" data-stagger>@foreach($posts as $post)<x-post-card :post="$post" />@endforeach</div>
</section>
@endif

{{-- CTA --}}
<section class="wrap pt-28">
    <div class="relative overflow-hidden rounded-[2.5rem] bg-brand px-8 py-20 text-center text-white sm:px-16" data-reveal="scale">
        <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/10 blur-2xl"></div>
        <h2 class="h-lg mx-auto max-w-3xl">Ready for your best look yet?</h2>
        <p class="mx-auto mt-5 max-w-xl text-white/85">Tell us about your day and we'll craft the perfect make-up for it.</p>
        <a href="{{ route('contact') }}" class="btn btn-light mt-9" data-magnetic>Book your session</a>
    </div>
</section>
@endsection
