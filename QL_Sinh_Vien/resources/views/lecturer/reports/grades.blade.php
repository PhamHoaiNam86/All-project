<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Báo cáo điểm - Giảng viên</title>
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
                <a href="{{ route('lecturer.class.detail', $class) }}" class="btn btn-outline-light btn-sm me-2">
👁️
                    Xem lớp
                </a>
                <a href="{{ route('lecturer.grades.enter', $class) }}" class="btn btn-outline-success btn-sm me-2">
✏️
                    Nhập điểm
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
📊
                        Báo cáo điểm: {{ $class->class_name }}
                    </h1>
                    <div>
                        <button onclick="window.print()" class="btn btn-secondary me-2">
🖨️
                            In báo cáo
                        </button>
                        <a href="{{ route('lecturer.classes') }}" class="btn btn-secondary">
⬅️
                            Quay lại
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thông tin lớp học -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
ℹ️
                            Thông tin lớp học
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <strong>Môn học:</strong><br>
                                {{ $class->subject ? $class->subject->name : 'N/A' }}
                            </div>
                            <div class="col-md-3">
                                <strong>Học kỳ:</strong><br>
                                {{ $class->semester }} - {{ $class->academic_year }}
                            </div>
                            <div class="col-md-3">
                                <strong>Sĩ số:</strong><br>
                                {{ $stats['total_students'] }}/{{ $class->max_students }}
                            </div>
                            <div class="col-md-3">
                                <strong>Đã chấm điểm:</strong><br>
                                {{ $stats['graded_students'] }}/{{ $stats['total_students'] }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thống kê điểm -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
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
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Đạt (A-D)
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ collect($stats['grade_distribution'])->whereIn('key', ['A+', 'A', 'B+', 'B', 'C+', 'C', 'D'])->sum('value') }}
                                </div>
                            </div>
                            <div class="col-auto">
✅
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
                                    Không đạt (F)
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $stats['grade_distribution']['F'] ?? 0 }}
                                </div>
                            </div>
                            <div class="col-auto">
❌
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
                                    Tỷ lệ hoàn thành
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $stats['total_students'] > 0 ? round(($stats['graded_students'] / $stats['total_students']) * 100, 1) : 0 }}%
                                </div>
                            </div>
                            <div class="col-auto">
📊
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Phân bố điểm -->
        @if($stats['grade_distribution']->isNotEmpty())
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
🥧
                                Phân bố điểm
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($stats['grade_distribution'] as $grade => $count)
                                    <div class="col-md-2 mb-3">
                                        <div class="text-center">
                                            <div class="h3 text-primary">{{ $count }}</div>
                                            <div class="badge fs-6
                                                @if(in_array($grade, ['A+', 'A'])) bg-success
                                                @elseif($grade === 'B+') bg-primary
                                                @elseif($grade === 'B') bg-info
                                                @elseif($grade === 'C+') bg-warning
                                                @elseif(in_array($grade, ['C', 'D'])) bg-secondary
                                                @else bg-danger
                                                @endif">
                                                {{ $grade }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Danh sách điểm chi tiết -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">
📋
                            Bảng điểm chi tiết
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($grades->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>STT</th>
                                            <th>Mã SV</th>
                                            <th>Họ tên</th>
                                            <th>Lớp</th>
                                            <th class="text-center">Điểm GK</th>
                                            <th class="text-center">Điểm CK</th>
                                            <th class="text-center">Điểm tổng</th>
                                            <th class="text-center">Điểm chữ</th>
                                            <th class="text-center">Trạng thái</th>
                                            <th>Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($grades as $index => $grade)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $grade->enrollment->student->student_code }}</span>
                                                </td>
                                                <td>{{ $grade->enrollment->student->full_name }}</td>
                                                <td>{{ $grade->enrollment->student->class }}</td>
                                                <td class="text-center">{{ $grade->midterm_score ? number_format($grade->midterm_score, 1) : '-' }}</td>
                                                <td class="text-center">{{ $grade->final_score ? number_format($grade->final_score, 1) : '-' }}</td>
                                                <td class="text-center">
                                                    @if($grade->total_score)
                                                        <span class="badge bg-info">{{ number_format($grade->total_score, 1) }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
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
                                                <td class="text-center">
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
                                                <td>{{ $grade->notes ?: '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
📊
                                <h4 class="text-muted mt-3">Chưa có điểm số nào</h4>
                                <p class="text-muted">Chưa có sinh viên nào được chấm điểm.</p>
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
