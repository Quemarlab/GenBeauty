{{-- Phone / small-tablet navigation: a floating bottom bar whose last item (⋯) opens a "More" sheet right where it sits. --}}
@php
    $is = fn (string $pattern) => request()->is($pattern);
    $bar = [
        ['Home', route('home'), $is('/'), 'M3 11.5 12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z'],
        ['Services', route('services'), $is('services*'), 'M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9zM19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8z'],
        'book',
        ['Gallery', route('gallery'), $is('gallery*'), 'M4 5h16v14H4zM4 15l4-4 4 4 3-3 5 5M9 9.5h.01'],
    ];
    $tiles = [
        ['Blog', route('blog'), $is('blog*'), 'M5 4h14v16H5zM8 8h8M8 12h8M8 16h5'],
        ['About', route('about'), $is('about'), 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21a8 8 0 0 1 16 0'],
        ['Locations', route('locations'), $is('locations'), 'M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11zM12 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z'],
        ['Contact', route('contact'), $is('contact'), 'M4 6h16v12H4zM4 7l8 6 8-6'],
        ['Privacy', url('/privacy-policy'), $is('privacy-policy'), 'M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.500-7-10V6z'],
    ];
    $icon = fn ($d, $cls = 'h-6 w-6') => '<svg class="'.$cls.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="'.$d.'"/></svg>';
@endphp
<div x-data="mobileNav" class="lg:hidden" @keydown.escape.window="close()">
    {{-- backdrop --}}
    <div x-show="open" x-cloak x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition duration-250" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[58] bg-plum/55 backdrop-blur-sm" @click="close()" aria-hidden="true"></div>

    {{-- "More" sheet: grows out of the ⋯ button (bottom-right) and shrinks back into it --}}
    <div x-show="open" x-cloak id="more-sheet" role="dialog" aria-modal="true" aria-label="More navigation"
         x-transition:enter="transition duration-[420ms] ease-[cubic-bezier(.2,.9,.25,1)]" x-transition:enter-start="opacity-0 translate-y-10 scale-75" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition duration-[260ms] ease-in" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-10 scale-75"
         class="fixed inset-x-3 z-[59] mx-auto max-w-md origin-bottom-right overflow-hidden rounded-[2rem] border border-accent/40 bg-[var(--surface)] shadow-2xl"
         style="bottom: calc(6.4rem + env(safe-area-inset-bottom)); max-height: calc(100dvh - 9rem)" :style="dragY ? { transform: `translateY(${dragY}px)`, transition: 'none' } : {}">
        <div class="touch-none py-3" @touchstart.passive="ts($event)" @touchmove.passive="tm($event)" @touchend="te()"><span class="mx-auto block h-1.5 w-12 rounded-full bg-ink/20"></span></div>
        <div class="overflow-y-auto overscroll-contain px-4 pb-5" style="max-height: calc(100dvh - 13rem)">
            <button type="button" @click="close(); $nextTick(() => $dispatch('open-search'))" class="mb-4 flex w-full items-center gap-3 rounded-full border border-ink/15 px-5 py-3.5 text-left text-ink/55 transition hover:border-brand">
                {!! $icon('M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14zM20 20l-3.500-3.500', 'h-5 w-5 text-brand') !!} Search services, prices, articles…
            </button>
            <ul class="grid grid-cols-3 gap-3">
                @foreach($tiles as [$label, $href, $active, $d])
                    <li><a href="{{ $href }}" class="flex flex-col items-center gap-2 rounded-2xl px-2 py-4 text-sm transition active:scale-95 {{ $active ? 'bg-brand text-white' : 'bg-blush text-ink hover:bg-brand/10' }}">{!! $icon($d) !!}<span>{{ $label }}</span></a></li>
                @endforeach
                <li>@auth
                    <a href="{{ route('account') }}" class="flex flex-col items-center gap-2 rounded-2xl px-2 py-4 text-sm transition active:scale-95 {{ request()->is('account*') ? 'bg-brand text-white' : 'bg-blush text-ink hover:bg-brand/10' }}">{!! $icon('M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21a8 8 0 0 1 16 0') !!}<span>My account</span></a>
                @else
                    <a href="{{ route('login') }}" class="flex flex-col items-center gap-2 rounded-2xl bg-blush px-2 py-4 text-sm text-ink transition hover:bg-brand/10 active:scale-95">{!! $icon('M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3') !!}<span>Sign in</span></a>
                @endauth</li>
                <li><button type="button" x-data="themeToggle" @click="toggle()" class="flex w-full flex-col items-center gap-2 rounded-2xl bg-blush px-2 py-4 text-sm text-ink transition hover:bg-brand/10 active:scale-95">
                    <svg x-show="!dark" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                    <svg x-show="dark" x-cloak class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                    <span x-text="dark ? 'Light mode' : 'Dark mode'">Dark mode</span></button></li>
                @if($wa = setting('contact.whatsapp'))
                    <li><a href="https://wa.me/{{ preg_replace('/\D/', '', $wa) }}" target="_blank" rel="noopener" class="flex flex-col items-center gap-2 rounded-2xl bg-[#25D366]/15 px-2 py-4 text-sm text-ink transition active:scale-95"><svg class="h-6 w-6 text-[#1da851]" viewBox="0 0 24 24" fill="currentColor"><path d="M20.5 3.5A11.8 11.8 0 0 0 12 0C5.4 0 .1 5.3.1 11.9c0 2.1.5 4.1 1.6 5.9L0 24l6.4-1.7a11.9 11.9 0 0 0 5.6 1.4c6.6 0 11.9-5.3 11.9-11.9 0-3.2-1.2-6.2-3.4-8.3zM12 21.7a9.8 9.8 0 0 1-5-1.4l-.4-.2-3.8 1 1-3.7-.2-.4a9.8 9.8 0 1 1 8.4 4.7z"/></svg><span>WhatsApp</span></a></li>
                @endif
            </ul>
            <p class="mt-5 text-center text-xs text-ink/45"><x-powered-by /></p>
        </div>
    </div>

    {{-- the bar --}}
    <nav class="fixed inset-x-0 bottom-0 z-[60] px-3" style="padding-bottom: calc(.75rem + env(safe-area-inset-bottom))" aria-label="Main">
        <ul class="glass-bar relative mx-auto flex max-w-md items-end justify-between rounded-[2rem] border border-accent/30 px-2 pb-2 pt-2">
            @foreach($bar as $it)
                @if($it === 'book')
                    <li class="relative -mt-8 flex-1 text-center">
                        <a href="{{ route('book') }}" class="mx-auto grid h-[3.9rem] w-[3.9rem] place-items-center rounded-full bg-brand text-white shadow-xl shadow-brand/40 ring-4 ring-[var(--color-ivory)] transition active:scale-90" aria-label="Book now">{!! $icon('M8 3v3M16 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zM9 14l2 2 4-4', 'h-7 w-7') !!}</a>
                        <span class="mt-1 block text-[0.7rem] font-medium uppercase tracking-widest {{ request()->is('book*') ? 'text-brand' : 'text-ink/55' }}">Book</span>
                    </li>
                @else
                    @php [$label, $href, $active, $d] = $it; @endphp
                    <li class="flex-1"><a href="{{ $href }}" class="relative flex flex-col items-center gap-1 rounded-2xl py-1.5 transition active:scale-90 {{ $active ? 'text-brand' : 'text-ink/60' }}" @if($active) aria-current="page" @endif>
                        {!! $icon($d) !!}<span class="text-[0.7rem] font-medium uppercase tracking-widest">{{ $label }}</span>
                        @if($active)<span class="absolute -top-1 h-1 w-6 rounded-full bg-brand"></span>@endif</a></li>
                @endif
            @endforeach
            {{-- ⋯ More --}}
            <li class="flex-1"><button type="button" @click="toggle()" :aria-expanded="open" aria-controls="more-sheet" class="relative flex w-full flex-col items-center gap-1 rounded-2xl py-1.5 transition active:scale-90" :class="open ? 'text-brand' : 'text-ink/60'">
                <span class="relative grid h-6 w-6 place-items-center">
                    <span class="absolute flex gap-[3px] transition-all duration-300" :class="open ? 'scale-0 rotate-90 opacity-0' : 'scale-100 opacity-100'"><i class="block h-[5px] w-[5px] rounded-full bg-current"></i><i class="block h-[5px] w-[5px] rounded-full bg-current"></i><i class="block h-[5px] w-[5px] rounded-full bg-current"></i></span>
                    <svg class="absolute h-6 w-6 transition-all duration-300" :class="open ? 'scale-100 rotate-0 opacity-100' : 'scale-0 -rotate-90 opacity-0'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </span>
                <span class="text-[0.7rem] font-medium uppercase tracking-widest" x-text="open ? 'Close' : 'More'">More</span></button></li>
        </ul>
    </nav>
</div>
