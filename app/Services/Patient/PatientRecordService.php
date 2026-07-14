<?php

declare(strict_types=1);

namespace App\Services\Patient;

use App\Models\Patient;
use App\Models\User;
use App\Services\Security\SecureUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

final class PatientRecordService
{
    public function __construct(
        private readonly PatientNumberGenerator $numberGenerator,
        private readonly SecureUploadService $secureUploadService,
    ) {}

    /** @param array<string, mixed> $data */
    public function create(array $data, User $registeredBy, ?UploadedFile $passport = null): Patient
    {
        $storedPath = null;

        try {
            return DB::transaction(function () use ($data, $registeredBy, $passport, &$storedPath): Patient {
                $patient = Patient::query()->create([
                    ...$this->patientAttributes($data),
                    'patient_number' => $this->numberGenerator->generate(),
                    'registered_by' => $registeredBy->getKey(),
                    'registration_date' => now(),
                ]);

                if ($passport !== null) {
                    $storedPath = $this->storePassport($patient, $passport);
                    $patient->forceFill(['passport_path' => $storedPath])->save();
                }

                $this->syncContacts($patient, $data);

                return $patient->fresh(['contacts', 'registeredBy']);
            });
        } catch (Throwable $exception) {
            if ($storedPath !== null) {
                Storage::disk('local')->delete($storedPath);
            }

            throw $exception;
        }
    }

    /** @param array<string, mixed> $data */
    public function update(Patient $patient, array $data, ?UploadedFile $passport = null): Patient
    {
        $oldPassportPath = $patient->passport_path;
        $newPassportPath = null;

        try {
            $updatedPatient = DB::transaction(function () use ($patient, $data, $passport, &$newPassportPath): Patient {
                $patient->fill($this->patientAttributes($data));

                if ($passport !== null) {
                    $newPassportPath = $this->storePassport($patient, $passport);
                    $patient->passport_path = $newPassportPath;
                }

                $patient->save();
                $this->syncContacts($patient, $data);

                return $patient->fresh(['contacts', 'registeredBy']);
            });
        } catch (Throwable $exception) {
            if ($newPassportPath !== null) {
                Storage::disk('local')->delete($newPassportPath);
            }

            throw $exception;
        }

        if ($newPassportPath !== null && filled($oldPassportPath) && $oldPassportPath !== $newPassportPath) {
            Storage::disk('local')->delete($oldPassportPath);
        }

        return $updatedPatient;
    }

    /** @param array<string, mixed> $data */
    private function patientAttributes(array $data): array
    {
        return Arr::only($data, [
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
        ]);
    }

    /** @param array<string, mixed> $data */
    private function syncContacts(Patient $patient, array $data): void
    {
        foreach (['next_of_kin', 'emergency_contact'] as $contactType) {
            $contact = $data[$contactType] ?? null;

            if (! is_array($contact)) {
                continue;
            }

            $patient->contacts()->updateOrCreate(
                ['contact_type' => $contactType],
                [
                    'full_name' => $contact['full_name'],
                    'relationship' => $contact['relationship'] ?? null,
                    'phone' => $contact['phone'],
                    'alternate_phone' => $contact['alternate_phone'] ?? null,
                    'address' => $contact['address'] ?? null,
                    'is_primary' => $contactType === 'next_of_kin',
                ],
            );
        }
    }

    private function storePassport(Patient $patient, UploadedFile $passport): string
    {
        $settings = config('security.uploads.passport');
        $stored = $this->secureUploadService->storePrivate(
            $passport,
            'patients/'.$patient->public_id.'/passport',
            $settings['mime_extensions'],
            (int) $settings['max_kilobytes'],
        );

        return $stored['path'];
    }
}
