@extends('layouts.guest')
@section('title', __('Nouveau mot de passe'))
@section('content')
    <h2 class="mb-6 text-xl font-semibold">{{ __('Nouveau mot de passe') }}</h2>
    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label for="email" class="label">{{ __('Adresse e-mail') }}</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" class="input" required>
            @error('email')<p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="label">{{ __('Nouveau mot de passe') }}</label>
            <input id="password" name="password" type="password" class="input" required autocomplete="new-password">
            @error('password')<p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password_confirmation" class="label">{{ __('Confirmer') }}</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="input" required autocomplete="new-password">
        </div>
        <button class="btn btn-primary w-full">{{ __('Mettre à jour') }}</button>
    </form>
@endsection
