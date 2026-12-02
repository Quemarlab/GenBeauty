@props(['name', 'label', 'type' => 'text', 'autocomplete' => null, 'required' => false, 'value' => null, 'hint' => null, 'readonly' => false])
{{-- Floating-label input. Shows the server's error text if JS is off, and the live (AJAX) error when it is on. --}}
<div class="space-y-1.5">
    <div class="ff" @if($type === 'password') x-data="{ show: false }" @endif>
        <input id="f-{{ $name }}" name="{{ $name }}" type="{{ $type }}" @if($type === 'password') :type="show ? 'text' : 'password'" @endif
               placeholder=" " value="{{ $value }}" @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif @required($required) @readonly($readonly)
               :class="(typeof err === 'function' && err('{{ $name }}')) ? 'is-invalid' : ''" {{ $attributes }}>
        <label for="f-{{ $name }}">{{ $label }}@if($required) <span aria-hidden="true">*</span>@endif</label>
        @if($type === 'password')
            <button type="button" class="ff-eye" @click="show = !show" :aria-label="show ? 'Hide password' : 'Show password'" tabindex="-1">
                <svg x-show="!show" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg x-show="show" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3l18 18M10.6 6.2A9.6 9.6 0 0 1 12 6c6.4 0 10 6 10 6a17 17 0 0 1-3.1 3.8M6.5 6.9A17 17 0 0 0 2 12s3.6 7 10 7a9.7 9.7 0 0 0 4.2-.9"/></svg>
            </button>
        @endif
    </div>
    <p class="min-h-[1.1rem] px-1 text-sm text-red-600 dark:text-red-400" x-text="(typeof err === 'function' ? err('{{ $name }}') : null) ?? @js($errors->first($name))">{{ $errors->first($name) }}</p>
    @if($hint)<p class="px-1 text-xs text-ink/50">{{ $hint }}</p>@endif
</div>
