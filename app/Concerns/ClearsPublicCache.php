<?php

namespace App\Concerns;

use Illuminate\Support\Facades\Cache;

/** Toute modification d'un contenu public invalide le cache de l'accueil et du sitemap. */
trait ClearsPublicCache
{
    protected static function bootClearsPublicCache(): void
    {
        $clear = function () {
            Cache::forget('home.data');
            Cache::forget('sitemap.xml');
        };
        static::saved($clear);
        static::deleted($clear);
    }
}
