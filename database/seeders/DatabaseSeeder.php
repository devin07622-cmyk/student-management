<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $eng = Faculty::create(['name' => 'Faculty of Engineering', 'code' => 'ENG']);
        $sci = Faculty::create(['name' => 'Faculty of Science', 'code' => 'SCI']);

        $cs = Department::create(['faculty_id' => $eng->id, 'name' => 'Computer Science', 'code' => 'CS']);
        $math = Department::create(['faculty_id' => $sci->id, 'name' => 'Mathematics', 'code' => 'MATH']);

        Course::create(['department_id' => $cs->id, 'title' => 'Web Programming', 'course_code' => 'CS301', 'credits' => 3]);
        Course::create(['department_id' => $math->id, 'title' => 'Calculus I', 'course_code' => 'MA101', 'credits' => 4]);

        foreach (range(1, 8) as $i) {
            Student::create([
                'department_id' => $i % 2 ? $cs->id : $math->id,
                'student_code' => 'STU'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'full_name' => "Student $i",
                'email' => "student$i@example.com",
                'gender' => $i % 2 ? 'male' : 'female',
                'date_of_birth' => '2004-01-'.str_pad($i, 2, '0', STR_PAD_LEFT),
                'status' => 'active',
            ]);
        }
    }
}
