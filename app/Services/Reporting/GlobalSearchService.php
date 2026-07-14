<?php

declare(strict_types=1);

namespace App\Services\Reporting;

use App\Models\Appointment;
use App\Models\Diagnosis;
use App\Models\Drug;
use App\Models\LaboratoryTest;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

final class GlobalSearchService
{
    /** @return array<int, array{group: string, icon: string, results: array<int, array{title: string, meta: string, url: string}>}> */
    public function search(User $user, string $query): array
    {
        $term = '%'.trim($query).'%';
        $groups = [];

        if ($this->allowed($user, ['patients.search', 'patients.view'])) {
            $groups[] = $this->patients($term);
        }
        if ($user->hasPermission('appointments.view')) {
            $groups[] = $this->appointments($term);
        }
        if ($user->hasPermission('diagnoses.view')) {
            $groups[] = $this->diagnoses($term);
        }
        if ($user->hasPermission('prescriptions.view')) {
            $groups[] = $this->prescriptions($term);
        }
        if ($user->hasPermission('laboratory_requests.view')) {
            $groups[] = $this->laboratory($term);
        }
        if ($user->hasPermission('drugs.view')) {
            $groups[] = $this->drugs($term);
        }

        return array_values(array_filter($groups, fn (array $group): bool => $group['results'] !== []));
    }

