@extends('layouts.admin')
@section('title', __('Contenu du site'))
@section('content')
    <x-admin.page-header :title="__('Contenu du site')" :description="__('Laissez un champ vide pour revenir au texte par défaut.')" :crumbs="[[__('Site web'), route('admin.site')], [__('Contenu'), null]]" />
    <form method="POST" action="{{ route('admin.site.content.update') }}" class="card max-w-3xl space-y-5">@csrf @method('PUT')
        @foreach ($defs as $key => $d)
            <div>
                <label class="label" for="c-{{ $key }}">{{ $d['label'] }}</label>
                <textarea id="c-{{ $key }}" name="{{ $key }}" rows="{{ $d['rows'] }}" maxlength="{{ $d['max'] }}" class="input" placeholder="{{ $d['default'] }}">{{ old($key, $values[$key]) }}</textarea>
                @error($key)<p class="mt-1 text-sm text-red-800" role="alert">{{ $message }}</p>@enderror
            </div>
        @endforeach
        <button class="btn btn-primary">{{ __('Enregistrer') }}</button>
    </form>
@endsection
