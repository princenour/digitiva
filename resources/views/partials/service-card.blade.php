<a href="{{ route('services.show', $service) }}" class="group tilt-card card flex h-full flex-col p-0 transition hover:border-brand-500 hover:shadow-lg" data-reveal data-tilt>
    <x-cover :media="$service->cover" :label="$service->title" class="aspect-[16/9]" />
    <div class="flex flex-1 flex-col p-5">
        @if ($service->department)<p class="text-xs font-semibold uppercase tracking-wider text-brand-600">{{ $service->department->name }}</p>@endif
        <h3 class="mt-1 text-lg font-semibold">{{ $service->title }}</h3>
        <p class="mt-2 flex-1 text-sm text-gray-600">{{ $service->summary }}</p>
        @if ($service->price_info)<p class="mt-4 text-sm font-semibold text-brand-700">{{ $service->price_info }}</p>@endif
        <span class="card-more">{{ __('Découvrir') }} <span aria-hidden="true">→</span></span>
    </div>
</a>
