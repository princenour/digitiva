@extends('layouts.admin')
@section('title', __('Recherche'))
@section('content')
    <x-admin.page-header :title="__('Recherche')" :crumbs="[[__('Recherche'), null]]" />
    <form method="GET" action="{{ route('admin.search') }}" role="search" class="card mb-6 flex gap-3">
        <label for="s-q" class="sr-only">{{ __('Rechercher dans le back-office') }}</label>
        <input id="s-q" type="search" name="q" value="{{ $term }}" class="input flex-1" placeholder="{{ __('Client, projet, article, demande…') }}" minlength="2" autofocus>
        <button class="btn btn-primary"><x-admin.icon name="search" class="h-4 w-4" />{{ __('Rechercher') }}</button>
    </form>
    @if (mb_strlen($term) < 2)
        <p class="text-sm text-gray-600">{{ __('Saisissez au moins 2 caractères.') }}</p>
    @else
        @forelse ($groups as $g)
            <x-admin.section :title="$g['label']" class="mb-4">
                <ul class="divide-y divide-brand-100 text-sm">
                    @foreach ($g['items'] as $i)<li><a class="block py-2 font-medium hover:text-brand-700 hover:underline" href="{{ route('admin.resource.show', [$g['key'], $i['id']]) }}">{{ $i['title'] }}</a></li>@endforeach
                </ul>
            </x-admin.section>
        @empty
            <div class="card"><x-admin.empty-state icon="search" :title="__('Aucun résultat')" :text="__('Aucun élément ne correspond à « :q » dans les modules auxquels vous avez accès.', ['q' => $term])" /></div>
        @endforelse
    @endif
@endsection
