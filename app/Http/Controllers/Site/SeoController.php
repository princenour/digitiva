<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AcademyCourse;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $xml = Cache::remember('sitemap.xml', 3600, function () {
            $urls = collect([
                [route('home'), null], [route('services.index'), null], [route('projects.index'), null],
                [route('blog.index'), null], [route('academy.index'), null], [route('team'), null], [route('contact'), null],
            ]);
            Service::published()->get()->each(fn ($m) => $urls->push([route('services.show', $m), $m->updated_at]));
            Project::published()->get()->each(fn ($m) => $urls->push([route('projects.show', $m), $m->updated_at]));
            Post::published()->get()->each(fn ($m) => $urls->push([route('blog.show', $m), $m->updated_at]));
            AcademyCourse::all()->each(fn ($m) => $urls->push([route('academy.show', $m), $m->updated_at]));

            return view('site.sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $body = "User-agent: *\nDisallow: /admin\nDisallow: /connexion\nAllow: /\n\nSitemap: ".route('sitemap')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
