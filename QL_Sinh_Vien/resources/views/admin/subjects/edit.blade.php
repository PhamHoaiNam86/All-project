<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chỉnh sửa Môn học - Hệ thống Quản lý Sinh Viên</title>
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
                        <i class="bi bi-pencil-square me-2 text-info"></i>
                        Chỉnh sửa Môn học
                    </h1>
                    <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary">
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

        <!-- Form chỉnh sửa môn học -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-book-fill me-2"></i>
                            Thông tin Môn học
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.subjects.update', $subject) }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Thông tin cơ bản -->
                                <div class="col-md-6">
                                    <h6 class="text-info mb-3">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Thông tin Cơ bản
                                    </h6>

                                    <div class="mb-3">
                                        <label for="subject_code" class="form-label">Mã môn học</label>
                                        <input type="text" class="form-control @error('subject_code') is-invalid @enderror"
                                               id="subject_code" name="subject_code" value="{{ old('subject_code', $subject->subject_code) }}" required>
                                        @error('subject_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="name" class="form-label">Tên môn học</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                               id="name" name="name" value="{{ old('name', $subject->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="credits" class="form-label">Số tín chỉ</label>
                                        <input type="number" class="form-control @error('credits') is-invalid @enderror"
                                               id="credits" name="credits" value="{{ old('credits', $subject->credits) }}" min="1" max="10" required>
                                        @error('credits')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Thông tin bổ sung -->
                                <div class="col-md-6">
                                    <h6 class="text-info mb-3">
                                        <i class="bi bi-gear me-1"></i>
                                        Thông tin Bổ sung
                                    </h6>

                                    <div class="mb-3">
                                        <label for="semester" class="form-label">Kỳ học</label>
                                        <select class="form-select @error('semester') is-invalid @enderror" id="semester" name="semester">
                                            <option value="">Chọn kỳ học</option>
                                            <option value="HK1" {{ old('semester', $subject->semester) === 'HK1' ? 'selected' : '' }}>Học kỳ 1</option>
                                            <option value="HK2" {{ old('semester', $subject->semester) === 'HK2' ? 'selected' : '' }}>Học kỳ 2</option>
                                            <option value="HK3" {{ old('semester', $subject->semester) === 'HK3' ? 'selected' : '' }}>Học kỳ 3</option>
                                        </select>
                                        @error('semester')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="department" class="form-label">Khoa/Bộ môn</label>
                                        <input type="text" class="form-control @error('department') is-invalid @enderror"
                                               id="department" name="department" value="{{ old('department', $subject->department) }}">
                                        @error('department')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <h6 class="text-info mb-3">
                                        <i class="bi bi-file-text me-1"></i>
                                        Mô tả môn học
                                    </h6>

                                    <div class="mb-3">
                                        <textarea class="form-control @error('description') is-invalid @enderror"
                                                  id="description" name="description" rows="4"
                                                  placeholder="Nhập mô tả chi tiết về môn học...">{{ old('description', $subject->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-1"></i>
                                    Hủy
                                </a>
                                <button type="submit" class="btn btn-info">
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
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Thông tin bổ sung
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>ID:</strong> {{ $subject->id }}
                        </div>
                        <div class="mb-3">
                            <strong>Ngày tạo:</strong> {{ $subject->created_at->format('d/m/Y H:i') }}
                        </div>
                        <div class="mb-3">
                            <strong>Lần cập nhật cuối:</strong> {{ $subject->updated_at->format('d/m/Y H:i') }}
                        </div>
                        <hr>
                        <div class="mb-3">
                            <strong>Số lớp học:</strong>
                            <span class="badge bg-primary">{{ $subject->classes->count() }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Tổng sinh viên:</strong>
                            <span class="badge bg-success">{{ $subject->classes->sum(function($class) { return $class->enrollments->count(); }) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Lớp học của môn này -->
                @if($subject->classes->count() > 0)
                    <div class="card shadow mt-3">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0">
                                <i class="bi bi-house-door me-2"></i>
                                Lớp học ({{ $subject->classes->count() }})
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                @foreach($subject->classes as $class)
                                    <div class="list-group-item px-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $class->class_name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $class->lecturer->full_name }}</small>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-info">{{ $class->enrollments->count() }} SV</span>
                                                <br>
                                                <small class="text-muted">{{ $class->academic_year }}</small>
                                            </div>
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


