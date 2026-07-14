<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\AuditLogFilterRequest;
use App\Services\Audit\AuditLogExportService;
use App\Services\AuditLogger;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogExportController extends Controller
{
    public function __invoke(
        AuditLogFilterRequest $request,
        AuditLogExportService $exports,
        AuditLogger $audit,
    ): StreamedResponse {
        abort_unless($request->user()->hasPermission('audit_logs.export'), 403);
        [$start, $end] = $request->period();
        $filters = $request->filters();

        $audit->record(
            request: $request,
            event: 'audit',
            action: 'audit_log.exported',
            user: $request->user(),
            description: sprintf('Exported audit activity from %s to %s.', $start->toDateString(), $end->toDateString()),
            newValues: ['filters' => $filters, 'start_date' => $start->toDateString(), 'end_date' => $end->toDateString()],
        );

        return $exports->download($start, $end, $filters);
    }
}
