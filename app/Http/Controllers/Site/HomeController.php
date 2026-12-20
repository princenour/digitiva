<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AcademyCourse;
use App\Models\Member;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        // Mis en cache 10 min ; invalidé dès qu'un contenu public change (trait ClearsPublicCache).
        $data = Cache::remember('home.data', 600, fn () => [
            'services' => Service::published()->with('cover')->orderBy('sort_order')->limit(6)->get(),
            'projects' => Project::published()->with(['cover', 'category'])->orderByDesc('is_featured')->latest('published_at')->limit(6)->get(),
            'members' => Member::public()->with(['photo', 'department'])->orderBy('sort_order')->limit(8)->get(),
            'courses' => AcademyCourse::open()->orderBy('starts_at')->limit(3)->get(),
            'posts' => Post::published()->with(['cover', 'category'])->latest('published_at')->limit(3)->get(),
            'testimonials' => Testimonial::published()->orderBy('sort_order')->limit(6)->get(),
        ]);

        return view('site.home', $data);
    }
}
