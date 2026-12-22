<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TestimonialResource extends Resource
{
    public function model(): string { return Testimonial::class; }
    public function label(): string { return __('Témoignages'); }
    public function singular(): string { return __('témoignage'); }
    public function permission(): string { return 'testimonials.manage'; }
    public function sort(): array { return ['sort_order', 'asc']; }

    public function columns(): array
    {
        return [
            ['label' => __('Auteur'), 'value' => fn ($m) => $m->author_name],
            ['label' => __('Fonction'), 'value' => fn ($m) => $m->author_role],
            ['label' => __('Témoignage'), 'value' => fn ($m) => $m->quote],
            ['label' => __('Statut'), 'value' => fn ($m) => $m->is_published ? __('Publié') : __('Masqué'), 'badge' => true, 'tone' => fn ($m) => $m->is_published ? 'success' : 'neutral'],
        ];
    }

    public function fields(?Model $m): array
    {
        return $this->withEnglish([
            ['name' => 'author_name', 'label' => __('Auteur'), 'type' => 'text', 'rules' => ['required', 'max:150']],
            ['name' => 'author_role', 'label' => __('Fonction / organisation'), 'type' => 'text', 'rules' => ['nullable', 'max:150']],
            ['name' => 'quote', 'label' => __('Témoignage'), 'type' => 'textarea', 'rows' => 4, 'rules' => ['required', 'max:1000']],
            ['name' => 'sort_order', 'label' => __('Ordre d\'affichage'), 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:65000']],
            ['name' => 'is_published', 'label' => __('Publier (avec l\'accord de l\'auteur)'), 'type' => 'checkbox', 'rules' => ['boolean']],
        ]);
    }

    public function prepare(array $data, ?Model $m, Request $r): array
    {
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
