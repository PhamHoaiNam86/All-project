<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chi tiết Môn học - Hệ thống Quản lý Sinh Viên</title>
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
                        <i class="bi bi-book-fill me-2 text-info"></i>
                        Chi tiết Môn học
                    </h1>
                    <div>
                        <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-warning me-2">
                            <i class="bi bi-pencil me-1"></i>
                            Chỉnh sửa
                        </a>
                        <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Quay lại danh sách
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Thông tin cơ bản -->
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Thông tin Cơ bản
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-book-fill text-info" style="font-size: 4rem;"></i>
                        </div>

                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Mã môn học:</strong></td>
                                <td>{{ $subject->subject_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tên môn học:</strong></td>
                                <td>{{ $subject->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Số tín chỉ:</strong></td>
                                <td>{{ $subject->credits }}</td>
                            </tr>
                            <tr>
                                <td><strong>Trạng thái:</strong></td>
                                <td>
                                    @if($subject->status === 'active')
                                        <span class="badge bg-success">Đang hoạt động</span>
                                    @else
                                        <span class="badge bg-danger">Không hoạt động</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Thống kê -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-bar-chart me-2"></i>
                            Thống kê
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="p-2 bg-primary bg-opacity-10 rounded">
                                    <div class="h4 text-primary mb-0">{{ $subject->classes->count() }}</div>
                                    <small class="text-muted">Số lớp học</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-success bg-opacity-10 rounded">
                                    <div class="h4 text-success mb-0">{{ $subject->classes->sum(function($class) { return $class->enrollments->count(); }) }}</div>
                                    <small class="text-muted">Tổng sinh viên</small>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Học kỳ:</strong></td>
                                    <td>{{ $subject->semester ?? 'Chưa cập nhật' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Khoa:</strong></td>
                                    <td>{{ $subject->department ?? 'Chưa cập nhật' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Ngày tạo:</strong></td>
                                    <td>{{ $subject->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thông tin chi tiết -->
            <div class="col-lg-8">
                <!-- Mô tả -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-file-text me-2"></i>
                            Mô tả Môn học
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($subject->description)
                            <p class="mb-0">{{ $subject->description }}</p>
                        @else
                            <p class="text-muted mb-0">Chưa có mô tả cho môn học này.</p>
                        @endif
                    </div>
                </div>

                <!-- Danh sách lớp học -->
                @if($subject->classes->count() > 0)
                    <div class="card shadow">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-house-door me-2"></i>
                                Lớp học ({{ $subject->classes->count() }})
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Mã lớp</th>
                                            <th>Tên lớp</th>
                                            <th>Giảng viên</th>
                                            <th>Học kỳ</th>
                                            <th>Năm học</th>
                                            <th>Số SV</th>
                                            <th>Trạng thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($subject->classes as $class)
                                            <tr>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $class->class_code }}</span>
                                                </td>
                                                <td>{{ $class->class_name }}</td>
                                                <td>{{ $class->lecturer->full_name }}</td>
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
                            <i class="bi bi-house-door text-muted" style="font-size: 3rem;"></i>
                            <h5 class="text-muted mt-3">Chưa có lớp học nào</h5>
                            <p class="text-muted">Môn học này chưa được mở lớp nào.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


