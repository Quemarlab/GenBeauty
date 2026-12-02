@extends('layouts.app')
@section('title', 'Create your account')
@section('bare', '1')
@section('noindex', '1')
@section('content')
<x-auth-shell title="Create your account" subtitle="Join GenBeauty">
    @include('auth.google', ['label' => 'Sign up with Google'])

    <form action="{{ route('register.store') }}" method="POST" x-data="ajaxForm" @submit.prevent="submit($event)" class="space-y-3" novalidate>
        @csrf
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
        <x-field name="name" label="Full name" autocomplete="name" required :value="old('name')" />
        <div class="grid gap-3 sm:grid-cols-2">
            <x-field name="email" label="Email address" type="email" autocomplete="email" required :value="old('email')" />
            <x-field name="phone" label="Phone (optional)" type="tel" autocomplete="tel" :value="old('phone')" />
        </div>
        <div x-data="{ pw: '', get score() { let s = 0; if (this.pw.length >= 10) s++; if (/[a-z]/.test(this.pw) && /[A-Z]/.test(this.pw)) s++; if (/\d/.test(this.pw)) s++; if (/[^A-Za-z0-9]/.test(this.pw) || this.pw.length >= 14) s++; return s; } }" @input="if ($event.target.name === 'password') pw = $event.target.value" class="space-y-3">
            <x-field name="password" label="Password" type="password" autocomplete="new-password" required hint="At least 10 characters, with letters and numbers." />
            <div class="strength flex gap-1.5 px-1" aria-hidden="true">
                @foreach([1, 2, 3, 4] as $i)<span :style="score >= {{ $i }} ? `background: ${['#ef4444', '#f59e0b', '#84cc16', '#16a34a'][score - 1]}` : ''"></span>@endforeach
            </div>
            <x-field name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" required />
        </div>
        <label class="flex cursor-pointer items-start gap-3 pt-2 text-sm text-ink/70">
            <input type="checkbox" name="consent" value="1" class="mt-1 h-4 w-4 shrink-0 accent-[var(--color-brand)]" @checked(old('consent'))>
            <span>I agree to the <a href="{{ url('/terms') }}" target="_blank" class="link-u-brand link-u">Terms</a> and the <a href="{{ url('/privacy-policy') }}" target="_blank" class="link-u-brand link-u">Privacy Policy</a>, including how my details are used for bookings.</span>
        </label>
        <p class="px-1 text-sm text-red-600 dark:text-red-400" x-text="err('consent')">{{ $errors->first('consent') }}</p>
        <p x-show="message" x-cloak x-text="message" class="notice" :class="ok ? 'notice-ok' : 'notice-err'" role="alert"></p>
        <button class="btn btn-primary w-full !py-4" :disabled="busy"><span x-show="!busy">Create account</span><span x-show="busy" x-cloak>Creating your account…</span></button>
    </form>


    <p class="mt-8 text-center text-ink/65">Already have an account? <a href="{{ route('login') }}" class="link-u-brand link-u font-medium">Sign in</a></p>
</x-auth-shell>
@endsection
