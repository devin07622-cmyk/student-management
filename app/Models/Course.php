<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['department_id', 'title', 'course_code', 'credits'];

    public function department()  { return $this->belongsTo(Department::class); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }
}
