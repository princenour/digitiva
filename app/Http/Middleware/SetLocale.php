<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Langue choisie parmi les langues déclarées ; français par défaut.
 * Le site public (session « locale ») et l'administration (session « admin_locale »)
 * ont chacun leur langue : changer l'une n'affecte jamais l'autre.
 */
class SetLocale
{
    public static function isAdminArea(Request $request): bool
    {
        return $request->is('admin', 'admin/*', 'connexion', 'deconnexion');
    }

    public static function sessionKey(Request $request): string
    {
        return self::isAdminArea($request) ? 'admin_locale' : 'locale';
    }

    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('app.supported_locales', ['fr']);
        $locale = $request->session()->get(self::sessionKey($request), config('app.locale'));

        app()->setLocale(in_array($locale, $supported, true) ? $locale : config('app.fallback_locale'));

        return $next($request);
    }
}
