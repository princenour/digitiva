<?php

namespace App\Models;

use App\Concerns\Searchable;
use App\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use Searchable;

    protected array $searchable = ['full_name', 'email'];

    protected $fillable = ['course_id', 'full_name', 'email', 'phone', 'motivation', 'status'];

    protected function casts(): array
    {
        return ['status' => EnrollmentStatus::class];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(AcademyCourse::class, 'course_id');
    }
}
