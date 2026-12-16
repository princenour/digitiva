@extends('layouts.guest')
@section('title', __('Mot de passe oublié'))
@section('content')
    <h2 class="mb-2 text-xl font-semibold">{{ __('Mot de passe oublié') }}</h2>
    <p class="mb-6 text-sm text-gray-600">{{ __('Saisissez votre e-mail : vous recevrez un lien pour choisir un nouveau mot de passe.') }}</p>
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="label">{{ __('Adresse e-mail') }}</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="input" required autofocus>
            @error('email')<p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
        </div>
        <button class="btn btn-primary w-full">{{ __('Envoyer le lien') }}</button>
        <p class="text-center text-sm"><a class="text-brand-700 underline" href="{{ route('login') }}">{{ __('Retour à la connexion') }}</a></p>
    </form>
@endsection
