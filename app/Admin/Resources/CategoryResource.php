<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Enums\CategoryType;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryResource extends Resource
{
    public function model(): string { return Category::class; }
    public function label(): string { return __('Catégories'); }
    public function singular(): string { return __('catégorie'); }
    public function permission(): string { return 'categories.manage'; }
    public function sort(): array { return ['name', 'asc']; }

    public function columns(): array
    {
        return [
            ['label' => __('Nom'), 'value' => fn ($m) => $m->name],
            ['label' => __('Type'), 'value' => fn ($m) => $m->type->label(), 'badge' => true],
            ['label' => __('Slug'), 'value' => fn ($m) => $m->slug],
        ];
    }

    public function filters(): array
    {
        return ['type' => ['label' => __('Type'), 'options' => collect(CategoryType::cases())->mapWithKeys(fn ($t) => [$t->value => $t->label()])->all(),
            'apply' => fn (Builder $q, $v) => $q->where('type', $v)]];
    }

    public function fields(?Model $m): array
    {
        $type = request()->input('type', $m?->type?->value);

        return $this->withEnglish([
            ['name' => 'name', 'label' => __('Nom'), 'type' => 'text', 'rules' => ['required', 'max:120']],
            ['name' => 'type', 'label' => __('Type'), 'type' => 'select',
                'options' => collect(CategoryType::cases())->mapWithKeys(fn ($t) => [$t->value => $t->label()])->all(), 'rules' => ['required', Rule::enum(CategoryType::class)]],
            ['name' => 'slug', 'label' => __('URL (slug)'), 'type' => 'text', 'help' => __('Laisser vide pour générer automatiquement.'),
                'rules' => ['nullable', 'alpha_dash', 'max:120', Rule::unique('categories', 'slug')->where('type', $type)->ignore($m?->id)]],
        ]);
    }

    public function canDelete(Model $m, \App\Models\User $u): bool
    {
        return ! ($m->posts()->exists() || $m->services()->exists() || $m->projects()->exists());
    }
}
