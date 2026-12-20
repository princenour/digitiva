<?php

namespace App\Services;

use App\Models\AgencyProject;
use App\Models\Enrollment;
use App\Models\Invoice;
use App\Models\QuoteRequest;
use App\Models\Task;
use App\Models\User;

/**
 * Éléments à traiter, calculés en direct depuis la base (aucune donnée stockée ni inventée),
 * limités aux permissions et au périmètre de l'utilisateur.
 */
class NotificationService
{
    private array $cache = [];

    /** @return list<array{key:string,label:string,count:int,url:string,icon:string,tone:string}> */
    public function items(User $user): array
    {
        return $this->cache[$user->id] ??= $this->build($user);
    }

    public function counts(User $user): array
    {
        $by = collect($this->items($user))->pluck('count', 'key');

        return [
            'quotes' => (int) ($by['quotes'] ?? 0),
            'enrollments' => (int) ($by['enrollments'] ?? 0),
            'total' => (int) $by->sum(),
        ];
    }

    private function build(User $user): array
    {
        $res = app('admin.resources');
        $out = [];
        $add = function (string $key, string $label, int $count, string $url, string $icon, string $tone) use (&$out) {
            if ($count > 0) {
                $out[] = compact('key', 'label', 'count', 'url', 'icon', 'tone');
            }
        };

        if ($user->hasPermission('quotes.manage')) {
            $n = $res->get('devis')->scope(QuoteRequest::query(), $user)->where('status', 'new')->count();
            $add('quotes', trans_choice('{1} :count nouvelle demande de devis|[2,*] :count nouvelles demandes de devis', $n, ['count' => $n]),
                $n, route('admin.resource.index', ['resource' => 'devis', 'status' => 'new']), 'inbox', 'warning');
        }
        if ($user->hasPermission('enrollments.manage')) {
            $n = Enrollment::where('status', 'pending')->count();
            $add('enrollments', trans_choice('{1} :count inscription à valider|[2,*] :count inscriptions à valider', $n, ['count' => $n]),
                $n, route('admin.resource.index', ['resource' => 'inscriptions', 'status' => 'pending']), 'clipboard', 'warning');
        }
        if ($user->hasPermission('tasks.manage')) {
            $n = Task::where('assignee_id', $user->id)->where('status', '!=', 'done')->where('due_on', '<', now()->toDateString())->count();
            $add('tasks', trans_choice('{1} :count de vos tâches est en retard|[2,*] :count de vos tâches sont en retard', $n, ['count' => $n]),
                $n, route('admin.resource.index', ['resource' => 'taches', 'mine' => 1, 'due' => 'overdue']), 'check-square', 'danger');
        }
        if ($user->hasPermission('agency_projects.manage')) {
            $n = $res->get('projets')->scope(AgencyProject::query(), $user)->whereNotIn('status', ['completed', 'cancelled'])->where('deadline_on', '<', now()->toDateString())->count();
            $add('projects', trans_choice('{1} :count projet a dépassé son échéance|[2,*] :count projets ont dépassé leur échéance', $n, ['count' => $n]),
                $n, route('admin.resource.index', 'projets'), 'folder', 'danger');
        }
        if ($user->hasPermission('invoices.manage')) {
            $n = Invoice::overdue()->count();
            $add('invoices', trans_choice('{1} :count facture est en retard de paiement|[2,*] :count factures sont en retard de paiement', $n, ['count' => $n]),
                $n, route('admin.resource.index', ['resource' => 'factures', 'status' => 'overdue']), 'receipt', 'danger');
        }

        return $out;
    }
}
