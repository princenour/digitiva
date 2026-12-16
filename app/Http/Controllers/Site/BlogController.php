<?php

namespace App\Http\Controllers\Site;

use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::ofType(CategoryType::Post)->whereHas('posts', fn ($q) => $q->published())->orderBy('name')->get();
        $current = $categories->firstWhere('slug', $request->query('categorie'));

        $posts = Post::published()->with(['cover', 'category', 'author'])
            ->when($current, fn ($q) => $q->where('category_id', $current->id))
            ->search($request->query('q'))
            ->latest('published_at')->paginate(9)->withQueryString();

        return view('site.blog.index', compact('posts', 'categories', 'current'));
    }

    public function show(Post $post): View
    {
        // Brouillons et articles programmés : 404 pour le public.
        abort_unless(Post::published()->whereKey($post->id)->exists(), 404);

        $post->load(['cover', 'category', 'author']);

        return view('site.blog.show', ['post' => $post, 'related' => $post->related(3)->load('cover')]);
    }
}
