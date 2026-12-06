@extends('layouts.app')

@section('title', 'Add Student Login')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Account management</p>
        <h1>Add Student Login</h1>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if ($students->isEmpty())
            <p class="text-muted mb-0">Every student already has a login, or there are no student records yet. Add a student record first if needed.</p>
        @else
            <form method="POST" action="{{ route('student-accounts.store') }}" class="row g-3">
                @csrf
                <div class="col-12">
                    <label class="form-label" for="student_id">Student record</label>
                    <select id="student_id" name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                        <option value="">Choose a student</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                                {{ $student->full_name }} ({{ $student->student_code }}) — {{ $student->department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="form-text text-muted">This login will show results for this student record only.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="email">Login email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="password">Temporary password</label>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="8" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" minlength="8" required>
                </div>
                <div class="col-12 d-flex gap-2 pt-2">
                    <button class="btn btn-primary" type="submit">Create student login</button>
                    <a href="{{ route('student-accounts.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
