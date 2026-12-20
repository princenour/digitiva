<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardService $dashboard): View
    {
        $user = $request->user();
        $n = in_array((int) $request->query('mois'), [3, 6, 12], true) ? (int) $request->query('mois') : 6;

        return view('admin.dashboard', [
            'stats' => $dashboard->stats($user),
            'series' => $dashboard->monthlySeries($user, $n),
            'months' => $n,
            'panels' => $dashboard->panels($user),
            'activity' => $dashboard->recentActivity($user),
        ]);
    }
}
