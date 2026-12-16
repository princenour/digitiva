@extends('layouts.admin')
@section('title', ($model ? __('Modifier') : __('Ajouter')).' — '.$r->singular())
@section('content')
    <h1 class="mb-6 text-2xl font-bold">{{ $model ? __('Modifier') : __('Ajouter') }} : {{ $r->singular() }}</h1>

    @if ($errors->any())
        <div role="alert" class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ __('Le formulaire contient des erreurs, merci de les corriger.') }}
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data" class="card max-w-3xl space-y-5"
          action="{{ $model ? route('admin.resource.update', [$r->key, $model->id]) : route('admin.resource.store', $r->key) }}">
        @csrf
        @if ($model) @method('PUT') @endif

        @foreach ($fields as $field)
            @include('admin.resource.field', ['field' => $field, 'model' => $model, 'r' => $r])
        @endforeach

        <div class="flex gap-3 border-t border-brand-100 pt-4">
            <button class="btn btn-primary">{{ __('Enregistrer') }}</button>
            <a href="{{ route('admin.resource.index', $r->key) }}" class="btn btn-ghost">{{ __('Annuler') }}</a>
        </div>
    </form>
@endsection
