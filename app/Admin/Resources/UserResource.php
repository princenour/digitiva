<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Enums\RoleSlug;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserResource extends Resource
{
    public function model(): string { return User::class; }
    public function label(): string { return __('Utilisateurs'); }
    public function singular(): string { return __('utilisateur'); }
    public function permission(): string { return 'users.manage'; }
    public function with(): array { return ['role', 'department']; }

    /** Un administrateur ne voit ni ne modifie les super administrateurs. */
    public function scope(Builder $q, User $u): Builder
    {
        return $u->isSuperAdmin() ? $q : $q->where(fn ($w) => $w->whereNull('role_id')
            ->orWhereHas('role', fn ($r) => $r->where('slug', '!=', RoleSlug::SuperAdmin->value)));
    }

    public function canEdit(Model $m, User $u): bool { return $u->isSuperAdmin() || ! $m->isSuperAdmin(); }

    public function canDelete(Model $m, User $u): bool
    {
        return $m->id !== $u->id && $this->canEdit($m, $u);
    }

    public function columns(): array
    {
        return [
            ['label' => __('Nom'), 'value' => fn ($m) => $m->name],
            ['label' => __('E-mail'), 'value' => fn ($m) => $m->email],
            ['label' => __('Rôle'), 'value' => fn ($m) => $m->role?->name, 'badge' => true],
            ['label' => __('Département'), 'value' => fn ($m) => $m->department?->name],
            ['label' => __('Statut'), 'value' => fn ($m) => $m->is_active ? __('Actif') : __('Désactivé'), 'badge' => true, 'tone' => fn ($m) => $m->is_active ? 'success' : 'danger'],
            ['label' => __('Dernière connexion'), 'value' => fn ($m) => $m->last_login_at?->format('d/m/Y H:i') ?? '—'],
        ];
    }

    public function filters(): array
    {
        return [
            'role' => ['label' => __('Rôle'), 'options' => Role::orderBy('id')->pluck('name', 'id')->all(), 'apply' => fn (Builder $q, $v) => $q->where('role_id', $v)],
            'department' => ['label' => __('Département'), 'options' => Department::orderBy('sort_order')->pluck('name', 'id')->all(), 'apply' => fn (Builder $q, $v) => $q->where('department_id', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        $actor = auth()->user();
        $roles = Role::orderBy('id')->when(! $actor?->isSuperAdmin(), fn ($q) => $q->where('slug', '!=', RoleSlug::SuperAdmin->value))->pluck('name', 'id')->all();
        $deps = Department::orderBy('sort_order')->pluck('name', 'id')->all();

        return [
            ['name' => 'name', 'label' => __('Nom'), 'type' => 'text', 'rules' => ['required', 'max:255']],
            ['name' => 'email', 'label' => __('E-mail'), 'type' => 'email', 'rules' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($m?->id)]],
            ['name' => 'password', 'label' => $m ? __('Nouveau mot de passe') : __('Mot de passe'), 'type' => 'password',
                'help' => $m ? __('Laisser vide pour conserver l\'actuel.') : __('10 caractères minimum, majuscules, minuscules et chiffres.'),
                'rules' => [$m ? 'nullable' : 'required', Password::min(10)->letters()->mixedCase()->numbers()]],
            ['name' => 'role_id', 'label' => __('Rôle'), 'type' => 'select', 'options' => $roles, 'rules' => ['required', Rule::in(array_keys($roles))]],
            ['name' => 'department_id', 'label' => __('Département'), 'type' => 'select', 'nullable' => true, 'options' => $deps,
                'help' => __('Obligatoire pour un responsable de département.'), 'rules' => ['nullable', Rule::in(array_keys($deps))]],
            ['name' => 'is_active', 'label' => __('Compte actif'), 'type' => 'checkbox', 'rules' => ['boolean']],
        ];
    }

    public function prepare(array $data, ?Model $m, Request $r): array
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }
        // Un responsable de département doit être rattaché à un département.
        $role = Role::find($data['role_id'] ?? null);
        if ($role?->slug === RoleSlug::DepartmentManager->value && empty($data['department_id'])) {
            abort(422, __('Un responsable de département doit avoir un département.'));
        }
        // On ne se désactive pas soi-même.
        if ($m && $m->id === $r->user()->id) {
            $data['is_active'] = true;
            $data['role_id'] = $m->role_id;
        }

        return $data;
    }
}
