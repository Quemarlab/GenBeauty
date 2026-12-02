@extends('layouts.app')
@section('title', 'My account')
@section('noindex', '1')
@section('content')
<section class="grain relative overflow-hidden bg-blush pb-14 pt-36 sm:pt-44">
    <div class="pointer-events-none absolute -right-20 -top-20 h-80 w-80 rounded-full bg-accent/25 blur-3xl"></div>
    <div class="wrap relative flex flex-wrap items-center gap-6">
        @if($user->avatar)<img src="{{ $user->avatar }}" alt="" referrerpolicy="no-referrer" class="h-20 w-20 rounded-full border-2 border-accent object-cover shadow-lg">
        @else<span class="grid h-20 w-20 place-items-center rounded-full bg-brand font-display text-3xl text-white shadow-lg">{{ $user->initials() }}</span>@endif
        <div>
            <p class="script text-3xl">Welcome back</p>
            <h1 class="font-display text-4xl sm:text-5xl">{{ $user->name }}</h1>
            <p class="mt-1 flex flex-wrap items-center gap-x-3 text-sm text-ink/60">{{ $user->email }}
                @if($user->email_verified_at)<span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900/40 dark:text-green-300">✓ Verified</span>
                @else<span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">Email not verified</span>@endif
            </p>
        </div>
        <div class="ml-auto flex gap-3">
            <a href="{{ route('book') }}" class="btn btn-primary" data-magnetic>New booking</a>
            <form action="{{ route('logout') }}" method="POST" x-data="ajaxForm({ reset: false })" @submit.prevent="submit($event)">@csrf<button class="btn btn-ghost">Sign out</button></form>
        </div>
    </div>
</section>

