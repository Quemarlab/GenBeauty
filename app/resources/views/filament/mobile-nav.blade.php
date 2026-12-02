@php
    use Filament\Facades\Filament;

    $all = collect(Filament::getNavigation())->flatMap(fn ($g) => $g->getItems()->map(fn ($i) => [
        'label' => (string) $i->getLabel(), 'url' => $i->getUrl(), 'active' => $i->isActive(), 'badge' => $i->getBadge() ? (string) $i->getBadge() : null,
        'icon' => ($i->isActive() ? ($i->getActiveIcon() ?? $i->getIcon()) : $i->getIcon()), 'group' => $g->getLabel(),
    ]));
    // The four screens people open most go on the bar; everything else lives behind ⋯ More.
    $priority = ['Dashboard', 'Bookings', 'Enquiries', 'Services', 'Posts', 'Locations'];
    $bar = collect($priority)->map(fn ($l) => $all->firstWhere('label', $l))->filter()->take(3)->values();
    $barLabels = $bar->pluck('label')->all();
    $rest = $all->reject(fn ($i) => in_array($i['label'], $barLabels))->groupBy(fn ($i) => $i['group'] ?? 'Menu');
    $slots = [$bar->get(0), $bar->get(1)];
    $after = $bar->get(2);
@endphp
<div class="gbm" x-data="{ open: false, q: '', dragY: 0, startY: null,
        toggle() { this.open = !this.open; this.dragY = 0; this.q = ''; },
        close() { this.open = false; this.dragY = 0; },
        focusSearch() { this.close(); window.scrollTo({ top: 0, behavior: 'smooth' }); setTimeout(() => document.querySelector('.fi-global-search-field input')?.focus(), 250); },
        match(label) { return !this.q.trim() || label.toLowerCase().includes(this.q.trim().toLowerCase()); } }"
     x-init="$watch('open', v => document.documentElement.classList.toggle('gbm-lock', v)); window.addEventListener('resize', () => { if (innerWidth >= 1024) close() });
        const refresh = () => { const cur = location.pathname.replace(/\/$/, ''); $el.querySelectorAll('a.gbm-item[href], a.gbm-tile[href]').forEach(a => { const p = new URL(a.href).pathname.replace(/\/$/, ''); const on = p === cur || (p !== '/admin' && cur.startsWith(p + '/')); a.classList.toggle('is-active', on); on ? a.setAttribute('aria-current', 'page') : a.removeAttribute('aria-current'); }); };
        document.addEventListener('livewire:navigated', () => { refresh(); close(); }); refresh()"
     @keydown.escape.window="close()">
    <div class="gbm-backdrop" :class="{ 'is-open': open }" @click="close()" aria-hidden="true"></div>

    <div class="gbm-sheet" :class="{ 'is-open': open }" :style="dragY ? `transform: translateY(${dragY}px); transition: none` : ''" role="dialog" aria-label="All sections" :aria-hidden="!open">
        <div class="gbm-handle" @touchstart.passive="startY = $event.touches[0].clientY" @touchmove.passive="if (startY !== null) dragY = Math.max(0, $event.touches[0].clientY - startY)" @touchend="if (dragY > 90) close(); dragY = 0; startY = null"><span></span></div>
        <div class="gbm-scroll">
            <label class="gbm-filter"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" x-model="q" placeholder="Jump to a section…" autocomplete="off" aria-label="Filter sections"></label>
            <button type="button" class="gbm-records" @click="focusSearch()">🔎 Search bookings, clients, posts…</button>
            @foreach($rest as $group => $items)
                <div x-show="{{ Js::from($items->pluck('label')->all()) }}.some(l => match(l))">
                    <p class="gbm-group">{{ $group }}</p>
                    <div class="gbm-grid">
                        @foreach($items as $it)
                            <a href="{{ $it['url'] }}" wire:navigate class="gbm-tile {{ $it['active'] ? 'is-active' : '' }}" x-show="match({{ Js::from($it['label']) }})" @click="close()">
                                <span class="gbm-ico"><x-filament::icon :icon="$it['icon']" class="gbm-svg" /></span>
                                <span class="gbm-lbl">{{ $it['label'] }}</span>
                                @if($it['badge'])<span class="gbm-badge">{{ $it['badge'] }}</span>@endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
            <div class="gbm-foot">
                <a href="{{ url('/') }}" target="_blank" rel="noopener">↗ View website</a>
                <form method="POST" action="{{ filament()->getLogoutUrl() }}">@csrf<button type="submit">Sign out</button></form>
            </div>
            <p class="gbm-credit">Powered by Devs Team of <a href="{{ config('genbeauty.powered_by.url') }}" target="_blank" rel="noopener">{{ config('genbeauty.powered_by.name') }}</a></p>
        </div>
    </div>

    <nav class="gbm-bar" aria-label="Quick navigation">
        @foreach($slots as $it)
            @if($it)
                <a href="{{ $it['url'] }}" wire:navigate class="gbm-item {{ $it['active'] ? 'is-active' : '' }}" @if($it['active']) aria-current="page" @endif>
                    <span class="gbm-ico"><x-filament::icon :icon="$it['icon']" class="gbm-svg" />@if($it['badge'])<i class="gbm-dot">{{ $it['badge'] }}</i>@endif</span><span class="gbm-lbl">{{ $it['label'] }}</span></a>
            @endif
        @endforeach
        <button type="button" class="gbm-item gbm-center" @click="focusSearch()" aria-label="Search">
            <span class="gbm-fab"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></span><span class="gbm-lbl">Search</span></button>
        @if($after)
            <a href="{{ $after['url'] }}" wire:navigate class="gbm-item {{ $after['active'] ? 'is-active' : '' }}" @if($after['active']) aria-current="page" @endif>
                <span class="gbm-ico"><x-filament::icon :icon="$after['icon']" class="gbm-svg" />@if($after['badge'])<i class="gbm-dot">{{ $after['badge'] }}</i>@endif</span><span class="gbm-lbl">{{ $after['label'] }}</span></a>
        @endif
        <button type="button" class="gbm-item" :class="{ 'is-active': open }" @click="toggle()" :aria-expanded="open" aria-label="More">
            <span class="gbm-ico gbm-more"><span class="gbm-dots" :class="{ 'is-hidden': open }"><i></i><i></i><i></i></span>
                <svg class="gbm-x" :class="{ 'is-shown': open }" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></span>
            <span class="gbm-lbl" x-text="open ? 'Close' : 'More'">More</span></button>
    </nav>
</div>
