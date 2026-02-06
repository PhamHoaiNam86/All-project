<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Sinh viên - Hệ thống Quản lý Sinh Viên</title>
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
                <a href="{{ route('student.profile') }}" class="btn btn-outline-light btn-sm me-2">
👨‍🎓
                    Hồ sơ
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
                    Dashboard Sinh viên
                </h1>
            </div>
        </div>

        <!-- Thông tin sinh viên -->
        <div class="row mb-4">
            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-person-circle me-2"></i>
                            Thông tin cá nhân
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle-fill text-primary" style="font-size: 4rem;"></i>
                        </div>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Mã SV:</strong></td>
                                <td>{{ auth()->user()->student->student_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Họ tên:</strong></td>
                                <td>{{ auth()->user()->student->full_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Lớp:</strong></td>
                                <td>{{ auth()->user()->student->class ?? 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Ngành:</strong></td>
                                <td>{{ auth()->user()->student->major ?? 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Năm học:</strong></td>
                                <td>{{ auth()->user()->student->enrollment_year ?? 'Chưa cập nhật' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Thống kê học tập -->
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Tổng môn học
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_enrollments'] }}</div>
                                    </div>
                                    <div class="col-auto">
📚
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
                                            Đã hoàn thành
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['completed_subjects'] }}</div>
                                    </div>
                                    <div class="col-auto">
✅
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
                                            Điểm trung bình
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            {{ $stats['average_score'] ? number_format($stats['average_score'], 1) : 'N/A' }}
                                        </div>
                                    </div>
                                    <div class="col-auto">
📈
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
                                            GPA
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            {{ isset($stats['gpa']) ? number_format($stats['gpa'], 2) : 'N/A' }}
                                        </div>
                                    </div>
                                    <div class="col-auto">
🏆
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
                            <div class="col-md-3">
                                <a href="{{ route('student.profile') }}" class="btn btn-outline-primary w-100 p-3">
👨‍🎓
                                    <span>Thông tin cá nhân</span>
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('student.enrollments') }}" class="btn btn-outline-success w-100 p-3">
📚
                                    <span>Môn học đang học</span>
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('student.grades') }}" class="btn btn-outline-info w-100 p-3">
📊
                                    <span>Tra cứu điểm</span>
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="#" class="btn btn-outline-warning w-100 p-3" onclick="alert('Tính năng đang phát triển')">
📅
                                    <span>Lịch học</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Môn học gần đây -->
        @php
            $recentEnrollments = auth()->user()->student->enrollments()
                ->with(['schoolClass.subject', 'grades'])
                ->latest()
                ->take(5)
                ->get();
        @endphp

        @if($recentEnrollments->count() > 0)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5 class="mb-0">Môn học gần đây</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Môn học</th>
                                            <th>Lớp</th>
                                            <th>Giảng viên</th>
                                            <th>Điểm</th>
                                            <th>Trạng thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentEnrollments as $enrollment)
                                            <tr>
                                                <td>{{ $enrollment->schoolClass ? $enrollment->schoolClass->subject->name : 'N/A' }}</td>
                                                <td>{{ $enrollment->schoolClass ? $enrollment->schoolClass->class_name : 'N/A' }}</td>
                                                <td>{{ $enrollment->schoolClass ? $enrollment->schoolClass->lecturer->full_name : 'N/A' }}</td>
                                                <td>
                                                    @php
                                                        $grade = $enrollment->grades->first();
                                                    @endphp
                                                    @if($grade && $grade->total_score)
                                                        <span class="badge bg-info">{{ number_format($grade->total_score, 1) }}</span>
                                                    @else
                                                        <span class="text-muted">Chưa có</span>
                                                    @endif
                                                </td>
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
