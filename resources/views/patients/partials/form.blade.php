@php
    $nextOfKinModel = $patient?->nextOfKin();
    $emergencyModel = $patient?->emergencyContact();
    $nextOfKin = old('next_of_kin', $nextOfKinModel?->only(['full_name', 'relationship', 'phone', 'alternate_phone', 'address']) ?? []);
    $emergencyContact = old('emergency_contact', $emergencyModel?->only(['full_name', 'relationship', 'phone', 'alternate_phone', 'address']) ?? []);
@endphp

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <div class="d-flex gap-2 align-items-start">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Please correct the highlighted fields.</strong>
                <p class="mb-0">No patient information was saved.</p>
            </div>
        </div>
    </div>
@endif

<section class="patient-form-section">
    <div class="patient-form-heading">
        <span><i class="bi bi-person-vcard-fill"></i></span>
        <div><h2>Personal information</h2><p>Identity and contact details used throughout the hospital record.</p></div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label" for="first_name">First name <span class="text-danger">*</span></label>
            <input class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name', $patient?->first_name) }}" maxlength="100" required autocomplete="given-name">
            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="middle_name">Middle name</label>
            <input class="form-control @error('middle_name') is-invalid @enderror" id="middle_name" name="middle_name" value="{{ old('middle_name', $patient?->middle_name) }}" maxlength="100" autocomplete="additional-name">
            @error('middle_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="surname">Surname <span class="text-danger">*</span></label>
            <input class="form-control @error('surname') is-invalid @enderror" id="surname" name="surname" value="{{ old('surname', $patient?->surname) }}" maxlength="100" required autocomplete="family-name">
            @error('surname')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="gender">Gender <span class="text-danger">*</span></label>
            <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                <option value="">Select gender</option>
                @foreach (config('nigeria.genders') as $value => $label)
                    <option value="{{ $value }}" @selected(old('gender', $patient?->gender) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="date_of_birth">Date of birth <span class="text-danger">*</span></label>
            <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $patient?->date_of_birth?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required data-age-source>
            @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Calculated age</label>
            <div class="form-control patient-age-output" data-age-output>{{ $patient?->age ? $patient->age.' years' : 'Select date of birth' }}</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="phone">Phone</label>
            <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $patient?->phone) }}" maxlength="30" autocomplete="tel" placeholder="e.g. 08012345678">
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $patient?->email) }}" maxlength="255" autocomplete="email">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label" for="address">Residential address <span class="text-danger">*</span></label>
            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" maxlength="1000" required autocomplete="street-address">{{ old('address', $patient?->address) }}</textarea>
            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</section>

