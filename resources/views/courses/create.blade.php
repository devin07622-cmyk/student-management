@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
<h3 class="mb-3">Add Course</h3>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('courses.store') }}">
            @csrf
            @include('courses._form', ['course' => null])

            <div class="mt-4">
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection