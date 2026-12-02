<footer class="mt-32 bg-plum text-white/80">
    <div class="wrap grid gap-12 py-20 md:grid-cols-4">
        <div class="md:col-span-2">
            <p class="font-display text-4xl text-white">Gen<span class="italic text-accent">Beauty</span></p>
            <p class="mt-4 max-w-md text-white/60">{{ setting('site.description') }}</p>
            <form action="{{ route('subscribe') }}" method="POST" class="mt-8 max-w-md">
                @csrf
                <label for="nl-email" class="mb-2 block text-sm text-white">Beauty tips in your inbox</label>
                <div class="flex gap-2">
                    <input id="nl-email" type="email" name="email" required placeholder="Your email" class="w-full rounded-full border border-white/20 bg-white/10 px-5 py-3 text-white placeholder-white/40 outline-none focus:border-accent">
                    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <button class="btn btn-primary shrink-0 !bg-accent !text-ink">Join</button>
                </div>
                @if(session('subscribed'))<p class="mt-3 text-sm text-accent">{{ session('subscribed') }}</p>@endif
                @error('email')<p class="mt-3 text-sm text-red-300">{{ $message }}</p>@enderror
            </form>
        </div>
        <div>
            <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.25em] text-white">Explore</h2>
            <ul class="mt-5 space-y-3">
                @foreach([['Book now', 'book'], ['Services', 'services'], ['Gallery', 'gallery'], ['Locations', 'locations'], ['Blog', 'blog'], ['About', 'about'], ['Contact', 'contact']] as [$l, $r])
                    <li><a href="{{ route($r) }}" class="transition hover:text-accent">{{ $l }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.25em] text-white">Get in touch</h2>
            <ul class="mt-5 space-y-3">
                @if($v = setting('contact.email'))<li><a href="mailto:{{ $v }}" class="hover:text-accent">{{ $v }}</a></li>@endif
                @if($v = setting('contact.phone'))<li><a href="tel:{{ preg_replace('/\s+/', '', $v) }}" class="hover:text-accent">{{ $v }}</a></li>@endif
                @if($v = setting('contact.hours'))<li>{{ $v }}</li>@endif
                @if($v = setting('contact.address'))<li>{{ $v }}</li>@endif
            </ul>
            <div class="mt-6 flex gap-4 text-sm">
                @foreach(['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'youtube' => 'YouTube'] as $k => $l)
                    @if($u = setting('social.'.$k))<a href="{{ $u }}" target="_blank" rel="noopener" class="hover:text-accent">{{ $l }}</a>@endif
                @endforeach
            </div>
        </div>
    </div>
    <div class="border-t border-white/10 py-6 pb-24 text-center lg:pb-6 text-sm text-white/40">© {{ date('Y') }} {{ setting('site.name', 'GenBeauty') }}. All rights reserved.</div>
</footer>
