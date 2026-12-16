@extends('layouts.guest')
@section('title', __('Connexion'))
@section('content')
    <h2 class="mb-6 text-xl font-semibold">{{ __('Connexion à l\'administration') }}</h2>
    <form method="POST" action="{{ url('/connexion') }}" class="space-y-4" novalidate>
        @csrf
        <div>
            <label for="email" class="label">{{ __('Adresse e-mail') }}</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="input" required autofocus autocomplete="username"
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')<p id="email-error" class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="label">{{ __('Mot de passe') }}</label>
            <input id="password" name="password" type="password" class="input" required autocomplete="current-password">
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="rounded border-gray-300 text-brand-700"> {{ __('Se souvenir de moi') }}</label>
        <button class="btn btn-primary w-full">{{ __('Se connecter') }}</button>
        <p class="text-center text-sm"><a class="text-brand-700 underline" href="{{ route('password.request') }}">{{ __('Mot de passe oublié ?') }}</a></p>
    </form>
@endsection
