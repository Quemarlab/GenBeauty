@extends('layouts.app')
@section('title', 'Contact & Book a Make-up Artist')
@section('description', 'Book a make-up session or ask a question. Contact '.setting('site.name').' by form, phone, WhatsApp or email.')
@section('content')
<x-page-hero eyebrow="Contact" title="Let's plan your look" lead="Tell us about your day — we usually reply within a few hours." />
<div class="wrap grid gap-12 pt-16 lg:grid-cols-12">
    <div class="lg:col-span-7" data-reveal>
        @if(session('success'))<p class="notice notice-ok mb-6" role="status">{{ session('success') }}</p>@endif
        <form action="{{ route('contact.send') }}" method="POST" x-data="ajaxForm" @submit.prevent="submit($event)" class="grid gap-x-5 gap-y-3 sm:grid-cols-2" novalidate>
            @csrf
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
            <x-field name="name" label="Your name" autocomplete="name" required :value="auth()->user()?->name ?? old('name')" />
            <x-field name="email" label="Email" type="email" autocomplete="email" required :value="auth()->user()?->email ?? old('email')" />
            <x-field name="phone" label="Phone / WhatsApp" type="tel" autocomplete="tel" :value="auth()->user()?->phone ?? old('phone')" />
            <div class="space-y-1.5">
                <div class="ff"><select id="f-service" name="service" class="field !h-[3.6rem] !rounded-2xl !pb-2 !pt-6"><option value="">Choose a service</option>@foreach($services as $s)<option @selected(old('service', request('service')) === $s->name)>{{ $s->name }}</option>@endforeach</select>
                    <span class="pointer-events-none absolute left-5 top-2 text-[0.66rem] uppercase tracking-[0.16em] text-brand">Interested in</span></div>
                <p class="min-h-[1.1rem]"></p>
            </div>
            <div class="space-y-1.5 sm:col-span-2">
                <div class="ff"><textarea id="f-message" name="message" rows="5" required placeholder=" " class="w-full rounded-2xl border border-ink/15 bg-white px-5 pb-3 pt-7 text-base outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/15" :class="err('message') && 'border-red-500'">{{ old('message') }}</textarea>
                    <label for="f-message" >Your message — date, location, the look you have in mind… *</label></div>
                <p class="min-h-[1.1rem] px-1 text-sm text-red-600 dark:text-red-400" x-text="err('message') ?? @js($errors->first('message'))">{{ $errors->first('message') }}</p>
            </div>
            <div class="sm:col-span-2">
                <label class="flex cursor-pointer items-start gap-3 text-sm text-ink/70"><input type="checkbox" name="consent" value="1" class="mt-1 h-4 w-4 shrink-0 accent-[var(--color-brand)]" @checked(old('consent'))>
                    <span>I agree to the <a href="{{ url('/privacy-policy') }}" target="_blank" class="link-u-brand link-u">Privacy Policy</a> — you may use my details to reply to this message.</span></label>
                <p class="mt-1 px-1 text-sm text-red-600 dark:text-red-400" x-text="err('consent') ?? @js($errors->first('consent'))">{{ $errors->first('consent') }}</p>
            </div>
            <div class="sm:col-span-2">
                <p x-show="message" x-cloak x-text="message" class="notice mb-4" :class="ok ? 'notice-ok' : 'notice-err'" role="alert"></p>
                <button class="btn btn-primary" data-magnetic :disabled="busy"><span x-show="!busy">Send message</span><span x-show="busy" x-cloak>Sending…</span></button>
            </div>
        </form>
    </div>
    <aside class="space-y-8 lg:col-span-5" data-reveal="right">
        <div class="rounded-3xl bg-white p-8 shadow-sm">
            <h2 class="text-3xl">Studio details</h2>
            <ul class="mt-5 space-y-3 text-ink/75">
                @if($v = setting('contact.email'))<li class="flex flex-wrap items-center gap-x-2"><strong>Email:</strong> <a class="tap text-brand" href="mailto:{{ $v }}">{{ $v }}</a></li>@endif
                @if($v = setting('contact.phone'))<li class="flex flex-wrap items-center gap-x-2"><strong>Phone:</strong> <a class="tap text-brand" href="tel:{{ preg_replace('/\s+/', '', $v) }}">{{ $v }}</a></li>@endif
                @if($v = setting('contact.hours'))<li><strong>Hours:</strong> {{ $v }}</li>@endif
                @if($v = setting('contact.address'))<li><strong>Address:</strong> {{ $v }}</li>@endif
            </ul>
        </div>
        @if($map = setting('contact.map_embed'))<iframe src="{{ $map }}" title="Map" class="h-72 w-full rounded-3xl border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>@endif
    </aside>
</div>
@endsection
