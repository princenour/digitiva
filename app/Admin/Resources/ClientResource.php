<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Support\Money;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientResource extends Resource
{
    public function model(): string { return Client::class; }
    public function label(): string { return __('Clients'); }
    public function singular(): string { return __('client'); }
    public function permission(): string { return 'clients.manage'; }
    public function detailView(): ?string { return 'admin.details.client'; }

    public function columns(): array
    {
        return [
            ['label' => __('Client'), 'value' => fn ($m) => $m->name],
            ['label' => __('Organisation'), 'value' => fn ($m) => $m->company],
            ['label' => __('E-mail'), 'value' => fn ($m) => $m->email],
            ['label' => __('Téléphone'), 'value' => fn ($m) => $m->phone],
            ['label' => __('Projets'), 'value' => fn ($m) => $m->projects()->count()],
            ['label' => __('Relation'), 'value' => fn ($m) => $m->status->label(), 'badge' => true, 'tone' => fn ($m) => $m->status->tone()],
        ];
    }

    public function filters(): array
    {
        return [
            'status' => ['label' => __('Relation'), 'options' => \App\Enums\ClientStatus::options(), 'apply' => fn (Builder $q, $v) => $q->where('status', $v)],
            'type' => ['label' => __('Type'), 'options' => \App\Enums\ClientType::options(), 'apply' => fn (Builder $q, $v) => $q->where('type', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        return [
            ['name' => 'name', 'label' => __('Nom du contact'), 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
            ['name' => 'company', 'label' => __('Entreprise / organisation'), 'type' => 'text', 'rules' => ['nullable', 'string', 'max:150']],
            ['name' => 'type', 'label' => __('Type'), 'type' => 'select', 'options' => \App\Enums\ClientType::options(), 'rules' => ['required', Rule::enum(\App\Enums\ClientType::class)]],
            ['name' => 'email', 'label' => __('E-mail'), 'type' => 'email', 'rules' => ['nullable', 'email', 'max:255']],
            ['name' => 'phone', 'label' => __('Téléphone'), 'type' => 'text', 'rules' => ['nullable', 'string', 'max:30']],
            ['name' => 'address', 'label' => __('Adresse'), 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'status', 'label' => __('Relation'), 'type' => 'select', 'options' => \App\Enums\ClientStatus::options(), 'rules' => ['required', Rule::enum(\App\Enums\ClientStatus::class)]],
            ['name' => 'notes', 'label' => __('Notes internes'), 'type' => 'textarea', 'rows' => 5, 'help' => __('Visibles uniquement par l\'équipe.'), 'rules' => ['nullable', 'string', 'max:5000']],
        ];
    }

    /** Un client lié à des factures ne peut pas être supprimé (FK restrictive) : on l'explique plutôt que de planter. */
    public function canDelete(Model $m, User $u): bool { return ! $m->invoices()->exists(); }
}