    /** @return array{group: string, icon: string, results: array<int, array{title: string, meta: string, url: string}>} */
    private function patients(string $term): array
    {
        $results = Patient::query()
            ->where(function (Builder $query) use ($term): void {
                $query->where('patient_number', 'like', $term)
                    ->orWhere('first_name', 'like', $term)
                    ->orWhere('middle_name', 'like', $term)
                    ->orWhere('surname', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('email', 'like', $term);
            })
            ->latest('registration_date')
            ->limit(8)
            ->get()
            ->map(fn (Patient $patient): array => [
                'title' => $patient->full_name,
                'meta' => $patient->patient_number.' · '.($patient->phone ?: 'No phone'),
                'url' => route('patients.show', $patient),
            ])->all();

        return ['group' => 'Patients', 'icon' => 'bi-person-vcard-fill', 'results' => $results];
    }

    /** @return array{group: string, icon: string, results: array<int, array{title: string, meta: string, url: string}>} */
    private function appointments(string $term): array
    {
        $results = Appointment::query()->with('patient')
            ->where(function (Builder $query) use ($term): void {
                $query->where('appointment_number', 'like', $term)
                    ->orWhere('reason', 'like', $term)
                    ->orWhereHas('patient', fn (Builder $patient): Builder => $patient
                        ->where('patient_number', 'like', $term)
                        ->orWhere('first_name', 'like', $term)
                        ->orWhere('surname', 'like', $term));
            })
            ->latest('scheduled_at')->limit(8)->get()
            ->map(fn (Appointment $appointment): array => [
                'title' => $appointment->appointment_number.' · '.($appointment->patient?->full_name ?? 'Patient'),
                'meta' => $appointment->scheduled_at?->format('d M Y, H:i').' · '.str($appointment->status)->replace('_', ' ')->title(),
                'url' => route('appointments.show', $appointment),
            ])->all();

        return ['group' => 'Appointments', 'icon' => 'bi-calendar2-week-fill', 'results' => $results];
    }

    /** @return array{group: string, icon: string, results: array<int, array{title: string, meta: string, url: string}>} */
    private function diagnoses(string $term): array
    {
        $results = Diagnosis::query()->with('patient')
            ->where(function (Builder $query) use ($term): void {
                $query->where('diagnosis_code', 'like', $term)
                    ->orWhere('diagnosis_description', 'like', $term)
                    ->orWhereHas('patient', fn (Builder $patient): Builder => $patient
                        ->where('patient_number', 'like', $term)
                        ->orWhere('first_name', 'like', $term)
                        ->orWhere('surname', 'like', $term));
            })
            ->latest('diagnosed_at')->limit(8)->get()
            ->map(fn (Diagnosis $diagnosis): array => [
                'title' => ($diagnosis->diagnosis_code ? $diagnosis->diagnosis_code.' · ' : '').$diagnosis->diagnosis_description,
                'meta' => ($diagnosis->patient?->full_name ?? 'Patient').' · '.$diagnosis->diagnosed_at?->format('d M Y'),
                'url' => route('patients.diagnoses.show', [$diagnosis->patient, $diagnosis]),
            ])->all();

        return ['group' => 'Diagnoses', 'icon' => 'bi-clipboard2-check-fill', 'results' => $results];
    }

    /** @return array{group: string, icon: string, results: array<int, array{title: string, meta: string, url: string}>} */
    private function prescriptions(string $term): array
    {
        $results = Prescription::query()->with('patient')
            ->where(function (Builder $query) use ($term): void {
                $query->where('prescription_number', 'like', $term)
                    ->orWhere('drug_name', 'like', $term)
                    ->orWhereHas('patient', fn (Builder $patient): Builder => $patient
                        ->where('patient_number', 'like', $term)
                        ->orWhere('first_name', 'like', $term)
                        ->orWhere('surname', 'like', $term));
            })
            ->latest('prescribed_at')->limit(8)->get()
            ->map(fn (Prescription $prescription): array => [
                'title' => $prescription->prescription_number.' · '.$prescription->drug_name,
                'meta' => ($prescription->patient?->full_name ?? 'Patient').' · '.str($prescription->status)->title(),
                'url' => route('patients.prescriptions.show', [$prescription->patient, $prescription]),
            ])->all();

        return ['group' => 'Prescriptions', 'icon' => 'bi-prescription2', 'results' => $results];
    }

    /** @return array{group: string, icon: string, results: array<int, array{title: string, meta: string, url: string}>} */
    private function laboratory(string $term): array
    {
        $results = LaboratoryTest::query()->with('patient')
            ->where(function (Builder $query) use ($term): void {
                $query->where('request_number', 'like', $term)
                    ->orWhere('test_code', 'like', $term)
                    ->orWhere('test_name', 'like', $term)
                    ->orWhereHas('patient', fn (Builder $patient): Builder => $patient
                        ->where('patient_number', 'like', $term)
                        ->orWhere('first_name', 'like', $term)
                        ->orWhere('surname', 'like', $term));
            })
            ->latest('requested_at')->limit(8)->get()
            ->map(fn (LaboratoryTest $test): array => [
                'title' => $test->request_number.' · '.$test->test_name,
                'meta' => ($test->patient?->full_name ?? 'Patient').' · '.str($test->status)->replace('_', ' ')->title(),
                'url' => route('laboratory.show', $test),
            ])->all();

        return ['group' => 'Laboratory', 'icon' => 'bi-test-tube', 'results' => $results];
    }

    /** @return array{group: string, icon: string, results: array<int, array{title: string, meta: string, url: string}>} */
    private function drugs(string $term): array
    {
        $results = Drug::query()
            ->where(function (Builder $query) use ($term): void {
                $query->where('generic_name', 'like', $term)
                    ->orWhere('brand_name', 'like', $term)
                    ->orWhere('batch_number', 'like', $term)
                    ->orWhere('manufacturer', 'like', $term);
            })
            ->orderBy('generic_name')->limit(8)->get()
            ->map(fn (Drug $drug): array => [
                'title' => $drug->display_name,
                'meta' => $drug->stock_quantity.' '.$drug->unit.' in stock · '.str($drug->status)->title(),
                'url' => route('drugs.show', $drug),
            ])->all();

        return ['group' => 'Drug inventory', 'icon' => 'bi-capsule-pill', 'results' => $results];
    }

    /** @param array<int, string> $permissions */
    private function allowed(User $user, array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($user->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }
}
