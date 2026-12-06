<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Student</label>
        <select name="student_id" class="form-select @error('student_id') is-invalid @enderror">
            <option value="">-- Select student --</option>
            @foreach ($students as $student)
                <option value="{{ $student->id }}"
                    @selected(old('student_id', $enrollment?->student_id) == $student->id)>
                    {{ $student->full_name }} ({{ $student->student_code }})
                </option>
            @endforeach
        </select>
        @error('student_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Course</label>
        <select name="course_id" class="form-select @error('course_id') is-invalid @enderror">
            <option value="">-- Select course --</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}"
                    @selected(old('course_id', $enrollment?->course_id) == $course->id)>
                    {{ $course->title }} ({{ $course->course_code }})
                </option>
            @endforeach
        </select>
        @error('course_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Semester</label>
        <select name="semester" class="form-select @error('semester') is-invalid @enderror">
            <option value="">-- Select --</option>
            @foreach ($semesters as $sem)
                <option value="{{ $sem }}" @selected(old('semester', $enrollment?->semester) == $sem)>{{ $sem }}</option>
            @endforeach
        </select>
        @error('semester') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Academic Year</label>
        <input type="text" name="academic_year" placeholder="2026-2027"
               value="{{ old('academic_year', $enrollment?->academic_year) }}"
               class="form-control @error('academic_year') is-invalid @enderror">
        @error('academic_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-2">
        <label class="form-label">Grade</label>
        <input type="text" name="grade" placeholder="A"
               value="{{ old('grade', $enrollment?->grade) }}"
               class="form-control @error('grade') is-invalid @enderror">
        @error('grade') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-2">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (['enrolled', 'completed', 'dropped'] as $s)
                <option value="{{ $s }}" @selected(old('status', $enrollment?->status ?? 'enrolled') == $s)>
                    {{ ucfirst($s) }}
                </option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>