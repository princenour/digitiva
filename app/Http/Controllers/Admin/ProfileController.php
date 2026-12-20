<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Chacun ne peut modifier que son propre compte (nom, e-mail, mot de passe). Rôle et département restent gérés par l'administration. */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.profile', ['user' => $request->user()->load(['role', 'department'])]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);
        $user->update($data);
        ActivityLogger::log('updated', $user, __('Profil mis à jour'), $user->name);

        return back()->with('success', __('Profil mis à jour.'));
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);
        $request->user()->update(['password' => $data['password']]);
        ActivityLogger::log('updated', $request->user(), __('Mot de passe modifié'), $request->user()->name);

        return back()->with('success', __('Mot de passe modifié.'));
    }
}
