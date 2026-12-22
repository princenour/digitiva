<?php

namespace App\Models;

use App\Concerns\ClearsPublicCache;
use App\Concerns\HasSlug;
use App\Concerns\Searchable;
use App\Enums\CategoryType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use \App\Concerns\Translatable;
    use ClearsPublicCache, HasSlug, Searchable;

    protected string $slugSource = 'name';

    protected array $searchable = ['name'];

    protected $fillable = ['name', 'slug', 'type'];

    protected function casts(): array
    {
        return ['type' => CategoryType::class];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function scopeOfType(Builder $q, CategoryType $type): Builder
    {
        return $q->where('type', $type->value);
    }

    // Le slug n'est unique que par type : route binding géré dans les contrôleurs.
    protected static function uniqueSlug(string $value, mixed $ignoreId = null): string
    {
        return \Illuminate\Support\Str::slug($value) ?: 'item';
    }
}
