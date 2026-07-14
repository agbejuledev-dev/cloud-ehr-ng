<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreNursingNoteRequest;
use App\Http\Requests\UpdateNursingNoteRequest;
use App\Models\NursingNote;
use App\Models\Patient;
use App\Services\AuditLogger;
use App\Services\Clinical\ClinicalRecordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class NursingNoteController extends Controller
{
    public function store(
        StoreNursingNoteRequest $request,
        Patient $patient,
        ClinicalRecordService $records,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        Gate::authorize('view', $patient);
        Gate::authorize('create', NursingNote::class);

        $note = $records->createNursingNote($patient, $request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'nursing_note',
            action: 'nursing_note.created',
            user: $request->user(),
            subject: $note,
            description: 'Created nursing note for '.$patient->patient_number.'.',
            newValues: $note->only(['note_type', 'note', 'observed_at']),
            statusCode: 201,
        );

        return $this->clinicalRedirect($patient, 'Nursing note recorded successfully.');
    }

    public function update(
        UpdateNursingNoteRequest $request,
        Patient $patient,
        NursingNote $nursingNote,
        ClinicalRecordService $records,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        abort_unless($nursingNote->patient_id === $patient->getKey(), 404);
        Gate::authorize('view', $patient);
        Gate::authorize('update', $nursingNote);

        $oldValues = $nursingNote->only(['note_type', 'note', 'observed_at']);
        $note = $records->updateNursingNote($nursingNote, $request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'nursing_note',
            action: 'nursing_note.updated',
            user: $request->user(),
            subject: $note,
            description: 'Updated nursing note for '.$patient->patient_number.'.',
            oldValues: $oldValues,
            newValues: $note->only(['note_type', 'note', 'observed_at']),
        );

        return $this->clinicalRedirect($patient, 'Nursing note updated successfully.');
    }

    private function clinicalRedirect(Patient $patient, string $message): RedirectResponse
    {
        return redirect()
            ->to(route('patients.clinical-records.index', $patient).'#nursing-notes')
            ->with('status', $message);
    }
}
