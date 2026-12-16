<?php

namespace App\Enums;

enum QuoteStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Quoted = 'quoted';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Closed = 'closed';

    public function label(): string
    {
        return __('enums.quote_status.'.$this->value);
    }
}
