<?php

declare(strict_types=1);

namespace App\Services\Consultation;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

final class ConsultationService
{
    /** @param array<string, mixed> $data */
    public function create(Patient $patient, array $data, User $doctor): Consultation
    {
        return DB::transaction(function () use ($patient, $data, $doctor): Consultation {
            $appointment = $this->appointment($patient, $data['appointment_public_id'] ?? null);

            return $patient->consultations()->create([
                ...Arr::only($data, [
                    'symptoms',
                    'chief_complaint',
                    'clinical_notes',
                    'treatment_plan',
                    'follow_up_date',
                    'consulted_at',
                ]),
                'appointment_id' => $appointment?->getKey(),
                'doctor_id' => $doctor->getKey(),
                'status' => 'draft',
                'consulted_at' => $data['consulted_at'] ?? now(),
            ]);
        });
    }

    /** @param array<string, mixed> $data */
    public function update(Consultation $consultation, array $data): Consultation
    {
        $consultation->fill(Arr::only($data, [
            'symptoms',
            'chief_complaint',
            'clinical_notes',
            'treatment_plan',
            'follow_up_date',
            'consulted_at',
        ]))->save();

        return $consultation->refresh();
    }

    public function sign(Consultation $consultation): Consultation
    {
        return DB::transaction(function () use ($consultation): Consultation {
            $consultation->forceFill([
                'status' => 'completed',
                'signed_at' => now(),
            ])->save();

            $appointment = $consultation->appointment()->first();

            if ($appointment !== null) {
                $appointment->forceFill([
                    'status' => 'completed',
                    'completed_at' => now(),
                ])->save();
            }

            return $consultation->refresh();
        });
    }

    private function appointment(Patient $patient, ?string $publicId): ?Appointment
    {
        if (blank($publicId)) {
            return null;
        }

        return Appointment::query()
            ->where('public_id', $publicId)
            ->where('patient_id', $patient->getKey())
            ->firstOrFail();
    }
}
