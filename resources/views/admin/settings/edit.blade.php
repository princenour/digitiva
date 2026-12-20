@extends('layouts.admin')
@section('title', __('Paramètres'))
@section('content')
    <x-admin.page-header :title="__('Paramètres du site')" :description="__('Ces informations s\'affichent sur le site public.')" :crumbs="[[__('Paramètres'), null]]" />
    @if ($errors->any())<x-admin.alert type="error">{{ __('Le formulaire contient des erreurs, merci de les corriger.') }}</x-admin.alert>@endif
    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl space-y-6">
        @csrf @method('PUT')
        @foreach (collect($defs)->groupBy(fn ($d) => $d[2], true) as $section => $items)
            <fieldset class="card space-y-4">
                <legend class="float-left mb-4 w-full font-display text-base font-semibold">{{ $section }}</legend>
                @foreach ($items as $key => [$label])
                    <div class="clear-both">
                        <label for="{{ $key }}" class="label">{{ $label }}@if(in_array('required', $defs[$key][1])) <span aria-hidden="true" class="text-red-700">*</span>@endif</label>
                        @if ($key === 'footer_text' || $key === 'seo_description')
                            <textarea id="{{ $key }}" name="{{ $key }}" rows="3" class="input" @error($key) aria-invalid="true" aria-describedby="{{ $key }}-error" @enderror>{{ old($key, $values[$key]) }}</textarea>
                        @else
                            <input id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key]) }}" class="input" @if(in_array('required', $defs[$key][1])) required @endif @error($key) aria-invalid="true" aria-describedby="{{ $key }}-error" @enderror>
                        @endif
                        @error($key)<p id="{{ $key }}-error" class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </fieldset>
        @endforeach
        <button class="btn btn-primary">{{ __('Enregistrer') }}</button>
    </form>
@endsection
