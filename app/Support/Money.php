<?php

namespace App\Support;

/** Montants : devise toujours explicite, format identique partout. */
class Money
{
    public const CURRENCY = 'FCFA';

    public static function format(float|int|string|null $amount): string
    {
        return number_format((float) $amount, 0, ',', "\u{202F}").' '.self::CURRENCY;
    }
}
