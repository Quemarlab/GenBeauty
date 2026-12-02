{{-- Admin look & feel. Pure CSS on Filament's own classes — no build step, survives Filament upgrades gracefully. --}}
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Pinyon+Script&display=swap" rel="stylesheet">
<style>
    :root { --gb-brand: {{ setting('theme.primary', '#9b3f58') }}; --gb-gold: {{ setting('theme.accent', '#bf9b5f') }}; }

    /* ---- Typography & surfaces ---- */
    .fi-header-heading, .fi-simple-header-heading, .fi-section-header-heading { font-family: 'Cormorant Garamond', Georgia, serif !important; letter-spacing: -.01em; }
    .fi-header-heading { font-size: 2.1rem !important; font-weight: 600 !important; }
    .fi-body { background: #faf6f2; }
    .dark .fi-body { background: #120c10; }
    .fi-main { animation: gb-fade .5s ease both; }
    @keyframes gb-fade { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

    /* ---- Cards, buttons, inputs ---- */
    .fi-section, .fi-ta-ctn, .fi-wi-stats-overview-stat, .fi-modal-window { border-radius: 1.25rem !important; box-shadow: 0 10px 34px -18px rgba(61, 36, 51, .28); }
    .fi-btn { border-radius: 999px !important; letter-spacing: .01em; transition: transform .2s, box-shadow .2s; }
    .fi-btn:hover { transform: translateY(-1px); }
    .fi-input-wrp, .fi-select-input, .fi-fo-textarea { border-radius: .85rem !important; }
    .fi-wi-stats-overview-stat { transition: transform .3s, box-shadow .3s; }
    .fi-wi-stats-overview-stat:hover { transform: translateY(-3px); box-shadow: 0 18px 40px -18px rgba(61, 36, 51, .4); }

    /* ---- Sidebar & top bar ---- */
    .fi-sidebar { border-right: 1px solid color-mix(in srgb, var(--gb-gold) 35%, transparent) !important; }
    .fi-sidebar-item-btn { border-radius: .85rem !important; transition: background .2s, transform .2s; }
    .fi-sidebar-item-btn:hover { transform: translateX(3px); }
    .fi-sidebar-group-label { letter-spacing: .14em; text-transform: uppercase; font-size: .68rem !important; }
    .fi-topbar > nav, .fi-topbar { backdrop-filter: blur(14px); }
    .fi-logo { font-family: 'Cormorant Garamond', Georgia, serif; }

    /* ---- Sign-in page: full-bleed artwork + glass card ---- */
    .fi-simple-layout { position: relative; min-height: 100vh; background: #2a1620 @if($hero = setting_url('home.hero_image')) url('{{ $hero }}') center / cover no-repeat @endif; isolation: isolate; }
    .fi-simple-layout::before { content: ''; position: absolute; inset: 0; z-index: -1; background: linear-gradient(135deg, rgba(42, 22, 32, .93) 10%, rgba(155, 63, 88, .55) 100%); }
    .fi-simple-layout::after { content: ''; position: absolute; inset: 0; z-index: -1; background: radial-gradient(circle at 80% 15%, color-mix(in srgb, var(--gb-gold) 38%, transparent), transparent 45%); animation: gb-glow 9s ease-in-out infinite alternate; }
    @keyframes gb-glow { to { transform: scale(1.15); opacity: .7; } }
    .fi-simple-main-ctn { position: relative; }
    .fi-simple-main { padding: 3rem 2.5rem !important; border-radius: 2rem !important; background: rgba(255, 255, 255, .94) !important; backdrop-filter: blur(22px); border: 1px solid color-mix(in srgb, var(--gb-gold) 55%, transparent); box-shadow: 0 50px 90px -30px rgba(0, 0, 0, .65) !important; animation: gb-rise .8s cubic-bezier(.2, .8, .2, 1) both; }
    .dark .fi-simple-main { background: rgba(28, 18, 24, .9) !important; }
    @keyframes gb-rise { from { opacity: 0; transform: translateY(30px) scale(.98); } to { opacity: 1; transform: none; } }
    .fi-simple-header-heading { font-size: 2.3rem !important; font-weight: 600 !important; text-align: center; }
    .fi-simple-layout .fi-logo { display: flex; justify-content: center; margin-bottom: .5rem; }
    .gb-login-sub { text-align: center; font-family: 'Pinyon Script', cursive; font-size: 1.7rem; color: var(--gb-gold); margin: -.25rem 0 1.25rem; }
    .gb-login-links { margin-top: 1.5rem; text-align: center; font-size: .85rem; opacity: .75; }
    .gb-login-links a { color: var(--gb-brand); text-decoration: none; }
    .gb-login-links a:hover { text-decoration: underline; }
    .gb-credit { text-align: center; font-size: .78rem; padding: 1.25rem; opacity: .75; }
    .gb-credit a { color: var(--gb-gold); font-weight: 500; text-decoration: none; }
    .gb-credit a:hover { text-decoration: underline; }
    .fi-simple-layout .gb-credit { position: absolute; bottom: 0; inset-inline: 0; color: #fff; }
</style>
<style>
    /* ===== Admin: phone bottom bar (hidden on desktop) ===== */
    .gbm { display: none; }
    @media (max-width: 1023px) {
        .gbm { display: block; }
        .fi-topbar-open-sidebar-btn { display: none !important; }              /* the ⋯ More sheet replaces the hamburger */
        .fi-main { padding-bottom: 7.5rem !important; }
        .fi-body { overflow-x: hidden; }
    }
    html.gbm-lock { overflow: hidden; }
    .gbm-bar { position: fixed; left: .75rem; right: .75rem; bottom: calc(.75rem + env(safe-area-inset-bottom)); z-index: 60; display: flex; align-items: flex-end; justify-content: space-between; max-width: 28rem; margin: 0 auto; padding: .45rem .4rem .5rem; border-radius: 2rem; background: color-mix(in srgb, #fff 90%, transparent); -webkit-backdrop-filter: blur(22px) saturate(1.4); backdrop-filter: blur(22px) saturate(1.4); border: 1px solid color-mix(in srgb, var(--gb-gold) 35%, transparent); box-shadow: 0 22px 50px -14px rgba(61, 36, 51, .5); }
    .dark .gbm-bar { background: color-mix(in srgb, #1c1218 90%, transparent); box-shadow: 0 22px 50px -14px rgba(0, 0, 0, .85); }
    .gbm-item { flex: 1; display: flex; flex-direction: column; align-items: center; gap: .2rem; padding: .35rem 0; border: 0; background: none; color: rgb(107 114 128); border-radius: 1.2rem; font: inherit; text-decoration: none; cursor: pointer; position: relative; transition: transform .2s, color .2s; -webkit-tap-highlight-color: transparent; }
    .dark .gbm-item { color: rgb(156 163 175); }
    .gbm-item:active { transform: scale(.9); }
    .gbm-item.is-active { color: var(--gb-brand); }
    .dark .gbm-item.is-active { color: color-mix(in srgb, var(--gb-brand) 60%, #fff); }
    .gbm-item.is-active::before { content: ''; position: absolute; top: -.25rem; width: 1.5rem; height: .25rem; border-radius: 99px; background: var(--gb-brand); }
    .gbm-ico { position: relative; width: 1.6rem; height: 1.6rem; display: grid; place-items: center; }
    .gbm-svg { width: 1.5rem; height: 1.5rem; }
    .gbm-lbl { font-size: .7rem; font-weight: 500; letter-spacing: .08em; text-transform: uppercase; }
    .gbm-dot { position: absolute; top: -.35rem; right: -.65rem; min-width: 1.1rem; height: 1.1rem; padding: 0 .25rem; border-radius: 99px; background: #dc2626; color: #fff; font: 600 .62rem/1.1rem inherit; font-style: normal; text-align: center; }
    .gbm-center { margin-top: -1.9rem; }
    .gbm-fab { display: grid; place-items: center; width: 3.7rem; height: 3.7rem; border-radius: 50%; background: var(--gb-brand); color: #fff; box-shadow: 0 14px 28px -8px color-mix(in srgb, var(--gb-brand) 70%, transparent); border: 4px solid #faf6f2; }
    .dark .gbm-fab { border-color: #120c10; }
    .gbm-more .gbm-dots { position: absolute; display: flex; gap: 3px; transition: all .3s; }
    .gbm-more .gbm-dots.is-hidden { transform: scale(0) rotate(90deg); opacity: 0; }
    .gbm-more .gbm-dots i { width: 5px; height: 5px; border-radius: 50%; background: currentColor; display: block; }
    .gbm-more .gbm-x { position: absolute; transform: scale(0) rotate(-90deg); opacity: 0; transition: all .3s; }
    .gbm-more .gbm-x.is-shown { transform: none; opacity: 1; }

    .gbm-backdrop { position: fixed; inset: 0; z-index: 58; background: rgba(42, 22, 32, .55); -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); opacity: 0; visibility: hidden; transition: opacity .3s, visibility .3s; }
    .gbm-backdrop.is-open { opacity: 1; visibility: visible; }
    .gbm-sheet { position: fixed; left: .75rem; right: .75rem; z-index: 59; max-width: 28rem; margin: 0 auto; bottom: calc(6.2rem + env(safe-area-inset-bottom)); max-height: calc(100dvh - 8rem); display: flex; flex-direction: column; border-radius: 2rem; background: #fff; border: 1px solid color-mix(in srgb, var(--gb-gold) 40%, transparent); box-shadow: 0 30px 60px -20px rgba(0, 0, 0, .5); transform-origin: bottom right; opacity: 0; visibility: hidden; transform: translateY(2.5rem) scale(.75); transition: transform .42s cubic-bezier(.2, .9, .25, 1), opacity .3s, visibility .42s; }
    .dark .gbm-sheet { background: #1c1218; }
    .gbm-sheet.is-open { opacity: 1; visibility: visible; transform: none; }
    .gbm-handle { padding: .75rem 0 .5rem; touch-action: none; }
    .gbm-handle span { display: block; width: 3rem; height: .35rem; margin: 0 auto; border-radius: 99px; background: rgba(120, 120, 120, .35); }
    .gbm-scroll { overflow-y: auto; overscroll-behavior: contain; padding: 0 1rem 1.1rem; }
    .gbm-filter { display: flex; align-items: center; gap: .6rem; padding: .7rem 1rem; border: 1px solid rgba(120, 120, 120, .3); border-radius: 99px; color: rgb(107 114 128); }
    .gbm-filter input { flex: 1; min-width: 0; border: 0; outline: 0; background: transparent; color: inherit; font-size: 1rem; }
    .gbm-records { width: 100%; margin-top: .6rem; padding: .7rem 1rem; border: 0; border-radius: 99px; background: color-mix(in srgb, var(--gb-brand) 10%, transparent); color: var(--gb-brand); font: inherit; font-weight: 500; font-size: .9rem; cursor: pointer; }
    .dark .gbm-records { color: color-mix(in srgb, var(--gb-brand) 60%, #fff); }
    .gbm-group { margin: 1.1rem 0 .5rem .3rem; font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; color: rgb(107 114 128); }
    .gbm-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: .6rem; }
    .gbm-tile { position: relative; display: flex; flex-direction: column; align-items: center; gap: .35rem; padding: .85rem .3rem; border-radius: 1.1rem; background: rgba(155, 63, 88, .07); color: inherit; text-decoration: none; text-align: center; transition: transform .2s, background .2s; }
    .gbm-tile:active { transform: scale(.94); }
    .gbm-tile.is-active { background: var(--gb-brand); color: #fff; }
    .gbm-tile .gbm-lbl { font-size: .72rem; letter-spacing: .02em; text-transform: none; line-height: 1.15; }
    .gbm-badge { position: absolute; top: .35rem; right: .45rem; min-width: 1.1rem; padding: 0 .3rem; border-radius: 99px; background: #dc2626; color: #fff; font-size: .65rem; line-height: 1.1rem; font-weight: 600; }
    .gbm-foot { display: flex; align-items: center; justify-content: space-between; gap: .75rem; margin-top: 1.2rem; padding-top: 1rem; border-top: 1px solid rgba(120, 120, 120, .2); font-size: .9rem; }
    .gbm-foot a, .gbm-foot button { color: var(--gb-brand); background: none; border: 0; font: inherit; cursor: pointer; text-decoration: none; }
    .gbm-credit { margin-top: .9rem; text-align: center; font-size: .72rem; opacity: .6; }
    .gbm-credit a { color: var(--gb-gold); font-weight: 500; text-decoration: none; }
    @media (prefers-reduced-motion: reduce) { .gbm-sheet, .gbm-backdrop, .gbm-item, .gbm-dots, .gbm-x { transition: none !important; } }
</style>
