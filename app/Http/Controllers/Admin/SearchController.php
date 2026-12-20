<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\Searchable;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** Recherche globale : uniquement les modules que l'utilisateur peut consulter, dans son périmètre. */
class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $term = trim((string) $request->query('q'));
        $groups = collect();

        if (mb_strlen($term) >= 2) {
            foreach (array_keys(config('admin.resources')) as $key) {
                $r = app('admin.resources')->get($key);
                if (! in_array(Searchable::class, class_uses_recursive($r->model()), true) || ! Gate::allows('viewAny', $r->model()) || $key === 'journal') {
                    continue;
                }
                $found = $r->scope($r->model()::query(), $request->user())->search($term)->limit(5)->get()
                    ->filter(fn ($m) => Gate::allows('view', $m));
                if ($found->isNotEmpty()) {
                    $groups->push(['label' => $r->label(), 'key' => $key, 'items' => $found->map(fn ($m) => ['title' => $r->titleOf($m), 'id' => $m->getKey()])]);
                }
            }
        }

        return view('admin.search', compact('term', 'groups'));
    }
}
