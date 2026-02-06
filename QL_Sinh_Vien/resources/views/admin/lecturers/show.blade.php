<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chi tiết Giảng viên - Hệ thống Quản lý Sinh Viên</title>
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
                        <i class="bi bi-person-fill me-2 text-success"></i>
                        Chi tiết Giảng viên
                    </h1>
                    <div>
                        <a href="{{ route('admin.lecturers.edit', $lecturer) }}" class="btn btn-warning me-2">
                            <i class="bi bi-pencil me-1"></i>
                            Chỉnh sửa
                        </a>
                        <a href="{{ route('admin.lecturers.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Quay lại danh sách
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Thông tin cá nhân -->
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-person-circle me-2"></i>
                            Thông tin Cá nhân
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle-fill text-success" style="font-size: 4rem;"></i>
                        </div>

                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Mã GV:</strong></td>
                                <td>{{ $lecturer->lecturer_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Họ tên:</strong></td>
                                <td>{{ $lecturer->full_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Giới tính:</strong></td>
                                <td>
                                    @if($lecturer->gender === 'male')
                                        <span class="badge bg-primary">Nam</span>
                                    @elseif($lecturer->gender === 'female')
                                        <span class="badge bg-danger">Nữ</span>
                                    @else
                                        <span class="badge bg-secondary">Khác</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Trạng thái:</strong></td>
                                <td>
                                    @if($lecturer->status === 'active')
                                        <span class="badge bg-success">Đang giảng dạy</span>
                                    @elseif($lecturer->status === 'inactive')
                                        <span class="badge bg-warning">Tạm nghỉ</span>
                                    @elseif($lecturer->status === 'retired')
                                        <span class="badge bg-info">Đã nghỉ hưu</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $lecturer->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Thông tin tài khoản -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-shield-lock me-2"></i>
                            Thông tin Tài khoản
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Tên đăng nhập:</strong></td>
                                <td>{{ $lecturer->user->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>{{ $lecturer->user->email }}</td>
                            </tr>
                            <tr>
                                <td><strong>Vai trò:</strong></td>
                                <td><span class="badge bg-success">Giảng viên</span></td>
                            </tr>
                            <tr>
                                <td><strong>Ngày tạo:</strong></td>
                                <td>{{ $lecturer->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Thông tin công tác và lớp học -->
            <div class="col-lg-8">
                <!-- Thông tin công tác -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-building me-2"></i>
                            Thông tin Công tác
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Khoa/Bộ môn:</strong></td>
                                        <td>{{ $lecturer->department ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Học vị:</strong></td>
                                        <td>{{ $lecturer->academic_degree ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="p-2 bg-success bg-opacity-10 rounded">
                                            <div class="h4 text-success mb-0">{{ $lecturer->classes->count() }}</div>
                                            <small class="text-muted">Lớp đang giảng dạy</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-2 bg-info bg-opacity-10 rounded">
                                            <div class="h4 text-info mb-0">{{ $lecturer->classes->sum(function($class) { return $class->enrollments->count(); }) }}</div>
                                            <small class="text-muted">Tổng sinh viên</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Thông tin liên hệ -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-telephone-fill me-2"></i>
                            Thông tin Liên hệ
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Số điện thoại:</strong></td>
                                        <td>{{ $lecturer->phone_number ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td>{{ $lecturer->user->email }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <strong>Địa chỉ:</strong><br>
                                {{ $lecturer->address ?? 'Chưa cập nhật' }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Danh sách lớp đang giảng dạy -->
                @if($lecturer->classes->count() > 0)
                    <div class="card shadow">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-book me-2"></i>
                                Lớp đang giảng dạy ({{ $lecturer->classes->count() }})
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Mã lớp</th>
                                            <th>Tên lớp</th>
                                            <th>Môn học</th>
                                            <th>Học kỳ</th>
                                            <th>Năm học</th>
                                            <th>Số SV</th>
                                            <th>Trạng thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($lecturer->classes as $class)
                                            <tr>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $class->class_code }}</span>
                                                </td>
                                                <td>{{ $class->class_name }}</td>
                                                <td>{{ $class->subject ? $class->subject->name : 'Môn học không tồn tại' }}</td>
                                                <td>{{ $class->semester }}</td>
                                                <td>{{ $class->academic_year }}</td>
                                                <td>{{ $class->enrollments->count() }}</td>
                                                <td>
                                                    @if($class->status === 'active')
                                                        <span class="badge bg-success">Đang hoạt động</span>
                                                    @elseif($class->status === 'cancelled')
                                                        <span class="badge bg-danger">Đã hủy</span>
                                                    @elseif($class->status === 'completed')
                                                        <span class="badge bg-info">Hoàn thành</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ $class->status }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                            <h5 class="text-muted mt-3">Chưa giảng dạy lớp học nào</h5>
                            <p class="text-muted">Giảng viên này chưa được phân công giảng dạy lớp học nào.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


