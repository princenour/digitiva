@extends('layouts.public')
@section('title', __('Nos services'))
@section('description', __('Développement web et logiciel, design UI/UX, communication digitale, marketing numérique et solutions informatiques.'))
@section('content')
    @include('partials.page-head', ['title' => __('Nos services'), 'lead' => __('Un catalogue complet pour accompagner chaque étape de votre transformation numérique.')])
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($services as $service) @include('partials.service-card', ['service' => $service]) @empty
                <p class="col-span-full text-center text-gray-500">{{ __('Les services seront bientôt disponibles.') }}</p>
            @endforelse
        </div>
    </section>
@endsection
