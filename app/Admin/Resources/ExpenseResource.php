<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Support\Money;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseResource extends Resource
{
    public function model(): string { return Expense::class; }
    public function label(): string { return __('Dépenses'); }
    public function singular(): string { return __('dépense'); }
    public function permission(): string { return 'expenses.manage'; }
    public function with(): array { return ['project']; }
    public function sort(): array { return ['spent_on', 'desc']; }

    public function columns(): array
    {
        return [
            ['label' => __('Libellé'), 'value' => fn ($m) => $m->label],
            ['label' => __('Catégorie'), 'value' => fn ($m) => $m->category->label(), 'badge' => true],
            ['label' => __('Montant'), 'value' => fn ($m) => Money::format($m->amount)],
            ['label' => __('Date'), 'value' => fn ($m) => $m->spent_on->format('d/m/Y')],
            ['label' => __('Projet'), 'value' => fn ($m) => $m->project?->title],
        ];
    }

    public function filters(): array
    {
        return [
            'category' => ['label' => __('Catégorie'), 'options' => \App\Enums\ExpenseCategory::options(), 'apply' => fn (Builder $q, $v) => $q->where('category', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        return [
            ['name' => 'label', 'label' => __('Libellé'), 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ['name' => 'category', 'label' => __('Catégorie'), 'type' => 'select', 'options' => \App\Enums\ExpenseCategory::options(), 'rules' => ['required', Rule::enum(\App\Enums\ExpenseCategory::class)]],
            ['name' => 'amount', 'label' => __('Montant (FCFA)'), 'type' => 'number', 'attrs' => ['min' => 1, 'step' => 1], 'rules' => ['required', 'numeric', 'min:1']],
            ['name' => 'spent_on', 'label' => __('Date'), 'type' => 'date', 'default' => now()->toDateString(), 'rules' => ['required', 'date', 'before_or_equal:today']],
            ['name' => 'agency_project_id', 'label' => __('Projet concerné'), 'type' => 'select', 'nullable' => true, 'options' => \App\Models\AgencyProject::orderBy('title')->pluck('title', 'id')->all(), 'rules' => ['nullable', 'exists:agency_projects,id']],
            ['name' => 'notes', 'label' => __('Notes'), 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'string', 'max:2000']],
        ];
    }

    public function prepare(array $data, ?Model $m, Request $r): array
    {
        if (! $m) {
            $data['recorded_by'] = $r->user()->id;
        }

        return $data;
    }
}
