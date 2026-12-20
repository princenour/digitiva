@extends('layouts.admin')
@section('title', __('Médiathèque'))
@section('content')
    <x-admin.page-header :title="__('Médiathèque')" :description="__('Images utilisées sur le site. Pensez au texte alternatif pour l\'accessibilité.')" :crumbs="[[__('Médiathèque'), null]]" />

    @if ($errors->any())<x-admin.alert type="error">{{ $errors->first() }}</x-admin.alert>@endif

    <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="card mb-6 grid gap-4 sm:grid-cols-3">
        @csrf
        <div class="sm:col-span-2">
            <label for="files" class="label">{{ __('Importer des images (JPG, PNG, WebP, GIF — 4 Mo max)') }}</label>
            <input id="files" name="files[]" type="file" multiple accept="image/jpeg,image/png,image/webp,image/gif" class="input" required>
        </div>
        <div>
            <label for="alt_text" class="label">{{ __('Texte alternatif') }}</label>
            <input id="alt_text" name="alt_text" class="input" maxlength="255">
        </div>
        <div><button class="btn btn-primary">{{ __('Importer') }}</button></div>
    </form>

    <form method="GET" role="search" class="mb-4 flex gap-2">
        <label for="q" class="sr-only">{{ __('Rechercher') }}</label>
        <input id="q" name="q" value="{{ request('q') }}" type="search" class="input max-w-xs" placeholder="{{ __('Rechercher un fichier') }}">
        <button class="btn btn-ghost">{{ __('Rechercher') }}</button>
    </form>

    <ul class="grid grid-cols-2 gap-4 md:grid-cols-4 xl:grid-cols-6">
        @forelse ($items as $m)
            <li class="card p-3">
                <img src="{{ $m->url }}" alt="{{ $m->alt_text }}" loading="lazy" class="mb-2 aspect-square w-full rounded-lg object-cover">
                <p class="truncate text-xs text-gray-600" title="{{ $m->original_name }}">{{ $m->original_name }}</p>
                <form method="POST" action="{{ route('admin.media.update', $m) }}" class="mt-2 flex gap-1">
                    @csrf @method('PUT')
                    <label for="alt-{{ $m->id }}" class="sr-only">{{ __('Texte alternatif') }}</label>
                    <input id="alt-{{ $m->id }}" name="alt_text" value="{{ $m->alt_text }}" class="input py-1 text-xs" placeholder="{{ __('Alt') }}">
                    <button class="btn btn-ghost px-2 py-1 text-xs">OK</button>
                </form>
                <form method="POST" action="{{ route('admin.media.destroy', $m) }}" class="mt-2" data-confirm="{{ __('Supprimer ce média ?') }}">
                    @csrf @method('DELETE')
                    <button class="text-xs text-red-700 hover:underline">{{ __('Supprimer') }}</button>
                </form>
            </li>
        @empty
            <li class="card col-span-full"><x-admin.empty-state icon="image" :title="__('Aucun média')" :text="__('Importez des images avec le formulaire ci-dessus.')" /></li>
        @endforelse
    </ul>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
