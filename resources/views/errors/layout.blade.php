<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('code') — DIGITIVA</title>
    <style>
        :root{--g:#17683D;--d:#104C32;--y:#E5C92F;--c:#F7F9F6}
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:var(--d);color:#fff;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;padding:1.5rem;text-align:center}
        .code{font-size:clamp(5rem,20vw,9rem);font-weight:800;line-height:1;color:var(--y)}
        p{max-width:32rem;margin:.75rem auto 1.5rem;opacity:.85}
        a{display:inline-block;background:var(--y);color:#17231D;font-weight:600;padding:.7rem 1.4rem;border-radius:.6rem;text-decoration:none}
        a:focus-visible{outline:3px solid #fff;outline-offset:3px}
    </style>
</head>
<body><main><div class="code" aria-hidden="true">@yield('code')</div><h1>@yield('title')</h1><p>@yield('message')</p>
<a href="{{ url('/') }}">{{ __('Retour à l\'accueil') }}</a></main></body>
</html>
