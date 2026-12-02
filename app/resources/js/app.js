import Alpine from 'alpinejs';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

window.Alpine = Alpine;
gsap.registerPlugin(ScrollTrigger);

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- Alpine components ---------- */
Alpine.data('lightbox', () => ({
    open: false, items: [], index: 0,
    show(i) { this.index = i; this.open = true; document.documentElement.style.overflow = 'hidden'; },
    close() { this.open = false; document.documentElement.style.overflow = ''; },
    next() { this.index = (this.index + 1) % this.items.length; },
    prev() { this.index = (this.index - 1 + this.items.length) % this.items.length; },
}));

Alpine.data('themeToggle', () => ({
    dark: document.documentElement.classList.contains('dark'),
    toggle() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        try { localStorage.setItem('gb-theme', this.dark ? 'dark' : 'light'); } catch (e) { /* private mode */ }
    },
}));

Alpine.data('compare', () => ({
    pos: 50,
    move(e) {
        const r = this.$refs.box.getBoundingClientRect();
        const x = (e.touches ? e.touches[0].clientX : e.clientX) - r.left;
        this.pos = Math.min(100, Math.max(0, (x / r.width) * 100));
    },
}));

/* ---------- Forms without page reloads ----------
   <form x-data="ajaxForm" @submit.prevent="submit($event)"> posts via fetch, shows field errors inline,
   and follows the server's redirect. Without JavaScript the same form still works as a normal POST. */
Alpine.data('ajaxForm', (opts = {}) => ({
    busy: false, errors: {}, message: '', ok: false,
    async submit(ev) {
        const form = ev.target.closest('form') || ev.target;
        this.busy = true; this.errors = {}; this.message = ''; this.ok = false;
        try {
            const res = await fetch(form.action, {
                method: (form.getAttribute('method') || 'POST').toUpperCase(), credentials: 'same-origin', body: new FormData(form),
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
            });
            let d = {}; try { d = await res.json(); } catch (e) { /* non-JSON */ }
            if (res.status === 422) { this.errors = d.errors || {}; this.message = Object.values(this.errors).flat()[0] || d.message || 'Please check the highlighted fields.'; }
            else if (res.status === 419) { this.message = 'Your session expired. Refreshing…'; setTimeout(() => location.reload(), 900); }
            else if (res.status === 429) { this.message = 'Too many attempts. Please wait a minute and try again.'; }
            else if (!res.ok) { this.message = 'Something went wrong on our side. Please try again.'; }
            else {
                this.ok = true; this.message = d.message || 'Done.';
                if (opts.toast) window.dispatchEvent(new CustomEvent('toast', { detail: this.message }));
                if (opts.reset !== false && !d.redirect) form.reset();
                if (d.redirect) setTimeout(() => { location.href = d.redirect; }, opts.delay ?? 450);
            }
        } catch (e) { this.message = 'Connection problem — please check your internet and try again.'; }
        this.busy = false;
    },
    err(k) { return (this.errors[k] || [])[0]; },
}));

Alpine.data('toast', (initial = '') => ({
    msg: initial, timer: null,
    init() { if (this.msg) this.hide(4500); },
    show(m) { this.msg = m; this.hide(4000); },
    hide(ms) { clearTimeout(this.timer); this.timer = setTimeout(() => (this.msg = ''), ms); },
}));

/* Cookie consent: essentials always; analytics (Google Analytics) ONLY after the visitor opts in. */
Alpine.data('consent', (gaId = null) => ({
    open: false, choice: null,
    init() {
        try { this.choice = localStorage.getItem('gb-consent'); } catch (e) { /* private mode */ }
        if (!this.choice) setTimeout(() => (this.open = true), 1600); else this.apply();
        window.addEventListener('open-consent', () => (this.open = true));
    },
    save(c) { this.choice = c; try { localStorage.setItem('gb-consent', c); } catch (e) { /* ignore */ } this.open = false; this.apply(); },
    apply() {
        if (this.choice !== 'all' || !gaId || window.__gaLoaded) return;
        window.__gaLoaded = true;
        const s = document.createElement('script'); s.async = true; s.src = 'https://www.googletagmanager.com/gtag/js?id=' + gaId; document.head.appendChild(s);
        window.dataLayer = window.dataLayer || []; window.gtag = function () { dataLayer.push(arguments); };
        gtag('js', new Date()); gtag('config', gaId, { anonymize_ip: true });
    },
}));

