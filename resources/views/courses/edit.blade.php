@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<h3 class="mb-3">Edit Course</h3>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('courses.update', $course) }}">
            @csrf
            @method('PUT')
            @include('courses._form')

            <div class="mt-4">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection