<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thêm Lớp học mới - Hệ thống Quản lý Sinh Viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                🎓
                Hệ thống Quản lý Sinh Viên
            </a>
            <div class="d-flex">
                <span class="navbar-text me-3">
👤
                    Xin chào, {{ auth()->user()->name }}
                </span>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm me-2">
🏠
                    Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
🚪
                        Đăng xuất
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0">
➕
                        Thêm Lớp học mới
                    </h1>
                    <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
⬅️
                        Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>

        <!-- Thông báo -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
✅
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
⚠️
                <strong>Có lỗi xảy ra:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Form thêm lớp học -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
🏫
                            Thông tin Lớp học mới
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.classes.store') }}">
                            @csrf

                            <div class="row">
                                <!-- Thông tin cơ bản -->
                                <div class="col-md-6">
                                    <h6 class="text-warning mb-3">
ℹ️
                                        Thông tin Cơ bản
                                    </h6>

                                    <div class="mb-3">
                                        <label for="class_code" class="form-label">Mã lớp học <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('class_code') is-invalid @enderror"
                                               id="class_code" name="class_code" value="{{ old('class_code') }}" required>
                                        @error('class_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="class_name" class="form-label">Tên lớp học <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('class_name') is-invalid @enderror"
                                               id="class_name" name="class_name" value="{{ old('class_name') }}" required>
                                        @error('class_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="subject_id" class="form-label">Môn học <span class="text-danger">*</span></label>
                                        <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id" required>
                                            <option value="">Chọn môn học</option>
                                            @foreach($subjects ?? [] as $subject)
                                                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                                    {{ $subject->subject_code }} - {{ $subject->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('subject_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Thông tin giảng viên và lịch -->
                                <div class="col-md-6">
                                    <h6 class="text-warning mb-3">
👨‍🏫
                                        Giảng viên & Lịch học
                                    </h6>

                                    <div class="mb-3">
                                        <label for="lecturer_id" class="form-label">Giảng viên <span class="text-danger">*</span></label>
                                        <select class="form-select @error('lecturer_id') is-invalid @enderror" id="lecturer_id" name="lecturer_id" required>
                                            <option value="">Chọn giảng viên</option>
                                            @foreach($lecturers ?? [] as $lecturer)
                                                <option value="{{ $lecturer->id }}" {{ old('lecturer_id') == $lecturer->id ? 'selected' : '' }}>
                                                    {{ $lecturer->lecturer_code }} - {{ $lecturer->full_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('lecturer_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="semester" class="form-label">Kỳ học <span class="text-danger">*</span></label>
                                        <select class="form-select @error('semester') is-invalid @enderror" id="semester" name="semester" required>
                                            <option value="">Chọn kỳ học</option>
                                            <option value="HK1" {{ old('semester') === 'HK1' ? 'selected' : '' }}>Học kỳ 1</option>
                                            <option value="HK2" {{ old('semester') === 'HK2' ? 'selected' : '' }}>Học kỳ 2</option>
                                            <option value="HK3" {{ old('semester') === 'HK3' ? 'selected' : '' }}>Học kỳ 3</option>
                                        </select>
                                        @error('semester')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="academic_year" class="form-label">Năm học <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('academic_year') is-invalid @enderror"
                                               id="academic_year" name="academic_year" value="{{ old('academic_year') }}" required
                                               placeholder="Ví dụ: 2024-2025">
                                        @error('academic_year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Thông tin địa điểm -->
                                <div class="col-md-6">
                                    <h6 class="text-warning mb-3">
📍
                                        Địa điểm & Sức chứa
                                    </h6>

                                    <div class="mb-3">
                                        <label for="room" class="form-label">Phòng học</label>
                                        <input type="text" class="form-control @error('room') is-invalid @enderror"
                                               id="room" name="room" value="{{ old('room') }}">
                                        @error('room')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="max_students" class="form-label">Số sinh viên tối đa <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('max_students') is-invalid @enderror"
                                               id="max_students" name="max_students" value="{{ old('max_students', 40) }}"
                                               min="1" max="100" required>
                                        @error('max_students')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Lịch học -->
                                <div class="col-md-6">
                                    <h6 class="text-warning mb-3">
📅
                                        Lịch học
                                    </h6>

                                    <div class="mb-3">
                                        <label for="schedule" class="form-label">Lịch học</label>
                                        <textarea class="form-control @error('schedule') is-invalid @enderror"
                                                  id="schedule" name="schedule" rows="3"
                                                  placeholder="Ví dụ: Thứ 2, 7:00-9:00&#10;Thứ 4, 7:00-9:00">{{ old('schedule') }}</textarea>
                                        @error('schedule')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
❌
                                    Hủy
                                </a>
                                <button type="submit" class="btn btn-warning">
✅
                                    Thêm lớp học
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar hướng dẫn -->
            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">
ℹ️
                            Hướng dẫn
                        </h6>
                    </div>
                    <div class="card-body">
                        <h6 class="text-info">Thông tin bắt buộc:</h6>
                        <ul class="mb-3">
                            <li>Mã lớp học</li>
                            <li>Tên lớp học</li>
                            <li>Môn học</li>
                            <li>Giảng viên</li>
                            <li>Kỳ học</li>
                            <li>Năm học</li>
                            <li>Số sinh viên tối đa</li>
                        </ul>

                        <h6 class="text-info">Thông tin tùy chọn:</h6>
                        <ul class="mb-3">
                            <li>Phòng học</li>
                            <li>Lịch học</li>
                        </ul>

                        <div class="alert alert-warning">
⚠️
                            <small>Mã lớp học phải là duy nhất trong hệ thống.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
