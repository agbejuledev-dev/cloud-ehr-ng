@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Please correct the highlighted information.</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="first_name">First name</label>
        <input class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name', $staffUser->first_name ?? '') }}" maxlength="80" required>
        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="middle_name">Middle name</label>
        <input class="form-control @error('middle_name') is-invalid @enderror" id="middle_name" name="middle_name" value="{{ old('middle_name', $staffUser->middle_name ?? '') }}" maxlength="80">
        @error('middle_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="last_name">Last name</label>
        <input class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name', $staffUser->last_name ?? '') }}" maxlength="80" required>
        @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="staff_id">Staff ID</label>
        <input class="form-control text-uppercase @error('staff_id') is-invalid @enderror" id="staff_id" name="staff_id" value="{{ old('staff_id', $staffUser->staff_id ?? '') }}" maxlength="40" placeholder="DOC-024" required>
        @error('staff_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="phone">Phone number</label>
        <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $staffUser->phone ?? '') }}" maxlength="30" placeholder="08012345678">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="email">Email address</label>
        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $staffUser->email ?? '') }}" maxlength="255" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="department_id">Department</label>
        <select class="form-select @error('department_id') is-invalid @enderror" id="department_id" name="department_id">
            <option value="">Not assigned</option>
            @foreach ($departments as $department)
                <option value="{{ $department->getKey() }}" @selected((string) old('department_id', $staffUser->department_id ?? '') === (string) $department->getKey())>
                    {{ $department->code }} — {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="role_id">System role</label>
        <select class="form-select @error('role_id') is-invalid @enderror" id="role_id" name="role_id" required>
            <option value="">Select role</option>
            @foreach ($roles as $role)
                <option value="{{ $role->getKey() }}" @selected((string) old('role_id', isset($staffUser) ? $staffUser->primaryRole()?->getKey() : '') === (string) $role->getKey())>
                    {{ $role->name }}
                </option>
            @endforeach
        </select>
        @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
