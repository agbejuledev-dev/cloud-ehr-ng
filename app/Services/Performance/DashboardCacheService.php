<?php

declare(strict_types=1);

namespace App\Services\Performance;

use App\Models\User;
use App\Services\Dashboard\RoleDashboardService;
use App\Services\Reporting\DashboardTrendService;
use Illuminate\Support\Facades\Cache;

final class DashboardCacheService
{
    public function __construct(
        private readonly RoleDashboardService $dashboardService,
        private readonly DashboardTrendService $trendService,
    ) {}

    /** @return array{dashboard: array<string, mixed>, trend: array<string, mixed>} */
    public function build(User $user): array
    {
        return Cache::remember(
            $this->key($user),
            now()->addSeconds(max(1, (int) config('performance.dashboard_cache_seconds', 20))),
            fn (): array => [
                'dashboard' => $this->dashboardService->build($user),
                'trend' => $this->trendService->build($user),
            ],
        );
    }

    public function forget(User $user): void
    {
        Cache::forget($this->key($user));
    }

    public function key(User $user): string
    {
        return 'performance:dashboard:user:'.$user->getKey();
    }
}
