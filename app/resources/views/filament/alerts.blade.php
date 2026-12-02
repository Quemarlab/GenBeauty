{{-- Admin alert layer: polls for new notifications every 10s → soft chime, tab-title counter "(3)", optional desktop pop-up. --}}
<script>
(function () {
    if (window.__gbAlerts) return;
    window.__gbAlerts = true;
    let last = null;
    const clean = (t) => t.replace(/^\(\d+\)\s*/, '');
    function chime() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            [784, 1175, 1568].forEach((f, i) => {
                const o = ctx.createOscillator(), g = ctx.createGain(), t = ctx.currentTime + i * 0.16;
                o.type = 'sine'; o.frequency.value = f; o.connect(g); g.connect(ctx.destination);
                g.gain.setValueAtTime(0.0001, t); g.gain.exponentialRampToValueAtTime(0.18, t + 0.03); g.gain.exponentialRampToValueAtTime(0.0001, t + 0.7);
                o.start(t); o.stop(t + 0.75);
            });
        } catch (e) { /* audio blocked until the first click — fine */ }
    }
    async function poll() {
        if (!document.querySelector('.fi-topbar')) return; // not signed in (login page)
        try {
            const r = await fetch('/admin/alerts/count', { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!r.ok) return;
            const d = await r.json();
            document.title = (d.count ? '(' + d.count + ') ' : '') + clean(document.title);
            if (last !== null && d.count > last) {
                chime();
                if ('Notification' in window && Notification.permission === 'granted' && d.latest) {
                    new Notification(d.latest.title, { body: d.latest.body || '' });
                }
            }
            last = d.count;
        } catch (e) { /* offline: try again next tick */ }
    }
    // Ask once (after the first click, as browsers require) to show desktop pop-ups for new bookings.
    document.addEventListener('click', () => {
        if ('Notification' in window && Notification.permission === 'default' && !localStorage.getItem('gb-notif-asked')) {
            localStorage.setItem('gb-notif-asked', '1'); Notification.requestPermission();
        }
    }, { once: true });
    setTimeout(poll, 1500); setInterval(poll, 10000);
})();
</script>
