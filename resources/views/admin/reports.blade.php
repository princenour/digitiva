@extends('layouts.admin')
@section('title', __('Rapports'))
@section('content')
    <x-admin.page-header :title="__('Rapports')" :description="__('Exportez vos données au format CSV (ouvrable dans Excel). Chaque export est enregistré dans le journal.')" :crumbs="[[__('Rapports'), null]]" />
    @forelse ($reports as $key => $r)
        @if ($loop->first)<div class="grid gap-4 md:grid-cols-2">@endif
        <form method="GET" action="{{ route('admin.reports.export', $key) }}" class="card">
            <h2 class="font-display text-base font-semibold">{{ $r['label'] }}</h2>
            <div class="mt-3 flex flex-wrap items-end gap-3">
                <div><label class="label" for="r-{{ $key }}-f">{{ __('Du') }}</label><input id="r-{{ $key }}-f" type="date" name="from" class="input"></div>
                <div><label class="label" for="r-{{ $key }}-t">{{ __('Au') }}</label><input id="r-{{ $key }}-t" type="date" name="to" class="input"></div>
                <button class="btn btn-primary"><x-admin.icon name="download" class="h-4 w-4" />{{ __('Exporter') }}<span class="sr-only"> {{ $r['label'] }}</span></button>
            </div>
        </form>
        @if ($loop->last)</div>@endif
    @empty
        <div class="card"><x-admin.empty-state icon="table" :title="__('Aucun rapport disponible')" :text="__('Votre rôle ne donne accès à aucune donnée exportable.')" /></div>
    @endforelse
@endsection
