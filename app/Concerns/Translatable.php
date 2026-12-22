<?php

namespace App\Concerns;

/**
 * Contenu bilingue : chaque champ traduisible (config/translatable.php) possède une colonne « {champ}_en ».
 *
 * - Site public : si la langue choisie n'est pas la langue d'origine et que la colonne traduite est remplie,
 *   elle est servie ; sinon le texte d'origine (français) est affiché.
 * - Administration : les champs restent bruts (on édite le texte d'origine et sa version anglaise séparément).
 *   La traduction n'est active que sur les routes marquées par le middleware TranslateContent.
 */
trait Translatable
{
    /** @return list<string> */
    public static function translatableFields(): array
    {
        return config('translatable.fields.'.static::class, []);
    }

    /** Autorise l'enregistrement en masse des colonnes traduites (« title_en », …). */
    public function initializeTranslatable(): void
    {
        $columns = [];
        foreach (config('translatable.locales', []) as $locale) {
            foreach (static::translatableFields() as $field) {
                $columns[] = $field.'_'.$locale;
            }
        }
        $this->mergeFillable($columns);
    }

    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if (! is_string($key) || ! in_array($key, static::translatableFields(), true)) {
            return $value;
        }
        if (! request()->attributes->get('translate_content', false)) {
            return $value;
        }

        $locale = app()->getLocale();
        if ($locale === config('translatable.source', 'fr')) {
            return $value;
        }

        $translated = $this->attributes[$key.'_'.$locale] ?? null;

        return is_string($translated) && trim($translated) !== '' ? $translated : $value;
    }
}
