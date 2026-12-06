<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentResultsController extends Controller
{
    public function index(Request $request)
    {
        $student = $request->user()->student()
            ->with(['department.faculty', 'enrollments.course.department'])
            ->firstOrFail();

        return view('student-results.index', [
            'student' => $student,
            'enrollments' => $student->enrollments->sortByDesc('created_at'),
        ]);
    }
}
