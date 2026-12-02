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
