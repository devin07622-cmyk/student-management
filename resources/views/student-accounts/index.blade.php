@extends('layouts.app')

@section('title', 'Student Accounts')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Account management</p>
        <h1>Student Accounts</h1>
    </div>
    <a href="{{ route('student-accounts.create') }}" class="btn btn-primary">+ Add Student Login</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Student</th><th>Student code</th><th>Department</th><th>Login email</th></tr>
            </thead>
            <tbody>
                @forelse ($accounts as $account)
                    <tr>
                        <td><strong>{{ $account->student->full_name }}</strong></td>
                        <td>{{ $account->student->student_code }}</td>
                        <td>{{ $account->student->department->name }}</td>
                        <td>{{ $account->email }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No student logins yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $accounts->links() }}</div>
@endsection
