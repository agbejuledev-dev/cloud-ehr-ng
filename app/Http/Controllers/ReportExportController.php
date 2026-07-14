<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ReportFilterRequest;
use App\Services\AuditLogger;
use App\Services\Reporting\CsvReportExportService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends Controller
{
    public function __invoke(
        ReportFilterRequest $request,
        string $report,
        CsvReportExportService $exports,
        AuditLogger $audit,
    ): StreamedResponse {
        abort_unless($request->user()->hasPermission('reports.export'), 403);
        [$start, $end] = $request->period();

        $audit->record(
            request: $request,
            event: 'report',
            action: 'report.exported',
            user: $request->user(),
            description: sprintf('Exported %s report for %s to %s.', $report, $start->toDateString(), $end->toDateString()),
            newValues: ['report' => $report, 'start_date' => $start->toDateString(), 'end_date' => $end->toDateString()],
        );

        return $exports->download($report, $start, $end);
    }
}
