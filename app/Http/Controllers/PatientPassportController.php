<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PatientPassportController extends Controller
{
    public function __invoke(Request $request, Patient $patient, AuditLogger $auditLogger): StreamedResponse
    {
        Gate::authorize('viewPassport', $patient);

        abort_if(blank($patient->passport_path), 404);
        abort_unless(Storage::disk('local')->exists($patient->passport_path), 404);

        $auditLogger->record(
            request: $request,
            event: 'patient',
            action: 'patient.passport_viewed',
            user: $request->user(),
            subject: $patient,
            description: 'Viewed passport photograph for '.$patient->patient_number.'.',
        );

        return Storage::disk('local')->response(
            $patient->passport_path,
            $patient->patient_number.'-passport.'.pathinfo($patient->passport_path, PATHINFO_EXTENSION),
            [
                'Cache-Control' => 'private, no-store, max-age=0',
                'Pragma' => 'no-cache',
                'X-Content-Type-Options' => 'nosniff',
            ],
        );
    }
}
