<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use \App\Concerns\Searchable;

    protected array $searchable = ['title', 'description'];

    protected $fillable = ['agency_project_id', 'assignee_id', 'created_by', 'title', 'description', 'status', 'priority', 'due_on', 'completed_at'];

    protected function casts(): array
    {
        return ['status' => \App\Enums\TaskStatus::class, 'priority' => \App\Enums\Priority::class, 'due_on' => 'date', 'completed_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        // La date de fin suit le statut, quel que soit le chemin de modification (formulaire, kanban…).
        static::saving(function (Task $t) {
            $t->completed_at = $t->status === \App\Enums\TaskStatus::Done ? ($t->completed_at ?? now()) : null;
        });
    }

    public function project(): BelongsTo { return $this->belongsTo(AgencyProject::class, 'agency_project_id'); }

    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assignee_id'); }

    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }

    public function isOverdue(): bool
    {
        return $this->due_on && $this->due_on->isPast() && ! $this->due_on->isToday() && $this->status !== \App\Enums\TaskStatus::Done;
    }
}
