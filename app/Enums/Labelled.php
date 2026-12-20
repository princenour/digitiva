<?php

namespace App\Enums;

/** Libellés traduits (lang/fr/enums.php) et liste d'options pour les formulaires / filtres. */
trait Labelled
{
    public function label(): string
    {
        return __('enums.'.self::LANG.'.'.$this->value);
    }

    /** @return array<string, string> valeur => libellé */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $c) => [$c->value => $c->label()])->all();
    }
}
