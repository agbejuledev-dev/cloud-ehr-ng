<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicalHistoryRequest;
use App\Http\Requests\UpdateMedicalHistoryRequest;
use App\Models\MedicalHistory;
use App\Models\Patient;
use App\Services\AuditLogger;
use App\Services\Clinical\ClinicalRecordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class MedicalHistoryController extends Controller
{
    public function store(
        StoreMedicalHistoryRequest $request,
        Patient $patient,
        ClinicalRecordService $records,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        Gate::authorize('view', $patient);
        Gate::authorize('create', MedicalHistory::class);

        $oldHistory = $patient->medicalHistories()->where('is_current', true)->first();
        $history = $records->replaceMedicalHistory($patient, $request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'medical_history',
            action: 'medical_history.created',
            user: $request->user(),
            subject: $history,
            description: 'Created current medical history for '.$patient->patient_number.'.',
            oldValues: $oldHistory?->only($this->auditFields()),
            newValues: $history->only($this->auditFields()),
            statusCode: 201,
        );

        return $this->clinicalRedirect($patient, 'Medical history recorded successfully.', 'medical-history');
    }

    public function update(
        UpdateMedicalHistoryRequest $request,
        Patient $patient,
        MedicalHistory $medicalHistory,
        ClinicalRecordService $records,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        abort_unless($medicalHistory->patient_id === $patient->getKey(), 404);
        Gate::authorize('view', $patient);
        Gate::authorize('update', $medicalHistory);

        $history = $records->replaceMedicalHistory($patient, $request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'medical_history',
            action: 'medical_history.updated',
            user: $request->user(),
            subject: $history,
            description: 'Created a new medical history revision for '.$patient->patient_number.'.',
            oldValues: $medicalHistory->only($this->auditFields()),
            newValues: $history->only($this->auditFields()),
        );

        return $this->clinicalRedirect($patient, 'Medical history updated. The previous revision remains in the audit trail.', 'medical-history');
    }

    /** @return array<int, string> */
    private function auditFields(): array
    {
        return [
            'past_illness',
            'current_illness',
            'family_history',
            'allergies',
            'operations',
            'immunization',
            'blood_pressure_history',
            'lifestyle',
            'smoking_status',
            'alcohol_use',
            'drug_history',
            'notes',
            'effective_from',
            'is_current',
        ];
    }

    private function clinicalRedirect(Patient $patient, string $message, string $anchor): RedirectResponse
    {
        return redirect()
            ->to(route('patients.clinical-records.index', $patient).'#'.$anchor)
            ->with('status', $message);
    }
}
