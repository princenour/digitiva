<?php

namespace App\Enums;

enum ClientType: string
{
    use Labelled;

    public const LANG = 'client_type';

    case Company = 'company';
    case Individual = 'individual';

    public function tone(): string
    {
        return [][$this->value] ?? 'neutral';
    }
}
