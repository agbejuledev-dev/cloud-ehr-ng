@php
    $history = $history ?? null;
    $historyAction = $history
        ? route('patients.medical-histories.update', [$patient, $history])
        : route('patients.medical-histories.store', $patient);
@endphp

<form method="POST" action="{{ $historyAction }}" class="clinical-form">
    @csrf
    @if ($history)
        @method('PUT')
    @endif

    @error('medical_history')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="past_illness">Past illnesses</label>
            <textarea class="form-control @error('past_illness') is-invalid @enderror" id="past_illness" name="past_illness" rows="3">{{ old('past_illness', $history?->past_illness) }}</textarea>
            @error('past_illness')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="current_illness">Current illness</label>
            <textarea class="form-control @error('current_illness') is-invalid @enderror" id="current_illness" name="current_illness" rows="3">{{ old('current_illness', $history?->current_illness) }}</textarea>
            @error('current_illness')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="family_history">Family history</label>
            <textarea class="form-control" id="family_history" name="family_history" rows="3">{{ old('family_history', $history?->family_history) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="allergies">Allergies</label>
            <textarea class="form-control" id="allergies" name="allergies" rows="3" placeholder="State no known allergies where appropriate">{{ old('allergies', $history?->allergies) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="operations">Previous operations</label>
            <textarea class="form-control" id="operations" name="operations" rows="3">{{ old('operations', $history?->operations) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="immunization">Immunization history</label>
            <textarea class="form-control" id="immunization" name="immunization" rows="3">{{ old('immunization', $history?->immunization) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="blood_pressure_history">Blood-pressure history</label>
            <textarea class="form-control" id="blood_pressure_history" name="blood_pressure_history" rows="3">{{ old('blood_pressure_history', $history?->blood_pressure_history) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="drug_history">Medication and drug history</label>
            <textarea class="form-control" id="drug_history" name="drug_history" rows="3">{{ old('drug_history', $history?->drug_history) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="lifestyle">Lifestyle</label>
            <textarea class="form-control" id="lifestyle" name="lifestyle" rows="3">{{ old('lifestyle', $history?->lifestyle) }}</textarea>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="smoking_status">Smoking status</label>
            <select class="form-select" id="smoking_status" name="smoking_status">
                <option value="">Select</option>
                @foreach (config('clinical.smoking_statuses', []) as $value => $label)
                    <option value="{{ $value }}" @selected(old('smoking_status', $history?->smoking_status) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="alcohol_use">Alcohol use</label>
            <select class="form-select" id="alcohol_use" name="alcohol_use">
                <option value="">Select</option>
                @foreach (config('clinical.alcohol_use', []) as $value => $label)
                    <option value="{{ $value }}" @selected(old('alcohol_use', $history?->alcohol_use) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-8">
            <label class="form-label" for="history_notes">Additional clinical notes</label>
            <textarea class="form-control" id="history_notes" name="notes" rows="3">{{ old('notes', $history?->notes) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="effective_from">Effective date</label>
            <input class="form-control @error('effective_from') is-invalid @enderror" id="effective_from" name="effective_from" type="date" max="{{ today()->toDateString() }}" value="{{ old('effective_from', $history?->effective_from?->toDateString() ?? today()->toDateString()) }}">
            @error('effective_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="clinical-form-actions">
        <p><i class="bi bi-shield-check"></i> Saving creates an auditable current revision. Previous revisions remain preserved.</p>
        <button class="btn btn-primary" type="submit"><i class="bi bi-save-fill me-1"></i> {{ $history ? 'Save new revision' : 'Record medical history' }}</button>
    </div>
</form>
