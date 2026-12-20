<?php

namespace App\Enums;

enum DocumentCategory: string
{
    use Labelled;

    public const LANG = 'document_category';

    case Contract = 'contract';
    case Proposal = 'proposal';
    case Invoice = 'invoice';
    case Report = 'report';
    case Other = 'other';

    public function tone(): string
    {
        return [][$this->value] ?? 'neutral';
    }
}
