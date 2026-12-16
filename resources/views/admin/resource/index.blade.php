@extends('layouts.admin')
@section('title', $r->label())
@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">{{ $r->label() }}</h1>
        @if ($r->canCreate())
            <a href="{{ route('admin.resource.create', $r->key) }}" class="btn btn-primary">+ {{ __('Ajouter') }}</a>
        @endif
    </div>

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
        <button class="btn btn-primary">{{ __('Filtrer') }}</button>
        @if (request()->query())<a href="{{ route('admin.resource.index', $r->key) }}" class="btn btn-ghost">{{ __('Réinitialiser') }}</a>@endif
    </form>

    <div class="card overflow-x-auto p-0">
        <table class="min-w-full text-left text-sm">
            <caption class="sr-only">{{ $r->label() }}</caption>
            <thead class="bg-brand-50 text-xs uppercase tracking-wide text-gray-600">
                <tr>
                    @foreach ($r->columns() as $c)<th scope="col" class="px-4 py-3">{{ $c['label'] }}</th>@endforeach
                    <th scope="col" class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-100">
                @forelse ($items as $item)
                    <tr class="hover:bg-cream">
                        @foreach ($r->columns() as $c)
                            <td class="px-4 py-3">
                                @php $v = ($c['value'])($item); @endphp
                                @if (! empty($c['badge']) && $v !== null && $v !== '')<span class="badge">{{ $v }}</span>@else{{ \Illuminate\Support\Str::limit((string) $v, 80) }}@endif
                            </td>
                        @endforeach
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.resource.show', [$r->key, $item->id]) }}" class="text-brand-700 hover:underline">{{ __('Voir') }}<span class="sr-only"> #{{ $item->id }}</span></a>
                            @if ($r->canEdit($item, auth()->user()))
                                · <a href="{{ route('admin.resource.edit', [$r->key, $item->id]) }}" class="text-brand-700 hover:underline">{{ __('Modifier') }}<span class="sr-only"> #{{ $item->id }}</span></a>
                            @endif
                            @if ($r->canDelete($item, auth()->user()))
                                <form method="POST" action="{{ route('admin.resource.destroy', [$r->key, $item->id]) }}" class="inline"
                                      onsubmit="return confirm(@js(__('Supprimer définitivement cet élément ?')))">
                                    @csrf @method('DELETE')
                                    · <button class="text-red-700 hover:underline">{{ __('Supprimer') }}<span class="sr-only"> #{{ $item->id }}</span></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($r->columns()) + 1 }}" class="px-4 py-10 text-center text-gray-500">{{ __('Aucun résultat.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
