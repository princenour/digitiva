<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expense extends Model
{
    use \App\Concerns\Searchable;

    protected array $searchable = ['label', 'notes'];

    protected $fillable = ['agency_project_id', 'recorded_by', 'label', 'category', 'amount', 'spent_on', 'notes'];

    protected function casts(): array
    {
        return ['category' => \App\Enums\ExpenseCategory::class, 'spent_on' => 'date', 'amount' => 'decimal:2'];
    }

    public function project(): BelongsTo { return $this->belongsTo(AgencyProject::class, 'agency_project_id'); }

    public function recorder(): BelongsTo { return $this->belongsTo(User::class, 'recorded_by'); }
}
