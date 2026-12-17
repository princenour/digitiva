@php
    $siteName = \App\Models\Setting::get('site_name', 'DIGITIVA');
    $metaTitle = trim($__env->yieldContent('title')) ? $__env->yieldContent('title').' — '.$siteName : $siteName.' — '.__('Junior Entreprise numérique');
    $metaDesc = trim($__env->yieldContent('description')) ?: __('DIGITIVA, Junior Entreprise : développement web et logiciel, design, communication digitale, marketing et formations.');
    $ogImage = trim($__env->yieldContent('og_image')) ?: asset('images/og-default.png');
    $nav = [
        ['home', __('Accueil')], ['services.index', __('Services')], ['projects.index', __('Réalisations')],
        ['blog.index', __('Blog')], ['academy.index', 'Academy'], ['team', __('Équipe')], ['contact', __('Contact')],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDesc), 160) }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#104C32">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDesc), 200) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">
    <meta name="twitter:card" content="summary_large_image">
    @yield('meta')
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => $siteName, 'url' => url('/'),
        'email' => \App\Models\Setting::get('contact_email'), 'address' => \App\Models\Setting::get('contact_address')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @stack('jsonld')
    <script>
        (function () {
            try {
                var s = localStorage.getItem('digitiva:motion');
                var on = s === 'off' ? false : s === 'on' ? true : !matchMedia('(prefers-reduced-motion: reduce)').matches;
                document.documentElement.dataset.motion = on ? 'on' : 'off';
                if (on) {
                    document.documentElement.classList.add('js-anim');
                    // Filet de sécurité : si les animations ne démarrent pas, le contenu redevient visible.
                    setTimeout(function () { if (!window.__animReady) document.documentElement.classList.remove('js-anim'); }, 4000);
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col" x-data="{ menu: false }">
<div id="scroll-progress" class="fixed inset-x-0 top-0 z-[80] h-0.5 bg-gold" aria-hidden="true"></div>
<div id="page-transition" class="pointer-events-none fixed inset-0 z-[70] bg-brand-800 opacity-0" aria-hidden="true"></div>
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-[60] focus:rounded focus:bg-gold focus:p-3">{{ __('Aller au contenu') }}</a>

<header class="sticky top-0 z-50 border-b border-white/10 bg-brand-800/90 text-white backdrop-blur-xl" data-site-header>
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
        <a href="{{ route('home') }}" class="group flex items-center gap-3" aria-label="{{ $siteName }} — {{ __('Accueil') }}">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-gold text-brand-800 shadow-[0_0_24px_rgba(229,201,47,.35)]" aria-hidden="true">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M4 16.5 12 4l8 12.5H4Zm4.2 0L12 9.8l3.8 6.7H8.2Z" fill="currentColor"/><path d="M7 19.5h10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </span>
            <span class="flex flex-col leading-none">
                <span class="text-[9px] font-semibold uppercase tracking-[0.32em] text-gold">Junior Entreprise</span>
                <span class="font-display text-xl font-bold tracking-wide" data-logo-text>DIGITIVA</span>
            </span>
        </a>

        <nav class="relative hidden items-center gap-1 lg:flex" aria-label="{{ __('Navigation principale') }}" data-nav>
            <span data-nav-indicator class="pointer-events-none absolute -bottom-px left-0 h-0.5 w-0 rounded bg-gold opacity-0" aria-hidden="true"></span>
            @foreach ($nav as [$route, $label])
                @php $active = $route === 'home' ? request()->routeIs('home') : request()->routeIs(\Illuminate\Support\Str::before($route, '.').'.*') || request()->routeIs($route); @endphp
                <a href="{{ route($route) }}" data-nav-link @if($active) aria-current="page" @endif
                   @class(['relative rounded-md px-3 py-2 text-sm font-medium transition hover:text-gold', 'text-gold' => $active])>
                    {{ $label }}
                    @if ($active)<span class="nav-underline absolute inset-x-3 -bottom-0.5 h-0.5 rounded bg-gold"></span>@endif
                </a>
            @endforeach
            <a href="{{ route('contact') }}" class="btn btn-gold btn-shine ml-3" data-magnetic>{{ __('Demander un devis') }}</a>
        </nav>

        <button class="rounded-md p-2 lg:hidden" @click="menu = !menu" :aria-expanded="menu" aria-controls="mobile-nav">
            <span class="sr-only">{{ __('Menu') }}</span>
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>
    <nav id="mobile-nav" x-show="menu" x-cloak x-transition @keydown.escape.window="menu = false" class="border-t border-white/10 px-4 pb-4 lg:hidden" aria-label="{{ __('Navigation mobile') }}">
        @foreach ($nav as [$route, $label])
            <a href="{{ route($route) }}" class="block rounded-md px-3 py-3 text-base hover:bg-white/10">{{ $label }}</a>
        @endforeach
        <a href="{{ route('contact') }}" class="btn btn-gold mt-2 w-full">{{ __('Demander un devis') }}</a>
    </nav>
</header>

<main id="main" class="flex-1">
    @if (session('success'))<div role="status" class="bg-brand-100 px-4 py-3 text-center text-sm font-medium text-brand-800">{{ session('success') }}</div>@endif
    @yield('content')
</main>

<footer class="relative overflow-hidden bg-brand-800 text-white/80">
    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-gold to-transparent"></div>
    <div class="noise absolute inset-0"></div>
    <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 md:grid-cols-4">
        <div class="md:col-span-2">
            <p class="font-display text-3xl font-bold text-white">DIGITIVA</p>
            <p class="mt-1 text-xs uppercase tracking-[0.32em] text-gold">{{ \App\Models\Setting::get('site_tagline', 'Build your future') }}</p>
            <p class="mt-5 max-w-md text-sm leading-relaxed">{{ __('Junior Entreprise au service des organisations : conception web, logiciels, design, communication et formation.') }}</p>
        </div>
        <div>
            <h2 class="mb-3 text-sm font-semibold uppercase tracking-wider text-white">{{ __('Navigation') }}</h2>
            <ul class="space-y-2 text-sm">@foreach ($nav as [$route, $label])<li><a class="hover:text-gold" href="{{ route($route) }}">{{ $label }}</a></li>@endforeach</ul>
        </div>
        <div>
            <h2 class="mb-3 text-sm font-semibold uppercase tracking-wider text-white">{{ __('Contact') }}</h2>
            <ul class="space-y-2 text-sm">
                @if ($m = \App\Models\Setting::get('contact_email'))<li><a class="hover:text-gold" href="mailto:{{ $m }}">{{ $m }}</a></li>@endif
                @if ($p = \App\Models\Setting::get('contact_phone'))<li><a class="hover:text-gold" href="tel:{{ preg_replace('/[^0-9+]/', '', $p) }}">{{ $p }}</a></li>@endif
                @if ($a = \App\Models\Setting::get('contact_address'))<li>{{ $a }}</li>@endif
                @foreach (['facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram'] as $k => $n)
                    @if ($u = \App\Models\Setting::get('social_'.$k))<li><a class="hover:text-gold" href="{{ $u }}" rel="noopener" target="_blank">{{ $n }}<span class="sr-only"> ({{ __('nouvel onglet') }})</span></a></li>@endif
                @endforeach
            </ul>
        </div>
    </div>
    <div class="flex flex-col items-center justify-between gap-3 border-t border-white/10 px-4 py-4 text-xs sm:flex-row sm:px-6">
        <span>© {{ date('Y') }} DIGITIVA — {{ __('Tous droits réservés') }}</span>
        @include('partials.motion-toggle')
    </div>
</footer>
</body>
</html>
