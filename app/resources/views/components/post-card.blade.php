@props(['post'])
<article class="card group">
    <a href="{{ route('blog.show', $post->slug) }}" class="block">
        <div class="aspect-[16/10] overflow-hidden"><x-media :model="$post" collection="cover" :alt="$post->title" class="h-full w-full object-cover transition duration-700 group-hover:scale-110" /></div>
        <div class="p-7">
            <p class="eyebrow">{{ $post->category?->name ?? 'Journal' }} <span class="text-ink/40">· {{ $post->reading_time }} min read</span></p>
            <h3 class="mt-3 text-3xl leading-tight">{{ $post->title }}</h3>
            <p class="mt-3 line-clamp-2 text-ink/70">{{ $post->excerpt }}</p>
            <p class="mt-5 text-sm font-semibold text-brand">Read article →</p>
        </div>
    </a>
</article>
