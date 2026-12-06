<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
<main class="login-shell">
    <section class="login-visual">
        <a class="login-brand" href="#">
            <span class="brand-mark">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 2.5 7.7 12 12.4l7.7-3.8V14H21V7.7L12 3Zm-6 8.1v4.2c0 2.1 2.7 3.7 6 3.7s6-1.6 6-3.7v-4.2L12 14l-6-2.9Z"/></svg>
            </span>
            <span><strong>Educore</strong><small>Student Management</small></span>
        </a>
        <div class="login-visual-copy">
            <p class="eyebrow">Academic workspace</p>
            <h1>Manage every<br>student journey.</h1>
            <p>A clear, connected place for student records, courses, and enrollments.</p>
        </div>
        <div class="login-orbit orbit-one"></div>
        <div class="login-orbit orbit-two"></div>
    </section>
    <section class="login-form-panel">
        <div class="login-card">
            <p class="eyebrow">Welcome back</p>
            <h2>Sign in to your account</h2>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label for="remember" class="form-check-label">Remember me</label>
                </div>
                <button class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </section>
</main>
</body>
</html>