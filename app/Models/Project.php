<?php

namespace App\Models;

use App\Concerns\ClearsPublicCache;
use App\Concerns\HasMedia;
use App\Concerns\HasSlug;
use App\Concerns\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    use \App\Concerns\Translatable;
    use ClearsPublicCache, HasMedia, HasSlug, Searchable;

    protected array $searchable = ['title', 'summary', 'technologies'];

    protected $fillable = [
        'service_id', 'category_id', 'cover_media_id', 'title', 'slug', 'client_name',
        'show_client', 'summary', 'description', 'technologies', 'project_url',
        'is_featured', 'published_at',
    ];

    protected function casts(): array
    {
        return ['show_client' => 'boolean', 'is_featured' => 'boolean', 'published_at' => 'datetime'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /** @return list<string> */
    public function technologyList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->technologies))));
    }
}
