<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationRequest;
use App\Http\Requests\UpdateConsultationRequest;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Patient;
use App\Services\AuditLogger;
use App\Services\Consultation\ConsultationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function create(Request $request, Patient $patient): View
    {
        Gate::authorize('view', $patient);
        Gate::authorize('create', Consultation::class);

        $appointment = $this->requestedAppointment($request, $patient);
        $this->authorizeAppointmentAssignment($request, $appointment);

        return view('consultations.create', compact('patient', 'appointment'));
    }

    public function store(
        StoreConsultationRequest $request,
        Patient $patient,
        ConsultationService $consultations,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        Gate::authorize('view', $patient);
        Gate::authorize('create', Consultation::class);

        $appointment = filled($request->validated('appointment_public_id'))
            ? Appointment::query()->where('public_id', $request->validated('appointment_public_id'))->firstOrFail()
            : null;

        abort_if($appointment !== null && $appointment->patient_id !== $patient->getKey(), 404);
        $this->authorizeAppointmentAssignment($request, $appointment);

        $consultation = $consultations->create($patient, $request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'consultation',
            action: 'consultation.created',
            user: $request->user(),
            subject: $consultation,
            description: 'Created draft consultation for '.$patient->patient_number.'.',
            newValues: $this->auditValues($consultation),
            statusCode: 201,
        );

        return redirect()
            ->route('patients.consultations.show', [$patient, $consultation])
            ->with('status', 'Consultation draft created.');
    }

    public function show(
        Request $request,
        Patient $patient,
        Consultation $consultation,
        AuditLogger $auditLogger,
    ): View {
        $this->ensurePatientOwnsConsultation($patient, $consultation);
        Gate::authorize('view', $patient);
        Gate::authorize('view', $consultation);

        $consultation->load([
            'doctor:id,public_id,first_name,last_name,staff_id',
            'appointment',
            'diagnoses' => fn ($query) => $query
                ->with('doctor:id,public_id,first_name,last_name,staff_id')
                ->latest('diagnosed_at'),
            'laboratoryTests' => fn ($query) => $query
                ->with(['requester:id,public_id,first_name,last_name,staff_id', 'assignee:id,public_id,first_name,last_name,staff_id', 'result:id,public_id,laboratory_test_id,status,result_date,verified_at'])
                ->latest('requested_at'),
            'prescriptions' => fn ($query) => $query
                ->with([
                    'doctor:id,public_id,first_name,last_name,staff_id',
                    'drug:id,public_id,generic_name,strength,dosage_form,stock_quantity,unit,status,expiry_date',
                    'dispenser:id,public_id,first_name,last_name,staff_id',
                ])
                ->latest('prescribed_at'),
        ]);

        $auditLogger->record(
            request: $request,
            event: 'consultation',
            action: 'consultation.viewed',
            user: $request->user(),
            subject: $consultation,
            description: 'Viewed consultation for '.$patient->patient_number.'.',
        );

        return view('consultations.show', compact('patient', 'consultation'));
    }

    public function edit(Patient $patient, Consultation $consultation): View
    {
        $this->ensurePatientOwnsConsultation($patient, $consultation);
        Gate::authorize('view', $patient);
        Gate::authorize('update', $consultation);

        $consultation->load('appointment');

        return view('consultations.edit', compact('patient', 'consultation'));
    }

    public function update(
        UpdateConsultationRequest $request,
        Patient $patient,
        Consultation $consultation,
        ConsultationService $consultations,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $this->ensurePatientOwnsConsultation($patient, $consultation);
        Gate::authorize('view', $patient);
        Gate::authorize('update', $consultation);

        $oldValues = $this->auditValues($consultation);
        $consultation = $consultations->update($consultation, $request->validated());

        $auditLogger->record(
            request: $request,
            event: 'consultation',
            action: 'consultation.updated',
            user: $request->user(),
            subject: $consultation,
            description: 'Updated consultation draft for '.$patient->patient_number.'.',
            oldValues: $oldValues,
            newValues: $this->auditValues($consultation),
        );

        return redirect()
            ->route('patients.consultations.show', [$patient, $consultation])
            ->with('status', 'Consultation draft updated.');
    }

    public function sign(
        Request $request,
        Patient $patient,
        Consultation $consultation,
        ConsultationService $consultations,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $this->ensurePatientOwnsConsultation($patient, $consultation);
        Gate::authorize('view', $patient);
        Gate::authorize('sign', $consultation);

        $oldValues = $this->auditValues($consultation);
        $consultation = $consultations->sign($consultation);

        $auditLogger->record(
            request: $request,
            event: 'consultation',
            action: 'consultation.signed',
            user: $request->user(),
            subject: $consultation,
            description: 'Signed and completed consultation for '.$patient->patient_number.'.',
            oldValues: $oldValues,
            newValues: $this->auditValues($consultation),
        );

        return redirect()
            ->route('patients.consultations.show', [$patient, $consultation])
            ->with('status', 'Consultation signed and completed.');
    }

    private function requestedAppointment(Request $request, Patient $patient): ?Appointment
    {
        if (blank($request->query('appointment'))) {
            return null;
        }

        return Appointment::query()
            ->where('public_id', $request->query('appointment'))
            ->where('patient_id', $patient->getKey())
            ->firstOrFail();
    }

    private function authorizeAppointmentAssignment(Request $request, ?Appointment $appointment): void
    {
        if ($appointment === null) {
            return;
        }

        abort_if(in_array($appointment->status, ['cancelled', 'completed', 'no_show'], true), 422);

        if ($request->user()->hasRole('administrator')) {
            return;
        }

        abort_unless($appointment->assigned_doctor_id === $request->user()->getKey(), 403);
    }

    private function ensurePatientOwnsConsultation(Patient $patient, Consultation $consultation): void
    {
        abort_unless($consultation->patient_id === $patient->getKey(), 404);
    }

    /** @return array<string, mixed> */
    private function auditValues(Consultation $consultation): array
    {
        return $consultation->only([
            'patient_id',
            'appointment_id',
            'doctor_id',
            'symptoms',
            'chief_complaint',
            'clinical_notes',
            'treatment_plan',
            'follow_up_date',
            'status',
            'consulted_at',
            'signed_at',
        ]);
    }
}
