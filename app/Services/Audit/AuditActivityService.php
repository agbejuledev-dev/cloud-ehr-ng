<?php

declare(strict_types=1);

namespace App\Services\Audit;

use App\Models\AuditLog;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class AuditActivityService
{
    /** @return array<string, int> */
    public function summary(CarbonImmutable $start, CarbonImmutable $end): array
    {
        $base = AuditLog::query()->whereBetween('created_at', [$start, $end]);

        return [
            'total' => (clone $base)->count(),
            'successful' => (clone $base)->where(function (Builder $query): void {
                $query->whereNull('status_code')->orWhere('status_code', '<', 400);
            })->count(),
            'failed' => (clone $base)->where(function (Builder $query): void {
                $query->where('status_code', '>=', 400)->orWhere('action', 'authentication.login_failed');
            })->count(),
            'changes' => (clone $base)->where(function (Builder $query): void {
                $query
                    ->where('action', 'like', '%.created')
                    ->orWhere('action', 'like', '%.updated')
                    ->orWhere('action', 'like', '%.deleted')
                    ->orWhere('action', 'like', '%.dispensed')
                    ->orWhere('action', 'like', '%.verified');
            })->count(),
            'unique_users' => (clone $base)->whereNotNull('user_id')->distinct('user_id')->count('user_id'),
            'unique_ips' => (clone $base)->whereNotNull('ip_address')->distinct('ip_address')->count('ip_address'),
        ];
    }

    /** @return array<int, array{date: string, label: string, total: int, failed: int}> */
    public function dailySeries(int $days = 14): array
    {
        $days = max(1, min(31, $days));
        $start = CarbonImmutable::today()->subDays($days - 1)->startOfDay();
        $end = CarbonImmutable::today()->endOfDay();

        $logs = AuditLog::query()
            ->whereBetween('created_at', [$start, $end])
            ->get(['created_at', 'status_code', 'action'])
            ->groupBy(fn (AuditLog $log): string => $log->created_at->toDateString());

        $series = [];
        for ($offset = 0; $offset < $days; $offset++) {
            $date = $start->addDays($offset);
            /** @var Collection<int, AuditLog> $dayLogs */
            $dayLogs = $logs->get($date->toDateString(), collect());
            $series[] = [
                'date' => $date->toDateString(),
                'label' => $date->format('d M'),
                'total' => $dayLogs->count(),
                'failed' => $dayLogs->filter(fn (AuditLog $log): bool => ($log->status_code ?? 200) >= 400 || $log->action === 'authentication.login_failed')->count(),
            ];
        }

        return $series;
    }

    /** @return Collection<int, object> */
    public function topActions(CarbonImmutable $start, CarbonImmutable $end): Collection
    {
        return AuditLog::query()
            ->selectRaw('action, COUNT(*) as total')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('action')
            ->orderByDesc('total')
            ->limit(8)
            ->get();
    }

    /** @return Collection<int, AuditLog> */
    public function securityAlerts(): Collection
    {
        return AuditLog::query()
            ->with('user:id,public_id,staff_id,name')
            ->where(function (Builder $query): void {
                $query
                    ->where('status_code', '>=', 400)
                    ->orWhere('action', 'authentication.login_failed')
                    ->orWhere('action', 'like', '%.deleted')
                    ->orWhere('action', 'like', '%.deactivated')
                    ->orWhere('action', 'audit_log.exported');
            })
            ->latest('created_at')
            ->limit(8)
            ->get();
    }
}
