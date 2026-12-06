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

class StudentPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_sees_only_their_own_department_and_results(): void
    {
        $ownEnrollment = $this->createEnrollment('IT', 'A');
        $otherEnrollment = $this->createEnrollment('ACC', 'F');
        $studentUser = User::factory()->create([
            'role' => 'student',
            'student_id' => $ownEnrollment->student_id,
        ]);

        $this->actingAs($studentUser)
            ->get(route('student-results.index'))
            ->assertOk()
            ->assertSee('Information Technology')
            ->assertSee('Web Development')
            ->assertSee('A')
            ->assertDontSee('Accounting')
            ->assertDontSee('Financial Reporting');
    }

    public function test_student_cannot_access_administrator_or_teacher_pages(): void
    {
        $enrollment = $this->createEnrollment('IT', null);
        $studentUser = User::factory()->create([
            'role' => 'student',
            'student_id' => $enrollment->student_id,
        ]);

        $this->actingAs($studentUser)->get(route('dashboard'))->assertForbidden();
        $this->actingAs($studentUser)->get(route('students.index'))->assertForbidden();
        $this->actingAs($studentUser)->get(route('scores.index'))->assertForbidden();
    }

    public function test_administrator_can_create_a_student_login_linked_to_a_student_record(): void
    {
        $enrollment = $this->createEnrollment('IT', null);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('student-accounts.store'), [
                'student_id' => $enrollment->student_id,
                'email' => 'alex.login@example.test',
                'password' => 'student-password',
                'password_confirmation' => 'student-password',
            ])
            ->assertRedirect(route('student-accounts.index'));

        $this->assertDatabaseHas('users', [
            'role' => 'student',
            'student_id' => $enrollment->student_id,
            'email' => 'alex.login@example.test',
        ]);
    }

    public function test_student_login_redirects_to_my_results(): void
    {
        $enrollment = $this->createEnrollment('IT', null);
        $studentUser = User::factory()->create([
            'role' => 'student',
            'student_id' => $enrollment->student_id,
            'email' => 'student.login@example.test',
            'password' => 'student-password',
        ]);

        $this->post(route('login'), [
            'email' => $studentUser->email,
            'password' => 'student-password',
        ])->assertRedirect(route('student-results.index'));
    }

    private function createEnrollment(string $suffix, ?string $grade): Enrollment
    {
        $isIt = $suffix === 'IT';
        $faculty = Faculty::create([
            'name' => $isIt ? 'Faculty of Technology' : 'Faculty of Business',
            'code' => $isIt ? 'TECH' : 'BUS',
        ]);
        $department = Department::create([
            'faculty_id' => $faculty->id,
            'name' => $isIt ? 'Information Technology' : 'Accounting',
            'code' => $isIt ? 'IT' : 'ACC',
        ]);
        $course = Course::create([
            'department_id' => $department->id,
            'title' => $isIt ? 'Web Development' : 'Financial Reporting',
            'course_code' => $isIt ? 'IT101' : 'ACC101',
            'credits' => 3,
        ]);
        $student = Student::create([
            'department_id' => $department->id,
            'student_code' => $isIt ? 'STUIT01' : 'STUACC1',
            'full_name' => $isIt ? 'Alex Student' : 'Sam Student',
            'email' => $isIt ? 'alex@example.test' : 'sam@example.test',
            'gender' => 'other',
            'date_of_birth' => '2005-01-01',
            'status' => 'active',
        ]);

        return Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Semester 1',
            'academic_year' => '2026-2027',
            'grade' => $grade,
            'status' => 'enrolled',
        ]);
    }
}
