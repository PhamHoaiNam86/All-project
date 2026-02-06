<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Quản lý sinh viên
    Route::get('/students', [AdminController::class, 'students'])->name('students.index');
    Route::get('/students/create', [AdminController::class, 'createStudent'])->name('students.create');
    Route::post('/students', [AdminController::class, 'storeStudent'])->name('students.store');
    Route::get('/students/{student}', [AdminController::class, 'showStudent'])->name('students.show');
    Route::get('/students/{student}/edit', [AdminController::class, 'editStudent'])->name('students.edit');
    Route::put('/students/{student}', [AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{student}', [AdminController::class, 'deleteStudent'])->name('students.destroy');

    // Quản lý giảng viên
    Route::get('/lecturers', [AdminController::class, 'lecturers'])->name('lecturers.index');
    Route::get('/lecturers/create', [AdminController::class, 'createLecturer'])->name('lecturers.create');
    Route::post('/lecturers', [AdminController::class, 'storeLecturer'])->name('lecturers.store');
    Route::get('/lecturers/{lecturer}', [AdminController::class, 'showLecturer'])->name('lecturers.show');
    Route::get('/lecturers/{lecturer}/edit', [AdminController::class, 'editLecturer'])->name('lecturers.edit');
    Route::put('/lecturers/{lecturer}', [AdminController::class, 'updateLecturer'])->name('lecturers.update');
    Route::delete('/lecturers/{lecturer}', [AdminController::class, 'deleteLecturer'])->name('lecturers.destroy');

    // Quản lý môn học
    Route::get('/subjects', [AdminController::class, 'subjects'])->name('subjects.index');
    Route::get('/subjects/create', [AdminController::class, 'createSubject'])->name('subjects.create');
    Route::post('/subjects', [AdminController::class, 'storeSubject'])->name('subjects.store');
    Route::get('/subjects/{subject}', [AdminController::class, 'showSubject'])->name('subjects.show');
    Route::get('/subjects/{subject}/edit', [AdminController::class, 'editSubject'])->name('subjects.edit');
    Route::put('/subjects/{subject}', [AdminController::class, 'updateSubject'])->name('subjects.update');
    Route::delete('/subjects/{subject}', [AdminController::class, 'deleteSubject'])->name('subjects.destroy');

    // Quản lý lớp học
    Route::get('/classes', [AdminController::class, 'classes'])->name('classes.index');
    Route::get('/classes/create', [AdminController::class, 'createClass'])->name('classes.create');
    Route::post('/classes', [AdminController::class, 'storeClass'])->name('classes.store');
    Route::get('/classes/{class}', [AdminController::class, 'showClass'])->name('classes.show');
    Route::get('/classes/{class}/edit', [AdminController::class, 'editClass'])->name('classes.edit');
    Route::put('/classes/{class}', [AdminController::class, 'updateClass'])->name('classes.update');
    Route::delete('/classes/{class}', [AdminController::class, 'deleteClass'])->name('classes.destroy');

    // Thống kê
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics.index');
});

// Lecturer Routes
Route::middleware(['auth', 'role:lecturer'])->prefix('lecturer')->name('lecturer.')->group(function () {
    Route::get('/dashboard', [LecturerController::class, 'dashboard'])->name('dashboard');

    // Quản lý lớp học
    Route::get('/classes', [LecturerController::class, 'classes'])->name('classes');
    Route::get('/classes/{class}', [LecturerController::class, 'classDetail'])->name('class.detail');

    // Nhập điểm
    Route::get('/classes/{class}/grades', [LecturerController::class, 'enterGrades'])->name('grades.enter');
    Route::post('/classes/{class}/grades', [LecturerController::class, 'storeGrades'])->name('grades.store');

    // Báo cáo
    Route::get('/classes/{class}/report', [LecturerController::class, 'gradeReport'])->name('reports.grades');
});

// Student Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');

    // Thông tin cá nhân
    Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    Route::put('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');

    // Môn học và điểm
    Route::get('/enrollments', [StudentController::class, 'enrollments'])->name('enrollments');
    Route::get('/grades', [StudentController::class, 'grades'])->name('grades');
    Route::get('/grades/{grade}', [StudentController::class, 'gradeDetail'])->name('grade.detail');
});

// Redirect after login based on role
Route::middleware(['auth'])->get('/dashboard', function () {
    $user = auth()->user();

    return match($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'lecturer' => redirect()->route('lecturer.dashboard'),
        'student' => redirect()->route('student.dashboard'),
        default => redirect('/'),
    };
})->name('dashboard');