/* Gallery: filter chips swap the photos in place — no reload. The URL still updates (shareable, SEO-friendly). */
Alpine.data('gallery', (cfg) => ({
    filter: cfg.current || 'all', albums: cfg.albums, base: cfg.base, open: false, items: [], index: 0,
    init() {
        window.addEventListener('popstate', () => { const m = location.pathname.match(/\/gallery\/([^/]+)/); this.filter = m ? m[1] : 'all'; });
    },
    matches(album) { return this.filter === 'all' || this.filter === album; },
    get album() { return this.albums.find((a) => a.slug === this.filter); },
    setFilter(slug) {
        this.filter = slug;
        history.pushState({}, '', slug === 'all' ? this.base : this.base + '/' + slug);
        document.title = (this.album ? this.album.title + ' — ' : '') + cfg.title;
    },
    openAt(el) {
        const vis = [...this.$root.querySelectorAll('[data-g]')].filter((e) => e.offsetParent !== null);
        this.items = vis.map((e) => ({ src: e.dataset.full, alt: e.dataset.alt }));
        this.index = Math.max(0, vis.indexOf(el)); this.open = true; document.documentElement.style.overflow = 'hidden';
    },
    close() { this.open = false; document.documentElement.style.overflow = ''; },
    next() { this.index = (this.index + 1) % this.items.length; },
    prev() { this.index = (this.index - 1 + this.items.length) % this.items.length; },
}));

/* In-place listings (blog categories + pagination): fetch just the changed part, swap it, keep the URL real.
   Falls back to a normal page load if anything fails, so it can never leave a visitor stuck. */
