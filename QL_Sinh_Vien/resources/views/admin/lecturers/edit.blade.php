<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chỉnh sửa Giảng viên - Hệ thống Quản lý Sinh Viên</title>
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
                        <i class="bi bi-pencil-square me-2 text-success"></i>
                        Chỉnh sửa Giảng viên
                    </h1>
                    <a href="{{ route('admin.lecturers.index') }}" class="btn btn-secondary">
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

        <!-- Form chỉnh sửa giảng viên -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-person-fill me-2"></i>
                            Thông tin Giảng viên
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.lecturers.update', $lecturer) }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Thông tin tài khoản -->
                                <div class="col-md-6">
                                    <h6 class="text-success mb-3">
                                        <i class="bi bi-person-circle me-1"></i>
                                        Thông tin Tài khoản
                                    </h6>

                                    <div class="mb-3">
                                        <label for="name" class="form-label">Tên đăng nhập</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                               id="name" name="name" value="{{ old('name', $lecturer->user->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                               id="email" name="email" value="{{ old('email', $lecturer->user->email) }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Thông tin cá nhân -->
                                <div class="col-md-6">
                                    <h6 class="text-success mb-3">
                                        <i class="bi bi-person-lines-fill me-1"></i>
                                        Thông tin Cá nhân
                                    </h6>

                                    <div class="mb-3">
                                        <label for="lecturer_code" class="form-label">Mã giảng viên</label>
                                        <input type="text" class="form-control @error('lecturer_code') is-invalid @enderror"
                                               id="lecturer_code" name="lecturer_code" value="{{ old('lecturer_code', $lecturer->lecturer_code) }}" required>
                                        @error('lecturer_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="full_name" class="form-label">Họ và tên</label>
                                        <input type="text" class="form-control @error('full_name') is-invalid @enderror"
                                               id="full_name" name="full_name" value="{{ old('full_name', $lecturer->full_name) }}" required>
                                        @error('full_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="gender" class="form-label">Giới tính</label>
                                        <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                                            <option value="">Chọn giới tính</option>
                                            <option value="male" {{ old('gender', $lecturer->gender) === 'male' ? 'selected' : '' }}>Nam</option>
                                            <option value="female" {{ old('gender', $lecturer->gender) === 'female' ? 'selected' : '' }}>Nữ</option>
                                            <option value="other" {{ old('gender', $lecturer->gender) === 'other' ? 'selected' : '' }}>Khác</option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Thông tin công tác -->
                                <div class="col-md-6">
                                    <h6 class="text-info mb-3">
                                        <i class="bi bi-building me-1"></i>
                                        Thông tin Công tác
                                    </h6>

                                    <div class="mb-3">
                                        <label for="department" class="form-label">Khoa/Bộ môn</label>
                                        <input type="text" class="form-control @error('department') is-invalid @enderror"
                                               id="department" name="department" value="{{ old('department', $lecturer->department) }}">
                                        @error('department')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="academic_degree" class="form-label">Học vị</label>
                                        <select class="form-select @error('academic_degree') is-invalid @enderror" id="academic_degree" name="academic_degree">
                                            <option value="">Chọn học vị</option>
                                            <option value="Cử nhân" {{ old('academic_degree', $lecturer->academic_degree) === 'Cử nhân' ? 'selected' : '' }}>Cử nhân</option>
                                            <option value="Thạc sĩ" {{ old('academic_degree', $lecturer->academic_degree) === 'Thạc sĩ' ? 'selected' : '' }}>Thạc sĩ</option>
                                            <option value="Tiến sĩ" {{ old('academic_degree', $lecturer->academic_degree) === 'Tiến sĩ' ? 'selected' : '' }}>Tiến sĩ</option>
                                            <option value="Phó giáo sư" {{ old('academic_degree', $lecturer->academic_degree) === 'Phó giáo sư' ? 'selected' : '' }}>Phó giáo sư</option>
                                            <option value="Giáo sư" {{ old('academic_degree', $lecturer->academic_degree) === 'Giáo sư' ? 'selected' : '' }}>Giáo sư</option>
                                        </select>
                                        @error('academic_degree')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Thông tin liên hệ -->
                                <div class="col-md-6">
                                    <h6 class="text-warning mb-3">
                                        <i class="bi bi-telephone-fill me-1"></i>
                                        Thông tin Liên hệ
                                    </h6>

                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Số điện thoại</label>
                                        <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                               id="phone" name="phone" value="{{ old('phone', $lecturer->phone) }}">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" class="form-label">Địa chỉ</label>
                                        <textarea class="form-control @error('address') is-invalid @enderror"
                                                  id="address" name="address" rows="3">{{ old('address', $lecturer->address) }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.lecturers.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-1"></i>
                                    Hủy
                                </a>
                                <button type="submit" class="btn btn-success">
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
                            <strong>ID:</strong> {{ $lecturer->id }}
                        </div>
                        <div class="mb-3">
                            <strong>Ngày tạo:</strong> {{ $lecturer->created_at->format('d/m/Y H:i') }}
                        </div>
                        <div class="mb-3">
                            <strong>Lần cập nhật cuối:</strong> {{ $lecturer->updated_at->format('d/m/Y H:i') }}
                        </div>
                        <hr>
                        <div class="mb-3">
                            <strong>Số lớp đang giảng dạy:</strong>
                            <span class="badge bg-success">{{ $lecturer->classes->count() }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Số sinh viên đang hướng dẫn:</strong>
                            <span class="badge bg-primary">{{ $lecturer->classes->sum(function($class) { return $class->enrollments->count(); }) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Lớp đang giảng dạy -->
                @if($lecturer->classes->count() > 0)
                    <div class="card shadow mt-3">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0">
                                <i class="bi bi-book me-2"></i>
                                Lớp đang giảng dạy
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                @foreach($lecturer->classes as $class)
                                    <div class="list-group-item px-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $class->class_name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $class->subject ? $class->subject->name : 'Môn học không tồn tại' }}</small>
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
