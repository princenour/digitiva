<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    <title>@yield('title') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream" data-admin>
    <main id="main" class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-4 py-10">
        <div class="mb-8 text-center">
            <h1><img src="{{ asset('images/logo.svg') }}" alt="DIGITIVA" class="mx-auto h-32 w-auto"></h1>
            <p class="mt-1 text-xs font-semibold uppercase tracking-[0.3em] text-olive">Build your future</p>
        </div>
        <div class="rounded-2xl border border-brand-100 bg-white p-6 sm:p-8">
            @if (session('status'))
                <p role="status" class="mb-4 rounded-lg bg-brand-100 px-3 py-2 text-sm text-brand-800">{{ session('status') }}</p>
            @endif
            @yield('content')
        </div>
    </main>
</body>
</html>
