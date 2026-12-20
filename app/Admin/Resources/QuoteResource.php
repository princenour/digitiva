<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Enums\QuoteStatus;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class QuoteResource extends Resource
{
    public function model(): string { return QuoteRequest::class; }
    public function label(): string { return __('Demandes de devis'); }
    public function singular(): string { return __('demande'); }
    public function permission(): string { return 'quotes.manage'; }
    public function with(): array { return ['service', 'assignee']; }
    public function canCreate(): bool { return false; }
    public function detailView(): ?string { return 'admin.details.quote'; }

    /** Ouvrir la fiche marque la demande comme lue. */
    public function onShow(Model $model, User $user): void
    {
        if (! $model->read_at) {
            $model->forceFill(['read_at' => now()])->saveQuietly();
        }
    }

    public function scope(Builder $q, User $u): Builder { return $this->viaService($q, $u); }

    public function columns(): array
    {
        return [
            ['label' => __('Lecture'), 'value' => fn ($m) => $m->read_at ? __('Lue') : __('Non lue'), 'badge' => true, 'tone' => fn ($m) => $m->read_at ? 'neutral' : 'warning'],
            ['label' => __('Nom'), 'value' => fn ($m) => $m->name],
            ['label' => __('Service'), 'value' => fn ($m) => $m->service?->title],
            ['label' => __('Budget'), 'value' => fn ($m) => $m->budget],
            ['label' => __('Assignée à'), 'value' => fn ($m) => $m->assignee?->name ?? '—'],
            ['label' => __('Statut'), 'value' => fn ($m) => $m->status->label(), 'badge' => true, 'tone' => fn ($m) => ['new' => 'warning', 'in_progress' => 'info', 'quoted' => 'info', 'accepted' => 'success', 'rejected' => 'danger'][$m->status->value] ?? 'neutral'],
            ['label' => __('Reçue le'), 'value' => fn ($m) => $m->created_at->format('d/m/Y')],
        ];
    }

    public function filters(): array
    {
        return [
            'status' => ['label' => __('Statut'), 'options' => collect(QuoteStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all(),
                'apply' => fn (Builder $q, $v) => $q->where('status', $v)],
            'reading' => ['label' => __('Lecture'), 'options' => ['unread' => __('Non lues'), 'read' => __('Lues')],
                'apply' => fn (Builder $q, $v) => $v === 'unread' ? $q->whereNull('read_at') : $q->whereNotNull('read_at')],
            'service' => ['label' => __('Service'), 'options' => Service::orderBy('title')->pluck('title', 'id')->all(),
                'apply' => fn (Builder $q, $v) => $q->where('service_id', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        $staff = User::where('is_active', true)->whereNotNull('role_id')->orderBy('name')->pluck('name', 'id')->all();

        return [
            ['name' => 'name', 'label' => __('Nom'), 'type' => 'text', 'readonly' => true],
            ['name' => 'email', 'label' => __('E-mail'), 'type' => 'email', 'readonly' => true],
            ['name' => 'phone', 'label' => __('Téléphone'), 'type' => 'text', 'readonly' => true],
            ['name' => 'budget', 'label' => __('Budget indicatif'), 'type' => 'text', 'readonly' => true],
            ['name' => 'message', 'label' => __('Description du besoin'), 'type' => 'textarea', 'rows' => 6, 'readonly' => true],
            ['name' => 'status', 'label' => __('Statut'), 'type' => 'select',
                'options' => collect(QuoteStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all(), 'rules' => ['required', Rule::enum(QuoteStatus::class)]],
            ['name' => 'assigned_to', 'label' => __('Assignée à'), 'type' => 'select', 'nullable' => true, 'options' => $staff, 'rules' => ['nullable', Rule::in(array_keys($staff))]],
            ['name' => 'follow_up_on', 'label' => __('Date de relance'), 'type' => 'date', 'help' => __('Apparaît dans le calendrier.'), 'rules' => ['nullable', 'date']],
            ['name' => 'internal_note', 'label' => __('Note interne'), 'type' => 'textarea', 'rows' => 4, 'rules' => ['nullable', 'max:5000']],
        ];
    }
}
