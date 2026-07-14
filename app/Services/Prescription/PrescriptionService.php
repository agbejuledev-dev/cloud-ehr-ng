<?php

declare(strict_types=1);

namespace App\Services\Prescription;

use App\Models\Consultation;
use App\Models\Drug;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class PrescriptionService
{
    public function __construct(private readonly PrescriptionNumberGenerator $numbers) {}

    /** @param array<string, mixed> $data */
    public function create(Patient $patient, Consultation $consultation, Drug $drug, array $data, User $actor): Prescription
    {
        return DB::transaction(function () use ($patient, $consultation, $drug, $data, $actor): Prescription {
            return $consultation->prescriptions()->create([
                ...Arr::only($data, ['dosage', 'frequency', 'duration', 'instructions', 'quantity', 'prescribed_at']),
                'prescription_number' => $this->numbers->generate(),
                'patient_id' => $patient->getKey(),
                'doctor_id' => $consultation->doctor_id ?? $actor->getKey(),
                'drug_id' => $drug->getKey(),
                'drug_name' => $drug->display_name,
                'status' => 'pending',
                'prescribed_at' => $data['prescribed_at'] ?? now(),
            ]);
        });
    }

    /** @param array<string, mixed> $data */
    public function update(Prescription $prescription, Drug $drug, array $data): Prescription
    {
        $prescription->fill([
            ...Arr::only($data, ['dosage', 'frequency', 'duration', 'instructions', 'quantity', 'prescribed_at']),
            'drug_id' => $drug->getKey(),
            'drug_name' => $drug->display_name,
        ])->save();

        return $prescription->refresh();
    }

    /** @param array<string, mixed> $data */
    public function dispense(Prescription $prescription, User $actor, array $data): Prescription
    {
        return DB::transaction(function () use ($prescription, $actor, $data): Prescription {
            $lockedPrescription = Prescription::query()->lockForUpdate()->findOrFail($prescription->getKey());

            if ($lockedPrescription->status !== 'pending') {
                throw ValidationException::withMessages([
                    'prescription' => 'This prescription has already been processed.',
                ]);
            }

            if ($lockedPrescription->drug_id === null) {
                throw ValidationException::withMessages([
                    'prescription' => 'The prescribed medicine is no longer linked to inventory.',
                ]);
            }

            $drug = Drug::query()->lockForUpdate()->findOrFail($lockedPrescription->drug_id);
            $quantity = (int) ($lockedPrescription->quantity ?? 0);

            if ($drug->status !== 'active' || $drug->is_expired) {
                throw ValidationException::withMessages([
                    'prescription' => 'This medicine is inactive or expired and cannot be dispensed.',
                ]);
            }

            if ($quantity < 1 || $drug->stock_quantity < $quantity) {
                throw ValidationException::withMessages([
                    'prescription' => 'Insufficient stock. Available quantity: '.$drug->stock_quantity.' '.$drug->unit.'(s).',
                ]);
            }

            $drug->decrement('stock_quantity', $quantity);

            $lockedPrescription->forceFill([
                'status' => 'dispensed',
                'dispensed_by' => $actor->getKey(),
                'dispensed_at' => now(),
                'dispensing_notes' => $data['dispensing_notes'] ?? null,
            ])->save();

            return $lockedPrescription->refresh();
        });
    }
}
