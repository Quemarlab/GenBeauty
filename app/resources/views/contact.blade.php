@extends('layouts.app')
@section('title', 'Contact & Book a Make-up Artist')
@section('description', 'Book a make-up session or ask a question. Contact '.setting('site.name').' by form, phone, WhatsApp or email.')
@section('content')
<x-page-hero eyebrow="Contact" title="Let's plan your look" lead="Tell us about your day — we usually reply within a few hours." />
<div class="wrap grid gap-12 pt-16 lg:grid-cols-12">
    <div class="lg:col-span-7" data-reveal>
        @if(session('success'))<div class="mb-8 rounded-2xl bg-green-50 p-5 text-green-800" role="status">{{ session('success') }}</div>@endif
        <form action="{{ route('contact.send') }}" method="POST" class="grid gap-5 sm:grid-cols-2">
            @csrf
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
            @foreach([['name', 'Your name', 'text', true], ['email', 'Email', 'email', true], ['phone', 'Phone / WhatsApp', 'tel', false]] as [$n, $l, $t, $req])
                <div><label for="{{ $n }}" class="mb-2 block text-sm font-medium">{{ $l }}@if($req) *@endif</label>
                    <input id="{{ $n }}" name="{{ $n }}" type="{{ $t }}" value="{{ old($n) }}" @required($req) class="field">@error($n)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            @endforeach
            <div><label for="service" class="mb-2 block text-sm font-medium">Service</label>
                <select id="service" name="service" class="field"><option value="">Select a service</option>
                    @foreach($services as $s)<option @selected(old('service', request('service')) === $s->name)>{{ $s->name }}</option>@endforeach</select></div>
            <div class="sm:col-span-2"><label for="message" class="mb-2 block text-sm font-medium">Message *</label>
                <textarea id="message" name="message" rows="6" required class="field" placeholder="Date, location, the look you have in mind…">{{ old('message') }}</textarea>@error('message')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div class="sm:col-span-2"><button class="btn btn-primary" data-magnetic>Send message</button></div>
        </form>
    </div>
    <aside class="space-y-8 lg:col-span-5" data-reveal="right">
        <div class="rounded-3xl bg-white p-8 shadow-sm">
            <h2 class="text-3xl">Studio details</h2>
            <ul class="mt-5 space-y-3 text-ink/75">
                @if($v = setting('contact.email'))<li><strong>Email:</strong> <a class="text-brand" href="mailto:{{ $v }}">{{ $v }}</a></li>@endif
                @if($v = setting('contact.phone'))<li><strong>Phone:</strong> <a class="text-brand" href="tel:{{ preg_replace('/\s+/', '', $v) }}">{{ $v }}</a></li>@endif
                @if($v = setting('contact.hours'))<li><strong>Hours:</strong> {{ $v }}</li>@endif
                @if($v = setting('contact.address'))<li><strong>Address:</strong> {{ $v }}</li>@endif
            </ul>
        </div>
        @if($map = setting('contact.map_embed'))<iframe src="{{ $map }}" title="Map" class="h-72 w-full rounded-3xl border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>@endif
    </aside>
</div>
@endsection
