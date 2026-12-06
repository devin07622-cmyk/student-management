<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ScoreEntryController;
use App\Http\Controllers\StudentAccountController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentResultsController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('courses', CourseController::class)->except('show');

    Route::resource('enrollments', EnrollmentController::class)->except('show');

    Route::resource('students', StudentController::class);

    Route::resource('teachers', TeacherController::class)->only(['index', 'create', 'store']);

    Route::resource('student-accounts', StudentAccountController::class)->only(['index', 'create', 'store']);
});

Route::middleware(['auth', 'role:teacher'])->group(function () {
    Route::get('/scores', [ScoreEntryController::class, 'index'])->name('scores.index');
    Route::patch('/scores/{enrollment}', [ScoreEntryController::class, 'update'])->name('scores.update');
});

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/my-results', [StudentResultsController::class, 'index'])->name('student-results.index');
});
