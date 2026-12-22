<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ProjectResource extends Resource
{
    public function model(): string { return Project::class; }
    public function label(): string { return __('Réalisations'); }
    public function singular(): string { return __('réalisation'); }
    public function detailView(): ?string { return 'admin.details.preview'; }
    public function permission(): string { return 'projects.manage'; }
    public function with(): array { return ['service', 'category']; }

    public function scope(Builder $q, User $u): Builder { return $this->viaService($q, $u); }

    public function columns(): array
    {
        return [
            ['label' => __('Titre'), 'value' => fn ($m) => $m->title],
            ['label' => __('Service'), 'value' => fn ($m) => $m->service?->title],
            ['label' => __('Catégorie'), 'value' => fn ($m) => $m->category?->name],
            ['label' => __('À la une'), 'value' => fn ($m) => $m->is_featured ? __('Oui') : '—'],
            ['label' => __('Publié le'), 'value' => fn ($m) => $m->published_at?->format('d/m/Y') ?? __('Brouillon')],
        ];
    }

    public function filters(): array
    {
        return [
            'category' => ['label' => __('Catégorie'), 'options' => Category::ofType(CategoryType::Project)->pluck('name', 'id')->all(),
                'apply' => fn (Builder $q, $v) => $q->where('category_id', $v)],
            'service' => ['label' => __('Service'), 'options' => Service::orderBy('title')->pluck('title', 'id')->all(),
                'apply' => fn (Builder $q, $v) => $q->where('service_id', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        $user = auth()->user();
        $services = $this->viaServiceOptions($user);

        return $this->withEnglish([
            ['name' => 'title', 'label' => __('Titre'), 'type' => 'text', 'rules' => ['required', 'max:255']],
            ['name' => 'slug', 'label' => __('URL (slug)'), 'type' => 'text', 'help' => __('Laisser vide pour générer automatiquement.'),
                'rules' => ['nullable', 'alpha_dash', 'max:255', Rule::unique('projects', 'slug')->ignore($m?->id)]],
            ['name' => 'service_id', 'label' => __('Service'), 'type' => 'select', 'nullable' => true, 'options' => $services, 'rules' => ['nullable', Rule::in(array_keys($services))]],
            ['name' => 'category_id', 'label' => __('Catégorie'), 'type' => 'select', 'nullable' => true,
                'options' => Category::ofType(CategoryType::Project)->pluck('name', 'id')->all(), 'rules' => ['nullable', 'exists:categories,id']],
            ['name' => 'cover_media_id', 'label' => __('Image / capture d\'écran'), 'type' => 'image', 'relation' => 'cover', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096']],
            ['name' => 'summary', 'label' => __('Résumé'), 'type' => 'textarea', 'rows' => 3, 'rules' => ['required', 'max:1000']],
            ['name' => 'description', 'label' => __('Description'), 'type' => 'textarea', 'rows' => 8, 'rules' => ['nullable', 'string']],
            ['name' => 'technologies', 'label' => __('Technologies'), 'type' => 'text', 'help' => __('Séparées par des virgules.'), 'rules' => ['nullable', 'max:255']],
            ['name' => 'client_name', 'label' => __('Client'), 'type' => 'text', 'rules' => ['nullable', 'max:255']],
            ['name' => 'show_client', 'label' => __('Afficher le nom du client (autorisation obtenue)'), 'type' => 'checkbox', 'rules' => ['boolean']],
            ['name' => 'project_url', 'label' => __('Lien du projet'), 'type' => 'url', 'rules' => ['nullable', 'url', 'max:255']],
            ['name' => 'is_featured', 'label' => __('Mettre à la une'), 'type' => 'checkbox', 'rules' => ['boolean']],
            ['name' => 'published_at', 'label' => __('Date de publication'), 'type' => 'datetime', 'help' => __('Vide = brouillon.'), 'rules' => ['nullable', 'date']],
        ]);
    }

    private function viaServiceOptions(?User $u): array
    {
        $q = Service::orderBy('title');
        if ($u?->isDepartmentScoped()) {
            $q->where('department_id', $u->department_id);
        }

        return $q->pluck('title', 'id')->all();
    }
}
