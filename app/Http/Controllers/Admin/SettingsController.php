<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /** clé => [libellé, règles de validation, section] */
    private function definitions(): array
    {
        $g = __('Informations générales');
        $c = __('Coordonnées');
        $s = __('Réseaux sociaux');
        $f = __('Pied de page');
        $e = __('Référencement (SEO)');

        return [
            'site_name' => [__('Nom du site'), ['required', 'max:100'], $g],
            'site_tagline' => [__('Slogan'), ['nullable', 'max:150'], $g],
            'contact_email' => [__('E-mail de contact'), ['nullable', 'email', 'max:150'], $c],
            'contact_phone' => [__('Téléphone'), ['nullable', 'max:40'], $c],
            'contact_address' => [__('Adresse'), ['nullable', 'max:255'], $c],
            'social_facebook' => ['Facebook', ['nullable', 'url', 'max:255'], $s],
            'social_linkedin' => ['LinkedIn', ['nullable', 'url', 'max:255'], $s],
            'social_instagram' => ['Instagram', ['nullable', 'url', 'max:255'], $s],
            'footer_text' => [__('Texte de présentation du pied de page'), ['nullable', 'max:300'], $f],
            'seo_description' => [__('Description par défaut (balise meta, 160 caractères conseillés)'), ['nullable', 'max:300'], $e],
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
            Setting::put($key, $value, match (true) { str_starts_with($key, 'social_') => 'social', str_starts_with($key, 'seo_') => 'seo', $key === 'footer_text' => 'footer', default => 'general' });
        }

        \App\Services\ActivityLogger::log('updated', null, __('Paramètres du site modifiés'), __('Paramètres'));

        return back()->with('success', __('Paramètres enregistrés.'));
    }
}
