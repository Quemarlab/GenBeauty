@extends('layouts.app')
@section('title', ($current ? $current->name.' — ' : '').'Beauty Blog: Make-up Tips & Skincare Advice')
@section('description', $current?->description ?: 'Make-up tutorials, skincare routines and beauty advice from the professional artists at '.setting('site.name').'.')
@if($posts->currentPage() > 1)@section('canonical', url()->current().'?page='.$posts->currentPage())@endif
@section('content')
<x-page-hero eyebrow="The journal" :title="$current?->name ?? 'Beauty tips & care'" lead="Advice from professional make-up artists on looking and feeling your best." />
<div class="wrap pt-14" x-data="listing({ base: @js(route('blog', [], false)), categoryPath: 'category', current: @js($current?->slug), title: @js('Beauty Blog: Make-up Tips & Skincare Advice | '.setting('site.name', 'GenBeauty')), categories: @js($categories->mapWithKeys(fn($c) => [$c->slug => ['name' => $c->name, 'description' => $c->description]])) })">
    @if($categories->count())
    <nav class="flex flex-wrap gap-3" aria-label="Categories" data-reveal>
        <a href="{{ route('blog') }}" @click.prevent="go('all')" class="btn !py-2.5" :class="current === 'all' ? 'btn-primary' : 'btn-ghost'">All</a>
        @foreach($categories as $c)
            <a href="{{ route('blog.category', $c->slug) }}" @click.prevent="go('{{ $c->slug }}')" class="btn !py-2.5" :class="current === '{{ $c->slug }}' ? 'btn-primary' : 'btn-ghost'">{{ $c->name }}</a>
        @endforeach
    </nav>
    <p class="mt-5 min-h-[1.5rem] text-ink/65" x-text="categories[current]?.description ?? ''">{{ $current?->description }}</p>
    @endif
    <div x-ref="results" @click="paginate($event)" class="mt-8 transition-opacity duration-300" :class="loading && 'pointer-events-none opacity-40'" aria-live="polite">
        @include('blog._list')
    </div>
</div>
@endsection
