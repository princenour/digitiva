<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('site.services.index', [
            'services' => Service::published()->with(['cover', 'department'])->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Service $service): View
    {
        abort_unless($service->is_published, 404);

        return view('site.services.show', [
            'service' => $service->load(['cover', 'department', 'category']),
            'projects' => $service->projects()->published()->with('cover')->latest('published_at')->limit(3)->get(),
            'others' => Service::published()->whereKeyNot($service->id)->orderBy('sort_order')->limit(3)->get(),
        ]);
    }
}
