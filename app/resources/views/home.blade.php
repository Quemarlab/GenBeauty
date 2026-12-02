@extends('layouts.app')
@section('description', setting('site.description'))
@php
    $stats = setting('home.stats') ?: [['value' => 500, 'suffix' => '+', 'label' => 'Happy clients'], ['value' => 8, 'suffix' => '', 'label' => 'Years of artistry'], ['value' => 120, 'suffix' => '+', 'label' => 'Weddings styled'], ['value' => 49, 'suffix' => '', 'label' => 'Rated 4.9 / 5', 'decimal' => true]];
    $faqs = setting('home.faq') ?: [
        ['question' => 'Do you come to my home or venue?', 'answer' => 'Yes. Choose “We come to you”, pin your location and the travel fee appears instantly — one fee inside Kigali, another outside.'],
        ['question' => 'How far ahead should I book?', 'answer' => 'For weddings, two to three months ahead with a trial a few weeks before. For events and shoots, a week or two is usually fine.'],
        ['question' => 'How do I pay?', 'answer' => 'In Rwandan francs (RWF), by cash or Mobile Money on the day. The USD amount is only a reference. Online payment is coming soon.'],
        ['question' => 'Can I get a price for my whole group?', 'answer' => 'Absolutely. Use custom pricing: add each person, choose their look, and the total updates live — with group discounts applied automatically.'],
    ];
    $icons = [
        'brush' => '<path d="M20 4c-4 1-9 6-11 11l4 4c5-2 10-7 11-11 0-2-2-4-4-4z"/><path d="M9 15c-3 0-4 2-4 4 0 1-1 1-2 2 3 1 7 1 8-2 0-1 0-3-2-4z"/>',
        'pin' => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'coin' => '<circle cx="12" cy="12" r="9"/><path d="M9 9.5c.5-1.2 1.6-1.8 3-1.8 1.7 0 3 .9 3 2.2 0 3-6 1.6-6 4.6 0 1.4 1.4 2.3 3.1 2.3 1.5 0 2.6-.6 3.1-1.8M12 6v1.7M12 16.3V18"/>',
        'heart' => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
    ];
@endphp
@section('content')

