<?php

declare(strict_types=1);

namespace App\Services\Audit;

use Carbon\CarbonImmutable;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class AuditLogExportService
{
    public function __construct(private readonly AuditLogQueryService $queries) {}

    /** @param  array<string, string|null>  $filters */
    public function download(CarbonImmutable $start, CarbonImmutable $end, array $filters): StreamedResponse
    {
        $filename = sprintf('cloudehr-audit-%s-to-%s.csv', $start->format('Ymd'), $end->format('Ymd'));
        $limit = max(1, (int) config('audit.export_row_limit', 100000));

        return response()->streamDownload(function () use ($start, $end, $filters, $limit): void {
            $handle = fopen('php://output', 'wb');
            abort_if($handle === false, 500, 'Unable to generate audit export.');

            fputcsv($handle, [
                'Timestamp', 'Actor staff ID', 'Actor name', 'Event', 'Action', 'Subject public ID',
                'Description', 'IP address', 'Browser', 'HTTP method', 'Route', 'Status code',
            ], ',', '"', '');

            $count = 0;
            foreach ($this->queries->builder($start, $end, $filters)->reorder('id')->lazyById(500) as $log) {
                if ($count >= $limit) {
                    break;
                }

                fputcsv($handle, array_map($this->safeCell(...), [
                    $log->created_at?->toIso8601String(),
                    $log->user?->staff_id,
                    $log->user?->name ?? 'System / unauthenticated',
                    $log->event,
                    $log->action,
                    $log->subject_public_id,
                    $log->description,
                    $log->ip_address,
                    $log->browser,
                    $log->http_method,
                    $log->route_name,
                    $log->status_code,
                ]), ',', '"', '');

                $count++;
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function safeCell(mixed $value): string
    {
        $cell = trim((string) ($value ?? ''));

        return preg_match('/^[=+\-@]/', $cell) === 1 ? "'".$cell : $cell;
    }
}
