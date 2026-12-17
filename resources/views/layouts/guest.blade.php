<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-brand-800">
    <main id="main" class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-4 py-10">
        <div class="mb-8 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-gold">Junior Entreprise</p>
            <h1 class="mt-1 text-3xl font-bold text-white">DIGITIVA</h1>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-xl sm:p-8">
            @if (session('status'))
                <p role="status" class="mb-4 rounded-lg bg-brand-100 px-3 py-2 text-sm text-brand-800">{{ session('status') }}</p>
            @endif
            @yield('content')
        </div>
    </main>
</body>
</html>
