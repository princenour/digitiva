<?php

namespace App\Models;

use App\Concerns\ClearsPublicCache;
use App\Concerns\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use \App\Concerns\Translatable;
    use ClearsPublicCache, Searchable;

    protected array $searchable = ['author_name', 'quote'];

    protected $fillable = ['author_name', 'author_role', 'quote', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true);
    }
}
