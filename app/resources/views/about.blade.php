@extends('layouts.app')
@section('title', $page?->meta_title ?: 'About Us')
@section('description', $page?->meta_description ?: 'Meet the professional make-up artists behind '.setting('site.name').'.')
@section('content')
<x-page-hero eyebrow="About" title="The artists behind the brushes" />
@if($page)@include('partials.blocks', ['blocks' => $page->blocks ?? []])@endif
@if($artists->count())
<section class="wrap pt-20"><h2 class="h-lg" data-reveal>Meet the team</h2>
    <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
        @foreach($artists as $a)
            <div class="card text-center"><div class="aspect-[4/5] overflow-hidden"><x-media :model="$a" collection="photo" :alt="$a->name" class="h-full w-full object-cover transition duration-700 hover:scale-105" /></div>
                <div class="p-6"><h3 class="text-3xl">{{ $a->name }}</h3><p class="eyebrow mt-1">{{ $a->role }}</p><p class="mt-3 text-sm text-ink/70">{{ $a->bio }}</p>
                @if($a->instagram)<a href="https://instagram.com/{{ ltrim($a->instagram, '@') }}" target="_blank" rel="noopener" class="mt-3 inline-block text-sm text-brand">{{ '@'.ltrim($a->instagram, '@') }}</a>@endif</div></div>
        @endforeach
    </div></section>
@endif
@endsection
