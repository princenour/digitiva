<?php

namespace App\Services;

use App\Models\AcademyCourse;
use App\Models\AgencyProject;
use App\Models\Invoice;
use App\Models\QuoteRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/** Échéances réelles de la période, limitées aux permissions et au périmètre de l'utilisateur. */
class CalendarService
{
    /** @return Collection<int, array{date:string,type:string,title:string,url:string,tone:string}> */
    public function events(User $user, Carbon $from, Carbon $to): Collection
    {
        $res = app('admin.resources');
        $a = $from->toDateString();
        $b = $to->toDateString();
        $ev = collect();
        $add = fn (string $date, string $type, string $title, string $url, string $tone) => $ev->push(compact('date', 'type', 'title', 'url', 'tone'));

        if ($user->hasPermission('tasks.manage')) {
            $res->get('taches')->scope(Task::query(), $user)->where('status', '!=', 'done')->whereDate('due_on', '>=', $a)->whereDate('due_on', '<=', $b)->get()
                ->each(fn ($t) => $add($t->due_on->toDateString(), __('Tâche'), $t->title, route('admin.resource.show', ['taches', $t->id]), $t->isOverdue() ? 'danger' : 'info'));
        }
        if ($user->hasPermission('agency_projects.manage')) {
            $res->get('projets')->scope(AgencyProject::query(), $user)->whereNotIn('status', ['completed', 'cancelled'])->whereDate('deadline_on', '>=', $a)->whereDate('deadline_on', '<=', $b)->get()
                ->each(fn ($p) => $add($p->deadline_on->toDateString(), __('Échéance projet'), $p->title, route('admin.resource.show', ['projets', $p->id]), $p->isLate() ? 'danger' : 'warning'));
        }
        if ($user->hasPermission('invoices.manage')) {
            Invoice::where('status', 'sent')->whereDate('due_on', '>=', $a)->whereDate('due_on', '<=', $b)->get()
                ->each(fn ($i) => $add($i->due_on->toDateString(), __('Échéance facture'), $i->number, route('admin.resource.show', ['factures', $i->id]), $i->isOverdue() ? 'danger' : 'warning'));
        }
        if ($user->hasPermission('quotes.manage')) {
            $res->get('devis')->scope(QuoteRequest::query(), $user)->whereDate('follow_up_on', '>=', $a)->whereDate('follow_up_on', '<=', $b)->get()
                ->each(fn ($q) => $add($q->follow_up_on->toDateString(), __('Relance'), $q->name, route('admin.resource.show', ['devis', $q->id]), 'info'));
        }
        if ($user->hasPermission('courses.manage')) {
            AcademyCourse::whereDate('starts_at', '>=', $a)->whereDate('starts_at', '<=', $b)->get()
                ->each(fn ($c) => $add(Carbon::parse($c->starts_at)->toDateString(), __('Début de formation'), $c->title, route('admin.resource.show', ['formations', $c->id]), 'success'));
        }

        return $ev->sortBy('date')->values();
    }
}
