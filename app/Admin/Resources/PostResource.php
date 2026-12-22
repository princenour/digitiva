<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Enums\CategoryType;
use App\Enums\PostStatus;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PostResource extends Resource
{
    public function model(): string { return Post::class; }
    public function label(): string { return __('Articles'); }
    public function singular(): string { return __('article'); }
    public function permission(): string { return 'posts.manage'; }
    public function with(): array { return ['author', 'category']; }
    public function detailView(): ?string { return 'admin.details.preview'; }

    public function isOwn(Model $m, User $u): bool
    {
        return (int) $m->author_id === $u->id;
    }

    /** « Ses éléments » : uniquement les articles dont il est l'auteur. */
    public function scope(Builder $q, User $u): Builder
    {
        return $u->isOwnScoped() ? $q->where('author_id', $u->id) : $q;
    }

    /** Seuls les utilisateurs ayant `posts.publish` peuvent passer un article en « Publié ». */
    private function allowedStatuses(?Model $m): array
    {
        $can = auth()->user()?->hasPermission('posts.publish');

        return collect(PostStatus::cases())
            ->filter(fn ($s) => $can || $s !== PostStatus::Published || $m?->status === PostStatus::Published)
            ->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all();
    }

    public function columns(): array
    {
        return [
            ['label' => __('Titre'), 'value' => fn ($m) => $m->title],
            ['label' => __('Catégorie'), 'value' => fn ($m) => $m->category?->name],
            ['label' => __('Auteur'), 'value' => fn ($m) => $m->author?->name],
            ['label' => __('Statut'), 'value' => fn ($m) => $m->status->label(), 'badge' => true, 'tone' => fn ($m) => $m->status->value === 'published' ? 'success' : 'neutral'],
            ['label' => __('Publié le'), 'value' => fn ($m) => $m->published_at?->format('d/m/Y')],
        ];
    }

    public function filters(): array
    {
        return [
            'status' => ['label' => __('Statut'), 'options' => collect(PostStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all(),
                'apply' => fn (Builder $q, $v) => $q->where('status', $v)],
            'category' => ['label' => __('Catégorie'), 'options' => Category::ofType(CategoryType::Post)->pluck('name', 'id')->all(),
                'apply' => fn (Builder $q, $v) => $q->where('category_id', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        return $this->withEnglish([
            ['name' => 'title', 'label' => __('Titre'), 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ['name' => 'slug', 'label' => __('URL (slug)'), 'type' => 'text', 'help' => __('Laisser vide pour générer automatiquement.'),
                'rules' => ['nullable', 'alpha_dash', 'max:255', Rule::unique('posts', 'slug')->ignore($m?->id)]],
            ['name' => 'category_id', 'label' => __('Catégorie'), 'type' => 'select', 'nullable' => true,
                'options' => Category::ofType(CategoryType::Post)->pluck('name', 'id')->all(), 'rules' => ['nullable', 'exists:categories,id']],
            ['name' => 'cover_media_id', 'label' => __('Image de couverture'), 'type' => 'image', 'relation' => 'cover', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096']],
            ['name' => 'excerpt', 'label' => __('Extrait'), 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'string', 'max:500']],
            ['name' => 'body', 'label' => __('Contenu'), 'type' => 'textarea', 'rows' => 14, 'rules' => ['required', 'string']],
            ['name' => 'status', 'label' => __('Statut'), 'type' => 'select', 'help' => auth()->user()?->hasPermission('posts.publish') ? null : __('La publication nécessite une validation : passez l\'article en « En relecture ».'),
                'options' => $this->allowedStatuses($m), 'rules' => ['required', Rule::in(array_keys($this->allowedStatuses($m)))]],
            ['name' => 'published_at', 'label' => __('Date de publication'), 'type' => 'datetime', 'help' => __('Une date future programme la publication.'), 'rules' => ['nullable', 'date']],
        ]);
    }

    public function prepare(array $data, ?Model $m, Request $r): array
    {
        if (($data['status'] ?? null) === PostStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        if (! $m) {
            $data['author_id'] = $r->user()->id;
        }

        return $data;
    }
}
