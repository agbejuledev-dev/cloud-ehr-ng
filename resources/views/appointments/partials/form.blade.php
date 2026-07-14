@php
    $isEditing = isset($appointment);
    $patientValue = old('patient_public_id', $appointment->patient->public_id ?? $selectedPatient?->public_id);
    $departmentValue = old('department_public_id', $appointment->department?->public_id ?? '');
    $doctorValue = old('assigned_doctor_public_id', $appointment->assignedDoctor?->public_id ?? '');
    $scheduledValue = old(
        'scheduled_at',
        isset($appointment) ? $appointment->scheduled_at->format('Y-m-d\TH:i') : now()->addDay()->setTime(9, 0)->format('Y-m-d\TH:i'),
    );
    $durationValue = old(
        'duration_minutes',
        isset($appointment) && $appointment->ends_at
            ? max(15, $appointment->scheduled_at->diffInMinutes($appointment->ends_at))
            : 30,
    );
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please correct the highlighted fields.</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    @unless ($isEditing)
        <div class="col-lg-7">
            <label class="form-label" for="patient_public_id">Patient</label>
            <select class="form-select @error('patient_public_id') is-invalid @enderror" id="patient_public_id" name="patient_public_id" required>
                <option value="">Select patient</option>
                @foreach ($patients as $patientOption)
                    <option value="{{ $patientOption->public_id }}" @selected($patientValue === $patientOption->public_id)>
                        {{ $patientOption->patient_number }} — {{ $patientOption->full_name }}
                    </option>
                @endforeach
            </select>
            @error('patient_public_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @else
        <div class="col-12">
            <div class="appointment-patient-banner">
                <span class="content-card-icon"><i class="bi bi-person-vcard-fill"></i></span>
                <div>
                    <small>Patient</small>
                    <strong>{{ $appointment->patient->full_name }}</strong>
                    <span>{{ $appointment->patient->patient_number }}</span>
                </div>
            </div>
        </div>
    @endunless

    <div class="col-md-6 col-lg-5">
        <label class="form-label" for="appointment_type">Appointment type</label>
        <select class="form-select @error('appointment_type') is-invalid @enderror" id="appointment_type" name="appointment_type" required>
            @foreach (config('appointments.types', []) as $value => $label)
                <option value="{{ $value }}" @selected(old('appointment_type', $appointment->appointment_type ?? 'consultation') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('appointment_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6 col-lg-4">
        <label class="form-label" for="department_public_id">Department</label>
        <select class="form-select @error('department_public_id') is-invalid @enderror" id="department_public_id" name="department_public_id">
            <option value="">Not assigned</option>
            @foreach ($departments as $department)
                <option value="{{ $department->public_id }}" @selected($departmentValue === $department->public_id)>{{ $department->name }}</option>
            @endforeach
        </select>
        @error('department_public_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6 col-lg-4">
        <label class="form-label" for="assigned_doctor_public_id">Assigned doctor</label>
        <select class="form-select @error('assigned_doctor_public_id') is-invalid @enderror" id="assigned_doctor_public_id" name="assigned_doctor_public_id">
            <option value="">Not assigned</option>
            @foreach ($doctors as $doctor)
                <option value="{{ $doctor->public_id }}" @selected($doctorValue === $doctor->public_id)>
                    Dr. {{ $doctor->first_name }} {{ $doctor->last_name }} · {{ $doctor->staff_id }}
                </option>
            @endforeach
        </select>
        @error('assigned_doctor_public_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6 col-lg-4">
        <label class="form-label" for="scheduled_at">Date and time</label>
        <input class="form-control @error('scheduled_at') is-invalid @enderror" id="scheduled_at" name="scheduled_at" type="datetime-local" value="{{ $scheduledValue }}" required>
        @error('scheduled_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6 col-lg-4">
        <label class="form-label" for="duration_minutes">Duration</label>
        <select class="form-select @error('duration_minutes') is-invalid @enderror" id="duration_minutes" name="duration_minutes" required>
            @foreach (config('appointments.durations', []) as $duration)
                <option value="{{ $duration }}" @selected((int) $durationValue === $duration)>{{ $duration }} minutes</option>
            @endforeach
        </select>
        @error('duration_minutes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="reason">Reason for appointment</label>
        <textarea class="form-control @error('reason') is-invalid @enderror" id="reason" name="reason" rows="4" required>{{ old('reason', $appointment->reason ?? '') }}</textarea>
        @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="notes">Administrative notes <span class="text-muted">(optional)</span></label>
        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $appointment->notes ?? '') }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
