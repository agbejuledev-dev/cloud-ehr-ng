<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaboratoryResultRequest;
use App\Models\LaboratoryResult;
use App\Models\LaboratoryTest;
use App\Services\AuditLogger;
use App\Services\Laboratory\LaboratoryWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LaboratoryResultController extends Controller
{
    public function store(StoreLaboratoryResultRequest $request, LaboratoryTest $laboratoryTest, LaboratoryWorkflowService $workflow, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize($laboratoryTest->result ? 'update' : 'create', $laboratoryTest->result ?: [LaboratoryResult::class, $laboratoryTest]);
        $old = $laboratoryTest->result?->only(['result_summary', 'reference_range', 'interpretation', 'status', 'result_date']);
        $result = $workflow->saveResult($laboratoryTest, $request->validated(), $request->user(), $request->file('attachment'));
        $audit->record($request, 'laboratory', $old ? 'laboratory.result.updated' : 'laboratory.result.created', $request->user(), $result, 'Saved draft result for '.$laboratoryTest->request_number.'.', $old, $result->only(['result_summary', 'reference_range', 'interpretation', 'status', 'result_date', 'attachment_original_name']));

        return back()->with('status', 'Draft laboratory result saved.');
    }

    public function verify(Request $request, LaboratoryTest $laboratoryTest, LaboratoryResult $laboratoryResult, LaboratoryWorkflowService $workflow, AuditLogger $audit): RedirectResponse
    {
        abort_unless($laboratoryResult->laboratory_test_id === $laboratoryTest->getKey(), 404);
        Gate::authorize('verify', $laboratoryResult);
        $old = $laboratoryResult->only(['status', 'verified_by', 'verified_at']);
        $laboratoryResult = $workflow->verifyResult($laboratoryTest, $laboratoryResult, $request->user());
        $audit->record($request, 'laboratory', 'laboratory.result.verified', $request->user(), $laboratoryResult, 'Verified result for '.$laboratoryTest->request_number.'.', $old, $laboratoryResult->only(['status', 'verified_by', 'verified_at']));

        return back()->with('status', 'Laboratory result verified and request completed.');
    }
}
