<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Course Code</label>
        <input type="text" name="course_code" value="{{ old('course_code', $course?->course_code) }}"
               class="form-control @error('course_code') is-invalid @enderror">
        @error('course_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Title</label>
        <input type="text" name="title" value="{{ old('title', $course?->title) }}"
               class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8">
        <label class="form-label">Department</label>
        <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
            <option value="">-- Select department --</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}"
                    @selected(old('department_id', $course?->department_id) == $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Credits</label>
        <input type="number" name="credits" value="{{ old('credits', $course?->credits) }}"
               class="form-control @error('credits') is-invalid @enderror">
        @error('credits') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>