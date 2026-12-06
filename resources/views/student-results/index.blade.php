@extends('layouts.app')

@section('title', 'My Results')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Student portal</p>
        <h1>My Results</h1>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <p class="eyebrow">Student</p>
                <h2 class="h4 mb-2">{{ $student->full_name }}</h2>
                <p class="text-muted mb-0">{{ $student->student_code }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <p class="eyebrow">Department / Major</p>
                <h2 class="h4 mb-2">{{ $student->department->name }}</h2>
                <p class="text-muted mb-0">{{ $student->department->faculty->name }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Course results</strong>
        <span class="text-muted small">{{ $enrollments->count() }} courses</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Department</th>
                    <th>Term</th>
                    <th>Grade</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td>
                            <strong>{{ $enrollment->course->title }}</strong>
                            <small class="text-muted d-block">{{ $enrollment->course->course_code }}</small>
                        </td>
                        <td>{{ $enrollment->course->department->name }}</td>
                        <td>{{ $enrollment->semester }}<small class="text-muted d-block">{{ $enrollment->academic_year }}</small></td>
                        <td>
                            @if ($enrollment->grade)
                                <span class="badge text-bg-primary">{{ $enrollment->grade }}</span>
                            @else
                                <span class="text-muted">Not graded</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge text-bg-secondary">{{ ucfirst($enrollment->status) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">You are not enrolled in any courses yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
