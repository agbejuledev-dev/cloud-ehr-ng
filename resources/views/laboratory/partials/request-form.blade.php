@php
    $catalogue = config('laboratory.catalogue', []);
    $selectedCode = old('test_code', $test->test_code ?? '');
@endphp
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="catalogue">Test catalogue</label>
        <select class="form-select" id="catalogue" onchange="const item = this.options[this.selectedIndex]; document.getElementById('test_code').value=item.dataset.code||''; document.getElementById('test_name').value=item.dataset.name||''; document.getElementById('specimen_type').value=item.dataset.specimen||'other';">
            <option value="">Custom / select a test</option>
            @foreach($catalogue as $code => $item)
                <option value="{{ $code }}" data-code="{{ $code }}" data-name="{{ $item['name'] }}" data-specimen="{{ $item['specimen'] }}" @selected($selectedCode === $code)>{{ $code }} — {{ $item['name'] }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="test_code">Test code</label>
        <input class="form-control @error('test_code') is-invalid @enderror" id="test_code" name="test_code" value="{{ $selectedCode }}" maxlength="40">
        @error('test_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-5">
        <label class="form-label" for="test_name">Test name</label>
        <input class="form-control @error('test_name') is-invalid @enderror" id="test_name" name="test_name" value="{{ old('test_name', $test->test_name ?? '') }}" required maxlength="180">
        @error('test_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="specimen_type">Specimen</label>
        <select class="form-select @error('specimen_type') is-invalid @enderror" id="specimen_type" name="specimen_type" required>
            @foreach(config('laboratory.specimen_types', []) as $value => $label)<option value="{{ $value }}" @selected(old('specimen_type', $test->specimen_type ?? 'blood') === $value)>{{ $label }}</option>@endforeach
        </select>
        @error('specimen_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="priority">Priority</label>
        <select class="form-select @error('priority') is-invalid @enderror" id="priority" name="priority" required>
            @foreach(config('laboratory.priorities', []) as $value => $label)<option value="{{ $value }}" @selected(old('priority', $test->priority ?? 'routine') === $value)>{{ $label }}</option>@endforeach
        </select>
        @error('priority')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="requested_at">Requested at</label>
        <input class="form-control @error('requested_at') is-invalid @enderror" type="datetime-local" id="requested_at" name="requested_at" value="{{ old('requested_at', isset($test) ? $test->requested_at?->format('Y-m-d\\TH:i') : now()->format('Y-m-d\\TH:i')) }}" required>
        @error('requested_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="clinical_indication">Clinical indication</label>
        <textarea class="form-control @error('clinical_indication') is-invalid @enderror" id="clinical_indication" name="clinical_indication" rows="4" required>{{ old('clinical_indication', $test->clinical_indication ?? '') }}</textarea>
        @error('clinical_indication')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="notes">Request notes</label>
        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $test->notes ?? '') }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
