<?php

namespace App\Support;

use App\Models\Setting;

/** Textes modifiables de la page d'accueil, avec valeurs par défaut (aucun contenu n'est perdu si le champ est vide). */
class SiteContent
{
    /** @return array<string, array{label:string, rows:int, max:int, default:string}> */
    public static function definitions(): array
    {
        return [
            'home_hero_text' => ['label' => __('Accueil : texte sous le titre'), 'rows' => 3, 'max' => 300,
                'default' => __('Sites web, logiciels, design, communication et formation : une équipe d\'étudiants talentueux, encadrée et exigeante.')],
            'home_mission' => ['label' => __('Mission'), 'rows' => 3, 'max' => 400, 'default' => __('site.mission.text')],
            'home_vision' => ['label' => __('Vision'), 'rows' => 3, 'max' => 400, 'default' => __('site.vision.text')],
            'home_values' => ['label' => __('Valeurs'), 'rows' => 3, 'max' => 400, 'default' => __('site.values.text')],
            'home_cta_title' => ['label' => __('Bandeau final : titre'), 'rows' => 1, 'max' => 100, 'default' => __('Un projet en tête ?')],
            'home_cta_text' => ['label' => __('Bandeau final : texte'), 'rows' => 2, 'max' => 250,
                'default' => __('Décrivez votre besoin, nous revenons vers vous sous 48 heures avec une proposition.')],
        ];
    }

    public static function get(string $key): string
    {
        return (string) (Setting::get($key) ?: (self::definitions()[$key]['default'] ?? ''));
    }
}
