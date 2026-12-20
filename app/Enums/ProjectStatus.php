<?php

namespace App\Enums;

enum ProjectStatus: string
{
    use Labelled;

    public const LANG = 'project_status';

    case Planned = 'planned';
    case Active = 'active';
    case OnHold = 'on_hold';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function tone(): string
    {
        return ['planned' => 'info', 'active' => 'info', 'on_hold' => 'warning', 'completed' => 'success', 'cancelled' => 'danger'][$this->value] ?? 'neutral';
    }
}
