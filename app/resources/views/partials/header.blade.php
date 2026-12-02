@php
    $nav = [['Home', 'home', '/'], ['Services', 'services', '/services*'], ['Gallery', 'gallery', '/gallery*'], ['Locations', 'locations', '/locations'], ['Blog', 'blog', '/blog*'], ['About', 'about', '/about'], ['Contact', 'contact', '/contact']];
@endphp
<header id="site-header" class="fixed inset-x-0 top-0 z-50 transition-colors duration-300" x-data="{ open: false }">
    <div class="wrap flex h-20 items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="{{ setting('site.name', 'GenBeauty') }} home">
            @if($logo = setting_url('site.logo'))
                <img src="{{ $logo }}" alt="{{ setting('site.name') }}" class="h-10 w-auto">
            @else
                <span class="font-display text-3xl font-medium tracking-tight">Gen<span class="script text-4xl text-brand">Beauty</span></span>
            @endif
        </a>
        <nav class="hidden items-center gap-9 lg:flex" aria-label="Main">
            @foreach($nav as [$label, $route, $pattern])
                <a href="{{ route($route) }}" class="group relative text-sm font-medium tracking-wide {{ request()->is(ltrim($pattern, '/')) || ($route === 'home' && request()->is('/')) ? 'text-brand' : 'text-ink/80' }}">
                    {{ $label }}
                    <span class="absolute -bottom-1 left-0 h-px w-0 bg-brand transition-all duration-300 group-hover:w-full"></span>
                </a>
            @endforeach
        </nav>
        <div class="hidden items-center gap-3 lg:flex">@auth
                <a href="{{ route('account') }}" class="flex items-center gap-2 rounded-full border border-ink/15 py-1 pl-1 pr-4 text-sm transition hover:border-brand hover:text-brand" title="My account">
                    @if(auth()->user()->avatar)<img src="{{ auth()->user()->avatar }}" alt="" referrerpolicy="no-referrer" class="h-8 w-8 rounded-full object-cover">@else<span class="grid h-8 w-8 place-items-center rounded-full bg-brand text-xs font-medium text-white">{{ auth()->user()->initials() }}</span>@endif
                    <span class="hidden xl:inline">Account</span></a>
            @else
                <a href="{{ route('login') }}" class="link-u px-1 text-sm font-medium text-ink/80 hover:text-brand">Sign in</a>
            @endauth
            <button type="button" x-data="themeToggle" @click="toggle()" class="grid h-11 w-11 place-items-center rounded-full border border-ink/15 text-ink/80 transition hover:border-brand hover:text-brand" :aria-label="dark ? 'Switch to light mode' : 'Switch to dark mode'" :title="dark ? 'Light mode' : 'Dark mode'">
            <svg x-show="!dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
            <svg x-show="dark" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        </button><a href="{{ route('book') }}" class="btn btn-primary" data-magnetic>Book now</a></div>
        <div class="flex items-center gap-2 lg:hidden"><button type="button" x-data="themeToggle" @click="toggle()" class="grid h-11 w-11 place-items-center rounded-full border border-ink/15 text-ink/80 transition hover:border-brand hover:text-brand" :aria-label="dark ? 'Switch to light mode' : 'Switch to dark mode'" :title="dark ? 'Light mode' : 'Dark mode'">
            <svg x-show="!dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
            <svg x-show="dark" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        </button><button class="grid h-11 w-11 place-items-center rounded-full" @click="open = !open" :aria-expanded="open" aria-label="Menu">
            <span class="relative block h-3 w-6"><span class="absolute left-0 top-0 h-0.5 w-6 bg-ink transition" :class="open && 'translate-y-[5px] rotate-45'"></span><span class="absolute bottom-0 left-0 h-0.5 w-6 bg-ink transition" :class="open && '-translate-y-[5px] -rotate-45'"></span></span>
        </button></div>
    </div>
    <div x-show="open" x-cloak x-transition.opacity class="border-t border-ink/10 bg-ivory lg:hidden">
        <nav class="wrap flex flex-col gap-1 py-6" aria-label="Mobile">
            @foreach($nav as [$label, $route])
                <a href="{{ route($route) }}" class="rounded-xl px-3 py-3 font-display text-3xl hover:bg-blush">{{ $label }}</a>
            @endforeach
            <div class="mt-4 grid grid-cols-2 gap-3">@auth<a href="{{ route('account') }}" class="btn btn-ghost">My account</a>@else<a href="{{ route('login') }}" class="btn btn-ghost">Sign in</a>@endauth<a href="{{ route('book') }}" class="btn btn-primary">Book now</a></div>
        </nav>
    </div>
</header>
