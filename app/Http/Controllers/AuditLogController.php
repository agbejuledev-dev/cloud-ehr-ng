<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\AuditLogFilterRequest;
use App\Models\AuditLog;
use App\Services\Audit\AuditActivityService;
use App\Services\Audit\AuditLogQueryService;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(
        AuditLogFilterRequest $request,
        AuditLogQueryService $queries,
        AuditActivityService $activity,
        AuditLogger $audit,
    ): View {
        [$start, $end] = $request->period();
        $filters = $request->filters();

        $view = view('audit.index', [
            'logs' => $queries->paginate($start, $end, $filters),
            'users' => $queries->users(),
            'events' => $queries->events(),
            'actions' => $queries->actions(),
            'summary' => $activity->summary($start, $end),
            'dailySeries' => $activity->dailySeries(),
            'topActions' => $activity->topActions($start, $end),
            'securityAlerts' => $activity->securityAlerts(),
            'start' => $start,
            'end' => $end,
            'filters' => $filters,
        ]);

        $audit->record(
            request: $request,
            event: 'audit',
            action: 'audit_log.list_viewed',
            user: $request->user(),
            description: sprintf('Viewed audit activity from %s to %s.', $start->toDateString(), $end->toDateString()),
            newValues: ['filters' => $filters, 'start_date' => $start->toDateString(), 'end_date' => $end->toDateString()],
        );

        return $view;
    }

    public function show(Request $request, AuditLog $auditLog, AuditLogger $audit): View
    {
        abort_unless($request->user()?->hasPermission('audit_logs.view'), 403);
        $auditLog->load('user:id,public_id,staff_id,name,email');

        $audit->record(
            request: $request,
            event: 'audit',
            action: 'audit_log.viewed',
            user: $request->user(),
            subject: $auditLog,
            description: sprintf('Viewed audit event %s.', $auditLog->public_id),
        );

        return view('audit.show', ['auditLog' => $auditLog]);
    }
}