<div class="wrap pt-10" x-data="{ tab: (location.hash || '#bookings').slice(1) }" @hashchange.window="tab = (location.hash || '#bookings').slice(1)">
    @if(session('success'))<p class="notice notice-ok mb-6" role="status">{{ session('success') }}</p>@endif
    @unless($user->email_verified_at)
        <div class="notice mb-6 flex flex-wrap items-center justify-between gap-3 bg-amber-50 text-amber-900 dark:bg-amber-950/40 dark:text-amber-200" x-data="ajaxForm({ reset: false })">
            <span>Please verify your email so we can link your earlier bookings and keep your account safe.</span>
            <form action="{{ route('verification.send') }}" method="POST" @submit.prevent="submit($event)" class="flex items-center gap-3">@csrf
                <span x-show="message" x-text="message" class="text-sm"></span><button class="btn btn-ghost !px-5 !py-2" :disabled="busy">Resend email</button></form>
        </div>
    @endunless

    <nav class="flex flex-wrap gap-2 border-b border-ink/10 pb-4" role="tablist" aria-label="Account sections">
        @foreach(['bookings' => 'My bookings', 'profile' => 'Profile & password', 'privacy' => 'Privacy & data'] as $k => $label)
            <a href="#{{ $k }}" role="tab" class="rounded-full px-5 py-2.5 text-sm font-medium transition" :class="tab === '{{ $k }}' ? 'bg-brand text-white shadow' : 'text-ink/65 hover:bg-blush'">{{ $label }}</a>
        @endforeach
    </nav>

    {{-- ===== bookings ===== --}}
    <section x-show="tab === 'bookings'" class="mt-8">
        @forelse($bookings as $b)
            <article class="mb-5 grid gap-5 rounded-3xl bg-white p-6 shadow-sm transition hover:shadow-lg sm:grid-cols-[1fr_auto] sm:items-center" data-reveal>
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-display text-3xl text-brand">{{ $b->reference }}</span>
                        <span class="rounded-full px-3 py-1 text-xs font-medium uppercase tracking-widest {{ ['pending' => 'bg-amber-100 text-amber-800', 'confirmed' => 'bg-blue-100 text-blue-800', 'completed' => 'bg-green-100 text-green-800', 'cancelled' => 'bg-gray-200 text-gray-700'][$b->status] }}">{{ $b->kind === 'request' && $b->status === 'pending' ? 'Quote requested' : $b->status }}</span>
                        <span class="rounded-full px-3 py-1 text-xs font-medium uppercase tracking-widest {{ ['paid' => 'bg-green-100 text-green-800', 'partial' => 'bg-amber-100 text-amber-800', 'unpaid' => 'bg-red-100 text-red-800'][$b->payment_status] }}">{{ $b->payment_status }}</span>
                    </div>
                    <p class="mt-2 text-lg">{{ $b->event_date->format('l, F j, Y') }}{{ $b->event_time ? ' · '.substr($b->event_time, 0, 5) : '' }}</p>
                    <p class="text-sm text-ink/60">{{ $b->mode === 'home' ? 'We come to you — '.$b->address : ($b->location?->name ?? 'At our shop') }} · {{ $b->people_count }} {{ str('person')->plural($b->people_count) }} · {{ $b->package?->name ?? 'Custom price' }}</p>
                </div>
                <div class="text-left sm:text-right">
                    <p class="font-display text-3xl">{{ rwf($b->total) }}</p>
                    <p class="text-xs text-ink/45">{{ usd_ref($b->total) }} reference @if($b->balance > 0 && $b->status !== 'cancelled') · due {{ rwf($b->balance) }}@endif</p>
                    <a href="{{ $b->view_url }}" class="link-u-brand link-u mt-2 inline-block text-sm font-medium">View details →</a>
                </div>
            </article>
        @empty
            <div class="rounded-3xl bg-white p-12 text-center" data-reveal>
                <p class="font-display text-4xl">No bookings yet</p>
                <p class="mx-auto mt-2 max-w-md text-ink/60">When you book, it appears here so you can follow its status and payment — and book again in one tap.</p>
                <a href="{{ route('book') }}" class="btn btn-primary mt-6">Book your look</a>
            </div>
        @endforelse
    </section>

    {{-- ===== profile ===== --}}
    <section x-show="tab === 'profile'" x-cloak class="mt-8 grid gap-8 lg:grid-cols-2">
        <form action="{{ route('account.update') }}" method="POST" x-data="ajaxForm({ reset: false, toast: true })" @submit.prevent="submit($event)" class="space-y-4 rounded-3xl bg-white p-8 shadow-sm" novalidate>
            @csrf <h2 class="text-3xl">Your details</h2>
            <x-field name="name" label="Full name" :value="$user->name" required autocomplete="name" />
            <x-field name="phone" label="Phone" type="tel" :value="$user->phone" autocomplete="tel" />
            <x-field name="email" label="Email (cannot be changed here)" type="email" :value="$user->email" readonly />
            <p x-show="message" x-cloak x-text="message" class="notice" :class="ok ? 'notice-ok' : 'notice-err'"></p>
            <button class="btn btn-primary" :disabled="busy">Save changes</button>
        </form>
        <form action="{{ route('account.password') }}" method="POST" x-data="ajaxForm({ toast: true })" @submit.prevent="submit($event)" class="space-y-4 rounded-3xl bg-white p-8 shadow-sm" novalidate>
            @csrf <h2 class="text-3xl">{{ $hasPassword ? 'Change password' : 'Set a password' }}</h2>
            @unless($hasPassword)<p class="-mt-2 text-sm text-ink/60">You signed in with Google. Add a password if you also want to sign in with your email.</p>@endunless
            @if($hasPassword)<x-field name="current_password" label="Current password" type="password" autocomplete="current-password" required />@endif
            <x-field name="password" label="New password" type="password" autocomplete="new-password" required hint="At least 10 characters, with letters and numbers." />
            <x-field name="password_confirmation" label="Confirm new password" type="password" autocomplete="new-password" required />
            <p x-show="message" x-cloak x-text="message" class="notice" :class="ok ? 'notice-ok' : 'notice-err'"></p>
            <button class="btn btn-primary" :disabled="busy">Update password</button>
        </form>
    </section>

    {{-- ===== privacy ===== --}}
    <section x-show="tab === 'privacy'" x-cloak class="mt-8 grid gap-8 lg:grid-cols-2">
        <div class="rounded-3xl bg-white p-8 shadow-sm">
            <h2 class="text-3xl">Download my data</h2>
            <p class="mt-2 text-ink/65">Get a copy of everything we hold about you — your details, bookings and messages — as a file you can keep.</p>
            <a href="{{ route('account.export') }}" class="btn btn-ghost mt-6">Download my data (JSON)</a>
            <p class="mt-6 text-sm text-ink/55">Read how we use your information in our <a href="{{ url('/privacy-policy') }}" class="link-u-brand link-u">Privacy Policy</a>.
                <button type="button" class="link-u-brand link-u" @click="$dispatch('open-consent')">Cookie settings</button></p>
        </div>
        <form action="{{ route('account.destroy') }}" method="POST" x-data="ajaxForm({ reset: false })" @submit.prevent="submit($event)" class="space-y-4 rounded-3xl border border-red-200 bg-white p-8 shadow-sm dark:border-red-900/60" novalidate>
            @csrf <h2 class="text-3xl text-red-700 dark:text-red-400">Delete my account</h2>
            <p class="text-ink/65">This removes your account and sign-in. Past bookings are kept by the business for accounting, but are no longer linked to you. This cannot be undone.</p>
            @if($hasPassword)<x-field name="password" label="Your password" type="password" autocomplete="current-password" required />@endif
            <x-field name="confirm" label='Type DELETE to confirm' required autocomplete="off" />
            <p x-show="message" x-cloak x-text="message" class="notice" :class="ok ? 'notice-ok' : 'notice-err'"></p>
            <button class="btn bg-red-600 text-white hover:bg-red-700" :disabled="busy">Permanently delete my account</button>
        </form>
    </section>
</div>
@endsection
