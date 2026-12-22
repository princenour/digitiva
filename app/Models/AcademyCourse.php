<?php

namespace App\Models;

use App\Concerns\ClearsPublicCache;
use App\Concerns\HasSlug;
use App\Concerns\Searchable;
use App\Enums\CourseLevel;
use App\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademyCourse extends Model
{
    use \App\Concerns\Translatable;
    use ClearsPublicCache, HasSlug, Searchable;

    protected $table = 'academy_courses';

    protected array $searchable = ['title', 'summary'];

    protected $fillable = [
        'cover_media_id', 'title', 'slug', 'summary', 'description', 'level',
        'duration', 'starts_at', 'seats', 'price_info', 'is_open',
    ];

    protected function casts(): array
    {
        return ['level' => CourseLevel::class, 'starts_at' => 'date', 'is_open' => 'boolean'];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'course_id');
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function scopeOpen(Builder $q): Builder
    {
        return $q->where('is_open', true);
    }

    public function takenSeats(): int
    {
        return $this->enrollments()->whereIn('status', EnrollmentStatus::occupying())->count();
    }

    public function remainingSeats(): int
    {
        return max(0, $this->seats - $this->takenSeats());
    }

    public function acceptsEnrollments(): bool
    {
        return $this->is_open && $this->remainingSeats() > 0;
    }
}
