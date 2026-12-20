<a href="{{ route('projects.show', $project) }}" class="group tilt-card card block overflow-hidden p-0 transition hover:shadow-lg" data-reveal data-tilt>
    <x-cover :media="$project->cover" :label="$project->title" />
    <div class="p-5">
        @if ($project->category)<span class="badge">{{ $project->category->name }}</span>@endif
        <h3 class="mt-2 text-lg font-semibold">{{ $project->title }}</h3>
        <p class="mt-1 line-clamp-2 text-sm text-gray-600">{{ $project->summary }}</p>
        @if ($project->technologyList())
            <ul class="mt-3 flex flex-wrap gap-1" aria-label="{{ __('Technologies') }}">@foreach (array_slice($project->technologyList(), 0, 4) as $t)<li class="rounded bg-cream px-2 py-0.5 text-xs text-gray-700">{{ $t }}</li>@endforeach</ul>
        @endif
        <span class="card-more">{{ __('Découvrir') }} <span aria-hidden="true">→</span></span>
    </div>
</a>
