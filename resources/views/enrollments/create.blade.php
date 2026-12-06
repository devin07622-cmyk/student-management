@extends('layouts.app')

@section('title', 'Add Enrollment')

@section('content')
<h3 class="mb-3">Add Enrollment</h3>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('enrollments.store') }}">
            @csrf
            @include('enrollments._form', ['enrollment' => null])

            <div class="mt-4">
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection