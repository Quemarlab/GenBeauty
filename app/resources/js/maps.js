/**
 * Maps + booking wizard. Loaded ONLY on pages that contain [data-maps] (see app.js), so the rest of the
 * site never pays for Leaflet. Map data: OpenStreetMap tiles by CARTO; routing: OSRM; search: Nominatim.
 * NOTE: Leaflet objects live in a closure (`m`), not on the Alpine component — Alpine would wrap them in
 * reactive proxies and break them.
 */
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
// Key-free OpenStreetMap tiles by default. A paid provider (MapTiler, Stadia, Mapbox…) can be set in Admin → Site settings → Maps.
const GB = window.GB || {};
const TILES = GB.tiles || 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
const ATTRIBUTION = GB.attribution || '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors';
const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content;
const brand = () => getComputedStyle(document.documentElement).getPropertyValue('--brand').trim() || '#b4577a';
export const fmt = (n) => Math.round(n).toLocaleString('en-US');

/* ---------- Map building blocks ---------- */
function makeMap(el, center = [-1.9441, 30.0619], zoom = 12) {
    const map = L.map(el, { zoomControl: false, scrollWheelZoom: false }).setView(center, zoom);
    L.control.zoom({ position: 'bottomright' }).addTo(map);
    L.tileLayer(TILES, { maxZoom: 19, attribution: ATTRIBUTION }).addTo(map);
    // Wheel zoom only after the user clicks the map, so the page can still scroll normally.
    map.on('click', () => map.scrollWheelZoom.enable());
    map.on('mouseout', () => map.scrollWheelZoom.disable());
    return map;
}

const pinIcon = (kind) => L.divIcon({ className: '', html: `<div class="gb-pin gb-pin-${kind}"><span></span></div>`, iconSize: [38, 38], iconAnchor: [19, 38], popupAnchor: [0, -34] });

function geolocate() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) return reject({ code: 0 });
        navigator.geolocation.getCurrentPosition((p) => resolve(p.coords), reject, { enableHighAccuracy: true, timeout: 12000 });
    });
}

async function fetchRoute(from, to) {
    const url = `https://router.project-osrm.org/route/v1/driving/${from[1]},${from[0]};${to[1]},${to[0]}?overview=full&geometries=geojson`;
    const d = await (await fetch(url)).json();
    if (d.code !== 'Ok') throw new Error('no route');
    const r = d.routes[0];
    return { coords: r.geometry.coordinates.map(([lng, lat]) => [lat, lng]), km: r.distance / 1000, minutes: r.duration / 60 };
}

/** Draws the route progressively with a glowing dot travelling along its tip. */
function animateRoute(map, route, group) {
    group.clearLayers();
    const pts = route.coords;
    const casing = L.polyline([], { color: '#fff', weight: 10, opacity: 0.95, lineCap: 'round' }).addTo(group);
    const line = L.polyline([], { color: brand(), weight: 5, lineCap: 'round' }).addTo(group);
    const dot = L.marker(pts[0], { icon: L.divIcon({ className: '', html: '<div class="gb-dot"></div>', iconSize: [20, 20], iconAnchor: [10, 10] }), interactive: false }).addTo(group);
    const bounds = L.latLngBounds(pts);
    if (reduced) { line.setLatLngs(pts); casing.setLatLngs(pts); dot.setLatLng(pts.at(-1)); map.fitBounds(bounds, { padding: [60, 60] }); return; }
    map.flyToBounds(bounds, { padding: [70, 70], duration: 1.1 });
    const dur = Math.min(3200, 1100 + pts.length * 3), t0 = performance.now() + 650;
    const frame = (now) => {
        const k = Math.max(0, Math.min(1, (now - t0) / dur)), e = 1 - Math.pow(1 - k, 3);
        const n = Math.max(2, Math.floor(e * pts.length)), slice = pts.slice(0, n);
        line.setLatLngs(slice); casing.setLatLngs(slice); dot.setLatLng(slice.at(-1));
        if (k < 1) requestAnimationFrame(frame);
    };
    requestAnimationFrame(frame);
}

