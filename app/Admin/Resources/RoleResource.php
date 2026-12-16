<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Role;
use Illuminate\Database\Eloquent\Model;

/** Les rôles sont fixes (permissions dans config/permissions.php) : consultation uniquement. */
class RoleResource extends Resource
{
    public function model(): string { return Role::class; }
    public function label(): string { return __('Rôles et permissions'); }
    public function singular(): string { return __('rôle'); }
    public function permission(): string { return 'roles.manage'; }
    public function canCreate(): bool { return false; }
    public function canEdit(Model $m, \App\Models\User $u): bool { return false; }
    public function sort(): array { return ['id', 'asc']; }

    public function columns(): array
    {
        return [
            ['label' => __('Rôle'), 'value' => fn ($m) => $m->name],
            ['label' => __('Utilisateurs'), 'value' => fn ($m) => $m->users()->count()],
            ['label' => __('Droits associés'), 'value' => fn ($m) => collect($m->permissions())->map(fn ($p) => __('permissions.'.$p))->implode(', ')],
        ];
    }

    public function fields(?Model $m): array
    {
        return [['name' => 'name', 'label' => __('Rôle'), 'type' => 'text', 'readonly' => true]];
    }
}
