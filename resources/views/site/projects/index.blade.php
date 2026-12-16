@extends('layouts.public')
@section('title', $current ? $current->name.' — '.__('Réalisations') : __('Nos réalisations'))
@section('description', __('Découvrez les projets web, logiciels, design et communication réalisés par DIGITIVA.'))
@section('content')
    @include('partials.page-head', ['title' => __('Nos réalisations'), 'lead' => __('Des projets concrets, livrés pour des clients de tous secteurs.')])
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6">
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <nav aria-label="{{ __('Filtrer par catégorie') }}" class="flex flex-wrap gap-2" data-filter-nav>
                <a href="{{ route('projects.index', array_filter(['q' => request('q')])) }}" @if(! $current) aria-current="true" @endif @class(['btn', 'btn-primary' => ! $current, 'btn-ghost' => $current])>{{ __('Tous') }}</a>
                @foreach ($categories as $c)
                    <a href="{{ route('projects.index', array_filter(['categorie' => $c->slug, 'q' => request('q')])) }}" @if($current?->id === $c->id) aria-current="true" @endif @class(['btn', 'btn-primary' => $current?->id === $c->id, 'btn-ghost' => $current?->id !== $c->id])>{{ $c->name }}</a>
                @endforeach
            </nav>
            <form method="GET" role="search" class="flex gap-2">
                @if ($current)<input type="hidden" name="categorie" value="{{ $current->slug }}">@endif
                <label for="q" class="sr-only">{{ __('Rechercher un projet') }}</label>
                <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="{{ __('Rechercher…') }}" class="input w-56">
                <button class="btn btn-primary">{{ __('OK') }}</button>
            </form>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($projects as $project) @include('partials.project-card', ['project' => $project]) @empty
                <p class="col-span-full py-10 text-center text-gray-500">{{ __('Aucune réalisation ne correspond.') }}</p>
            @endforelse
        </div>
        <div class="mt-8">{{ $projects->links() }}</div>
    </section>
@endsection
