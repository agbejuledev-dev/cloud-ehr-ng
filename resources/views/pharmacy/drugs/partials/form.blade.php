<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label" for="generic_name">Generic name <span class="text-danger">*</span></label>
        <input class="form-control @error('generic_name') is-invalid @enderror" id="generic_name" name="generic_name" value="{{ old('generic_name', $drug->generic_name ?? '') }}" required>
        @error('generic_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="brand_name">Brand name</label>
        <input class="form-control @error('brand_name') is-invalid @enderror" id="brand_name" name="brand_name" value="{{ old('brand_name', $drug->brand_name ?? '') }}">
        @error('brand_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="strength">Strength</label>
        <input class="form-control @error('strength') is-invalid @enderror" id="strength" name="strength" value="{{ old('strength', $drug->strength ?? '') }}" placeholder="e.g. 500 mg">
        @error('strength')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="dosage_form">Dosage form <span class="text-danger">*</span></label>
        <select class="form-select @error('dosage_form') is-invalid @enderror" id="dosage_form" name="dosage_form" required><option value="">Select form</option>@foreach(config('pharmacy.dosage_forms', []) as $option)<option value="{{ $option }}" @selected(old('dosage_form', $drug->dosage_form ?? '') === $option)>{{ $option }}</option>@endforeach</select>
        @error('dosage_form')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="route">Route <span class="text-danger">*</span></label>
        <select class="form-select @error('route') is-invalid @enderror" id="route" name="route" required><option value="">Select route</option>@foreach(config('pharmacy.routes', []) as $option)<option value="{{ $option }}" @selected(old('route', $drug->route ?? '') === $option)>{{ $option }}</option>@endforeach</select>
        @error('route')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="manufacturer">Manufacturer</label>
        <input class="form-control @error('manufacturer') is-invalid @enderror" id="manufacturer" name="manufacturer" value="{{ old('manufacturer', $drug->manufacturer ?? '') }}">
        @error('manufacturer')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="batch_number">Batch number</label>
        <input class="form-control @error('batch_number') is-invalid @enderror" id="batch_number" name="batch_number" value="{{ old('batch_number', $drug->batch_number ?? '') }}">
        @error('batch_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="stock_quantity">Stock quantity <span class="text-danger">*</span></label>
        <input class="form-control @error('stock_quantity') is-invalid @enderror" id="stock_quantity" name="stock_quantity" type="number" min="0" value="{{ old('stock_quantity', $drug->stock_quantity ?? 0) }}" required>
        @error('stock_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="reorder_level">Reorder level <span class="text-danger">*</span></label>
        <input class="form-control @error('reorder_level') is-invalid @enderror" id="reorder_level" name="reorder_level" type="number" min="0" value="{{ old('reorder_level', $drug->reorder_level ?? 20) }}" required>
        @error('reorder_level')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="unit">Inventory unit <span class="text-danger">*</span></label>
        <select class="form-select @error('unit') is-invalid @enderror" id="unit" name="unit" required>@foreach(config('pharmacy.units', []) as $option)<option value="{{ $option }}" @selected(old('unit', $drug->unit ?? 'unit') === $option)>{{ ucfirst($option) }}</option>@endforeach</select>
        @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="expiry_date">Expiry date</label>
        <input class="form-control @error('expiry_date') is-invalid @enderror" id="expiry_date" name="expiry_date" type="date" value="{{ old('expiry_date', isset($drug) ? $drug->expiry_date?->toDateString() : '') }}">
        @error('expiry_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>@foreach(config('pharmacy.drug_statuses', []) as $value => $label)<option value="{{ $value }}" @selected(old('status', $drug->status ?? 'active') === $value)>{{ $label }}</option>@endforeach</select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
