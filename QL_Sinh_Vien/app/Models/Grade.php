<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'enrollment_id',
        'midterm_score',
        'final_score',
        'total_score',
        'grade_letter',
        'status',
        'notes',
        'graded_by',
        'graded_at',
    ];

    protected $casts = [
        'midterm_score' => 'decimal:2',
        'final_score' => 'decimal:2',
        'total_score' => 'decimal:2',
        'graded_at' => 'datetime',
    ];

    /**
     * Get the enrollment for this grade.
     */
    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * Get the lecturer who graded this.
     */
    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class, 'graded_by');
    }

    /**
     * Calculate grade letter based on total score
     */
    public function calculateGradeLetter()
    {
        $score = $this->total_score;
        if ($score >= 9.0) return 'A+';
        if ($score >= 8.5) return 'A';
        if ($score >= 8.0) return 'B+';
        if ($score >= 7.0) return 'B';
        if ($score >= 6.5) return 'C+';
        if ($score >= 5.5) return 'C';
        if ($score >= 4.0) return 'D';
        return 'F';
    }

    /**
     * Auto-calculate total score from midterm and final
     */
    public function calculateTotalScore()
    {
        if ($this->midterm_score !== null && $this->final_score !== null) {
            // 40% midterm + 60% final
            return round(($this->midterm_score * 0.4) + ($this->final_score * 0.6), 2);
        }
        return null;
    }
}