Alpine.data('listing', (cfg) => ({
    current: cfg.current || 'all', categories: cfg.categories, loading: false,
    init() {
        window.addEventListener('popstate', () => { this.current = this.slugFromPath(); this.load(location.pathname + location.search, false); });
    },
    slugFromPath() { const m = location.pathname.match(new RegExp('/' + cfg.categoryPath + '/([^/]+)')); return m ? m[1] : 'all'; },
    urlFor(slug) { return slug === 'all' ? cfg.base : cfg.base + '/' + cfg.categoryPath + '/' + slug; },
    go(slug) { if (slug === this.current || this.loading) return; this.current = slug; this.load(this.urlFor(slug), true); },
    paginate(e) {
        const a = e.target.closest('[data-page-links] a[href]');
        if (!a || this.loading) return;
        e.preventDefault();
        this.load(a.pathname + a.search, true);
    },
    async load(url, push) {
        this.loading = true;
        try {
            const res = await fetch(url + (url.includes('?') ? '&' : '?') + '_partial=1', { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
            if (!res.ok) throw new Error(res.status);
            this.$refs.results.innerHTML = await res.text();
            if (push) history.pushState({}, '', url);
            const c = this.categories[this.current];
            document.title = (c ? c.name + ' — ' : '') + cfg.title;
            if (push && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) this.$refs.results.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (e) { location.href = url; return; }
        this.loading = false;
    },
}));

/* Site search overlay: live results, keyboard navigation, aborts stale requests. */
Alpine.data('siteSearch', (url) => ({
    open: false, q: '', groups: [], loading: false, searched: false, active: 0, timer: null, ctrl: null,
    init() {
        window.addEventListener('open-search', () => this.show());
        window.addEventListener('keydown', (e) => {
            const t = e.target, typing = ['INPUT', 'TEXTAREA', 'SELECT'].includes(t.tagName) || t.isContentEditable;
            if ((e.key.toLowerCase() === 'k' && (e.ctrlKey || e.metaKey)) || (e.key === '/' && !typing && !e.ctrlKey && !e.metaKey)) { e.preventDefault(); this.open ? this.hide() : this.show(); }
        });
        this.$watch('open', (v) => { document.documentElement.style.overflow = v ? 'hidden' : ''; if (v) this.$nextTick(() => this.$refs.input.focus()); });
    },
    show() { this.open = true; if (!this.searched) this.run(); },
    hide() { this.open = false; },
    get rows() { let i = 0; return this.groups.map((g) => ({ label: g.label, items: g.items.map((it) => ({ ...it, idx: i++ })) })); },
    get flat() { return this.rows.flatMap((g) => g.items); },
    input() { clearTimeout(this.timer); this.timer = setTimeout(() => this.run(), 180); },
    async run() {
        this.ctrl?.abort(); this.ctrl = new AbortController(); this.loading = true;
        try {
            const r = await fetch(`${url}?json=1&q=${encodeURIComponent(this.q.trim())}`, { headers: { Accept: 'application/json' }, signal: this.ctrl.signal });
            const d = await r.json(); this.groups = d.groups; this.active = 0; this.searched = true;
        } catch (e) { if (e.name !== 'AbortError') this.groups = []; }
        this.loading = false;
    },
    move(d) { const n = this.flat.length; if (!n) return; this.active = (this.active + d + n) % n; this.$nextTick(() => this.$refs.list.querySelector('[data-active="true"]')?.scrollIntoView({ block: 'nearest' })); },
    go() { const it = this.flat[this.active]; if (it && this.q.trim().length < 2) { location.href = it.url; } else if (it) { location.href = it.url; } else if (this.q.trim()) { location.href = `${url}?q=${encodeURIComponent(this.q.trim())}`; } },
    hl(text) {
        const esc = (s) => s.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        let out = esc(String(text ?? ''));
        const re = (s) => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        this.q.trim().split(/\s+/).filter((w) => w.length > 1).forEach((w) => { out = out.replace(new RegExp('(' + re(esc(w)) + ')', 'ig'), '<mark>$1</mark>'); });
        return out;
    },
}));

/* Phone bottom bar: the ⋯ sheet opens/closes in place; swipe it down to dismiss. */
Alpine.data('mobileNav', () => ({
    open: false, dragY: 0, startY: null,
    init() {
        this.$watch('open', (v) => { document.documentElement.style.overflow = v ? 'hidden' : ''; });
        window.addEventListener('resize', () => { if (window.innerWidth >= 1024) this.close(); });
        window.addEventListener('open-search', () => this.close());
    },
    toggle() { this.open = !this.open; this.dragY = 0; },
    close() { this.open = false; this.dragY = 0; },
    ts(e) { this.startY = e.touches[0].clientY; },
    tm(e) { if (this.startY === null) return; this.dragY = Math.max(0, e.touches[0].clientY - this.startY); },
    te() { if (this.dragY > 90) this.close(); this.dragY = 0; this.startY = null; },
}));

/* Instant-feel navigation: warm the browser cache while the pointer rests on a link (or on touch start). */
(() => {
    const seen = new Set(); let timer = null;
    const ok = (a) => a && a.origin === location.origin && !a.hash && !a.target && !a.hasAttribute('download') && !/^\/(admin|logout|auth|email|account\/export)/.test(a.pathname) && a.pathname !== location.pathname;
    const warm = (a) => { if (!ok(a) || seen.has(a.href)) return; seen.add(a.href); const l = document.createElement('link'); l.rel = 'prefetch'; l.href = a.href; document.head.appendChild(l); };
    document.addEventListener('mouseover', (e) => { const a = e.target.closest?.('a[href]'); if (!a) return; clearTimeout(timer); timer = setTimeout(() => warm(a), 70); }, { passive: true });
    document.addEventListener('mouseout', () => clearTimeout(timer), { passive: true });
    document.addEventListener('touchstart', (e) => warm(e.target.closest?.('a[href]')), { passive: true });
})();


// Maps/booking code (Leaflet) is a separate chunk — only fetched on pages that ask for it.
(async () => {
    if (document.querySelector('[data-maps]')) {
        (await import('./maps.js')).register(Alpine);
    }
    Alpine.start();
})();

/* ---------- Motion ---------- */
document.addEventListener('DOMContentLoaded', () => {
    // Solid header once you scroll — for everyone, including people who asked their device for reduced motion.
    const hdr = document.getElementById('site-header');
    if (hdr) {
        const paint = () => { const on = window.scrollY > 40; hdr.classList.toggle('bg-ivory/85', on); hdr.classList.toggle('backdrop-blur-lg', on); hdr.classList.toggle('shadow-sm', on); };
        paint(); window.addEventListener('scroll', paint, { passive: true });
    }
    if (reduced) return;

    // Smooth scrolling, driven by GSAP's ticker so ScrollTrigger stays in sync
    const lenis = new Lenis({ lerp: 0.09 });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((t) => lenis.raf(t * 1000));
    gsap.ticker.lagSmoothing(0);

    // Hero headline: word-by-word mask reveal
    document.querySelectorAll('[data-split]').forEach((el) => {
        const words = el.textContent.trim().split(/\s+/);
        el.innerHTML = words.map((w) => `<span class="split-word"><span>${w}</span></span>`).join(' ');
        gsap.from(el.querySelectorAll('.split-word > span'), { yPercent: 115, rotate: 4, duration: 1.1, ease: 'power4.out', stagger: 0.08, delay: 0.15 });
    });

    // Generic scroll reveals
    gsap.utils.toArray('[data-reveal]').forEach((el) => {
        const from = el.dataset.reveal;
        const vars = { opacity: 0, duration: 1, ease: 'power3.out' };
        if (from === 'left') vars.x = -60; else if (from === 'right') vars.x = 60; else if (from === 'scale') vars.scale = 0.92; else vars.y = 50;
        gsap.fromTo(el, vars, { opacity: 1, x: 0, y: 0, scale: 1, scrollTrigger: { trigger: el, start: 'top 88%', once: true }, duration: 1, ease: 'power3.out', delay: parseFloat(el.dataset.delay || 0) });
    });

    // Staggered children (grids, lists)
    gsap.utils.toArray('[data-stagger]').forEach((el) => {
        gsap.fromTo(el.children, { opacity: 0, y: 60 }, { opacity: 1, y: 0, duration: 0.9, ease: 'power3.out', stagger: 0.12, scrollTrigger: { trigger: el, start: 'top 85%', once: true } });
    });

    // Parallax images
    gsap.utils.toArray('[data-parallax]').forEach((el) => {
        const amount = parseFloat(el.dataset.parallax || 12);
        gsap.fromTo(el, { yPercent: -amount }, { yPercent: amount, ease: 'none', scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
    });

    // Animated counters
    gsap.utils.toArray('[data-count]').forEach((el) => {
        const end = parseFloat(el.dataset.count);
        const obj = { v: 0 };
        gsap.to(obj, { v: end, duration: 2, ease: 'power2.out', scrollTrigger: { trigger: el, start: 'top 90%', once: true }, onUpdate: () => (el.textContent = (el.dataset.decimal ? (obj.v / 10).toFixed(1) : Math.round(obj.v).toLocaleString()) + (el.dataset.suffix || '')) });
    });

    // Timeline line that draws itself
    gsap.utils.toArray('[data-line]').forEach((el) => {
        gsap.to(el, { scaleX: 1, ease: 'none', scrollTrigger: { trigger: el.parentElement, start: 'top 80%', end: 'bottom 55%', scrub: true } });
    });

    // Magnetic buttons
    if (window.matchMedia('(pointer:fine)').matches) {
        document.querySelectorAll('[data-magnetic]').forEach((el) => {
            el.addEventListener('mousemove', (e) => {
                const r = el.getBoundingClientRect();
                gsap.to(el, { x: (e.clientX - r.left - r.width / 2) * 0.25, y: (e.clientY - r.top - r.height / 2) * 0.35, duration: 0.4, ease: 'power3.out' });
            });
            el.addEventListener('mouseleave', () => gsap.to(el, { x: 0, y: 0, duration: 0.7, ease: 'elastic.out(1,0.4)' }));
        });
    }

    // Header: hide on scroll down, show on scroll up
    const header = document.getElementById('site-header');
    if (header) {
        let last = 0;
        ScrollTrigger.create({
            onUpdate: (self) => {
                const y = self.scroll();
                header.classList.toggle('bg-ivory/85', y > 40);
                header.classList.toggle('backdrop-blur-lg', y > 40);
                header.classList.toggle('shadow-sm', y > 40);
                gsap.to(header, { yPercent: y > last && y > 400 ? -100 : 0, duration: 0.4, ease: 'power2.out', overwrite: true });
                last = y;
            },
        });
    }

    // Page-load fade in
    gsap.from('main', { opacity: 0, duration: 0.6, ease: 'power1.out' });
});
