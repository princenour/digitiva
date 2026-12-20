<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** Aperçu d'un contenu non publié, réservé aux utilisateurs autorisés. */
class PreviewController extends Controller
{
    public function post(int $post): View
    {
        $p = Post::findOrFail($post);
        Gate::authorize('view', $p);
        $p->load(['cover', 'category', 'author']);

        return view('site.blog.show', ['post' => $p, 'related' => collect(), 'preview' => true]);
    }

    public function project(int $project): View
    {
        $p = Project::findOrFail($project);
        Gate::authorize('view', $p);

        return view('site.projects.show', ['project' => $p->load(['cover', 'category', 'service', 'gallery']), 'related' => collect(), 'preview' => true]);
    }
}
