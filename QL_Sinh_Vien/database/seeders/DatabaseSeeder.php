<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use App\Models\Lecturer;
use App\Models\Subject;
use App\Models\SchoolClass;
use App\Models\Enrollment;
use App\Models\Grade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tạo tài khoản Admin
        $adminUser = User::create([
            'name' => 'Administrator',
            'email' => 'admin@qlsinhvien.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        // Tạo tài khoản giảng viên
        $lecturer1User = User::create([
            'name' => 'Nguyễn Văn A',
            'email' => 'nguyenvana@qlsinhvien.com',
            'password' => Hash::make('123456'),
            'role' => 'lecturer',
        ]);

        $lecturer2User = User::create([
            'name' => 'Trần Thị B',
            'email' => 'tranthib@qlsinhvien.com',
            'password' => Hash::make('123456'),
            'role' => 'lecturer',
        ]);

        // Tạo thông tin giảng viên
        $lecturer1 = Lecturer::create([
            'user_id' => $lecturer1User->id,
            'lecturer_code' => 'GV001',
            'full_name' => 'Nguyễn Văn A',
            'department' => 'Công nghệ thông tin',
            'academic_degree' => 'Thạc sĩ',
            'gender' => 'male',
        ]);

        $lecturer2 = Lecturer::create([
            'user_id' => $lecturer2User->id,
            'lecturer_code' => 'GV002',
            'full_name' => 'Trần Thị B',
            'department' => 'Công nghệ thông tin',
            'academic_degree' => 'Tiến sĩ',
            'gender' => 'female',
        ]);

        // Tạo tài khoản sinh viên
        $student1User = User::create([
            'name' => 'Phạm Văn C',
            'email' => 'phamvanc@qlsinhvien.com',
            'password' => Hash::make('123456'),
            'role' => 'student',
        ]);

        $student2User = User::create([
            'name' => 'Lê Thị D',
            'email' => 'lethid@qlsinhvien.com',
            'password' => Hash::make('123456'),
            'role' => 'student',
        ]);

        // Tạo thông tin sinh viên
        $student1 = Student::create([
            'user_id' => $student1User->id,
            'student_code' => 'SV001',
            'full_name' => 'Phạm Văn C',
            'gender' => 'male',
            'class' => 'CNTT01',
            'major' => 'Công nghệ thông tin',
            'enrollment_year' => 2022,
        ]);

        $student2 = Student::create([
            'user_id' => $student2User->id,
            'student_code' => 'SV002',
            'full_name' => 'Lê Thị D',
            'gender' => 'female',
            'class' => 'CNTT01',
            'major' => 'Công nghệ thông tin',
            'enrollment_year' => 2022,
        ]);

        // Tạo môn học
        $subject1 = Subject::create([
            'subject_code' => 'CNTT101',
            'name' => 'Lập trình Căn bản',
            'description' => 'Khóa học lập trình cơ bản với ngôn ngữ C',
            'credits' => 3,
            'semester' => 'HK1',
            'department' => 'CNTT',
        ]);

        $subject2 = Subject::create([
            'subject_code' => 'CNTT102',
            'name' => 'Cấu trúc dữ liệu và giải thuật',
            'description' => 'Khóa học về cấu trúc dữ liệu và giải thuật',
            'credits' => 4,
            'semester' => 'HK1',
            'department' => 'CNTT',
        ]);

        $subject3 = Subject::create([
            'subject_code' => 'CNTT201',
            'name' => 'Lập trình Web',
            'description' => 'Khóa học phát triển ứng dụng web',
            'credits' => 3,
            'semester' => 'HK2',
            'department' => 'CNTT',
        ]);

        // Tạo lớp học
        $class1 = SchoolClass::create([
            'subject_id' => $subject1->id,
            'lecturer_id' => $lecturer1->id,
            'class_code' => 'L001',
            'class_name' => 'Lập trình Căn bản - Lớp 001',
            'semester' => 'HK1',
            'academic_year' => '2024-2025',
            'schedule' => 'Thứ 2, 7:00-9:00',
            'room' => 'P101',
            'max_students' => 40,
        ]);

        $class2 = SchoolClass::create([
            'subject_id' => $subject2->id,
            'lecturer_id' => $lecturer1->id,
            'class_code' => 'L002',
            'class_name' => 'Cấu trúc dữ liệu - Lớp 002',
            'semester' => 'HK1',
            'academic_year' => '2024-2025',
            'schedule' => 'Thứ 4, 7:00-9:00',
            'room' => 'P102',
            'max_students' => 35,
        ]);

        $class3 = SchoolClass::create([
            'subject_id' => $subject3->id,
            'lecturer_id' => $lecturer2->id,
            'class_code' => 'L003',
            'class_name' => 'Lập trình Web - Lớp 003',
            'semester' => 'HK2',
            'academic_year' => '2024-2025',
            'schedule' => 'Thứ 6, 7:00-9:00',
            'room' => 'P103',
            'max_students' => 40,
        ]);

        // Đăng ký sinh viên vào lớp
        Enrollment::create([
            'student_id' => $student1->id,
            'class_id' => $class1->id,
            'status' => 'enrolled',
        ]);

        Enrollment::create([
            'student_id' => $student1->id,
            'class_id' => $class2->id,
            'status' => 'enrolled',
        ]);

        Enrollment::create([
            'student_id' => $student2->id,
            'class_id' => $class1->id,
            'status' => 'enrolled',
        ]);

        Enrollment::create([
            'student_id' => $student2->id,
            'class_id' => $class3->id,
            'status' => 'enrolled',
        ]);

        // Thêm điểm cho sinh viên
        $enrollment1 = Enrollment::where('student_id', $student1->id)->where('class_id', $class1->id)->first();
        $enrollment2 = Enrollment::where('student_id', $student1->id)->where('class_id', $class2->id)->first();
        $enrollment3 = Enrollment::where('student_id', $student2->id)->where('class_id', $class1->id)->first();
        $enrollment4 = Enrollment::where('student_id', $student2->id)->where('class_id', $class3->id)->first();

        Grade::create([
            'enrollment_id' => $enrollment1->id,
            'midterm_score' => 8.5,
            'final_score' => 9.0,
            'total_score' => 8.8,
            'grade_letter' => 'A',
            'status' => 'completed',
            'notes' => 'Bài tập tốt',
            'graded_by' => $lecturer1->id,
            'graded_at' => now(),
        ]);

        Grade::create([
            'enrollment_id' => $enrollment2->id,
            'midterm_score' => 7.0,
            'final_score' => 8.0,
            'total_score' => 7.6,
            'grade_letter' => 'B',
            'status' => 'completed',
            'notes' => 'Cần cải thiện',
            'graded_by' => $lecturer1->id,
            'graded_at' => now(),
        ]);

        Grade::create([
            'enrollment_id' => $enrollment3->id,
            'midterm_score' => 9.0,
            'final_score' => 8.5,
            'total_score' => 8.7,
            'grade_letter' => 'A',
            'status' => 'completed',
            'notes' => 'Xuất sắc',
            'graded_by' => $lecturer1->id,
            'graded_at' => now(),
        ]);

        Grade::create([
            'enrollment_id' => $enrollment4->id,
            'midterm_score' => 6.5,
            'final_score' => 7.5,
            'total_score' => 7.1,
            'grade_letter' => 'B',
            'status' => 'completed',
            'notes' => 'Khá',
            'graded_by' => $lecturer2->id,
            'graded_at' => now(),
        ]);
    }
}
