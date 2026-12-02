@extends('layouts.app')
@section('title', $q ? 'Search: '.$q : 'Search')
@section('noindex', '1')
@section('content')
<x-page-hero eyebrow="Search" title="Find anything" lead="Services, prices, articles, photos and places — all in one search." />
<div class="wrap max-w-4xl pt-12">
    <form action="{{ route('search') }}" method="GET" role="search" class="relative">
        <label for="q" class="sr-only">Search the site</label>
        <input id="q" name="q" value="{{ $q }}" placeholder="Try “bridal”, “prices” or “skincare”…" autocomplete="off" class="field !rounded-full !py-4 !pl-14 !pr-32 text-lg">
        <svg class="pointer-events-none absolute left-5 top-1/2 h-6 w-6 -translate-y-1/2 text-ink/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <button class="btn btn-primary absolute right-2 top-1/2 -translate-y-1/2 !py-2.5">Search</button>
    </form>

    @if($q && ! $isSuggestion && ! count($groups))
        <div class="mt-12 rounded-3xl bg-white p-10 text-center">
            <p class="font-display text-4xl">Nothing found for “{{ $q }}”</p>
            <p class="mt-2 text-ink/60">Check the spelling, try a shorter word, or browse our <a href="{{ route('services') }}" class="link-u-brand link-u">services</a> and <a href="{{ route('blog') }}" class="link-u-brand link-u">journal</a>.</p>
        </div>
    @endif

    @foreach($groups as $g)
        <section class="mt-10">
            <h2 class="eyebrow">{{ $g['label'] }}</h2>
            <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach($g['items'] as $it)
                    <li class="min-w-0"><a href="{{ $it['url'] }}" class="group flex min-w-0 items-center gap-4 rounded-2xl bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
                        @if(!empty($it['image']))<img src="{{ $it['image'] }}" alt="" class="h-16 w-16 shrink-0 rounded-xl object-cover" loading="lazy">@else<span class="grid h-16 w-16 shrink-0 place-items-center rounded-xl bg-blush font-display text-2xl text-brand">{{ mb_substr($it['title'], 0, 1) }}</span>@endif
                        <span class="min-w-0"><span class="block truncate font-display text-2xl group-hover:text-brand">{{ $it['title'] }}</span><span class="block truncate text-sm text-ink/55">{{ $it['subtitle'] }}</span></span>
                    </a></li>
                @endforeach
            </ul>
        </section>
    @endforeach
</div>
@endsection
