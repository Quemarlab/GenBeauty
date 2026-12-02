@extends('layouts.app')
@section('title', ($current ? $current->title.' — ' : '').'Make-up Gallery & Portfolio')
@section('description', 'Browse the '.setting('site.name').' make-up portfolio: bridal, editorial and event looks, with real before-and-after transformations.')
@section('content')
<x-page-hero eyebrow="Gallery" :title="$current?->title ?? 'Our work, up close'" :lead="$current?->description ?? 'Real clients, real transformations.'" />
<section class="wrap pt-14" x-data="lightbox" x-init="items = {{ Js::from($items->map(fn($g) => ['src' => $g->getFirstMediaUrl('image', 'large'), 'alt' => $g->alt_text ?: $g->title])) }}">
    @if($albums->count())
    <nav class="flex flex-wrap gap-3" aria-label="Albums" data-reveal>
        <a href="{{ route('gallery') }}" class="btn {{ $current ? 'btn-ghost' : 'btn-primary' }} !py-2.5">All</a>
        @foreach($albums as $a)<a href="{{ route('gallery.album', $a->slug) }}" class="btn {{ $current?->id === $a->id ? 'btn-primary' : 'btn-ghost' }} !py-2.5">{{ $a->title }}</a>@endforeach
    </nav>
    @endif

    @forelse($items as $i => $g)
        @if($loop->first)<div class="mt-10 columns-2 gap-5 md:columns-3 lg:columns-4" data-stagger>@endif
        @if($g->getFirstMediaUrl('before'))
            <div class="mb-5 break-inside-avoid overflow-hidden rounded-2xl" x-data="compare">
                <div x-ref="box" class="relative aspect-[3/4] cursor-ew-resize select-none overflow-hidden" @mousemove="$event.buttons && move($event)" @touchmove.passive="move($event)" @click="move($event)">
                    <img src="{{ $g->getFirstMediaUrl('image', 'thumb') }}" alt="After: {{ $g->alt_text ?: $g->title }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                    <img src="{{ $g->getFirstMediaUrl('before', 'thumb') }}" alt="Before: {{ $g->alt_text ?: $g->title }}" class="absolute inset-0 h-full w-full object-cover" :style="`clip-path: inset(0 ${100 - pos}% 0 0)`" loading="lazy">
                    <div class="absolute inset-y-0 w-0.5 bg-white shadow" :style="`left:${pos}%`"><span class="absolute top-1/2 -ml-4 -mt-4 grid h-8 w-8 place-items-center rounded-full bg-white text-xs shadow-lg">⇆</span></div>
                    <span class="absolute left-3 top-3 rounded-full bg-black/50 px-3 py-1 text-xs text-white">Before</span><span class="absolute right-3 top-3 rounded-full bg-black/50 px-3 py-1 text-xs text-white">After</span>
                </div>
            </div>
        @else
            <button type="button" @click="show({{ $i }})" class="mb-5 block w-full break-inside-avoid overflow-hidden rounded-2xl" aria-label="Open photo">
                <x-media :model="$g" collection="image" conversion="thumb" :alt="$g->alt_text ?: $g->title ?: 'Make-up look'" class="w-full object-cover transition duration-700 hover:scale-105 {{ ['aspect-[3/4]', 'aspect-square', 'aspect-[4/5]'][$i % 3] }}" />
            </button>
        @endif
        @if($loop->last)</div>@endif
    @empty
        <p class="mt-16 text-center text-ink/60">Photos coming soon — check back shortly.</p>
    @endforelse
    @include('partials.lightbox')
</section>
@endsection
