<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    use \App\Concerns\Searchable;

    protected array $searchable = ['description', 'subject_label'];

    public $timestamps = false;

    public function getUserNameAttribute(): string
    {
        return $this->user?->name ?? __('Système');
    }

    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'subject_label', 'description', 'ip_address', 'created_at'];

    protected $hidden = ['ip_address'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
