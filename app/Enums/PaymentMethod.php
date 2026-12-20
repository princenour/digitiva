<?php

namespace App\Enums;

enum PaymentMethod: string
{
    use Labelled;

    public const LANG = 'payment_method';

    case Cash = 'cash';
    case BankTransfer = 'bank_transfer';
    case MobileMoney = 'mobile_money';
    case Cheque = 'cheque';
    case Other = 'other';

    public function tone(): string
    {
        return [][$this->value] ?? 'neutral';
    }
}
