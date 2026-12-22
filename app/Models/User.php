<?php

namespace App\Models;

use App\Concerns\Searchable;
use App\Enums\RoleSlug;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected array $searchable = ['name', 'email'];

    protected $fillable = ['name', 'email', 'password', 'role_id', 'department_id', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'author_id');
    }

    public function member(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Member::class);
    }

    public function assignedQuotes(): HasMany
    {
        return $this->hasMany(QuoteRequest::class, 'assigned_to');
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assignee_id');
    }

    public function hasRole(RoleSlug|string ...$slugs): bool
    {
        $current = $this->role?->slug;

        foreach ($slugs as $slug) {
            if ($current === ($slug instanceof RoleSlug ? $slug->value : $slug)) {
                return true;
            }
        }

        return false;
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(RoleSlug::SuperAdmin);
    }

    public function hasPermission(string $permission): bool
    {
        if (! $this->is_active || ! $this->role) {
            return false;
        }

        $granted = $this->role->permissions();
        if (in_array($permission, $granted, true)) {
            return true;
        }

        // « Gérer » (créer, modifier) inclut « consulter ».
        return str_ends_with($permission, '.view')
            && in_array(substr($permission, 0, -5).'.manage', $granted, true);
    }

    /** Rôle limité à « ses éléments » (projets dont il fait partie, tâches assignées, ses articles…). */
    public function isOwnScoped(): bool
    {
        return $this->role && in_array($this->role->slug, config('permissions.own_scoped', []), true);
    }

    public function isDepartmentScoped(): bool
    {
        return $this->role && in_array($this->role->slug, config('permissions.department_scoped'), true);
    }

    /** Accès au back-office : compte actif avec un rôle. */
    public function canAccessAdmin(): bool
    {
        return $this->is_active && $this->role !== null;
    }
}
