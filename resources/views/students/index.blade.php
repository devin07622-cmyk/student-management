@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Students</h3>
    <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
</div>

{{-- Search & filters --}}
<form method="GET" action="{{ route('students.index') }}" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-md-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Search name or code">
        </div>
        <div class="col-md-2">
            <select name="faculty_id" class="form-select">
                <option value="">All faculties</option>
                @foreach ($faculties as $faculty)
                    <option value="{{ $faculty->id }}" @selected(request('faculty_id') == $faculty->id)>
                        {{ $faculty->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="department_id" class="form-select">
                <option value="">All departments</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach (['active', 'inactive', 'graduated'] as $s)
                    <option value="{{ $s }}" @selected(request('status') == $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid d-md-flex gap-2">
            <button class="btn btn-dark">Filter</button>
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Photo</th>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Faculty</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>
                            @if ($student->profile_image)
                                <img src="{{ asset('storage/' . $student->profile_image) }}"
                                     width="45" height="45" class="rounded-circle object-fit-cover" alt="">
                            @else
                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                     style="width:45px;height:45px;">
                                    {{ strtoupper(substr($student->full_name, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td>{{ $student->student_code }}</td>
                        <td>{{ $student->full_name }}</td>
                        <td>{{ $student->department->name }}</td>
                        <td>{{ $student->department->faculty->name }}</td>
                        <td>
                            <span class="badge text-bg-{{ $student->status === 'active' ? 'success' : ($student->status === 'graduated' ? 'info' : 'secondary') }}">
                                {{ ucfirst($student->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-info">View</a>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this student? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No students found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $students->links() }}</div>
@endsection