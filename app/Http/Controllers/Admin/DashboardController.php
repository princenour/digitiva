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

        return view('admin.dashboard', [
            'stats' => $dashboard->stats($user),
            'series' => $dashboard->monthlySeries($user),
            'activity' => $dashboard->recentActivity($user),
        ]);
    }
}
