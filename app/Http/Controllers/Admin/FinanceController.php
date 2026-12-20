<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/** Vue d'ensemble financière : tous les montants viennent de la base (factures, paiements, dépenses). */
class FinanceController extends Controller
{
    public function __invoke(Request $request): View
    {
        $valid = fn ($v) => is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) ? Carbon::parse($v) : null;
        $from = $valid($request->query('from')) ?? now()->startOfYear();
        $to = $valid($request->query('to')) ?? now();
        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }
        $range = [$from->toDateString(), $to->toDateString()];

        $open = Invoice::where('status', 'sent')->withSum('payments', 'amount')->get();
        $balance = fn ($i) => max(0, (float) $i->amount - (float) $i->payments_sum_amount);

        $totals = [
            'invoiced' => (float) Invoice::whereIn('status', ['sent', 'paid'])->whereDate('issued_on', '>=', $range[0])->whereDate('issued_on', '<=', $range[1])->sum('amount'),
            'received' => (float) Payment::whereDate('paid_on', '>=', $range[0])->whereDate('paid_on', '<=', $range[1])->sum('amount'),
            'expenses' => (float) Expense::whereDate('spent_on', '>=', $range[0])->whereDate('spent_on', '<=', $range[1])->sum('amount'),
            'outstanding' => (float) $open->sum($balance),
            'overdue' => (float) $open->filter(fn ($i) => $i->due_on->isPast() && ! $i->due_on->isToday())->sum($balance),
        ];
        $totals['net'] = $totals['received'] - $totals['expenses'];

        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $pay = Payment::where('paid_on', '>=', $months->first()->toDateString())->get(['amount', 'paid_on']);
        $exp = Expense::where('spent_on', '>=', $months->first()->toDateString())->get(['amount', 'spent_on']);
        $series = [
            'labels' => $months->map(fn ($m) => $m->translatedFormat('M'))->all(),
            'received' => $months->map(fn ($m) => (float) $pay->filter(fn ($p) => $p->paid_on->format('Y-m') === $m->format('Y-m'))->sum('amount'))->all(),
            'expenses' => $months->map(fn ($m) => (float) $exp->filter(fn ($p) => $p->spent_on->format('Y-m') === $m->format('Y-m'))->sum('amount'))->all(),
        ];

        $byCategory = Expense::whereDate('spent_on', '>=', $range[0])->whereDate('spent_on', '<=', $range[1])->get()->groupBy(fn ($e) => $e->category->label())
            ->map(fn ($g) => (float) $g->sum('amount'))->sortDesc();

        return view('admin.finance', [
            'totals' => $totals, 'series' => $series, 'byCategory' => $byCategory, 'from' => $from, 'to' => $to,
            'recent' => Payment::with('invoice.client')->latest('paid_on')->limit(6)->get(),
            'overdueInvoices' => $open->filter(fn ($i) => $i->due_on->isPast() && ! $i->due_on->isToday())->load('client')->take(6),
            'hasData' => Invoice::exists() || Payment::exists() || Expense::exists(),
        ]);
    }
}
