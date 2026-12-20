<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use \App\Concerns\Searchable;

    protected array $searchable = ['name', 'company', 'email', 'phone'];

    protected $fillable = ['name', 'company', 'type', 'email', 'phone', 'address', 'status', 'notes'];

    protected function casts(): array
    {
        return ['type' => \App\Enums\ClientType::class, 'status' => \App\Enums\ClientStatus::class];
    }

    public function projects(): HasMany { return $this->hasMany(AgencyProject::class); }

    public function invoices(): HasMany { return $this->hasMany(Invoice::class); }

    public function documents(): HasMany { return $this->hasMany(Document::class); }

    public function quotes(): HasMany { return $this->hasMany(QuoteRequest::class); }

    public function displayName(): string
    {
        return $this->company ? $this->company.' ('.$this->name.')' : $this->name;
    }
}
