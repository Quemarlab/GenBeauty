@extends('layouts.app')
@section('title', 'Choose a new password')
@section('bare', '1')
@section('noindex', '1')
@section('content')
<x-auth-shell title="Choose a new password" subtitle="Almost done">
    <form action="{{ route('password.update') }}" method="POST" x-data="ajaxForm" @submit.prevent="submit($event)" class="space-y-4" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-field name="email" label="Email address" type="email" autocomplete="email" required :value="$email" readonly />
        <x-field name="password" label="New password" type="password" autocomplete="new-password" required hint="At least 10 characters, with letters and numbers." />
        <x-field name="password_confirmation" label="Confirm new password" type="password" autocomplete="new-password" required />
        <p x-show="message" x-cloak x-text="message" class="notice" :class="ok ? 'notice-ok' : 'notice-err'" role="alert"></p>
        <button class="btn btn-primary w-full !py-4" :disabled="busy"><span x-show="!busy">Update password</span><span x-show="busy" x-cloak>Saving…</span></button>
    </form>
</x-auth-shell>
@endsection
