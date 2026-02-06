<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chi tiết Lớp học - Hệ thống Quản lý Sinh Viên</title>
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
                        <i class="bi bi-house-door-fill me-2 text-warning"></i>
                        Chi tiết Lớp học
                    </h1>
                    <div>
                        <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-warning me-2">
                            <i class="bi bi-pencil me-1"></i>
                            Chỉnh sửa
                        </a>
                        <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Quay lại danh sách
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Thông tin lớp học -->
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Thông tin Lớp học
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-house-door-fill text-warning" style="font-size: 4rem;"></i>
                        </div>

                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Mã lớp:</strong></td>
                                <td>{{ $class->class_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tên lớp:</strong></td>
                                <td>{{ $class->class_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Môn học:</strong></td>
                                <td>{{ $class->subject ? $class->subject->name : 'Môn học không tồn tại' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Giảng viên:</strong></td>
                                <td>{{ $class->lecturer ? $class->lecturer->full_name : 'Giảng viên không tồn tại' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Trạng thái:</strong></td>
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
                                    <div class="h4 text-primary mb-0">{{ $class->enrollments->count() }}</div>
                                    <small class="text-muted">Số sinh viên</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-success bg-opacity-10 rounded">
                                    <div class="h4 text-success mb-0">{{ $class->max_students - $class->enrollments->count() }}</div>
                                    <small class="text-muted">Còn trống</small>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Học kỳ:</strong></td>
                                    <td>{{ $class->semester }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Năm học:</strong></td>
                                    <td>{{ $class->academic_year }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Phòng:</strong></td>
                                    <td>{{ $class->room ?? 'Chưa cập nhật' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Sức chứa:</strong></td>
                                    <td>{{ $class->max_students }} sinh viên</td>
                                </tr>
                                <tr>
                                    <td><strong>Ngày tạo:</strong></td>
                                    <td>{{ $class->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thông tin chi tiết -->
            <div class="col-lg-8">
                <!-- Lịch học -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-calendar-event me-2"></i>
                            Lịch học
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($class->schedule)
                            <p class="mb-0">{{ $class->schedule }}</p>
                        @else
                            <p class="text-muted mb-0">Chưa có lịch học cụ thể.</p>
                        @endif
                    </div>
                </div>

                <!-- Danh sách sinh viên -->
                @if($class->enrollments->count() > 0)
                    <div class="card shadow">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-people me-2"></i>
                                Danh sách Sinh viên ({{ $class->enrollments->count() }}/{{ $class->max_students }})
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Mã SV</th>
                                            <th>Họ tên</th>
                                            <th>Email</th>
                                            <th>Lớp</th>
                                            <th>Trạng thái</th>
                                            <th>Điểm</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($class->enrollments as $enrollment)
                                            <tr>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $enrollment->student->student_code }}</span>
                                                </td>
                                                <td>{{ $enrollment->student->full_name }}</td>
                                                <td>{{ $enrollment->student->user->email }}</td>
                                                <td>{{ $enrollment->student->class }}</td>
                                                <td>
                                                    @if($enrollment->status === 'enrolled')
                                                        <span class="badge bg-primary">Đang học</span>
                                                    @elseif($enrollment->status === 'completed')
                                                        <span class="badge bg-success">Hoàn thành</span>
                                                    @elseif($enrollment->status === 'withdrawn')
                                                        <span class="badge bg-warning">Đã rút</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ $enrollment->status }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @php
                                                        $grade = $enrollment->grades->first();
                                                    @endphp
                                                    @if($grade && $grade->total_score)
                                                        <span class="badge bg-info">{{ number_format($grade->total_score, 1) }}</span>
                                                    @else
                                                        <span class="text-muted">Chưa có điểm</span>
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
                            <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                            <h5 class="text-muted mt-3">Chưa có sinh viên nào</h5>
                            <p class="text-muted">Lớp học này chưa có sinh viên đăng ký.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


