<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function __invoke(): View
    {
        $departments = Department::orderBy('sort_order')
            ->with(['members' => fn ($q) => $q->public()->with('photo')->orderBy('sort_order')])
            ->get()->filter(fn ($d) => $d->members->isNotEmpty());

        return view('site.team', compact('departments'));
    }
}
