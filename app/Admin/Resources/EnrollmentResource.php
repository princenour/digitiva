<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Enums\EnrollmentStatus;
use App\Models\AcademyCourse;
use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/** Les inscriptions viennent du site public : on ne les crée pas à la main, on les traite. */
class EnrollmentResource extends Resource
{
    public function model(): string { return Enrollment::class; }
    public function label(): string { return __('Inscriptions'); }
    public function singular(): string { return __('inscription'); }
    public function permission(): string { return 'enrollments.manage'; }
    public function with(): array { return ['course']; }
    public function canCreate(): bool { return false; }

    public function columns(): array
    {
        return [
            ['label' => __('Nom'), 'value' => fn ($m) => $m->full_name],
            ['label' => __('E-mail'), 'value' => fn ($m) => $m->email],
            ['label' => __('Formation'), 'value' => fn ($m) => $m->course?->title],
            ['label' => __('Statut'), 'value' => fn ($m) => $m->status->label(), 'badge' => true, 'tone' => fn ($m) => ['pending' => 'warning', 'accepted' => 'success', 'waitlisted' => 'info', 'rejected' => 'danger'][$m->status->value] ?? 'neutral'],
            ['label' => __('Reçue le'), 'value' => fn ($m) => $m->created_at->format('d/m/Y')],
        ];
    }

    public function filters(): array
    {
        return [
            'status' => ['label' => __('Statut'), 'options' => collect(EnrollmentStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all(),
                'apply' => fn (Builder $q, $v) => $q->where('status', $v)],
            'course' => ['label' => __('Formation'), 'options' => AcademyCourse::orderBy('title')->pluck('title', 'id')->all(),
                'apply' => fn (Builder $q, $v) => $q->where('course_id', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        return [
            ['name' => 'full_name', 'label' => __('Nom complet'), 'type' => 'text', 'readonly' => true],
            ['name' => 'email', 'label' => __('E-mail'), 'type' => 'email', 'readonly' => true],
            ['name' => 'phone', 'label' => __('Téléphone'), 'type' => 'text', 'readonly' => true],
            ['name' => 'motivation', 'label' => __('Motivation'), 'type' => 'textarea', 'rows' => 4, 'readonly' => true],
            ['name' => 'status', 'label' => __('Statut'), 'type' => 'select',
                'options' => collect(EnrollmentStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all(), 'rules' => ['required', Rule::enum(EnrollmentStatus::class)]],
        ];
    }
}
