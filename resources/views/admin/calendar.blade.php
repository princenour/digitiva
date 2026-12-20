@extends('layouts.admin')
@section('title', __('Calendrier'))
@section('content')
    @php
        $tones = ['danger' => 'border-red-300 bg-red-50 text-red-900', 'warning' => 'border-amber-300 bg-amber-50 text-amber-900', 'info' => 'border-sky-300 bg-sky-50 text-sky-900', 'success' => 'border-emerald-300 bg-emerald-50 text-emerald-900'];
        $days = collect(range(0, $start->diffInDays($end)))->map(fn ($i) => $start->copy()->addDays($i));
        $monthEvents = $events->filter(fn ($list, $d) => substr($d, 0, 7) === $month->format('Y-m'))->flatten(1);
    @endphp
    <x-admin.page-header :title="ucfirst($month->translatedFormat('F Y'))" :description="__('Tâches, échéances de projets et de factures, relances et débuts de formation.')" :crumbs="[[__('Calendrier'), null]]">
        <x-slot:actions>
            <a href="{{ route('admin.calendar', ['m' => $month->copy()->subMonth()->format('Y-m')]) }}" class="btn btn-ghost"><x-admin.icon name="arrow-left" class="h-4 w-4" />{{ __('Mois précédent') }}</a>
            <a href="{{ route('admin.calendar') }}" class="btn btn-ghost">{{ __('Aujourd\'hui') }}</a>
            <a href="{{ route('admin.calendar', ['m' => $month->copy()->addMonth()->format('Y-m')]) }}" class="btn btn-ghost">{{ __('Mois suivant') }}<x-admin.icon name="arrow-right" class="h-4 w-4" /></a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Grille (tablette / ordinateur) --}}
    <div class="card hidden overflow-hidden p-0 md:block">
        <div class="grid grid-cols-7 border-b border-brand-100 bg-brand-50 text-center text-xs font-semibold uppercase tracking-wide text-gray-700">
            @foreach ($days->take(7) as $d)<div class="px-2 py-2">{{ $d->translatedFormat('D') }}</div>@endforeach
        </div>
        <div class="grid grid-cols-7">
            @foreach ($days as $d)
                @php $list = $events[$d->toDateString()] ?? collect(); $in = $d->month === $month->month; @endphp
                <div @class(['min-h-28 border-b border-r border-brand-100 p-1.5', 'bg-cream/60 text-gray-400' => ! $in])>
                    <p @class(['mb-1 text-right text-xs font-semibold', 'inline-flex float-right h-6 w-6 items-center justify-center rounded-full bg-brand-700 text-white' => $d->isToday()])>{{ $d->day }}</p>
                    <ul class="clear-both space-y-1">
                        @foreach ($list->take(3) as $e)
                            <li><a href="{{ $e['url'] }}" class="block truncate rounded-md border px-1.5 py-0.5 text-[11px] font-medium {{ $tones[$e['tone']] }}" title="{{ $e['type'] }} · {{ $e['title'] }}"><span class="font-semibold">{{ $e['type'] }}</span> · {{ $e['title'] }}</a></li>
                        @endforeach
                        @if ($list->count() > 3)<li class="px-1 text-[11px] text-gray-600">+ {{ $list->count() - 3 }} {{ __('autres') }}</li>@endif
                    </ul>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Agenda (mobile) --}}
    <div class="card md:hidden">
        @forelse ($monthEvents->groupBy('date') as $date => $list)
            @if ($loop->first)<div class="divide-y divide-brand-100">@endif
            <section class="py-3"><h2 class="mb-2 font-display text-sm font-semibold">{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l j F') }}</h2>
                <ul class="space-y-1.5">@foreach ($list as $e)<li><a href="{{ $e['url'] }}" class="block rounded-lg border px-2.5 py-1.5 text-sm {{ $tones[$e['tone']] }}"><span class="font-semibold">{{ $e['type'] }}</span> · {{ $e['title'] }}</a></li>@endforeach</ul></section>
            @if ($loop->last)</div>@endif
        @empty
            <x-admin.empty-state icon="calendar" :title="__('Rien de prévu ce mois-ci')" />
        @endforelse
    </div>
    @if ($monthEvents->isEmpty())<p class="mt-3 hidden text-sm text-gray-600 md:block">{{ __('Aucune échéance enregistrée ce mois-ci.') }}</p>@endif
@endsection
