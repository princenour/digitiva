<?php

namespace App\Policies;

use App\Admin\Resource;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Policy commune aux modules du back-office : permission du rôle (consulter / gérer / supprimer / ses éléments) + périmètre (département, ses éléments)
 * + règles propres au module (Resource::canEdit / canDelete). Une sous-classe par modèle
 * (découverte automatique de Laravel) ne fait que nommer son module.
 */
abstract class ResourcePolicy
{
    /** Clé du module dans config/admin.php */
    protected string $resource;

    protected function module(): Resource
    {
        return app('admin.resources')->get($this->resource);
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermission($this->module()->viewPermission());
    }

    public function view(User $user, Model $model): bool
    {
        return $this->viewAny($user)
            && $this->module()->scope($model::query()->whereKey($model->getKey()), $user)->exists();
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user) && $this->module()->mayCreate($user);
    }

    public function update(User $user, Model $model): bool
    {
        return $this->view($user, $model) && $this->module()->mayEdit($model, $user);
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->view($user, $model) && $this->module()->mayDelete($model, $user);
    }
}
