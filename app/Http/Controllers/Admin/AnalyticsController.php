<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgencyProject;
use App\Models\Enrollment;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $n = in_array((int) $request->query('mois'), [3, 6, 12], true) ? (int) $request->query('mois') : 6;
        $months = collect(range($n - 1, 0))->map(fn ($i) => Carbon::now()->startOfMonth()->subMonths($i));
        $from = $months->first();
        $perMonth = fn ($dates) => $months->map(fn ($m) => $dates->filter(fn ($d) => $d->format('Y-m') === $m->format('Y-m'))->count())->all();

        $quotes = $user->hasPermission('quotes.manage')
            ? app('admin.resources')->get('devis')->scope(QuoteRequest::with('service'), $user)->where('created_at', '>=', $from)->get() : collect();
        $enrollments = $user->hasPermission('enrollments.manage')
            ? Enrollment::with('course')->where('created_at', '>=', $from)->get() : collect();
        $projects = $user->hasPermission('agency_projects.manage')
            ? app('admin.resources')->get('projets')->scope(AgencyProject::query(), $user)->get() : collect();

        return view('admin.analytics', [
            'n' => $n,
            'labels' => $months->map(fn ($m) => $m->translatedFormat('M'))->all(),
            'quotesTotal' => $quotes->count(),
            'quotesPerMonth' => $perMonth($quotes->pluck('created_at')),
            'acceptRate' => $quotes->count() ? round($quotes->where('status.value', 'accepted')->count() / $quotes->count() * 100) : null,
            'byService' => $quotes->groupBy(fn ($q) => $q->service?->title ?? __('Demande générale'))->map->count()->sortDesc()->take(6),
            'enrollTotal' => $enrollments->count(),
            'enrollPerMonth' => $perMonth($enrollments->pluck('created_at')),
            'byCourse' => $enrollments->groupBy(fn ($e) => $e->course?->title ?? '—')->map->count()->sortDesc()->take(6),
            'projectsByStatus' => $projects->groupBy(fn ($p) => $p->status->label())->map->count(),
            'canQuotes' => $user->hasPermission('quotes.manage'), 'canEnroll' => $user->hasPermission('enrollments.manage'),
            'canProjects' => $user->hasPermission('agency_projects.manage'),
        ]);
    }
}
