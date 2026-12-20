<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use \App\Concerns\Searchable;

    protected array $searchable = ['number', 'description'];

    protected $fillable = ['number', 'client_id', 'agency_project_id', 'status', 'issued_on', 'due_on', 'amount', 'description'];

    protected function casts(): array
    {
        return ['status' => \App\Enums\InvoiceStatus::class, 'issued_on' => 'date', 'due_on' => 'date', 'amount' => 'decimal:2'];
    }

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }

    public function project(): BelongsTo { return $this->belongsTo(AgencyProject::class, 'agency_project_id'); }

    public function payments(): HasMany { return $this->hasMany(Payment::class); }

    /** Somme des paiements ENREGISTRÉS (source de vérité : la table payments). */
    public function paidAmount(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function balance(): float
    {
        return max(0, (float) $this->amount - $this->paidAmount());
    }

    public function isOverdue(): bool
    {
        return $this->status === \App\Enums\InvoiceStatus::Sent && $this->due_on->isPast() && ! $this->due_on->isToday();
    }

    public function scopeOverdue($q)
    {
        return $q->where('status', 'sent')->where('due_on', '<', now()->toDateString());
    }

    /** Passe en « payée » quand les paiements couvrent le montant, et revient à « envoyée » sinon. */
    public function refreshStatus(): void
    {
        if (in_array($this->status->value, ['draft', 'cancelled'], true)) {
            return;
        }
        $this->status = $this->balance() <= 0 ? \App\Enums\InvoiceStatus::Paid : \App\Enums\InvoiceStatus::Sent;
        $this->saveQuietly();
    }
}
