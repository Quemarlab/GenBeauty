{{-- The swappable part of the blog page: post grid + pagination. Rendered inside index, or alone for ?_partial=1 --}}
<div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
    @forelse($posts as $post)
        <div class="card-in" style="--i: {{ $loop->index }}"><x-post-card :post="$post" /></div>
    @empty
        <p class="col-span-full rounded-3xl bg-white p-12 text-center text-ink/60">No articles in this category yet.</p>
    @endforelse
</div>
@if($posts->hasPages())<div class="mt-14" data-page-links>{{ $posts->links() }}</div>@endif
