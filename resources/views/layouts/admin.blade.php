<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', __('Administration')) — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ open: false }">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-gold focus:p-3">{{ __('Aller au contenu') }}</a>

<div class="min-h-screen lg:flex">
    {{-- Navigation latérale --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full overflow-y-auto bg-brand-800 text-white transition-transform lg:static lg:translate-x-0"
           :class="{ 'translate-x-0': open }" aria-label="{{ __('Navigation principale') }}">
        <div class="border-b border-white/10 px-5 py-5">
            <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-gold">Junior Entreprise</p>
            <p class="text-xl font-bold">DIGITIVA</p>
        </div>
        <nav class="space-y-5 px-3 py-4 text-sm">
            <a href="{{ route('admin.dashboard') }}" @class(['flex items-center rounded-lg px-3 py-2 hover:bg-white/10', 'bg-white/15 border-l-4 border-gold' => request()->routeIs('admin.dashboard')])
               @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>{{ __('Tableau de bord') }}</a>

            @foreach (config('admin.nav') as $group => $links)
                @php
                    $visible = collect($links)->filter(function ($l) {
                        return match ($l[0]) {
                            '@media' => auth()->user()->hasPermission('media.manage'),
                            '@settings' => auth()->user()->hasPermission('settings.manage'),
                            default => auth()->user()->hasPermission(app('admin.resources')->get($l[0])->permission()),
                        };
                    });
                @endphp
                @if ($visible->isNotEmpty())
                    <div>
                        <p class="px-3 pb-1 text-xs font-semibold uppercase tracking-wider text-white/50">{{ __($group) }}</p>
                        @foreach ($visible as [$key, $label])
                            @php
                                $href = match ($key) { '@media' => route('admin.media.index'), '@settings' => route('admin.settings.edit'), default => route('admin.resource.index', $key) };
                                $active = match ($key) { '@media' => request()->routeIs('admin.media.*'), '@settings' => request()->routeIs('admin.settings.*'), default => request()->route('resource') === $key };
                                $badge = $key === 'devis' ? $notifications['quotes'] : ($key === 'inscriptions' ? $notifications['enrollments'] : 0);
                            @endphp
                            <a href="{{ $href }}" @class(['flex items-center justify-between rounded-lg px-3 py-2 hover:bg-white/10', 'bg-white/15 border-l-4 border-gold' => $active])
                               @if($active) aria-current="page" @endif>
                                <span>{{ __($label) }}</span>
                                @if ($badge > 0)<span class="rounded-full bg-gold px-2 text-xs font-bold text-ink" aria-label="{{ $badge }} {{ __('nouveau(x)') }}">{{ $badge }}</span>@endif
                            </a>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </nav>
    </aside>
    <div x-show="open" x-cloak class="fixed inset-0 z-30 bg-black/50 lg:hidden" @click="open = false" aria-hidden="true"></div>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-20 flex items-center justify-between border-b border-brand-100 bg-white/90 px-4 py-3 backdrop-blur">
            <button class="btn btn-ghost lg:hidden" @click="open = !open" :aria-expanded="open" aria-controls="sidebar">☰ <span class="sr-only">{{ __('Menu') }}</span></button>
            <div class="hidden text-sm text-gray-600 lg:block">{{ auth()->user()->role?->name }}@if(auth()->user()->department) · {{ auth()->user()->department->name }}@endif</div>
            <div class="flex items-center gap-3">
                @if (($notifications['quotes'] + $notifications['enrollments']) > 0)
                    <a href="{{ $notifications['quotes'] ? route('admin.resource.index', ['resource' => 'devis', 'status' => 'new']) : route('admin.resource.index', ['resource' => 'inscriptions', 'status' => 'pending']) }}"
                       class="btn btn-gold">🔔 {{ $notifications['quotes'] + $notifications['enrollments'] }} {{ __('à traiter') }}</a>
                @endif
                <span class="hidden text-sm sm:inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-ghost">{{ __('Déconnexion') }}</button></form>
            </div>
        </header>

        <main id="main" class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('success'))<p role="status" class="mb-4 rounded-lg border border-brand-500 bg-brand-50 px-4 py-3 text-sm text-brand-800">{{ session('success') }}</p>@endif
            @if (session('error'))<p role="alert" class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</p>@endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
