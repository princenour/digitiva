@extends('layouts.public')
@section('description', __('DIGITIVA, Junior Entreprise : développement web et logiciel, design UI/UX, communication digitale, marketing et formations. Construisons votre avenir numérique.'))
@section('content')

{{-- HERO --}}
<section class="relative isolate overflow-hidden bg-brand-800 text-white" id="hero" aria-label="{{ __('Présentation') }}">
    <div id="hero-3d" class="absolute inset-0 -z-10" aria-hidden="true" data-hero-3d></div>
    <div class="absolute inset-0 -z-20 bg-[radial-gradient(60%_60%_at_75%_30%,rgba(229,201,47,.18),transparent),linear-gradient(135deg,#104C32,#17683D)]"></div>
    <div class="mx-auto grid min-h-[78vh] max-w-7xl items-center px-4 py-20 sm:px-6">
        <div class="max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-gold" data-hero-line>Junior Entreprise · Build your future</p>
            <h1 class="mt-4 text-4xl font-bold leading-tight tracking-tight sm:text-6xl" data-hero-line>
                {{ __('Le numérique qui fait grandir') }} <span class="text-gold">{{ __('votre organisation') }}</span>
            </h1>
            <p class="mt-6 max-w-xl text-lg text-white/80" data-hero-line>{{ __('Sites web, logiciels, design, communication et formation : une équipe d\'étudiants talentueux, encadrée et exigeante.') }}</p>
            <div class="mt-8 flex flex-wrap gap-3" data-hero-line>
                <a href="{{ route('contact') }}" class="btn btn-gold px-6 py-3 text-base">{{ __('Démarrer un projet') }}</a>
                <a href="{{ route('projects.index') }}" class="btn border border-white/40 px-6 py-3 text-base text-white hover:bg-white/10">{{ __('Voir nos réalisations') }}</a>
            </div>
        </div>
        <div class="absolute bottom-4 right-4 text-xs text-white/80 sm:right-6">@include('partials.motion-toggle', ['onDark' => true])</div>
    </div>
</section>

{{-- À PROPOS / MISSION / VISION / VALEURS --}}
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6" id="a-propos">
    <x-section-title :eyebrow="__('Qui sommes-nous')" :title="__('Une Junior Entreprise tournée vers l\'impact')" :lead="__('DIGITIVA réunit des étudiants qui réalisent de vrais projets pour de vrais clients, avec la rigueur d\'une agence.')" />
    <div class="grid gap-5 md:grid-cols-3">
        @foreach (['mission', 'vision', 'values'] as $k)
            <div class="card" data-reveal data-tilt>
                <h3 class="text-lg font-semibold text-brand-700">{{ __('site.'.$k.'.title') }}</h3>
                <p class="mt-2 text-sm text-gray-600">{{ __('site.'.$k.'.text') }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- EXPERTISES --}}
<section class="bg-brand-100/60 py-20" id="expertises">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <x-section-title :eyebrow="__('Expertises')" :title="__('Six domaines, une exigence')" />
        <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (__('site.expertises') as $e)
                <li class="card" data-reveal data-tilt>
                    <span class="icon-box mb-3 inline-flex h-11 w-11 items-center justify-center rounded-lg bg-brand-700 text-gold">@include('partials.icon', ['name' => $e[2]])</span>
                    <h3 class="font-semibold">{{ $e[0] }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ $e[1] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- SERVICES --}}
@if ($services->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6" id="services">
    <x-section-title :eyebrow="__('Services')" :title="__('Ce que nous réalisons pour vous')" />
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($services as $service) @include('partials.service-card', ['service' => $service]) @endforeach
    </div>
    <p class="mt-8 text-center"><a href="{{ route('services.index') }}" class="btn btn-primary">{{ __('Tous les services') }}</a></p>
</section>
@endif

{{-- RÉALISATIONS --}}
@if ($projects->isNotEmpty())
<section class="bg-brand-800 py-20 text-white" id="realisations">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="mb-10 max-w-2xl" data-reveal>
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.25em] text-gold">{{ __('Réalisations') }}</p>
            <h2 class="text-3xl font-bold sm:text-4xl">{{ __('Des projets livrés, des clients satisfaits') }}<span class="text-gold">.</span></h2>
        </div>
        <div class="grid gap-5 text-ink sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project) @include('partials.project-card', ['project' => $project]) @endforeach
        </div>
        <p class="mt-8 text-center"><a href="{{ route('projects.index') }}" class="btn btn-gold">{{ __('Toutes les réalisations') }}</a></p>
    </div>
