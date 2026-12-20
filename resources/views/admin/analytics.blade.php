@extends('layouts.admin')
@section('title', __('Statistiques'))
@section('content')
    @php $enough = fn ($total) => $total >= 3; @endphp
    <x-admin.page-header :title="__('Statistiques')" :description="__('Tendances calculées sur vos données réelles.')" :crumbs="[[__('Statistiques'), null]]">
        <x-slot:actions>
            <form method="GET" class="flex items-center gap-2"><label for="a-m" class="text-sm font-medium">{{ __('Période') }}</label>
                <select id="a-m" name="mois" class="input w-auto" onchange="this.form.submit()">
                    @foreach ([3, 6, 12] as $v)<option value="{{ $v }}" @selected($n === $v)>{{ $v }} {{ __('mois') }}</option>@endforeach
                </select><noscript><button class="btn btn-primary">{{ __('Appliquer') }}</button></noscript></form>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="grid gap-6 lg:grid-cols-2">
        @if ($canQuotes)
        <x-admin.section :title="__('Demandes de devis')">
            @if ($enough($quotesTotal))
                @include('admin.partials.bars', ['labels' => $labels, 'caption' => __('Demandes de devis par mois'), 'sets' => [['name' => __('Demandes'), 'values' => $quotesPerMonth, 'class' => 'bg-brand-700']]])
                <p class="mt-3 text-sm">{{ $quotesTotal }} {{ __('demandes') }} · {{ __('taux d\'acceptation') }} <strong>{{ $acceptRate }} %</strong></p>
            @else<p class="text-sm text-gray-600">{{ __('Pas encore assez de données pour afficher une tendance (au moins 3 demandes sur la période).') }}@if ($quotesTotal) {{ $quotesTotal }} {{ __('enregistrée(s).') }}@endif</p>@endif
        </x-admin.section>
        <x-admin.section :title="__('Services les plus demandés')">
            @forelse ($byService as $label => $count)
                @if ($loop->first)<ul class="space-y-2 text-sm">@endif
                <li><div class="flex justify-between"><span>{{ $label }}</span><strong>{{ $count }}</strong></div><div class="mt-1 h-2 rounded-full bg-brand-100"><div class="h-2 rounded-full bg-brand-700" style="width: {{ $count / $byService->max() * 100 }}%"></div></div></li>
                @if ($loop->last)</ul>@endif
            @empty<p class="text-sm text-gray-600">{{ __('Aucune donnée sur la période.') }}</p>@endforelse
        </x-admin.section>
        @endif
        @if ($canEnroll)
        <x-admin.section :title="__('Inscriptions Academy')">
            @if ($enough($enrollTotal))
                @include('admin.partials.bars', ['labels' => $labels, 'caption' => __('Inscriptions par mois'), 'sets' => [['name' => __('Inscriptions'), 'values' => $enrollPerMonth, 'class' => 'bg-accent']]])
            @else<p class="text-sm text-gray-600">{{ __('Pas encore assez de données pour afficher une tendance (au moins 3 inscriptions sur la période).') }}</p>@endif
        </x-admin.section>
        <x-admin.section :title="__('Formations les plus suivies')">
            @forelse ($byCourse as $label => $count)
                @if ($loop->first)<ul class="space-y-1 text-sm">@endif<li class="flex justify-between"><span>{{ $label }}</span><strong>{{ $count }}</strong></li>@if ($loop->last)</ul>@endif
            @empty<p class="text-sm text-gray-600">{{ __('Aucune donnée sur la période.') }}</p>@endforelse
        </x-admin.section>
        @endif
        @if ($canProjects)
        <x-admin.section :title="__('Projets par statut')" class="lg:col-span-2">
            @forelse ($projectsByStatus as $label => $count)
                @if ($loop->first)<ul class="flex flex-wrap gap-3 text-sm">@endif<li class="rounded-xl border border-brand-100 bg-brand-50 px-4 py-2"><strong class="font-display text-xl">{{ $count }}</strong> {{ $label }}</li>@if ($loop->last)</ul>@endif
            @empty<p class="text-sm text-gray-600">{{ __('Aucun projet enregistré.') }}</p>@endforelse
        </x-admin.section>
        @endif
    </div>
@endsection
