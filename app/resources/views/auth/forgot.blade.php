@extends('layouts.app')
@section('title', 'Reset your password')
@section('bare', '1')
@section('noindex', '1')
@section('content')
<x-auth-shell title="Forgot your password?" subtitle="No worries">
    <p class="-mt-3 mb-6 text-ink/65">Enter the email you signed up with and we will send you a link to choose a new password.</p>
    @if(session('success'))<p class="notice notice-ok mb-5" role="status">{{ session('success') }}</p>@endif
    <form action="{{ route('password.email') }}" method="POST" x-data="ajaxForm" @submit.prevent="submit($event)" class="space-y-4" novalidate>
        @csrf
        <x-field name="email" label="Email address" type="email" autocomplete="email" required :value="old('email')" />
        <p x-show="message" x-cloak x-text="message" class="notice" :class="ok ? 'notice-ok' : 'notice-err'" role="alert"></p>
        <button class="btn btn-primary w-full !py-4" :disabled="busy"><span x-show="!busy">Send reset link</span><span x-show="busy" x-cloak>Sending…</span></button>
    </form>
    <p class="mt-8 text-center"><a href="{{ route('login') }}" class="link-u-brand link-u">← Back to sign in</a></p>
</x-auth-shell>
@endsection
