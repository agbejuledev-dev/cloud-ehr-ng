<?php

declare(strict_types=1);

namespace App\Services\Audit;

use App\Models\AuditLog;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

final class AuditLogQueryService
{
    /** @param  array<string, string|null>  $filters */
    public function builder(CarbonImmutable $start, CarbonImmutable $end, array $filters): Builder
    {
        $query = AuditLog::query()
            ->with('user:id,public_id,staff_id,name,email')
            ->whereBetween('created_at', [$start, $end]);

        if (filled($filters['q'] ?? null)) {
            $term = '%'.addcslashes((string) $filters['q'], '%_\\').'%';
            $query->where(function (Builder $query) use ($term): void {
                $query
                    ->where('action', 'like', $term)
                    ->orWhere('event', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('route_name', 'like', $term)
                    ->orWhere('ip_address', 'like', $term)
                    ->orWhere('subject_public_id', 'like', $term)
                    ->orWhereHas('user', function (Builder $userQuery) use ($term): void {
                        $userQuery
                            ->where('name', 'like', $term)
                            ->orWhere('staff_id', 'like', $term)
                            ->orWhere('email', 'like', $term);
                    });
            });
        }

        if (filled($filters['event'] ?? null)) {
            $query->where('event', $filters['event']);
        }

        if (filled($filters['action'] ?? null)) {
            $query->where('action', $filters['action']);
        }

        if (filled($filters['user'] ?? null)) {
            $query->whereHas('user', fn (Builder $userQuery): Builder => $userQuery->where('public_id', $filters['user']));
        }

        if (filled($filters['method'] ?? null)) {
            $query->where('http_method', $filters['method']);
        }

        match ($filters['status_group'] ?? null) {
            'success' => $query->where(function (Builder $statusQuery): void {
                $statusQuery->whereNull('status_code')->orWhere('status_code', '<', 400);
            }),
            'client_error' => $query->whereBetween('status_code', [400, 499]),
            'server_error' => $query->where('status_code', '>=', 500),
            default => null,
        };

        return $query->latest('created_at')->latest('id');
    }

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, AuditLog>
     */
    public function paginate(CarbonImmutable $start, CarbonImmutable $end, array $filters): LengthAwarePaginator
    {
        return $this->builder($start, $end, $filters)
            ->paginate(30)
            ->withQueryString();
    }

    /** @return Collection<int, User> */
    public function users(): Collection
    {
        return User::query()
            ->whereHas('auditLogs')
            ->orderBy('name')
            ->get(['id', 'public_id', 'staff_id', 'name']);
    }

    /** @return Collection<int, string> */
    public function events(): Collection
    {
        return AuditLog::query()->whereNotNull('event')->distinct()->orderBy('event')->pluck('event');
    }

    /** @return Collection<int, string> */
    public function actions(): Collection
    {
        return AuditLog::query()->whereNotNull('action')->distinct()->orderBy('action')->pluck('action');
    }
}
