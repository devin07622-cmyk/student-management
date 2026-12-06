@extends('layouts.app')

@section('title', 'Teachers')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Account management</p>
        <h1>Teachers</h1>
    </div>
    <a href="{{ route('teachers.create') }}" class="btn btn-primary">+ Add Teacher</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Account created</th></tr>
            </thead>
            <tbody>
                @forelse ($teachers as $teacher)
                    <tr>
                        <td><strong>{{ $teacher->name }}</strong></td>
                        <td>{{ $teacher->email }}</td>
                        <td>{{ $teacher->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">No teacher accounts yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $teachers->links() }}</div>
@endsection
