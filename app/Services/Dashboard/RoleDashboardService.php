<?php

declare(strict_types=1);

namespace App\Services\Dashboard;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Consultation;
use App\Models\Department;
use App\Models\Diagnosis;
use App\Models\Drug;
use App\Models\LaboratoryResult;
use App\Models\LaboratoryTest;
use App\Models\NursingNote;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use App\Models\VitalSign;
use Illuminate\Support\Carbon;

final class RoleDashboardService
{
    /**
     * @return array{
     *     role_slug: string,
     *     role_name: string,
     *     eyebrow: string,
     *     headline: string,
     *     description: string,
     *     metrics: array<int, array{label: string, value: string, icon: string, tone: string}>,
     *     capabilities: array<int, array{title: string, description: string, icon: string, status: string}>,
     *     activities: array<int, array{title: string, meta: string, icon: string, time: string}>,
     *     show_system_health: bool,
     *     show_security_overview: bool
     * }
     */
    public function build(User $user): array
    {
        $role = $user->primaryRole();
        $roleSlug = $role?->slug ?? 'hospital_staff';

        return [
            'role_slug' => $roleSlug,
            'role_name' => $role?->name ?? 'Hospital Staff',
            ...$this->copyFor($roleSlug),
            'metrics' => $this->metricsFor($roleSlug, $user),
            'capabilities' => $this->capabilitiesFor($roleSlug),
            'activities' => $this->activitiesFor($roleSlug, $user),
            'show_system_health' => $roleSlug === 'administrator',
            'show_security_overview' => $roleSlug === 'administrator',
        ];
    }

    /** @return array{eyebrow: string, headline: string, description: string} */
    private function copyFor(string $roleSlug): array
    {
        return match ($roleSlug) {
            'administrator' => [
                'eyebrow' => 'Hospital administration',
                'headline' => 'System oversight and governance',
                'description' => 'Monitor staff access, patient activity, departments, security events and platform readiness from one secure workspace.',
            ],
            'doctor' => [
                'eyebrow' => 'Clinical workspace',
                'headline' => 'Coordinate safe, informed patient care',
                'description' => 'Review today’s clinical workload, consultation activity, diagnoses and laboratory requests assigned to your account.',
            ],
            'nurse' => [
                'eyebrow' => 'Nursing workspace',
                'headline' => 'Keep patient observations current',
                'description' => 'Track today’s patient flow, vital-sign recordings and nursing documentation from a focused clinical workspace.',
            ],
            'records_officer' => [
                'eyebrow' => 'Health information management',
                'headline' => 'Maintain accurate patient records',
                'description' => 'Monitor registrations, appointments and record activity while preserving the quality of patient demographics.',
            ],
            'laboratory_scientist' => [
                'eyebrow' => 'Laboratory workspace',
                'headline' => 'Move test requests to verified results',
                'description' => 'Track the laboratory queue, assigned investigations, completed tests and result-entry activity.',
            ],
            'pharmacist' => [
                'eyebrow' => 'Pharmacy workspace',
                'headline' => 'Support safe dispensing and stock control',
                'description' => 'Monitor pending prescriptions, dispensing activity and medicines that require inventory attention.',
            ],
            default => [
                'eyebrow' => 'Hospital workspace',
                'headline' => 'Secure access to CloudEHR NG',
                'description' => 'Your account is active. Available information is limited to the permissions assigned by hospital administration.',
            ],
        };
    }

