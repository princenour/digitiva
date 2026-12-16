<?php

namespace App\Concerns;

use Illuminate\Support\Str;

/**
 * Génère un slug unique à partir de $slugSource lors de la création
 * (ou si le slug est vidé). Compatible MySQL et PostgreSQL.
 */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            $source = $model->slugSource ?? 'title';

            if (blank($model->slug) && filled($model->{$source})) {
                $model->slug = static::uniqueSlug($model->{$source}, $model->getKey());
            }
        });
    }

    protected static function uniqueSlug(string $value, mixed $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'item';
        $slug = $base;
        $i = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
