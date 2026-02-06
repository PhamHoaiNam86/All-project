<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'subject_code',
        'name',
        'description',
        'credits',
        'semester',
        'department',
        'status',
    ];

    /**
     * Get the classes for this subject.
     */
    public function classes()
    {
        return $this->hasMany(SchoolClass::class);
    }
}
