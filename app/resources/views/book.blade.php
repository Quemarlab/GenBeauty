@extends('layouts.app')
@section('title', 'Book a Make-up Artist in Kigali')
@section('description', 'Book make-up at our shop or have an artist come to you anywhere in Rwanda. Pick a package or build a custom price and see your total instantly.')
@php
    $cfg = array_merge($config, [
        'locations' => $locations,
        'packages' => $packages->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'tagline' => $p->tagline, 'price' => (int) $p->price, 'people_included' => $p->people_included, 'extra' => $p->extra_person_price ? (int) $p->extra_person_price : null, 'minutes' => $p->duration_minutes, 'includes' => $p->includes ?? [], 'featured' => $p->is_featured])->values(),
        'levels' => $levels->map(fn ($l) => ['id' => $l->id, 'name' => $l->name, 'price' => (int) $l->price, 'description' => $l->description])->values(),
        'roles' => $roles->map(fn ($r) => ['id' => $r->id, 'name' => $r->name])->values(),
    ]);
@endphp
@section('content')
<x-page-hero eyebrow="Book" title="Book your look" lead="Three quick steps. See your exact price as you go — no surprises." />

<div class="wrap pb-10 pt-12" data-maps x-data="booking({{ Js::from($cfg) }})" x-ref="root">
    <div x-ref="top" class="scroll-mt-28"></div>

    {{-- progress --}}
    <ol class="mb-10 grid grid-cols-4 gap-2 text-center text-xs font-semibold uppercase tracking-widest sm:text-sm" aria-label="Progress">
        @foreach(['Where', 'Price', 'Details', 'Review'] as $i => $label)
            <li class="relative pb-3" :class="step >= {{ $i + 1 }} ? 'text-brand' : 'text-ink/40'">
                <button type="button" class="w-full py-2.5 transition" @click="{{ $i + 1 }} < step && go({{ $i + 1 }})" :class="{{ $i + 1 }} < step ? 'cursor-pointer' : 'cursor-default'">{{ $i + 1 }}. {{ $label }}</button>
                <span class="absolute inset-x-0 bottom-0 h-1 rounded-full bg-ink/10"></span>
                <span class="absolute bottom-0 left-0 h-1 rounded-full bg-brand transition-all duration-700 ease-out" :style="`width:${step >= {{ $i + 1 }} ? 100 : 0}%`"></span>
            </li>
        @endforeach
    </ol>

    <p x-show="errors.form" x-cloak class="mb-6 rounded-2xl bg-red-50 p-4 text-red-700" x-text="err('form')"></p>

    {{-- ============ STEP 1 — WHERE ============ --}}
    <section x-show="step === 1" x-transition.opacity.duration.300ms>
        <h2 class="h-lg">Where would you like your make-up done?</h2>
        <div class="mt-8 grid gap-5 md:grid-cols-2">
            @foreach([['studio', '🏠', 'Come to our shop or site', 'Visit one of our studios. See how long it takes you to get there.'], ['home', '📍', 'We come to you', 'Pin your location. We\'ll show if you are in Kigali and the travel fee.']] as [$key, $icon, $title, $text])
                <button type="button" @click="chooseMode('{{ $key }}')"
                        class="group rounded-3xl border-2 bg-white p-8 text-left transition duration-300 hover:-translate-y-1 hover:shadow-xl"
                        :class="mode === '{{ $key }}' ? 'border-brand shadow-xl shadow-brand/15' : 'border-transparent shadow-sm'">
                    <span class="text-4xl transition group-hover:scale-110 inline-block">{{ $icon }}</span>
                    <span class="mt-3 block font-display text-3xl">{{ $title }}</span>
                    <span class="mt-1 block text-ink/60">{{ $text }}</span>
                </button>
            @endforeach
        </div>

        <div x-show="mode" x-cloak x-transition class="mt-8 grid gap-6 lg:grid-cols-5">
            <div class="space-y-4 lg:col-span-2">
                {{-- studio: pick a place --}}
                <template x-if="mode === 'studio'">
                    <div class="space-y-3">
                        <p class="font-semibold">Choose a shop or site</p>
                        <template x-for="l in cfg.locations" :key="l.id">
                            <button type="button" @click="pickLocation(l.id)" class="w-full rounded-2xl border-2 bg-white p-4 text-left transition hover:shadow-md"
                                    :class="locationId === l.id ? 'border-brand' : 'border-transparent'">
                                <span class="flex items-center justify-between gap-3">
                                    <span class="font-display text-2xl" x-text="l.name"></span>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-widest" :class="l.type === 'shop' ? 'bg-brand/10 text-brand' : 'bg-accent/20 text-ink'" x-text="l.type"></span>
                                </span>
                                <span class="mt-1 block text-sm text-ink/60" x-text="l.address"></span>
                                <span class="block text-sm text-ink/50" x-text="l.hours"></span>
                            </button>
                        </template>
                        <p x-show="!cfg.locations.length" class="rounded-2xl bg-white p-5 text-ink/60">No shops are listed yet — please choose “We come to you” or contact us.</p>

                        <div x-show="locationId" x-transition class="rounded-2xl bg-plum p-5 text-white">
                            <button type="button" class="btn btn-primary w-full" @click="routeToLocation()" :disabled="locating">
                                <span x-show="!locating">⏱ How long will it take me to get there?</span><span x-show="locating" x-cloak>Finding you…</span>
                            </button>
                            <p x-show="geoError" x-text="geoError" class="mt-3 text-sm text-red-200"></p>
                            <div x-show="routeInfo.shown" x-cloak x-transition class="mt-4 grid grid-cols-2 gap-3 text-center">
                                <div class="rounded-2xl bg-white/10 p-4"><p class="font-display text-5xl" x-text="Math.round(routeInfo.minutes)"></p><p class="text-xs uppercase tracking-widest text-white/60">minutes by car</p></div>
                                <div class="rounded-2xl bg-white/10 p-4"><p class="font-display text-5xl" x-text="routeInfo.km.toFixed(1)"></p><p class="text-xs uppercase tracking-widest text-white/60">kilometres</p></div>
                                <p class="col-span-2 text-xs text-white/50">Approximate, without live traffic.</p>
                            </div>
                        </div>
                    </div>
                </template>

                {{-- home: pin your location --}}
                <template x-if="mode === 'home'">
                    <div class="space-y-4">
                        <p class="font-semibold">Where should we come?</p>
                        <button type="button" class="btn btn-primary w-full" @click="useMyLocation()" :disabled="locating"><span x-show="!locating">📍 Use my current location</span><span x-show="locating" x-cloak>Locating…</span></button>
                        <p x-show="geoError" x-text="geoError" class="text-sm text-red-600"></p>
                        <div class="relative">
                            <input type="search" x-model="searchQ" @input="searchAddress()" placeholder="…or search an address / landmark" class="field" aria-label="Search address" autocomplete="off">
                            <ul x-show="searchResults.length" x-cloak x-transition class="absolute z-[500] mt-2 max-h-64 w-full overflow-auto rounded-2xl bg-white p-2 shadow-xl">
                                <template x-for="r in searchResults" :key="r.place_id"><li><button type="button" class="block w-full rounded-xl px-3 py-2 text-left text-sm hover:bg-blush" @click="pickResult(r)" x-text="r.display_name"></button></li></template>
                            </ul>
                        </div>
                        <p class="text-sm text-ink/60">You can also tap the map, or drag the pin to the exact spot.</p>
                        <div><label class="mb-1 block text-sm font-medium" for="addr">Address / directions for our artist</label><input id="addr" x-model="address" class="field" placeholder="House number, landmark, gate colour…"></div>

                        {{-- Kigali verdict --}}
                        <div x-show="pin" x-cloak x-transition>
                            <div x-show="zone.busy" class="rounded-2xl bg-white p-5 text-ink/60">Checking your area…</div>
                            <div x-show="!zone.busy && zone.checked && zone.outOfRwanda" class="rounded-2xl bg-red-50 p-5 text-red-700">That pin is outside Rwanda. Please move it.</div>
                            <div x-show="!zone.busy && zone.checked && !zone.outOfRwanda" x-transition.scale.origin.top
                                 class="flex items-start gap-4 rounded-2xl p-5" :class="zone.inKigali ? 'bg-green-50 text-green-900' : 'bg-amber-50 text-amber-900'">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full text-xl text-white" :class="zone.inKigali ? 'bg-green-600' : 'bg-amber-500'" x-text="zone.inKigali ? '✓' : '!'"></span>
                                <span>
                                    <span class="block font-display text-2xl" x-text="zone.inKigali ? 'You are in Kigali' : 'You are outside Kigali'"></span>
                                    <span class="block text-sm">Travel fee: <strong x-text="'RWF ' + fmt(zone.fee)"></strong> <span class="opacity-60" x-text="'(≈ $' + usd(zone.fee) + ')'"></span></span>
                                </span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            {{-- the map --}}
            <div class="relative lg:col-span-3">
                <div x-ref="map" class="h-[26rem] w-full overflow-hidden rounded-3xl shadow-xl lg:h-[34rem]" style="z-index:0"></div>
                <p x-show="mode === 'home' && !pin" class="pointer-events-none absolute inset-x-0 top-4 mx-auto w-max rounded-full bg-white/95 px-5 py-2 text-sm font-medium shadow-lg">Tap the map to drop your pin</p>
            </div>
        </div>
        <div class="mt-8 flex justify-end"><button type="button" class="btn btn-primary" :disabled="!canNext()" :class="!canNext() && 'opacity-40'" @click="next()">Continue →</button></div>
    </section>

    {{-- ============ STEP 2 — PRICE ============ --}}
    <section x-show="step === 2" x-cloak x-transition.opacity.duration.300ms>
        <h2 class="h-lg">How would you like to pay for your look?</h2>
        <p class="mt-2 text-ink/60">Choose a ready-made package, or build a custom price for your group.</p>

        <div class="mt-8 inline-flex rounded-full bg-white p-1 shadow-sm" role="tablist">
            <button type="button" role="tab" class="rounded-full px-6 py-2.5 text-sm font-semibold transition" :class="pricingType === 'package' ? 'bg-brand text-white shadow' : 'text-ink/60'" @click="pricingType = 'package'">Packages</button>
            <button type="button" role="tab" class="rounded-full px-6 py-2.5 text-sm font-semibold transition" :class="pricingType === 'custom' ? 'bg-brand text-white shadow' : 'text-ink/60'" @click="pricingType = 'custom'">Custom price</button>
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                {{-- packages --}}
                <div x-show="pricingType === 'package'" x-transition class="grid gap-5 sm:grid-cols-2">
                    <template x-for="p in cfg.packages" :key="p.id">
                        <button type="button" @click="packageId = p.id; peopleCount = Math.max(peopleCount, p.people_included)" class="relative rounded-3xl border-2 bg-white p-7 text-left transition duration-300 hover:-translate-y-1 hover:shadow-xl"
                                :class="packageId === p.id ? 'border-brand shadow-xl shadow-brand/15' : 'border-transparent shadow-sm'">
                            <span x-show="p.featured" class="absolute -top-3 right-5 rounded-full bg-accent px-3 py-1 text-xs font-bold uppercase tracking-widest text-ink">Most popular</span>
                            <span class="block font-display text-3xl" x-text="p.name"></span>
                            <span class="block text-sm text-ink/60" x-text="p.tagline"></span>
                            <span class="mt-4 block font-display text-4xl text-brand" x-text="'RWF ' + fmt(p.price)"></span>
                            <span class="block text-xs text-ink/50" x-text="'≈ $' + usd(p.price) + ' · ' + p.people_included + (p.people_included > 1 ? ' people' : ' person') + (p.minutes ? ' · ' + p.minutes + ' min' : '')"></span>
                            <ul class="mt-4 space-y-1.5 text-sm"><template x-for="i in p.includes" :key="i"><li class="flex gap-2"><span class="text-brand">✓</span><span x-text="i"></span></li></template></ul>
                        </button>
                    </template>
                    <p x-show="!cfg.packages.length" class="text-ink/60">Packages coming soon — use Custom price.</p>

                    <div x-show="selectedPackage && selectedPackage.extra" x-transition class="rounded-3xl bg-white p-6 shadow-sm sm:col-span-2">
                        <p class="font-semibold">How many people in total?</p>
                        <div class="mt-3 flex items-center gap-4">
                            <button type="button" class="grid h-11 w-11 place-items-center rounded-full border border-ink/20 text-xl hover:border-brand" @click="peopleCount = Math.max(selectedPackage.people_included, peopleCount - 1)">−</button>
                            <span class="w-10 text-center font-display text-4xl" x-text="peopleCount"></span>
                            <button type="button" class="grid h-11 w-11 place-items-center rounded-full border border-ink/20 text-xl hover:border-brand" @click="peopleCount = Math.min(30, peopleCount + 1)">+</button>
                            <span class="text-sm text-ink/60" x-text="'Extra people: RWF ' + fmt(selectedPackage?.extra || 0) + ' each'"></span>
                        </div>
                    </div>
                </div>

                {{-- custom --}}
                <div x-show="pricingType === 'custom'" x-cloak x-transition class="space-y-4">
                    <div class="grid gap-3 sm:grid-cols-3">
                        <template x-for="l in cfg.levels" :key="l.id"><div class="rounded-2xl bg-white p-4 shadow-sm"><p class="font-display text-2xl" x-text="l.name"></p><p class="text-sm text-ink/60" x-text="l.description"></p><p class="mt-2 font-semibold text-brand" x-text="'from RWF ' + fmt(l.price)"></p></div></template>
                    </div>
                    <template x-for="(p, i) in people" :key="i">
                        <div class="grid items-end gap-3 rounded-2xl bg-white p-4 shadow-sm sm:grid-cols-[auto_1fr_1fr_auto]" x-transition>
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-blush font-semibold" x-text="i + 1"></span>
                            <label class="block text-sm font-medium">Who?<select class="field mt-1" x-model.number="p.role_id"><template x-for="r in cfg.roles" :key="r.id"><option :value="r.id" x-text="r.name"></option></template></select></label>
                            <label class="block text-sm font-medium">Service level<select class="field mt-1" x-model.number="p.level_id"><template x-for="l in cfg.levels" :key="l.id"><option :value="l.id" x-text="l.name"></option></template></select></label>
                            <button type="button" class="h-12 rounded-full px-4 text-ink/40 hover:text-red-600" @click="removePerson(i)" x-show="people.length > 1" aria-label="Remove person">✕</button>
                        </div>
                    </template>
                    <button type="button" class="btn btn-ghost" @click="addPerson()">+ Add another person</button>
                    <p x-show="cfg.discounts.length" class="text-sm text-ink/60">
                        <template x-for="d in cfg.discounts" :key="d.min"><span class="mr-3 inline-block rounded-full bg-accent/20 px-3 py-1" x-text="d.min + '+ people: ' + d.percent + '% off'"></span></template>
                    </p>
                </div>
            </div>

            {{-- live price card --}}
            <aside class="lg:sticky lg:top-28 lg:self-start">
                <div class="overflow-hidden rounded-3xl bg-plum p-7 text-white shadow-xl">
                    <p class="eyebrow !text-accent">Your price</p>
                    <div x-show="!quote && !quoteError" class="mt-4 text-white/60">Choose an option to see your total.</div>
                    <p x-show="quoteError" x-text="quoteError" class="mt-4 text-red-200"></p>
                    <div x-show="quote" x-cloak>
                        <ul class="mt-4 space-y-2 text-sm">
                            <template x-for="(l, i) in quote?.lines || []" :key="i"><li class="flex justify-between gap-3"><span><span x-text="l.label"></span> <span class="text-white/50" x-text="l.detail"></span></span><span x-text="fmt(l.amount)"></span></li></template>
                            <li x-show="quote?.discount > 0" class="flex justify-between text-accent"><span x-text="'Group discount (' + quote?.discount_percent + '%)'"></span><span x-text="'− ' + fmt(quote?.discount || 0)"></span></li>
                            <li x-show="mode === 'home'" class="flex justify-between"><span x-text="quote?.in_kigali ? 'Travel (Kigali)' : 'Travel (outside Kigali)'"></span><span x-text="fmt(quote?.travel_fee || 0)"></span></li>
                        </ul>
                        <div class="mt-5 border-t border-white/15 pt-4">
                            <p class="font-display text-5xl" :class="quoting && 'opacity-50'" x-text="'RWF ' + fmt(shownTotal)"></p>
                            <p class="text-sm text-white/50" x-text="'≈ $' + usd(quote?.total || 0) + ' — reference only'"></p>
                        </div>
                    </div>
                    <p class="mt-5 text-xs text-white/40">Payments are in Rwandan francs (RWF). USD is shown for reference only.</p>
                </div>
            </aside>
        </div>
        <div class="mt-8 flex justify-between"><button type="button" class="btn btn-ghost" @click="go(1)">← Back</button><button type="button" class="btn btn-primary" :disabled="!canNext()" :class="!canNext() && 'opacity-40'" @click="next()">Continue →</button></div>
    </section>

    {{-- ============ STEP 3 — DETAILS ============ --}}
    <section x-show="step === 3" x-cloak x-transition.opacity.duration.300ms class="mx-auto max-w-3xl">
        <h2 class="h-lg">Almost there — your details</h2>
        <div class="mt-8 grid gap-5 sm:grid-cols-2">
            <input type="text" x-model="form.website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
            <div><label class="mb-2 block text-sm font-medium" for="cn">Full name *</label><input id="cn" x-model="form.customer_name" class="field" autocomplete="name"><p class="mt-1 text-sm text-red-600" x-text="err('customer_name')"></p></div>
            <div><label class="mb-2 block text-sm font-medium" for="cp">Phone / WhatsApp *</label><input id="cp" x-model="form.customer_phone" type="tel" class="field" autocomplete="tel" placeholder="+250 …"><p class="mt-1 text-sm text-red-600" x-text="err('customer_phone')"></p></div>
            <div class="sm:col-span-2"><label class="mb-2 block text-sm font-medium" for="ce">Email *</label><input id="ce" x-model="form.customer_email" type="email" class="field" autocomplete="email"><p class="mt-1 text-sm text-red-600" x-text="err('customer_email')"></p></div>
            <div><label class="mb-2 block text-sm font-medium" for="cd">Date *</label><input id="cd" x-model="form.event_date" type="date" :min="today" class="field"><p class="mt-1 text-sm text-red-600" x-text="err('event_date')"></p></div>
            <div><label class="mb-2 block text-sm font-medium" for="ct">Preferred time</label><input id="ct" x-model="form.event_time" type="time" class="field"></div>
            <div class="sm:col-span-2"><label class="mb-2 block text-sm font-medium" for="cm">Anything we should know?</label><textarea id="cm" x-model="form.notes" rows="4" class="field" placeholder="Skin type, the look you want, the venue, photos you love…"></textarea></div>
        </div>
        <label class="mt-6 flex cursor-pointer items-start gap-3 rounded-2xl bg-white p-5 text-sm text-ink/75 shadow-sm">
            <input type="checkbox" x-model="form.consent" class="mt-1 h-4 w-4 shrink-0 accent-[var(--color-brand)]">
            <span>I agree to the <a href="{{ url('/privacy-policy') }}" target="_blank" class="link-u-brand link-u">Privacy Policy</a> and <a href="{{ url('/terms') }}" target="_blank" class="link-u-brand link-u">Terms</a>. My details are used only to handle this booking.</span>
        </label>
        <p class="mt-2 px-1 text-sm text-red-600" x-text="err('consent')"></p>
        @auth<p class="mt-4 text-sm text-ink/55">Signed in as <strong>{{ auth()->user()->name }}</strong> — this booking will appear in <a href="{{ route('account') }}" class="link-u-brand link-u">your account</a>.</p>@else<p class="mt-4 text-sm text-ink/55">Have an account? <a href="{{ route('login') }}" class="link-u-brand link-u">Sign in</a> to track this booking and skip typing next time.</p>@endauth
        <div class="mt-8 flex justify-between"><button type="button" class="btn btn-ghost" @click="go(2)">← Back</button><button type="button" class="btn btn-primary" :disabled="!canNext()" :class="!canNext() && 'opacity-40'" @click="next()">Review →</button></div>
    </section>

    {{-- ============ STEP 4 — REVIEW ============ --}}
    <section x-show="step === 4" x-cloak x-transition.opacity.duration.300ms class="mx-auto max-w-3xl">
        <h2 class="h-lg">Review &amp; send</h2>
        <div class="mt-8 space-y-4 rounded-3xl bg-white p-8 shadow-sm">
            <dl class="grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-ink/50">Where</dt><dd class="font-semibold" x-text="mode === 'studio' ? (location?.name + ' — ' + (location?.address || '')) : ('We come to: ' + (address || 'your pinned location') + (zone.inKigali ? ' (Kigali)' : ' (outside Kigali)'))"></dd></div>
                <div><dt class="text-ink/50">When</dt><dd class="font-semibold" x-text="form.event_date + (form.event_time ? ' at ' + form.event_time : '')"></dd></div>
                <div><dt class="text-ink/50">Client</dt><dd class="font-semibold" x-text="form.customer_name + ' · ' + form.customer_phone"></dd></div>
                <div><dt class="text-ink/50">People</dt><dd class="font-semibold" x-text="quote?.people"></dd></div>
            </dl>
            <ul class="divide-y divide-ink/10 text-sm"><template x-for="(l, i) in quote?.lines || []" :key="i"><li class="flex justify-between py-2"><span><span x-text="l.label"></span> <span class="text-ink/50" x-text="l.detail"></span></span><span x-text="fmt(l.amount)"></span></li></template>
                <li x-show="quote?.discount > 0" class="flex justify-between py-2 text-green-700"><span>Group discount</span><span x-text="'− ' + fmt(quote?.discount || 0)"></span></li>
                <li x-show="mode === 'home'" class="flex justify-between py-2"><span>Travel</span><span x-text="fmt(quote?.travel_fee || 0)"></span></li></ul>
            <div class="flex items-end justify-between border-t border-ink/10 pt-4"><span class="text-ink/60">Total</span><span class="text-right"><span class="block font-display text-5xl text-brand" x-text="'RWF ' + fmt(quote?.total || 0)"></span><span class="text-sm text-ink/50" x-text="'≈ $' + usd(quote?.total || 0) + ' (reference)'"></span></span></div>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <button type="button" class="btn btn-primary !py-5" :disabled="submitting" @click="submit('booking')"><span x-show="!submitting">Book now</span><span x-show="submitting" x-cloak>Sending…</span></button>
            <button type="button" class="btn btn-ghost !py-5" :disabled="submitting" @click="submit('request')">Request a quote instead</button>
        </div>
        <p class="mt-4 text-sm text-ink/60"><strong>Book now</strong> reserves your slot at this price — our team confirms shortly. <strong>Request a quote</strong> if you want us to review your needs first. You pay on the day (cash or Mobile Money) — online payment is coming soon.</p>
        <div class="mt-6"><button type="button" class="btn btn-ghost" @click="go(3)">← Back</button></div>
    </section>
</div>
@endsection
