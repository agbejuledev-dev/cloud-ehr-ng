<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ReportFilterRequest;
use App\Services\Reporting\CsvReportExportService;
use App\Services\Reporting\OperationalReportService;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(
        ReportFilterRequest $request,
        OperationalReportService $reports,
        CsvReportExportService $exports,
    ): View {
        [$start, $end] = $request->period();

        return view('reports.index', [
            'report' => $reports->build($start, $end),
            'exports' => $exports->availableReports(),
            'filters' => [
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'preset' => $request->input('preset', $request->filled('start_date') ? '' : '30'),
            ],
        ]);
    }
}
