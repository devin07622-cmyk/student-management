<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Faculty;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherScoreEntryTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_enter_a_letter_grade_without_changing_enrollment_details(): void
    {
        $enrollment = $this->createEnrollment();
        $teacher = User::factory()->create(['role' => 'teacher']);

        $this->actingAs($teacher)
            ->patch(route('scores.update', $enrollment), [
                'grade' => 'B',
                'status' => 'dropped',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'grade' => 'B',
            'status' => 'enrolled',
        ]);
    }

    public function test_teacher_cannot_access_administrator_pages(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        $this->actingAs($teacher)
            ->get(route('students.index'))
            ->assertForbidden();

        $this->actingAs($teacher)
            ->get(route('teachers.index'))
            ->assertForbidden();
    }

    public function test_teacher_cannot_save_a_grade_outside_the_letter_scale(): void
    {
        $enrollment = $this->createEnrollment();
        $teacher = User::factory()->create(['role' => 'teacher']);

        $this->actingAs($teacher)
            ->from(route('scores.index'))
            ->patch(route('scores.update', $enrollment), ['grade' => '100'])
            ->assertSessionHasErrors('grade');

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'grade' => null,
        ]);
    }

    public function test_administrator_can_create_a_teacher_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('teachers.store'), [
                'name' => 'Taylor Teacher',
                'email' => 'taylor@example.test',
                'password' => 'safe-password',
                'password_confirmation' => 'safe-password',
            ])
            ->assertRedirect(route('teachers.index'));

        $this->assertDatabaseHas('users', [
            'name' => 'Taylor Teacher',
            'email' => 'taylor@example.test',
            'role' => 'teacher',
        ]);
    }

    private function createEnrollment(): Enrollment
    {
        $faculty = Faculty::create(['name' => 'Faculty of Technology', 'code' => 'TECH']);
        $department = Department::create([
            'faculty_id' => $faculty->id,
            'name' => 'Information Technology',
            'code' => 'IT',
        ]);
        $course = Course::create([
            'department_id' => $department->id,
            'title' => 'Web Development',
            'course_code' => 'IT101',
            'credits' => 3,
        ]);
        $student = Student::create([
            'department_id' => $department->id,
            'student_code' => 'STU0001',
            'full_name' => 'Alex Student',
            'email' => 'alex@example.test',
            'gender' => 'other',
            'date_of_birth' => '2005-01-01',
            'status' => 'active',
        ]);

        return Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Semester 1',
            'academic_year' => '2026-2027',
            'grade' => null,
            'status' => 'enrolled',
        ]);
    }
}
