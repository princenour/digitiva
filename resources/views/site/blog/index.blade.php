@extends('layouts.public')
@section('title', __('Blog et actualités'))
@section('description', __('Actualités de DIGITIVA, conseils numériques et retours d\'expérience.'))
@section('content')
    @include('partials.page-head', ['title' => __('Blog & actualités'), 'lead' => __('Conseils, retours d\'expérience et vie de la Junior Entreprise.')])
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6">
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <nav aria-label="{{ __('Filtrer par catégorie') }}" class="flex flex-wrap gap-2">
                <a href="{{ route('blog.index', array_filter(['q' => request('q')])) }}" @class(['btn', 'btn-primary' => ! $current, 'btn-ghost' => $current])>{{ __('Toutes') }}</a>
                @foreach ($categories as $c)
                    <a href="{{ route('blog.index', array_filter(['categorie' => $c->slug, 'q' => request('q')])) }}" @class(['btn', 'btn-primary' => $current?->id === $c->id, 'btn-ghost' => $current?->id !== $c->id])>{{ $c->name }}</a>
                @endforeach
            </nav>
            <form method="GET" role="search" class="flex gap-2">
                @if ($current)<input type="hidden" name="categorie" value="{{ $current->slug }}">@endif
                <label for="q" class="sr-only">{{ __('Rechercher un article') }}</label>
                <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="{{ __('Rechercher…') }}" class="input w-56">
                <button class="btn btn-primary">{{ __('OK') }}</button>
            </form>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post) @include('partials.post-card', ['post' => $post]) @empty
                <p class="col-span-full py-10 text-center text-gray-500">{{ __('Aucun article ne correspond.') }}</p>
            @endforelse
        </div>
        <div class="mt-8">{{ $posts->links() }}</div>
    </section>
@endsection
