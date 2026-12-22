<?php

namespace App\Models;

use App\Concerns\ClearsPublicCache;
use App\Concerns\HasMedia;
use App\Concerns\HasSlug;
use App\Concerns\Searchable;
use App\Enums\PostStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use \App\Concerns\Translatable;
    use ClearsPublicCache, HasMedia, HasSlug, Searchable;

    protected array $searchable = ['title', 'excerpt', 'body'];

    protected $fillable = [
        'author_id', 'category_id', 'cover_media_id', 'title', 'slug',
        'excerpt', 'body', 'status', 'published_at',
    ];

    protected function casts(): array
    {
        return ['status' => PostStatus::class, 'published_at' => 'datetime'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    /** Publié ET date atteinte : un article programmé reste invisible. */
    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', PostStatus::Published->value)
            ->where('published_at', '<=', now());
    }

    public function related(int $limit = 3)
    {
        return static::published()
            ->whereKeyNot($this->getKey())
            ->when($this->category_id, fn ($q) => $q->where('category_id', $this->category_id))
            ->latest('published_at')->limit($limit)->get();
    }
}
