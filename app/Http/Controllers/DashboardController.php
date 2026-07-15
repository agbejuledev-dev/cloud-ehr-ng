<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Performance\DashboardCacheService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardCacheService $dashboardCache): View
    {
        $user = $request->user()->refresh()->load(['department', 'roles']);
        $payload = $dashboardCache->build($user);

        return view('dashboard.index', [
            'user' => $user,
            'dashboard' => $payload['dashboard'],
            'trend' => $payload['trend'],
        ]);
    }
}
