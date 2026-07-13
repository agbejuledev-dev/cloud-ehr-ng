<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class SystemHealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $databaseStatus = 'connected';
        $httpStatus = 200;

        try {
            DB::select('SELECT 1');
        } catch (Throwable) {
            $databaseStatus = 'unavailable';
            $httpStatus = 503;
        }

        return response()->json([
            'application' => config('app.name'),
            'status' => $httpStatus === 200 ? 'healthy' : 'degraded',
            'database' => $databaseStatus,
            'timestamp' => now()->toIso8601String(),
        ], $httpStatus);
    }
}
