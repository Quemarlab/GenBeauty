@props(['eyebrow' => null, 'title', 'lead' => null])
<section class="grain relative overflow-hidden bg-blush pb-16 pt-40 sm:pt-48">
    <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-accent/25 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 -left-20 h-80 w-80 rounded-full bg-brand/15 blur-3xl"></div>
    <svg class="spin-slow pointer-events-none absolute -right-16 top-24 hidden h-72 w-72 text-accent/25 md:block" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width=".4" aria-hidden="true"><circle cx="50" cy="50" r="48"/><circle cx="50" cy="50" r="38"/><path d="M50 2v96M2 50h96M16 16l68 68M84 16 16 84"/></svg>
    @for($i = 0; $i < 7; $i++)<span class="petal" style="left: {{ rand(3, 95) }}%; --s: {{ rand(8, 16) }}px; --d: {{ rand(16, 28) }}s; --delay: -{{ rand(0, 20) }}s; --x: {{ rand(30, 90) }}px"></span>@endfor
    <div class="wrap relative">
        @if($eyebrow)<p class="script text-3xl sm:text-4xl" data-reveal>{{ $eyebrow }}</p>@endif
        <h1 class="h-xl mt-2 max-w-4xl" data-split>{{ $title }}</h1>
        <div class="gold-rule mt-6 max-w-xs" data-reveal data-delay="0.3"><span>✦</span></div>
        @if($lead)<p class="mt-6 max-w-2xl text-lg text-ink/70" data-reveal data-delay="0.4">{{ $lead }}</p>@endif
    </div>
</section>
