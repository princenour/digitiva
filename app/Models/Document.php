<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use \App\Concerns\Searchable;

    protected array $searchable = ['title', 'original_name'];

    protected $fillable = ['client_id', 'agency_project_id', 'uploaded_by', 'title', 'category', 'path', 'original_name', 'mime_type', 'size'];

    protected function casts(): array
    {
        return ['category' => \App\Enums\DocumentCategory::class, 'size' => 'integer'];
    }

    protected static function booted(): void
    {
        static::deleted(fn (Document $d) => \Illuminate\Support\Facades\Storage::disk('local')->delete($d->path));
    }

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }

    public function project(): BelongsTo { return $this->belongsTo(AgencyProject::class, 'agency_project_id'); }

    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }

    public function sizeForHumans(): string
    {
        return $this->size >= 1048576 ? number_format($this->size / 1048576, 1, ',', ' ').' Mo' : max(1, (int) round($this->size / 1024)).' Ko';
    }
}
