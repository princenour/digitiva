<?php

namespace App\Models;

use App\Concerns\ClearsPublicCache;
use App\Concerns\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Member extends Model
{
    use \App\Concerns\Translatable;
    use ClearsPublicCache, Searchable;

    protected array $searchable = ['full_name', 'job_title'];

    protected $fillable = [
        'department_id', 'user_id', 'full_name', 'job_title', 'bio', 'photo_media_id',
        'linkedin_url', 'github_url', 'website_url', 'is_public', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_public' => 'boolean'];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'photo_media_id');
    }

    public function scopePublic(Builder $q): Builder
    {
        return $q->where('is_public', true);
    }
}
