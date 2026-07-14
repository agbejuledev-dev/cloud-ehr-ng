@php
    $linkedAppointment = $appointment ?? $consultation->appointment ?? null;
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

@if ($linkedAppointment)
    <input type="hidden" name="appointment_public_id" value="{{ $linkedAppointment->public_id }}">
    <div class="appointment-patient-banner mb-4">
        <span class="content-card-icon"><i class="bi bi-calendar-check-fill"></i></span>
        <div>
            <small>Linked appointment</small>
            <strong>{{ $linkedAppointment->appointment_number }}</strong>
            <span>{{ $linkedAppointment->scheduled_at->format('d M Y, H:i') }}</span>
        </div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <label class="form-label" for="chief_complaint">Chief complaint</label>
        <textarea class="form-control @error('chief_complaint') is-invalid @enderror" id="chief_complaint" name="chief_complaint" rows="3" required>{{ old('chief_complaint', $consultation->chief_complaint ?? '') }}</textarea>
        @error('chief_complaint')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-lg-4">
        <label class="form-label" for="consulted_at">Consulted at</label>
        <input class="form-control @error('consulted_at') is-invalid @enderror" id="consulted_at" name="consulted_at" type="datetime-local" value="{{ old('consulted_at', isset($consultation) ? $consultation->consulted_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}">
        @error('consulted_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="symptoms">Symptoms</label>
        <textarea class="form-control @error('symptoms') is-invalid @enderror" id="symptoms" name="symptoms" rows="3">{{ old('symptoms', $consultation->symptoms ?? '') }}</textarea>
        @error('symptoms')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="clinical_notes">Clinical notes</label>
        <textarea class="form-control @error('clinical_notes') is-invalid @enderror" id="clinical_notes" name="clinical_notes" rows="7">{{ old('clinical_notes', $consultation->clinical_notes ?? '') }}</textarea>
        @error('clinical_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="treatment_plan">Treatment plan</label>
        <textarea class="form-control @error('treatment_plan') is-invalid @enderror" id="treatment_plan" name="treatment_plan" rows="5">{{ old('treatment_plan', $consultation->treatment_plan ?? '') }}</textarea>
        @error('treatment_plan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="follow_up_date">Follow-up date <span class="text-muted">(optional)</span></label>
        <input class="form-control @error('follow_up_date') is-invalid @enderror" id="follow_up_date" name="follow_up_date" type="date" value="{{ old('follow_up_date', isset($consultation) && $consultation->follow_up_date ? $consultation->follow_up_date->format('Y-m-d') : '') }}">
        @error('follow_up_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
