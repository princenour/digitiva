@php
    $user = auth()->user();
    $scoped = fn ($key, $relation) => app('admin.resources')->get($key)->scope($relation->getQuery(), $user)->latest()->limit(10)->get();
@endphp
<div class="mt-6 grid max-w-5xl gap-6 lg:grid-cols-2">
    @can('viewAny', \App\Models\AgencyProject::class)
        @php $items = $scoped('projets', $model->projects()); @endphp
        <x-admin.section :title="__('Projets')">
            <x-slot:action>@can('create', \App\Models\AgencyProject::class)<a class="text-sm font-medium text-brand-700 hover:underline" href="{{ route('admin.resource.create', ['projets', 'client' => $model->id]) }}">+ {{ __('Nouveau projet') }}</a>@endcan</x-slot:action>
            @forelse ($items as $p)
                @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
                <li class="flex items-center justify-between gap-2 py-2"><a class="font-medium hover:underline" href="{{ route('admin.resource.show', ['projets', $p->id]) }}">{{ $p->title }}</a><x-admin.status-badge :tone="$p->status->tone()" :label="$p->status->label()" /></li>
                @if ($loop->last)</ul>@endif
            @empty<p class="text-sm text-gray-600">{{ __('Aucun projet pour ce client.') }}</p>@endforelse
        </x-admin.section>
    @endcan
    @can('viewAny', \App\Models\Invoice::class)
        <x-admin.section :title="__('Factures')">
            <x-slot:action>@can('create', \App\Models\Invoice::class)<a class="text-sm font-medium text-brand-700 hover:underline" href="{{ route('admin.resource.create', ['factures', 'client' => $model->id]) }}">+ {{ __('Nouvelle facture') }}</a>@endcan</x-slot:action>
            @forelse ($model->invoices()->latest()->limit(10)->get() as $i)
                @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
                <li class="flex items-center justify-between gap-2 py-2"><a class="font-medium hover:underline" href="{{ route('admin.resource.show', ['factures', $i->id]) }}">{{ $i->number }} — {{ \App\Support\Money::format($i->amount) }}</a>
                    <x-admin.status-badge :tone="$i->isOverdue() ? 'danger' : $i->status->tone()" :label="$i->isOverdue() ? __('En retard') : $i->status->label()" /></li>
                @if ($loop->last)</ul>@endif
            @empty<p class="text-sm text-gray-600">{{ __('Aucune facture.') }}</p>@endforelse
        </x-admin.section>
    @endcan
    @can('viewAny', \App\Models\Document::class)
        <x-admin.section :title="__('Documents')">
            <x-slot:action>@can('create', \App\Models\Document::class)<a class="text-sm font-medium text-brand-700 hover:underline" href="{{ route('admin.resource.create', ['documents', 'client' => $model->id]) }}">+ {{ __('Ajouter') }}</a>@endcan</x-slot:action>
            @forelse ($model->documents()->latest()->limit(10)->get() as $d)
                @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
                <li class="flex items-center justify-between gap-2 py-2"><span>{{ $d->title }} <span class="text-xs text-gray-500">({{ $d->sizeForHumans() }})</span></span>
                    <a class="inline-flex items-center gap-1 font-medium text-brand-700 hover:underline" href="{{ route('admin.documents.download', $d->id) }}"><x-admin.icon name="download" class="h-4 w-4" />{{ __('Télécharger') }}<span class="sr-only"> {{ $d->title }}</span></a></li>
                @if ($loop->last)</ul>@endif
            @empty<p class="text-sm text-gray-600">{{ __('Aucun document.') }}</p>@endforelse
        </x-admin.section>
    @endcan
    @can('viewAny', \App\Models\QuoteRequest::class)
        <x-admin.section :title="__('Historique des demandes')">
            @forelse ($scoped('devis', $model->quotes()) as $q)
                @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
                <li class="flex items-center justify-between gap-2 py-2"><a class="font-medium hover:underline" href="{{ route('admin.resource.show', ['devis', $q->id]) }}">{{ $q->created_at->format('d/m/Y') }} — {{ $q->service?->title ?? __('Demande générale') }}</a><x-admin.status-badge :label="$q->status->label()" /></li>
                @if ($loop->last)</ul>@endif
            @empty<p class="text-sm text-gray-600">{{ __('Aucune demande liée.') }}</p>@endforelse
        </x-admin.section>
    @endcan
</div>
