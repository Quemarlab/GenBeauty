@props(['eyebrow' => null, 'title', 'lead' => null])
<section class="relative overflow-hidden bg-blush pb-16 pt-40 sm:pt-48">
    <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-accent/25 blur-3xl"></div>
    <div class="wrap relative">
        @if($eyebrow)<p class="eyebrow" data-reveal>{{ $eyebrow }}</p>@endif
        <h1 class="h-xl mt-4 max-w-4xl" data-split>{{ $title }}</h1>
        @if($lead)<p class="mt-6 max-w-2xl text-lg text-ink/70" data-reveal data-delay="0.3">{{ $lead }}</p>@endif
    </div>
</section>
