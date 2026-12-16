<?php

namespace App\Http\Controllers\Site;

use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::ofType(CategoryType::Project)->whereHas('projects', fn ($q) => $q->published())->orderBy('name')->get();
        $current = $categories->firstWhere('slug', $request->query('categorie'));

        $projects = Project::published()->with(['cover', 'category'])
            ->when($current, fn ($q) => $q->where('category_id', $current->id))
            ->search($request->query('q'))
            ->latest('published_at')->paginate(9)->withQueryString();

        return view('site.projects.index', compact('projects', 'categories', 'current'));
    }

    public function show(Project $project): View
    {
        abort_unless($project->published_at && $project->published_at->isPast(), 404);

        return view('site.projects.show', [
            'project' => $project->load(['cover', 'category', 'service', 'gallery']),
            'related' => Project::published()->whereKeyNot($project->id)
                ->when($project->category_id, fn ($q) => $q->where('category_id', $project->category_id))
                ->with('cover')->latest('published_at')->limit(3)->get(),
        ]);
    }
}