    /** @return array<int, array{label: string, value: string, icon: string, tone: string}> */
    private function metricsFor(string $roleSlug, User $user): array
    {
        return match ($roleSlug) {
            'administrator' => [
                $this->metric('Active staff', User::query()->where('status', 'active')->count(), 'bi-people-fill', 'primary'),
                $this->metric('Patient records', Patient::query()->count(), 'bi-person-vcard-fill', 'success'),
                $this->metric('Appointments today', Appointment::query()->whereDate('scheduled_at', today())->count(), 'bi-calendar2-check-fill', 'info'),
                $this->metric('Audit events today', AuditLog::query()->whereDate('created_at', today())->count(), 'bi-shield-check', 'warning'),
            ],
            'doctor' => [
                $this->metric('Appointments today', Appointment::query()->where('assigned_doctor_id', $user->getKey())->whereDate('scheduled_at', today())->count(), 'bi-calendar2-pulse-fill', 'primary'),
                $this->metric('Open consultations', Consultation::query()->where('doctor_id', $user->getKey())->where('status', 'draft')->count(), 'bi-clipboard2-pulse-fill', 'warning'),
                $this->metric('Lab requests pending', LaboratoryTest::query()->where('requested_by', $user->getKey())->whereIn('status', ['requested', 'received', 'processing'])->count(), 'bi-test-tube', 'info'),
                $this->metric('Diagnoses today', Diagnosis::query()->where('doctor_id', $user->getKey())->whereDate('diagnosed_at', today())->count(), 'bi-clipboard2-check-fill', 'success'),
            ],
            'nurse' => [
                $this->metric('Patients in today’s flow', Appointment::query()->whereDate('scheduled_at', today())->whereIn('status', ['scheduled', 'checked_in'])->count(), 'bi-people-fill', 'primary'),
                $this->metric('Vitals recorded today', VitalSign::query()->where('recorded_by', $user->getKey())->whereDate('measured_at', today())->count(), 'bi-heart-pulse-fill', 'success'),
                $this->metric('Nursing notes today', NursingNote::query()->where('nurse_id', $user->getKey())->whereDate('observed_at', today())->count(), 'bi-journal-medical', 'info'),
                $this->metric('Patient records available', Patient::query()->count(), 'bi-person-vcard-fill', 'neutral'),
            ],
            'records_officer' => [
                $this->metric('Total patients', Patient::query()->count(), 'bi-person-vcard-fill', 'primary'),
                $this->metric('Registered today', Patient::query()->whereDate('registration_date', today())->count(), 'bi-person-plus-fill', 'success'),
                $this->metric('Appointments today', Appointment::query()->whereDate('scheduled_at', today())->count(), 'bi-calendar2-check-fill', 'info'),
                $this->metric('Departments', Department::query()->where('is_active', true)->count(), 'bi-buildings-fill', 'neutral'),
            ],
            'laboratory_scientist' => [
                $this->metric('Pending queue', LaboratoryTest::query()->whereIn('status', ['requested', 'received'])->count(), 'bi-hourglass-split', 'warning'),
                $this->metric('Assigned to me', LaboratoryTest::query()->where('assigned_to', $user->getKey())->whereIn('status', ['received', 'processing'])->count(), 'bi-person-workspace', 'primary'),
                $this->metric('Completed today', LaboratoryTest::query()->whereDate('completed_at', today())->count(), 'bi-check2-circle', 'success'),
                $this->metric('Results entered today', LaboratoryResult::query()->where('entered_by', $user->getKey())->whereDate('result_date', today())->count(), 'bi-file-earmark-medical-fill', 'info'),
            ],
            'pharmacist' => [
                $this->metric('Pending prescriptions', Prescription::query()->where('status', 'pending')->count(), 'bi-prescription2', 'warning'),
                $this->metric('Dispensed today', Prescription::query()->where('dispensed_by', $user->getKey())->whereDate('dispensed_at', today())->count(), 'bi-bag-check-fill', 'success'),
                $this->metric('Low-stock medicines', Drug::query()->where('status', 'active')->whereColumn('stock_quantity', '<=', 'reorder_level')->count(), 'bi-exclamation-triangle-fill', 'danger'),
                $this->metric('Active medicines', Drug::query()->where('status', 'active')->count(), 'bi-capsule-pill', 'primary'),
            ],
            default => [
                $this->metric('Staff ID', $user->staff_id ?: 'Not assigned', 'bi-person-vcard-fill', 'primary', false),
                $this->metric('Account', 'Active', 'bi-check-circle-fill', 'success', false),
                $this->metric('Department', $user->department?->name ?? 'Not assigned', 'bi-building-fill', 'info', false),
                $this->metric('Last login', $user->last_login_at?->format('d M, H:i') ?? 'First login', 'bi-clock-history', 'neutral', false),
            ],
        };
    }

