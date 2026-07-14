<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Dashboard\RoleDashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, RoleDashboardService $dashboardService): View
    {
        $user = $request->user()->refresh()->load(['department', 'roles']);

        return view('dashboard.index', [
            'user' => $user,
            'dashboard' => $dashboardService->build($user),
        ]);
    }
}
