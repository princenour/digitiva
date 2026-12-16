<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'slug'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function permissions(): array
    {
        $all = config('permissions.all');
        $granted = config('permissions.roles.'.$this->slug, []);

        return in_array('*', $granted, true) ? $all : $granted;
    }
}
