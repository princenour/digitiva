@extends('layouts.admin')
@section('title', __('Finance'))
@section('content')
    @php $m = fn ($v) => \App\Support\Money::format($v); @endphp
    <x-admin.page-header :title="__('Finance')" :description="__('Montants calculés à partir des factures, paiements et dépenses saisis.')" :crumbs="[[__('Finance'), null]]" />

    <form method="GET" class="card mb-6 flex flex-wrap items-end gap-3">
        <div><label for="f-from" class="label">{{ __('Du') }}</label><input id="f-from" type="date" name="from" value="{{ $from->toDateString() }}" class="input"></div>
        <div><label for="f-to" class="label">{{ __('Au') }}</label><input id="f-to" type="date" name="to" value="{{ $to->toDateString() }}" class="input"></div>
        <button class="btn btn-primary">{{ __('Appliquer') }}</button>
        <p class="text-xs text-gray-600 sm:ml-auto">{{ __('Facturé : factures envoyées ou payées émises sur la période. Reçu et dépenses : par date de paiement / de dépense.') }}</p>
    </form>

    @unless ($hasData)
        <div class="card"><x-admin.empty-state icon="wallet" :title="__('Aucune donnée financière')" :text="__('Créez une facture, enregistrez un paiement ou une dépense : les totaux apparaîtront ici.')" /></div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <x-admin.stat-card small icon="receipt" :label="__('Facturé')" :value="$m($totals['invoiced'])" />
            <x-admin.stat-card small icon="coins" :label="__('Encaissé')" :value="$m($totals['received'])" />
            <x-admin.stat-card small icon="trending-down" :label="__('Dépenses')" :value="$m($totals['expenses'])" />
            <x-admin.stat-card small icon="wallet" :label="__('Solde (encaissé − dépenses)')" :value="$m($totals['net'])" />
            <x-admin.stat-card small icon="history" :label="__('À encaisser')" :value="$m($totals['outstanding'])" :tone="$totals['overdue'] > 0 ? 'warning' : 'default'" :hint="$totals['overdue'] > 0 ? __('dont :m en retard', ['m' => $m($totals['overdue'])]) : null" />
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <x-admin.section :title="__('Encaissé et dépenses, 6 derniers mois')" class="lg:col-span-2">
                @include('admin.partials.bars', ['labels' => $series['labels'], 'caption' => __('Encaissé et dépenses par mois'), 'format' => $m,
                    'sets' => [['name' => __('Encaissé'), 'values' => $series['received'], 'class' => 'bg-brand-700'], ['name' => __('Dépenses'), 'values' => $series['expenses'], 'class' => 'bg-accent']]])
            </x-admin.section>
            <x-admin.section :title="__('Dépenses par catégorie')">
                @forelse ($byCategory as $cat => $amount)
                    @if ($loop->first)<ul class="space-y-2 text-sm">@endif
                    <li class="flex justify-between gap-2"><span>{{ $cat }}</span><strong>{{ $m($amount) }}</strong></li>
                    @if ($loop->last)</ul>@endif
                @empty<p class="text-sm text-gray-600">{{ __('Aucune dépense sur la période.') }}</p>@endforelse
            </x-admin.section>
            <x-admin.section :title="__('Derniers paiements')">
                @forelse ($recent as $p)
                    @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
                    <li class="flex justify-between gap-2 py-2"><span>{{ $p->invoice?->number }} · {{ $p->paid_on->format('d/m') }}</span><strong>{{ $m($p->amount) }}</strong></li>
                    @if ($loop->last)</ul>@endif
                @empty<p class="text-sm text-gray-600">{{ __('Aucun paiement enregistré.') }}</p>@endforelse
            </x-admin.section>
            <x-admin.section :title="__('Factures en retard')" class="lg:col-span-2">
                @forelse ($overdueInvoices as $i)
                    @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
                    <li class="flex flex-wrap items-center justify-between gap-2 py-2"><a class="font-medium hover:underline" href="{{ route('admin.resource.show', ['factures', $i->id]) }}">{{ $i->number }} — {{ $i->client?->displayName() }}</a>
                        <span>{{ $m(max(0, $i->amount - $i->payments_sum_amount)) }} · <span class="text-red-800">{{ __('échue le :d', ['d' => $i->due_on->format('d/m/Y')]) }}</span></span></li>
                    @if ($loop->last)</ul>@endif
                @empty<p class="text-sm text-gray-600">{{ __('Aucune facture en retard.') }}</p>@endforelse
            </x-admin.section>
        </div>
    @endunless
@endsection
