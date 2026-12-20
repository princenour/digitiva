<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Support\Money;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvoiceResource extends Resource
{
    public function model(): string { return Invoice::class; }
    public function label(): string { return __('Factures'); }
    public function singular(): string { return __('facture'); }
    public function permission(): string { return 'invoices.manage'; }
    public function with(): array { return ['client']; }
    public function detailView(): ?string { return 'admin.details.invoice'; }

    public function columns(): array
    {
        return [
            ['label' => __('Numéro'), 'value' => fn ($m) => $m->number],
            ['label' => __('Client'), 'value' => fn ($m) => $m->client?->displayName()],
            ['label' => __('Montant'), 'value' => fn ($m) => Money::format($m->amount)],
            ['label' => __('Reste à payer'), 'value' => fn ($m) => $m->status->value === 'draft' || $m->status->value === 'cancelled' ? null : Money::format($m->balance())],
            ['label' => __('Échéance'), 'value' => fn ($m) => $m->due_on->format('d/m/Y')],
            ['label' => __('Statut'), 'value' => fn ($m) => $m->isOverdue() ? __('En retard') : $m->status->label(), 'badge' => true,
                'tone' => fn ($m) => $m->isOverdue() ? 'danger' : $m->status->tone()],
        ];
    }

    public function filters(): array
    {
        return [
            'status' => ['label' => __('Statut'), 'options' => \App\Enums\InvoiceStatus::options() + ['overdue' => __('En retard')],
                'apply' => fn (Builder $q, $v) => $v === 'overdue' ? $q->overdue() : $q->where('status', $v)],
            'client' => ['label' => __('Client'), 'options' => Client::orderBy('name')->pluck('name', 'id')->all(), 'apply' => fn (Builder $q, $v) => $q->where('client_id', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        $min = $m ? max(0.01, $m->paidAmount()) : 0.01;

        return [
            ['name' => 'number', 'label' => __('Numéro'), 'type' => 'text', 'help' => __('Laisser vide pour numéroter automatiquement (FAC-année-0001).'),
                'rules' => ['nullable', 'string', 'max:30', Rule::unique('invoices', 'number')->ignore($m?->id)]],
            ['name' => 'client_id', 'label' => __('Client'), 'type' => 'select', 'options' => Client::orderBy('name')->pluck('name', 'id')->all(), 'default' => request('client'), 'rules' => ['required', 'exists:clients,id']],
            ['name' => 'agency_project_id', 'label' => __('Projet'), 'type' => 'select', 'nullable' => true, 'options' => \App\Models\AgencyProject::orderBy('title')->pluck('title', 'id')->all(), 'rules' => ['nullable', 'exists:agency_projects,id']],
            ['name' => 'status', 'label' => __('Statut'), 'type' => 'select', 'options' => \App\Enums\InvoiceStatus::options(), 'help' => __('« Payée » est géré automatiquement à partir des paiements enregistrés.'), 'rules' => ['required', Rule::enum(\App\Enums\InvoiceStatus::class)]],
            ['name' => 'issued_on', 'label' => __('Date d\'émission'), 'type' => 'date', 'default' => now()->toDateString(), 'rules' => ['required', 'date']],
            ['name' => 'due_on', 'label' => __('Date d\'échéance'), 'type' => 'date', 'rules' => ['required', 'date', 'after_or_equal:issued_on']],
            ['name' => 'amount', 'label' => __('Montant (FCFA)'), 'type' => 'number', 'attrs' => ['min' => $min, 'step' => 1], 'rules' => ['required', 'numeric', 'min:'.$min]],
            ['name' => 'description', 'label' => __('Objet de la facture'), 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'string', 'max:2000']],
        ];
    }

    public function prepare(array $data, ?Model $m, Request $r): array
    {
        if (empty($data['number'])) {
            $year = now()->format('Y');
            $last = Invoice::where('number', 'like', "FAC-$year-%")->orderByDesc('number')->value('number');
            $data['number'] = sprintf('FAC-%s-%04d', $year, $last ? ((int) substr($last, -4)) + 1 : 1);
        }

        return $data;
    }

    public function afterSave(Model $model, bool $created, Request $request): void
    {
        $model->refreshStatus();
    }

    /** Seule une facture en brouillon, sans paiement, peut être supprimée. */
    public function canDelete(Model $m, User $u): bool
    {
        return $m->status->value === 'draft' && ! $m->payments()->exists();
    }
}
