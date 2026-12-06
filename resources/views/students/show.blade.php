@extends('layouts.app')

@section('title', $student->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Student Profile</h3>
    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                @if ($student->profile_image)
                    <img src="{{ asset('storage/' . $student->profile_image) }}"
                         class="img-fluid rounded mb-3" style="max-height:220px;" alt="">
                @else
                    <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center mb-3"
                         style="height:180px;font-size:3rem;">
                        {{ strtoupper(substr($student->full_name, 0, 1)) }}
                    </div>
                @endif
                <h5>{{ $student->full_name }}</h5>
                <span class="badge text-bg-primary">{{ ucfirst($student->status) }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Student Code</dt><dd class="col-sm-8">{{ $student->student_code }}</dd>
                    <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $student->email }}</dd>
                    <dt class="col-sm-4">Phone</dt><dd class="col-sm-8">{{ $student->phone ?? '-' }}</dd>
                    <dt class="col-sm-4">Gender</dt><dd class="col-sm-8">{{ ucfirst($student->gender) }}</dd>
                    <dt class="col-sm-4">Date of Birth</dt><dd class="col-sm-8">{{ $student->date_of_birth->format('d M Y') }}</dd>
                    <dt class="col-sm-4">Department</dt><dd class="col-sm-8">{{ $student->department->name }}</dd>
                    <dt class="col-sm-4">Faculty</dt><dd class="col-sm-8">{{ $student->department->faculty->name }}</dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Enrollments</div>
            <ul class="list-group list-group-flush">
                @forelse ($student->enrollments as $enrollment)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $enrollment->course->title }} ({{ $enrollment->semester }}, {{ $enrollment->academic_year }})</span>
                        <span class="text-muted">{{ $enrollment->grade ?? 'No grade' }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">No enrollments yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection