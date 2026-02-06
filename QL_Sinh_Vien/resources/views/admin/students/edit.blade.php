<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chỉnh sửa Sinh viên - Hệ thống Quản lý Sinh Viên</title>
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
                        <i class="bi bi-pencil-square me-2 text-primary"></i>
                        Chỉnh sửa Sinh viên
                    </h1>
                    <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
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

        <!-- Form chỉnh sửa sinh viên -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-person-fill me-2"></i>
                            Thông tin Sinh viên
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.students.update', $student) }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Thông tin tài khoản -->
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">
                                        <i class="bi bi-person-circle me-1"></i>
                                        Thông tin Tài khoản
                                    </h6>

                                    <div class="mb-3">
                                        <label for="name" class="form-label">Tên đăng nhập</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                               id="name" name="name" value="{{ old('name', $student->user->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                               id="email" name="email" value="{{ old('email', $student->user->email) }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Thông tin cá nhân -->
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">
                                        <i class="bi bi-person-lines-fill me-1"></i>
                                        Thông tin Cá nhân
                                    </h6>

                                    <div class="mb-3">
                                        <label for="student_code" class="form-label">Mã sinh viên</label>
                                        <input type="text" class="form-control @error('student_code') is-invalid @enderror"
                                               id="student_code" name="student_code" value="{{ old('student_code', $student->student_code) }}" required>
                                        @error('student_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="full_name" class="form-label">Họ và tên</label>
                                        <input type="text" class="form-control @error('full_name') is-invalid @enderror"
                                               id="full_name" name="full_name" value="{{ old('full_name', $student->full_name) }}" required>
                                        @error('full_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="gender" class="form-label">Giới tính</label>
                                        <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                                            <option value="">Chọn giới tính</option>
                                            <option value="male" {{ old('gender', $student->gender) === 'male' ? 'selected' : '' }}>Nam</option>
                                            <option value="female" {{ old('gender', $student->gender) === 'female' ? 'selected' : '' }}>Nữ</option>
                                            <option value="other" {{ old('gender', $student->gender) === 'other' ? 'selected' : '' }}>Khác</option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Thông tin học tập -->
                                <div class="col-md-6">
                                    <h6 class="text-success mb-3">
                                        <i class="bi bi-mortarboard-fill me-1"></i>
                                        Thông tin Học tập
                                    </h6>

                                    <div class="mb-3">
                                        <label for="class" class="form-label">Lớp</label>
                                        <input type="text" class="form-control @error('class') is-invalid @enderror"
                                               id="class" name="class" value="{{ old('class', $student->class) }}">
                                        @error('class')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="major" class="form-label">Ngành học</label>
                                        <input type="text" class="form-control @error('major') is-invalid @enderror"
                                               id="major" name="major" value="{{ old('major', $student->major) }}">
                                        @error('major')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="enrollment_year" class="form-label">Năm nhập học</label>
                                        <input type="number" class="form-control @error('enrollment_year') is-invalid @enderror"
                                               id="enrollment_year" name="enrollment_year" value="{{ old('enrollment_year', $student->enrollment_year) }}"
                                               min="2000" max="{{ date('Y') + 1 }}">
                                        @error('enrollment_year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="status" class="form-label">Trạng thái</label>
                                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                            <option value="active" {{ old('status', $student->status) === 'active' ? 'selected' : '' }}>Đang học</option>
                                            <option value="inactive" {{ old('status', $student->status) === 'inactive' ? 'selected' : '' }}>Tạm nghỉ</option>
                                            <option value="graduated" {{ old('status', $student->status) === 'graduated' ? 'selected' : '' }}>Đã tốt nghiệp</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Thông tin liên hệ -->
                                <div class="col-md-6">
                                    <h6 class="text-info mb-3">
                                        <i class="bi bi-telephone-fill me-1"></i>
                                        Thông tin Liên hệ
                                    </h6>

                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Số điện thoại</label>
                                        <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                               id="phone" name="phone" value="{{ old('phone', $student->phone) }}">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="date_of_birth" class="form-label">Ngày sinh</label>
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror"
                                               id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}">
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" class="form-label">Địa chỉ</label>
                                        <textarea class="form-control @error('address') is-invalid @enderror"
                                                  id="address" name="address" rows="3">{{ old('address', $student->address) }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-1"></i>
                                    Hủy
                                </a>
                                <button type="submit" class="btn btn-primary">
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
                            <strong>ID:</strong> {{ $student->id }}
                        </div>
                        <div class="mb-3">
                            <strong>Ngày tạo:</strong> {{ $student->created_at->format('d/m/Y H:i') }}
                        </div>
                        <div class="mb-3">
                            <strong>Lần cập nhật cuối:</strong> {{ $student->updated_at->format('d/m/Y H:i') }}
                        </div>
                        <hr>
                        <div class="mb-3">
                            <strong>Số lớp đã đăng ký:</strong>
                            <span class="badge bg-primary">{{ $student->enrollments->count() }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Số môn đã hoàn thành:</strong>
                            <span class="badge bg-success">{{ $student->enrollments->where('status', 'completed')->count() }}</span>
                        </div>
                    </div>
                </div>

                <!-- Lớp đã đăng ký -->
                @if($student->enrollments->count() > 0)
                    <div class="card shadow mt-3">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0">
                                <i class="bi bi-book me-2"></i>
                                Lớp đã đăng ký
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                @foreach($student->enrollments as $enrollment)
                                    <div class="list-group-item px-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                @if($enrollment->schoolClass)
                                                    <strong>{{ $enrollment->schoolClass->class_name }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $enrollment->schoolClass->subject->name }}</small>
                                                @else
                                                    <strong class="text-muted">Lớp học không tồn tại</strong>
                                                    <br>
                                                    <small class="text-muted">Class ID: {{ $enrollment->class_id }}</small>
                                                @endif
                                            </div>
                                            <span class="badge bg-{{ $enrollment->status === 'enrolled' ? 'primary' : 'success' }}">
                                                {{ $enrollment->status === 'enrolled' ? 'Đang học' : 'Hoàn thành' }}
                                            </span>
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
