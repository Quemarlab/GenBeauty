@extends('layouts.app')
@section('title', $service->meta_title ?: $service->name)
@section('description', $service->meta_description ?: $service->short_description)
@section('og_image', $service->getFirstMediaUrl('image', 'card'))
@section('content')
<x-page-hero :eyebrow="$service->category" :title="$service->name" :lead="$service->short_description" />
<div class="wrap grid gap-12 pt-16 lg:grid-cols-12">
    <article class="lg:col-span-8">
        <div class="aspect-[16/10] overflow-hidden rounded-3xl" data-reveal="scale"><x-media :model="$service" collection="image" conversion="card" :alt="$service->name" :eager="true" /></div>
        <div class="prose-gb mt-10" data-reveal>{!! $service->description !!}</div>
    </article>
    <aside class="lg:col-span-4">
        <div class="sticky top-28 rounded-3xl bg-white p-8 shadow-lg" data-reveal="right">
            @if($service->price_from)<p class="text-sm text-ink/60">Starting from</p><p class="font-display text-6xl text-brand">${{ number_format($service->price_from, 0) }}</p>@endif
            @if($service->duration_minutes)<p class="mt-2 text-ink/70">About {{ $service->duration_minutes }} minutes</p>@endif
            <a href="{{ route('contact', ['service' => $service->name]) }}" class="btn btn-primary mt-8 w-full" data-magnetic>Book this service</a>
        </div>
    </aside>
</div>
@if($others->count())
<section class="wrap pt-24"><h2 class="h-lg" data-reveal>You may also like</h2>
    <div class="mt-10 grid gap-8 md:grid-cols-3" data-stagger>@foreach($others as $s)<x-service-card :service="$s" />@endforeach</div></section>
@endif
@push('schema')
<script type="application/ld+json">{!! jsonld(array_filter(['@type' => 'Service', 'name' => $service->name, 'description' => $service->short_description, 'url' => url()->current(), 'provider' => ['@type' => 'BeautySalon', 'name' => setting('site.name'), 'url' => url('/')], 'category' => $service->category, 'offers' => $service->price_from ? ['@type' => 'Offer', 'price' => $service->price_from, 'priceCurrency' => 'USD'] : null])) !!}</script>
@endpush
@endsection
