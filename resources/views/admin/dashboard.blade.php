@extends('layouts.admin')
@section('title', __('Tableau de bord'))
@section('content')
    @php
        $max = max(1, max(array_merge($series['quotes'], $series['enrollments'])));
        $hasSeries = array_sum($series['quotes']) + array_sum($series['enrollments']) > 0;
        $quick = collect([['articles', 'Nouvel article'], ['realisations', 'Nouvelle réalisation'], ['services', 'Nouveau service'], ['formations', 'Nouvelle formation']])
            ->filter(fn ($q) => auth()->user()->hasPermission(app('admin.resources')->get($q[0])->permission()) && app('admin.resources')->get($q[0])->canCreate());
    @endphp
    <x-admin.page-header :title="__('Tableau de bord')" :description="__('Bonjour :name, voici l\'activité de votre site.', ['name' => auth()->user()->name])">
        <x-slot:actions>
            @foreach ($quick->take(2) as [$k, $label])
                <a href="{{ route('admin.resource.create', $k) }}" class="btn {{ $loop->first ? 'btn-primary' : 'btn-ghost' }}"><x-admin.icon name="plus" class="h-4 w-4" />{{ __($label) }}</a>
            @endforeach
        </x-slot:actions>
    </x-admin.page-header>

    @if (empty($stats))
        <div class="card"><x-admin.empty-state icon="info" :title="__('Aucun indicateur disponible')" :text="__('Votre rôle ne donne accès à aucun module de suivi. Contactez un administrateur si besoin.')" /></div>
    @else
        <section aria-label="{{ __('Indicateurs') }}" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($stats as $s)
                <x-admin.stat-card :href="$s['url']" :label="$s['label']" :value="$s['count']" :icon="$s['icon']"
                    :hint="$s['total'] !== null ? __('sur :n au total', ['n' => $s['total']]) : null"
                    :tone="$s['key'] === 'devis' && $s['count'] > 0 ? 'warning' : 'default'" />
            @endforeach
        </section>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-5">
        @if (auth()->user()->hasPermission('quotes.manage') || auth()->user()->hasPermission('enrollments.manage'))
        <section class="card lg:col-span-3" aria-labelledby="chart-title">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <h2 id="chart-title" class="font-display text-base font-semibold">{{ __('Demandes des :n derniers mois', ['n' => $months]) }}</h2>
                <form method="GET" class="flex items-center gap-2 text-xs"><label for="d-m" class="font-medium">{{ __('Période') }}</label>
                    <select id="d-m" name="mois" class="input w-auto py-1 text-xs" onchange="this.form.submit()">@foreach ([3, 6, 12] as $v)<option value="{{ $v }}" @selected($months === $v)>{{ $v }} {{ __('mois') }}</option>@endforeach</select>
                    <noscript><button class="btn btn-ghost py-1 text-xs">{{ __('Appliquer') }}</button></noscript></form>
                <ul class="flex gap-4 text-xs text-gray-700">
                    <li class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-brand-700"></span>{{ __('Devis') }}</li>
                    <li class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-olive" style="background-image: repeating-linear-gradient(45deg, rgb(255 255 255 / .45) 0 2px, transparent 2px 5px)"></span>{{ __('Inscriptions') }}</li>
                </ul>
            </div>
            @if ($hasSeries)
                <div class="flex h-56 items-end gap-2 border-b border-brand-100 sm:gap-4" role="group" aria-label="{{ __('Devis et inscriptions par mois') }}">
                    @foreach ($series['labels'] as $i => $label)
                        <div class="flex h-full flex-1 flex-col justify-end">
                            <div class="flex flex-1 items-end justify-center gap-1">
                                @foreach ([['quotes', 'bg-brand-700', __('devis')], ['enrollments', 'bg-olive', __('inscriptions')]] as [$k, $cls, $name])
                                    @php $v = $series[$k][$i]; @endphp
                                    <div class="flex h-full w-full max-w-[1.75rem] flex-col justify-end text-center">
                                        <span class="mb-0.5 text-xs font-semibold tabular-nums">{{ $v }}<span class="sr-only"> {{ $name }}</span></span>
                                        <div class="{{ $cls }} rounded-t-md transition-all duration-500" style="height: {{ max($v ? 4 : 0, round($v / $max * 100 * .8)) }}%"></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2 flex gap-2 sm:gap-4">
                    @foreach ($series['labels'] as $label)<span class="flex-1 text-center text-xs text-gray-600">{{ $label }}</span>@endforeach
                </div>
            @else
                <x-admin.empty-state icon="inbox" :title="__('Aucune demande sur la période')" :text="__('Les devis et inscriptions reçus depuis le site apparaîtront ici.')" />
            @endif
        </section>
        @endif

        <section class="card lg:col-span-2 {{ ! auth()->user()->hasPermission('quotes.manage') && ! auth()->user()->hasPermission('enrollments.manage') ? 'lg:col-span-5' : '' }}" aria-labelledby="activity-title">
            <h2 id="activity-title" class="mb-2 font-display text-base font-semibold">{{ __('Activités récentes') }}</h2>
            @forelse ($activity as $a)
                @if ($loop->first)<ul class="divide-y divide-brand-100">@endif
                <li class="py-2.5 text-sm"><a class="font-medium hover:text-brand-700 hover:underline" href="{{ $a['url'] }}">{{ $a['text'] }}</a>
                    <time class="block text-xs text-gray-500" datetime="{{ $a['at']->toIso8601String() }}">{{ $a['at']->diffForHumans() }}</time></li>
                @if ($loop->last)</ul>@endif
            @empty
                <x-admin.empty-state icon="clock" :title="__('Aucune activité pour le moment')" :text="__('Les nouvelles demandes et modifications de contenu s\'afficheront ici.')" />
            @endforelse
        </section>
    </div>

    @if ($panels)
    <div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @isset($panels['projects'])
        <x-admin.section :title="__('Projets par statut')">
            <x-slot:action><a class="text-sm font-medium text-brand-700 hover:underline" href="{{ route('admin.resource.index', 'projets') }}">{{ __('Voir tout') }}</a></x-slot:action>
            @forelse ($panels['projects'] as $label => $count)
                @if ($loop->first)<ul class="space-y-1.5 text-sm">@endif<li class="flex justify-between"><span>{{ $label }}</span><strong>{{ $count }}</strong></li>@if ($loop->last)</ul>@endif
            @empty<p class="text-sm text-gray-600">{{ __('Aucun projet pour le moment.') }}</p>@endforelse
        </x-admin.section>
        @endisset
        @isset($panels['tasks'])
        <x-admin.section :title="__('Mes tâches')">
            <x-slot:action><a class="text-sm font-medium text-brand-700 hover:underline" href="{{ route('admin.tasks.board', ['mine' => 1]) }}">{{ __('Tableau') }}</a></x-slot:action>
            <dl class="grid grid-cols-3 gap-2 text-center">
                <div class="rounded-xl bg-brand-50 p-3"><dd class="font-display text-2xl font-bold">{{ $panels['tasks']['todo'] }}</dd><dt class="text-xs text-gray-700">{{ __('À faire') }}</dt></div>
                <div class="rounded-xl bg-brand-50 p-3"><dd class="font-display text-2xl font-bold">{{ $panels['tasks']['doing'] }}</dd><dt class="text-xs text-gray-700">{{ __('En cours') }}</dt></div>
                <div @class(['rounded-xl p-3', 'bg-red-50' => $panels['tasks']['late'] > 0, 'bg-brand-50' => $panels['tasks']['late'] === 0])><dd class="font-display text-2xl font-bold">{{ $panels['tasks']['late'] }}</dd><dt class="text-xs text-gray-700">{{ __('En retard') }}</dt></div>
            </dl>
        </x-admin.section>
        @endisset
        @isset($panels['deadlines'])
        <x-admin.section :title="__('Échéances à venir (14 jours)')">
            <x-slot:action><a class="text-sm font-medium text-brand-700 hover:underline" href="{{ route('admin.calendar') }}">{{ __('Calendrier') }}</a></x-slot:action>
            @forelse ($panels['deadlines'] as $e)
                @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
                <li class="py-2"><a class="font-medium hover:underline" href="{{ $e['url'] }}">{{ $e['title'] }}</a><span class="block text-xs text-gray-600">{{ $e['type'] }} · {{ \Illuminate\Support\Carbon::parse($e['date'])->translatedFormat('D j M') }}</span></li>
                @if ($loop->last)</ul>@endif
            @empty<p class="text-sm text-gray-600">{{ __('Aucune échéance dans les 14 prochains jours.') }}</p>@endforelse
        </x-admin.section>
        @endisset
        @isset($panels['quotes'])
        <x-admin.section :title="__('Dernières demandes')">
            <x-slot:action><a class="text-sm font-medium text-brand-700 hover:underline" href="{{ route('admin.resource.index', 'devis') }}">{{ __('Boîte de réception') }}</a></x-slot:action>
            @forelse ($panels['quotes'] as $q)
                @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
                <li class="flex items-center justify-between gap-2 py-2"><a class="font-medium hover:underline" href="{{ route('admin.resource.show', ['devis', $q->id]) }}">{{ $q->name }}</a><x-admin.status-badge :tone="$q->read_at ? 'neutral' : 'warning'" :label="$q->read_at ? $q->status->label() : __('Non lue')" /></li>
                @if ($loop->last)</ul>@endif
            @empty<p class="text-sm text-gray-600">{{ __('Aucune demande reçue.') }}</p>@endforelse
        </x-admin.section>
        @endisset
        @isset($panels['revenue'])
        <x-admin.section :title="__('Revenus du mois')">
            <x-slot:action><a class="text-sm font-medium text-brand-700 hover:underline" href="{{ route('admin.finance') }}">{{ __('Finance') }}</a></x-slot:action>
            <p class="font-display text-2xl font-bold">{{ \App\Support\Money::format($panels['revenue']['received']) }}</p>
            <p class="text-sm text-gray-600">{{ __('encaissés ce mois-ci') }}</p>
            <p class="mt-3 text-sm">{{ __('À encaisser') }} : <strong>{{ \App\Support\Money::format($panels['revenue']['outstanding']) }}</strong>@if ($panels['revenue']['overdue']) · <span class="text-red-800">{{ $panels['revenue']['overdue'] }} {{ __('en retard') }}</span>@endif</p>
        </x-admin.section>
        @endisset
        @isset($panels['team'])
        <x-admin.section :title="__('Activité de l\'équipe')">
            <x-slot:action><a class="text-sm font-medium text-brand-700 hover:underline" href="{{ route('admin.resource.index', 'journal') }}">{{ __('Journal') }}</a></x-slot:action>
            @forelse ($panels['team'] as $l)
                @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
                <li class="py-2">{{ $l->description }}<span class="block text-xs text-gray-500">{{ $l->user?->name ?? __('Système') }} · {{ $l->created_at->diffForHumans() }}</span></li>
                @if ($loop->last)</ul>@endif
            @empty<p class="text-sm text-gray-600">{{ __('Aucune activité enregistrée.') }}</p>@endforelse
        </x-admin.section>
        @endisset
    </div>
    @endif
@endsection
