<?php

namespace App\Enums;

enum CategoryType: string
{
    case Post = 'post';
    case Service = 'service';
    case Project = 'project';

    public function label(): string
    {
        return __('enums.category_type.'.$this->value);
    }
}
