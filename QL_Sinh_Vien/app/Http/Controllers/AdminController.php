<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Lecturer;
use App\Models\Subject;
use App\Models\SchoolClass;
use App\Models\Enrollment;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Dashboard cho admin
     */
    public function dashboard()
    {
        $stats = [
            'total_students' => Student::count(),
            'total_lecturers' => Lecturer::count(),
            'total_subjects' => Subject::count(),
            'total_classes' => SchoolClass::count(),
            'active_students' => Student::where('status', 'active')->count(),
            'active_lecturers' => Lecturer::where('status', 'active')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    // ========== QUẢN LÝ SINH VIÊN ==========

    /**
     * Danh sách sinh viên
     */
    public function students()
    {
        $students = Student::with('user')->paginate(10);
        return view('admin.students.index', compact('students'));
    }

    /**
     * Tạo sinh viên mới
     */
    public function createStudent()
    {
        $classes = SchoolClass::with(['subject', 'lecturer'])->where('status', 'active')->get();
        return view('admin.students.create', compact('classes'));
    }

    /**
     * Lưu sinh viên mới
     */
    public function storeStudent(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'student_code' => 'required|string|unique:students',
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'class' => 'nullable|string|max:50',
            'major' => 'nullable|string|max:100',
            'enrollment_year' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
            'class_ids' => 'nullable|array',
            'class_ids.*' => 'exists:classes,id',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'student',
            ]);

            $student = Student::create([
                'user_id' => $user->id,
                'student_code' => $request->student_code,
                'full_name' => $request->full_name,
                'gender' => $request->gender,
                'class' => $request->class,
                'major' => $request->major,
                'enrollment_year' => $request->enrollment_year,
            ]);

            // Đăng ký sinh viên vào các lớp học được chọn
            if ($request->has('class_ids') && !empty($request->class_ids)) {
                foreach ($request->class_ids as $classId) {
                    Enrollment::create([
                        'student_id' => $student->id,
                        'class_id' => $classId,
                        'status' => 'enrolled',
                    ]);
                }
            }
        });

        return redirect()->route('admin.students')->with('success', 'Sinh viên đã được tạo thành công!');
    }

    /**
     * Chỉnh sửa sinh viên
     */
    public function editStudent(Student $student)
    {
        $student->load(['enrollments.schoolClass.subject']);
        return view('admin.students.edit', compact('student'));
    }

    /**
     * Cập nhật sinh viên
     */
    public function updateStudent(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'student_code' => 'required|string|unique:students,student_code,' . $student->id,
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'class' => 'nullable|string|max:50',
            'major' => 'nullable|string|max:100',
            'enrollment_year' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
            'status' => 'required|in:active,inactive,graduated',
        ]);

        DB::transaction(function () use ($request, $student) {
            $student->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            $student->update($request->only([
                'student_code', 'full_name', 'gender', 'class',
                'major', 'enrollment_year', 'status'
            ]));
        });

        return redirect()->route('admin.students')->with('success', 'Sinh viên đã được cập nhật!');
    }

    /**
     * Xóa sinh viên
     */
    public function deleteStudent(Student $student)
    {
        $student->user->delete(); // This will cascade delete the student record
        return redirect()->route('admin.students.index')->with('success', 'Sinh viên đã được xóa!');
    }

    /**
     * Hiển thị chi tiết sinh viên
     */
    public function showStudent(Student $student)
    {
        $student->load(['enrollments.schoolClass.subject.lecturer']);
        return view('admin.students.show', compact('student'));
    }

    // ========== QUẢN LÝ GIẢNG VIÊN ==========

    /**
     * Danh sách giảng viên
     */
    public function lecturers()
    {
        $lecturers = Lecturer::with('user')->paginate(10);
        return view('admin.lecturers.index', compact('lecturers'));
    }

    /**
     * Tạo giảng viên mới
     */
    public function createLecturer()
    {
        return view('admin.lecturers.create');
    }

    /**
     * Lưu giảng viên mới
     */
    public function storeLecturer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'lecturer_code' => 'required|string|unique:lecturers',
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'department' => 'nullable|string|max:100',
            'academic_degree' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'lecturer',
            ]);

            Lecturer::create([
                'user_id' => $user->id,
                'lecturer_code' => $request->lecturer_code,
                'full_name' => $request->full_name,
                'gender' => $request->gender,
                'department' => $request->department,
                'academic_degree' => $request->academic_degree,
            ]);
        });

        return redirect()->route('admin.lecturers.index')->with('success', 'Giảng viên đã được tạo thành công!');
    }

    /**
     * Hiển thị chi tiết giảng viên
     */
    public function showLecturer(Lecturer $lecturer)
    {
        $lecturer->load(['classes.subject', 'classes.enrollments']);
        return view('admin.lecturers.show', compact('lecturer'));
    }

    /**
     * Chỉnh sửa giảng viên
     */
    public function editLecturer(Lecturer $lecturer)
    {
        $lecturer->load(['classes.subject', 'classes.enrollments']);
        return view('admin.lecturers.edit', compact('lecturer'));
    }

    /**
     * Cập nhật giảng viên
     */
    public function updateLecturer(Request $request, Lecturer $lecturer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $lecturer->user_id,
            'lecturer_code' => 'required|string|unique:lecturers,lecturer_code,' . $lecturer->id,
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'department' => 'nullable|string|max:100',
            'academic_degree' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request, $lecturer) {
            $lecturer->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            $lecturer->update($request->only([
                'lecturer_code', 'full_name', 'gender', 'department', 'academic_degree'
            ]));
        });

        return redirect()->route('admin.lecturers.index')->with('success', 'Giảng viên đã được cập nhật!');
    }

    /**
     * Xóa giảng viên
     */
    public function deleteLecturer(Lecturer $lecturer)
    {
        $lecturer->user->delete(); // This will cascade delete the lecturer record
        return redirect()->route('admin.lecturers.index')->with('success', 'Giảng viên đã được xóa!');
    }

    // ========== QUẢN LÝ MÔN HỌC ==========

    /**
     * Danh sách môn học
     */
    public function subjects()
    {
        $subjects = Subject::paginate(10);
        return view('admin.subjects.index', compact('subjects'));
    }

    /**
     * Tạo môn học mới
     */
    public function createSubject()
    {
        return view('admin.subjects.create');
    }

    /**
     * Lưu môn học mới
     */
    public function storeSubject(Request $request)
    {
        $request->validate([
            'subject_code' => 'required|string|unique:subjects',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:10',
            'semester' => 'nullable|string|max:50',
            'department' => 'nullable|string|max:100',
        ]);

        Subject::create($request->all());

        return redirect()->route('admin.subjects.index')->with('success', 'Môn học đã được tạo thành công!');
    }

    /**
     * Hiển thị chi tiết môn học
     */
    public function showSubject(Subject $subject)
    {
        $subject->load(['classes.lecturer', 'classes.enrollments']);
        return view('admin.subjects.show', compact('subject'));
    }

    /**
     * Chỉnh sửa môn học
     */
    public function editSubject(Subject $subject)
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    /**
     * Cập nhật môn học
     */
    public function updateSubject(Request $request, Subject $subject)
    {
        $request->validate([
            'subject_code' => 'required|string|unique:subjects,subject_code,' . $subject->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:10',
            'semester' => 'nullable|string|max:50',
            'department' => 'nullable|string|max:100',
        ]);

        $subject->update($request->all());

        return redirect()->route('admin.subjects.index')->with('success', 'Môn học đã được cập nhật!');
    }

    /**
     * Xóa môn học
     */
    public function deleteSubject(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('admin.subjects.index')->with('success', 'Môn học đã được xóa!');
    }

    // ========== QUẢN LÝ LỚP HỌC ==========

    /**
     * Danh sách lớp học
     */
    public function classes()
    {
        $classes = SchoolClass::with(['subject', 'lecturer.user'])->paginate(10);
        return view('admin.classes.index', compact('classes'));
    }

    /**
     * Tạo lớp học mới
     */
    public function createClass()
    {
        $subjects = Subject::where('status', 'active')->get();
        $lecturers = Lecturer::where('status', 'active')->with('user')->get();
        return view('admin.classes.create', compact('subjects', 'lecturers'));
    }

    /**
     * Lưu lớp học mới
     */
    public function storeClass(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'lecturer_id' => 'required|exists:lecturers,id',
            'class_code' => 'required|string|unique:classes',
            'class_name' => 'required|string|max:255',
            'semester' => 'required|string|max:50',
            'academic_year' => 'required|string|max:20',
            'schedule' => 'nullable|string',
            'room' => 'nullable|string|max:50',
            'max_students' => 'required|integer|min:1|max:100',
        ]);

        SchoolClass::create($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Lớp học đã được tạo thành công!');
    }

    /**
     * Hiển thị chi tiết lớp học
     */
    public function showClass(SchoolClass $class)
    {
        $class->load(['subject', 'lecturer', 'enrollments.student.user', 'enrollments.grades']);
        return view('admin.classes.show', compact('class'));
    }

    /**
     * Chỉnh sửa lớp học
     */
    public function editClass(SchoolClass $class)
    {
        $class->load(['subject', 'lecturer', 'enrollments.student']);
        $subjects = Subject::where('status', 'active')->get();
        $lecturers = Lecturer::where('status', 'active')->with('user')->get();
        return view('admin.classes.edit', compact('class', 'subjects', 'lecturers'));
    }

    /**
     * Cập nhật lớp học
     */
    public function updateClass(Request $request, SchoolClass $class)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'lecturer_id' => 'required|exists:lecturers,id',
            'class_code' => 'required|string|unique:classes,class_code,' . $class->id,
            'class_name' => 'required|string|max:255',
            'semester' => 'required|string|max:50',
            'academic_year' => 'required|string|max:20',
            'schedule' => 'nullable|string',
            'room' => 'nullable|string|max:50',
            'max_students' => 'required|integer|min:1|max:100',
            'status' => 'required|in:active,cancelled,completed',
        ]);

        $class->update($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Lớp học đã được cập nhật!');
    }

    /**
     * Xóa lớp học
     */
    public function deleteClass(SchoolClass $class)
    {
        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Lớp học đã được xóa!');
    }

    // ========== THỐNG KÊ VÀ BÁO CÁO ==========

    /**
     * Thống kê tổng quan
     */
    public function statistics()
    {
        $stats = [
            'total_students' => Student::count(),
            'total_lecturers' => Lecturer::count(),
            'total_subjects' => Subject::count(),
            'total_classes' => SchoolClass::count(),
            'students_by_major' => Student::select('major', DB::raw('count(*) as count'))
                ->whereNotNull('major')
                ->groupBy('major')
                ->get(),
            'classes_by_semester' => SchoolClass::select('semester', DB::raw('count(*) as count'))
                ->groupBy('semester')
                ->get(),
            'grade_distribution' => Grade::select(
                DB::raw('CASE
                    WHEN (COALESCE(midterm_score, 0) + COALESCE(final_score, 0)) / 2 >= 9.0 THEN "A+"
                    WHEN (COALESCE(midterm_score, 0) + COALESCE(final_score, 0)) / 2 >= 8.5 THEN "A"
                    WHEN (COALESCE(midterm_score, 0) + COALESCE(final_score, 0)) / 2 >= 8.0 THEN "B+"
                    WHEN (COALESCE(midterm_score, 0) + COALESCE(final_score, 0)) / 2 >= 7.0 THEN "B"
                    WHEN (COALESCE(midterm_score, 0) + COALESCE(final_score, 0)) / 2 >= 6.5 THEN "C+"
                    WHEN (COALESCE(midterm_score, 0) + COALESCE(final_score, 0)) / 2 >= 5.5 THEN "C"
                    WHEN (COALESCE(midterm_score, 0) + COALESCE(final_score, 0)) / 2 >= 4.0 THEN "D"
                    ELSE "F"
                END as grade'),
                DB::raw('count(*) as count')
            )
            ->where(function($query) {
                $query->whereNotNull('midterm_score')
                      ->orWhereNotNull('final_score');
            })
            ->groupBy('grade')
            ->get(),
        ];

        return view('admin.statistics.index', compact('stats'));
    }
}
