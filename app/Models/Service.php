<?php

namespace App\Models;

use App\Concerns\ClearsPublicCache;
use App\Concerns\HasMedia;
use App\Concerns\HasSlug;
use App\Concerns\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use \App\Concerns\Translatable;
    use ClearsPublicCache, HasMedia, HasSlug, Searchable;

    protected array $searchable = ['title', 'summary'];

    protected $fillable = [
        'department_id', 'category_id', 'cover_media_id', 'title', 'slug', 'icon',
        'summary', 'description', 'features', 'price_info', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function quoteRequests(): HasMany
    {
        return $this->hasMany(QuoteRequest::class);
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true);
    }

    /** @return list<string> */
    public function featureList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->features))));
    }
}
