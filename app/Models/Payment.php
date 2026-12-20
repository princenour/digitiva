<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = ['invoice_id', 'recorded_by', 'amount', 'paid_on', 'method', 'reference', 'notes'];

    protected function casts(): array
    {
        return ['method' => \App\Enums\PaymentMethod::class, 'paid_on' => 'date', 'amount' => 'decimal:2'];
    }

    protected static function booted(): void
    {
        static::saved(fn (Payment $p) => $p->invoice?->refreshStatus());
        static::deleted(fn (Payment $p) => Invoice::find($p->invoice_id)?->refreshStatus());
    }

    public function invoice(): BelongsTo { return $this->belongsTo(Invoice::class); }

    public function recorder(): BelongsTo { return $this->belongsTo(User::class, 'recorded_by'); }
}
