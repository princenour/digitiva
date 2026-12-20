@extends('layouts.admin')
@section('title', __('Mon profil'))
@section('content')
    <x-admin.page-header :title="__('Mon profil')" :description="__('Vos informations de connexion.')" :crumbs="[[__('Mon profil'), null]]" />
    <div class="grid max-w-4xl gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('admin.profile.update') }}" class="card space-y-4">@csrf @method('PUT')
            <h2 class="font-display text-base font-semibold">{{ __('Informations') }}</h2>
            <div><label class="label" for="p-name">{{ __('Nom') }}</label><input id="p-name" name="name" class="input" value="{{ old('name', $user->name) }}" required>@error('name')<p class="mt-1 text-sm text-red-800" role="alert">{{ $message }}</p>@enderror</div>
            <div><label class="label" for="p-email">{{ __('E-mail') }}</label><input id="p-email" type="email" name="email" class="input" value="{{ old('email', $user->email) }}" required>@error('email')<p class="mt-1 text-sm text-red-800" role="alert">{{ $message }}</p>@enderror</div>
            <p class="text-sm text-gray-600">{{ __('Rôle') }} : <strong>{{ $user->role?->name }}</strong>@if ($user->department) · {{ __('Département') }} : <strong>{{ $user->department->name }}</strong>@endif</p>
            <button class="btn btn-primary">{{ __('Enregistrer') }}</button>
        </form>
        <form method="POST" action="{{ route('admin.profile.password') }}" class="card space-y-4">@csrf @method('PUT')
            <h2 class="font-display text-base font-semibold">{{ __('Changer le mot de passe') }}</h2>
            @foreach ([['current_password', __('Mot de passe actuel'), 'current-password'], ['password', __('Nouveau mot de passe'), 'new-password'], ['password_confirmation', __('Confirmer le nouveau mot de passe'), 'new-password']] as [$n, $l, $ac])
                <div><label class="label" for="pw-{{ $n }}">{{ $l }}</label><input id="pw-{{ $n }}" type="password" name="{{ $n }}" class="input" autocomplete="{{ $ac }}" required>
                    @if ($n !== 'password_confirmation')@error($n, 'password')<p class="mt-1 text-sm text-red-800" role="alert">{{ $message }}</p>@enderror @endif</div>
            @endforeach
            <button class="btn btn-primary">{{ __('Modifier le mot de passe') }}</button>
        </form>
    </div>
@endsection
