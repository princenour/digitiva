<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate(); // anti fixation de session

        $request->user()->forceFill(['last_login_at' => now()])->saveQuietly();

        \App\Services\ActivityLogger::log('login', $request->user(), __('Connexion de :n', ['n' => $request->user()->name]), $request->user()->name);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        if ($request->user()) {
            \App\Services\ActivityLogger::log('logout', $request->user(), __('Déconnexion de :n', ['n' => $request->user()->name]), $request->user()->name);
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
