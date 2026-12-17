@extends('layouts.public')
@section('description', __('DIGITIVA, Junior Entreprise : développement web et logiciel, design UI/UX, communication digitale, marketing et formations. Construisons votre avenir numérique.'))
@section('content')

{{-- HERO --}}
<section class="relative isolate overflow-hidden bg-brand-800 text-white" id="hero" aria-label="{{ __('Présentation') }}">
    <div id="hero-3d" class="absolute inset-0 -z-10" aria-hidden="true" data-hero-3d></div>
    <div class="absolute inset-0 -z-20 bg-[radial-gradient(60%_60%_at_75%_30%,rgba(229,201,47,.22),transparent),linear-gradient(135deg,#0b3322,#17683D)]"></div>
    <div class="grid-fade absolute inset-0 -z-10"></div>
    <div class="noise absolute inset-0 -z-10"></div>
    <div class="mx-auto grid min-h-[86vh] max-w-7xl items-center px-4 py-24 sm:px-6 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,.95fr)]">
        <div class="relative z-10 max-w-2xl">
            <p class="inline-flex items-center gap-2 rounded-full border border-gold/30 bg-white/5 px-3 py-1 text-xs font-semibold uppercase tracking-[0.28em] text-gold backdrop-blur" data-hero-line>
                Junior Entreprise · Build your future
            </p>
            <h1 class="mt-6 text-4xl font-bold leading-[1.05] tracking-tight sm:text-6xl lg:text-7xl" data-hero-line>
                {{ __('Le numérique qui fait grandir') }} <span class="text-gold">{{ __('votre organisation') }}</span>
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/80" data-hero-line>{{ __('Sites web, logiciels, design, communication et formation : une équipe d\'étudiants talentueux, encadrée et exigeante.') }}</p>
            <div class="mt-9 flex flex-wrap gap-3" data-hero-line>
                <a href="{{ route('contact') }}" class="btn btn-gold btn-shine px-7 py-3.5 text-base" data-magnetic>{{ __('Démarrer un projet') }}</a>
                <a href="{{ route('projects.index') }}" class="btn border border-white/35 bg-white/5 px-7 py-3.5 text-base text-white backdrop-blur hover:bg-white/10">{{ __('Voir nos réalisations') }}</a>
            </div>
        </div>
        <a href="#a-propos" class="scroll-hint absolute bottom-8 left-1/2 z-10 hidden -translate-x-1/2 flex-col items-center gap-2 text-[10px] uppercase tracking-[0.28em] text-white/60 sm:flex">
            {{ __('Découvrir') }}
            <span class="h-8 w-px bg-gold"></span>
        </a>
        <div class="absolute bottom-4 right-4 text-xs text-white/80 sm:right-6">@include('partials.motion-toggle', ['onDark' => true])</div>
    </div>
</section>

{{-- BANDEAU EXPERTISES --}}
<div class="bg-brand-800 pb-6" aria-hidden="true">
    <div class="marquee border-y border-white/10 py-4">
        <div class="marquee-track">
            @php $expertiseItems = is_array(__('site.expertises')) ? __('site.expertises') : []; @endphp
            @foreach (array_merge($expertiseItems, $expertiseItems) as $e)
                <span class="marquee-item"><span class="h-1.5 w-1.5 rounded-full bg-gold"></span>{{ $e[0] }}</span>
            @endforeach
        </div>
    </div>
</div>

{{-- CHIFFRES --}}
<section class="bg-cream" aria-label="{{ __('En quelques chiffres') }}">
    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-12 sm:grid-cols-3 sm:px-6">
        <div class="rounded-3xl bg-white p-6 text-center shadow-sm" data-reveal>
            <p class="font-display text-4xl font-bold text-brand-700"><span data-count="6">6</span></p>
            <p class="mt-1 text-sm text-gray-600">{{ __('domaines d\'expertise') }}</p>
        </div>
        <div class="rounded-3xl bg-white p-6 text-center shadow-sm" data-reveal>
            <p class="font-display text-4xl font-bold text-brand-700"><span data-count="48">48</span>h</p>
            <p class="mt-1 text-sm text-gray-600">{{ __('pour une première réponse') }}</p>
        </div>
        <div class="rounded-3xl bg-white p-6 text-center shadow-sm" data-reveal>
            <p class="font-display text-4xl font-bold text-brand-700">100%</p>
            <p class="mt-1 text-sm text-gray-600">{{ __('projets encadrés par des membres formés') }}</p>
        </div>
    </div>
