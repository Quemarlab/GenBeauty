@extends('layouts.app')
@section('title', 'Sign in')
@section('bare', '1')
@section('noindex', '1')
@section('content')
<x-auth-shell title="Welcome back" subtitle="Sign in">
    @if(session('success'))<p class="notice notice-ok mb-5" role="status">{{ session('success') }}</p>@endif
    @include('auth.google', ['label' => 'Continue with Google'])

    <form action="{{ route('login.attempt') }}" method="POST" x-data="ajaxForm" @submit.prevent="submit($event)" class="space-y-4" novalidate>
        @csrf
        <x-field name="email" label="Email address" type="email" autocomplete="email" required :value="old('email')" />
        <x-field name="password" label="Password" type="password" autocomplete="current-password" required />
        <div class="flex items-center justify-between text-sm">
            <label class="flex cursor-pointer items-center gap-2"><input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-[var(--color-brand)]"> Remember me</label>
            <a href="{{ route('password.request') }}" class="link-u-brand link-u tap">Forgot password?</a>
        </div>
        <p x-show="message" x-cloak x-text="message" class="notice" :class="ok ? 'notice-ok' : 'notice-err'" role="alert"></p>
        <button class="btn btn-primary w-full !py-4" :disabled="busy"><span x-show="!busy">Sign in</span><span x-show="busy" x-cloak>Signing you in…</span></button>
    </form>


    <p class="mt-8 text-center text-ink/65">New to GenBeauty? <a href="{{ route('register') }}" class="link-u-brand link-u font-medium">Create an account</a></p>
    <p class="mt-2 text-center text-sm text-ink/45">Team member? <a href="{{ url('/admin/login') }}" class="link-u tap">Staff sign-in</a></p>
</x-auth-shell>
@endsection
