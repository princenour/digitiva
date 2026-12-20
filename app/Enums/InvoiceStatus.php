<?php

namespace App\Enums;

enum InvoiceStatus: string
{
    use Labelled;

    public const LANG = 'invoice_status';

    case Draft = 'draft';
    case Sent = 'sent';
    case Paid = 'paid';
    case Cancelled = 'cancelled';

    public function tone(): string
    {
        return ['sent' => 'info', 'paid' => 'success', 'cancelled' => 'danger'][$this->value] ?? 'neutral';
    }
}
