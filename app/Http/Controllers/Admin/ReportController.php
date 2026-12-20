<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AgencyProject, Client, Enrollment, Expense, Invoice, Payment, QuoteRequest, Task};
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Exports CSV : droit `reports.view` + droit sur les données exportées, périmètre respecté. */
class ReportController extends Controller
{
    /** @return array<string, array{label:string, permission:string, resource:?string, query:\Closure, headers:array, row:\Closure}> */
    private function reports(): array
    {
        $m = fn ($v) => (string) $v;

        return [
            'devis' => ['label' => __('Demandes de devis'), 'permission' => 'quotes.manage', 'resource' => 'devis',
                'query' => fn () => QuoteRequest::with('service'),
                'headers' => [__('Date'), __('Nom'), __('E-mail'), __('Service'), __('Budget'), __('Statut')],
                'row' => fn ($q) => [$q->created_at->format('Y-m-d'), $q->name, $q->email, $q->service?->title, $q->budget, $q->status->label()]],
            'clients' => ['label' => __('Clients'), 'permission' => 'clients.manage', 'resource' => null,
                'query' => fn () => Client::query(),
                'headers' => [__('Nom'), __('Organisation'), __('E-mail'), __('Téléphone'), __('Statut')],
                'row' => fn ($c) => [$c->name, $c->company, $c->email, $c->phone, $c->status->label()]],
            'projets' => ['label' => __('Projets'), 'permission' => 'agency_projects.manage', 'resource' => 'projets',
                'query' => fn () => AgencyProject::with('client'),
                'headers' => [__('Titre'), __('Client'), __('Statut'), __('Échéance'), __('Budget (FCFA)')],
                'row' => fn ($p) => [$p->title, $p->client?->displayName(), $p->status->label(), $p->deadline_on?->format('Y-m-d'), $p->budget]],
            'taches' => ['label' => __('Tâches'), 'permission' => 'tasks.manage', 'resource' => 'taches',
                'query' => fn () => Task::with(['project', 'assignee']),
                'headers' => [__('Titre'), __('Projet'), __('Assignée à'), __('Statut'), __('Priorité'), __('Échéance')],
                'row' => fn ($t) => [$t->title, $t->project?->title, $t->assignee?->name, $t->status->label(), $t->priority->label(), $t->due_on?->format('Y-m-d')]],
            'factures' => ['label' => __('Factures'), 'permission' => 'invoices.manage', 'resource' => null,
                'query' => fn () => Invoice::with('client')->withSum('payments', 'amount'),
                'headers' => [__('Numéro'), __('Client'), __('Émission'), __('Échéance'), __('Montant (FCFA)'), __('Payé (FCFA)'), __('Statut')],
                'row' => fn ($i) => [$i->number, $i->client?->displayName(), $i->issued_on->format('Y-m-d'), $i->due_on->format('Y-m-d'), $i->amount, $i->payments_sum_amount ?? 0, $i->isOverdue() ? __('En retard') : $i->status->label()]],
            'paiements' => ['label' => __('Paiements'), 'permission' => 'payments.manage', 'resource' => null,
                'query' => fn () => Payment::with('invoice'),
                'headers' => [__('Date'), __('Facture'), __('Montant (FCFA)'), __('Moyen'), __('Référence')],
                'row' => fn ($p) => [$p->paid_on->format('Y-m-d'), $p->invoice?->number, $p->amount, $p->method->label(), $p->reference]],
            'depenses' => ['label' => __('Dépenses'), 'permission' => 'expenses.manage', 'resource' => null,
                'query' => fn () => Expense::query(),
                'headers' => [__('Date'), __('Libellé'), __('Catégorie'), __('Montant (FCFA)')],
                'row' => fn ($e) => [$e->spent_on->format('Y-m-d'), $e->label, $e->category->label(), $e->amount]],
            'inscriptions' => ['label' => __('Inscriptions Academy'), 'permission' => 'enrollments.manage', 'resource' => null,
                'query' => fn () => Enrollment::with('course'),
                'headers' => [__('Date'), __('Nom'), __('E-mail'), __('Formation'), __('Statut')],
                'row' => fn ($e) => [$e->created_at->format('Y-m-d'), $e->full_name, $e->email, $e->course?->title, $e->status->label()]],
        ];
    }

    public function index(Request $request): View
    {
        $available = collect($this->reports())->filter(fn ($r) => $request->user()->hasPermission($r['permission']));

        return view('admin.reports', ['reports' => $available]);
    }

    public function export(Request $request, string $report): StreamedResponse
    {
        $def = $this->reports()[$report] ?? abort(404);
        abort_unless($request->user()->hasPermission($def['permission']), 403);

        $data = $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);
        $query = ($def['query'])();
        if ($def['resource']) {
            $query = app('admin.resources')->get($def['resource'])->scope($query, $request->user());
        }
        $query->when($data['from'] ?? null, fn ($q, $v) => $q->whereDate($q->getModel()->qualifyColumn('created_at'), '>=', $v))
              ->when($data['to'] ?? null, fn ($q, $v) => $q->whereDate($q->getModel()->qualifyColumn('created_at'), '<=', $v));

        ActivityLogger::log('exported', null, __('Export CSV : :r', ['r' => $def['label']]), $def['label']);

        // Une cellule commençant par = + - @ serait interprétée comme une formule par Excel : on la neutralise.
        $safe = fn ($v) => is_string($v) && $v !== '' && str_contains('=+-@', $v[0]) ? "'".$v : $v;

        return response()->streamDownload(function () use ($query, $def, $safe) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $def['headers'], ';');
            $query->orderBy('id')->chunk(200, function ($rows) use ($out, $def, $safe) {
                foreach ($rows as $row) {
                    fputcsv($out, array_map($safe, ($def['row'])($row)), ';');
                }
            });
            fclose($out);
        }, 'digitiva-'.$report.'-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
