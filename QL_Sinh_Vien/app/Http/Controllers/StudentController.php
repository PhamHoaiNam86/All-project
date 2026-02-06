<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Dashboard cho sinh viên
     */
    public function dashboard()
    {
        $student = Auth::user()->student;

        $enrollments = $student->enrollments()->with(['schoolClass.subject', 'grades'])->get();
        $completedGrades = $enrollments->pluck('grades')->flatten()->where('status', 'completed');

        $stats = [
            'total_enrollments' => $enrollments->count(),
            'completed_subjects' => $completedGrades->count(),
            'average_score' => $completedGrades->avg('total_score'),
            'gpa' => $this->calculateGPA($completedGrades),
        ];

        return view('student.dashboard', compact('student', 'stats'));
    }

    /**
     * Thông tin cá nhân
     */
    public function profile()
    {
        $student = Auth::user()->student;
        return view('student.profile', compact('student'));
    }

    /**
     * Cập nhật thông tin cá nhân
     */
    public function updateProfile(Request $request)
    {
        $student = Auth::user()->student;

        $request->validate([
            'full_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date|before:today',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $student->update($request->only([
            'full_name', 'date_of_birth', 'address', 'phone', 'email'
        ]));

        return redirect()->route('student.profile')->with('success', 'Thông tin cá nhân đã được cập nhật!');
    }

    /**
     * Danh sách môn học đang học
     */
    public function enrollments()
    {
        $student = Auth::user()->student;
        $enrollments = $student->enrollments()->with(['schoolClass.subject', 'schoolClass.lecturer', 'grades'])->paginate(10);

        return view('student.enrollments', compact('enrollments'));
    }

    /**
     * Tra cứu điểm số
     */
    public function grades()
    {
        $student = Auth::user()->student;
        $grades = Grade::whereHas('enrollment', function($query) use ($student) {
            $query->where('student_id', $student->id);
        })->with(['enrollment.schoolClass.subject'])->get();

        $stats = [
            'total_subjects' => $grades->count(),
            'completed_subjects' => $grades->where('status', 'completed')->count(),
            'average_score' => $grades->where('status', 'completed')->avg('total_score'),
            'gpa' => $this->calculateGPA($grades->where('status', 'completed')),
        ];

        return view('student.grades', compact('grades', 'stats'));
    }

    /**
     * Chi tiết điểm môn học
     */
    public function gradeDetail(Grade $grade)
    {
        // Kiểm tra quyền truy cập
        if ($grade->enrollment->student_id !== Auth::user()->student->id) {
            abort(403, 'Bạn không có quyền xem điểm này.');
        }

        return view('student.grade-detail', compact('grade'));
    }

    /**
     * Tính GPA
     */
    private function calculateGPA($grades)
    {
        if ($grades->isEmpty()) {
            return 0;
        }

        $totalPoints = 0;
        $totalCredits = 0;

        foreach ($grades as $grade) {
            $credits = $grade->enrollment->schoolClass->subject->credits ?? 1;
            $points = $this->gradeToPoints($grade->grade_letter);

            $totalPoints += $points * $credits;
            $totalCredits += $credits;
        }

        return $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;
    }

    /**
     * Chuyển điểm chữ thành điểm số
     */
    private function gradeToPoints($gradeLetter)
    {
        return match($gradeLetter) {
            'A+' => 4.0,
            'A' => 4.0,
            'B+' => 3.5,
            'B' => 3.0,
            'C+' => 2.5,
            'C' => 2.0,
            'D' => 1.0,
            'F' => 0.0,
            default => 0.0,
        };
    }
}