{{-- ============ HERO ============ --}}
<section class="grain relative flex min-h-[100svh] items-center overflow-hidden pt-24">
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -left-40 top-10 h-[34rem] w-[34rem] rounded-full bg-brand/15 blur-3xl"></div>
        <div class="absolute -right-40 bottom-0 h-[30rem] w-[30rem] rounded-full bg-accent/25 blur-3xl"></div>
        @for($i = 0; $i < 16; $i++)
            <span class="petal" style="left: {{ rand(2, 96) }}%; --s: {{ rand(9, 20) }}px; --d: {{ rand(14, 26) }}s; --delay: -{{ rand(0, 20) }}s; --x: {{ rand(30, 120) }}px"></span>
        @endfor
    </div>
    <div class="wrap relative grid items-center gap-14 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <p class="script text-4xl sm:text-5xl" data-reveal>Welcome to GenBeauty</p>
            <h1 class="h-xl mt-3" data-split>{{ setting('home.hero_title', 'Beauty, beautifully done.') }}</h1>
            <div class="gold-rule mt-7 max-w-sm" data-reveal data-delay="0.35"><span>✦</span></div>
            <p class="mt-7 max-w-xl text-lg text-ink/70" data-reveal data-delay="0.5">{{ setting('home.hero_subtitle') }}</p>
            <div class="mt-10 flex flex-wrap items-center gap-4" data-reveal data-delay="0.7">
                <a href="{{ route('book') }}" class="btn btn-primary" data-magnetic>{{ setting('home.hero_cta_label', 'Book your look') }}</a>
                <a href="{{ route('gallery') }}" class="btn btn-ghost" data-magnetic>View our work</a>
            </div>
            <div class="mt-10 flex flex-wrap gap-x-8 gap-y-3 text-sm text-ink/60" data-reveal data-delay="0.85">
                <span class="flex items-center gap-2"><span class="text-accent">✦</span> At our shop or at your door</span>
                <span class="flex items-center gap-2"><span class="text-accent">✦</span> Instant price in RWF</span>
                <span class="flex items-center gap-2"><span class="text-accent">✦</span> Trained, certified artists</span>
            </div>
        </div>
        <div class="relative lg:col-span-5" data-reveal="scale" data-delay="0.3">
            <div class="arch-frame mx-auto max-w-md">
                <div class="arch relative aspect-[4/5] overflow-hidden shadow-2xl shadow-plum/30">
                    @if($hero = setting_url('home.hero_image'))
                        <img src="{{ $hero }}" alt="{{ setting('site.name') }} bridal make-up" class="h-[112%] w-full object-cover" data-parallax="5" fetchpriority="high">
                    @else
                        <div class="placeholder-art h-full w-full"></div>
                    @endif
                </div>
            </div>
            <svg class="spin-slow absolute -right-6 -top-6 z-10 h-28 w-28 text-accent/70 sm:-right-10" viewBox="0 0 100 100" aria-hidden="true"><defs><path id="circ" d="M50,50 m-38,0 a38,38 0 1,1 76,0 a38,38 0 1,1 -76,0"/></defs><text font-size="9.5" letter-spacing="3.4" fill="currentColor"><textPath href="#circ">BRIDAL ✦ EVENTS ✦ EDITORIAL ✦ LESSONS ✦</textPath></text></svg>
            <div class="float-y absolute -bottom-5 -left-3 z-10 rounded-2xl bg-white px-5 py-3 shadow-xl sm:-left-8">
                <p class="text-accent">★★★★★</p><p class="text-xs uppercase tracking-widest text-ink/60">Loved by brides</p>
            </div>
            <div class="float-y-slow absolute -right-2 bottom-24 z-10 hidden rounded-2xl bg-white px-5 py-3 shadow-xl sm:block">
                <p class="font-display text-2xl text-brand">{{ rwf(setting('travel.fee_kigali', 5000)) }}</p><p class="text-xs uppercase tracking-widest text-ink/60">Travel in Kigali</p>
            </div>
        </div>
    </div>
</section>

{{-- ============ MARQUEE ============ --}}
<div class="overflow-hidden border-y border-accent/30 bg-white py-5" aria-hidden="true">
    <div class="marquee font-display text-3xl italic text-ink/70">
        @for($i = 0; $i < 2; $i++)
            @foreach(['Bridal', 'Ceremony', 'Soft Glam', 'Editorial', 'Gele Styling', 'Lessons', 'Skincare'] as $w)
                <span class="mx-8 flex items-center gap-8">{{ $w }} <span class="text-accent">✦</span></span>
            @endforeach
        @endfor
    </div>
</div>

