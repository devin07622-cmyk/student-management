<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Student Code</label>
        <input type="text" name="student_code"
               value="{{ old('student_code', $student?->student_code) }}"
               class="form-control @error('student_code') is-invalid @enderror">
        @error('student_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name"
               value="{{ old('full_name', $student?->full_name) }}"
               class="form-control @error('full_name') is-invalid @enderror">
        @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email"
               value="{{ old('email', $student?->email) }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone"
               value="{{ old('phone', $student?->phone) }}"
               class="form-control @error('phone') is-invalid @enderror">
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Department</label>
        <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
            <option value="">-- Select department --</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}"
                    @selected(old('department_id', $student?->department_id) == $department->id)>
                    {{ $department->name }} ({{ $department->faculty->name }})
                </option>
            @endforeach
        </select>
        @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-select @error('gender') is-invalid @enderror">
            <option value="">-- Select --</option>
            @foreach (['male', 'female', 'other'] as $g)
                <option value="{{ $g }}" @selected(old('gender', $student?->gender) == $g)>{{ ucfirst($g) }}</option>
            @endforeach
        </select>
        @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="date_of_birth"
               value="{{ old('date_of_birth', $student?->date_of_birth?->format('Y-m-d')) }}"
               class="form-control @error('date_of_birth') is-invalid @enderror">
        @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (['active', 'inactive', 'graduated'] as $s)
                <option value="{{ $s }}" @selected(old('status', $student?->status ?? 'active') == $s)>
                    {{ ucfirst($s) }}
                </option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Profile Photo (JPG, PNG, WEBP, max 2MB)</label>
        <input type="file" name="profile_image"
               class="form-control @error('profile_image') is-invalid @enderror">
        @error('profile_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

        @if ($student?->profile_image)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $student->profile_image) }}" width="90" class="rounded border" alt="">
                <small class="text-muted d-block">Upload a new file to replace this one.</small>
            </div>
        @endif
    </div>
</div>