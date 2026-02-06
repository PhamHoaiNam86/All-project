<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tra cứu điểm - Sinh viên</title>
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
                <a href="{{ route('student.dashboard') }}" class="btn btn-outline-light btn-sm me-2">
🏠
                    Dashboard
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0">
📈
                        Tra cứu điểm số
                    </h1>
                    <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">
⬅️
                        Quay lại
                    </a>
                </div>
            </div>
        </div>

        <!-- Thống kê điểm -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Tổng môn học
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_subjects'] }}</div>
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
📊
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
                                    {{ $stats['gpa'] ? number_format($stats['gpa'], 2) : 'N/A' }}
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

        <!-- Danh sách điểm -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header">
                        <h5 class="mb-0">Bảng điểm chi tiết</h5>
                    </div>
                    <div class="card-body">
                        @if($grades->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Môn học</th>
                                            <th>Lớp học</th>
                                            <th>Giảng viên</th>
                                            <th>Điểm giữa kỳ</th>
                                            <th>Điểm cuối kỳ</th>
                                            <th>Điểm tổng</th>
                                            <th>Điểm chữ</th>
                                            <th>Trạng thái</th>
                                            <th>Chi tiết</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($grades as $grade)
                                            <tr>
                                                <td>
                                                    <div>
                                                        <strong>{{ $grade->enrollment->schoolClass ? $grade->enrollment->schoolClass->subject->name : 'N/A' }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $grade->enrollment->schoolClass ? $grade->enrollment->schoolClass->subject->subject_code : '' }}</small>
                                                    </div>
                                                </td>
                                                <td>{{ $grade->enrollment->schoolClass ? $grade->enrollment->schoolClass->class_name : 'N/A' }}</td>
                                                <td>{{ $grade->enrollment->schoolClass ? $grade->enrollment->schoolClass->lecturer->full_name : 'N/A' }}</td>
                                                <td>{{ $grade->midterm_score ? number_format($grade->midterm_score, 1) : '-' }}</td>
                                                <td>{{ $grade->final_score ? number_format($grade->final_score, 1) : '-' }}</td>
                                                <td>
                                                    @if($grade->total_score)
                                                        <span class="badge bg-info">{{ number_format($grade->total_score, 1) }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($grade->grade_letter)
                                                        <span class="badge
                                                            @if(in_array($grade->grade_letter, ['A+', 'A'])) bg-success
                                                            @elseif($grade->grade_letter === 'B+') bg-primary
                                                            @elseif($grade->grade_letter === 'B') bg-info
                                                            @elseif($grade->grade_letter === 'C+') bg-warning
                                                            @elseif(in_array($grade->grade_letter, ['C', 'D'])) bg-secondary
                                                            @else bg-danger
                                                            @endif">
                                                            {{ $grade->grade_letter }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($grade->status === 'completed')
                                                        <span class="badge bg-success">Hoàn thành</span>
                                                    @elseif($grade->status === 'in_progress')
                                                        <span class="badge bg-warning">Đang xử lý</span>
                                                    @elseif($grade->status === 'failed')
                                                        <span class="badge bg-danger">Không đạt</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ $grade->status }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('student.grade.detail', $grade) }}" class="btn btn-sm btn-outline-primary">
👁️
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
📊
                                <h4 class="text-muted mt-3">Chưa có điểm số nào</h4>
                                <p class="text-muted">Bạn chưa có điểm số cho môn học nào.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
