<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Post;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardService
{
    /** Cartes de statistiques visibles selon les permissions (et le périmètre) de l'utilisateur. */
    public function stats(User $user): array
    {
        $cards = [
            ['membres', 'Membres', 'members.manage'],
            ['services', 'Services', 'services.manage'],
            ['realisations', 'Projets', 'projects.manage'],
            ['articles', 'Articles', 'posts.manage'],
            ['inscriptions', 'Inscriptions', 'enrollments.manage'],
            ['devis', 'Demandes de devis', 'quotes.manage'],
        ];
        $out = [];

        foreach ($cards as [$key, $label, $perm]) {
            if (! $user->hasPermission($perm)) {
                continue;
            }
            $resource = app('admin.resources')->get($key);
            $count = $resource->scope($resource->model()::query(), $user)->count();
            $out[] = ['key' => $key, 'label' => __($label), 'count' => $count];
        }

        return $out;
    }

    /**
     * Demandes de devis et inscriptions des 6 derniers mois.
     * Regroupement fait en PHP : aucune fonction de date SQL propre à un moteur.
     */
    public function monthlySeries(User $user): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => Carbon::now()->startOfMonth()->subMonths($i));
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
