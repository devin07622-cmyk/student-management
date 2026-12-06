@extends('layouts.app')

@section('title', 'Edit Enrollment')

@section('content')
<h3 class="mb-3">Edit Enrollment</h3>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('enrollments.update', $enrollment) }}">
            @csrf
            @method('PUT')
            @include('enrollments._form')

            <div class="mt-4">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection