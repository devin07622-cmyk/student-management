@extends('layouts.app')

@section('title', 'Enrollments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Enrollments</h3>
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary">+ Add Enrollment</a>
</div>

<form method="GET" action="{{ route('enrollments.index') }}" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Search student or course">
        </div>
        <div class="col-md-3">
            <select name="semester" class="form-select">
                <option value="">All semesters</option>
                @foreach ($semesters as $sem)
                    <option value="{{ $sem }}" @selected(request('semester') == $sem)>{{ $sem }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach (['enrolled', 'completed', 'dropped'] as $s)
                    <option value="{{ $s }}" @selected(request('status') == $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-grid d-md-flex gap-2">
            <button class="btn btn-dark">Filter</button>
            <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Term</th>
                    <th>Grade</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td>{{ $enrollment->student->full_name }}
                            <small class="text-muted d-block">{{ $enrollment->student->student_code }}</small></td>
                        <td>{{ $enrollment->course->title }}
                            <small class="text-muted d-block">{{ $enrollment->course->course_code }}</small></td>
                        <td>{{ $enrollment->semester }}, {{ $enrollment->academic_year }}</td>
                        <td>{{ $enrollment->grade ?? '-' }}</td>
                        <td>
                            <span class="badge text-bg-{{ $enrollment->status === 'enrolled' ? 'primary' : ($enrollment->status === 'completed' ? 'success' : 'secondary') }}">
                                {{ ucfirst($enrollment->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('enrollments.edit', $enrollment) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this enrollment?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No enrollments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $enrollments->links() }}</div>
@endsection