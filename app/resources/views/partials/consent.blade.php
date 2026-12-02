{{-- Cookie / data banner + toast. Analytics only loads after "Accept all". --}}
<div x-data="consent(@js(setting('analytics.ga_id') ?: null))" x-cloak>
    <div x-show="open" x-transition:enter="transition duration-700 ease-out" x-transition:enter-start="translate-y-8 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
         x-transition:leave="transition duration-300" x-transition:leave-end="translate-y-8 opacity-0"
         class="fixed inset-x-3 bottom-[calc(6.4rem+env(safe-area-inset-bottom))] z-[120] mx-auto max-w-3xl rounded-3xl border border-accent/40 bg-white p-5 shadow-2xl sm:p-6 lg:bottom-6" role="dialog" aria-label="Cookie preferences">
        <div class="flex flex-wrap items-center gap-5">
            <span class="hidden text-3xl sm:block" aria-hidden="true">🍪</span>
            <div class="min-w-0 flex-1 basis-72">
                <p class="font-display text-2xl">Your privacy matters</p>
                <p class="mt-1 text-sm text-ink/65">We use essential cookies to make the site work and, only if you agree, anonymous analytics to improve it. Details in our <a href="{{ url('/privacy-policy') }}" class="link-u-brand link-u">Privacy Policy</a>.</p>
            </div>
            <div class="flex w-full flex-wrap gap-2 sm:w-auto">
                <button type="button" class="btn btn-ghost !px-6 !py-3" @click="save('essential')">Essential only</button>
                <button type="button" class="btn btn-primary !px-6 !py-3" @click="save('all')">Accept all</button>
            </div>
        </div>
    </div>
</div>
<div x-data="toast(@js(session('success') ?? ''))" @toast.window="show($event.detail)" x-cloak>
    <p x-show="msg" x-transition x-text="msg" class="toast" role="status"></p>
</div>
