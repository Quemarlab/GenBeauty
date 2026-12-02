@extends('layouts.app')
@section('title', ($current ? $current->name.' — ' : '').'Beauty Blog: Make-up Tips & Skincare Advice')
@section('description', $current?->description ?: 'Make-up tutorials, skincare routines and beauty advice from the professional artists at '.setting('site.name').'.')
@if($posts->currentPage() > 1)@section('canonical', url()->current().'?page='.$posts->currentPage())@endif
@section('content')
<x-page-hero eyebrow="The journal" :title="$current?->name ?? 'Beauty tips & care'" lead="Advice from professional make-up artists on looking and feeling your best." />
<div class="wrap pt-14">
    @if($categories->count())
    <nav class="flex flex-wrap gap-3" aria-label="Categories" data-reveal>
        <a href="{{ route('blog') }}" class="btn {{ $current ? 'btn-ghost' : 'btn-primary' }} !py-2.5">All</a>
        @foreach($categories as $c)<a href="{{ route('blog.category', $c->slug) }}" class="btn {{ $current?->id === $c->id ? 'btn-primary' : 'btn-ghost' }} !py-2.5">{{ $c->name }}</a>@endforeach
    </nav>
    @endif
    <div class="mt-10 grid gap-8 md:grid-cols-2 lg:grid-cols-3" data-stagger>@forelse($posts as $post)<x-post-card :post="$post" />@empty<p class="text-ink/60">No articles yet.</p>@endforelse</div>
    <div class="mt-14">{{ $posts->links() }}</div>
</div>
@endsection
