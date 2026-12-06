<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Faculty;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::with('department.faculty')
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                      ->orWhere('student_code', 'like', "%{$search}%");
                });
            })
            ->when($request->department_id, fn ($q, $id) => $q->where('department_id', $id))
            ->when($request->faculty_id, function ($q, $id) {
                $q->whereHas('department', fn ($q) => $q->where('faculty_id', $id));
            })
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();
        $faculties   = Faculty::orderBy('name')->get();

        return view('students.index', compact('students', 'departments', 'faculties'));
    }

    public function create()
    {
        $departments = Department::with('faculty')->orderBy('name')->get();
        return view('students.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('students', 'public');
        }

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        $student->load('department.faculty', 'enrollments.course');
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $departments = Department::with('faculty')->orderBy('name')->get();
        return view('students.edit', compact('student', 'departments'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate($this->rules($student));

        if ($request->hasFile('profile_image')) {
            // delete the old file first
            if ($student->profile_image) {
                Storage::disk('public')->delete($student->profile_image);
            }
            $data['profile_image'] = $request->file('profile_image')->store('students', 'public');
        }

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        if ($student->profile_image) {
            Storage::disk('public')->delete($student->profile_image);
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'department_id'  => ['required', 'exists:departments,id'],
            'student_code'   => ['required', 'string', 'max:20',
                                 Rule::unique('students', 'student_code')->ignore($student?->id)],
            'full_name'      => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255',
                                 Rule::unique('students', 'email')->ignore($student?->id)],
            'phone'          => ['nullable', 'string', 'max:20'],
            'gender'         => ['required', 'in:male,female,other'],
            'date_of_birth'  => ['required', 'date', 'before:today'],
            'status'         => ['required', 'in:active,inactive,graduated'],
            'profile_image'  => ['nullable', 'mimes:jpg,png,webp', 'max:2048'],
        ];
    }
}