    /** @return array<int, array{title: string, description: string, icon: string, status: string}> */
    private function capabilitiesFor(string $roleSlug): array
    {
        return match ($roleSlug) {
            'administrator' => [
                $this->capability('User and role governance', 'Create staff accounts, assign roles and enforce least-privilege access.', 'bi-person-gear', 'Access configured'),
                $this->capability('Audit and reporting oversight', 'Review authentication and record activity for accountability and compliance.', 'bi-clipboard-data-fill', 'Access configured'),
                $this->capability('Backup and platform readiness', 'Monitor database connectivity and prepare recovery operations.', 'bi-cloud-check-fill', 'Admin only'),
            ],
            'doctor' => [
                $this->capability('Patient consultations', 'Document complaints, symptoms, clinical notes, treatment plans and follow-up dates.', 'bi-clipboard2-pulse-fill', 'Access configured'),
                $this->capability('Diagnosis and prescribing', 'Record diagnoses and create prescriptions within authorized clinical encounters.', 'bi-prescription2', 'Access configured'),
                $this->capability('Laboratory requests', 'Request investigations and review completed laboratory results.', 'bi-test-tube', 'Access configured'),
            ],
            'nurse' => [
                $this->capability('Vital-sign observations', 'Capture blood pressure, temperature, pulse, oxygen saturation, height and weight.', 'bi-heart-pulse-fill', 'Access configured'),
                $this->capability('Nursing documentation', 'Record observations and care notes against the correct patient and appointment.', 'bi-journal-medical', 'Access configured'),
                $this->capability('Clinical record review', 'View patient records, histories, diagnoses and current prescriptions.', 'bi-folder2-open', 'Read access'),
            ],
            'records_officer' => [
                $this->capability('Patient registration', 'Create unique patient records and capture Nigerian demographic information.', 'bi-person-plus-fill', 'Access configured'),
                $this->capability('Demographic quality', 'Update contact, location, next-of-kin and identification information.', 'bi-card-checklist', 'Access configured'),
                $this->capability('Appointment coordination', 'Create, reschedule and cancel appointments while preserving history.', 'bi-calendar2-week-fill', 'Access configured'),
            ],
            'laboratory_scientist' => [
                $this->capability('Laboratory queue', 'Receive and prioritize investigation requests submitted by clinicians.', 'bi-list-check', 'Access configured'),
                $this->capability('Result documentation', 'Enter structured findings, interpretation and reference ranges.', 'bi-file-earmark-medical-fill', 'Access configured'),
                $this->capability('Result verification', 'Complete tests and verify results before clinical review.', 'bi-patch-check-fill', 'Access configured'),
            ],
            'pharmacist' => [
                $this->capability('Prescription review', 'Review authorized prescriptions before dispensing medication.', 'bi-prescription2', 'Access configured'),
                $this->capability('Dispensing control', 'Record quantities, dispensing notes, staff identity and completion time.', 'bi-bag-check-fill', 'Access configured'),
                $this->capability('Medicine inventory', 'Monitor available stock, reorder levels, batches and expiry dates.', 'bi-capsule-pill', 'Access configured'),
            ],
            default => [
                $this->capability('Account access', 'Use the profile and password tools available to your assigned permissions.', 'bi-shield-lock-fill', 'Secure'),
            ],
        };
    }

    /** @return array<int, array{title: string, meta: string, icon: string, time: string}> */
    private function activitiesFor(string $roleSlug, User $user): array
    {
        return match ($roleSlug) {
            'administrator' => $this->adminActivities(),
            'doctor' => $this->doctorActivities($user),
            'nurse' => $this->nurseActivities($user),
            'records_officer' => $this->recordsActivities(),
            'laboratory_scientist' => $this->laboratoryActivities($user),
            'pharmacist' => $this->pharmacyActivities(),
            default => $this->accountActivities($user),
        };
    }

    /** @return array<int, array{title: string, meta: string, icon: string, time: string}> */
    private function adminActivities(): array
    {
        return AuditLog::query()
            ->with('user:id,name')
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(fn (AuditLog $log): array => [
                'title' => $log->description ?: str_replace('.', ' ', ucfirst($log->action)),
                'meta' => $log->user?->name ?? 'System process',
                'icon' => 'bi-shield-check',
                'time' => $this->humanTime($log->created_at),
            ])
            ->all();
    }

