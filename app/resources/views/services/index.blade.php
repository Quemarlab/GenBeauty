@extends('layouts.app')
@section('title', 'Make-up Services & Prices')
@section('description', 'Explore bridal, event, editorial and everyday make-up services by '.setting('site.name').'. See what each includes and book online.')
@section('content')
<x-page-hero eyebrow="Services" title="Make-up services made for you" lead="From soft everyday glam to full bridal artistry — choose the look, we'll handle the rest." />
<div class="wrap space-y-20 pt-20">
    @foreach($groups as $group => $items)
        <section>
            <h2 class="h-lg" data-reveal>{{ $group }}</h2>
            <div class="mt-10 grid gap-8 md:grid-cols-2 lg:grid-cols-3" data-stagger>@foreach($items as $service)<x-service-card :service="$service" />@endforeach</div>
        </section>
    @endforeach
</div>
@push('schema')
<script type="application/ld+json">{!! jsonld(['@type' => 'ItemList', 'itemListElement' => $services->values()->map(fn($s, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'url' => route('services.show', $s->slug), 'name' => $s->name])]) !!}</script>
@endpush
@endsection
