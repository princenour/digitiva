<?php

namespace App\Models;

use App\Concerns\Searchable;
use App\Enums\QuoteStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteRequest extends Model
{
    use Searchable;

    protected array $searchable = ['name', 'email', 'message'];

    protected $fillable = [
        'service_id', 'assigned_to', 'name', 'email', 'phone', 'budget', 'message',
        'attachment_path', 'attachment_name', 'status', 'internal_note', 'ip_address', 'client_id', 'follow_up_on', 'read_at',
    ];

    protected $hidden = ['ip_address'];

    protected function casts(): array
    {
        return ['status' => QuoteStatus::class, 'follow_up_on' => 'date', 'read_at' => 'datetime'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
