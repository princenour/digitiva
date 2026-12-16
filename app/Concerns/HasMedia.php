<?php

namespace App\Concerns;

use App\Models\Media;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/** Galerie polymorphique (table `mediables`) pour tout modèle. */
trait HasMedia
{
    public function gallery(): MorphToMany
    {
        return $this->morphToMany(Media::class, 'mediable')
            ->withPivot(['collection', 'sort_order'])
            ->wherePivot('collection', 'gallery')
            ->orderBy('mediables.sort_order')
            ->withTimestamps();
    }
}
