<?php

namespace App\Enums;

enum Priority: string
{
    use Labelled;

    public const LANG = 'priority';

    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Urgent = 'urgent';

    public function tone(): string
    {
        return ['high' => 'warning', 'urgent' => 'danger'][$this->value] ?? 'neutral';
    }
}
