@extends('layouts.app')

@section('title', 'Score Entry')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Teacher workspace</p>
        <h1>Score Entry</h1>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">Please choose a valid letter grade before saving.</div>
@endif

<form method="GET" action="{{ route('scores.index') }}" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-8">
            <label class="form-label" for="course_id">Filter by course</label>
            <select class="form-select" name="course_id" id="course_id">
                <option value="">All courses</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>
                        {{ $course->course_code }} · {{ $course->title }} — {{ $course->department->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-primary" type="submit">Show roster</button>
            <a class="btn btn-outline-secondary" href="{{ route('scores.index') }}">Clear</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Course roster and grades</strong>
        <span class="text-muted small">{{ $enrollments->total() }} students</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Major</th>
                    <th>Course</th>
                    <th>Term</th>
                    <th>Grade</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td>
                            <strong>{{ $enrollment->student->full_name }}</strong>
                            <small class="text-muted d-block">{{ $enrollment->student->student_code }}</small>
                        </td>
                        <td>{{ $enrollment->student->department->name }}</td>
                        <td>
                            <strong>{{ $enrollment->course->title }}</strong>
                            <small class="text-muted d-block">{{ $enrollment->course->course_code }}</small>
                        </td>
                        <td>{{ $enrollment->semester }}<small class="text-muted d-block">{{ $enrollment->academic_year }}</small></td>
                        <td>
                            <form id="score-form-{{ $enrollment->id }}" method="POST" action="{{ route('scores.update', $enrollment) }}">
                                @csrf
                                @method('PATCH')
                                <select class="form-select form-select-sm" name="grade" required aria-label="Grade for {{ $enrollment->student->full_name }}">
                                    <option value="" disabled @selected(!in_array(old('grade', $enrollment->grade), $grades, true))>Select grade</option>
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade }}" @selected(old('grade', $enrollment->grade) === $grade)>{{ $grade }}</option>
                                    @endforeach
                                </select>
                                @if ($enrollment->grade && !in_array($enrollment->grade, $grades, true))
                                    <small class="text-muted">Current: {{ $enrollment->grade }}</small>
                                @endif
                                @error('grade')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </form>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-primary" type="submit" form="score-form-{{ $enrollment->id }}">Save grade</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No enrolled students found for this course.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $enrollments->links() }}</div>
@endsection
