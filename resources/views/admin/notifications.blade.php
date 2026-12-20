@extends('layouts.admin')
@section('title', __('Notifications'))
@section('content')
    <x-admin.page-header :title="__('Notifications')" :description="__('Ce qui demande votre attention, calculé en direct depuis vos données.')" :crumbs="[[__('Notifications'), null]]" />
    <div class="card max-w-3xl p-0">
        @forelse ($items as $i)
            @if ($loop->first)<ul class="divide-y divide-brand-100">@endif
            <li>
                <a href="{{ $i['url'] }}" class="flex items-center gap-4 px-5 py-4 hover:bg-cream">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $i['tone'] === 'danger' ? 'bg-red-50 text-red-800' : 'bg-amber-50 text-amber-900' }}"><x-admin.icon :name="$i['icon']" /></span>
                    <span class="flex-1 text-sm font-medium">{{ $i['label'] }}</span>
                    <x-admin.status-badge :tone="$i['tone']" :label="$i['tone'] === 'danger' ? __('Urgent') : __('À traiter')" />
                    <x-admin.icon name="chevron" class="h-4 w-4 text-gray-400" />
                </a>
            </li>
            @if ($loop->last)</ul>@endif
        @empty
            <x-admin.empty-state icon="check" :title="__('Tout est à jour')" :text="__('Aucune demande, tâche ou facture ne demande votre attention.')" />
        @endforelse
    </div>
@endsection
