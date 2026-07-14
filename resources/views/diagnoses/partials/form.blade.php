@php
    $diagnosis = $diagnosis ?? null;
    $consultation = $consultation ?? $diagnosis?->consultation;
@endphp

<div class="appointment-patient-banner mb-4">
    <span class="patient-activity-icon"><i class="bi bi-person-vcard-fill"></i></span>
    <div>
        <small>Patient</small>
        <strong>{{ $patient->full_name }}</strong>
        <span>{{ $patient->patient_number }} · {{ ucfirst($patient->gender) }} · {{ $patient->age }} years</span>
    </div>
</div>

<div class="diagnosis-consultation-summary mb-4">
    <div>
        <span>Consultation</span>
        <strong>{{ $consultation->consulted_at->format('d M Y, H:i') }}</strong>
        <small>{{ \Illuminate\Support\Str::limit($consultation->chief_complaint, 120) }}</small>
    </div>
    <div>
        <span>Responsible doctor</span>
        <strong>Dr. {{ $consultation->doctor?->first_name }} {{ $consultation->doctor?->last_name }}</strong>
        <small>{{ $consultation->doctor?->staff_id ?? 'Staff ID unavailable' }}</small>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <label class="form-label" for="diagnosis_code">ICD-style diagnosis code</label>
        <input
            class="form-control @error('diagnosis_code') is-invalid @enderror"
            id="diagnosis_code"
            name="diagnosis_code"
            value="{{ old('diagnosis_code', $diagnosis?->diagnosis_code) }}"
            maxlength="30"
            placeholder="e.g. I10 or E11.9"
        >
        <div class="form-text">Optional. Codes are stored in uppercase.</div>
        @error('diagnosis_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="diagnosis_type">Diagnosis type <span class="text-danger">*</span></label>
        <select class="form-select @error('diagnosis_type') is-invalid @enderror" id="diagnosis_type" name="diagnosis_type" required>
            @foreach (config('diagnoses.types', []) as $value => $label)
                <option value="{{ $value }}" @selected(old('diagnosis_type', $diagnosis?->diagnosis_type ?? 'confirmed') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('diagnosis_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="severity">Severity <span class="text-danger">*</span></label>
        <select class="form-select @error('severity') is-invalid @enderror" id="severity" name="severity" required>
            @foreach (config('diagnoses.severities', []) as $value => $label)
                <option value="{{ $value }}" @selected(old('severity', $diagnosis?->severity ?? 'moderate') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('severity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="diagnosis_description">Diagnosis description <span class="text-danger">*</span></label>
        <textarea
            class="form-control @error('diagnosis_description') is-invalid @enderror"
            id="diagnosis_description"
            name="diagnosis_description"
            rows="4"
            maxlength="2000"
            required
            placeholder="Record the clinical diagnosis clearly and specifically."
        >{{ old('diagnosis_description', $diagnosis?->diagnosis_description) }}</textarea>
        @error('diagnosis_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="diagnosed_at">Diagnosed at</label>
        <input
            class="form-control @error('diagnosed_at') is-invalid @enderror"
            id="diagnosed_at"
            name="diagnosed_at"
            type="datetime-local"
            value="{{ old('diagnosed_at', $diagnosis?->diagnosed_at?->format('Y-m-d\\TH:i') ?? now()->format('Y-m-d\\TH:i')) }}"
            max="{{ now()->format('Y-m-d\\TH:i') }}"
        >
        @error('diagnosed_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="notes">Clinical notes</label>
        <textarea
            class="form-control @error('notes') is-invalid @enderror"
            id="notes"
            name="notes"
            rows="5"
            maxlength="5000"
            placeholder="Supporting findings, diagnostic reasoning or follow-up considerations."
        >{{ old('notes', $diagnosis?->notes) }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="clinical-form-actions mt-4">
    <a class="btn btn-outline-secondary" href="{{ $diagnosis ? route('patients.diagnoses.show', [$patient, $diagnosis]) : route('patients.consultations.show', [$patient, $consultation]) }}">
        Cancel
    </a>
    <button class="btn btn-primary" type="submit">
        <i class="bi bi-clipboard2-check-fill me-1"></i> {{ $submitLabel }}
    </button>
</div>
