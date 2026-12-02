<div x-show="open" x-cloak x-transition.opacity @keydown.escape.window="close()" @keydown.arrow-right.window="open && next()" @keydown.arrow-left.window="open && prev()"
     class="fixed inset-0 z-[90] flex items-center justify-center bg-black/90 p-4" role="dialog" aria-modal="true" aria-label="Photo viewer">
    <button @click="close()" class="absolute right-5 top-5 grid h-12 w-12 place-items-center rounded-full bg-white/10 text-2xl text-white hover:bg-white/20" aria-label="Close">×</button>
    <button @click="prev()" class="absolute left-3 grid h-12 w-12 place-items-center rounded-full bg-white/10 text-2xl text-white hover:bg-white/20 sm:left-8" aria-label="Previous">‹</button>
    <template x-if="items[index]"><img :src="items[index].src" :alt="items[index].alt" class="max-h-[90vh] max-w-full rounded-xl object-contain shadow-2xl"></template>
    <button @click="next()" class="absolute right-3 grid h-12 w-12 place-items-center rounded-full bg-white/10 text-2xl text-white hover:bg-white/20 sm:right-8" aria-label="Next">›</button>
</div>
