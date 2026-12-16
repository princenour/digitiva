<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Recherche insensible à la casse, identique sur MySQL et PostgreSQL
 * (LOWER(col) LIKE ?) — évite ILIKE, propre à PostgreSQL.
 * Le modèle déclare : protected array $searchable = ['title', 'summary'];
 */
trait Searchable
{
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower($term)).'%';

        return $query->where(function (Builder $q) use ($like) {
            foreach ($this->searchable as $column) {
                $q->orWhereRaw('LOWER('.$q->getGrammar()->wrap($this->qualifyColumn($column)).') LIKE ?', [$like]);
            }
        });
    }
}
