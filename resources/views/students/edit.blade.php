@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<h3 class="mb-3">Edit Student</h3>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('students.update', $student) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('students._form')

            <div class="mt-4">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection