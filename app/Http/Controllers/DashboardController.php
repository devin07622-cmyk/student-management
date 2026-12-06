<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'students'    => Student::where('status', 'active')->count(),
            'courses'     => Course::whereHas('enrollments', fn ($q) => $q->where('status', 'enrolled'))->count(),
            'departments' => Department::count(),
            'enrollments' => Enrollment::count(),
        ];

        $recentStudents = Student::with('department.faculty')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentStudents'));
    }
}