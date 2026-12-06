<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::with('department')
            ->withCount('enrollments')
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('course_code', 'like', "%{$search}%");
                });
            })
            ->when($request->department_id, fn ($q, $id) => $q->where('department_id', $id))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();

        return view('courses.index', compact('courses', 'departments'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        return view('courses.create', compact('departments'));
    }

    public function store(Request $request)
    {
        Course::create($request->validate($this->rules()));

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        $departments = Department::orderBy('name')->get();
        return view('courses.edit', compact('course', 'departments'));
    }

    public function update(Request $request, Course $course)
    {
        $course->update($request->validate($this->rules($course)));

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }

    private function rules(?Course $course = null): array
    {
        return [
            'department_id' => ['required', 'exists:departments,id'],
            'title'         => ['required', 'string', 'max:255'],
            'course_code'   => ['required', 'string', 'max:20',
                                Rule::unique('courses', 'course_code')->ignore($course?->id)],
            'credits'       => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }
}