<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class DepartmentResource extends Resource
{
    public function model(): string { return Department::class; }
    public function label(): string { return __('Départements'); }
    public function singular(): string { return __('département'); }
    public function permission(): string { return 'departments.manage'; }
    public function sort(): array { return ['sort_order', 'asc']; }

    public function columns(): array
    {
        return [
            ['label' => __('Nom'), 'value' => fn ($m) => $m->name],
            ['label' => __('Utilisateurs'), 'value' => fn ($m) => $m->users()->count()],
            ['label' => __('Membres'), 'value' => fn ($m) => $m->members()->count()],
            ['label' => __('Ordre'), 'value' => fn ($m) => $m->sort_order],
        ];
    }

    public function fields(?Model $m): array
    {
        return $this->withEnglish([
            ['name' => 'name', 'label' => __('Nom'), 'type' => 'text', 'rules' => ['required', 'max:150']],
            ['name' => 'slug', 'label' => __('URL (slug)'), 'type' => 'text', 'help' => __('Laisser vide pour générer automatiquement.'),
                'rules' => ['nullable', 'alpha_dash', 'max:150', Rule::unique('departments', 'slug')->ignore($m?->id)]],
            ['name' => 'description', 'label' => __('Description'), 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'max:2000']],
            ['name' => 'sort_order', 'label' => __('Ordre d\'affichage'), 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:65000']],
        ]);
    }

    public function prepare(array $data, ?Model $m, \Illuminate\Http\Request $r): array
    {
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
