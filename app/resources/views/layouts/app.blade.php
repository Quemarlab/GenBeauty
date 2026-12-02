@php
    $siteName = setting('site.name', 'GenBeauty');
    $pageTitle = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES); // sections are HTML-escaped once already; avoid "&amp;amp;"
    $fullTitle = $pageTitle ? $pageTitle.' | '.$siteName : $siteName.' — '.setting('site.tagline', 'Make-up artistry');
    $desc = html_entity_decode(trim($__env->yieldContent('description')), ENT_QUOTES) ?: setting('site.description', '');
    $ogImage = trim($__env->yieldContent('og_image')) ?: (setting_url('site.og_image') ?: setting_url('home.hero_image'));
    $canonical = trim($__env->yieldContent('canonical')) ?: url()->current();
    $brand = setting('theme.primary', '#9b3f58');
    $accent = setting('theme.accent', '#bf9b5f');
    $sameAs = array_values(array_filter([setting('social.instagram'), setting('social.facebook'), setting('social.tiktok'), setting('social.youtube')]));
    $org = array_filter([
        '@context' => 'https://schema.org', '@type' => 'BeautySalon', '@id' => url('/').'#business',
        'name' => $siteName, 'url' => url('/'), 'description' => setting('site.description'),
        'image' => $ogImage, 'logo' => setting_url('site.logo'),
        'email' => setting('contact.email'), 'telephone' => setting('contact.phone'),
        'address' => setting('contact.address') ? ['@type' => 'PostalAddress', 'streetAddress' => setting('contact.address')] : null,
        'openingHours' => setting('contact.hours'), 'sameAs' => $sameAs ?: null,
    ]);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>document.documentElement.classList.add('js');(function(){try{var t=localStorage.getItem('gb-theme');if(t==='dark'||(!t&&matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.classList.add('dark')}catch(e){}})()</script>
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($desc, 160, '') }}">
    <link rel="canonical" href="{{ $canonical }}">
    @hasSection('noindex')<meta name="robots" content="noindex,follow">@else<meta name="robots" content="index,follow,max-image-preview:large">@endif
    @if($fav = setting_url('site.favicon'))<link rel="icon" href="{{ $fav }}">@endif
    <meta name="theme-color" content="{{ $brand }}">
    @if($gsc = setting('analytics.search_console'))<meta name="google-site-verification" content="{{ $gsc }}">@endif

    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $pageTitle ?: $fullTitle }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($desc, 200, '') }}">
    <meta property="og:url" content="{{ $canonical }}">
    @if($ogImage)<meta property="og:image" content="{{ $ogImage }}">@endif
    <meta name="twitter:card" content="summary_large_image">
    @stack('head')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Jost:wght@300;400;500;600&family=Pinyon+Script&display=swap" rel="stylesheet">
    <style>:root{--brand:{{ $brand }};--accent:{{ $accent }}}</style>
    <script>window.GB={tiles:@json(setting('maps.tile_url') ?: null),attribution:@json(setting('maps.attribution') ?: null)}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="application/ld+json">{!! json_encode($org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')
</head>
<body x-data>
    <div id="preloader" aria-hidden="true"><span class="mark">Gen<em class="script" style="font-style:normal">Beauty</em></span><span class="bar"></span></div>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-white focus:px-4 focus:py-2">Skip to content</a>
    @hasSection('bare')
        <main id="main">@yield('content')</main>
    @else
        @include('partials.header')
        <main id="main">@yield('content')</main>
        @include('partials.footer')
    @endif
    @include('partials.consent')

    @unless(View::hasSection('bare') || request()->routeIs('book', 'book.thanks'))
        <div class="fixed inset-x-0 bottom-0 z-40 bg-gradient-to-t from-ivory via-ivory/95 to-transparent p-3 pt-8 lg:hidden"><a href="{{ route('book') }}" class="btn btn-primary w-full shadow-xl">Book now</a></div>
    @endunless
    @if(! View::hasSection('bare') && ($wa = setting('contact.whatsapp')))
        <a href="https://wa.me/{{ preg_replace('/\D/', '', $wa) }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
           class="fixed bottom-20 right-4 z-40 grid h-14 w-14 lg:bottom-5 lg:right-5 place-items-center rounded-full bg-[#25D366] text-white shadow-xl transition hover:scale-110">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor"><path d="M20.5 3.5A11.8 11.8 0 0 0 12 0C5.4 0 .1 5.3.1 11.9c0 2.1.5 4.1 1.6 5.9L0 24l6.4-1.7a11.9 11.9 0 0 0 5.6 1.4c6.6 0 11.9-5.3 11.9-11.9 0-3.2-1.2-6.2-3.4-8.3zM12 21.7a9.8 9.8 0 0 1-5-1.4l-.4-.2-3.8 1 1-3.7-.2-.4a9.8 9.8 0 1 1 8.4 4.7zm5.4-7.3c-.3-.1-1.7-.8-2-.9s-.5-.1-.7.1-.8.9-.9 1.1-.3.2-.6.1a8 8 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6.1-.2 0-.4 0-.5l-.9-2.1c-.2-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.7 3.7 0 0 0-1.1 2.7c0 1.6 1.2 3.2 1.3 3.4s2.3 3.5 5.6 4.9c2.1.9 2.9.9 3.9.8.6-.1 1.7-.7 2-1.4s.2-1.3.2-1.4-.2-.2-.6-.4z"/></svg>
        </a>
    @endif
</body>
</html>