</section>

{{-- À PROPOS / MISSION / VISION / VALEURS --}}
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6" id="a-propos">
    <x-section-title :eyebrow="__('Qui sommes-nous')" :title="__('Une Junior Entreprise tournée vers l\'impact')" :lead="__('DIGITIVA réunit des étudiants qui réalisent de vrais projets pour de vrais clients, avec la rigueur d\'une agence.')" />
    <div class="grid gap-5 md:grid-cols-3">
        @foreach (['mission', 'vision', 'values'] as $i => $k)
            <div class="card relative overflow-hidden" data-reveal data-tilt>
                <span class="absolute -right-2 -top-4 font-display text-7xl font-bold text-brand-100">0{{ $i + 1 }}</span>
                <h3 class="relative text-lg font-semibold text-brand-700">{{ __('site.'.$k.'.title') }}</h3>
                <p class="relative mt-3 text-sm leading-relaxed text-gray-600">{{ __('site.'.$k.'.text') }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- EXPERTISES --}}
<section class="relative overflow-hidden bg-brand-100/70 py-24" id="expertises">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <x-section-title :eyebrow="__('Expertises')" :title="__('Six domaines, une exigence')" />
        <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (__('site.expertises') as $e)
                <li class="card" data-reveal data-tilt>
                    <span class="icon-box mb-4 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-700 text-gold">@include('partials.icon', ['name' => $e[2]])</span>
                    <h3 class="text-lg font-semibold">{{ $e[0] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $e[1] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- MÉTHODE --}}
<section class="mx-auto max-w-7xl px-4 py-24 sm:px-6" id="methode">
    <x-section-title :eyebrow="__('Méthode')" :title="__('Un processus clair, du brief à la livraison')" :lead="__('Peu de jargon, beaucoup de rigueur : vous savez toujours où en est le projet.')" />
    <ol class="grid gap-5 md:grid-cols-4">
        @foreach ([
            ['01', __('Écouter'), __('On cadre le besoin, les contraintes et le succès attendu.')],
            ['02', __('Proposer'), __('Une offre lisible : périmètre, délais, livrables, budget.')],
            ['03', __('Construire'), __('Itérations courtes, validation à chaque étape.')],
            ['04', __('Livrer'), __('Mise en ligne, transfert et accompagnement.')],
        ] as $step)
            <li class="card" data-reveal>
                <p class="font-display text-sm font-bold text-gold">{{ $step[0] }}</p>
                <h3 class="mt-3 text-lg font-semibold">{{ $step[1] }}</h3>
                <p class="mt-2 text-sm text-gray-600">{{ $step[2] }}</p>
            </li>
        @endforeach
    </ol>
</section>