{{-- ============ STATS ============ --}}
<section class="wrap pt-24">
    <div class="grid grid-cols-2 gap-6 rounded-[2rem] border border-accent/30 bg-white px-6 py-10 text-center md:grid-cols-4" data-reveal>
        @foreach($stats as $s)
            <div>
                <p class="font-display text-5xl text-brand sm:text-6xl"><span data-count="{{ $s['value'] }}" data-suffix="{{ $s['suffix'] ?? '' }}"@if(!empty($s['decimal'])) data-decimal="1"@endif>{{ !empty($s['decimal']) ? number_format($s['value'] / 10, 1) : $s['value'].($s['suffix'] ?? '') }}</span></p>
                <p class="mt-1 text-xs uppercase tracking-[0.25em] text-ink/55">{{ $s['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ============ ABOUT TEASER ============ --}}
<section class="wrap grid items-center gap-16 pt-28 lg:grid-cols-2">
    <div class="relative mx-auto h-[28rem] w-full max-w-md sm:h-[34rem]" data-reveal="left">
        <div class="arch absolute left-0 top-0 h-[85%] w-[68%] overflow-hidden shadow-xl">
            <x-media :model="$artists->first()" collection="photo" conversion="card" alt="Lead make-up artist" class="h-full w-full object-cover" data-parallax="6" />
        </div>
        <div class="arch absolute bottom-0 right-0 h-[62%] w-[52%] overflow-hidden border-8 border-ivory shadow-xl">
            @if($featured->first())<x-media :model="$featured->first()" collection="image" conversion="thumb" alt="Bridal look" class="h-full w-full object-cover" />@else<div class="placeholder-art h-full w-full"></div>@endif
        </div>
        <span class="twinkle absolute right-6 top-6 text-3xl text-accent">✦</span>
    </div>
    <div data-reveal="right">
        <p class="script text-3xl">Our story</p>
        <h2 class="h-lg mt-2">Make-up that reveals you</h2>
        <div class="gold-rule mt-5 max-w-xs"><span>✦</span></div>
        <p class="mt-6 text-lg text-ink/70">We believe make-up should enhance, never hide. Our artists pair precise technique with skin-kind professional products and a calm, joyful presence — so you feel like the most radiant version of yourself, on the day that matters.</p>
        <ul class="mt-6 space-y-3 text-ink/80">
            @foreach(['Complimentary consultation & shade match', 'Hygienic, professional-grade kits', 'On time, every time — at our shop or your venue'] as $point)
                <li class="flex items-start gap-3"><span class="mt-1 text-accent">✦</span>{{ $point }}</li>
            @endforeach
        </ul>
        <a href="{{ route('about') }}" class="btn btn-ghost mt-9" data-magnetic>Meet the team</a>
    </div>
</section>

{{-- ============ SERVICES ============ --}}
<section class="wrap pt-28">
    <div class="text-center" data-reveal><p class="script text-3xl">What we do</p><h2 class="h-lg mt-2">Looks crafted around you</h2><div class="gold-rule mx-auto mt-5 max-w-xs"><span>✦</span></div></div>
    <div class="mt-14 grid gap-8 md:grid-cols-2 lg:grid-cols-3" data-stagger>
        @foreach($services as $service)<x-service-card :service="$service" />@endforeach
    </div>
    <p class="mt-10 text-center" data-reveal><a href="{{ route('services') }}" class="btn btn-ghost" data-magnetic>All services &amp; prices</a></p>
</section>

{{-- ============ HOW IT WORKS ============ --}}
<section class="relative mt-28 overflow-hidden bg-blush py-28">
    <div class="pointer-events-none absolute -left-24 top-10 h-80 w-80 rounded-full bg-accent/20 blur-3xl"></div>
    <div class="wrap relative">
        <div class="text-center" data-reveal><p class="script text-3xl">Simple &amp; stress-free</p><h2 class="h-lg mt-2">Booking in four easy steps</h2></div>
        <div class="relative mt-16">
            <div class="absolute left-[12%] right-[12%] top-10 hidden h-px bg-accent/30 lg:block"><div class="line-grow h-px bg-accent" data-line></div></div>
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
                @foreach([['brush', 'Choose your look', 'Pick a package, or build a custom price for your group.'], ['pin', 'Pick the place', 'Visit our shop, or pin your location and we come to you.'], ['coin', 'See your price', 'Your total appears instantly in RWF — no surprises.'], ['heart', 'Relax & glow', 'We confirm, arrive on time and make you shine.']] as $n => [$ic, $t, $d])
                    <div class="relative text-center">
                        <div class="relative mx-auto grid h-20 w-20 place-items-center rounded-full border border-accent bg-ivory text-brand shadow-lg">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$ic] !!}</svg>
                            <span class="absolute -right-1 -top-1 grid h-7 w-7 place-items-center rounded-full bg-brand text-xs font-medium text-white">{{ $n + 1 }}</span>
                        </div>
                        <h3 class="mt-6 text-3xl">{{ $t }}</h3><p class="mt-2 text-ink/65">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============ PACKAGES ============ --}}
