<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Support\Money;
use App\Models\Document;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DocumentResource extends Resource
{
    public function model(): string { return Document::class; }
    public function label(): string { return __('Documents'); }
    public function singular(): string { return __('document'); }
    public function permission(): string { return 'documents.manage'; }
    public function with(): array { return ['client', 'project']; }
    public function detailView(): ?string { return 'admin.details.document'; }

    public function isOwn(Model $m, User $u): bool
    {
        return (int) $m->uploaded_by === $u->id;
    }

    /** « Ses éléments » : documents qu'il a ajoutés ou rattachés à ses projets. */
    public function scope(Builder $q, User $u): Builder
    {
        if (! $u->isOwnScoped()) {
            return $q;
        }

        return $q->where(fn (Builder $w) => $w->where('uploaded_by', $u->id)
            ->orWhereHas('project', fn ($p) => $p->where($this->ownProjects($u))));
    }

    public function columns(): array
    {
        return [
            ['label' => __('Document'), 'value' => fn ($m) => $m->title],
            ['label' => __('Catégorie'), 'value' => fn ($m) => $m->category->label(), 'badge' => true],
            ['label' => __('Client'), 'value' => fn ($m) => $m->client?->name],
            ['label' => __('Projet'), 'value' => fn ($m) => $m->project?->title],
            ['label' => __('Fichier'), 'value' => fn ($m) => $m->original_name.' ('.$m->sizeForHumans().')'],
            ['label' => __('Ajouté le'), 'value' => fn ($m) => $m->created_at->format('d/m/Y')],
        ];
    }

    public function filters(): array
    {
        return [
            'category' => ['label' => __('Catégorie'), 'options' => \App\Enums\DocumentCategory::options(), 'apply' => fn (Builder $q, $v) => $q->where('category', $v)],
            'client' => ['label' => __('Client'), 'options' => Client::orderBy('name')->pluck('name', 'id')->all(), 'apply' => fn (Builder $q, $v) => $q->where('client_id', $v)],
            'project' => ['label' => __('Projet'), 'options' => \App\Models\AgencyProject::orderBy('title')->pluck('title', 'id')->all(), 'apply' => fn (Builder $q, $v) => $q->where('agency_project_id', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        return [
            ['name' => 'title', 'label' => __('Titre'), 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ['name' => 'category', 'label' => __('Catégorie'), 'type' => 'select', 'options' => \App\Enums\DocumentCategory::options(), 'rules' => ['required', Rule::enum(\App\Enums\DocumentCategory::class)]],
            ['name' => 'client_id', 'label' => __('Client'), 'type' => 'select', 'nullable' => true, 'options' => Client::orderBy('name')->pluck('name', 'id')->all(), 'default' => request('client'), 'rules' => ['nullable', 'exists:clients,id']],
            ['name' => 'agency_project_id', 'label' => __('Projet'), 'type' => 'select', 'nullable' => true, 'options' => \App\Models\AgencyProject::orderBy('title')->pluck('title', 'id')->all(), 'default' => request('project'), 'rules' => ['nullable', 'exists:agency_projects,id']],
            ['name' => 'file', 'label' => __('Fichier (10 Mo max)'), 'type' => 'file', 'accept' => '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt,.png,.jpg,.jpeg',
                'help' => __('PDF, Word, Excel, PowerPoint, CSV, texte ou image. Stocké de façon privée.'),
                'rules' => [$m ? 'nullable' : 'required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,csv,txt,png,jpg,jpeg', 'max:10240']],
        ];
    }

    public function prepare(array $data, ?Model $m, Request $r): array
    {
        if (! $m) {
            $data['uploaded_by'] = $r->user()->id;
        }

        return $data;
    }
}
