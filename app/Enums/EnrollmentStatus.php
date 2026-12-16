<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Waitlisted = 'waitlisted';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return __('enums.enrollment_status.'.$this->value);
    }

    /** Statuts qui occupent une place dans la formation. */
    public static function occupying(): array
    {
        return [self::Pending->value, self::Accepted->value];
    }
}
