<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Môn học đang học - Sinh viên</title>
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
📚
                        Môn học đang học
                    </h1>
                    <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">
⬅️
                        Quay lại
                    </a>
                </div>
            </div>
        </div>

        <!-- Danh sách môn học -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header">
                        <h5 class="mb-0">Danh sách môn học ({{ $enrollments->total() }} môn)</h5>
                    </div>
                    <div class="card-body">
                        @if($enrollments->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Môn học</th>
                                            <th>Lớp học</th>
                                            <th>Giảng viên</th>
                                            <th>Học kỳ</th>
                                            <th>Năm học</th>
                                            <th>Lịch học</th>
                                            <th>Phòng</th>
                                            <th>Điểm</th>
                                            <th>Trạng thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($enrollments as $enrollment)
                                            <tr>
                                                <td>
                                                    <div>
                                                        <strong>{{ $enrollment->schoolClass ? $enrollment->schoolClass->subject->name : 'N/A' }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $enrollment->schoolClass ? $enrollment->schoolClass->subject->subject_code : '' }}</small>
                                                    </div>
                                                </td>
                                                <td>{{ $enrollment->schoolClass ? $enrollment->schoolClass->class_name : 'N/A' }}</td>
                                                <td>{{ $enrollment->schoolClass ? $enrollment->schoolClass->lecturer->full_name : 'N/A' }}</td>
                                                <td>{{ $enrollment->schoolClass ? $enrollment->schoolClass->semester : 'N/A' }}</td>
                                                <td>{{ $enrollment->schoolClass ? $enrollment->schoolClass->academic_year : 'N/A' }}</td>
                                                <td>{{ $enrollment->schoolClass ? $enrollment->schoolClass->schedule : 'N/A' }}</td>
                                                <td>{{ $enrollment->schoolClass ? $enrollment->schoolClass->room : 'N/A' }}</td>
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

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-4">
                                {{ $enrollments->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
📚
                                <h4 class="text-muted mt-3">Chưa có môn học nào</h4>
                                <p class="text-muted">Bạn chưa đăng ký môn học nào trong hệ thống.</p>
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
