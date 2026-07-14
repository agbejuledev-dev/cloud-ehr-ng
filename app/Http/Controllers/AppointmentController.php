<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CancelAppointmentRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Patient;
use App\Models\User;
use App\Services\Appointment\AppointmentService;
use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Appointment::class);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(array_keys(config('appointments.statuses', [])))],
            'date' => ['nullable', 'date'],
        ]);

        $appointments = Appointment::query()
            ->with([
                'patient:id,public_id,patient_number,first_name,middle_name,surname,phone',
                'assignedDoctor:id,public_id,first_name,last_name,staff_id',
                'department:id,public_id,name,code',
            ])
            ->when(
                $request->user()->hasRole('doctor') && ! $request->user()->hasRole('administrator'),
                fn (Builder $query): Builder => $query->where('assigned_doctor_id', $request->user()->getKey()),
            )
            ->when(filled($filters['q'] ?? null), function (Builder $query) use ($filters): void {
                $term = '%'.trim((string) $filters['q']).'%';
                $query->where(function (Builder $search) use ($term): void {
                    $search->where('appointment_number', 'like', $term)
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
            ->when(filled($filters['date'] ?? null), fn (Builder $query): Builder => $query->whereDate('scheduled_at', $filters['date']))
            ->orderBy('scheduled_at')
            ->paginate(15)
            ->withQueryString();

        $scope = Appointment::query()
            ->when(
                $request->user()->hasRole('doctor') && ! $request->user()->hasRole('administrator'),
                fn (Builder $query): Builder => $query->where('assigned_doctor_id', $request->user()->getKey()),
            );

        return view('appointments.index', [
            'appointments' => $appointments,
            'filters' => $filters,
            'scheduledToday' => (clone $scope)->whereDate('scheduled_at', today())->whereIn('status', ['scheduled', 'checked_in'])->count(),
            'checkedInToday' => (clone $scope)->whereDate('scheduled_at', today())->where('status', 'checked_in')->count(),
            'upcomingCount' => (clone $scope)->where('scheduled_at', '>=', now())->where('status', 'scheduled')->count(),
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Appointment::class);

        return view('appointments.create', $this->formData($request->query('patient')));
    }

    public function store(
        StoreAppointmentRequest $request,
        AppointmentService $appointments,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $appointment = $appointments->create($request->validated(), $request->user());

        $auditLogger->record(
            request: $request,
            event: 'appointment',
            action: 'appointment.created',
            user: $request->user(),
            subject: $appointment,
            description: 'Scheduled appointment '.$appointment->appointment_number.'.',
            newValues: $this->auditValues($appointment),
            statusCode: 201,
        );

        return redirect()
            ->route('appointments.show', $appointment)
            ->with('status', 'Appointment scheduled successfully.');
    }

    public function show(Request $request, Appointment $appointment, AuditLogger $auditLogger): View
    {
        Gate::authorize('view', $appointment);

        $appointment->load([
            'patient',
            'department',
            'assignedDoctor:id,public_id,first_name,last_name,staff_id',
            'creator:id,public_id,first_name,last_name,staff_id',
            'consultation.doctor:id,public_id,first_name,last_name,staff_id',
        ]);

        $auditLogger->record(
            request: $request,
            event: 'appointment',
            action: 'appointment.viewed',
            user: $request->user(),
            subject: $appointment,
            description: 'Viewed appointment '.$appointment->appointment_number.'.',
        );

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Request $request, Appointment $appointment): View
    {
        Gate::authorize('update', $appointment);

        $appointment->load(['patient', 'department', 'assignedDoctor']);

        return view('appointments.edit', [
            'appointment' => $appointment,
            ...$this->formData($appointment->patient->public_id),
        ]);
    }

    public function update(
        UpdateAppointmentRequest $request,
        Appointment $appointment,
        AppointmentService $appointments,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        Gate::authorize('update', $appointment);

        $oldValues = $this->auditValues($appointment);
        $appointment = $appointments->update($appointment, $request->validated());

        $auditLogger->record(
            request: $request,
            event: 'appointment',
            action: 'appointment.updated',
            user: $request->user(),
            subject: $appointment,
            description: 'Updated appointment '.$appointment->appointment_number.'.',
            oldValues: $oldValues,
            newValues: $this->auditValues($appointment),
        );

        return redirect()
            ->route('appointments.show', $appointment)
            ->with('status', 'Appointment updated successfully.');
    }

    public function checkIn(
        Request $request,
        Appointment $appointment,
        AppointmentService $appointments,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        Gate::authorize('checkIn', $appointment);

        $oldValues = $this->auditValues($appointment);
        $appointment = $appointments->checkIn($appointment);

        $auditLogger->record(
            request: $request,
            event: 'appointment',
            action: 'appointment.checked_in',
            user: $request->user(),
            subject: $appointment,
            description: 'Checked in appointment '.$appointment->appointment_number.'.',
            oldValues: $oldValues,
            newValues: $this->auditValues($appointment),
        );

        return back()->with('status', 'Patient checked in successfully.');
    }

    public function cancel(
        CancelAppointmentRequest $request,
        Appointment $appointment,
        AppointmentService $appointments,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        Gate::authorize('cancel', $appointment);

        $oldValues = $this->auditValues($appointment);
        $appointment = $appointments->cancel($appointment, $request->validated('cancellation_reason'));

        $auditLogger->record(
            request: $request,
            event: 'appointment',
            action: 'appointment.cancelled',
            user: $request->user(),
            subject: $appointment,
            description: 'Cancelled appointment '.$appointment->appointment_number.'.',
            oldValues: $oldValues,
            newValues: $this->auditValues($appointment),
        );

        return back()->with('status', 'Appointment cancelled.');
    }

    /** @return array<string, mixed> */
    private function formData(?string $patientPublicId = null): array
    {
        return [
            'patients' => Patient::query()->orderBy('surname')->orderBy('first_name')->limit(250)->get(),
            'selectedPatient' => filled($patientPublicId)
                ? Patient::query()->where('public_id', $patientPublicId)->first()
                : null,
            'departments' => Department::query()->where('is_active', true)->orderBy('name')->get(),
            'doctors' => User::query()
                ->where('status', 'active')
                ->whereNull('deactivated_at')
                ->whereHas('roles', fn ($query) => $query->where('slug', 'doctor')->where('is_active', true))
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get(),
        ];
    }

    /** @return array<string, mixed> */
    private function auditValues(Appointment $appointment): array
    {
        return $appointment->only([
            'appointment_number',
            'patient_id',
            'department_id',
            'assigned_doctor_id',
            'scheduled_at',
            'ends_at',
            'appointment_type',
            'reason',
            'status',
            'cancellation_reason',
            'checked_in_at',
            'completed_at',
            'notes',
        ]);
    }
}
