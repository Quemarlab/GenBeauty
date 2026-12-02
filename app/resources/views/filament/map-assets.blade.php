{{-- Injected into every admin page <head>. Defines the map picker used by Locations. Leaflet loads lazily, only when a picker is on screen. --}}
<script>
window.gbLocationPicker = function (lat, lng) {
    return {
        lat, lng, map: null, marker: null, query: '', status: '',
        loadLeaflet() {
            return new Promise((resolve) => {
                if (window.L) return resolve();
                const css = document.createElement('link');
                css.rel = 'stylesheet'; css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                document.head.appendChild(css);
                const js = document.createElement('script');
                js.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js'; js.onload = resolve;
                document.head.appendChild(js);
            });
        },
        async init() {
            await this.loadLeaflet();
            if (!document.getElementById('gb-dark-tiles')) { const s = document.createElement('style'); s.id = 'gb-dark-tiles'; s.textContent = '.dark .leaflet-tile-pane{filter:invert(1) hue-rotate(180deg) brightness(.92) contrast(.88) saturate(.7)}'; document.head.appendChild(s); }
            const start = [parseFloat(this.lat) || -1.9441, parseFloat(this.lng) || 30.0619];
            this.map = L.map(this.$refs.map).setView(start, parseFloat(this.lat) ? 16 : 12);
            L.tileLayer(@json(setting('maps.tile_url') ?: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png'), { attribution: @json(setting('maps.attribution') ?: '&copy; OpenStreetMap contributors'), maxZoom: 19 }).addTo(this.map);
            this.marker = L.marker(start, { draggable: true }).addTo(this.map);
            this.map.on('click', (e) => this.place(e.latlng));
            this.marker.on('dragend', () => this.place(this.marker.getLatLng()));
            setTimeout(() => this.map.invalidateSize(), 300);
        },
        place(ll) {
            this.lat = Number(ll.lat).toFixed(7);
            this.lng = Number(ll.lng).toFixed(7);
            this.marker.setLatLng(ll);
        },
        async search() {
            if (!this.query.trim()) return;
            this.status = 'Searching…';
            try {
                const r = await fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=rw&q=' + encodeURIComponent(this.query));
                const d = await r.json();
                if (!d.length) { this.status = 'Nothing found — try a landmark or click the map.'; return; }
                const ll = L.latLng(parseFloat(d[0].lat), parseFloat(d[0].lon));
                this.map.setView(ll, 17); this.place(ll); this.status = d[0].display_name;
            } catch (e) { this.status = 'Search is unavailable — click the map instead.'; }
        },
    };
};
</script>
