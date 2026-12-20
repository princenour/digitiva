<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Support\Money;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActivityLogResource extends Resource
{
    public function model(): string { return ActivityLog::class; }
    public function label(): string { return __('Journal d\'activité'); }
    public function singular(): string { return __('entrée'); }
    public function permission(): string { return 'activity.view'; }
    public function with(): array { return ['user']; }
    public function sort(): array { return ['created_at', 'desc']; }
    public function logsActivity(): bool { return false; }
    public function canCreate(): bool { return false; }
    public function canEdit(Model $m, User $u): bool { return false; }
    public function canDelete(Model $m, User $u): bool { return false; }

    private const TONES = ['created' => 'success', 'updated' => 'info', 'deleted' => 'danger', 'login' => 'neutral', 'logout' => 'neutral'];

    public function columns(): array
    {
        return [
            ['label' => __('Date'), 'value' => fn ($m) => $m->created_at->format('d/m/Y H:i')],
            ['label' => __('Utilisateur'), 'value' => fn ($m) => $m->user?->name ?? __('Système')],
            ['label' => __('Action'), 'value' => fn ($m) => __('activity.'.$m->action), 'badge' => true, 'tone' => fn ($m) => self::TONES[$m->action] ?? 'neutral'],
            ['label' => __('Détail'), 'value' => fn ($m) => $m->description],
        ];
    }

    public function filters(): array
    {
        return [
            'action' => ['label' => __('Action'), 'options' => collect(array_keys(self::TONES))->mapWithKeys(fn ($a) => [$a => __('activity.'.$a)])->all(), 'apply' => fn (Builder $q, $v) => $q->where('action', $v)],
            'user' => ['label' => __('Utilisateur'), 'options' => User::where('is_active', true)->whereNotNull('role_id')->orderBy('name')->pluck('name', 'id')->all(), 'apply' => fn (Builder $q, $v) => $q->where('user_id', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        return [
            ['name' => 'created_at', 'label' => __('Date'), 'type' => 'text', 'readonly' => true],
            ['name' => 'user_name', 'label' => __('Utilisateur'), 'type' => 'text', 'readonly' => true],
            ['name' => 'action', 'label' => __('Action'), 'type' => 'text', 'readonly' => true],
            ['name' => 'subject_type', 'label' => __('Objet'), 'type' => 'text', 'readonly' => true],
            ['name' => 'description', 'label' => __('Détail'), 'type' => 'text', 'readonly' => true],
        ];
    }
}
