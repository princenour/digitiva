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

    /** Restreint à son département pour les rôles concernés (0 résultat si aucun département). */
    protected function departmentScope(Builder $q, User $u, string $column = 'department_id'): Builder
    {
        if (! $u->isDepartmentScoped()) {
            return $q;
        }

        return $u->department_id ? $q->where($q->getModel()->qualifyColumn($column), $u->department_id) : $q->whereRaw('1 = 0');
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
            'image' => $model->{$field['relation'] ?? ''}?->url ?? '',
            default => $v instanceof \DateTimeInterface ? $v->format('d/m/Y H:i') : (is_object($v) && isset($v->value) ? (string) $v->value : (string) $v),
        };
    }
}
