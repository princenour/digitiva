<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __invoke(Request $request, NotificationService $notifications): View
    {
        return view('admin.notifications', ['items' => $notifications->items($request->user())]);
    }
}
