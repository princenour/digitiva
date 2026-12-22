@extends('layouts.admin')
@section('title', $r->label())
@section('content')
    <x-admin.page-header :title="\Illuminate\Support\Str::limit($r->titleOf($model), 70)" :description="ucfirst($r->singular()).' #'.$model->id"
        :crumbs="[[$r->label(), route('admin.resource.index', $r->key)], [\Illuminate\Support\Str::limit($r->titleOf($model), 40), null]]">
        <x-slot:actions>
            <a href="{{ route('admin.resource.index', $r->key) }}" class="btn btn-ghost">{{ __('Retour à la liste') }}</a>
            @if ($r->mayEdit($model, auth()->user()))
                <a href="{{ route('admin.resource.edit', [$r->key, $model->id]) }}" class="btn btn-primary">{{ __('Modifier') }}</a>
            @endif
        </x-slot:actions>
    </x-admin.page-header>

    <dl class="card max-w-3xl divide-y divide-brand-100">
        @foreach ($fields as $field)
            @continue($field['type'] === 'password')
            <div class="grid gap-1 py-3 sm:grid-cols-3">
                <dt class="text-sm font-medium text-gray-600">{{ $field['label'] }}</dt>
                <dd class="whitespace-pre-line text-sm sm:col-span-2">
                    @if ($field['type'] === 'image' && $model->{$field['relation']})
                        <img src="{{ $model->{$field['relation']}->url }}" alt="{{ $model->{$field['relation']}->alt_text }}" class="h-28 rounded-lg" loading="lazy">
                    @else
                        {{ $r->display($model, $field) ?: '—' }}
                    @endif
                </dd>
            </div>
        @endforeach
        @if ($r->key === 'devis')
            <div class="grid gap-1 py-3 sm:grid-cols-3">
                <dt class="text-sm font-medium text-gray-600">{{ __('Service demandé') }}</dt>
                <dd class="text-sm sm:col-span-2">{{ $model->service?->title ?? '—' }}</dd>
            </div>
            @if ($model->attachment_path)
                <div class="grid gap-1 py-3 sm:grid-cols-3">
                    <dt class="text-sm font-medium text-gray-600">{{ __('Pièce jointe') }}</dt>
                    <dd class="text-sm sm:col-span-2"><a class="text-brand-700 underline" href="{{ route('admin.quotes.attachment', $model->id) }}">{{ $model->attachment_name }}</a></dd>
                </div>
            @endif
        @endif
    </dl>

    @if ($r->detailView())
        @include($r->detailView(), ['model' => $model, 'r' => $r])
    @endif
@endsection
