@extends('layouts.app')
@section('title', 'Booking received')
@section('noindex', '1')
@section('content')
<section class="wrap flex min-h-[80svh] max-w-3xl flex-col justify-center pb-16 pt-40">
    <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-green-100 text-4xl text-green-700" data-reveal="scale">✓</div>
    <h1 class="h-lg mt-6 text-center" data-reveal>{{ $booking->kind === 'request' ? 'Quote request received' : 'Booking received' }}</h1>
    <p class="mt-3 text-center text-ink/70" data-reveal data-delay="0.2">Thank you, {{ $booking->customer_name }}. We will confirm by phone or WhatsApp shortly.</p>

    <div class="mt-10 rounded-3xl bg-white p-8 shadow-sm" data-reveal>
        <p class="text-center text-sm uppercase tracking-widest text-ink/50">Your reference</p>
        <p class="text-center font-display text-6xl text-brand">{{ $booking->reference }}</p>
        <dl class="mt-8 grid gap-4 text-sm sm:grid-cols-2">
            <div><dt class="text-ink/50">When</dt><dd class="font-semibold">{{ $booking->event_date->format('l, F j, Y') }}{{ $booking->event_time ? ' at '.substr($booking->event_time, 0, 5) : '' }}</dd></div>
            <div><dt class="text-ink/50">Where</dt><dd class="font-semibold">{{ $booking->mode === 'home' ? 'We come to you: '.$booking->address.($booking->in_kigali ? ' (Kigali)' : ' (outside Kigali)') : ($booking->location?->name.' — '.$booking->address) }}</dd></div>
            <div><dt class="text-ink/50">People</dt><dd class="font-semibold">{{ $booking->people_count }}</dd></div>
            <div><dt class="text-ink/50">{{ $booking->pricing_type === 'package' ? 'Package' : 'Custom price' }}</dt><dd class="font-semibold">{{ $booking->package?->name ?? 'Custom' }}</dd></div>
        </dl>
        <ul class="mt-6 divide-y divide-ink/10 text-sm">
            @foreach($booking->items['lines'] ?? [] as $l)<li class="flex justify-between py-2"><span>{{ $l['label'] }} <span class="text-ink/50">{{ $l['detail'] ?? '' }}</span></span><span>{{ number_format($l['amount']) }}</span></li>@endforeach
            @if($booking->discount)<li class="flex justify-between py-2 text-green-700"><span>Group discount</span><span>− {{ number_format($booking->discount) }}</span></li>@endif
            @if($booking->travel_fee)<li class="flex justify-between py-2"><span>Travel</span><span>{{ number_format($booking->travel_fee) }}</span></li>@endif
        </ul>
        <div class="mt-4 flex items-end justify-between border-t border-ink/10 pt-4"><span class="text-ink/60">Total (pay in RWF)</span><span class="text-right"><span class="block font-display text-4xl text-brand">{{ rwf($booking->total) }}</span><span class="text-sm text-ink/50">{{ usd_ref($booking->total) }} (reference)</span></span></div>
    </div>
    <div class="mt-8 flex flex-wrap justify-center gap-4"><a href="{{ route('home') }}" class="btn btn-ghost">Back to home</a><a href="{{ route('blog') }}" class="btn btn-primary">Read beauty tips</a></div>
</section>
@endsection
