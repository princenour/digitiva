<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\Department;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceResource extends Resource
{
    public function model(): string { return Service::class; }
    public function label(): string { return __('Services'); }
    public function singular(): string { return __('service'); }
    public function permission(): string { return 'services.manage'; }
    public function with(): array { return ['department', 'category']; }
    public function sort(): array { return ['sort_order', 'asc']; }

    public function scope(Builder $q, User $u): Builder { return $this->departmentScope($q, $u); }

    public function columns(): array
    {
        return [
            ['label' => __('Titre'), 'value' => fn ($m) => $m->title],
            ['label' => __('Département'), 'value' => fn ($m) => $m->department?->name],
            ['label' => __('Tarif'), 'value' => fn ($m) => $m->price_info],
            ['label' => __('Statut'), 'value' => fn ($m) => $m->is_published ? __('Publié') : __('Masqué'), 'badge' => true, 'tone' => fn ($m) => $m->is_published ? 'success' : 'neutral'],
        ];
    }

    public function filters(): array
    {
        return [
            'department' => ['label' => __('Département'), 'options' => Department::orderBy('sort_order')->pluck('name', 'id')->all(),
                'apply' => fn (Builder $q, $v) => $q->where('department_id', $v)],
            'published' => ['label' => __('Statut'), 'options' => ['1' => __('Publié'), '0' => __('Masqué')],
                'apply' => fn (Builder $q, $v) => $q->where('is_published', $v === '1')],
        ];
    }

    public function fields(?Model $m): array
    {
        $user = auth()->user();
        $deps = Department::orderBy('sort_order')->pluck('name', 'id')->all();
        if ($user?->isDepartmentScoped()) {
            $deps = array_intersect_key($deps, [$user->department_id => 1]);
        }

        return $this->withEnglish([
            ['name' => 'title', 'label' => __('Titre'), 'type' => 'text', 'rules' => ['required', 'max:255']],
            ['name' => 'slug', 'label' => __('URL (slug)'), 'type' => 'text', 'help' => __('Laisser vide pour générer automatiquement.'),
                'rules' => ['nullable', 'alpha_dash', 'max:255', Rule::unique('services', 'slug')->ignore($m?->id)]],
            ['name' => 'department_id', 'label' => __('Département responsable'), 'type' => 'select', 'nullable' => ! $user?->isDepartmentScoped(),
                'options' => $deps, 'rules' => [$user?->isDepartmentScoped() ? 'required' : 'nullable', Rule::in(array_keys($deps))]],
            ['name' => 'category_id', 'label' => __('Catégorie'), 'type' => 'select', 'nullable' => true,
                'options' => Category::ofType(CategoryType::Service)->pluck('name', 'id')->all(), 'rules' => ['nullable', 'exists:categories,id']],
            ['name' => 'cover_media_id', 'label' => __('Image / illustration'), 'type' => 'image', 'relation' => 'cover', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096']],
            ['name' => 'icon', 'label' => __('Icône (nom)'), 'type' => 'text', 'help' => __('Ex. code, palette, megaphone, chart, shield, server.'), 'rules' => ['nullable', 'alpha_dash', 'max:50']],
            ['name' => 'summary', 'label' => __('Résumé'), 'type' => 'textarea', 'rows' => 2, 'rules' => ['required', 'max:500']],
            ['name' => 'description', 'label' => __('Description détaillée'), 'type' => 'textarea', 'rows' => 8, 'rules' => ['nullable', 'string']],
            ['name' => 'features', 'label' => __('Fonctionnalités'), 'type' => 'textarea', 'rows' => 6, 'help' => __('Une par ligne.'), 'rules' => ['nullable', 'string', 'max:3000']],
            ['name' => 'price_info', 'label' => __('Indication tarifaire'), 'type' => 'text', 'rules' => ['nullable', 'max:255']],
            ['name' => 'sort_order', 'label' => __('Ordre d\'affichage'), 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:65000']],
            ['name' => 'is_published', 'label' => __('Publier sur le site'), 'type' => 'checkbox', 'rules' => ['boolean']],
        ]);
    }

    public function prepare(array $data, ?Model $m, Request $r): array
    {
        $data['sort_order'] = $data['sort_order'] ?? 0;
        if ($r->user()->isDepartmentScoped()) {
            $data['department_id'] = $r->user()->department_id; // jamais celui du formulaire
        }

        return $data;
    }
}
