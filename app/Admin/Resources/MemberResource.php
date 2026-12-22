<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Department;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberResource extends Resource
{
    public function model(): string { return Member::class; }
    public function label(): string { return __('Membres'); }
    public function singular(): string { return __('membre'); }
    public function permission(): string { return 'members.manage'; }
    public function with(): array { return ['department']; }
    public function sort(): array { return ['sort_order', 'asc']; }

    public function scope(Builder $q, User $u): Builder { return $this->departmentScope($q, $u); }

    public function columns(): array
    {
        return [
            ['label' => __('Nom'), 'value' => fn ($m) => $m->full_name],
            ['label' => __('Fonction'), 'value' => fn ($m) => $m->job_title],
            ['label' => __('Département'), 'value' => fn ($m) => $m->department?->name],
            ['label' => __('Visibilité'), 'value' => fn ($m) => $m->is_public ? __('Public') : __('Masqué'), 'badge' => true, 'tone' => fn ($m) => $m->is_public ? 'success' : 'neutral'],
        ];
    }

    public function filters(): array
    {
        return [
            'department' => ['label' => __('Département'), 'options' => Department::orderBy('sort_order')->pluck('name', 'id')->all(),
                'apply' => fn (Builder $q, $v) => $q->where('department_id', $v)],
            'public' => ['label' => __('Visibilité'), 'options' => ['1' => __('Public'), '0' => __('Masqué')],
                'apply' => fn (Builder $q, $v) => $q->where('is_public', $v === '1')],
        ];
    }

    public function fields(?Model $m): array
    {
        $user = auth()->user();
        $deps = Department::orderBy('sort_order')->pluck('name', 'id')->all();
        if ($user?->isDepartmentScoped()) {
            $deps = array_intersect_key($deps, [$user->department_id => 1]);
        }

        return $this->withEnglish([
            ['name' => 'full_name', 'label' => __('Nom complet'), 'type' => 'text', 'rules' => ['required', 'max:150']],
            ['name' => 'job_title', 'label' => __('Fonction'), 'type' => 'text', 'rules' => ['nullable', 'max:150']],
            ['name' => 'department_id', 'label' => __('Département'), 'type' => 'select', 'nullable' => ! $user?->isDepartmentScoped(),
                'options' => $deps, 'rules' => [$user?->isDepartmentScoped() ? 'required' : 'nullable', Rule::in(array_keys($deps))]],
            ['name' => 'photo_media_id', 'label' => __('Photo'), 'type' => 'image', 'relation' => 'photo', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072']],
            ['name' => 'bio', 'label' => __('Biographie'), 'type' => 'textarea', 'rows' => 5, 'rules' => ['nullable', 'max:3000']],
            ['name' => 'linkedin_url', 'label' => 'LinkedIn', 'type' => 'url', 'rules' => ['nullable', 'url', 'max:255']],
            ['name' => 'github_url', 'label' => 'GitHub', 'type' => 'url', 'rules' => ['nullable', 'url', 'max:255']],
            ['name' => 'website_url', 'label' => __('Site web'), 'type' => 'url', 'rules' => ['nullable', 'url', 'max:255']],
            ['name' => 'sort_order', 'label' => __('Ordre d\'affichage'), 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:65000']],
            ['name' => 'is_public', 'label' => __('Visible sur le site public'), 'type' => 'checkbox', 'rules' => ['boolean']],
        ]);
    }

    public function prepare(array $data, ?Model $m, Request $r): array
    {
        $data['sort_order'] = $data['sort_order'] ?? 0;
        if ($r->user()->isDepartmentScoped()) {
            $data['department_id'] = $r->user()->department_id;
        }

        return $data;
    }
}
