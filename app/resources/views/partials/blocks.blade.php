{{-- Renders the admin "Content blocks" builder. To add a new block type: add it in PageForm.php + a @case here. --}}
@foreach($blocks as $block)
    @php $d = $block['data'] ?? []; @endphp
    @switch($block['type'])
        @case('text')
            <section class="wrap max-w-4xl pt-16">@if(!empty($d['heading']))<h2 class="h-lg" data-reveal>{{ $d['heading'] }}</h2>@endif<div class="prose-gb mt-6" data-reveal>{!! $d['body'] ?? '' !!}</div></section>
            @break
        @case('image_text')
            <section class="wrap grid items-center gap-12 pt-20 lg:grid-cols-2">
                <div class="{{ !empty($d['image_right']) ? 'lg:order-2' : '' }} aspect-[4/5] overflow-hidden rounded-3xl" data-reveal="scale">
                    @if(!empty($d['image']))<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($d['image']) }}" alt="{{ $d['heading'] ?? '' }}" class="h-full w-full object-cover" loading="lazy">@else<div class="placeholder-art h-full w-full"></div>@endif
                </div>
                <div data-reveal>@if(!empty($d['heading']))<h2 class="h-lg">{{ $d['heading'] }}</h2>@endif<div class="prose-gb mt-6">{!! $d['body'] ?? '' !!}</div></div>
            </section>
            @break
        @case('cta')
            <section class="wrap pt-20"><div class="rounded-[2.5rem] bg-brand px-8 py-16 text-center text-white" data-reveal="scale"><h2 class="h-lg">{{ $d['heading'] ?? '' }}</h2><p class="mt-4 text-white/85">{{ $d['text'] ?? '' }}</p><a href="{{ $d['button_url'] ?? '/contact' }}" class="btn btn-light mt-8">{{ $d['button_label'] ?? 'Book now' }}</a></div></section>
            @break
        @case('faq')
            <section class="wrap max-w-3xl pt-20"><h2 class="h-lg" data-reveal>{{ $d['heading'] ?? 'FAQ' }}</h2>
                <div class="mt-8 divide-y divide-ink/10" data-stagger>
                    @foreach($d['items'] ?? [] as $item)
                        <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between font-display text-2xl">{{ $item['question'] }}<span class="text-brand transition group-open:rotate-45">+</span></summary><p class="mt-3 text-ink/70">{{ $item['answer'] }}</p></details>
                    @endforeach
                </div></section>
            @push('schema')
            <script type="application/ld+json">{!! jsonld(['@type' => 'FAQPage', 'mainEntity' => collect($d['items'] ?? [])->map(fn($i) => ['@type' => 'Question', 'name' => $i['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $i['answer']]])->values()]) !!}</script>
            @endpush
            @break
    @endswitch
@endforeach
