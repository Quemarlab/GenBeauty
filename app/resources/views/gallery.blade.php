@extends('layouts.app')
@section('title', ($current ? $current->title.' — ' : '').'Make-up Gallery & Portfolio')
@section('description', 'Browse the '.setting('site.name').' make-up portfolio: bridal, editorial and event looks, with real before-and-after transformations.')
@section('canonical', route('gallery'))
@section('content')
<x-page-hero eyebrow="Gallery" title="Our work, up close" lead="Real clients, real transformations." />
<section class="wrap pt-14" x-data="gallery({ current: @js($current?->slug), base: @js(route('gallery', [], false)), title: @js('Make-up Gallery & Portfolio | '.setting('site.name', 'GenBeauty')), albums: @js($albums->map(fn($a) => ['slug' => $a->slug, 'title' => $a->title, 'description' => $a->description])->values()) })">
    @if($albums->count())
    <nav class="flex flex-wrap gap-3" aria-label="Albums" data-reveal>
        <a href="{{ route('gallery') }}" @click.prevent="setFilter('all')" class="btn !py-2.5" :class="filter === 'all' ? 'btn-primary' : 'btn-ghost'">All</a>
        @foreach($albums as $a)
            <a href="{{ route('gallery.album', $a->slug) }}" @click.prevent="setFilter('{{ $a->slug }}')" class="btn !py-2.5" :class="filter === '{{ $a->slug }}' ? 'btn-primary' : 'btn-ghost'">{{ $a->title }}</a>
        @endforeach
    </nav>
    <p class="mt-5 min-h-[1.5rem] text-ink/65" x-text="album?.description ?? ''">{{ $current?->description }}</p>
    @endif

    <div class="mt-8 columns-2 gap-5 md:columns-3 lg:columns-4">
        @foreach($items as $i => $g)
            @php $slug = $g->album?->slug ?? ''; @endphp
            <div x-show="matches('{{ $slug }}')" @if($current && $current->slug !== $slug) x-cloak @endif
                 x-transition:enter="transition duration-500 ease-out" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                 class="mb-5 break-inside-avoid">
                @if($g->getFirstMediaUrl('before'))
                    <div class="overflow-hidden rounded-2xl" x-data="compare">
                        <div x-ref="box" class="relative aspect-[3/4] cursor-ew-resize select-none overflow-hidden" @mousemove="$event.buttons && move($event)" @touchmove.passive="move($event)" @click="move($event)">
                            <img src="{{ $g->getFirstMediaUrl('image', 'thumb') }}" alt="After: {{ $g->alt_text ?: $g->title }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                            <img src="{{ $g->getFirstMediaUrl('before', 'thumb') }}" alt="Before: {{ $g->alt_text ?: $g->title }}" class="absolute inset-0 h-full w-full object-cover" :style="`clip-path: inset(0 ${100 - pos}% 0 0)`" loading="lazy">
                            <div class="absolute inset-y-0 w-0.5 bg-white shadow" :style="`left:${pos}%`"><span class="absolute top-1/2 -ml-4 -mt-4 grid h-8 w-8 place-items-center rounded-full bg-white text-xs shadow-lg">⇆</span></div>
                            <span class="absolute left-3 top-3 rounded-full bg-black/50 px-3 py-1 text-xs text-white">Before</span><span class="absolute right-3 top-3 rounded-full bg-black/50 px-3 py-1 text-xs text-white">After</span>
                        </div>
                    </div>
                @else
                    <button type="button" data-g data-album="{{ $slug }}" data-full="{{ $g->getFirstMediaUrl('image', 'large') }}" data-alt="{{ $g->alt_text ?: $g->title }}"
                            @click="openAt($el)" class="group relative block w-full overflow-hidden rounded-2xl" aria-label="Open photo: {{ $g->title }}">
                        <x-media :model="$g" collection="image" conversion="thumb" :alt="$g->alt_text ?: $g->title ?: 'Make-up look'" class="w-full object-cover transition duration-700 group-hover:scale-105 {{ ['aspect-[3/4]', 'aspect-square', 'aspect-[4/5]'][$i % 3] }}" />
                        <span class="absolute inset-0 grid place-items-center bg-plum/0 text-white opacity-0 transition duration-500 group-hover:bg-plum/40 group-hover:opacity-100"><span class="rounded-full border border-white/70 px-5 py-2 text-xs uppercase tracking-[0.25em]">View</span></span>
                    </button>
                @endif
            </div>
        @endforeach
    </div>
    @if($items->isEmpty())<p class="mt-16 text-center text-ink/60">Photos coming soon — check back shortly.</p>@endif
    @include('partials.lightbox')
</section>
@endsection
