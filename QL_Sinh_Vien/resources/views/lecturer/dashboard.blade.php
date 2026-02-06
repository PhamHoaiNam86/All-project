<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Giảng viên - Hệ thống Quản lý Sinh Viên</title>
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
                <a href="{{ route('lecturer.classes') }}" class="btn btn-outline-light btn-sm me-2">
🏠
                    Lớp học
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
                <h1 class="h3 mb-4">
📊
                    Dashboard Giảng viên
                </h1>
            </div>
        </div>

        <!-- Thông tin giảng viên -->
        <div class="row mb-4">
            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
👤
                            Thông tin cá nhân
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
👨‍🏫
                        </div>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Mã GV:</strong></td>
                                <td>{{ auth()->user()->lecturer->lecturer_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Họ tên:</strong></td>
                                <td>{{ auth()->user()->lecturer->full_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Khoa:</strong></td>
                                <td>{{ auth()->user()->lecturer->department ?? 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Học vị:</strong></td>
                                <td>{{ auth()->user()->lecturer->academic_degree ?? 'Chưa cập nhật' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Thống kê công tác -->
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Tổng lớp học
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_classes'] }}</div>
                                    </div>
                                    <div class="col-auto">
🏫
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Lớp đang dạy
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_classes'] }}</div>
                                    </div>
                                    <div class="col-auto">
🏢
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Tổng sinh viên
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_students'] }}</div>
                                    </div>
                                    <div class="col-auto">
👥
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Đã chấm điểm
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['graded_assignments'] }}</div>
                                    </div>
                                    <div class="col-auto">
✅
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu chức năng -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header">
                        <h5 class="mb-0">Chức năng chính</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <a href="{{ route('lecturer.classes') }}" class="btn btn-outline-primary w-100 p-3">
🏫
                                    <span>Danh sách lớp học</span>
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="#" class="btn btn-outline-success w-100 p-3" onclick="alert('Chọn lớp học để nhập điểm')">
✏️
                                    <span>Nhập điểm</span>
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="#" class="btn btn-outline-info w-100 p-3" onclick="alert('Chọn lớp học để xem báo cáo')">
📊
                                    <span>Báo cáo điểm</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lớp học gần đây -->
        @php
            $recentClasses = auth()->user()->lecturer->classes()
                ->with(['subject', 'enrollments'])
                ->latest()
                ->take(5)
                ->get();
        @endphp

        @if($recentClasses->count() > 0)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5 class="mb-0">Lớp học gần đây</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Mã lớp</th>
                                            <th>Tên lớp</th>
                                            <th>Môn học</th>
                                            <th>Sĩ số</th>
                                            <th>Trạng thái</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentClasses as $class)
                                            <tr>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $class->class_code }}</span>
                                                </td>
                                                <td>{{ $class->class_name }}</td>
                                                <td>{{ $class->subject ? $class->subject->name : 'N/A' }}</td>
                                                <td>{{ $class->enrollments->count() }}/{{ $class->max_students }}</td>
                                                <td>
                                                    @if($class->status === 'active')
                                                        <span class="badge bg-success">Đang dạy</span>
                                                    @elseif($class->status === 'cancelled')
                                                        <span class="badge bg-danger">Đã hủy</span>
                                                    @elseif($class->status === 'completed')
                                                        <span class="badge bg-info">Hoàn thành</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ $class->status }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('lecturer.class.detail', $class) }}" class="btn btn-sm btn-outline-primary me-1">
👁️
                                                    </a>
                                                    <a href="{{ route('lecturer.grades.enter', $class) }}" class="btn btn-sm btn-outline-success">
✏️
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
