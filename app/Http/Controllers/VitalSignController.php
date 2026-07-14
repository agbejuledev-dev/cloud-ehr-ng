<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreVitalSignRequest;
use App\Http\Requests\UpdateVitalSignRequest;
use App\Models\Patient;
use App\Models\VitalSign;
use App\Services\AuditLogger;
use App\Services\Clinical\ClinicalRecordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class VitalSignController extends Controller
{
    public function store(
        StoreVitalSignRequest $request,
        Patient $patient,
        ClinicalRecordService $records,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        Gate::authorize('view', $patient);
        Gate::authorize('create', VitalSign::class);

        $vitalSign = $records->createVitalSign($patient, $request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'vital_sign',
            action: 'vital_sign.created',
            user: $request->user(),
            subject: $vitalSign,
            description: 'Recorded vital signs for '.$patient->patient_number.'.',
            newValues: $vitalSign->only($this->auditFields()),
            statusCode: 201,
        );

        return $this->clinicalRedirect($patient, 'Vital signs recorded successfully.');
    }

    public function update(
        UpdateVitalSignRequest $request,
        Patient $patient,
        VitalSign $vitalSign,
        ClinicalRecordService $records,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        abort_unless($vitalSign->patient_id === $patient->getKey(), 404);
        Gate::authorize('view', $patient);
        Gate::authorize('update', $vitalSign);

        $oldValues = $vitalSign->only($this->auditFields());
        $vitalSign = $records->updateVitalSign($vitalSign, $request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'vital_sign',
            action: 'vital_sign.updated',
            user: $request->user(),
            subject: $vitalSign,
            description: 'Updated vital signs for '.$patient->patient_number.'.',
            oldValues: $oldValues,
            newValues: $vitalSign->only($this->auditFields()),
        );

        return $this->clinicalRedirect($patient, 'Vital-sign entry updated successfully.');
    }

    /** @return array<int, string> */
    private function auditFields(): array
    {
        return [
            'systolic_bp',
            'diastolic_bp',
            'pulse_rate',
            'respiratory_rate',
            'temperature_celsius',
            'oxygen_saturation',
            'height_cm',
            'weight_kg',
            'bmi',
            'blood_glucose_mmol_l',
            'pain_score',
            'notes',
            'measured_at',
        ];
    }

    private function clinicalRedirect(Patient $patient, string $message): RedirectResponse
    {
        return redirect()
            ->to(route('patients.clinical-records.index', $patient).'#vital-signs')
            ->with('status', $message);
    }
}
