@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Courses</h3>
    <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Add Course</a>
</div>

<form method="GET" action="{{ route('courses.index') }}" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Search title or course code">
        </div>
        <div class="col-md-4">
            <select name="department_id" class="form-select">
                <option value="">All departments</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-grid d-md-flex gap-2">
            <button class="btn btn-dark">Filter</button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Title</th>
                    <th>Department</th>
                    <th>Credits</th>
                    <th>Enrollments</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->course_code }}</td>
                        <td>{{ $course->title }}</td>
                        <td>{{ $course->department->name }}</td>
                        <td>{{ $course->credits }}</td>
                        <td><span class="badge text-bg-secondary">{{ $course->enrollments_count }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this course? Its enrollments will also be deleted.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No courses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $courses->links() }}</div>
@endsection