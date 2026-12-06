<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScoreEntryController extends Controller
{
    private const GRADES = ['A', 'B', 'C', 'D', 'F'];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
        ]);

        $enrollments = Enrollment::with(['student.department', 'course.department'])
            ->when($filters['course_id'] ?? null, fn ($query, $courseId) => $query->where('course_id', $courseId))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('scores.index', [
            'enrollments' => $enrollments,
            'courses' => Course::with('department')->orderBy('title')->get(),
            'grades' => self::GRADES,
        ]);
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate([
            'grade' => ['required', Rule::in(self::GRADES)],
        ]);

        $enrollment->update(['grade' => $validated['grade']]);

        return back()->with('success', 'Grade saved.');
    }
}
