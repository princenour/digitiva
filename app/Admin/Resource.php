<?php

namespace App\Admin;

use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Définition déclarative d'un module CRUD du back-office.
 * Le ResourceController générique s'appuie sur ces méthodes : droits, liste,
 * recherche, filtres, validation, enregistrement.
 */
abstract class Resource
{
    public function __construct(public readonly string $key) {}

    /** @return class-string<Model> */
    abstract public function model(): string;

    abstract public function label(): string;      // pluriel : « Articles »

    abstract public function singular(): string;   // « article »

    abstract public function permission(): string;

    /** Droit de consulter le module (« gérer » l'inclut : voir User::hasPermission). */
    public function viewPermission(): string
    {
        return $this->derivePermission('view');
    }

    /** Droit de supprimer. */
    public function deletePermission(): string
    {
        return $this->derivePermission('delete');
    }

    /** Droit de modifier uniquement ses propres éléments (voir isOwn). */
    public function updateOwnPermission(): string
    {
        return $this->derivePermission('update_own');
    }

    private function derivePermission(string $action): string
    {
        $permission = $this->permission();

        return str_ends_with($permission, '.manage') ? substr($permission, 0, -7).'.'.$action : $permission;
    }

    /** L'élément appartient-il à l'utilisateur ? (tâche assignée, article dont il est l'auteur…) */
    public function isOwn(Model $model, User $user): bool
    {
        return false;
    }

    /** Peut créer : permission du rôle + règle du module. */
    public function mayCreate(User $user): bool
    {
        return $user->hasPermission($this->permission()) && $this->canCreate();
    }

    /** Peut modifier cet élément : « gérer », ou « modifier ses éléments » si l'élément est le sien. */
    public function mayEdit(Model $model, User $user): bool
    {
        $allowed = $user->hasPermission($this->permission())
            || ($user->hasPermission($this->updateOwnPermission()) && $this->isOwn($model, $user));

        return $allowed && $this->canEdit($model, $user);
    }

    /** Peut supprimer cet élément. */
    public function mayDelete(Model $model, User $user): bool
    {
        return $user->hasPermission($this->deletePermission()) && $this->canDelete($model, $user);
    }

    /** @return list<array{label:string, value:Closure, badge?:bool}> */
    abstract public function columns(): array;

    /** @return list<array<string,mixed>> champs du formulaire */
    abstract public function fields(?Model $model): array;

    public function with(): array
    {
        return [];
    }

    /** @return array<string, array{label:string, options:array, apply:Closure}> */
    public function filters(): array
    {
        return [];
    }

    /** Restreint les enregistrements visibles (ex. département du responsable). */
    public function scope(Builder $query, User $user): Builder
    {
        return $query;
    }

    public function canCreate(): bool
    {
        return true;
    }

    public function canEdit(Model $model, User $user): bool
    {
        return true;
    }

    public function canDelete(Model $model, User $user): bool
    {
        return $this->canEdit($model, $user);
    }

    /** Les modifications de ce module alimentent le journal d'activité. */
    public function logsActivity(): bool
    {
        return true;
    }

    /** Vue Blade complémentaire affichée sous la fiche (relations, historique…). */
    public function detailView(): ?string
    {
        return null;
    }

    /** Appelé à l'ouverture d'une fiche (ex. marquer une demande comme lue). */
    public function onShow(Model $model, User $user): void {}

    /** Appelé après création / modification (effets de bord métier). */
    public function afterSave(Model $model, bool $created, Request $request): void {}

    /** Libellé lisible d'un enregistrement (journal, recherche). */
    public function titleOf(Model $model): string
    {
        $first = $this->columns()[0]['value'] ?? null;

        return $first ? (string) $first($model) : '#'.$model->getKey();
    }

    public function sort(): array
    {
        return ['id', 'desc'];
    }

    /** Ajuste les données validées avant enregistrement. */
    public function prepare(array $data, ?Model $model, Request $request): array
    {
        return $data;
    }

    public function rules(?Model $model): array
    {
        $rules = [];
        foreach ($this->fields($model) as $field) {
            if (! empty($field['rules'])) {
                $rules[$field['name']] = $field['rules'];
            }
        }

        return $rules;
    }

    /**
     * Ajoute, juste après chaque champ traduisible (config/translatable.php), son équivalent anglais « _en ».
     * Les champs anglais sont facultatifs : vides, le site public affiche le texte d'origine (français).
     *
     * @param  list<array<string,mixed>>  $fields
     * @return list<array<string,mixed>>
     */
    protected function withEnglish(array $fields): array
    {
        $translatable = config('translatable.fields.'.$this->model(), []);
        $out = [];
        $first = true;

        foreach ($fields as $field) {
            $out[] = $field;
            if (! in_array($field['name'], $translatable, true)) {
                continue;
            }
            foreach (config('translatable.locales', []) as $locale) {
                $rules = array_values(array_filter(
                    (array) ($field['rules'] ?? []),
                    fn ($r) => is_string($r) && ! in_array($r, ['required', 'nullable'], true)
                ));
                $copy = array_merge($field, [
                    'name' => $field['name'].'_'.$locale,
                    'label' => $field['label'].' ('.strtoupper($locale).')',
                    'rules' => ['nullable', ...$rules],
                ]);
                $help = trim(($field['help'] ?? '').($first ? ' '.__('Version anglaise : vide = le texte français est affiché.') : ''));
                if ($help !== '') {
                    $copy['help'] = $help;
                } else {
                    unset($copy['help']);
                }
                $out[] = $copy;
                $first = false;
            }
        }

        return $out;
    }

    /** Restreint à son département pour les rôles concernés (0 résultat si aucun département). */
    protected function departmentScope(Builder $q, User $u, string $column = 'department_id'): Builder
    {
        if (! $u->isDepartmentScoped()) {
            return $q;
        }

        return $u->department_id ? $q->where($q->getModel()->qualifyColumn($column), $u->department_id) : $q->whereRaw('1 = 0');
    }

    /**
     * Condition « projets de l'utilisateur » (responsable ou membre de l'équipe),
     * à passer à where() / whereHas() sur AgencyProject.
     */
    protected function ownProjects(User $u): Closure
    {
        return fn ($q) => $q->where('manager_id', $u->id)
            ->orWhereHas('members', fn ($m) => $m->where('users.id', $u->id));
    }

    protected function viaService(Builder $q, User $u): Builder
    {
        if (! $u->isDepartmentScoped()) {
            return $q;
        }

        return $u->department_id
            ? $q->whereHas('service', fn ($s) => $s->where('department_id', $u->department_id))
            : $q->whereRaw('1 = 0');
    }

    /** Valeur affichable d'un champ (page « Consulter »). */
    public function display(Model $model, array $field): string
    {
        $v = $model->{$field['name']} ?? null;

        return match ($field['type']) {
            'checkbox' => $v ? __('Oui') : __('Non'),
            'select' => (string) ($field['options'][is_object($v) && isset($v->value) ? $v->value : $v] ?? ''),
            'password' => '••••••••',
            'date' => $v?->format('d/m/Y') ?? '',
            'file' => (string) ($model->original_name ?? ''),
            'checkboxes' => $model->{$field['name']}->pluck('name')->implode(', '),
            'image' => $model->{$field['relation'] ?? ''}?->url ?? '',
            default => $v instanceof \DateTimeInterface ? $v->format('d/m/Y H:i') : (is_object($v) && isset($v->value) ? (string) $v->value : (string) $v),
        };
    }
}
