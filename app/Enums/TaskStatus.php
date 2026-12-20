<?php

namespace App\Enums;

enum TaskStatus: string
{
    use Labelled;

    public const LANG = 'task_status';

    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Review = 'review';
    case Done = 'done';

    public function tone(): string
    {
        return ['in_progress' => 'info', 'review' => 'warning', 'done' => 'success'][$this->value] ?? 'neutral';
    }
}
