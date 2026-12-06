<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentAccountController extends Controller
{
    public function index()
    {
        return view('student-accounts.index', [
            'accounts' => User::with('student.department')
                ->where('role', 'student')
                ->orderBy('name')
                ->paginate(10),
        ]);
    }

    public function create()
    {
        return view('student-accounts.create', [
            'students' => Student::whereDoesntHave('user')->orderBy('full_name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id', Rule::unique('users', 'student_id')],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $student = Student::findOrFail($validated['student_id']);

        User::create([
            'name' => $student->full_name,
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'student',
            'student_id' => $student->id,
        ]);

        return redirect()->route('student-accounts.index')->with('success', 'Student login created.');
    }
}
