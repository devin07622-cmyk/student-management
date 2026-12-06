<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    private const SEMESTERS = ['Semester 1', 'Semester 2', 'Summer'];

    public function index(Request $request)
    {
        $enrollments = Enrollment::with('student', 'course')
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->whereHas('student', fn ($s) => $s->where('full_name', 'like', "%{$search}%")
                                                         ->orWhere('student_code', 'like', "%{$search}%"))
                      ->orWhereHas('course', fn ($c) => $c->where('title', 'like', "%{$search}%")
                                                          ->orWhere('course_code', 'like', "%{$search}%"));
                });
            })
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->semester, fn ($q, $sem) => $q->where('semester', $sem))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('enrollments.index', [
            'enrollments' => $enrollments,
            'semesters'   => self::SEMESTERS,
        ]);
    }

    public function create()
    {
        return view('enrollments.create', $this->formData());
    }

    public function store(Request $request)
    {
        Enrollment::create($request->validate($this->rules($request)));

        return redirect()->route('enrollments.index')->with('success', 'Enrollment created successfully.');
    }

    public function edit(Enrollment $enrollment)
    {
        return view('enrollments.edit', $this->formData() + ['enrollment' => $enrollment]);
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $enrollment->update($request->validate($this->rules($request, $enrollment)));

        return redirect()->route('enrollments.index')->with('success', 'Enrollment updated successfully.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')->with('success', 'Enrollment deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'students'  => Student::orderBy('full_name')->get(),
            'courses'   => Course::orderBy('title')->get(),
            'semesters' => self::SEMESTERS,
        ];
    }

    private function rules(Request $request, ?Enrollment $enrollment = null): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'course_id'  => ['required', 'exists:courses,id',
                // same student cannot take the same course twice in the same term
                Rule::unique('enrollments')->where(fn ($q) => $q
                    ->where('student_id', $request->student_id)
                    ->where('semester', $request->semester)
                    ->where('academic_year', $request->academic_year))
                    ->ignore($enrollment?->id),
            ],
            'semester'      => ['required', Rule::in(self::SEMESTERS)],
            'academic_year' => ['required', 'regex:/^\d{4}-\d{4}$/'],
            'grade'         => ['nullable', 'string', 'max:5'],
            'status'        => ['required', 'in:enrolled,completed,dropped'],
        ];
    }
}