<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreDiagnosisRequest;
use App\Http\Requests\UpdateDiagnosisRequest;
use App\Models\Consultation;
use App\Models\Diagnosis;
use App\Models\Patient;
use App\Services\AuditLogger;
use App\Services\Diagnosis\DiagnosisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DiagnosisController extends Controller
{
    public function create(Patient $patient, Consultation $consultation): View
    {
        $this->ensurePatientOwnsConsultation($patient, $consultation);
        Gate::authorize('view', $patient);
        Gate::authorize('create', [Diagnosis::class, $consultation]);

        $consultation->load('doctor:id,public_id,first_name,last_name,staff_id');

        return view('diagnoses.create', compact('patient', 'consultation'));
    }

    public function store(
        StoreDiagnosisRequest $request,
        Patient $patient,
        Consultation $consultation,
        DiagnosisService $diagnoses,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $this->ensurePatientOwnsConsultation($patient, $consultation);
        Gate::authorize('view', $patient);
        Gate::authorize('create', [Diagnosis::class, $consultation]);

        $diagnosis = $diagnoses->create($patient, $consultation, $request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'diagnosis',
            action: 'diagnosis.created',
            user: $request->user(),
            subject: $diagnosis,
            description: 'Recorded diagnosis for '.$patient->patient_number.'.',
            newValues: $this->auditValues($diagnosis),
            statusCode: 201,
        );

        return redirect()
            ->route('patients.diagnoses.show', [$patient, $diagnosis])
            ->with('status', 'Diagnosis recorded successfully.');
    }

    public function show(
        Request $request,
        Patient $patient,
        Diagnosis $diagnosis,
        AuditLogger $auditLogger,
    ): View {
        $this->ensurePatientOwnsDiagnosis($patient, $diagnosis);
        Gate::authorize('view', $patient);
        Gate::authorize('view', $diagnosis);

        $diagnosis->load([
            'doctor:id,public_id,first_name,last_name,staff_id',
            'consultation:id,public_id,patient_id,chief_complaint,status,consulted_at,signed_at',
        ]);

        $auditLogger->record(
            request: $request,
            event: 'diagnosis',
            action: 'diagnosis.viewed',
            user: $request->user(),
            subject: $diagnosis,
            description: 'Viewed diagnosis for '.$patient->patient_number.'.',
        );

        return view('diagnoses.show', compact('patient', 'diagnosis'));
    }

    public function edit(Patient $patient, Diagnosis $diagnosis): View
    {
        $this->ensurePatientOwnsDiagnosis($patient, $diagnosis);
        Gate::authorize('view', $patient);
        Gate::authorize('update', $diagnosis);

        $diagnosis->load([
            'doctor:id,public_id,first_name,last_name,staff_id',
            'consultation:id,public_id,patient_id,chief_complaint,status,consulted_at',
        ]);

        return view('diagnoses.edit', compact('patient', 'diagnosis'));
    }

    public function update(
        UpdateDiagnosisRequest $request,
        Patient $patient,
        Diagnosis $diagnosis,
        DiagnosisService $diagnoses,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $this->ensurePatientOwnsDiagnosis($patient, $diagnosis);
        Gate::authorize('view', $patient);
        Gate::authorize('update', $diagnosis);

        $oldValues = $this->auditValues($diagnosis);
        $diagnosis = $diagnoses->update($diagnosis, $request->validated());

        $auditLogger->record(
            request: $request,
            event: 'diagnosis',
            action: 'diagnosis.updated',
            user: $request->user(),
            subject: $diagnosis,
            description: 'Updated diagnosis for '.$patient->patient_number.'.',
            oldValues: $oldValues,
            newValues: $this->auditValues($diagnosis),
        );

        return redirect()
            ->route('patients.diagnoses.show', [$patient, $diagnosis])
            ->with('status', 'Diagnosis updated successfully.');
    }

    private function ensurePatientOwnsConsultation(Patient $patient, Consultation $consultation): void
    {
        abort_unless($consultation->patient_id === $patient->getKey(), 404);
    }

    private function ensurePatientOwnsDiagnosis(Patient $patient, Diagnosis $diagnosis): void
    {
        abort_unless($diagnosis->patient_id === $patient->getKey(), 404);
    }

    /** @return array<string, mixed> */
    private function auditValues(Diagnosis $diagnosis): array
    {
        return $diagnosis->only([
            'consultation_id',
            'patient_id',
            'doctor_id',
            'diagnosis_code',
            'diagnosis_description',
            'severity',
            'diagnosis_type',
            'notes',
            'diagnosed_at',
        ]);
    }
}