</section>
@endif

{{-- ÉQUIPE --}}
@if ($members->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6" id="equipe">
    <x-section-title :eyebrow="__('Équipe')" :title="__('Les talents derrière DIGITIVA')" />
    <div class="grid grid-cols-2 gap-5 md:grid-cols-4">
        @foreach ($members as $member) @include('partials.member-card', ['member' => $member]) @endforeach
    </div>
    <p class="mt-8 text-center"><a href="{{ route('team') }}" class="btn btn-ghost">{{ __('Rencontrer toute l\'équipe') }}</a></p>
</section>
@endif

{{-- ACADEMY --}}
<section class="bg-gradient-to-br from-brand-700 to-brand-800 py-20 text-white" id="academy">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="mb-10 max-w-2xl" data-reveal>
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.25em] text-gold">DIGITIVA Academy</p>
            <h2 class="text-3xl font-bold sm:text-4xl">{{ __('Apprenez le numérique par la pratique') }}<span class="text-gold">.</span></h2>
            <p class="mt-3 text-white/80">{{ __('Des formations concrètes, animées par nos membres, pour acquérir des compétences immédiatement utiles.') }}</p>
        </div>
        @if ($courses->isNotEmpty())
            <div class="grid gap-5 text-ink md:grid-cols-3">
                @foreach ($courses as $course)
                    <a href="{{ route('academy.show', $course) }}" class="card block transition hover:-translate-y-1" data-reveal data-tilt>
                        <span class="badge">{{ $course->level->label() }}</span>
                        <h3 class="mt-3 font-semibold">{{ $course->title }}</h3>
                        <p class="mt-1 text-sm text-gray-600">{{ $course->summary }}</p>
                        <p class="mt-3 text-xs text-gray-500">{{ $course->duration }}@if($course->starts_at) · {{ __('début le :date', ['date' => $course->starts_at->translatedFormat('d F Y')]) }}@endif</p>
                    </a>
                @endforeach
            </div>
        @endif
        <p class="mt-8"><a href="{{ route('academy.index') }}" class="btn btn-gold">{{ __('Découvrir les formations') }}</a></p>
    </div>
</section>

{{-- TÉMOIGNAGES --}}
@if ($testimonials->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6" id="temoignages">
    <x-section-title :eyebrow="__('Témoignages')" :title="__('Ils nous font confiance')" />
    <div class="grid gap-5 md:grid-cols-3">
        @foreach ($testimonials as $t)
            <figure class="card" data-reveal>
                <blockquote class="text-sm text-gray-700">« {{ $t->quote }} »</blockquote>
                <figcaption class="mt-4 text-sm"><strong>{{ $t->author_name }}</strong>@if($t->author_role)<span class="block text-gray-500">{{ $t->author_role }}</span>@endif</figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endif

{{-- ACTUALITÉS --}}
@if ($posts->isNotEmpty())
<section class="bg-brand-100/60 py-20" id="actualites">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <x-section-title :eyebrow="__('Actualités')" :title="__('Dernières publications')" />
        <div class="grid gap-5 md:grid-cols-3">@foreach ($posts as $post) @include('partials.post-card', ['post' => $post]) @endforeach</div>
    </div>
</section>
@endif

{{-- CTA --}}
<section class="bg-brand-800 py-16 text-center text-white">
    <div class="mx-auto max-w-3xl px-4" data-reveal>
        <h2 class="text-3xl font-bold sm:text-4xl">{{ __('Un projet en tête ?') }}<span class="text-gold">.</span></h2>
        <p class="mt-3 text-white/80">{{ __('Décrivez votre besoin, nous revenons vers vous sous 48 heures avec une proposition.') }}</p>
        <a href="{{ route('contact') }}" class="btn btn-gold mt-6 px-8 py-3 text-base">{{ __('Demander un devis gratuit') }}</a>
    </div>
</section>
@endsection
