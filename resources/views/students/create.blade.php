@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
<h3 class="mb-3">Add Student</h3>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
            @csrf
            @include('students._form', ['student' => null])

            <div class="mt-4">
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection