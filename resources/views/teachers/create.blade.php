@extends('layouts.app')

@section('title', 'Add Teacher')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Account management</p>
        <h1>Add Teacher</h1>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('teachers.store') }}" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label class="form-label" for="name">Full name</label>
                <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">Email</label>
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
                <button class="btn btn-primary" type="submit">Create teacher account</button>
                <a href="{{ route('teachers.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
