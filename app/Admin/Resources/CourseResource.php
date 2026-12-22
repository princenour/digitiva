<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Enums\CourseLevel;
use App\Models\AcademyCourse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class CourseResource extends Resource
{
    public function model(): string { return AcademyCourse::class; }
    public function label(): string { return __('Formations'); }
    public function singular(): string { return __('formation'); }
    public function permission(): string { return 'courses.manage'; }

    public function columns(): array
    {
        return [
            ['label' => __('Titre'), 'value' => fn ($m) => $m->title],
            ['label' => __('Niveau'), 'value' => fn ($m) => $m->level->label(), 'badge' => true],
            ['label' => __('Début'), 'value' => fn ($m) => $m->starts_at?->format('d/m/Y')],
            ['label' => __('Places'), 'value' => fn ($m) => $m->takenSeats().' / '.$m->seats],
            ['label' => __('Inscriptions'), 'value' => fn ($m) => $m->is_open ? __('Ouvertes') : __('Fermées'), 'badge' => true, 'tone' => fn ($m) => $m->is_open ? 'success' : 'neutral'],
        ];
    }

    public function filters(): array
    {
        return [
            'level' => ['label' => __('Niveau'), 'options' => collect(CourseLevel::cases())->mapWithKeys(fn ($l) => [$l->value => $l->label()])->all(),
                'apply' => fn (Builder $q, $v) => $q->where('level', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        return $this->withEnglish([
            ['name' => 'title', 'label' => __('Titre'), 'type' => 'text', 'rules' => ['required', 'max:255']],
            ['name' => 'slug', 'label' => __('URL (slug)'), 'type' => 'text', 'help' => __('Laisser vide pour générer automatiquement.'),
                'rules' => ['nullable', 'alpha_dash', 'max:255', Rule::unique('academy_courses', 'slug')->ignore($m?->id)]],
            ['name' => 'cover_media_id', 'label' => __('Image'), 'type' => 'image', 'relation' => 'cover', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']],
            ['name' => 'summary', 'label' => __('Résumé'), 'type' => 'textarea', 'rows' => 2, 'rules' => ['nullable', 'max:500']],
            ['name' => 'description', 'label' => __('Description détaillée'), 'type' => 'textarea', 'rows' => 8, 'rules' => ['required']],
            ['name' => 'level', 'label' => __('Niveau'), 'type' => 'select',
                'options' => collect(CourseLevel::cases())->mapWithKeys(fn ($l) => [$l->value => $l->label()])->all(), 'rules' => ['required', Rule::enum(CourseLevel::class)]],
            ['name' => 'duration', 'label' => __('Durée'), 'type' => 'text', 'rules' => ['nullable', 'max:100']],
            ['name' => 'starts_at', 'label' => __('Date de début'), 'type' => 'date', 'rules' => ['nullable', 'date']],
            ['name' => 'seats', 'label' => __('Nombre de places'), 'type' => 'number', 'rules' => ['required', 'integer', 'min:0', 'max:10000']],
            ['name' => 'price_info', 'label' => __('Tarif'), 'type' => 'text', 'rules' => ['nullable', 'max:255']],
            ['name' => 'is_open', 'label' => __('Inscriptions ouvertes'), 'type' => 'checkbox', 'rules' => ['boolean']],
        ]);
    }
}
