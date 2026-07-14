<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaboratoryTestRequest;
use App\Http\Requests\UpdateLaboratoryTestRequest;
use App\Models\Consultation;
use App\Models\LaboratoryTest;
use App\Models\Patient;
use App\Services\AuditLogger;
use App\Services\Laboratory\LaboratoryWorkflowService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LaboratoryTestController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', LaboratoryTest::class);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(array_keys(config('laboratory.statuses', [])))],
            'priority' => ['nullable', Rule::in(array_keys(config('laboratory.priorities', [])))],
            'date' => ['nullable', 'date'],
        ]);

        $tests = LaboratoryTest::query()
            ->with([
                'patient:id,public_id,patient_number,first_name,middle_name,surname,phone',
                'requester:id,public_id,first_name,last_name,staff_id',
                'assignee:id,public_id,first_name,last_name,staff_id',
                'result:id,public_id,laboratory_test_id,status,result_date,verified_at',
            ])
            ->when(filled($filters['q'] ?? null), function (Builder $query) use ($filters): void {
                $term = '%'.trim((string) $filters['q']).'%';
                $query->where(function (Builder $search) use ($term): void {
                    $search->where('request_number', 'like', $term)
                        ->orWhere('test_code', 'like', $term)
                        ->orWhere('test_name', 'like', $term)
                        ->orWhereHas('patient', function (Builder $patient) use ($term): void {
                            $patient->where('patient_number', 'like', $term)
                                ->orWhere('first_name', 'like', $term)
                                ->orWhere('middle_name', 'like', $term)
                                ->orWhere('surname', 'like', $term)
                                ->orWhere('phone', 'like', $term);
                        });
                });
            })
            ->when(filled($filters['status'] ?? null), fn (Builder $query): Builder => $query->where('status', $filters['status']))
            ->when(filled($filters['priority'] ?? null), fn (Builder $query): Builder => $query->where('priority', $filters['priority']))
            ->when(filled($filters['date'] ?? null), fn (Builder $query): Builder => $query->whereDate('requested_at', $filters['date']))
            ->orderByRaw("CASE priority WHEN 'stat' THEN 1 WHEN 'urgent' THEN 2 ELSE 3 END")
            ->latest('requested_at')
            ->paginate(15)
            ->withQueryString();

        return view('laboratory.index', [
            'tests' => $tests,
            'filters' => $filters,
            'pendingCount' => LaboratoryTest::query()->whereIn('status', ['requested', 'sample_collected', 'processing'])->count(),
            'urgentCount' => LaboratoryTest::query()->whereIn('priority', ['urgent', 'stat'])->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'completedToday' => LaboratoryTest::query()->where('status', 'completed')->whereDate('completed_at', today())->count(),
        ]);
    }

    public function create(Patient $patient, Consultation $consultation): View
    {
        $this->ensurePatientOwnsConsultation($patient, $consultation);
        Gate::authorize('view', $patient);
        Gate::authorize('create', [LaboratoryTest::class, $consultation]);

        return view('laboratory.create', compact('patient', 'consultation'));
    }

    public function store(StoreLaboratoryTestRequest $request, Patient $patient, Consultation $consultation, LaboratoryWorkflowService $workflow, AuditLogger $audit): RedirectResponse
    {
        $this->ensurePatientOwnsConsultation($patient, $consultation);
        Gate::authorize('view', $patient);
        Gate::authorize('create', [LaboratoryTest::class, $consultation]);

        $test = $workflow->createRequest($patient, $consultation, $request->validated(), $request->user());
        $audit->record($request, 'laboratory', 'laboratory.request.created', $request->user(), $test, 'Created laboratory request '.$test->request_number.'.', null, $this->auditValues($test), 201);

        return redirect()->route('laboratory.show', $test)->with('status', 'Laboratory request created successfully.');
    }

    public function show(Request $request, LaboratoryTest $laboratoryTest, AuditLogger $audit): View
    {
        Gate::authorize('view', $laboratoryTest);
        $laboratoryTest->load([
            'patient', 'consultation.doctor:id,public_id,first_name,last_name,staff_id',
            'requester:id,public_id,first_name,last_name,staff_id',
            'assignee:id,public_id,first_name,last_name,staff_id',
            'result.enteredBy:id,public_id,first_name,last_name,staff_id',
            'result.verifiedBy:id,public_id,first_name,last_name,staff_id',
        ]);
        $audit->record($request, 'laboratory', 'laboratory.request.viewed', $request->user(), $laboratoryTest, 'Viewed laboratory request '.$laboratoryTest->request_number.'.');

        return view('laboratory.show', ['test' => $laboratoryTest, 'patient' => $laboratoryTest->patient]);
    }

    public function edit(LaboratoryTest $laboratoryTest): View
    {
        Gate::authorize('update', $laboratoryTest);
        $laboratoryTest->load('patient', 'consultation');

        return view('laboratory.edit', ['test' => $laboratoryTest, 'patient' => $laboratoryTest->patient]);
    }

    public function update(UpdateLaboratoryTestRequest $request, LaboratoryTest $laboratoryTest, LaboratoryWorkflowService $workflow, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('update', $laboratoryTest);
        $old = $this->auditValues($laboratoryTest);
        $laboratoryTest = $workflow->updateRequest($laboratoryTest, $request->validated());
        $audit->record($request, 'laboratory', 'laboratory.request.updated', $request->user(), $laboratoryTest, 'Updated laboratory request '.$laboratoryTest->request_number.'.', $old, $this->auditValues($laboratoryTest));

        return redirect()->route('laboratory.show', $laboratoryTest)->with('status', 'Laboratory request updated.');
    }

    public function collectSample(Request $request, LaboratoryTest $laboratoryTest, LaboratoryWorkflowService $workflow, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('process', $laboratoryTest);
        $old = $this->auditValues($laboratoryTest);
        $laboratoryTest = $workflow->collectSample($laboratoryTest, $request->user());
        $audit->record($request, 'laboratory', 'laboratory.sample.collected', $request->user(), $laboratoryTest, 'Recorded sample collection for '.$laboratoryTest->request_number.'.', $old, $this->auditValues($laboratoryTest));

        return back()->with('status', 'Sample collection recorded.');
    }

    public function beginProcessing(Request $request, LaboratoryTest $laboratoryTest, LaboratoryWorkflowService $workflow, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('process', $laboratoryTest);
        $old = $this->auditValues($laboratoryTest);
        $laboratoryTest = $workflow->beginProcessing($laboratoryTest, $request->user());
        $audit->record($request, 'laboratory', 'laboratory.processing.started', $request->user(), $laboratoryTest, 'Started processing '.$laboratoryTest->request_number.'.', $old, $this->auditValues($laboratoryTest));

        return back()->with('status', 'Laboratory test marked as processing.');
    }

    public function cancel(Request $request, LaboratoryTest $laboratoryTest, LaboratoryWorkflowService $workflow, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('cancel', $laboratoryTest);
        $old = $this->auditValues($laboratoryTest);
        $laboratoryTest = $workflow->cancelRequest($laboratoryTest);
        $audit->record($request, 'laboratory', 'laboratory.request.cancelled', $request->user(), $laboratoryTest, 'Cancelled laboratory request '.$laboratoryTest->request_number.'.', $old, $this->auditValues($laboratoryTest));

        return back()->with('status', 'Laboratory request cancelled.');
    }

    private function ensurePatientOwnsConsultation(Patient $patient, Consultation $consultation): void
    {
        abort_unless($consultation->patient_id === $patient->getKey(), 404);
    }

    private function auditValues(LaboratoryTest $test): array
    {
        return $test->only(['request_number', 'patient_id', 'consultation_id', 'requested_by', 'assigned_to', 'test_code', 'test_name', 'specimen_type', 'priority', 'status', 'requested_at', 'sample_collected_at', 'completed_at']);
    }
}
