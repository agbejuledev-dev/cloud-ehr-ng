@php
    $selectedDrug = old('drug_public_id', isset($prescription) ? $prescription->drug?->public_id : null);
    $prescribedAt = old('prescribed_at', isset($prescription) ? $prescription->prescribed_at?->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i'));
@endphp

<div class="row g-4">
    <div class="col-12">
        <label class="form-label" for="drug_public_id">Medicine <span class="text-danger">*</span></label>
        <select class="form-select @error('drug_public_id') is-invalid @enderror" id="drug_public_id" name="drug_public_id" required>
            <option value="">Select medicine from inventory</option>
            @foreach ($drugs as $drug)
                <option value="{{ $drug->public_id }}" @selected($selectedDrug === $drug->public_id)>
                    {{ $drug->display_name }} · Stock: {{ $drug->stock_quantity }} {{ $drug->unit }}(s){{ $drug->is_low_stock ? ' · LOW STOCK' : '' }}
                </option>
            @endforeach
        </select>
        @error('drug_public_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">The medicine name is stored as a clinical snapshot even if the inventory record changes later.</div>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="dosage">Dosage <span class="text-danger">*</span></label>
        <input class="form-control @error('dosage') is-invalid @enderror" id="dosage" name="dosage" value="{{ old('dosage', $prescription->dosage ?? '') }}" placeholder="e.g. 1 tablet" required>
        @error('dosage')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="frequency">Frequency <span class="text-danger">*</span></label>
        <input class="form-control @error('frequency') is-invalid @enderror" id="frequency" name="frequency" list="frequency-options" value="{{ old('frequency', $prescription->frequency ?? '') }}" placeholder="e.g. Twice daily" required>
        <datalist id="frequency-options">
            @foreach (config('pharmacy.frequencies', []) as $frequency)
                <option value="{{ $frequency }}">
            @endforeach
        </datalist>
        @error('frequency')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="duration">Duration <span class="text-danger">*</span></label>
        <input class="form-control @error('duration') is-invalid @enderror" id="duration" name="duration" value="{{ old('duration', $prescription->duration ?? '') }}" placeholder="e.g. 5 days" required>
        @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="quantity">Quantity <span class="text-danger">*</span></label>
        <input class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', $prescription->quantity ?? '') }}" required>
        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="prescribed_at">Prescribed at <span class="text-danger">*</span></label>
        <input class="form-control @error('prescribed_at') is-invalid @enderror" id="prescribed_at" name="prescribed_at" type="datetime-local" max="{{ now()->format('Y-m-d\TH:i') }}" value="{{ $prescribedAt }}" required>
        @error('prescribed_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="instructions">Patient instructions</label>
        <textarea class="form-control @error('instructions') is-invalid @enderror" id="instructions" name="instructions" rows="4" placeholder="Administration instructions, food requirements, warnings or counselling notes">{{ old('instructions', $prescription->instructions ?? '') }}</textarea>
        @error('instructions')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
