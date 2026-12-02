@props(['service'])
<a href="{{ route('services.show', $service->slug) }}" class="card group block">
    <div class="aspect-[4/3] overflow-hidden">
        <x-media :model="$service" collection="image" :alt="$service->name" class="h-full w-full object-cover transition duration-700 group-hover:scale-110" />
    </div>
    <div class="p-7">
        @if($service->category)<p class="eyebrow">{{ $service->category }}</p>@endif
        <h3 class="mt-2 text-3xl">{{ $service->name }}</h3>
        <p class="mt-3 line-clamp-3 text-ink/70">{{ $service->short_description }}</p>
        <div class="mt-5 flex items-center justify-between text-sm font-semibold">
            <span>@if($service->price_from)From ${{ number_format($service->price_from, 0) }}@endif @if($service->duration_minutes)<span class="font-normal text-ink/50">· {{ $service->duration_minutes }} min</span>@endif</span>
            <span class="text-brand transition group-hover:translate-x-1">Details →</span>
        </div>
    </div>
</a>