@if($packages->count())
<section class="wrap pt-28">
    <div class="text-center" data-reveal><p class="script text-3xl">Packages</p><h2 class="h-lg mt-2">Beautiful, transparent pricing</h2><p class="mx-auto mt-4 max-w-xl text-ink/65">Choose a ready-made package, or build a custom price for your own group on the booking page.</p></div>
    <div class="mt-14 grid gap-8 md:grid-cols-3" data-stagger>
        @foreach($packages as $p)
            <div class="relative flex flex-col rounded-[2rem] border bg-white p-9 transition duration-500 hover:-translate-y-2 hover:shadow-2xl {{ $p->is_featured ? 'border-accent shadow-xl' : 'border-ink/10' }}">
                @if($p->is_featured)<span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-accent px-4 py-1 text-[0.7rem] font-medium uppercase tracking-[0.25em] text-ink">Most popular</span>@endif
                <h3 class="text-4xl">{{ $p->name }}</h3>
                <p class="text-ink/60">{{ $p->tagline }}</p>
                <p class="mt-6 font-display text-5xl text-brand">{{ rwf($p->price) }}</p>
                <p class="text-xs text-ink/45">{{ usd_ref($p->price) }} · {{ $p->people_included }} {{ str('person')->plural($p->people_included) }}@if($p->duration_minutes) · {{ $p->duration_minutes }} min @endif</p>
                <ul class="mt-6 flex-1 space-y-2.5 text-sm">
                    @foreach($p->includes ?? [] as $inc)<li class="flex gap-3"><span class="text-accent">✦</span>{{ is_array($inc) ? ($inc['item'] ?? '') : $inc }}</li>@endforeach
                </ul>
                <a href="{{ route('book', ['package' => $p->id]) }}" class="btn {{ $p->is_featured ? 'btn-primary' : 'btn-ghost' }} mt-8">Choose {{ $p->name }}</a>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- ============ BEFORE / AFTER ============ --}}
@if($beforeAfter)
<section class="wrap grid items-center gap-14 pt-28 lg:grid-cols-2">
    <div data-reveal="left">
        <p class="script text-3xl">The transformation</p>
        <h2 class="h-lg mt-2">See the difference artistry makes</h2>
        <p class="mt-5 text-lg text-ink/70">Drag the slider to reveal the finished look. Every look is tailored to skin tone, features and the lighting of your day.</p>
        <a href="{{ route('gallery') }}" class="btn btn-primary mt-8" data-magnetic>Explore the gallery</a>
    </div>
    <div x-data="compare" class="mx-auto w-full max-w-md" data-reveal="right">
        <div x-ref="box" class="arch relative aspect-[4/5] cursor-ew-resize select-none overflow-hidden shadow-2xl" @mousemove="$event.buttons && move($event)" @touchmove.passive="move($event)" @click="move($event)">
            <img src="{{ $beforeAfter->getFirstMediaUrl('image', 'large') }}" alt="After make-up" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
            <img src="{{ $beforeAfter->getFirstMediaUrl('before', 'large') }}" alt="Before make-up" class="absolute inset-0 h-full w-full object-cover" :style="`clip-path: inset(0 ${100 - pos}% 0 0)`" loading="lazy">
            <div class="absolute inset-y-0 w-0.5 bg-white shadow" :style="`left:${pos}%`"><span class="absolute top-1/2 -ml-5 -mt-5 grid h-10 w-10 place-items-center rounded-full bg-white text-sm shadow-lg">⇆</span></div>
            <span class="absolute bottom-6 left-6 rounded-full bg-black/55 px-4 py-1.5 text-xs uppercase tracking-widest text-white">Before</span>
            <span class="absolute bottom-6 right-6 rounded-full bg-black/55 px-4 py-1.5 text-xs uppercase tracking-widest text-white">After</span>
        </div>
    </div>
</section>
@endif

