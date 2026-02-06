<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chi tiết lớp học - Giảng viên</title>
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
                    Danh sách lớp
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
🏫
                        Chi tiết lớp học
                    </h1>
                    <a href="{{ route('lecturer.classes') }}" class="btn btn-secondary">
⬅️
                        Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>

        <!-- Thông tin lớp học -->
        <div class="row mb-4">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
ℹ️
                            Thông tin lớp học
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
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
                                        <td>{{ $class->subject ? $class->subject->name : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Mã môn:</strong></td>
                                        <td>{{ $class->subject ? $class->subject->subject_code : 'N/A' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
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
                                        <td><strong>Phòng học:</strong></td>
                                        <td>{{ $class->room ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Giảng viên:</strong></td>
                                        <td>{{ $class->lecturer->full_name }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thống kê -->
            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
📊
                            Thống kê
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <h4 class="text-primary mb-0">{{ $enrollments->count() }}</h4>
                                    <p class="text-muted mb-0">Sĩ số</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <h4 class="text-success mb-0">{{ $class->max_students - $enrollments->count() }}</h4>
                                    <p class="text-muted mb-0">Còn trống</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="text-center">
                                @if($class->status === 'active')
                                    <span class="badge bg-success fs-6">Đang giảng dạy</span>
                                @elseif($class->status === 'cancelled')
                                    <span class="badge bg-danger fs-6">Đã hủy</span>
                                @elseif($class->status === 'completed')
                                    <span class="badge bg-info fs-6">Hoàn thành</span>
                                @else
                                    <span class="badge bg-secondary fs-6">{{ $class->status }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Danh sách sinh viên -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
👥
                            Danh sách sinh viên ({{ $enrollments->count() }}/{{ $class->max_students }})
                        </h5>
                        <a href="{{ route('lecturer.grades.enter', $class) }}" class="btn btn-success btn-sm">
        ✏️
                            Nhập điểm
                        </a>
                    </div>
                    <div class="card-body">
                        @if($enrollments->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Mã SV</th>
                                            <th>Họ tên</th>
                                            <th>Email</th>
                                            <th>Lớp</th>
                                            <th>Điểm giữa kỳ</th>
                                            <th>Điểm cuối kỳ</th>
                                            <th>Điểm tổng</th>
                                            <th>Điểm chữ</th>
                                            <th>Trạng thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($enrollments as $enrollment)
                                            <tr>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $enrollment->student->student_code }}</span>
                                                </td>
                                                <td>{{ $enrollment->student->full_name }}</td>
                                                <td>{{ $enrollment->student->user->email }}</td>
                                                <td>{{ $enrollment->student->class }}</td>
                                                <td>
                                                    @php
                                                        $grade = $enrollment->grades->first();
                                                    @endphp
                                                    @if($grade && $grade->midterm_score !== null)
                                                        {{ number_format($grade->midterm_score, 1) }}
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($grade && $grade->final_score !== null)
                                                        {{ number_format($grade->final_score, 1) }}
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($grade && $grade->total_score)
                                                        <span class="badge bg-info">{{ number_format($grade->total_score, 1) }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($grade && $grade->grade_letter)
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
                                                    @if($grade && $grade->status === 'completed')
                                                        <span class="badge bg-success">Hoàn thành</span>
                                                    @elseif($grade && $grade->status === 'in_progress')
                                                        <span class="badge bg-warning">Đang xử lý</span>
                                                    @elseif($grade && $grade->status === 'failed')
                                                        <span class="badge bg-danger">Không đạt</span>
                                                    @else
                                                        <span class="badge bg-secondary">Chưa có điểm</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
👥
                                <h4 class="text-muted mt-3">Chưa có sinh viên nào</h4>
                                <p class="text-muted">Lớp học này chưa có sinh viên đăng ký.</p>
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
