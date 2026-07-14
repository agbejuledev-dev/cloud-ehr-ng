@php
    $nursingNote = $nursingNote ?? null;
    $noteAction = $nursingNote
        ? route('patients.nursing-notes.update', [$patient, $nursingNote])
        : route('patients.nursing-notes.store', $patient);
    $prefix = $nursingNote ? 'note-'.$nursingNote->public_id : 'new-note';
@endphp

<form method="POST" action="{{ $noteAction }}" class="clinical-form clinical-form--compact">
    @csrf
    @if ($nursingNote)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label" for="{{ $prefix }}-type">Note type</label>
            <select class="form-select @error('note_type') is-invalid @enderror" id="{{ $prefix }}-type" name="note_type" required>
                @foreach (config('clinical.nursing_note_types', []) as $value => $label)
                    <option value="{{ $value }}" @selected(old('note_type', $nursingNote?->note_type ?? 'general') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('note_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-8">
            <label class="form-label" for="{{ $prefix }}-observed">Observed at</label>
            <input class="form-control @error('observed_at') is-invalid @enderror" id="{{ $prefix }}-observed" name="observed_at" type="datetime-local" max="{{ now()->format('Y-m-d\\TH:i') }}" value="{{ old('observed_at', $nursingNote?->observed_at?->format('Y-m-d\\TH:i') ?? now()->format('Y-m-d\\TH:i')) }}" required>
            @error('observed_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label" for="{{ $prefix }}-body">Nursing note</label>
            <textarea class="form-control @error('note') is-invalid @enderror" id="{{ $prefix }}-body" name="note" rows="4" minlength="10" maxlength="10000" required>{{ old('note', $nursingNote?->note) }}</textarea>
            @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="clinical-form-actions">
        <p><i class="bi bi-lock-fill"></i> The authenticated nurse and timestamp are attached automatically.</p>
        <button class="btn btn-primary" type="submit"><i class="bi bi-journal-plus me-1"></i> {{ $nursingNote ? 'Update nursing note' : 'Record nursing note' }}</button>
    </div>
</form>