{{-- ============ GALLERY STRIP ============ --}}
@if($featured->count())
<section class="pt-28" x-data="lightbox" x-init="items = {{ Js::from($featured->map(fn($g) => ['src' => $g->getFirstMediaUrl('image', 'large'), 'alt' => $g->alt_text ?: $g->title])) }}">
    <div class="wrap text-center" data-reveal><p class="script text-3xl">Portfolio</p><h2 class="h-lg mt-2">Recent transformations</h2></div>
    <div class="wrap mt-14 columns-2 gap-5 md:columns-4" data-stagger>
        @foreach($featured as $i => $g)
            <button type="button" @click="show({{ $i }})" class="group relative mb-5 block w-full overflow-hidden rounded-2xl" aria-label="Open photo">
                <x-media :model="$g" collection="image" conversion="thumb" :alt="$g->alt_text ?: $g->title ?: 'Make-up look'" class="w-full transition duration-700 group-hover:scale-105 {{ $i % 3 == 0 ? 'aspect-[3/4]' : 'aspect-square' }} object-cover" />
                <span class="absolute inset-0 grid place-items-center bg-plum/0 text-white opacity-0 transition duration-500 group-hover:bg-plum/40 group-hover:opacity-100"><span class="rounded-full border border-white/70 px-5 py-2 text-xs uppercase tracking-[0.25em]">View</span></span>
            </button>
        @endforeach
    </div>
    <p class="mt-4 text-center"><a href="{{ route('gallery') }}" class="btn btn-ghost" data-magnetic>Full gallery</a></p>
    @include('partials.lightbox')
</section>
@endif

{{-- ============ COVERAGE / LOCATIONS ============ --}}
<section class="wrap pt-28">
    <div class="relative overflow-hidden rounded-[2.5rem] bg-plum px-8 py-16 text-white sm:px-16" data-reveal="scale">
        <div class="pointer-events-none absolute -right-24 top-1/2 -translate-y-1/2" aria-hidden="true">
            @foreach([220, 340, 460] as $r)<span class="absolute rounded-full border border-accent/30" style="width:{{ $r }}px;height:{{ $r }}px;right:{{ -$r / 2 }}px;top:{{ -$r / 2 }}px;animation: pin-pulse {{ 3 + $loop->index }}s ease-out infinite"></span>@endforeach
        </div>
        <div class="relative grid items-center gap-10 lg:grid-cols-2">
            <div>
                <p class="script text-3xl">Kigali &amp; beyond</p>
                <h2 class="h-lg mt-2">Come to us — or we come to you</h2>
                <p class="mt-5 max-w-lg text-white/70">Visit one of our {{ $locations->count() }} {{ str('studio')->plural($locations->count()) }}, or pin your location and our artists travel to you anywhere in Rwanda. The travel fee is shown instantly.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('locations') }}" class="btn btn-primary" data-magnetic>Find us on the map</a>
                    <a href="{{ route('book') }}" class="btn border border-white/30 text-white hover:bg-white/10">Book a visit</a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 text-center">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6"><p class="text-xs uppercase tracking-[0.25em] text-accent">Inside Kigali</p><p class="mt-3 font-display text-4xl">{{ rwf(setting('travel.fee_kigali', 5000)) }}</p><p class="text-xs text-white/45">{{ usd_ref(setting('travel.fee_kigali', 5000)) }}</p></div>
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6"><p class="text-xs uppercase tracking-[0.25em] text-accent">Outside Kigali</p><p class="mt-3 font-display text-4xl">{{ rwf(setting('travel.fee_outside', 25000)) }}</p><p class="text-xs text-white/45">{{ usd_ref(setting('travel.fee_outside', 25000)) }}</p></div>
            </div>
        </div>
    </div>
</section>

{{-- ============ TESTIMONIALS (carousel) ============ --}}
@if($testimonials->count())
<section class="wrap pt-28" x-data="{ i: 0, n: {{ $testimonials->count() }}, t: null, play() { this.t = setInterval(() => this.i = (this.i + 1) % this.n, 6000) }, stop() { clearInterval(this.t) } }" x-init="play()" @mouseenter="stop()" @mouseleave="play()">
    <div class="mx-auto max-w-3xl text-center" data-reveal>
        <p class="script text-3xl">Kind words</p>
        <div class="relative mt-8 min-h-[16rem]">
            @foreach($testimonials as $k => $t)
                <figure x-show="i === {{ $k }}" x-transition:enter="transition duration-700" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" @if($k) x-cloak @endif class="absolute inset-0">
                    <div class="text-accent" aria-label="{{ $t->rating }} out of 5 stars">{{ str_repeat('★', $t->rating) }}</div>
                    <blockquote class="mt-5 font-display text-3xl leading-snug sm:text-4xl">“{{ $t->quote }}”</blockquote>
                    <figcaption class="mt-6 text-sm uppercase tracking-[0.2em] text-ink/55">{{ $t->name }}@if($t->role) · {{ $t->role }}@endif</figcaption>
                </figure>
            @endforeach
        </div>
        <div class="mt-4 flex justify-center gap-2">@foreach($testimonials as $k => $t)<button type="button" @click="i = {{ $k }}" class="grid h-6 place-items-center px-2" aria-label="Testimonial {{ $k + 1 }}"><span class="block h-2 rounded-full transition-all duration-500" :class="i === {{ $k }} ? 'w-8 bg-brand' : 'w-2 bg-ink/25'"></span></button>@endforeach</div>
    </div>
