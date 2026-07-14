<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Diagnosis;
use App\Models\LaboratoryTest;
use App\Models\Patient;
use App\Models\Prescription;
use App\Services\AuditLogger;
use App\Services\Patient\PatientRecordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Patient::class);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'gender' => ['nullable', Rule::in(array_keys(config('nigeria.genders', [])))],
            'state' => ['nullable', Rule::in(config('nigeria.states', []))],
            'blood_group' => ['nullable', Rule::in(config('nigeria.blood_groups', []))],
            'registered_from' => ['nullable', 'date'],
            'registered_to' => ['nullable', 'date', 'after_or_equal:registered_from'],
        ]);

        $patients = Patient::query()
            ->with('registeredBy:id,first_name,last_name,staff_id')
            ->filter($filters)
            ->latest('registration_date')
            ->paginate(15)
            ->withQueryString();

        return view('patients.index', [
            'patients' => $patients,
            'filters' => $filters,
            'totalPatients' => Patient::query()->count(),
            'registeredToday' => Patient::query()->whereDate('registration_date', today())->count(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Patient::class);

        return view('patients.create');
    }

    public function store(
        StorePatientRequest $request,
        PatientRecordService $records,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $patient = $records->create(
            $request->validated(),
            $request->user(),
            $request->file('passport'),
        );

        $auditLogger->record(
            request: $request,
            event: 'patient',
            action: 'patient.created',
            user: $request->user(),
            subject: $patient,
            description: 'Registered patient '.$patient->patient_number.'.',
            newValues: $this->auditValues($patient),
            statusCode: 201,
        );

        return redirect()
            ->route('patients.show', $patient)
            ->with('status', 'Patient registered successfully. Patient ID: '.$patient->patient_number);
    }

    public function show(Request $request, Patient $patient, AuditLogger $auditLogger): View
    {
        Gate::authorize('view', $patient);

        $patient->load([
            'contacts',
            'registeredBy:id,first_name,last_name,staff_id',
        ])->loadCount([
            'appointments',
            'medicalHistories',
            'vitalSigns',
            'nursingNotes',
            'consultations',
            'diagnoses',
            'prescriptions',
            'laboratoryTests',
        ]);

        $recentAppointments = collect();
        if (Gate::allows('viewAny', Appointment::class)) {
            $recentAppointments = $patient->appointments()
                ->with([
                    'assignedDoctor:id,public_id,first_name,last_name,staff_id',
                    'department:id,public_id,name,code',
                ])
                ->when(
                    $request->user()->hasRole('doctor') && ! $request->user()->hasRole('administrator'),
                    fn ($query) => $query->where('assigned_doctor_id', $request->user()->getKey()),
                )
                ->latest('scheduled_at')
                ->limit(5)
                ->get();
        }

        $recentConsultations = collect();
        if (Gate::allows('viewAny', Consultation::class)) {
            $recentConsultations = $patient->consultations()
                ->with([
                    'doctor:id,public_id,first_name,last_name,staff_id',
                    'appointment:id,public_id,appointment_number',
                ])
                ->latest('consulted_at')
                ->limit(5)
                ->get();
        }

        $recentDiagnoses = collect();
        if (Gate::allows('viewAny', Diagnosis::class)) {
            $recentDiagnoses = $patient->diagnoses()
                ->with([
                    'doctor:id,public_id,first_name,last_name,staff_id',
                    'consultation:id,public_id,patient_id,chief_complaint,status',
                ])
                ->latest('diagnosed_at')
                ->limit(5)
                ->get();
        }

        $recentPrescriptions = collect();
        if (Gate::allows('viewAny', Prescription::class)) {
            $recentPrescriptions = $patient->prescriptions()
                ->with([
                    'doctor:id,public_id,first_name,last_name,staff_id',
                    'drug:id,public_id,generic_name,strength,dosage_form,stock_quantity,unit',
                    'dispenser:id,public_id,first_name,last_name,staff_id',
                ])
                ->latest('prescribed_at')
                ->limit(5)
                ->get();
        }

        $recentLaboratoryTests = collect();
        if (Gate::allows('viewAny', LaboratoryTest::class)) {
            $recentLaboratoryTests = $patient->laboratoryTests()
                ->with([
                    'requester:id,public_id,first_name,last_name,staff_id',
                    'assignee:id,public_id,first_name,last_name,staff_id',
                    'result:id,public_id,laboratory_test_id,status,result_date,verified_at',
                ])
                ->latest('requested_at')
                ->limit(5)
                ->get();
        }

        $auditLogger->record(
            request: $request,
            event: 'patient',
            action: 'patient.viewed',
            user: $request->user(),
            subject: $patient,
            description: 'Viewed patient record '.$patient->patient_number.'.',
        );

        return view('patients.show', compact(
            'patient',
            'recentAppointments',
            'recentConsultations',
            'recentDiagnoses',
            'recentPrescriptions',
            'recentLaboratoryTests',
        ));
    }

    public function edit(Patient $patient): View
    {
        Gate::authorize('update', $patient);

        $patient->load('contacts');

        return view('patients.edit', compact('patient'));
    }

    public function update(
        UpdatePatientRequest $request,
        Patient $patient,
        PatientRecordService $records,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $oldValues = $this->auditValues($patient);
        $patient = $records->update($patient, $request->validated(), $request->file('passport'));

        $auditLogger->record(
            request: $request,
            event: 'patient',
            action: 'patient.updated',
            user: $request->user(),
            subject: $patient,
            description: 'Updated patient demographics for '.$patient->patient_number.'.',
            oldValues: $oldValues,
            newValues: $this->auditValues($patient),
        );

        return redirect()
            ->route('patients.show', $patient)
            ->with('status', 'Patient demographics updated successfully.');
    }

    public function destroy(Request $request, Patient $patient, AuditLogger $auditLogger): RedirectResponse
    {
        Gate::authorize('delete', $patient);

        $oldValues = $this->auditValues($patient);
        $patient->delete();

        $auditLogger->record(
            request: $request,
            event: 'patient',
            action: 'patient.deleted',
            user: $request->user(),
            subject: $patient,
            description: 'Soft-deleted patient record '.$patient->patient_number.'.',
            oldValues: $oldValues,
        );

        return redirect()
            ->route('patients.index')
            ->with('status', 'Patient record archived successfully.');
    }

    /** @return array<string, mixed> */
    private function auditValues(Patient $patient): array
    {
        return $patient->only([
            'patient_number',
            'first_name',
            'middle_name',
            'surname',
            'gender',
            'date_of_birth',
            'phone',
            'email',
            'address',
            'state',
            'local_government',
            'blood_group',
            'genotype',
            'marital_status',
            'occupation',
            'religion',
            'nationality',
            'passport_path',
        ]);
    }
}
