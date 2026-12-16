<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Resource;
use App\Concerns\Searchable;
use App\Http\Controllers\Controller;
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
        Gate::authorize($resource->permission());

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

        return view('admin.resource.form', ['r' => $r, 'model' => null, 'fields' => $r->fields(null)]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $r = $this->resource($resource);
        abort_unless($r->canCreate(), 404);

        $model = DB::transaction(function () use ($r, $request) {
            $data = $this->payload($r, null, $request);

            return $r->model()::create($data);
        });

        return redirect()->route('admin.resource.index', $resource)
            ->with('success', __('Enregistrement créé.'));
    }

    public function show(Request $request, string $resource, int $id): View
    {
        $r = $this->resource($resource);

        return view('admin.resource.show', ['r' => $r, 'model' => $this->find($r, $id), 'fields' => $r->fields(null)]);
    }

    public function edit(Request $request, string $resource, int $id): View
    {
        $r = $this->resource($resource);
        $model = $this->find($r, $id);
        abort_unless($r->canEdit($model, $request->user()), 403);

        return view('admin.resource.form', ['r' => $r, 'model' => $model, 'fields' => $r->fields($model)]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $r = $this->resource($resource);
        $model = $this->find($r, $id);
        abort_unless($r->canEdit($model, $request->user()), 403);

        DB::transaction(fn () => $model->update($this->payload($r, $model, $request)));

        return redirect()->route('admin.resource.index', $resource)
            ->with('success', __('Modifications enregistrées.'));
    }

    public function destroy(Request $request, string $resource, int $id): RedirectResponse
    {
        $r = $this->resource($resource);
        $model = $this->find($r, $id);

        if (! $r->canDelete($model, $request->user())) {
            return back()->with('error', __('Suppression impossible : cet élément est protégé ou encore utilisé.'));
        }

        $model->delete();

        return back()->with('success', __('Élément supprimé.'));
    }

    /** Valide puis construit les données à enregistrer (champs, images, cases à cocher). */
    private function payload(Resource $r, ?Model $model, Request $request): array
    {
        $fields = $r->fields($model);
        $validated = $request->validate($r->rules($model));
        $data = [];

        foreach ($fields as $field) {
            $name = $field['name'];
            if (! empty($field['readonly'])) {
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
                default:
                    if (array_key_exists($name, $validated)) {
                        $data[$name] = $validated[$name];
                    }
            }
        }

        return $r->prepare($data, $model, $request);
    }
}
