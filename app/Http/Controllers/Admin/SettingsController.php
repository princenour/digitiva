<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /** clé => [libellé, règle de validation] */
    private function definitions(): array
    {
        return [
            'site_name' => [__('Nom du site'), ['required', 'max:100']],
            'site_tagline' => [__('Slogan'), ['nullable', 'max:150']],
            'contact_email' => [__('E-mail de contact'), ['nullable', 'email', 'max:150']],
            'contact_phone' => [__('Téléphone'), ['nullable', 'max:40']],
            'contact_address' => [__('Adresse'), ['nullable', 'max:255']],
            'social_facebook' => ['Facebook', ['nullable', 'url', 'max:255']],
            'social_linkedin' => ['LinkedIn', ['nullable', 'url', 'max:255']],
            'social_instagram' => ['Instagram', ['nullable', 'url', 'max:255']],
        ];
    }

    public function edit(): View
    {
        $defs = $this->definitions();
        $values = collect($defs)->mapWithKeys(fn ($d, $k) => [$k => Setting::get($k, '')]);

        return view('admin.settings.edit', compact('defs', 'values'));
    }

    public function update(Request $request): RedirectResponse
    {
        $defs = $this->definitions();
        $data = $request->validate(collect($defs)->map(fn ($d) => $d[1])->all());

        foreach ($data as $key => $value) {
            Setting::put($key, $value, str_starts_with($key, 'social_') ? 'social' : 'general');
        }

        return back()->with('success', __('Paramètres enregistrés.'));
    }
}
