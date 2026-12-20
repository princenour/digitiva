<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Post, Project, Service, Setting, Testimonial};
use App\Services\ActivityLogger;
use App\Support\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function overview(Request $request): View
    {
        $u = $request->user();
        $blocks = collect([
            ['services', 'services.manage', 'briefcase', __('Services'), Service::count(), null],
            ['realisations', 'projects.manage', 'layout', __('Réalisations'), Project::count(), Project::published()->count().' '.__('publiée(s)')],
            ['articles', 'posts.manage', 'file', __('Articles'), Post::count(), Post::published()->count().' '.__('publié(s)')],
            ['temoignages', 'testimonials.manage', 'edit', __('Témoignages'), Testimonial::count(), null],
        ])->filter(fn ($b) => $u->hasPermission($b[1]));

        return view('admin.site.overview', ['blocks' => $blocks]);
    }

    public function content(): View
    {
        $defs = SiteContent::definitions();

        return view('admin.site.content', ['defs' => $defs, 'values' => collect($defs)->map(fn ($d, $k) => Setting::get($k, ''))]);
    }

    public function update(Request $request): RedirectResponse
    {
        $defs = SiteContent::definitions();
        $data = $request->validate(collect($defs)->map(fn ($d) => ['nullable', 'string', 'max:'.$d['max']])->all());
        foreach ($data as $k => $v) {
            Setting::put($k, $v, 'content');
        }
        ActivityLogger::log('updated', null, __('Contenu du site mis à jour'), __('Contenu du site'));

        return back()->with('success', __('Contenu du site enregistré.'));
    }
}
