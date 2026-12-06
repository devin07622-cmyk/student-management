@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Overview</p>
        <h1>Dashboard</h1>
    </div>
    <p class="today">{{ now()->format('l, d M Y') }}</p>
</div>

<div class="row g-3 mb-4">
    @php
        $cards = [
            ['label' => 'Active Students',     'value' => $stats['students'],    'color' => 'primary'],
            ['label' => 'Active Courses',      'value' => $stats['courses'],     'color' => 'success'],
            ['label' => 'Departments',         'value' => $stats['departments'], 'color' => 'warning'],
            ['label' => 'Total Enrollments',   'value' => $stats['enrollments'], 'color' => 'info'],
        ];
    @endphp

    @foreach ($cards as $card)
        <div class="col-md-6 col-lg-3">
            <div class="card text-bg-{{ $card['color'] }} shadow-sm">
                <div class="card-body">
                    <div class="small text-uppercase opacity-75">{{ $card['label'] }}</div>
                    <div class="display-5 fw-bold">{{ $card['value'] }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Recent Registered Students</strong>
        <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-primary">View all</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Faculty</th>
                    <th>Registered</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentStudents as $student)
                    <tr>
                        <td>{{ $student->student_code }}</td>
                        <td>
                            <a href="{{ route('students.show', $student) }}">{{ $student->full_name }}</a>
                        </td>
                        <td>{{ $student->department->name }}</td>
                        <td>{{ $student->department->faculty->name }}</td>
                        <td>{{ $student->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No students yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection