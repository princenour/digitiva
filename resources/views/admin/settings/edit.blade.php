@extends('layouts.admin')
@section('title', __('Paramètres'))
@section('content')
    <h1 class="mb-6 text-2xl font-bold">{{ __('Paramètres du site') }}</h1>
    <form method="POST" action="{{ route('admin.settings.update') }}" class="card max-w-2xl space-y-4">
        @csrf @method('PUT')
        @foreach ($defs as $key => [$label])
            <div>
                <label for="{{ $key }}" class="label">{{ $label }}</label>
                <input id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key]) }}" class="input" @error($key) aria-invalid="true" @enderror>
                @error($key)<p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
            </div>
        @endforeach
        <button class="btn btn-primary">{{ __('Enregistrer') }}</button>
    </form>
@endsection
