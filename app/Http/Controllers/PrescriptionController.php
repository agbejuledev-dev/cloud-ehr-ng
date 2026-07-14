<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\DispensePrescriptionRequest;
use App\Http\Requests\StorePrescriptionRequest;
use App\Http\Requests\UpdatePrescriptionRequest;
use App\Models\Consultation;
use App\Models\Drug;
use App\Models\Patient;
use App\Models\Prescription;
use App\Services\AuditLogger;
use App\Services\Prescription\PrescriptionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PrescriptionController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Prescription::class);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(array_keys(config('pharmacy.prescription_statuses', [])))],
            'date' => ['nullable', 'date'],
        ]);

        $prescriptions = Prescription::query()
            ->with([
                'patient:id,public_id,patient_number,first_name,middle_name,surname,phone',
                'doctor:id,public_id,first_name,last_name,staff_id',
                'drug:id,public_id,generic_name,strength,dosage_form,stock_quantity,unit,status,expiry_date',
                'dispenser:id,public_id,first_name,last_name,staff_id',
            ])
            ->when(filled($filters['q'] ?? null), function (Builder $query) use ($filters): void {
                $term = '%'.trim((string) $filters['q']).'%';
                $query->where(function (Builder $search) use ($term): void {
                    $search->where('prescription_number', 'like', $term)
                        ->orWhere('drug_name', 'like', $term)
                        ->orWhereHas('patient', function (Builder $patientQuery) use ($term): void {
                            $patientQuery->where('patient_number', 'like', $term)
                                ->orWhere('first_name', 'like', $term)
                                ->orWhere('middle_name', 'like', $term)
                                ->orWhere('surname', 'like', $term)
                                ->orWhere('phone', 'like', $term);
                        });
                });
            })
            ->when(filled($filters['status'] ?? null), fn (Builder $query): Builder => $query->where('status', $filters['status']))
            ->when(filled($filters['date'] ?? null), fn (Builder $query): Builder => $query->whereDate('prescribed_at', $filters['date']))
            ->latest('prescribed_at')
            ->paginate(15)
            ->withQueryString();

        return view('prescriptions.index', [
            'prescriptions' => $prescriptions,
            'filters' => $filters,
            'pendingCount' => Prescription::query()->where('status', 'pending')->count(),
            'dispensedToday' => Prescription::query()->where('status', 'dispensed')->whereDate('dispensed_at', today())->count(),
            'lowStockCount' => Drug::query()->where('status', 'active')->whereColumn('stock_quantity', '<=', 'reorder_level')->count(),
        ]);
    }

    public function create(Patient $patient, Consultation $consultation): View
    {
        $this->ensurePatientOwnsConsultation($patient, $consultation);
        Gate::authorize('view', $patient);
        Gate::authorize('create', [Prescription::class, $consultation]);

        return view('prescriptions.create', [
            'patient' => $patient,
            'consultation' => $consultation->load('doctor:id,public_id,first_name,last_name,staff_id'),
            'drugs' => $this->availableDrugs(),
        ]);
    }

    public function store(
        StorePrescriptionRequest $request,
        Patient $patient,
        Consultation $consultation,
        PrescriptionService $prescriptions,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $this->ensurePatientOwnsConsultation($patient, $consultation);
        Gate::authorize('view', $patient);
        Gate::authorize('create', [Prescription::class, $consultation]);

        $drug = Drug::query()->where('public_id', $request->validated('drug_public_id'))->firstOrFail();
        $prescription = $prescriptions->create($patient, $consultation, $drug, $request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'prescription',
            action: 'prescription.created',
            user: $request->user(),
            subject: $prescription,
            description: 'Created prescription '.$prescription->prescription_number.' for '.$patient->patient_number.'.',
            newValues: $this->auditValues($prescription),
            statusCode: 201,
        );

        return redirect()
            ->route('patients.prescriptions.show', [$patient, $prescription])
            ->with('status', 'Prescription created successfully.');
    }

    public function show(Request $request, Patient $patient, Prescription $prescription, AuditLogger $auditLogger): View
    {
        $this->ensurePatientOwnsPrescription($patient, $prescription);
        Gate::authorize('view', $patient);
        Gate::authorize('view', $prescription);

        $prescription->load([
            'doctor:id,public_id,first_name,last_name,staff_id',
            'dispenser:id,public_id,first_name,last_name,staff_id',
            'drug:id,public_id,generic_name,brand_name,strength,dosage_form,route,stock_quantity,reorder_level,unit,batch_number,expiry_date,status',
            'consultation:id,public_id,patient_id,doctor_id,chief_complaint,status,consulted_at,signed_at',
        ]);

        $auditLogger->record(
            request: $request,
            event: 'prescription',
            action: 'prescription.viewed',
            user: $request->user(),
            subject: $prescription,
            description: 'Viewed prescription '.$prescription->prescription_number.'.',
        );

        return view('prescriptions.show', compact('patient', 'prescription'));
    }

    public function edit(Patient $patient, Prescription $prescription): View
    {
        $this->ensurePatientOwnsPrescription($patient, $prescription);
        Gate::authorize('view', $patient);
        Gate::authorize('update', $prescription);

        return view('prescriptions.edit', [
            'patient' => $patient,
            'prescription' => $prescription->load('consultation:id,public_id,patient_id,doctor_id,chief_complaint,status'),
            'drugs' => $this->availableDrugs($prescription->drug_id),
        ]);
    }

    public function update(
        UpdatePrescriptionRequest $request,
        Patient $patient,
        Prescription $prescription,
        PrescriptionService $prescriptions,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $this->ensurePatientOwnsPrescription($patient, $prescription);
        Gate::authorize('view', $patient);
        Gate::authorize('update', $prescription);

        $oldValues = $this->auditValues($prescription);
        $drug = Drug::query()->where('public_id', $request->validated('drug_public_id'))->firstOrFail();
        $prescription = $prescriptions->update($prescription, $drug, $request->validated());

        $auditLogger->record(
            request: $request,
            event: 'prescription',
            action: 'prescription.updated',
            user: $request->user(),
            subject: $prescription,
            description: 'Updated prescription '.$prescription->prescription_number.'.',
            oldValues: $oldValues,
            newValues: $this->auditValues($prescription),
        );

        return redirect()
            ->route('patients.prescriptions.show', [$patient, $prescription])
            ->with('status', 'Prescription updated successfully.');
    }

    public function dispense(
        DispensePrescriptionRequest $request,
        Patient $patient,
        Prescription $prescription,
        PrescriptionService $prescriptions,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $this->ensurePatientOwnsPrescription($patient, $prescription);
        Gate::authorize('view', $patient);
        Gate::authorize('dispense', $prescription);

        $prescription->load('drug');
        $oldValues = $this->auditValues($prescription);
        $oldStock = $prescription->drug?->stock_quantity;
        $prescription = $prescriptions->dispense($prescription, $request->user(), $request->validated());
        $prescription->load('drug');

        $auditLogger->record(
            request: $request,
            event: 'prescription',
            action: 'prescription.dispensed',
            user: $request->user(),
            subject: $prescription,
            description: 'Dispensed prescription '.$prescription->prescription_number.'.',
            oldValues: $oldValues + ['drug_stock_quantity' => $oldStock],
            newValues: $this->auditValues($prescription) + ['drug_stock_quantity' => $prescription->drug?->stock_quantity],
        );

        return back()->with('status', 'Prescription dispensed and inventory updated successfully.');
    }

    private function ensurePatientOwnsConsultation(Patient $patient, Consultation $consultation): void
    {
        abort_unless($consultation->patient_id === $patient->getKey(), 404);
    }

    private function ensurePatientOwnsPrescription(Patient $patient, Prescription $prescription): void
    {
        abort_unless($prescription->patient_id === $patient->getKey(), 404);
    }

    private function availableDrugs(?int $includeDrugId = null)
    {
        return Drug::query()
            ->where(function (Builder $query) use ($includeDrugId): void {
                $query->where(function (Builder $activeQuery): void {
                    $activeQuery->where('status', 'active')
                        ->where(function (Builder $expiryQuery): void {
                            $expiryQuery->whereNull('expiry_date')->orWhereDate('expiry_date', '>=', today());
                        });
                });

                if ($includeDrugId !== null) {
                    $query->orWhereKey($includeDrugId);
                }
            })
            ->orderBy('generic_name')
            ->orderBy('strength')
            ->get();
    }

    /** @return array<string, mixed> */
    private function auditValues(Prescription $prescription): array
    {
        return $prescription->only([
            'prescription_number', 'patient_id', 'consultation_id', 'doctor_id', 'drug_id', 'drug_name',
            'dosage', 'frequency', 'duration', 'instructions', 'quantity', 'status', 'prescribed_at',
            'dispensed_by', 'dispensed_at', 'dispensing_notes',
        ]);
    }
}
