<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div wire:ignore x-data="gbLocationPicker($wire.$entangle('data.lat'), $wire.$entangle('data.lng'))" class="space-y-3">
        <form @submit.prevent="search()" class="flex gap-2">
            <input type="text" x-model="query" placeholder="Search an address or landmark in Rwanda…"
                   class="fi-input block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-white/10 dark:bg-white/5">
            <button type="submit" class="rounded-lg bg-primary-600 px-4 py-2 text-sm font-semibold text-white">Find</button>
        </form>
        <p x-show="status" x-text="status" class="text-xs text-gray-500"></p>
        <div x-ref="map" class="h-96 w-full overflow-hidden rounded-xl border border-gray-200 dark:border-white/10" style="z-index:0"></div>
        <p class="text-xs text-gray-500">Click the map or drag the pin. Coordinates are saved automatically.</p>
    </div>
</x-dynamic-component>
