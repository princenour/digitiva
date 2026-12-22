<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Active la traduction du contenu (modèles Translatable) pour les pages publiques uniquement. */
class TranslateContent
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->attributes->set('translate_content', true);

        return $next($request);
    }
}