function countTo(obj, key, to, ms = 1600) {
    if (reduced) { obj[key] = to; return; }
    const from = obj[key] || 0, t0 = performance.now();
    const step = (now) => {
        const k = Math.min(1, (now - t0) / ms);
        obj[key] = from + (to - from) * (1 - Math.pow(1 - k, 3));
        if (k < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
}

/** Shared: user's position → animated route to `target`. `vm` = Alpine state, `m` = leaflet closure. */
async function routeFromUser(vm, m, target) {
    vm.geoError = ''; vm.locating = true;
    try {
        const c = await geolocate();
        const here = [c.latitude, c.longitude];
        m.you?.remove();
        m.you = L.marker(here, { icon: pinIcon('you') }).addTo(m.map);
        const route = await fetchRoute(here, [target.lat, target.lng]);
        vm.routeInfo = { name: target.name, km: 0, minutes: 0, shown: true };
        animateRoute(m.map, route, m.route);
        setTimeout(() => { countTo(vm.routeInfo, 'minutes', route.minutes, 1800); countTo(vm.routeInfo, 'km', route.km, 1800); }, 500);
    } catch (e) {
        vm.geoError = e && e.code === 1 ? 'Allow location access in your browser to see your travel time.' : e && e.code === 0 ? 'Your browser cannot share its location.' : 'We could not calculate the route right now. Please try again.';
    }
    vm.locating = false;
}

async function nominatim(path) {
    const r = await fetch('https://nominatim.openstreetmap.org/' + path, { headers: { Accept: 'application/json' } });
    return r.json();
}

/* ---------- Alpine components ---------- */
export function register(Alpine) {
    /* /locations — all shops & sites on one map */
    Alpine.data('locationsPage', (locations) => {
        const m = { map: null, route: null, you: null, markers: {} };
        return {
            locations, selectedId: null, routeInfo: { shown: false, km: 0, minutes: 0, name: '' }, locating: false, geoError: '',
            get selected() { return this.locations.find((l) => l.id === this.selectedId); },
            init() {
                this.$nextTick(() => {
                    m.map = makeMap(this.$refs.map);
                    m.route = L.layerGroup().addTo(m.map);
                    this.locations.forEach((l) => {
                        m.markers[l.id] = L.marker([l.lat, l.lng], { icon: pinIcon(l.type) }).addTo(m.map).on('click', () => this.select(l.id));
                    });
                    if (this.locations.length) m.map.fitBounds(L.latLngBounds(this.locations.map((l) => [l.lat, l.lng])), { padding: [80, 80], maxZoom: 14 });
                });
            },
            select(id) {
                this.selectedId = id; this.routeInfo.shown = false; m.route.clearLayers();
                const l = this.selected; m.map.flyTo([l.lat, l.lng], 15, { duration: reduced ? 0 : 1.2 });
            },
            route() { return routeFromUser(this, m, this.selected); },
            fmt,
        };
    });

    /* /book — the multi-step booking wizard */
    Alpine.data('booking', (cfg) => {
        const m = { map: null, shops: null, pin: null, pinLayer: null, route: null, you: null, zone: null, timer: null };
        return {
            cfg, step: 1, mode: null, locationId: null, pin: null, address: '', searchQ: '', searchResults: [], searching: false,
            zone: { checked: false, inKigali: null, fee: 0, busy: false, outOfRwanda: false },
            routeInfo: { shown: false, km: 0, minutes: 0, name: '' }, locating: false, geoError: '',
            pricingType: null, packageId: cfg.preselectPackage || null, peopleCount: 1,
            people: [{ role_id: cfg.roles[0]?.id ?? null, level_id: cfg.levels[0]?.id ?? null }],
            quote: null, quoteError: '', quoting: false, shownTotal: 0,
            form: { customer_name: cfg.prefill?.name ?? '', customer_email: cfg.prefill?.email ?? '', customer_phone: cfg.prefill?.phone ?? '', event_date: '', event_time: '', notes: '', website: '', consent: false },
            errors: {}, submitting: false, today: new Date().toISOString().slice(0, 10),

            init() {
                if (this.packageId) { this.pricingType = 'package'; }
                this.$watch('pin', () => this.refreshQuote());
                this.$watch('mode', () => this.refreshQuote());
                this.$watch('locationId', () => this.refreshQuote());
                this.$watch('pricingType', () => this.refreshQuote());
                this.$watch('packageId', () => this.refreshQuote());
                this.$watch('peopleCount', () => this.refreshQuote());
                this.$watch('people', () => this.refreshQuote(), { deep: true });
                this.$watch('quote', (q) => q && countTo(this, 'shownTotal', q.total, 900));
            },

            /* ----- step 1: where ----- */
            chooseMode(mode) {
                this.mode = mode; this.errors = {};
                this.$nextTick(() => { this.ensureMap(); this.applyModeLayers(); setTimeout(() => m.map.invalidateSize(), 350); });
            },
            ensureMap() {
                if (m.map) return;
                m.map = makeMap(this.$refs.map);
                m.shops = L.layerGroup().addTo(m.map); m.pinLayer = L.layerGroup().addTo(m.map); m.route = L.layerGroup().addTo(m.map);
                m.map.on('click', (e) => { if (this.mode === 'home') this.setPin(e.latlng.lat, e.latlng.lng); });
                this.cfg.locations.forEach((l) => {
                    L.marker([l.lat, l.lng], { icon: pinIcon(l.type) }).addTo(m.shops).on('click', () => this.mode === 'studio' && this.pickLocation(l.id));
                });
                if (this.cfg.kigali?.length) {
                    m.zone = L.polygon(this.cfg.kigali, { color: brand(), weight: 2, dashArray: '6 8', fillColor: brand(), fillOpacity: 0.07, interactive: false });
                }
            },
            applyModeLayers() {
                m.route.clearLayers(); m.pinLayer.clearLayers(); this.routeInfo.shown = false;
                if (this.mode === 'home') {
                    m.zone?.addTo(m.map); m.map.removeLayer(m.shops);
                    m.map.flyTo(this.cfg.center, 12, { duration: reduced ? 0 : 1 });
                    if (this.pin) this.drawPin();
                } else {
                    m.zone && m.map.removeLayer(m.zone); m.shops.addTo(m.map);
                    const pts = this.cfg.locations.map((l) => [l.lat, l.lng]);
                    if (pts.length) m.map.fitBounds(L.latLngBounds(pts), { padding: [80, 80], maxZoom: 14 });
                }
            },
            get location() { return this.cfg.locations.find((l) => l.id === this.locationId); },
            pickLocation(id) {
                this.locationId = id; this.routeInfo.shown = false; m.route.clearLayers();
                m.map.flyTo([this.location.lat, this.location.lng], 15, { duration: reduced ? 0 : 1.1 });
            },
            routeToLocation() { return routeFromUser(this, m, this.location); },

            drawPin() {
                m.pinLayer.clearLayers();
                m.pin = L.marker([this.pin.lat, this.pin.lng], { icon: pinIcon('you'), draggable: true }).addTo(m.pinLayer);
                m.pin.on('dragend', () => { const p = m.pin.getLatLng(); this.setPin(p.lat, p.lng, true); });
            },
            async setPin(lat, lng, fromDrag = false) {
                this.pin = { lat: +lat.toFixed(6), lng: +lng.toFixed(6) };
                if (!fromDrag) { this.drawPin(); m.map.flyTo([lat, lng], Math.max(m.map.getZoom(), 14), { duration: reduced ? 0 : 0.8 }); }
                this.zone = { ...this.zone, busy: true };
                try {
                    const r = await (await fetch('/book/location', { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() }, body: JSON.stringify(this.pin) })).json();
                    this.zone = { checked: true, busy: false, inKigali: r.in_kigali, fee: r.fee, outOfRwanda: !r.in_rwanda };
                } catch { this.zone = { ...this.zone, busy: false }; }
                // Human-readable address from the pin
                try {
                    const a = await nominatim(`reverse?format=jsonv2&lat=${lat}&lon=${lng}&zoom=17`);
                    if (a.display_name && !this.address) this.address = a.display_name.split(',').slice(0, 3).join(',').trim();
                } catch { /* address is optional */ }
            },
            async useMyLocation() {
                this.geoError = ''; this.locating = true;
                try { const c = await geolocate(); await this.setPin(c.latitude, c.longitude); this.address = ''; }
                catch (e) { this.geoError = e && e.code === 1 ? 'Allow location access in your browser, or search / tap the map instead.' : 'We could not get your location. Search or tap the map instead.'; }
                this.locating = false;
            },
            searchAddress() {
                clearTimeout(m.timer);
                if (this.searchQ.trim().length < 3) { this.searchResults = []; return; }
                m.timer = setTimeout(async () => {
                    this.searching = true;
                    try { this.searchResults = await nominatim(`search?format=jsonv2&limit=5&countrycodes=rw&q=${encodeURIComponent(this.searchQ)}`); } catch { this.searchResults = []; }
                    this.searching = false;
                }, 450);
            },
            pickResult(r) { this.address = r.display_name.split(',').slice(0, 3).join(',').trim(); this.searchResults = []; this.searchQ = ''; this.setPin(+r.lat, +r.lon); },

            /* ----- step 2: pricing ----- */
            get selectedPackage() { return this.cfg.packages.find((p) => p.id === this.packageId); },
            addPerson() { if (this.people.length < 30) this.people.push({ role_id: this.cfg.roles[1]?.id ?? this.cfg.roles[0]?.id, level_id: this.people.at(-1)?.level_id ?? this.cfg.levels[0]?.id }); },
            removePerson(i) { if (this.people.length > 1) this.people.splice(i, 1); },
            payload() {
                return {
                    mode: this.mode, location_id: this.mode === 'studio' ? this.locationId : null,
                    lat: this.mode === 'home' ? this.pin?.lat : null, lng: this.mode === 'home' ? this.pin?.lng : null,
                    pricing_type: this.pricingType, package_id: this.pricingType === 'package' ? this.packageId : null,
                    people_count: this.pricingType === 'package' ? this.peopleCount : null, people: this.pricingType === 'custom' ? this.people : null,
                };
            },
            ready() { return this.mode && (this.mode === 'studio' ? this.locationId : this.pin) && this.pricingType && (this.pricingType === 'custom' || this.packageId); },
            refreshQuote() {
                clearTimeout(this._q);
                if (!this.ready()) { this.quote = null; return; }
                this._q = setTimeout(async () => {
                    this.quoting = true; this.quoteError = '';
                    try {
                        const r = await fetch('/book/quote', { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() }, body: JSON.stringify(this.payload()) });
                        const d = await r.json();
                        if (!r.ok) { this.quote = null; this.quoteError = Object.values(d.errors || {}).flat()[0] || 'We could not calculate this price.'; }
                        else this.quote = d;
                    } catch { this.quoteError = 'Connection problem — please try again.'; }
                    this.quoting = false;
                }, 250);
            },

            /* ----- navigation ----- */
            canNext() {
                if (this.step === 1) return this.mode === 'studio' ? !!this.locationId : this.mode === 'home' ? !!this.pin && !this.zone.outOfRwanda : false;
                if (this.step === 2) return !!this.quote;
                if (this.step === 3) return this.form.customer_name.trim() && /.+@.+\..+/.test(this.form.customer_email) && this.form.customer_phone.trim().length >= 7 && this.form.event_date && this.form.consent;
                return true;
            },
            go(n) { this.step = n; this.$nextTick(() => { this.$refs.top.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' }); if (n === 1 && m.map) setTimeout(() => m.map.invalidateSize(), 200); }); },
            next() { if (this.canNext()) this.go(this.step + 1); },

            /* ----- submit ----- */
            async submit(kind) {
                this.submitting = true; this.errors = {};
                try {
                    const r = await fetch('/book', {
                        method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
                        body: JSON.stringify({ ...this.payload(), ...this.form, address: this.mode === 'home' ? this.address : null, kind }),
                    });
                    const d = await r.json();
                    if (r.status === 422) { this.errors = d.errors || {}; this.go(Object.keys(this.errors).some((k) => k.startsWith('customer') || k.startsWith('event')) ? 3 : 2); }
                    else if (d.redirect) window.location.href = d.redirect;
                    else this.errors = { form: ['Something went wrong. Please try again.'] };
                } catch { this.errors = { form: ['Connection problem — please try again.'] }; }
                this.submitting = false;
            },
            err(k) { return (this.errors[k] || [])[0]; },
            fmt,
            usd(n) { return Math.round(n / this.cfg.usdRate).toLocaleString('en-US'); },
        };
    });
}
