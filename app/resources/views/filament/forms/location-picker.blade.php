<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div wire:ignore x-data="gbLocationPicker($wire.$entangle('data.lat'), $wire.$entangle('data.lng'))" style="display:flex;flex-direction:column;gap:.75rem;width:100%">
        <div style="display:flex;gap:.5rem;align-items:stretch">
            <input type="text" x-model="query" @keydown.enter.prevent="search()" placeholder="Search an address or landmark in Rwanda…"
                   style="flex:1;padding:.55rem .8rem;border:1px solid rgba(120,120,120,.4);border-radius:.6rem;background:transparent;color:inherit;font-size:.9rem">
            <button type="button" @click="search()" style="padding:.55rem 1.4rem;border-radius:.6rem;background:#9b3f58;color:#fff;font-weight:600;font-size:.9rem;flex:none">Find</button>
        </div>
        <p x-show="status" x-text="status" style="font-size:.8rem;opacity:.7"></p>
        <div x-ref="map" style="height:26rem;width:100%;border-radius:.9rem;overflow:hidden;border:1px solid rgba(120,120,120,.35);z-index:0"></div>
        <p style="font-size:.8rem;opacity:.65">Click the map or drag the pin. Latitude and longitude below are filled in automatically.</p>
    </div>
</x-dynamic-component>
