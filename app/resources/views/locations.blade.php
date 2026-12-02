@extends('layouts.app')
@section('title', 'Our Shops & Locations in Kigali')
@section('description', 'Find '.setting('site.name').' shops and sites on the map and see exactly how long it takes you to get there.')
@section('content')
<x-page-hero eyebrow="Locations" title="Find us — and see how long it takes" lead="Pick a shop or site, then tap “Show my travel time” for an animated route from where you are." />

<section class="wrap pt-14" data-maps x-data="locationsPage({{ Js::from($locations->map->toMap()->values()) }})">
    <div class="grid gap-6 lg:grid-cols-5">
        <div class="space-y-3 lg:col-span-2" data-stagger>
            <template x-for="l in locations" :key="l.id">
                <button type="button" @click="select(l.id)" class="w-full overflow-hidden rounded-3xl border-2 bg-white text-left transition duration-300 hover:-translate-y-1 hover:shadow-xl" :class="selectedId === l.id ? 'border-brand shadow-xl shadow-brand/15' : 'border-transparent shadow-sm'">
                    <img x-show="l.image" :src="l.image" :alt="l.name" class="h-40 w-full object-cover" loading="lazy">
                    <span class="block p-5">
                        <span class="flex items-center justify-between gap-3"><span class="font-display text-3xl" x-text="l.name"></span><span class="rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-widest" :class="l.type === 'shop' ? 'bg-brand/10 text-brand' : 'bg-accent/20 text-ink'" x-text="l.type"></span></span>
                        <span class="mt-1 block text-ink/70" x-text="l.address"></span>
                        <span class="block text-sm text-ink/50" x-text="l.hours"></span>
                        <a x-show="l.phone" :href="'tel:' + (l.phone || '').replace(/\s/g, '')" class="mt-1 block text-sm text-brand" x-text="l.phone" @click.stop></a>
                    </span>
                </button>
            </template>
            @if($locations->isEmpty())<p class="rounded-3xl bg-white p-8 text-ink/60">Locations coming soon.</p>@endif
        </div>

        <div class="lg:col-span-3">
            <div class="lg:sticky lg:top-28">
                <div x-ref="map" class="h-[28rem] w-full overflow-hidden rounded-3xl shadow-xl lg:h-[36rem]" style="z-index:0"></div>
                <div x-show="selected" x-cloak x-transition class="mt-4 rounded-3xl bg-plum p-6 text-white">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div><p class="eyebrow !text-accent">Selected</p><p class="font-display text-3xl" x-text="selected?.name"></p></div>
                        <div class="flex gap-3">
                            <button type="button" class="btn btn-primary" @click="route()" :disabled="locating"><span x-show="!locating">⏱ Show my travel time</span><span x-show="locating" x-cloak>Finding you…</span></button>
                            <a :href="'https://www.google.com/maps/dir/?api=1&destination=' + selected?.lat + ',' + selected?.lng" target="_blank" rel="noopener" class="btn btn-light">Open in Maps</a>
                        </div>
                    </div>
                    <p x-show="geoError" x-text="geoError" class="mt-3 text-sm text-red-200"></p>
                    <div x-show="routeInfo.shown" x-cloak x-transition class="mt-5 grid grid-cols-2 gap-3 text-center">
                        <div class="rounded-2xl bg-white/10 p-4"><p class="font-display text-6xl" x-text="Math.round(routeInfo.minutes)"></p><p class="text-xs uppercase tracking-widest text-white/60">minutes by car</p></div>
                        <div class="rounded-2xl bg-white/10 p-4"><p class="font-display text-6xl" x-text="routeInfo.km.toFixed(1)"></p><p class="text-xs uppercase tracking-widest text-white/60">kilometres</p></div>
                    </div>
                    <p x-show="routeInfo.shown" class="mt-2 text-xs text-white/40">Approximate driving time without live traffic.</p>
                    <a href="{{ route('book') }}" class="btn btn-light mt-5 w-full" x-show="selected">Book at this location</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
