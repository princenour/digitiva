<?php

namespace App\Enums;

enum ClientStatus: string
{
    use Labelled;

    public const LANG = 'client_status';

    case Prospect = 'prospect';
    case Active = 'active';
    case Inactive = 'inactive';

    public function tone(): string
    {
        return ['prospect' => 'info', 'active' => 'success'][$this->value] ?? 'neutral';
    }
}