    /** @return array<int, array{title: string, meta: string, icon: string, time: string}> */
    private function doctorActivities(User $user): array
    {
        return Appointment::query()
            ->with('patient:id,first_name,middle_name,surname')
            ->where('assigned_doctor_id', $user->getKey())
            ->orderByDesc('scheduled_at')
            ->limit(5)
            ->get()
            ->map(fn (Appointment $appointment): array => [
                'title' => $appointment->patient?->full_name ?? 'Patient appointment',
                'meta' => ucfirst($appointment->appointment_type).' · '.ucfirst($appointment->status),
                'icon' => 'bi-calendar2-pulse-fill',
                'time' => $this->humanTime($appointment->scheduled_at),
            ])
            ->all();
    }

    /** @return array<int, array{title: string, meta: string, icon: string, time: string}> */
    private function nurseActivities(User $user): array
    {
        $vitals = VitalSign::query()
            ->with('patient:id,first_name,middle_name,surname')
            ->where('recorded_by', $user->getKey())
            ->latest('measured_at')
            ->limit(5)
            ->get();

        return $vitals
            ->map(fn (VitalSign $vital): array => [
                'title' => $vital->patient?->full_name ?? 'Patient observation',
                'meta' => 'Vital signs recorded',
                'icon' => 'bi-heart-pulse-fill',
                'time' => $this->humanTime($vital->measured_at),
            ])
            ->all();
    }

    /** @return array<int, array{title: string, meta: string, icon: string, time: string}> */
    private function recordsActivities(): array
    {
        return Patient::query()
            ->latest('registration_date')
            ->limit(5)
            ->get(['id', 'first_name', 'middle_name', 'surname', 'patient_number', 'registration_date'])
            ->map(fn (Patient $patient): array => [
                'title' => $patient->full_name,
                'meta' => 'Registered as '.$patient->patient_number,
                'icon' => 'bi-person-plus-fill',
                'time' => $this->humanTime($patient->registration_date),
            ])
            ->all();
    }

    /** @return array<int, array{title: string, meta: string, icon: string, time: string}> */
    private function laboratoryActivities(User $user): array
    {
        return LaboratoryTest::query()
            ->with('patient:id,first_name,middle_name,surname')
            ->where(function ($query) use ($user): void {
                $query->where('assigned_to', $user->getKey())
                    ->orWhereNull('assigned_to');
            })
            ->latest('requested_at')
            ->limit(5)
            ->get()
            ->map(fn (LaboratoryTest $test): array => [
                'title' => $test->test_name,
                'meta' => ($test->patient?->full_name ?? 'Patient').' · '.ucfirst($test->status),
                'icon' => 'bi-test-tube',
                'time' => $this->humanTime($test->requested_at),
            ])
            ->all();
    }

    /** @return array<int, array{title: string, meta: string, icon: string, time: string}> */
    private function pharmacyActivities(): array
    {
        return Prescription::query()
            ->with('patient:id,first_name,middle_name,surname')
            ->latest('prescribed_at')
            ->limit(5)
            ->get()
            ->map(fn (Prescription $prescription): array => [
                'title' => $prescription->drug_name,
                'meta' => ($prescription->patient?->full_name ?? 'Patient').' · '.ucfirst($prescription->status),
                'icon' => 'bi-prescription2',
                'time' => $this->humanTime($prescription->prescribed_at),
            ])
            ->all();
    }

    /** @return array<int, array{title: string, meta: string, icon: string, time: string}> */
    private function accountActivities(User $user): array
    {
        return AuditLog::query()
            ->where('user_id', $user->getKey())
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(fn (AuditLog $log): array => [
                'title' => $log->description ?: str_replace('.', ' ', ucfirst($log->action)),
                'meta' => 'Account activity',
                'icon' => 'bi-shield-check',
                'time' => $this->humanTime($log->created_at),
            ])
            ->all();
    }

    /** @return array{label: string, value: string, icon: string, tone: string} */
    private function metric(string $label, int|string $value, string $icon, string $tone, bool $formatNumber = true): array
    {
        return [
            'label' => $label,
            'value' => is_int($value) && $formatNumber ? number_format($value) : (string) $value,
            'icon' => $icon,
            'tone' => $tone,
        ];
    }

    /** @return array{title: string, description: string, icon: string, status: string} */
    private function capability(string $title, string $description, string $icon, string $status): array
    {
        return compact('title', 'description', 'icon', 'status');
    }

    private function humanTime(?Carbon $date): string
    {
        return $date?->diffForHumans() ?? 'Not recorded';
    }
}
