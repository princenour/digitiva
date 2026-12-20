<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

/** Journal d'activité du back-office (qui a fait quoi, quand). Ne doit jamais bloquer l'action. */
class ActivityLogger
{
    public static function log(string $action, ?Model $subject = null, ?string $description = null, ?string $label = null): void
    {
        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id' => $subject?->getKey(),
                'subject_label' => $label ? mb_substr($label, 0, 255) : null,
                'description' => mb_substr($description ?? $action, 0, 255),
                'ip_address' => request()?->ip(),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
