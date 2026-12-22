<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Client;
use App\Support\Money;
use App\Models\AgencyProject;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AgencyProjectResource extends Resource
{
    public function model(): string { return AgencyProject::class; }
    public function label(): string { return __('Projets internes'); }
    public function singular(): string { return __('projet'); }
    public function permission(): string { return 'agency_projects.manage'; }
    public function with(): array { return ['client', 'manager']; }
    public function detailView(): ?string { return 'admin.details.project'; }
    public function scope(Builder $q, User $u): Builder
    {
        return $u->isOwnScoped() ? $q->where($this->ownProjects($u)) : $this->departmentScope($q, $u);
    }

    public function columns(): array
    {
        return [
            ['label' => __('Projet'), 'value' => fn ($m) => $m->title],
            ['label' => __('Client'), 'value' => fn ($m) => $m->client?->displayName()],
            ['label' => __('Responsable'), 'value' => fn ($m) => $m->manager?->name],
            ['label' => __('Statut'), 'value' => fn ($m) => $m->status->label(), 'badge' => true, 'tone' => fn ($m) => $m->status->tone()],
            ['label' => __('Priorité'), 'value' => fn ($m) => $m->priority->label(), 'badge' => true, 'tone' => fn ($m) => $m->priority->tone()],
            ['label' => __('Échéance'), 'value' => fn ($m) => $m->deadline_on ? $m->deadline_on->format('d/m/Y').($m->isLate() ? ' — '.__('en retard') : '') : null],
        ];
    }

    public function filters(): array
    {
        return [
            'status' => ['label' => __('Statut'), 'options' => \App\Enums\ProjectStatus::options(), 'apply' => fn (Builder $q, $v) => $q->where('status', $v)],
            'priority' => ['label' => __('Priorité'), 'options' => \App\Enums\Priority::options(), 'apply' => fn (Builder $q, $v) => $q->where('priority', $v)],
            'client' => ['label' => __('Client'), 'options' => Client::orderBy('name')->pluck('name', 'id')->all(), 'apply' => fn (Builder $q, $v) => $q->where('client_id', $v)],
            'manager' => ['label' => __('Responsable'), 'options' => User::where('is_active', true)->whereNotNull('role_id')->orderBy('name')->pluck('name', 'id')->all(), 'apply' => fn (Builder $q, $v) => $q->where('manager_id', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        $staff = User::where('is_active', true)->whereNotNull('role_id')->orderBy('name')->pluck('name', 'id')->all();
        $deps = \App\Models\Department::orderBy('sort_order')->pluck('name', 'id')->all();

        return [
            ['name' => 'title', 'label' => __('Titre'), 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ['name' => 'description', 'label' => __('Description'), 'type' => 'textarea', 'rows' => 5, 'rules' => ['nullable', 'string', 'max:10000']],
            ['name' => 'client_id', 'label' => __('Client'), 'type' => 'select', 'nullable' => true, 'default' => request('client'), 'options' => Client::orderBy('name')->pluck('name', 'id')->all(), 'rules' => ['nullable', 'exists:clients,id']],
            ['name' => 'service_id', 'label' => __('Service concerné'), 'type' => 'select', 'nullable' => true, 'options' => \App\Models\Service::orderBy('title')->pluck('title', 'id')->all(), 'rules' => ['nullable', 'exists:services,id']],
            ['name' => 'department_id', 'label' => __('Département'), 'type' => 'select', 'nullable' => true, 'options' => $deps, 'rules' => ['nullable', Rule::in(array_keys($deps))]],
            ['name' => 'manager_id', 'label' => __('Responsable de projet'), 'type' => 'select', 'nullable' => true, 'options' => $staff, 'rules' => ['nullable', Rule::in(array_keys($staff))]],
            ['name' => 'members', 'label' => __('Équipe'), 'type' => 'checkboxes', 'pivot' => true, 'options' => $staff, 'rules' => ['nullable', 'array'], 'item_rules' => Rule::in(array_keys($staff))],
            ['name' => 'status', 'label' => __('Statut'), 'type' => 'select', 'options' => \App\Enums\ProjectStatus::options(), 'rules' => ['required', Rule::enum(\App\Enums\ProjectStatus::class)]],
            ['name' => 'priority', 'label' => __('Priorité'), 'type' => 'select', 'options' => \App\Enums\Priority::options(), 'rules' => ['required', Rule::enum(\App\Enums\Priority::class)]],
            ['name' => 'starts_on', 'label' => __('Début'), 'type' => 'date', 'rules' => ['nullable', 'date']],
            ['name' => 'deadline_on', 'label' => __('Échéance'), 'type' => 'date', 'rules' => ['nullable', 'date', 'after_or_equal:starts_on']],
            ['name' => 'budget', 'label' => __('Budget (FCFA)'), 'type' => 'number', 'attrs' => ['min' => 0, 'step' => 1], 'rules' => ['nullable', 'numeric', 'min:0']],
        ];
    }

    public function rules(?Model $model): array
    {
        return parent::rules($model) + ['members.*' => ['integer', 'exists:users,id']];
    }

    public function prepare(array $data, ?Model $m, Request $r): array
    {
        // Un responsable de département ne crée que dans son département.
        if ($r->user()->isDepartmentScoped()) {
            $data['department_id'] = $r->user()->department_id;
        }

        return $data;
    }

    public function afterSave(Model $model, bool $created, Request $request): void
    {
        $model->members()->sync($request->input('members', []));
    }
}
