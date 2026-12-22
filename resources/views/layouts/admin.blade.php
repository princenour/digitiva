@php
    $user = auth()->user();
    $pending = $notifications['total'];
    $groups = collect(config('admin.nav'))->map(fn ($links) => collect($links)->filter(function ($l) use ($user) {
        return str_starts_with($l[0], '@')
            ? $user->hasPermission(config('admin.pages.'.$l[0].'.1'))
            : $user->hasPermission(app('admin.resources')->get($l[0])->viewPermission());
    }))->filter(fn ($links) => $links->isNotEmpty());
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#15291F">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    <title>@yield('title', __('Administration')) — {{ config('app.name') }}</title>
    <script>try { if (localStorage.getItem('digitiva:sidebar') === null ? innerWidth < 1280 : localStorage.getItem('digitiva:sidebar') === '1') document.documentElement.classList.add('sb-collapsed'); } catch (e) {}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream" data-admin
      x-data="{ drawer: false, collapsed: document.documentElement.classList.contains('sb-collapsed'),
                toggle() { this.collapsed = !this.collapsed; document.documentElement.classList.toggle('sb-collapsed', this.collapsed); try { localStorage.setItem('digitiva:sidebar', this.collapsed ? '1' : '0'); } catch (e) {} } }"
      @keydown.escape.window="drawer = false">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-[90] focus:m-2 focus:rounded focus:bg-accent focus:p-3">{{ __('Aller au contenu') }}</a>

<div class="min-h-screen md:flex">
    {{-- Barre latérale : tiroir sous 768 px, repliable au-dessus --}}
    <aside id="sidebar" class="adm-sidebar fixed inset-y-0 left-0 z-40 flex shrink-0 flex-col border-r border-brand-100 bg-white md:sticky md:top-0 md:h-screen"
           :class="drawer ? 'translate-x-0 shadow-xl' : '-translate-x-full md:translate-x-0'">
        <div class="flex h-16 shrink-0 items-center gap-3 border-b border-brand-100 px-5">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3" aria-label="DIGITIVA — {{ __('Tableau de bord') }}">
                <img src="{{ asset('favicon.svg') }}" alt="" class="h-9 w-9 shrink-0 rounded-xl border border-brand-100">
                <span class="adm-label leading-none"><img src="{{ asset('images/logo-horizontal.svg') }}" alt="DIGITIVA" class="h-7 w-auto"><span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.25em] text-olive">{{ __('Administration') }}</span></span>
            </a>
            <button type="button" class="ml-auto rounded-lg p-1.5 text-gray-600 hover:bg-brand-50 md:hidden" @click="drawer = false"><x-admin.icon name="x" /><span class="sr-only">{{ __('Fermer le menu') }}</span></button>
        </div>

        <nav class="flex-1 space-y-4 overflow-y-auto px-3 py-4" aria-label="{{ __('Navigation principale') }}">
            <div class="adm-group space-y-0.5">
                <p class="adm-group-label px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-500">{{ __('Aperçu') }}</p>
                <x-admin.nav-item :href="route('admin.dashboard')" :label="__('Tableau de bord')" icon="dashboard" :active="request()->routeIs('admin.dashboard')" />
            </div>
            @foreach ($groups as $group => $links)
                <div class="adm-group space-y-0.5">
                    <p class="adm-group-label px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-500">{{ __($group) }}</p>
                    @foreach ($links as [$key, $label, $icon])
                        @php
                            $page = str_starts_with($key, '@') ? config('admin.pages.'.$key) : null;
                            $href = $page ? route($page[0]) : route('admin.resource.index', $key);
                            $active = $page ? request()->routeIs($page[2]) : request()->route('resource') === $key && ! request()->routeIs('admin.tasks.board');
                            $badge = match ($key) { 'devis' => $notifications['quotes'], 'inscriptions' => $notifications['enrollments'], '@notifications' => $notifications['total'], default => 0 };
                        @endphp
                        <x-admin.nav-item :href="$href" :label="__($label)" :icon="$icon" :active="$active" :badge="$badge" />
                    @endforeach
                </div>
            @endforeach
        </nav>
    </aside>
    <div x-show="drawer" x-cloak x-transition.opacity class="adm-dialog-backdrop fixed inset-0 z-30 md:hidden" @click="drawer = false" aria-hidden="true"></div>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-20 flex h-16 items-center gap-2 border-b border-brand-100 bg-white px-4 sm:px-6">
            <button type="button" class="btn btn-ghost px-2.5 md:hidden" @click="drawer = true" :aria-expanded="drawer" aria-controls="sidebar">
                <x-admin.icon name="menu" /><span class="sr-only">{{ __('Ouvrir le menu') }}</span>
            </button>
            <button type="button" class="btn btn-ghost hidden px-2.5 md:inline-flex" @click="toggle()" :aria-expanded="!collapsed" aria-controls="sidebar">
                <x-admin.icon name="panel" /><span class="sr-only" x-text="collapsed ? @js(__('Déplier le menu')) : @js(__('Replier le menu'))">{{ __('Replier le menu') }}</span>
            </button>

            <form method="GET" action="{{ route('admin.search') }}" role="search" class="ml-2 hidden max-w-xs flex-1 lg:block">
                <label for="h-search" class="sr-only">{{ __('Rechercher') }}</label>
                <div class="relative"><x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500" />
                    <input id="h-search" type="search" name="q" minlength="2" class="input pl-9" placeholder="{{ __('Rechercher…') }}" value="{{ request()->routeIs('admin.search') ? request('q') : '' }}"></div>
            </form>
            <div class="ml-auto flex items-center gap-2">
                <a href="{{ route('admin.search') }}" class="btn btn-ghost px-2.5 lg:hidden"><x-admin.icon name="search" /><span class="sr-only">{{ __('Rechercher') }}</span></a>
                @if (count(config('app.supported_locales', ['fr'])) > 1)
                    <form method="POST" class="flex items-center gap-0.5 rounded-lg border border-brand-100 p-0.5 text-xs" aria-label="{{ __('Langue de l\'administration') }}">@csrf
                        @foreach (config('app.supported_locales') as $loc)
                            <button type="submit" formaction="{{ route('admin.locale', $loc) }}" lang="{{ $loc }}" @if (app()->getLocale() === $loc) aria-current="true" @endif
                                @class(['rounded-md px-2 py-1 font-semibold uppercase transition', 'bg-brand-700 text-white' => app()->getLocale() === $loc, 'text-gray-700 hover:bg-brand-50' => app()->getLocale() !== $loc])>{{ $loc }}</button>
                        @endforeach
                    </form>
                @endif
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-ghost hidden sm:inline-flex"><x-admin.icon name="external" class="h-4 w-4" />{{ __('Voir le site') }}<span class="sr-only"> ({{ __('nouvel onglet') }})</span></a>

                @if ($pending > 0)
                    <a href="{{ route('admin.notifications') }}"
                       class="btn btn-ghost relative px-2.5"><x-admin.icon name="bell" />
                        <span class="rounded-full bg-accent px-1.5 text-xs font-bold text-ink" aria-hidden="true">{{ $pending }}</span>
                        <span class="sr-only">{{ $pending }} {{ __('élément(s) à traiter') }}</span></a>
                @endif

                <div class="relative" x-data="{ open: false }" @keydown.escape="open = false" @click.outside="open = false">
                    <button type="button" class="flex items-center gap-2 rounded-xl border border-brand-100 py-1 pl-1 pr-3 hover:bg-brand-50" @click="open = !open" :aria-expanded="open" aria-haspopup="true">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-brand-700 text-sm font-bold text-white" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}</span>
                        <span class="hidden max-w-[10rem] truncate text-sm font-medium sm:inline">{{ $user->name }}</span>
                        <x-admin.icon name="chevron" class="h-3.5 w-3.5 rotate-90" />
                    </button>
                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms class="absolute right-0 mt-2 w-64 rounded-xl border border-brand-100 bg-white p-2 shadow-lg">
                        <div class="border-b border-brand-100 px-3 pb-2 pt-1">
                            <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                            <p class="truncate text-xs text-gray-600">{{ $user->email }}</p>
                            <p class="mt-1 text-xs text-gray-600">{{ $user->role?->name }}@if($user->department) · {{ $user->department->name }}@endif</p>
                        </div>
                        <a href="{{ route('admin.profile') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm hover:bg-brand-50"><x-admin.icon name="user" class="h-4 w-4" />{{ __('Mon profil') }}</a>
                        <form method="POST" action="{{ route('logout') }}" class="pt-1">@csrf
                            <button class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm hover:bg-brand-50"><x-admin.icon name="logout" class="h-4 w-4" />{{ __('Déconnexion') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main id="main" class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('success'))<x-admin.alert type="success">{{ session('success') }}</x-admin.alert>@endif
            @if (session('error'))<x-admin.alert type="error">{{ session('error') }}</x-admin.alert>@endif
            @yield('content')
        </main>
    </div>
