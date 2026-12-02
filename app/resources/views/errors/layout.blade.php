<!DOCTYPE html>
{{-- Standalone on purpose: no database, no Vite, no sessions — an error page must never fail because the site is failing. --}}
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('code') · @yield('title') | GenBeauty</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Jost:wght@300;400;500&family=Pinyon+Script&display=swap" rel="stylesheet">
    <script>(function(){try{var t=localStorage.getItem('gb-theme');if(t==='dark'||(!t&&matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.classList.add('dark')}catch(e){}})()</script>
    <style>
        :root{--bg:#fbf7f2;--ink:#2b1d24;--soft:#f5e8e4;--brand:#9b3f58;--gold:#bf9b5f;--card:#fff}
        .dark{--bg:#150e12;--ink:#f1e7e2;--soft:#22161c;--brand:#d08098;--card:#1e141a}
        *{box-sizing:border-box;margin:0}
        body{min-height:100vh;display:flex;flex-direction:column;background:var(--bg);color:var(--ink);font-family:'Jost',system-ui,sans-serif;font-weight:300;overflow-x:hidden;transition:background .4s}
        .wrap{width:100%;max-width:64rem;margin:0 auto;padding:0 1.5rem}
        header{padding:1.5rem 0}
        .logo{font-family:'Cormorant Garamond',Georgia,serif;font-size:2rem;color:var(--ink);text-decoration:none}
        .logo i{font-family:'Pinyon Script',cursive;font-style:normal;font-size:2.4rem;color:var(--brand)}
        main{flex:1;display:grid;place-items:center;position:relative;padding:2rem 0 4rem;text-align:center}
        .glow{position:absolute;width:34rem;height:34rem;border-radius:50%;background:radial-gradient(circle,color-mix(in srgb,var(--gold) 30%,transparent),transparent 65%);top:50%;left:50%;transform:translate(-50%,-55%);filter:blur(20px);animation:breathe 7s ease-in-out infinite}
        .petal{position:absolute;top:-6%;width:var(--s);height:var(--s);background:linear-gradient(135deg,color-mix(in srgb,var(--brand) 55%,white),color-mix(in srgb,var(--gold) 60%,white));border-radius:150% 0 150% 0;opacity:.5;animation:fall var(--d) linear var(--delay) infinite}
        .code{position:relative;font-family:'Cormorant Garamond',Georgia,serif;font-weight:600;font-size:clamp(7rem,26vw,15rem);line-height:.9;letter-spacing:-.02em;background:linear-gradient(100deg,#8d6a31,#e3c78b 45%,var(--brand) 75%);-webkit-background-clip:text;background-clip:text;color:transparent;animation:rise .9s cubic-bezier(.2,.8,.2,1) both}
        .script{font-family:'Pinyon Script',cursive;color:var(--gold);font-size:clamp(1.8rem,5vw,2.6rem);animation:rise .9s .1s both}
        h1{font-family:'Cormorant Garamond',Georgia,serif;font-weight:500;font-size:clamp(2rem,5vw,3.2rem);margin-top:.4rem;animation:rise .9s .2s both}
        p.lead{max-width:34rem;margin:1rem auto 0;font-size:1.1rem;opacity:.72;line-height:1.7;animation:rise .9s .3s both}
        .rule{display:flex;align-items:center;gap:.8rem;max-width:14rem;margin:1.4rem auto 0;color:var(--gold);animation:rise .9s .25s both}
        .rule:before,.rule:after{content:'';flex:1;height:1px;background:linear-gradient(90deg,transparent,var(--gold))}.rule:after{transform:scaleX(-1)}
        .actions{display:flex;flex-wrap:wrap;gap:.8rem;justify-content:center;margin-top:2rem;animation:rise .9s .4s both}
        .btn{display:inline-flex;align-items:center;gap:.5rem;padding:.95rem 2rem;border-radius:999px;font:500 .78rem 'Jost',sans-serif;letter-spacing:.18em;text-transform:uppercase;text-decoration:none;border:1px solid color-mix(in srgb,var(--ink) 25%,transparent);color:var(--ink);background:transparent;cursor:pointer;transition:all .3s}
        .btn:hover{border-color:var(--brand);color:var(--brand);transform:translateY(-2px)}
        .btn.primary{background:var(--brand);border-color:var(--brand);color:#fff;box-shadow:0 10px 24px -10px var(--brand)}.btn.primary:hover{color:#fff;box-shadow:0 14px 30px -10px var(--brand)}
        .links{margin-top:2.2rem;font-size:.9rem;opacity:.7;animation:rise .9s .5s both}.links a{color:var(--brand);margin:0 .6rem;text-decoration:none}.links a:hover{text-decoration:underline}
        .lipstick{position:absolute;right:max(2rem,12vw);bottom:12%;width:64px;opacity:.9;transform-origin:50% 100%;animation:sway 4s ease-in-out infinite}
        footer{padding:1.4rem 0;text-align:center;font-size:.82rem;opacity:.6}footer a{color:var(--gold);font-weight:500;text-decoration:none}footer a:hover{text-decoration:underline}
        @keyframes rise{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}
        @keyframes breathe{50%{transform:translate(-50%,-55%) scale(1.12)}}
        @keyframes sway{0%,100%{transform:rotate(-8deg)}50%{transform:rotate(10deg)}}
        @keyframes fall{0%{transform:translate3d(0,-8vh,0) rotate(0)}100%{transform:translate3d(60px,112vh,0) rotate(360deg)}}
        @media (max-width:640px){.lipstick{display:none}}
        @media (prefers-reduced-motion:reduce){*{animation:none!important}}
    </style>
</head>
<body>
    <header><div class="wrap"><a class="logo" href="/">Gen<i>Beauty</i></a></div></header>
    <main>
        <div class="glow" aria-hidden="true"></div>
        @for($i = 0; $i < 10; $i++)<span class="petal" aria-hidden="true" style="left:{{ rand(2, 96) }}%;--s:{{ rand(9, 18) }}px;--d:{{ rand(12, 22) }}s;--delay:-{{ rand(0, 18) }}s"></span>@endfor
        <svg class="lipstick" viewBox="0 0 64 150" aria-hidden="true"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f1dca4"/><stop offset=".5" stop-color="#bf9b5f"/><stop offset="1" stop-color="#8d6a31"/></linearGradient></defs><rect x="8" y="78" width="48" height="70" rx="8" fill="url(#g)"/><rect x="12" y="52" width="40" height="30" rx="4" fill="#2b1d24"/><path d="M14 52V28Q14 12 32 6L50 20V52Z" fill="#9b3f58"/><path d="M20 48V30Q20 20 28 15" stroke="#fff" stroke-opacity=".4" stroke-width="3" fill="none" stroke-linecap="round"/></svg>
        <div class="wrap" style="position:relative">
            <p class="code">@yield('code')</p>
            <p class="script">@yield('eyebrow')</p>
            <h1>@yield('title')</h1>
            <div class="rule">✦</div>
            <p class="lead">@yield('message')</p>
            <div class="actions">@yield('actions')</div>
            <p class="links"><a href="/services">Services</a>·<a href="/gallery">Gallery</a>·<a href="/blog">Blog</a>·<a href="/contact">Contact</a></p>
        </div>
    </main>
    <footer><div class="wrap">Powered by Devs Team of <a href="{{ config('genbeauty.powered_by.url', 'https://spota.rw') }}" target="_blank" rel="noopener">{{ config('genbeauty.powered_by.name', 'Spota.rw') }}</a></div></footer>
</body>
</html>
