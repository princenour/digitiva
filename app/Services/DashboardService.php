<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Services\CalendarService;
use App\Models\Post;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardService
{
    /**
     * Indicateurs réels, limités aux permissions et au périmètre (département) de l'utilisateur.
     * Un indicateur « filtré » (publié, en attente) affiche aussi le total en complément.
     */
    public function stats(User $user): array
    {
        $cards = [
            ['services', 'Services', 'services.manage', 'briefcase', null],
            ['realisations', 'Réalisations publiées', 'projects.manage', 'layout', fn ($q) => $q->published()],
            ['articles', 'Articles publiés', 'posts.manage', 'file', fn ($q) => $q->published()],
            ['membres', 'Membres', 'members.manage', 'users', null],
            ['formations', 'Formations', 'courses.manage', 'graduation', null],
            ['devis', 'Devis en attente', 'quotes.manage', 'inbox', fn ($q) => $q->where('status', 'new')],
        ];
        $out = [];

        foreach ($cards as [$key, $label, $perm, $icon, $filter]) {
            if (! $user->hasPermission($perm)) {
                continue;
            }
            $resource = app('admin.resources')->get($key);
            $base = fn () => $resource->scope($resource->model()::query(), $user);
            $count = $filter ? $filter($base())->count() : $base()->count();

            $out[] = [
                'key' => $key, 'label' => __($label), 'icon' => $icon, 'count' => $count,
                'total' => $filter ? $base()->count() : null,
                'url' => $key === 'devis' ? route('admin.resource.index', ['resource' => 'devis', 'status' => 'new']) : route('admin.resource.index', $key),
            ];
        }

        return $out;
    }

    /**
     * Demandes de devis et inscriptions des 6 derniers mois.
     * Regroupement fait en PHP : aucune fonction de date SQL propre à un moteur.
     */
    public function monthlySeries(User $user, int $n = 6): array
    {
        $months = collect(range($n - 1, 0))->map(fn ($i) => Carbon::now()->startOfMonth()->subMonths($i));
        $from = $months->first();

        $group = fn (Collection $dates) => $months->map(
            fn (Carbon $m) => $dates->filter(fn ($d) => $d->format('Y-m') === $m->format('Y-m'))->count()
        )->all();

        $quotes = $user->hasPermission('quotes.manage')
            ? app('admin.resources')->get('devis')->scope(QuoteRequest::query(), $user)->where('created_at', '>=', $from)->pluck('created_at') : collect();
        $enrollments = $user->hasPermission('enrollments.manage')
            ? Enrollment::where('created_at', '>=', $from)->pluck('created_at') : collect();

        return [
            'labels' => $months->map(fn ($m) => $m->translatedFormat('M Y'))->all(),
            'quotes' => $group($quotes),
            'enrollments' => $group($enrollments),
        ];
    }

    /** Panneaux métier (chacun n'apparaît que si l'utilisateur a le droit de voir les données). */
    public function panels(User $user): array
    {
        $res = app('admin.resources');
        $p = [];

        if ($user->hasPermission('agency_projects.manage')) {
            $p['projects'] = $res->get('projets')->scope(\App\Models\AgencyProject::query(), $user)->get()->groupBy(fn ($x) => $x->status->label())->map->count();
        }
        if ($user->hasPermission('tasks.manage')) {
            $mine = \App\Models\Task::where('assignee_id', $user->id);
            $p['tasks'] = [
                'todo' => (clone $mine)->where('status', 'todo')->count(),
                'doing' => (clone $mine)->whereIn('status', ['in_progress', 'review'])->count(),
                'late' => (clone $mine)->where('status', '!=', 'done')->where('due_on', '<', now()->toDateString())->count(),
            ];
        }
        if (array_intersect(['tasks.manage', 'agency_projects.manage', 'invoices.manage', 'quotes.manage'], $user->role?->permissions() ?? []) && $user->hasPermission('dashboard.view')) {
            $p['deadlines'] = app(CalendarService::class)->events($user, now(), now()->addDays(14))->take(6);
        }
        if ($user->hasPermission('quotes.manage')) {
            $p['quotes'] = $res->get('devis')->scope(QuoteRequest::query(), $user)->latest()->limit(5)->get();
        }
        if ($user->hasPermission('finance.view')) {
            $from = now()->startOfMonth()->toDateString();
            $p['revenue'] = [
                'received' => (float) \App\Models\Payment::whereDate('paid_on', '>=', $from)->sum('amount'),
                'outstanding' => (float) \App\Models\Invoice::where('status', 'sent')->withSum('payments', 'amount')->get()->sum(fn ($i) => max(0, $i->amount - $i->payments_sum_amount)),
                'overdue' => \App\Models\Invoice::overdue()->count(),
            ];
        }
        if ($user->hasPermission('activity.view')) {
            $p['team'] = \App\Models\ActivityLog::with('user')->latest('created_at')->limit(6)->get();
        }

        return $p;
    }

    /** Fil d'activité fusionné (devis, inscriptions, articles). */
    public function recentActivity(User $user, int $limit = 8): Collection
    {
        $items = collect();

        if ($user->hasPermission('quotes.manage')) {
            $quoteRes = app('admin.resources')->get('devis');
            $quoteRes->scope(QuoteRequest::query(), $user)->latest()->limit($limit)->get()->each(fn ($q) => $items->push([
                'at' => $q->created_at, 'text' => __('Demande de devis de :name', ['name' => $q->name]),
                'url' => route('admin.resource.show', ['resource' => 'devis', 'id' => $q->id]),
            ]));
        }
        if ($user->hasPermission('enrollments.manage')) {
            Enrollment::with('course')->latest()->limit($limit)->get()->each(fn ($e) => $items->push([
                'at' => $e->created_at,
                'text' => __(':name s\'inscrit à :course', ['name' => $e->full_name, 'course' => $e->course?->title]),
                'url' => route('admin.resource.show', ['resource' => 'inscriptions', 'id' => $e->id]),
            ]));
        }
        if ($user->hasPermission('posts.manage')) {
            Post::latest('updated_at')->limit($limit)->get()->each(fn ($p) => $items->push([
                'at' => $p->updated_at, 'text' => __('Article « :title » mis à jour', ['title' => $p->title]),
                'url' => route('admin.resource.edit', ['resource' => 'articles', 'id' => $p->id]),
            ]));
        }

        return $items->sortByDesc('at')->take($limit)->values();
    }
}
