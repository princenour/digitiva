@php $paid = $model->paidAmount(); @endphp
<div class="mt-6 max-w-5xl space-y-6">
    <section class="grid gap-4 sm:grid-cols-3" aria-label="{{ __('Montants') }}">
        <x-admin.stat-card small icon="receipt" :label="__('Montant facturé')" :value="\App\Support\Money::format($model->amount)" />
        <x-admin.stat-card small icon="coins" :label="__('Paiements enregistrés')" :value="\App\Support\Money::format($paid)" />
        <x-admin.stat-card small icon="wallet" :label="__('Reste à payer')" :value="\App\Support\Money::format($model->balance())" :tone="$model->isOverdue() ? 'warning' : 'default'"
            :hint="$model->isOverdue() ? __('En retard depuis le :d', ['d' => $model->due_on->format('d/m/Y')]) : null" />
    </section>
    @can('viewAny', \App\Models\Payment::class)
    <x-admin.section :title="__('Paiements')">
        <x-slot:action>@can('create', \App\Models\Payment::class)@if ($model->balance() > 0 && in_array($model->status->value, ['sent', 'paid']))<a class="btn btn-primary" href="{{ route('admin.resource.create', ['paiements', 'invoice' => $model->id]) }}"><x-admin.icon name="plus" class="h-4 w-4" />{{ __('Enregistrer un paiement') }}</a>@endif @endcan</x-slot:action>
        @forelse ($model->payments()->orderByDesc('paid_on')->get() as $p)
            @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
            <li class="flex flex-wrap items-center justify-between gap-2 py-2">
                <a class="font-medium hover:underline" href="{{ route('admin.resource.show', ['paiements', $p->id]) }}">{{ $p->paid_on->format('d/m/Y') }} — {{ \App\Support\Money::format($p->amount) }}</a>
                <span class="text-xs text-gray-600">{{ $p->method->label() }}@if ($p->reference) · {{ $p->reference }}@endif · {{ __('saisi manuellement') }}</span>
            </li>
            @if ($loop->last)</ul>@endif
        @empty<p class="text-sm text-gray-600">{{ __('Aucun paiement enregistré.') }}</p>@endforelse
        <p class="mt-3 text-xs text-gray-500">{{ __('Les paiements sont saisis par l\'équipe : aucun n\'est traité automatiquement par un prestataire externe.') }}</p>
    </x-admin.section>
    @endcan
</div>
