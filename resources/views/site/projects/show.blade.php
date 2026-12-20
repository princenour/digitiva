@extends('layouts.public')
@section('title', $project->title)
@section('description', $project->summary)
@if ($project->cover)@section('og_image', $project->cover->url)@endif
@section('content')
    @include('partials.page-head', ['title' => $project->title, 'lead' => $project->summary, 'eyebrow' => $project->category?->name ?? __('Réalisation')])
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-3">
        <article class="lg:col-span-2">
            @if ($project->cover)<x-cover :media="$project->cover" :label="$project->title" class="mb-8 aspect-[16/9] rounded-2xl" />@endif
            @if ($project->description)<div class="whitespace-pre-line text-gray-700">{{ $project->description }}</div>@endif
            @if ($project->gallery->isNotEmpty())
                <h2 class="mt-10 text-2xl font-bold">{{ __('Captures d\'écran') }}</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">@foreach ($project->gallery as $g)<img src="{{ $g->url }}" alt="{{ $g->alt_text ?: $project->title }}" loading="lazy" class="rounded-xl ring-1 ring-brand-100">@endforeach</div>
            @endif
        </article>
        <aside>
            <dl class="card sticky top-24 space-y-3 text-sm">
                @if ($project->show_client && $project->client_name)<div><dt class="text-gray-500">{{ __('Client') }}</dt><dd class="font-medium">{{ $project->client_name }}</dd></div>@endif
                @if ($project->service)<div><dt class="text-gray-500">{{ __('Service') }}</dt><dd><a class="text-brand-700 underline" href="{{ route('services.show', $project->service) }}">{{ $project->service->title }}</a></dd></div>@endif
                <div><dt class="text-gray-500">{{ __('Publié le') }}</dt><dd>{{ $project->published_at?->translatedFormat('d F Y') ?? __('Non publié') }}</dd></div>
                @if ($project->technologyList())<div><dt class="text-gray-500">{{ __('Technologies') }}</dt><dd class="mt-1 flex flex-wrap gap-1">@foreach ($project->technologyList() as $t)<span class="badge">{{ $t }}</span>@endforeach</dd></div>@endif
                @if ($project->project_url)<a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary w-full">{{ __('Voir le projet') }}<span class="sr-only"> ({{ __('nouvel onglet') }})</span></a>@endif
            </dl>
        </aside>
    </div>
    @if ($related->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6"><h2 class="mb-4 text-2xl font-bold">{{ __('Autres réalisations') }}</h2>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@foreach ($related as $project) @include('partials.project-card', ['project' => $project]) @endforeach</div></section>
    @endif
@endsection
