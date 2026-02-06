<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'student_code',
        'full_name',
        'date_of_birth',
        'gender',
        'address',
        'phone',
        'email',
        'class',
        'major',
        'enrollment_year',
        'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'enrollment_year' => 'integer',
    ];

    /**
     * Get the user associated with the student.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the enrollments for the student.
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the classes the student is enrolled in.
     */
    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'enrollments');
    }

    /**
     * Get the grades for the student.
     */
    public function grades()
    {
        return $this->hasManyThrough(Grade::class, Enrollment::class);
    }
}
