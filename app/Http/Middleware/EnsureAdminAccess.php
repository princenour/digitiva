<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->canAccessAdmin()) {
            // Compte désactivé ou sans rôle : session fermée.
            if ($user) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
            abort_if($request->expectsJson(), 403);

            return redirect()->route('login')->withErrors(['email' => __("Accès à l'administration refusé.")]);
        }

        return $next($request);
    }
}
