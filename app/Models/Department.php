<?php

namespace App\Models;

use App\Concerns\ClearsPublicCache;
use App\Concerns\HasSlug;
use App\Concerns\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use \App\Concerns\Translatable;
    use ClearsPublicCache, HasSlug, Searchable;

    protected array $searchable = ['name'];

    protected string $slugSource = 'name';

    protected $fillable = ['name', 'slug', 'description', 'sort_order'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
