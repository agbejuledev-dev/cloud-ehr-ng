<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\MedicalHistory;
use App\Models\Patient;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PatientClinicalRecordController extends Controller
{
    public function __invoke(Request $request, Patient $patient, AuditLogger $auditLogger): View
    {
        Gate::authorize('view', $patient);
        Gate::authorize('viewAny', MedicalHistory::class);

        $medicalHistories = $patient->medicalHistories()
            ->with('recorder:id,first_name,last_name,staff_id')
            ->orderByDesc('is_current')
            ->latest('effective_from')
            ->latest('created_at')
            ->get();

        $vitalSigns = $patient->vitalSigns()
            ->with('recorder:id,first_name,last_name,staff_id')
            ->latest('measured_at')
            ->paginate(10, ['*'], 'vitals_page')
            ->withQueryString();

        $nursingNotes = $patient->nursingNotes()
            ->with('nurse:id,first_name,last_name,staff_id')
            ->latest('observed_at')
            ->paginate(10, ['*'], 'notes_page')
            ->withQueryString();

        $currentHistory = $medicalHistories->firstWhere('is_current', true);
        $latestVital = $patient->vitalSigns()->latest('measured_at')->first();

        $auditLogger->record(
            request: $request,
            event: 'clinical_record',
            action: 'clinical_record.viewed',
            user: $request->user(),
            subject: $patient,
            description: 'Viewed clinical records for '.$patient->patient_number.'.',
        );

        return view('patients.clinical-records.index', compact(
            'patient',
            'medicalHistories',
            'currentHistory',
            'vitalSigns',
            'latestVital',
            'nursingNotes',
        ));
    }
}
