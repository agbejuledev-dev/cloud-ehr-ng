<?php

declare(strict_types=1);

namespace App\Services\Reporting;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Diagnosis;
use App\Models\LaboratoryTest;
use App\Models\Patient;
use App\Models\Prescription;
use Carbon\CarbonImmutable;
use Generator;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class CsvReportExportService
{
    /** @return array<string, string> */
    public function availableReports(): array
    {
        return [
            'patients' => 'Patient registrations',
            'appointments' => 'Appointments',
            'consultations' => 'Consultations',
            'diagnoses' => 'Diagnoses',
            'prescriptions' => 'Prescriptions',
            'laboratory' => 'Laboratory requests',
        ];
    }

    public function download(string $report, CarbonImmutable $start, CarbonImmutable $end): StreamedResponse
    {
        abort_unless(array_key_exists($report, $this->availableReports()), 404);

        $filename = sprintf('cloudehr-%s-%s-to-%s.csv', $report, $start->format('Ymd'), $end->format('Ymd'));

        return response()->streamDownload(function () use ($report, $start, $end): void {
            $handle = fopen('php://output', 'wb');
            abort_if($handle === false, 500, 'Unable to generate report.');

            fputcsv($handle, $this->headers($report), ',', '"', '');
            foreach ($this->rows($report, $start, $end) as $row) {
                fputcsv($handle, array_map($this->safeCell(...), $row), ',', '"', '');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** @return array<int, string> */
    private function headers(string $report): array
    {
        return match ($report) {
            'patients' => ['Patient ID', 'Patient name', 'Gender', 'Date of birth', 'Phone', 'State', 'Registration date'],
            'appointments' => ['Appointment ID', 'Patient ID', 'Patient name', 'Department', 'Doctor', 'Scheduled at', 'Type', 'Status'],
            'consultations' => ['Patient ID', 'Patient name', 'Doctor', 'Chief complaint', 'Status', 'Consulted at', 'Signed at'],
            'diagnoses' => ['Patient ID', 'Patient name', 'Diagnosis code', 'Description', 'Type', 'Severity', 'Doctor', 'Diagnosed at'],
            'prescriptions' => ['Prescription ID', 'Patient ID', 'Patient name', 'Medicine', 'Dosage', 'Frequency', 'Quantity', 'Status', 'Prescribed at', 'Dispensed at'],
            'laboratory' => ['Request ID', 'Patient ID', 'Patient name', 'Test code', 'Test name', 'Priority', 'Status', 'Requested at', 'Completed at'],
            default => [],
        };
    }

    /** @return Generator<int, array<int, mixed>> */
    private function rows(string $report, CarbonImmutable $start, CarbonImmutable $end): Generator
    {
        yield from match ($report) {
            'patients' => $this->patientRows($start, $end),
            'appointments' => $this->appointmentRows($start, $end),
            'consultations' => $this->consultationRows($start, $end),
            'diagnoses' => $this->diagnosisRows($start, $end),
            'prescriptions' => $this->prescriptionRows($start, $end),
            'laboratory' => $this->laboratoryRows($start, $end),
            default => [],
        };
    }

    /** @return Generator<int, array<int, mixed>> */
    private function patientRows(CarbonImmutable $start, CarbonImmutable $end): Generator
    {
        foreach (Patient::query()->whereBetween('registration_date', [$start, $end])->lazyById(500) as $patient) {
            yield [$patient->patient_number, $patient->full_name, $patient->gender, $patient->date_of_birth?->toDateString(), $patient->phone, $patient->state, $patient->registration_date?->toDateTimeString()];
        }
    }

    /** @return Generator<int, array<int, mixed>> */
    private function appointmentRows(CarbonImmutable $start, CarbonImmutable $end): Generator
    {
        foreach (Appointment::query()->with(['patient', 'department', 'assignedDoctor'])->whereBetween('scheduled_at', [$start, $end])->lazyById(500) as $appointment) {
            yield [$appointment->appointment_number, $appointment->patient?->patient_number, $appointment->patient?->full_name, $appointment->department?->name, $appointment->assignedDoctor?->name, $appointment->scheduled_at?->toDateTimeString(), $appointment->appointment_type, $appointment->status];
        }
    }

    /** @return Generator<int, array<int, mixed>> */
    private function consultationRows(CarbonImmutable $start, CarbonImmutable $end): Generator
    {
        foreach (Consultation::query()->with(['patient', 'doctor'])->whereBetween('consulted_at', [$start, $end])->lazyById(500) as $consultation) {
            yield [$consultation->patient?->patient_number, $consultation->patient?->full_name, $consultation->doctor?->name, $consultation->chief_complaint, $consultation->status, $consultation->consulted_at?->toDateTimeString(), $consultation->signed_at?->toDateTimeString()];
        }
    }

    /** @return Generator<int, array<int, mixed>> */
    private function diagnosisRows(CarbonImmutable $start, CarbonImmutable $end): Generator
    {
        foreach (Diagnosis::query()->with(['patient', 'doctor'])->whereBetween('diagnosed_at', [$start, $end])->lazyById(500) as $diagnosis) {
            yield [$diagnosis->patient?->patient_number, $diagnosis->patient?->full_name, $diagnosis->diagnosis_code, $diagnosis->diagnosis_description, $diagnosis->diagnosis_type, $diagnosis->severity, $diagnosis->doctor?->name, $diagnosis->diagnosed_at?->toDateTimeString()];
        }
    }

    /** @return Generator<int, array<int, mixed>> */
    private function prescriptionRows(CarbonImmutable $start, CarbonImmutable $end): Generator
    {
        foreach (Prescription::query()->with('patient')->whereBetween('prescribed_at', [$start, $end])->lazyById(500) as $prescription) {
            yield [$prescription->prescription_number, $prescription->patient?->patient_number, $prescription->patient?->full_name, $prescription->drug_name, $prescription->dosage, $prescription->frequency, $prescription->quantity, $prescription->status, $prescription->prescribed_at?->toDateTimeString(), $prescription->dispensed_at?->toDateTimeString()];
        }
    }

    /** @return Generator<int, array<int, mixed>> */
    private function laboratoryRows(CarbonImmutable $start, CarbonImmutable $end): Generator
    {
        foreach (LaboratoryTest::query()->with('patient')->whereBetween('requested_at', [$start, $end])->lazyById(500) as $test) {
            yield [$test->request_number, $test->patient?->patient_number, $test->patient?->full_name, $test->test_code, $test->test_name, $test->priority, $test->status, $test->requested_at?->toDateTimeString(), $test->completed_at?->toDateTimeString()];
        }
    }

    private function safeCell(mixed $value): string
    {
        $cell = trim((string) ($value ?? ''));

        return preg_match('/^[=+\-@]/', $cell) === 1 ? "'".$cell : $cell;
    }
}