{{-- SERVICES --}}
@if ($services->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6" id="services">
    <x-section-title :eyebrow="__('Services')" :title="__('Ce que nous réalisons pour vous')" />
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($services as $service) @include('partials.service-card', ['service' => $service]) @endforeach
    </div>
    <p class="mt-10 text-center"><a href="{{ route('services.index') }}" class="btn btn-primary btn-shine" data-magnetic>{{ __('Tous les services') }}</a></p>
</section>
@endif

{{-- RÉALISATIONS --}}
@if ($projects->isNotEmpty())
<section class="relative overflow-hidden bg-brand-800 py-24 text-white" id="realisations">
    <div class="noise absolute inset-0"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="mb-12 max-w-2xl" data-reveal>
            <p class="eyebrow text-gold">{{ __('Réalisations') }}</p>
            <h2 class="text-3xl font-bold sm:text-5xl">{{ __('Des projets livrés, des clients satisfaits') }}<span class="text-gold">.</span></h2>
        </div>
        <div class="grid gap-5 text-ink sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project) @include('partials.project-card', ['project' => $project]) @endforeach
        </div>
        <p class="mt-10 text-center"><a href="{{ route('projects.index') }}" class="btn btn-gold btn-shine" data-magnetic>{{ __('Toutes les réalisations') }}</a></p>
    </div>
</section>
@endif

{{-- ÉQUIPE --}}
@if ($members->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-24 sm:px-6" id="equipe">
    <x-section-title :eyebrow="__('Équipe')" :title="__('Les talents derrière DIGITIVA')" />
    <div class="grid grid-cols-2 gap-5 md:grid-cols-4">
        @foreach ($members as $member) @include('partials.member-card', ['member' => $member]) @endforeach
    </div>
    <p class="mt-10 text-center"><a href="{{ route('team') }}" class="btn btn-ghost">{{ __('Rencontrer toute l\'équipe') }}</a></p>
</section>
@endif

{{-- ACADEMY --}}
<section class="relative overflow-hidden bg-gradient-to-br from-brand-700 to-brand-800 py-24 text-white" id="academy">
    <div class="absolute -left-20 top-10 h-72 w-72 rounded-full bg-gold/10 blur-3xl"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="mb-12 max-w-2xl" data-reveal>
            <p class="eyebrow text-gold">DIGITIVA Academy</p>
            <h2 class="text-3xl font-bold sm:text-5xl">{{ __('Apprenez le numérique par la pratique') }}<span class="text-gold">.</span></h2>
            <p class="mt-4 text-lg text-white/80">{{ __('Des formations concrètes, animées par nos membres, pour acquérir des compétences immédiatement utiles.') }}</p>
        </div>
        @if ($courses->isNotEmpty())
            <div class="grid gap-5 text-ink md:grid-cols-3">
                @foreach ($courses as $course)
                    <a href="{{ route('academy.show', $course) }}" class="card block" data-reveal data-tilt>
                        <span class="badge">{{ $course->level->label() }}</span>
                        <h3 class="mt-4 text-lg font-semibold">{{ $course->title }}</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $course->summary }}</p>
                        <p class="mt-4 text-xs text-gray-500">{{ $course->duration }}@if($course->starts_at) · {{ __('début le :date', ['date' => $course->starts_at->translatedFormat('d F Y')]) }}@endif</p>
                    </a>
                @endforeach
            </div>
        @endif
        <p class="mt-10"><a href="{{ route('academy.index') }}" class="btn btn-gold btn-shine" data-magnetic>{{ __('Découvrir les formations') }}</a></p>
    </div>
</section>

{{-- TÉMOIGNAGES --}}
@if ($testimonials->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-24 sm:px-6" id="temoignages">
    <x-section-title :eyebrow="__('Témoignages')" :title="__('Ils nous font confiance')" />
    <div class="grid gap-5 md:grid-cols-3">
        @foreach ($testimonials as $t)
            <figure class="card" data-reveal>
                <p class="quote-mark" aria-hidden="true">“</p>
                <blockquote class="text-sm leading-relaxed text-gray-700">{{ $t->quote }}</blockquote>
                <figcaption class="mt-5 text-sm"><strong>{{ $t->author_name }}</strong>@if($t->author_role)<span class="block text-gray-500">{{ $t->author_role }}</span>@endif</figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endif

{{-- ACTUALITÉS --}}
@if ($posts->isNotEmpty())
<section class="bg-brand-100/70 py-24" id="actualites">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <x-section-title :eyebrow="__('Actualités')" :title="__('Dernières publications')" />
        <div class="grid gap-5 md:grid-cols-3">@foreach ($posts as $post) @include('partials.post-card', ['post' => $post]) @endforeach</div>
    </div>
</section>
@endif

{{-- CTA --}}
<section class="relative overflow-hidden bg-brand-800 py-20 text-center text-white">
    <div class="absolute left-1/2 top-0 h-40 w-40 -translate-x-1/2 rounded-full bg-gold/20 blur-3xl"></div>
    <div class="relative mx-auto max-w-3xl px-4" data-reveal>
        <h2 class="text-3xl font-bold sm:text-5xl">{{ __('Un projet en tête ?') }}<span class="text-gold">.</span></h2>
        <p class="mt-4 text-lg text-white/80">{{ __('Décrivez votre besoin, nous revenons vers vous sous 48 heures avec une proposition.') }}</p>
        <a href="{{ route('contact') }}" class="btn btn-gold btn-shine mt-8 px-10 py-3.5 text-base" data-magnetic>{{ __('Demander un devis gratuit') }}</a>
    </div>
</section>
@endsection
