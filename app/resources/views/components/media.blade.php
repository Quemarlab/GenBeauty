@props(['model', 'collection' => 'image', 'conversion' => 'card', 'alt' => '', 'eager' => false])
@php $url = $model?->getFirstMediaUrl($collection, $conversion) ?: $model?->getFirstMediaUrl($collection); @endphp
@if($url)
    <img src="{{ $url }}" alt="{{ $alt }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" {{ $attributes->merge(['class' => 'h-full w-full object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'placeholder-art h-full w-full']) }} role="img" aria-label="{{ $alt }}"></div>
@endif
