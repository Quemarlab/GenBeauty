@props(['title', 'subtitle' => null])
@php $art = setting_url('home.hero_image'); @endphp
<div class="relative grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
    {{-- ===== art panel ===== --}}
    <aside class="relative hidden overflow-hidden bg-plum lg:block" aria-hidden="true">
        @if($art)<img src="{{ $art }}" alt="" class="auth-zoom absolute inset-0 h-full w-full object-cover">@else<div class="placeholder-art absolute inset-0"></div>@endif
        <div class="absolute inset-0 bg-gradient-to-t from-plum via-plum/55 to-plum/10"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-plum/50 to-transparent"></div>
        @for($i = 0; $i < 12; $i++)<span class="petal" style="left: {{ rand(3, 95) }}%; --s: {{ rand(9, 18) }}px; --d: {{ rand(14, 24) }}s; --delay: -{{ rand(0, 18) }}s; --x: {{ rand(30, 110) }}px"></span>@endfor
        <svg class="spin-slow absolute -right-24 top-16 h-80 w-80 text-accent/25" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width=".35"><circle cx="50" cy="50" r="48"/><circle cx="50" cy="50" r="38"/><circle cx="50" cy="50" r="26"/><path d="M50 2v96M2 50h96M16 16l68 68M84 16 16 84"/></svg>
        <a href="{{ route('home') }}" class="absolute left-10 top-9 font-display text-4xl text-white" aria-label="GenBeauty home">Gen<span class="script text-5xl text-accent">Beauty</span></a>
        <div class="absolute inset-x-10 bottom-12 text-white">
            <p class="script text-5xl text-accent">Beauty, beautifully done</p>
            <p class="mt-3 max-w-md text-lg text-white/80">Book bridal, ceremony and everyday make-up in minutes — at our studio or at your door.</p>
            <ul class="mt-6 grid max-w-md gap-2.5 text-sm text-white/75">
                @foreach(['See your exact price instantly, in RWF', 'Track every booking in one place', 'Skip the forms next time'] as $p)<li class="flex gap-3"><span class="text-accent">✦</span>{{ $p }}</li>@endforeach
            </ul>
        </div>
    </aside>

    {{-- ===== form panel ===== --}}
    <main class="relative flex flex-col px-6 py-6 sm:px-14">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-display text-3xl lg:invisible">Gen<span class="script text-4xl text-brand">Beauty</span></a>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="link-u hidden text-sm text-ink/60 sm:inline">← Back to website</a>
                <button type="button" x-data="themeToggle" @click="toggle()" class="grid h-10 w-10 place-items-center rounded-full border border-ink/15 text-ink/80 transition hover:border-brand hover:text-brand" :aria-label="dark ? 'Switch to light mode' : 'Switch to dark mode'">
                    <svg x-show="!dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                    <svg x-show="dark" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                </button>
            </div>
        </div>

        <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-10" data-reveal>
            <p class="script text-3xl">{{ $subtitle ?? 'Welcome' }}</p>
            <h1 class="mt-1 font-display text-5xl leading-tight sm:text-6xl">{{ $title }}</h1>
            <div class="gold-rule mt-5 max-w-[12rem]"><span>✦</span></div>
            <div class="mt-9">{{ $slot }}</div>
        </div>

        <p class="pb-2 text-center text-xs text-ink/50"><x-powered-by /></p>
    </main>
</div>
