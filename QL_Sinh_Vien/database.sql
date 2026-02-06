-- Student Management System Database
-- Created for Laravel Project

CREATE DATABASE IF NOT EXISTS ql_sinh_vien CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ql_sinh_vien;

-- Users table for authentication (Admin, Lecturer, Student)
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'lecturer', 'student') NOT NULL DEFAULT 'student',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Students table
CREATE TABLE students (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    student_code VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    date_of_birth DATE NULL,
    gender ENUM('male', 'female', 'other') NOT NULL DEFAULT 'other',
    address TEXT NULL,
    phone VARCHAR(20) NULL,
    email VARCHAR(255) NULL,
    class VARCHAR(50) NULL,
    major VARCHAR(100) NULL,
    enrollment_year YEAR NULL,
    status ENUM('active', 'inactive', 'graduated') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Lecturers table
CREATE TABLE lecturers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    lecturer_code VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    date_of_birth DATE NULL,
    gender ENUM('male', 'female', 'other') NOT NULL DEFAULT 'other',
    address TEXT NULL,
    phone VARCHAR(20) NULL,
    email VARCHAR(255) NULL,
    department VARCHAR(100) NULL,
    academic_degree VARCHAR(100) NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Subjects table
CREATE TABLE subjects (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    subject_code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    credits INT NOT NULL DEFAULT 1,
    semester VARCHAR(50) NULL,
    department VARCHAR(100) NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Classes table (lecturer teaches subject)
CREATE TABLE classes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    subject_id BIGINT UNSIGNED NOT NULL,
    lecturer_id BIGINT UNSIGNED NOT NULL,
    class_code VARCHAR(20) UNIQUE NOT NULL,
    class_name VARCHAR(255) NOT NULL,
    semester VARCHAR(50) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    schedule TEXT NULL,
    room VARCHAR(50) NULL,
    max_students INT NOT NULL DEFAULT 50,
    status ENUM('active', 'cancelled', 'completed') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (lecturer_id) REFERENCES lecturers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Student enrollments in classes
CREATE TABLE enrollments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id BIGINT UNSIGNED NOT NULL,
    class_id BIGINT UNSIGNED NOT NULL,
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('enrolled', 'dropped', 'completed') NOT NULL DEFAULT 'enrolled',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, class_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Grades table
CREATE TABLE grades (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    enrollment_id BIGINT UNSIGNED NOT NULL,
    midterm_score DECIMAL(5,2) NULL DEFAULT NULL,
    final_score DECIMAL(5,2) NULL DEFAULT NULL,
    total_score DECIMAL(5,2) NULL DEFAULT NULL,
    grade_letter VARCHAR(5) NULL,
    status ENUM('in_progress', 'completed', 'failed') NOT NULL DEFAULT 'in_progress',
    notes TEXT NULL,
    graded_by BIGINT UNSIGNED NULL,
    graded_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
    FOREIGN KEY (graded_by) REFERENCES lecturers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data
-- Admin user
INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES
('Admin', 'admin@qlsinhvien.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW(), NOW());

-- Sample lecturers
INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES
('Nguyen Van A', 'nguyenvana@qlsinhvien.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'lecturer', NOW(), NOW()),
('Tran Thi B', 'tranthib@qlsinhvien.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'lecturer', NOW(), NOW());

INSERT INTO lecturers (user_id, lecturer_code, full_name, department, academic_degree, status) VALUES
(2, 'GV001', 'Nguyen Van A', 'CNTT', 'Thạc sĩ', 'active'),
(3, 'GV002', 'Tran Thi B', 'CNTT', 'Tiến sĩ', 'active');

-- Sample students
INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES
('Pham Van C', 'phamvanc@qlsinhvien.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', NOW(), NOW()),
('Le Thi D', 'lethid@qlsinhvien.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', NOW(), NOW());

INSERT INTO students (user_id, student_code, full_name, gender, class, major, enrollment_year, status) VALUES
(4, 'SV001', 'Pham Van C', 'male', 'CNTT01', 'Công nghệ thông tin', 2022, 'active'),
(5, 'SV002', 'Le Thi D', 'female', 'CNTT01', 'Công nghệ thông tin', 2022, 'active');

-- Sample subjects
INSERT INTO subjects (subject_code, name, description, credits, semester, department, status) VALUES
('CNTT101', 'Lập trình Căn bản', 'Khóa học lập trình cơ bản với ngôn ngữ C', 3, 'HK1', 'CNTT', 'active'),
('CNTT102', 'Cấu trúc dữ liệu và giải thuật', 'Khóa học về cấu trúc dữ liệu và giải thuật', 4, 'HK1', 'CNTT', 'active'),
('CNTT201', 'Lập trình Web', 'Khóa học phát triển ứng dụng web', 3, 'HK2', 'CNTT', 'active');

-- Sample classes
INSERT INTO classes (subject_id, lecturer_id, class_code, class_name, semester, academic_year, schedule, room, max_students, status) VALUES
(1, 1, 'L001', 'Lập trình Căn bản - Lớp 001', 'HK1', '2024-2025', 'Thứ 2, 7:00-9:00', 'P101', 40, 'active'),
(2, 1, 'L002', 'Cấu trúc dữ liệu - Lớp 002', 'HK1', '2024-2025', 'Thứ 4, 7:00-9:00', 'P102', 35, 'active'),
(3, 2, 'L003', 'Lập trình Web - Lớp 003', 'HK2', '2024-2025', 'Thứ 6, 7:00-9:00', 'P103', 40, 'active');

-- Sample enrollments
INSERT INTO enrollments (student_id, class_id, status) VALUES
(1, 1, 'enrolled'),
(1, 2, 'enrolled'),
(2, 1, 'enrolled'),
(2, 3, 'enrolled');

-- Sample grades
INSERT INTO grades (enrollment_id, midterm_score, final_score, total_score, grade_letter, status, graded_by, graded_at) VALUES
(1, 8.5, 9.0, 8.8, 'A', 'completed', 1, NOW()),
(2, 7.0, 8.0, 7.6, 'B', 'completed', 1, NOW()),
(3, 9.0, 8.5, 8.7, 'A', 'completed', 1, NOW()),
(4, 6.5, 7.5, 7.1, 'B', 'completed', 2, NOW());

-- Create indexes for better performance
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_students_user_id ON students(user_id);
CREATE INDEX idx_students_class ON students(class);
CREATE INDEX idx_lecturers_user_id ON lecturers(user_id);
CREATE INDEX idx_classes_subject_id ON classes(subject_id);
CREATE INDEX idx_classes_lecturer_id ON classes(lecturer_id);
CREATE INDEX idx_enrollments_student_id ON enrollments(student_id);
CREATE INDEX idx_enrollments_class_id ON enrollments(class_id);
CREATE INDEX idx_grades_enrollment_id ON grades(enrollment_id);



