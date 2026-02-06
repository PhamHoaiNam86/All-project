<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chỉnh sửa Lớp học - Hệ thống Quản lý Sinh Viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="bi bi-mortarboard-fill me-2"></i>
                Hệ thống Quản lý Sinh Viên
            </a>
            <div class="d-flex">
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle me-1"></i>
                    Xin chào, {{ auth()->user()->name }}
                </span>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm me-2">
                    <i class="bi bi-house me-1"></i>
                    Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>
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
                        <i class="bi bi-pencil-square me-2 text-warning"></i>
                        Chỉnh sửa Lớp học
                    </h1>
                    <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>

        <!-- Thông báo -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Có lỗi xảy ra:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Form chỉnh sửa lớp học -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-house-door-fill me-2"></i>
                            Thông tin Lớp học
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.classes.update', $class) }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Thông tin cơ bản -->
                                <div class="col-md-6">
                                    <h6 class="text-warning mb-3">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Thông tin Cơ bản
                                    </h6>

                                    <div class="mb-3">
                                        <label for="class_code" class="form-label">Mã lớp học</label>
                                        <input type="text" class="form-control @error('class_code') is-invalid @enderror"
                                               id="class_code" name="class_code" value="{{ old('class_code', $class->class_code) }}" required>
                                        @error('class_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="class_name" class="form-label">Tên lớp học</label>
                                        <input type="text" class="form-control @error('class_name') is-invalid @enderror"
                                               id="class_name" name="class_name" value="{{ old('class_name', $class->class_name) }}" required>
                                        @error('class_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="subject_id" class="form-label">Môn học</label>
                                        <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id" required>
                                            <option value="">Chọn môn học</option>
                                            @foreach($subjects as $subject)
                                                <option value="{{ $subject->id }}" {{ old('subject_id', $class->subject_id) == $subject->id ? 'selected' : '' }}>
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
                                        <i class="bi bi-person-check me-1"></i>
                                        Giảng viên & Lịch học
                                    </h6>

                                    <div class="mb-3">
                                        <label for="lecturer_id" class="form-label">Giảng viên</label>
                                        <select class="form-select @error('lecturer_id') is-invalid @enderror" id="lecturer_id" name="lecturer_id" required>
                                            <option value="">Chọn giảng viên</option>
                                            @foreach($lecturers as $lecturer)
                                                <option value="{{ $lecturer->id }}" {{ old('lecturer_id', $class->lecturer_id) == $lecturer->id ? 'selected' : '' }}>
                                                    {{ $lecturer->lecturer_code }} - {{ $lecturer->full_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('lecturer_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="semester" class="form-label">Kỳ học</label>
                                        <select class="form-select @error('semester') is-invalid @enderror" id="semester" name="semester" required>
                                            <option value="">Chọn kỳ học</option>
                                            <option value="HK1" {{ old('semester', $class->semester) === 'HK1' ? 'selected' : '' }}>Học kỳ 1</option>
                                            <option value="HK2" {{ old('semester', $class->semester) === 'HK2' ? 'selected' : '' }}>Học kỳ 2</option>
                                            <option value="HK3" {{ old('semester', $class->semester) === 'HK3' ? 'selected' : '' }}>Học kỳ 3</option>
                                        </select>
                                        @error('semester')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="academic_year" class="form-label">Năm học</label>
                                        <input type="text" class="form-control @error('academic_year') is-invalid @enderror"
                                               id="academic_year" name="academic_year" value="{{ old('academic_year', $class->academic_year) }}" required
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
                                        <i class="bi bi-geo-alt me-1"></i>
                                        Địa điểm & Sức chứa
                                    </h6>

                                    <div class="mb-3">
                                        <label for="room" class="form-label">Phòng học</label>
                                        <input type="text" class="form-control @error('room') is-invalid @enderror"
                                               id="room" name="room" value="{{ old('room', $class->room) }}">
                                        @error('room')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="max_students" class="form-label">Số sinh viên tối đa</label>
                                        <input type="number" class="form-control @error('max_students') is-invalid @enderror"
                                               id="max_students" name="max_students" value="{{ old('max_students', $class->max_students) }}"
                                               min="1" max="100" required>
                                        @error('max_students')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Lịch học -->
                                <div class="col-md-6">
                                    <h6 class="text-warning mb-3">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        Lịch học
                                    </h6>

                                    <div class="mb-3">
                                        <label for="schedule" class="form-label">Lịch học</label>
                                        <textarea class="form-control @error('schedule') is-invalid @enderror"
                                                  id="schedule" name="schedule" rows="3"
                                                  placeholder="Ví dụ: Thứ 2, 7:00-9:00&#10;Thứ 4, 7:00-9:00">{{ old('schedule', $class->schedule) }}</textarea>
                                        @error('schedule')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-1"></i>
                                    Hủy
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Cập nhật
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar thông tin -->
            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Thông tin bổ sung
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>ID:</strong> {{ $class->id }}
                        </div>
                        <div class="mb-3">
                            <strong>Ngày tạo:</strong> {{ $class->created_at->format('d/m/Y H:i') }}
                        </div>
                        <div class="mb-3">
                            <strong>Lần cập nhật cuối:</strong> {{ $class->updated_at->format('d/m/Y H:i') }}
                        </div>
                        <hr>
                        <div class="mb-3">
                            <strong>Số sinh viên đăng ký:</strong>
                            <span class="badge bg-primary">{{ $class->enrollments->count() }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Còn trống:</strong>
                            <span class="badge bg-success">{{ $class->max_students - $class->enrollments->count() }}</span>
                        </div>
                    </div>
                </div>

                <!-- Danh sách sinh viên -->
                @if($class->enrollments->count() > 0)
                    <div class="card shadow mt-3">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-people me-2"></i>
                                Sinh viên đã đăng ký ({{ $class->enrollments->count() }})
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                                @foreach($class->enrollments as $enrollment)
                                    <div class="list-group-item px-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $enrollment->student->student_code }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $enrollment->student->full_name }}</small>
                                            </div>
                                            <span class="badge bg-info">{{ $enrollment->status === 'enrolled' ? 'Đang học' : 'Hoàn thành' }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


