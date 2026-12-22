<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Resource;
use App\Concerns\Searchable;
use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Contrôleur CRUD générique piloté par les classes App\Admin\Resources\*. */
class ResourceController extends Controller
{
    public function __construct(private MediaService $media) {}

    private function resource(string $key): Resource
    {
        $resource = app('admin.resources')->get($key);
        Gate::authorize('viewAny', $resource->model());

        return $resource;
    }

    private function find(Resource $r, int|string $id): Model
    {
        return $r->scope($r->model()::query(), auth()->user())->findOrFail($id);
    }

    public function index(Request $request, string $resource): View
    {
        $r = $this->resource($resource);
        $query = $r->scope($r->model()::query()->with($r->with()), $request->user());

        if (in_array(Searchable::class, class_uses_recursive($r->model()), true)) {
            $query->search($request->query('q'));
        }
        foreach ($r->filters() as $name => $filter) {
            $value = $request->query($name);
            if ($value !== null && $value !== '' && array_key_exists($value, $filter['options'])) {
                ($filter['apply'])($query, (string) $value);
            }
        }
        [$col, $dir] = $r->sort();
        $items = $query->orderBy($col, $dir)->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.resource.index', compact('r', 'items'));
    }

    public function create(Request $request, string $resource): View
    {
        $r = $this->resource($resource);
        abort_unless($r->canCreate(), 404);
        Gate::authorize('create', $r->model());

        return view('admin.resource.form', ['r' => $r, 'model' => null, 'fields' => $r->fields(null)]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $r = $this->resource($resource);
        abort_unless($r->canCreate(), 404);
        Gate::authorize('create', $r->model());

        $model = DB::transaction(function () use ($r, $request) {
            $data = $this->payload($r, null, $request);
            $model = $r->model()::create($data);
            $r->afterSave($model, true, $request);

            return $model;
        });
        $this->log($r, 'created', $model, __(':item créé(e)', ['item' => $r->singular()]));

        return redirect()->route('admin.resource.index', $resource)
            ->with('success', __('Enregistrement créé.'));
    }

    public function show(Request $request, string $resource, int $id): View
    {
        $r = $this->resource($resource);
        $model = $this->find($r, $id);
        Gate::authorize('view', $model);
        $r->onShow($model, $request->user());

        return view('admin.resource.show', ['r' => $r, 'model' => $model, 'fields' => $r->fields(null)]);
    }

    public function edit(Request $request, string $resource, int $id): View
    {
        $r = $this->resource($resource);
        $model = $this->find($r, $id);
        Gate::authorize('update', $model);

        return view('admin.resource.form', ['r' => $r, 'model' => $model, 'fields' => $r->fields($model)]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $r = $this->resource($resource);
        $model = $this->find($r, $id);
        Gate::authorize('update', $model);

        DB::transaction(function () use ($r, $model, $request) {
            $model->update($this->payload($r, $model, $request));
            $r->afterSave($model, false, $request);
        });
        $this->log($r, 'updated', $model, __(':item modifié(e)', ['item' => $r->singular()]));

        return redirect()->route('admin.resource.index', $resource)
            ->with('success', __('Modifications enregistrées.'));
    }

    public function destroy(Request $request, string $resource, int $id): RedirectResponse
    {
        $r = $this->resource($resource);
        $model = $this->find($r, $id);

        // Pas le droit de supprimer dans ce module : refus net (403), distinct d'un élément protégé.
        abort_unless($request->user()->hasPermission($r->deletePermission()), 403);

        if (! Gate::allows('delete', $model)) {
            return back()->with('error', __('Suppression impossible : cet élément est protégé ou encore utilisé.'));
        }

        $title = $r->titleOf($model);
        $model->delete();
        $this->log($r, 'deleted', $model, __(':item supprimé(e)', ['item' => $r->singular()]), $title);

        return back()->with('success', __('Élément supprimé.'));
    }

    private function log(Resource $r, string $action, Model $model, string $text, ?string $title = null): void
    {
        if ($r->logsActivity()) {
            $title ??= $r->titleOf($model);
            ActivityLogger::log($action, $model, $text.' : '.$title, $title);
        }
    }

    /** Valide puis construit les données à enregistrer (champs, images, cases à cocher). */
    private function payload(Resource $r, ?Model $model, Request $request): array
    {
        $fields = $r->fields($model);
        $validated = $request->validate($r->rules($model));
        $data = [];

        foreach ($fields as $field) {
            $name = $field['name'];
            if (! empty($field['readonly']) || ! empty($field['pivot'])) {
                continue;
            }
            switch ($field['type']) {
                case 'checkbox':
                    $data[$name] = $request->boolean($name);
                    break;
                case 'image':
                    $current = $model?->{$field['relation']};
                    if ($request->hasFile($name)) {
                        $data[$name] = $this->media->replace($current, $request->file($name), $request->input($name.'_alt'), $request->user())->id;
                    } elseif ($request->boolean($name.'_remove') && $current) {
                        $data[$name] = null;
                    }
                    break;
                case 'file':
                    // Fichier privé : nom généré, métadonnées conservées (jamais le nom envoyé par le navigateur comme chemin).
                    if ($request->hasFile($name)) {
                        $file = $request->file($name);
                        if ($model?->path) {
                            \Illuminate\Support\Facades\Storage::disk('local')->delete($model->path);
                        }
                        $data += [
                            'path' => $file->store('documents', 'local'),
                            'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
                            'mime_type' => $file->getMimeType(),
                            'size' => $file->getSize(),
                        ];
                    }
                    break;
                default:
                    if (array_key_exists($name, $validated)) {
                        $data[$name] = $validated[$name];
                    }
            }
        }

        return $r->prepare($data, $model, $request);
    }
}
