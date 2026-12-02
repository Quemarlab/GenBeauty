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

// Maps/booking code (Leaflet) is a separate chunk — only fetched on pages that ask for it.
(async () => {
    if (document.querySelector('[data-maps]')) {
        (await import('./maps.js')).register(Alpine);
    }
    Alpine.start();
})();

/* ---------- Motion ---------- */
document.addEventListener('DOMContentLoaded', () => {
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
