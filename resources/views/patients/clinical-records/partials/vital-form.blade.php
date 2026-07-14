@php
    $vital = $vital ?? null;
    $vitalAction = $vital
        ? route('patients.vital-signs.update', [$patient, $vital])
        : route('patients.vital-signs.store', $patient);
    $prefix = $vital ? 'vital-'.$vital->public_id : 'new-vital';
@endphp

<form method="POST" action="{{ $vitalAction }}" class="clinical-form clinical-form--compact">
    @csrf
    @if ($vital)
        @method('PUT')
    @endif

    @error('vital_signs')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <div class="row g-3">
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="{{ $prefix }}-systolic">Systolic BP</label>
            <input class="form-control" id="{{ $prefix }}-systolic" name="systolic_bp" type="number" min="50" max="300" value="{{ old('systolic_bp', $vital?->systolic_bp) }}" placeholder="mmHg">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="{{ $prefix }}-diastolic">Diastolic BP</label>
            <input class="form-control" id="{{ $prefix }}-diastolic" name="diastolic_bp" type="number" min="30" max="200" value="{{ old('diastolic_bp', $vital?->diastolic_bp) }}" placeholder="mmHg">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="{{ $prefix }}-pulse">Pulse</label>
            <input class="form-control" id="{{ $prefix }}-pulse" name="pulse_rate" type="number" min="20" max="250" value="{{ old('pulse_rate', $vital?->pulse_rate) }}" placeholder="bpm">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="{{ $prefix }}-respiration">Respiratory rate</label>
            <input class="form-control" id="{{ $prefix }}-respiration" name="respiratory_rate" type="number" min="5" max="80" value="{{ old('respiratory_rate', $vital?->respiratory_rate) }}" placeholder="breaths/min">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="{{ $prefix }}-temperature">Temperature</label>
            <input class="form-control" id="{{ $prefix }}-temperature" name="temperature_celsius" type="number" min="30" max="45" step="0.1" value="{{ old('temperature_celsius', $vital?->temperature_celsius) }}" placeholder="°C">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="{{ $prefix }}-oxygen">Oxygen saturation</label>
            <input class="form-control" id="{{ $prefix }}-oxygen" name="oxygen_saturation" type="number" min="50" max="100" value="{{ old('oxygen_saturation', $vital?->oxygen_saturation) }}" placeholder="%">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="{{ $prefix }}-height">Height</label>
            <input class="form-control" id="{{ $prefix }}-height" name="height_cm" type="number" min="30" max="250" step="0.01" value="{{ old('height_cm', $vital?->height_cm) }}" placeholder="cm">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="{{ $prefix }}-weight">Weight</label>
            <input class="form-control" id="{{ $prefix }}-weight" name="weight_kg" type="number" min="1" max="500" step="0.01" value="{{ old('weight_kg', $vital?->weight_kg) }}" placeholder="kg">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="{{ $prefix }}-glucose">Blood glucose</label>
            <input class="form-control" id="{{ $prefix }}-glucose" name="blood_glucose_mmol_l" type="number" min="0.5" max="50" step="0.01" value="{{ old('blood_glucose_mmol_l', $vital?->blood_glucose_mmol_l) }}" placeholder="mmol/L">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="{{ $prefix }}-pain">Pain score</label>
            <input class="form-control" id="{{ $prefix }}-pain" name="pain_score" type="number" min="0" max="10" value="{{ old('pain_score', $vital?->pain_score) }}" placeholder="0–10">
        </div>
        <div class="col-lg-6">
            <label class="form-label" for="{{ $prefix }}-measured">Measured at</label>
            <input class="form-control @error('measured_at') is-invalid @enderror" id="{{ $prefix }}-measured" name="measured_at" type="datetime-local" max="{{ now()->format('Y-m-d\\TH:i') }}" value="{{ old('measured_at', $vital?->measured_at?->format('Y-m-d\\TH:i') ?? now()->format('Y-m-d\\TH:i')) }}" required>
            @error('measured_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label" for="{{ $prefix }}-notes">Observation notes</label>
            <textarea class="form-control" id="{{ $prefix }}-notes" name="notes" rows="2">{{ old('notes', $vital?->notes) }}</textarea>
        </div>
    </div>

    <div class="clinical-form-actions">
        <p><i class="bi bi-calculator"></i> BMI is calculated automatically when height and weight are supplied.</p>
        <button class="btn btn-primary" type="submit"><i class="bi bi-heart-pulse-fill me-1"></i> {{ $vital ? 'Update vital signs' : 'Record vital signs' }}</button>
    </div>
</form>
