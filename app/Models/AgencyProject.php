<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgencyProject extends Model
{
    protected $table = 'agency_projects';

    use \App\Concerns\Searchable;

    protected array $searchable = ['title', 'description'];

    protected $fillable = ['client_id', 'service_id', 'department_id', 'manager_id', 'title', 'description', 'status', 'priority', 'starts_on', 'deadline_on', 'budget'];

    protected function casts(): array
    {
        return [
            'status' => \App\Enums\ProjectStatus::class, 'priority' => \App\Enums\Priority::class,
            'starts_on' => 'date', 'deadline_on' => 'date', 'budget' => 'decimal:2',
        ];
    }

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }

    public function service(): BelongsTo { return $this->belongsTo(Service::class); }

    public function department(): BelongsTo { return $this->belongsTo(Department::class); }

    public function manager(): BelongsTo { return $this->belongsTo(User::class, 'manager_id'); }

    public function members(): BelongsToMany { return $this->belongsToMany(User::class, 'agency_project_user'); }

    public function tasks(): HasMany { return $this->hasMany(Task::class); }

    public function documents(): HasMany { return $this->hasMany(Document::class); }

    public function invoices(): HasMany { return $this->hasMany(Invoice::class); }

    public function isLate(): bool
    {
        return $this->deadline_on && $this->deadline_on->isPast() && ! in_array($this->status->value, ['completed', 'cancelled'], true);
    }

    /** Avancement en % : tâches terminées / tâches totales (null s'il n'y a aucune tâche). */
    public function progress(): ?int
    {
        $total = $this->tasks_count ?? $this->tasks()->count();
        if (! $total) {
            return null;
        }
        $done = $this->done_tasks_count ?? $this->tasks()->where('status', 'done')->count();

        return (int) round($done / $total * 100);
    }
}
