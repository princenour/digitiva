@extends('layouts.admin')
@section('title', $r->label())
@section('content')
    <x-admin.page-header :title="$r->label()" :crumbs="[[$r->label(), null]]">
        <x-slot:actions>
            @if ($r->mayCreate(auth()->user()))<a href="{{ route('admin.resource.create', $r->key) }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" />{{ __('Ajouter') }}</a>@endif
        </x-slot:actions>
    </x-admin.page-header>

    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3" role="search">
        <div class="min-w-48 flex-1">
            <label for="q" class="label">{{ __('Rechercher') }}</label>
            <input id="q" name="q" value="{{ request('q') }}" class="input" type="search">
        </div>
        @foreach ($r->filters() as $name => $filter)
            <div>
                <label for="f-{{ $name }}" class="label">{{ $filter['label'] }}</label>
                <select id="f-{{ $name }}" name="{{ $name }}" class="input">
                    <option value="">{{ __('Tous') }}</option>
                    @foreach ($filter['options'] as $value => $text)
                        <option value="{{ $value }}" @selected((string) request($name) === (string) $value)>{{ $text }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
        <button class="btn btn-primary"><x-admin.icon name="search" class="h-4 w-4" />{{ __('Filtrer') }}</button>
        @if (request()->query())<a href="{{ route('admin.resource.index', $r->key) }}" class="btn btn-ghost">{{ __('Réinitialiser') }}</a>@endif
    </form>

    <div class="card overflow-hidden p-0">
        @if ($items->isEmpty())
            <x-admin.empty-state :title="request()->query() ? __('Aucun résultat') : __('Rien à afficher pour le moment')"
                :text="request()->query() ? __('Essayez d\'élargir votre recherche ou de réinitialiser les filtres.') : __('Les éléments créés apparaîtront ici.')">
                @if (! request()->query() && $r->mayCreate(auth()->user()))<a href="{{ route('admin.resource.create', $r->key) }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" />{{ __('Ajouter') }}</a>@endif
            </x-admin.empty-state>
        @else
        <div class="relative overflow-x-auto">
        <table class="adm-table min-w-full text-left text-sm">
            <caption class="sr-only">{{ $r->label() }}</caption>
            <thead class="bg-brand-50 text-xs uppercase tracking-wide text-gray-700">
                <tr>
                    @foreach ($r->columns() as $c)<th scope="col" class="px-4 py-3 font-semibold">{{ $c['label'] }}</th>@endforeach
                    <th scope="col" class="px-4 py-3 text-right font-semibold">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-100">
                @foreach ($items as $item)
                    <tr class="hover:bg-cream">
                        @foreach ($r->columns() as $c)
                            <td class="px-4 py-3" data-label="{{ $c['label'] }}">
                                @php $v = ($c['value'])($item); @endphp
                                @if (! empty($c['badge']) && $v !== null && $v !== '')
                                    <x-admin.status-badge :tone="isset($c['tone']) ? ($c['tone'])($item) : 'neutral'" :label="$v" />
                                @else{{ ($t = \Illuminate\Support\Str::limit((string) $v, 80)) === '' ? '—' : $t }}@endif
                            </td>
                        @endforeach
                        <td class="adm-actions whitespace-nowrap px-4 py-3 text-right" data-label="">
                            <a href="{{ route('admin.resource.show', [$r->key, $item->id]) }}" class="font-medium text-brand-700 hover:underline">{{ __('Voir') }}<span class="sr-only"> #{{ $item->id }}</span></a>
                            @if ($r->mayEdit($item, auth()->user()))
                                <span aria-hidden="true" class="mx-1 text-gray-400">·</span><a href="{{ route('admin.resource.edit', [$r->key, $item->id]) }}" class="font-medium text-brand-700 hover:underline">{{ __('Modifier') }}<span class="sr-only"> #{{ $item->id }}</span></a>
                            @endif
                            @if ($r->mayDelete($item, auth()->user()))
                                <form method="POST" action="{{ route('admin.resource.destroy', [$r->key, $item->id]) }}" class="inline" data-confirm="{{ __('Supprimer définitivement cet élément ?') }}">
                                    @csrf @method('DELETE')
                                    <span aria-hidden="true" class="mx-1 text-gray-400">·</span><button class="font-medium text-red-700 hover:underline">{{ __('Supprimer') }}<span class="sr-only"> #{{ $item->id }}</span></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        @endif
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
