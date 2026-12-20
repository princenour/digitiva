<?php

namespace App\Enums;

enum ExpenseCategory: string
{
    use Labelled;

    public const LANG = 'expense_category';

    case Software = 'software';
    case Hardware = 'hardware';
    case Marketing = 'marketing';
    case Transport = 'transport';
    case Training = 'training';
    case Services = 'services';
    case Other = 'other';

    public function tone(): string
    {
        return [][$this->value] ?? 'neutral';
    }
}
