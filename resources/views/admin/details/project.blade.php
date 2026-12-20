@php
    $user = auth()->user();
    $tasks = $model->tasks()->with('assignee')->orderByRaw('CASE WHEN due_on IS NULL THEN 1 ELSE 0 END')->orderBy('due_on')->get();
    $progress = $tasks->count() ? (int) round($tasks->where('status.value', 'done')->count() / $tasks->count() * 100) : null;
    $history = \App\Models\ActivityLog::with('user')->where('subject_type', 'AgencyProject')->where('subject_id', $model->id)->latest('created_at')->limit(10)->get();
@endphp
<div class="mt-6 grid max-w-5xl gap-6 lg:grid-cols-2">
    <x-admin.section :title="__('Avancement')">
        @if ($progress === null)
            <p class="text-sm text-gray-600">{{ __('Aucune tâche : l\'avancement sera calculé dès la première tâche.') }}</p>
        @else
            <p class="font-display text-3xl font-bold">{{ $progress }} %</p>
            <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-brand-100" role="progressbar" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ __('Avancement du projet') }}"><div class="h-full rounded-full bg-brand-700" style="width: {{ $progress }}%"></div></div>
            <p class="mt-2 text-sm text-gray-600">{{ $tasks->where('status.value', 'done')->count() }} / {{ $tasks->count() }} {{ __('tâches terminées') }}</p>
        @endif
        @if ($model->budget !== null)<p class="mt-3 text-sm">{{ __('Budget') }} : <strong>{{ \App\Support\Money::format($model->budget) }}</strong></p>@endif
        @can('viewAny', \App\Models\Expense::class)<p class="mt-1 text-sm">{{ __('Dépenses enregistrées') }} : <strong>{{ \App\Support\Money::format(\App\Models\Expense::where('agency_project_id', $model->id)->sum('amount')) }}</strong></p>@endcan
    </x-admin.section>

    <x-admin.section :title="__('Équipe')">
        <ul class="space-y-1 text-sm">
            @if ($model->manager)<li><strong>{{ $model->manager->name }}</strong> — {{ __('responsable') }}</li>@endif
            @foreach ($model->members as $u)@continue($u->id === $model->manager_id)<li>{{ $u->name }}</li>@endforeach
            @if (! $model->manager && $model->members->isEmpty())<li class="text-gray-600">{{ __('Aucun membre assigné.') }}</li>@endif
        </ul>
    </x-admin.section>

    @can('viewAny', \App\Models\Task::class)
    <x-admin.section :title="__('Tâches')" class="lg:col-span-2">
        <x-slot:action>@can('create', \App\Models\Task::class)<a class="text-sm font-medium text-brand-700 hover:underline" href="{{ route('admin.resource.create', ['taches', 'project' => $model->id]) }}">+ {{ __('Nouvelle tâche') }}</a>@endcan</x-slot:action>
        @forelse ($tasks as $t)
            @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
            <li class="flex flex-wrap items-center justify-between gap-2 py-2">
                <a class="font-medium hover:underline" href="{{ route('admin.resource.show', ['taches', $t->id]) }}">{{ $t->title }}</a>
                <span class="flex flex-wrap items-center gap-2 text-xs text-gray-600">{{ $t->assignee?->name }} @if ($t->due_on) · {{ $t->due_on->format('d/m/Y') }}@endif
                    <x-admin.status-badge :tone="$t->status->tone()" :label="$t->status->label()" /></span>
            </li>
            @if ($loop->last)</ul>@endif
        @empty<p class="text-sm text-gray-600">{{ __('Aucune tâche.') }}</p>@endforelse
    </x-admin.section>
    @endcan

    @can('viewAny', \App\Models\Document::class)
    <x-admin.section :title="__('Documents')">
        <x-slot:action>@can('create', \App\Models\Document::class)<a class="text-sm font-medium text-brand-700 hover:underline" href="{{ route('admin.resource.create', ['documents', 'project' => $model->id]) }}">+ {{ __('Ajouter') }}</a>@endcan</x-slot:action>
        @forelse ($model->documents()->latest()->get() as $d)
            @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
            <li class="flex items-center justify-between gap-2 py-2"><span>{{ $d->title }}</span><a class="inline-flex items-center gap-1 font-medium text-brand-700 hover:underline" href="{{ route('admin.documents.download', $d->id) }}"><x-admin.icon name="download" class="h-4 w-4" />{{ __('Télécharger') }}<span class="sr-only"> {{ $d->title }}</span></a></li>
            @if ($loop->last)</ul>@endif
        @empty<p class="text-sm text-gray-600">{{ __('Aucun document.') }}</p>@endforelse
    </x-admin.section>
    @endcan

    @can('viewAny', \App\Models\Invoice::class)
    <x-admin.section :title="__('Factures')">
        @forelse ($model->invoices()->latest()->get() as $i)
            @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
            <li class="flex items-center justify-between gap-2 py-2"><a class="font-medium hover:underline" href="{{ route('admin.resource.show', ['factures', $i->id]) }}">{{ $i->number }} — {{ \App\Support\Money::format($i->amount) }}</a><x-admin.status-badge :tone="$i->isOverdue() ? 'danger' : $i->status->tone()" :label="$i->isOverdue() ? __('En retard') : $i->status->label()" /></li>
            @if ($loop->last)</ul>@endif
        @empty<p class="text-sm text-gray-600">{{ __('Aucune facture.') }}</p>@endforelse
    </x-admin.section>
    @endcan

    @can('viewAny', \App\Models\ActivityLog::class)
    <x-admin.section :title="__('Historique')" class="lg:col-span-2">
        @forelse ($history as $h)
            @if ($loop->first)<ul class="divide-y divide-brand-100 text-sm">@endif
            <li class="py-2">{{ $h->description }} <span class="text-xs text-gray-500">— {{ $h->user?->name ?? __('Système') }}, {{ $h->created_at->diffForHumans() }}</span></li>
            @if ($loop->last)</ul>@endif
        @empty<p class="text-sm text-gray-600">{{ __('Aucune modification enregistrée.') }}</p>@endforelse
    </x-admin.section>
    @endcan
</div>
