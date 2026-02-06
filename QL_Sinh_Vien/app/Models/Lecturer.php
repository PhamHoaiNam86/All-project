<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecturer extends Model
{
    protected $fillable = [
        'user_id',
        'lecturer_code',
        'full_name',
        'date_of_birth',
        'gender',
        'address',
        'phone',
        'email',
        'department',
        'academic_degree',
        'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Get the user associated with the lecturer.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the classes taught by the lecturer.
     */
    public function classes()
    {
        return $this->hasMany(SchoolClass::class);
    }

    /**
     * Get the grades entered by the lecturer.
     */
    public function grades()
    {
        return $this->hasMany(Grade::class, 'graded_by');
    }
}
