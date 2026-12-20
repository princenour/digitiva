@extends('layouts.admin')
@section('title', __('Tableau des tâches'))
@section('content')
    @php $order = array_map(fn ($c) => $c->value, $columns); @endphp
    <x-admin.page-header :title="__('Tableau des tâches')" :description="__('Faites avancer les tâches d\'une colonne à l\'autre.')"
        :crumbs="[[__('Tâches'), route('admin.resource.index', 'taches')], [__('Tableau'), null]]">
        <x-slot:actions>
            <a href="{{ route('admin.resource.index', 'taches') }}" class="btn btn-ghost">{{ __('Vue liste') }}</a>
            <a href="{{ route('admin.resource.create', 'taches') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" />{{ __('Nouvelle tâche') }}</a>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3" role="search">
        <div>
            <label for="b-mine" class="label">{{ __('Affichage') }}</label>
            <select id="b-mine" name="mine" class="input"><option value="">{{ __('Toutes les tâches') }}</option><option value="1" @selected(request('mine'))>{{ __('Mes tâches') }}</option></select>
        </div>
        @foreach (['project', 'assignee'] as $name)
            <div>
                <label for="b-{{ $name }}" class="label">{{ $filters[$name]['label'] }}</label>
                <select id="b-{{ $name }}" name="{{ $name }}" class="input"><option value="">{{ __('Tous') }}</option>
                    @foreach ($filters[$name]['options'] as $v => $t)<option value="{{ $v }}" @selected((string) request($name) === (string) $v)>{{ $t }}</option>@endforeach
                </select>
            </div>
        @endforeach
        <button class="btn btn-primary">{{ __('Filtrer') }}</button>
        @if (request()->query())<a href="{{ route('admin.tasks.board') }}" class="btn btn-ghost">{{ __('Réinitialiser') }}</a>@endif
    </form>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($columns as $col)
            @php $list = $tasks[$col->value] ?? collect(); $i = array_search($col->value, $order, true); @endphp
            <section class="rounded-2xl border border-brand-100 bg-brand-50/60 p-3" aria-labelledby="col-{{ $col->value }}">
                <h2 id="col-{{ $col->value }}" class="mb-3 flex items-center justify-between px-1 font-display text-sm font-semibold">
                    {{ $col->label() }} <span class="rounded-full bg-white px-2 py-0.5 text-xs font-bold ring-1 ring-brand-100">{{ $list->count() }}</span>
                </h2>
                <ul class="space-y-3">
                    @forelse ($list as $t)
                        <li class="rounded-xl border border-brand-100 bg-white p-3 text-sm">
                            <a href="{{ route('admin.resource.show', ['taches', $t->id]) }}" class="font-semibold hover:text-brand-700 hover:underline">{{ $t->title }}</a>
                            @if ($t->project)<p class="mt-0.5 text-xs text-gray-600">{{ $t->project->title }}</p>@endif
                            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                <x-admin.status-badge :tone="$t->priority->tone()" :label="$t->priority->label()" />
                                @if ($t->due_on)<x-admin.status-badge :tone="$t->isOverdue() ? 'danger' : 'neutral'" :label="$t->due_on->format('d/m').($t->isOverdue() ? ' — '.__('en retard') : '')" />@endif
                            </div>
                            <p class="mt-2 text-xs text-gray-600">{{ $t->assignee?->name ?? __('Non assignée') }}</p>
                            @can('update', $t)
                                <div class="mt-3 flex justify-between gap-2 border-t border-brand-100 pt-2">
                                    @foreach ([-1 => 'arrow-left', 1 => 'arrow-right'] as $dir => $icon)
                                        @php $target = $columns[$i + $dir] ?? null; @endphp
                                        @if ($target)
                                            <form method="POST" action="{{ route('admin.tasks.move', $t->id) }}">@csrf @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $target->value }}">
                                                <button class="inline-flex items-center gap-1 rounded-lg px-2 py-1 text-xs font-medium text-brand-700 hover:bg-brand-50">
                                                    @if ($dir < 0)<x-admin.icon :name="$icon" class="h-3.5 w-3.5" />@endif
                                                    <span class="sr-only">{{ __('Déplacer « :t » vers', ['t' => $t->title]) }}</span>{{ $target->label() }}
                                                    @if ($dir > 0)<x-admin.icon :name="$icon" class="h-3.5 w-3.5" />@endif
                                                </button>
                                            </form>
                                        @else<span></span>@endif
                                    @endforeach
                                </div>
                            @endcan
                        </li>
                    @empty
                        <li class="rounded-xl border border-dashed border-brand-100 px-3 py-6 text-center text-xs text-gray-500">{{ __('Aucune tâche') }}</li>
                    @endforelse
                </ul>
            </section>
        @endforeach
    </div>
@endsection
