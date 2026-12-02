@props(['label' => 'Continue with Google'])
@php $enabled = \App\Http\Controllers\SocialController::enabled(); @endphp
{{-- Always shown, above the email form, so signing in with Google is the easiest path. --}}
<div x-data="{ soon: false }" class="mb-2 space-y-3">
    @if($enabled)
        <a href="{{ route('auth.google') }}" class="btn-google" data-magnetic>@include('auth.google-logo') {{ $label }}</a>
    @else
        <button type="button" class="btn-google" @click="soon = true">@include('auth.google-logo') {{ $label }}</button>
        <p x-show="soon" x-cloak x-transition class="notice notice-err" role="status">Google sign-in is being set up and will be available very soon. Please continue with your email for now.</p>
    @endif
    <p class="text-center text-xs text-ink/45">By continuing you agree to our <a href="{{ url('/terms') }}" class="link-u">Terms</a> and <a href="{{ url('/privacy-policy') }}" class="link-u">Privacy Policy</a>.</p>
</div>
<div class="divider-or my-6">or use your email</div>
