@extends('layouts.admin')
@section('title', ($model ? __('Modifier') : __('Ajouter')).' — '.$r->singular())
@section('content')
    <x-admin.page-header :title="($model ? __('Modifier') : __('Ajouter')).' : '.$r->singular()"
        :description="__('Les champs marqués d\'une étoile (*) sont obligatoires.')"
        :crumbs="[[$r->label(), route('admin.resource.index', $r->key)], [$model ? __('Modifier') : __('Ajouter'), null]]" />

    @if ($errors->any())
        <x-admin.alert type="error">{{ __('Le formulaire contient des erreurs, merci de les corriger.') }}</x-admin.alert>
    @endif

    <form method="POST" enctype="multipart/form-data" class="card max-w-3xl space-y-5"
          action="{{ $model ? route('admin.resource.update', [$r->key, $model->id]) : route('admin.resource.store', $r->key) }}">
        @csrf
        @if ($model) @method('PUT') @endif

        @foreach ($fields as $field)
            @include('admin.resource.field', ['field' => $field, 'model' => $model, 'r' => $r])
        @endforeach

        <div class="flex flex-wrap gap-3 border-t border-brand-100 pt-4">
            <button class="btn btn-primary">{{ __('Enregistrer') }}</button>
            <a href="{{ route('admin.resource.index', $r->key) }}" class="btn btn-ghost">{{ __('Annuler') }}</a>
        </div>
    </form>
@endsection
