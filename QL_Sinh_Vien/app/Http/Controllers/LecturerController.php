<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use App\Models\SchoolClass;
use App\Models\Grade;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LecturerController extends Controller
{
    /**
     * Dashboard cho giảng viên
     */
    public function dashboard()
    {
        $lecturer = Auth::user()->lecturer;

        $stats = [
            'total_classes' => $lecturer->classes()->count(),
            'active_classes' => $lecturer->classes()->where('status', 'active')->count(),
            'total_students' => Enrollment::whereHas('schoolClass', function($query) use ($lecturer) {
                $query->where('lecturer_id', $lecturer->id);
            })->count(),
            'graded_assignments' => Grade::where('graded_by', $lecturer->id)->count(),
        ];

        return view('lecturer.dashboard', compact('stats'));
    }

    /**
     * Danh sách lớp học được phân công
     */
    public function classes()
    {
        $lecturer = Auth::user()->lecturer;
        $classes = $lecturer->classes()->with(['subject', 'enrollments'])->paginate(10);

        return view('lecturer.classes.index', compact('classes'));
    }

    /**
     * Chi tiết lớp học và danh sách sinh viên
     */
    public function classDetail(SchoolClass $class)
    {
        // Kiểm tra quyền truy cập
        if ($class->lecturer_id !== Auth::user()->lecturer->id) {
            abort(403, 'Bạn không có quyền truy cập lớp học này.');
        }

        $enrollments = $class->enrollments()->with(['student.user', 'grades'])->get();

        return view('lecturer.classes.detail', compact('class', 'enrollments'));
    }

    /**
     * Nhập điểm cho sinh viên
     */
    public function enterGrades(SchoolClass $class)
    {
        // Kiểm tra quyền truy cập
        if ($class->lecturer_id !== Auth::user()->lecturer->id) {
            abort(403, 'Bạn không có quyền truy cập lớp học này.');
        }

        $enrollments = $class->enrollments()->with(['student.user', 'grades'])->get();

        return view('lecturer.grades.enter', compact('class', 'enrollments'));
    }

    /**
     * Lưu điểm sinh viên
     */
    public function storeGrades(Request $request, SchoolClass $class)
    {
        // Kiểm tra quyền truy cập
        if ($class->lecturer_id !== Auth::user()->lecturer->id) {
            abort(403, 'Bạn không có quyền truy cập lớp học này.');
        }

        $request->validate([
            'grades' => 'required|array',
            'grades.*.enrollment_id' => 'required|exists:enrollments,id',
            'grades.*.midterm_score' => 'nullable|numeric|min:0|max:10',
            'grades.*.final_score' => 'nullable|numeric|min:0|max:10',
            'grades.*.notes' => 'nullable|string|max:500',
        ]);

        $lecturer = Auth::user()->lecturer;

        foreach ($request->grades as $gradeData) {
            $enrollment = Enrollment::find($gradeData['enrollment_id']);

            // Kiểm tra enrollment thuộc về class của lecturer
            if ($enrollment->class_id !== $class->id) {
                continue;
            }

            $grade = Grade::firstOrNew(['enrollment_id' => $enrollment->id]);

            $grade->midterm_score = $gradeData['midterm_score'] ?? null;
            $grade->final_score = $gradeData['final_score'] ?? null;
            $grade->notes = $gradeData['notes'] ?? null;
            $grade->graded_by = $lecturer->id;
            $grade->graded_at = now();

            // Tính tổng điểm và xếp loại
            if ($grade->midterm_score !== null && $grade->final_score !== null) {
                $grade->total_score = round(($grade->midterm_score * 0.4) + ($grade->final_score * 0.6), 2);
                $grade->grade_letter = $this->calculateGradeLetter($grade->total_score);
                $grade->status = 'completed';
            } else {
                $grade->status = 'in_progress';
            }

            $grade->save();
        }

        return redirect()->route('lecturer.class.detail', $class)->with('success', 'Điểm đã được cập nhật thành công!');
    }

    /**
     * Tính điểm chữ từ điểm số
     */
    private function calculateGradeLetter($score)
    {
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
     * Xem báo cáo điểm của lớp
     */
    public function gradeReport(SchoolClass $class)
    {
        // Kiểm tra quyền truy cập
        if ($class->lecturer_id !== Auth::user()->lecturer->id) {
            abort(403, 'Bạn không có quyền truy cập lớp học này.');
        }

        $grades = Grade::whereHas('enrollment', function($query) use ($class) {
            $query->where('class_id', $class->id);
        })->with(['enrollment.student.user'])->get();

        $stats = [
            'total_students' => $grades->count(),
            'graded_students' => $grades->where('status', 'completed')->count(),
            'average_score' => $grades->where('status', 'completed')->avg('total_score'),
            'grade_distribution' => $grades->where('status', 'completed')
                ->groupBy('grade_letter')
                ->map->count(),
        ];

        return view('lecturer.reports.grades', compact('class', 'grades', 'stats'));
    }
}
