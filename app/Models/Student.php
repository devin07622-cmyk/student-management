<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'department_id', 'student_code', 'full_name', 'email', 'phone',
        'profile_image', 'gender', 'date_of_birth', 'status',
    ];

    protected $casts = ['date_of_birth' => 'date'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
