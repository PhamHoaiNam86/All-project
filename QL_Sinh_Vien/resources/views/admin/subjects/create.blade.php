<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thêm Môn học mới - Hệ thống Quản lý Sinh Viên</title>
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
                        <i class="bi bi-plus-circle me-2 text-info"></i>
                        Thêm Môn học mới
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

        <!-- Form thêm môn học -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-book-fill me-2"></i>
                            Thông tin Môn học mới
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.subjects.store') }}">
                            @csrf

                            <div class="row">
                                <!-- Thông tin cơ bản -->
                                <div class="col-md-6">
                                    <h6 class="text-info mb-3">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Thông tin Cơ bản
                                    </h6>

                                    <div class="mb-3">
                                        <label for="subject_code" class="form-label">Mã môn học <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('subject_code') is-invalid @enderror"
                                               id="subject_code" name="subject_code" value="{{ old('subject_code') }}" required>
                                        @error('subject_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="name" class="form-label">Tên môn học <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                               id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="credits" class="form-label">Số tín chỉ <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('credits') is-invalid @enderror"
                                               id="credits" name="credits" value="{{ old('credits') }}" min="1" max="10" required>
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
                                            <option value="HK1" {{ old('semester') === 'HK1' ? 'selected' : '' }}>Học kỳ 1</option>
                                            <option value="HK2" {{ old('semester') === 'HK2' ? 'selected' : '' }}>Học kỳ 2</option>
                                            <option value="HK3" {{ old('semester') === 'HK3' ? 'selected' : '' }}>Học kỳ 3</option>
                                        </select>
                                        @error('semester')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="department" class="form-label">Khoa/Bộ môn</label>
                                        <input type="text" class="form-control @error('department') is-invalid @enderror"
                                               id="department" name="department" value="{{ old('department') }}">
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
                                                  placeholder="Nhập mô tả chi tiết về môn học...">{{ old('description') }}</textarea>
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
                                    Thêm môn học
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar hướng dẫn -->
            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Hướng dẫn
                        </h6>
                    </div>
                    <div class="card-body">
                        <h6 class="text-success">Thông tin bắt buộc:</h6>
                        <ul class="mb-3">
                            <li>Mã môn học</li>
                            <li>Tên môn học</li>
                            <li>Số tín chỉ (1-10)</li>
                        </ul>

                        <h6 class="text-success">Thông tin tùy chọn:</h6>
                        <ul class="mb-3">
                            <li>Kỳ học</li>
                            <li>Khoa/Bộ môn</li>
                            <li>Mô tả môn học</li>
                        </ul>

                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            <small>Mã môn học phải là duy nhất trong hệ thống.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