</div>

{{-- Confirmation des actions destructives : tout formulaire portant data-confirm="message" --}}
<div x-data="{ open: false, message: '', form: null, from: null,
        ask(e) { this.message = e.detail.message; this.form = e.detail.form; this.from = document.activeElement; this.open = true; this.$nextTick(() => this.$refs.cancel.focus()); },
        close() { this.open = false; this.from && this.from.focus(); },
        ok() { const f = this.form; this.open = false; f.removeAttribute('data-confirm'); f.requestSubmit(); },
        trap(e) { const b = [this.$refs.cancel, this.$refs.ok]; const i = b.indexOf(document.activeElement); e.preventDefault(); b[(i + (e.shiftKey ? -1 : 1) + b.length) % b.length].focus(); } }"
     @confirm-request.window="ask($event)" @keydown.escape.window="open && close()">
    <div x-show="open" x-cloak x-transition.opacity class="adm-dialog-backdrop fixed inset-0 z-[80] flex items-center justify-center p-4" @click.self="close()">
        <div role="alertdialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-text" @keydown.tab="trap($event)"
             class="w-full max-w-md rounded-2xl border border-brand-100 bg-white p-6 shadow-xl">
            <h2 id="confirm-title" class="font-display text-lg font-semibold">{{ __('Confirmer l\'action') }}</h2>
            <p id="confirm-text" class="mt-2 text-sm text-gray-700" x-text="message"></p>
            <div class="mt-6 flex flex-wrap justify-end gap-2">
                <button type="button" x-ref="cancel" class="btn btn-ghost" @click="close()">{{ __('Annuler') }}</button>
                <button type="button" x-ref="ok" class="btn btn-danger" @click="ok()">{{ __('Supprimer') }}</button>
            </div>
        </div>
    </div>
</div>
</body>
</html>
