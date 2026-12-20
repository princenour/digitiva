@extends('layouts.admin')
@section('title', __('Site web'))
@section('content')
    <x-admin.page-header :title="__('Site web')" :description="__('Tout ce qui s\'affiche sur le site public, au même endroit.')" :crumbs="[[__('Site web'), null]]">
        <x-slot:actions><a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-ghost"><x-admin.icon name="external" class="h-4 w-4" />{{ __('Voir le site') }}<span class="sr-only"> ({{ __('nouvel onglet') }})</span></a></x-slot:actions>
    </x-admin.page-header>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($blocks as [$key, $perm, $icon, $label, $count, $hint])
            <x-admin.stat-card :icon="$icon" :label="$label" :value="$count" :hint="$hint" :href="route('admin.resource.index', $key)" />
        @endforeach
    </div>
    <div class="mt-6 grid gap-4 md:grid-cols-3">
        <a class="card hover:border-brand-500" href="{{ route('admin.site.content') }}"><h2 class="font-display font-semibold">{{ __('Textes de la page d\'accueil') }}</h2><p class="mt-1 text-sm text-gray-600">{{ __('Sous-titre, mission, vision, valeurs et bandeau final.') }}</p></a>
        @can('settings.manage')<a class="card hover:border-brand-500" href="{{ route('admin.settings.edit') }}"><h2 class="font-display font-semibold">{{ __('Paramètres du site') }}</h2><p class="mt-1 text-sm text-gray-600">{{ __('Coordonnées, réseaux sociaux, pied de page et SEO.') }}</p></a>@endcan
        @can('media.manage')<a class="card hover:border-brand-500" href="{{ route('admin.media.index') }}"><h2 class="font-display font-semibold">{{ __('Médiathèque') }}</h2><p class="mt-1 text-sm text-gray-600">{{ __('Images utilisées sur le site.') }}</p></a>@endcan
    </div>
@endsection
