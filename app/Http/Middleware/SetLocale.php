<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Langue choisie (session) parmi les langues déclarées ; français par défaut. */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('app.supported_locales', ['fr']);
        $locale = $request->session()->get('locale', config('app.locale'));

        app()->setLocale(in_array($locale, $supported, true) ? $locale : config('app.fallback_locale'));

        return $next($request);
    }
}
