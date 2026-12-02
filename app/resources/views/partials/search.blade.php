{{-- Site-wide search. Opens with the header button, "/" or Ctrl/Cmd+K. Live results, keyboard friendly, full-screen on phones. --}}
<div x-data="siteSearch(@js(route('search', [], false)))" x-cloak>
    <div x-show="open" class="fixed inset-0 z-[150]" role="dialog" aria-modal="true" aria-label="Search" @keydown.escape.window="open && hide()">
        <div x-show="open" x-transition.opacity.duration.250ms class="absolute inset-0 bg-plum/60 backdrop-blur-sm" @click="hide()"></div>

        <div x-show="open" x-transition:enter="transition duration-300 ease-[cubic-bezier(.2,.8,.2,1)]" x-transition:enter-start="opacity-0 -translate-y-4 scale-[.97]" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 -translate-y-3 scale-[.98]"
             class="search-panel relative mx-auto flex h-full w-full flex-col overflow-hidden bg-ivory sm:mt-[9vh] sm:h-auto sm:max-h-[78vh] sm:max-w-2xl sm:rounded-[2rem] sm:border sm:border-accent/40 sm:shadow-2xl">
            <div class="flex items-center gap-3 border-b border-ink/10 px-5 py-4" style="padding-top: max(1rem, env(safe-area-inset-top))">
                <svg class="h-6 w-6 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input x-ref="input" x-model="q" @input="input()" @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)" @keydown.enter.prevent="go()"
                       type="search" inputmode="search" enterkeyhint="search" autocomplete="off" autocapitalize="off" spellcheck="false" placeholder="Search services, prices, articles…" aria-label="Search the site"
                       class="min-w-0 flex-1 bg-transparent text-lg outline-none placeholder:text-ink/40 [&::-webkit-search-cancel-button]:hidden">
                <svg x-show="loading" class="h-5 w-5 animate-spin text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a9 9 0 1 0 9 9" stroke-linecap="round"/></svg>
                <button type="button" x-show="q && !loading" @click="q = ''; run(); $refs.input.focus()" class="grid h-8 w-8 place-items-center rounded-full text-ink/50 hover:bg-blush" aria-label="Clear">✕</button>
                <button type="button" @click="hide()" class="rounded-full border border-ink/15 px-3 py-1.5 text-xs font-medium uppercase tracking-widest text-ink/60 hover:border-brand hover:text-brand">Close</button>
            </div>

            <div x-ref="list" class="flex-1 overflow-y-auto overscroll-contain px-3 pb-3 pt-2" style="-webkit-overflow-scrolling: touch">
                <template x-if="searched && !rows.length && q.trim().length >= 2">
                    <div class="px-4 py-14 text-center">
                        <p class="font-display text-3xl">Nothing found</p>
                        <p class="mt-2 text-ink/60">Try a shorter word, or browse our <a href="{{ route('services') }}" class="link-u-brand link-u">services</a>.</p>
                    </div>
                </template>
                <template x-for="g in rows" :key="g.label">
                    <section class="pt-3">
                        <h3 class="eyebrow px-3 pb-1.5" x-text="g.label"></h3>
                        <template x-for="it in g.items" :key="it.idx">
                            <a :href="it.url" :data-active="active === it.idx" @mousemove="active = it.idx"
                               class="flex items-center gap-4 rounded-2xl px-3 py-2.5 transition-colors" :class="active === it.idx ? 'bg-blush' : ''">
                                <template x-if="it.image"><img :src="it.image" alt="" class="h-12 w-12 shrink-0 rounded-xl object-cover" loading="lazy"></template>
                                <template x-if="!it.image"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-brand/10 font-display text-xl text-brand" x-text="(it.title || '?').charAt(0)"></span></template>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate font-display text-xl leading-tight" x-html="hl(it.title)"></span>
                                    <span class="block truncate text-sm text-ink/55" x-text="it.subtitle"></span>
                                </span>
                                <span class="text-brand transition" :class="active === it.idx ? 'translate-x-0 opacity-100' : '-translate-x-1 opacity-0'">→</span>
                            </a>
                        </template>
                    </section>
                </template>
            </div>

            <div class="hidden items-center justify-between gap-4 border-t border-ink/10 px-5 py-3 text-xs text-ink/50 sm:flex">
                <span class="flex gap-4"><span><kbd class="kbd">↑</kbd> <kbd class="kbd">↓</kbd> navigate</span><span><kbd class="kbd">↵</kbd> open</span><span><kbd class="kbd">esc</kbd> close</span></span>
                <a :href="'{{ route('search') }}?q=' + encodeURIComponent(q)" x-show="q.trim().length >= 2" class="link-u-brand link-u">See all results →</a>
            </div>
        </div>
    </div>
</div>
