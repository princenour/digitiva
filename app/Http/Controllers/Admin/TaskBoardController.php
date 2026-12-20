<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TaskStatus;
use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** Vue Kanban des tâches : mêmes droits et périmètre que la liste. */
class TaskBoardController extends Controller
{
    public function index(Request $request): View
    {
        $r = app('admin.resources')->get('taches');
        $tasks = $r->scope(Task::query()->with(['project', 'assignee']), $request->user())
            ->when($request->boolean('mine'), fn ($q) => $q->where('assignee_id', $request->user()->id))
            ->when($request->query('project'), fn ($q, $v) => $q->where('agency_project_id', $v))
            ->when($request->query('assignee'), fn ($q, $v) => $q->where('assignee_id', $v))
            ->orderByRaw('CASE WHEN due_on IS NULL THEN 1 ELSE 0 END')->orderBy('due_on')->orderByDesc('id')
            ->get()->groupBy(fn (Task $t) => $t->status->value);

        return view('admin.tasks.board', ['columns' => TaskStatus::cases(), 'tasks' => $tasks, 'filters' => $r->filters()]);
    }

    public function move(Request $request, int $task): RedirectResponse
    {
        $model = app('admin.resources')->get('taches')->scope(Task::query(), $request->user())->findOrFail($task);
        Gate::authorize('update', $model);

        $status = TaskStatus::from($request->validate(['status' => ['required', 'in:'.implode(',', array_column(TaskStatus::cases(), 'value'))]])['status']);
        $model->update(['status' => $status]);
        ActivityLogger::log('moved', $model, __('Tâche déplacée vers « :s » : :t', ['s' => $status->label(), 't' => $model->title]), $model->title);

        return back()->with('success', __('Tâche déplacée vers « :s ».', ['s' => $status->label()]));
    }
}
