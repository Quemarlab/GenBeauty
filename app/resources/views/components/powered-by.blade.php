@props(['class' => ''])
<span {{ $attributes->merge(['class' => $class]) }}>Powered by Devs Team of <a href="{{ config('genbeauty.powered_by.url') }}" target="_blank" rel="noopener" class="font-medium text-accent underline-offset-4 transition hover:underline">{{ config('genbeauty.powered_by.name') }}</a></span>