</section>
@endif

{{-- ============ TEAM ============ --}}
@if($artists->count())
<section class="wrap pt-28">
    <div class="text-center" data-reveal><p class="script text-3xl">The artists</p><h2 class="h-lg mt-2">Meet your make-up team</h2></div>
    <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-3" data-stagger>
        @foreach($artists as $a)
            <div class="group text-center">
                <div class="arch-frame mx-auto max-w-[17rem]"><div class="arch aspect-[4/5] overflow-hidden shadow-xl"><x-media :model="$a" collection="photo" :alt="$a->name" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" /></div></div>
                <h3 class="mt-8 text-3xl">{{ $a->name }}</h3><p class="eyebrow mt-1">{{ $a->role }}</p>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- ============ BLOG ============ --}}
@if($posts->count())
<section class="wrap pt-28">
    <div class="flex flex-wrap items-end justify-between gap-6">
        <div data-reveal><p class="script text-3xl">The journal</p><h2 class="h-lg mt-2">Beauty tips &amp; care</h2></div>
        <a href="{{ route('blog') }}" class="btn btn-ghost" data-reveal>All articles</a>
    </div>
    <div class="mt-14 grid gap-8 md:grid-cols-3" data-stagger>@foreach($posts as $post)<x-post-card :post="$post" />@endforeach</div>
</section>
@endif

{{-- ============ FAQ ============ --}}
<section class="wrap max-w-3xl pt-28">
    <div class="text-center" data-reveal><p class="script text-3xl">Good to know</p><h2 class="h-lg mt-2">Frequently asked questions</h2></div>
    <div class="mt-10 divide-y divide-ink/10 rounded-3xl bg-white px-8 shadow-sm" data-reveal>
        @foreach($faqs as $f)
            <details class="group py-6"><summary class="flex cursor-pointer list-none items-center justify-between gap-6 font-display text-2xl sm:text-3xl">{{ $f['question'] }}<span class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-accent text-xl text-brand transition duration-300 group-open:rotate-45">+</span></summary><p class="mt-4 text-ink/70">{{ $f['answer'] }}</p></details>
        @endforeach
    </div>
</section>
@push('schema')
<script type="application/ld+json">{!! jsonld(['@type' => 'FAQPage', 'mainEntity' => collect($faqs)->map(fn($f) => ['@type' => 'Question', 'name' => $f['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']]])->values()]) !!}</script>
@endpush

{{-- ============ CTA ============ --}}
<section class="wrap pt-28">
    <div class="grain relative overflow-hidden rounded-[2.5rem] bg-brand px-8 py-24 text-center text-white sm:px-16" data-reveal="scale">
        <div class="pointer-events-none absolute -right-20 -top-20 h-80 w-80 rounded-full bg-white/10 blur-2xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-16 h-72 w-72 rounded-full bg-accent/25 blur-3xl"></div>
        <p class="script relative !text-white/80 text-4xl">Your moment awaits</p>
        <h2 class="h-lg relative mx-auto mt-2 max-w-3xl">Ready for your best look yet?</h2>
        <p class="relative mx-auto mt-5 max-w-xl text-white/85">See your exact price in seconds, choose your date, and let us take care of the rest.</p>
        <a href="{{ route('book') }}" class="btn btn-light relative mt-10" data-magnetic>Book your session</a>
    </div>
</section>
@endsection
