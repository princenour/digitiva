<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Support\Money;
use App\Models\Task;
use App\Models\AgencyProject;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskResource extends Resource
{
    public function model(): string { return Task::class; }
    public function label(): string { return __('Tâches'); }
    public function singular(): string { return __('tâche'); }
    public function permission(): string { return 'tasks.manage'; }
    public function with(): array { return ['project', 'assignee']; }
    public function sort(): array { return ['due_on', 'asc']; }

    public function isOwn(Model $m, User $u): bool
    {
        return (int) $m->assignee_id === $u->id;
    }

    public function scope(Builder $q, User $u): Builder
    {
        // « Ses éléments » : tâches qui lui sont assignées ou qui appartiennent à ses projets.
        if ($u->isOwnScoped()) {
            return $q->where(fn (Builder $w) => $w->where('assignee_id', $u->id)
                ->orWhereHas('project', fn ($p) => $p->where($this->ownProjects($u))));
        }

        if (! $u->isDepartmentScoped()) {
            return $q;
        }

        return $q->where(function (Builder $w) use ($u) {
            $w->where('assignee_id', $u->id);
            if ($u->department_id) {
                $w->orWhereHas('project', fn ($p) => $p->where('department_id', $u->department_id));
            }
        });
    }

    public function columns(): array
    {
        return [
            ['label' => __('Tâche'), 'value' => fn ($m) => $m->title],
            ['label' => __('Projet'), 'value' => fn ($m) => $m->project?->title],
            ['label' => __('Assignée à'), 'value' => fn ($m) => $m->assignee?->name],
            ['label' => __('Statut'), 'value' => fn ($m) => $m->status->label(), 'badge' => true, 'tone' => fn ($m) => $m->status->tone()],
            ['label' => __('Priorité'), 'value' => fn ($m) => $m->priority->label(), 'badge' => true, 'tone' => fn ($m) => $m->priority->tone()],
            ['label' => __('Échéance'), 'value' => fn ($m) => $m->due_on ? $m->due_on->format('d/m/Y').($m->isOverdue() ? ' — '.__('en retard') : '') : null],
        ];
    }

    private function projects(): array
    {
        return app('admin.resources')->get('projets')->scope(AgencyProject::query(), auth()->user())->orderBy('title')->pluck('title', 'id')->all();
    }

    public function filters(): array
    {
        return [
            'mine' => ['label' => __('Affichage'), 'options' => ['1' => __('Mes tâches')], 'apply' => fn (Builder $q, $v) => $q->where('assignee_id', auth()->id())],
            'status' => ['label' => __('Statut'), 'options' => \App\Enums\TaskStatus::options(), 'apply' => fn (Builder $q, $v) => $q->where('status', $v)],
            'priority' => ['label' => __('Priorité'), 'options' => \App\Enums\Priority::options(), 'apply' => fn (Builder $q, $v) => $q->where('priority', $v)],
            'project' => ['label' => __('Projet'), 'options' => $this->projects(), 'apply' => fn (Builder $q, $v) => $q->where('agency_project_id', $v)],
            'assignee' => ['label' => __('Assignée à'), 'options' => User::where('is_active', true)->whereNotNull('role_id')->orderBy('name')->pluck('name', 'id')->all(), 'apply' => fn (Builder $q, $v) => $q->where('assignee_id', $v)],
            'due' => ['label' => __('Échéance'), 'options' => ['overdue' => __('En retard'), 'week' => __('Cette semaine')], 'apply' => fn (Builder $q, $v) => $v === 'overdue'
                ? $q->where('status', '!=', 'done')->where('due_on', '<', now()->toDateString())
                : $q->whereDate('due_on', '>=', now()->startOfWeek()->toDateString())->whereDate('due_on', '<=', now()->endOfWeek()->toDateString())],
        ];
    }

    public function fields(?Model $m): array
    {
        $staff = User::where('is_active', true)->whereNotNull('role_id')->orderBy('name')->pluck('name', 'id')->all();
        $projects = $this->projects();

        return [
            ['name' => 'title', 'label' => __('Titre'), 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ['name' => 'description', 'label' => __('Description'), 'type' => 'textarea', 'rows' => 4, 'rules' => ['nullable', 'string', 'max:5000']],
            ['name' => 'agency_project_id', 'label' => __('Projet'), 'type' => 'select', 'nullable' => true, 'default' => request('project'), 'options' => $projects, 'rules' => ['nullable', Rule::in(array_keys($projects))]],
            ['name' => 'assignee_id', 'label' => __('Assignée à'), 'type' => 'select', 'nullable' => true, 'options' => $staff, 'default' => request('assignee'), 'rules' => ['nullable', Rule::in(array_keys($staff))]],
            ['name' => 'status', 'label' => __('Statut'), 'type' => 'select', 'options' => \App\Enums\TaskStatus::options(), 'rules' => ['required', Rule::enum(\App\Enums\TaskStatus::class)]],
            ['name' => 'priority', 'label' => __('Priorité'), 'type' => 'select', 'options' => \App\Enums\Priority::options(), 'rules' => ['required', Rule::enum(\App\Enums\Priority::class)]],
            ['name' => 'due_on', 'label' => __('Échéance'), 'type' => 'date', 'rules' => ['nullable', 'date']],
        ];
    }

    public function prepare(array $data, ?Model $m, Request $r): array
    {
        if (! $m) {
            $data['created_by'] = $r->user()->id;
        }

        return $data;
    }
}