<section class="patient-form-section">
    <div class="patient-form-heading">
        <span><i class="bi bi-geo-alt-fill"></i></span>
        <div><h2>Location and social details</h2><p>Nigerian location, identity and demographic information.</p></div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="state">State <span class="text-danger">*</span></label>
            <select class="form-select @error('state') is-invalid @enderror" id="state" name="state" required>
                <option value="">Select state</option>
                @foreach (config('nigeria.states') as $state)
                    <option value="{{ $state }}" @selected(old('state', $patient?->state) === $state)>{{ $state }}</option>
                @endforeach
            </select>
            @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="local_government">Local government area <span class="text-danger">*</span></label>
            <input class="form-control @error('local_government') is-invalid @enderror" id="local_government" name="local_government" value="{{ old('local_government', $patient?->local_government) }}" maxlength="120" required>
            @error('local_government')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="marital_status">Marital status</label>
            <select class="form-select @error('marital_status') is-invalid @enderror" id="marital_status" name="marital_status">
                <option value="">Not specified</option>
                @foreach (config('nigeria.marital_statuses') as $value => $label)
                    <option value="{{ $value }}" @selected(old('marital_status', $patient?->marital_status) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('marital_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="occupation">Occupation</label>
            <input class="form-control @error('occupation') is-invalid @enderror" id="occupation" name="occupation" value="{{ old('occupation', $patient?->occupation) }}" maxlength="120">
            @error('occupation')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="religion">Religion</label>
            <input class="form-control @error('religion') is-invalid @enderror" id="religion" name="religion" value="{{ old('religion', $patient?->religion) }}" maxlength="80">
            @error('religion')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="nationality">Nationality <span class="text-danger">*</span></label>
            <input class="form-control @error('nationality') is-invalid @enderror" id="nationality" name="nationality" value="{{ old('nationality', $patient?->nationality ?? 'Nigerian') }}" maxlength="80" required>
            @error('nationality')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</section>

<section class="patient-form-section">
    <div class="patient-form-heading">
        <span><i class="bi bi-droplet-half"></i></span>
        <div><h2>Basic clinical identifiers</h2><p>Blood group and genotype are recorded when known and verified.</p></div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="blood_group">Blood group</label>
            <select class="form-select @error('blood_group') is-invalid @enderror" id="blood_group" name="blood_group">
                <option value="">Unknown</option>
                @foreach (config('nigeria.blood_groups') as $value)
                    <option value="{{ $value }}" @selected(old('blood_group', $patient?->blood_group) === $value)>{{ $value }}</option>
                @endforeach
            </select>
            @error('blood_group')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="genotype">Genotype</label>
            <select class="form-select @error('genotype') is-invalid @enderror" id="genotype" name="genotype">
                <option value="">Unknown</option>
                @foreach (config('nigeria.genotypes') as $value)
                    <option value="{{ $value }}" @selected(old('genotype', $patient?->genotype) === $value)>{{ $value }}</option>
                @endforeach
            </select>
            @error('genotype')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</section>

@foreach ([
    'next_of_kin' => ['Next of kin', 'bi-people-fill', $nextOfKin],
    'emergency_contact' => ['Emergency contact', 'bi-telephone-fill', $emergencyContact],
] as $contactKey => [$contactLabel, $contactIcon, $contactData])
    <section class="patient-form-section">
        <div class="patient-form-heading">
            <span><i class="bi {{ $contactIcon }}"></i></span>
            <div><h2>{{ $contactLabel }}</h2><p>Contact information for urgent communication and family coordination.</p></div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="{{ $contactKey }}_full_name">Full name <span class="text-danger">*</span></label>
                <input class="form-control @error($contactKey.'.full_name') is-invalid @enderror" id="{{ $contactKey }}_full_name" name="{{ $contactKey }}[full_name]" value="{{ $contactData['full_name'] ?? '' }}" maxlength="160" required>
                @error($contactKey.'.full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="{{ $contactKey }}_relationship">Relationship <span class="text-danger">*</span></label>
                <input class="form-control @error($contactKey.'.relationship') is-invalid @enderror" id="{{ $contactKey }}_relationship" name="{{ $contactKey }}[relationship]" value="{{ $contactData['relationship'] ?? '' }}" maxlength="80" required>
                @error($contactKey.'.relationship')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="{{ $contactKey }}_phone">Phone <span class="text-danger">*</span></label>
                <input class="form-control @error($contactKey.'.phone') is-invalid @enderror" id="{{ $contactKey }}_phone" name="{{ $contactKey }}[phone]" value="{{ $contactData['phone'] ?? '' }}" maxlength="30" required>
                @error($contactKey.'.phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="{{ $contactKey }}_alternate_phone">Alternate phone</label>
                <input class="form-control @error($contactKey.'.alternate_phone') is-invalid @enderror" id="{{ $contactKey }}_alternate_phone" name="{{ $contactKey }}[alternate_phone]" value="{{ $contactData['alternate_phone'] ?? '' }}" maxlength="30">
                @error($contactKey.'.alternate_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="{{ $contactKey }}_address">Address</label>
                <textarea class="form-control @error($contactKey.'.address') is-invalid @enderror" id="{{ $contactKey }}_address" name="{{ $contactKey }}[address]" rows="2" maxlength="1000">{{ $contactData['address'] ?? '' }}</textarea>
                @error($contactKey.'.address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
@endforeach

<section class="patient-form-section">
    <div class="patient-form-heading">
        <span><i class="bi bi-camera-fill"></i></span>
        <div><h2>Passport photograph</h2><p>Private image file, visible only to authorized hospital staff.</p></div>
    </div>

    <div class="passport-upload-grid">
        <div>
            <label class="form-label" for="passport">Upload photograph</label>
            <input type="file" class="form-control @error('passport') is-invalid @enderror" id="passport" name="passport" accept="image/jpeg,image/png,image/webp" data-passport-input>
            <div class="form-text">JPG, PNG or WebP. Maximum 2 MB. Minimum 200 × 200 pixels.</div>
            @error('passport')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="passport-preview" data-passport-preview>
            @if ($patient?->passport_path)
                <img src="{{ route('patients.passport', $patient) }}" alt="Current passport photograph for {{ $patient->full_name }}">
            @else
                <span><i class="bi bi-person-bounding-box"></i></span>
                <small>No photograph selected</small>
            @endif
        </div>
    </div>
</section>
