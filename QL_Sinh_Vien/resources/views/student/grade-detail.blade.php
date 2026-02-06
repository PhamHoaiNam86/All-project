<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chi tiết điểm môn học - Sinh viên</title>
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
                <a href="{{ route('student.grades') }}" class="btn btn-outline-light btn-sm me-2">
⬅️
                    Quay lại bảng điểm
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
📄
                        Chi tiết điểm môn học
                    </h1>
                    <a href="{{ route('student.grades') }}" class="btn btn-secondary">
    ⬅️
                        Quay lại
                    </a>
                </div>
            </div>
        </div>

        <!-- Thông tin môn học -->
        <div class="row mb-4">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
📚
                            Thông tin môn học
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Môn học:</strong></td>
                                        <td>{{ $grade->enrollment->schoolClass ? $grade->enrollment->schoolClass->subject->name : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Mã môn:</strong></td>
                                        <td>{{ $grade->enrollment->schoolClass ? $grade->enrollment->schoolClass->subject->subject_code : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Số tín chỉ:</strong></td>
                                        <td>{{ $grade->enrollment->schoolClass ? $grade->enrollment->schoolClass->subject->credits : 'N/A' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Lớp học:</strong></td>
                                        <td>{{ $grade->enrollment->schoolClass ? $grade->enrollment->schoolClass->class_name : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Giảng viên:</strong></td>
                                        <td>{{ $grade->enrollment->schoolClass ? $grade->enrollment->schoolClass->lecturer->full_name : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Học kỳ:</strong></td>
                                        <td>{{ $grade->enrollment->schoolClass ? $grade->enrollment->schoolClass->semester : 'N/A' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trạng thái điểm -->
            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
🏆
                            Kết quả
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <h2 class="display-4 text-primary">{{ $grade->total_score ? number_format($grade->total_score, 1) : 'N/A' }}</h2>
                            <p class="text-muted">Điểm tổng kết</p>
                        </div>

                        @if($grade->grade_letter)
                            <div class="mb-3">
                                <span class="badge fs-4 px-4 py-2
                                    @if(in_array($grade->grade_letter, ['A+', 'A'])) bg-success
                                    @elseif($grade->grade_letter === 'B+') bg-primary
                                    @elseif($grade->grade_letter === 'B') bg-info
                                    @elseif($grade->grade_letter === 'C+') bg-warning
                                    @elseif(in_array($grade->grade_letter, ['C', 'D'])) bg-secondary
                                    @else bg-danger
                                    @endif">
                                    {{ $grade->grade_letter }}
                                </span>
                                <p class="text-muted mt-2">Điểm chữ</p>
                            </div>
                        @endif

                        <div class="mb-3">
                            @if($grade->status === 'completed')
                                <span class="badge bg-success fs-6">✓ Đã hoàn thành</span>
                            @elseif($grade->status === 'in_progress')
                                <span class="badge bg-warning fs-6">⏳ Đang xử lý</span>
                            @elseif($grade->status === 'failed')
                                <span class="badge bg-danger fs-6">✗ Không đạt</span>
                            @else
                                <span class="badge bg-secondary fs-6">{{ $grade->status }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chi tiết điểm số -->
        <div class="row">
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
📊
                            Chi tiết điểm số
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <h3 class="text-primary">{{ $grade->midterm_score ? number_format($grade->midterm_score, 1) : 'N/A' }}</h3>
                                    <p class="text-muted mb-0">Giữa kỳ</p>
                                    <small class="text-muted">40% trọng số</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <h3 class="text-success">{{ $grade->final_score ? number_format($grade->final_score, 1) : 'N/A' }}</h3>
                                    <p class="text-muted mb-0">Cuối kỳ</p>
                                    <small class="text-muted">60% trọng số</small>
                                </div>
                            </div>
                        </div>

                        @if($grade->midterm_score && $grade->final_score)
                            <div class="mt-3">
                                <p class="text-center">
                                    <strong>Công thức tính điểm:</strong><br>
                                    <code>({{ number_format($grade->midterm_score, 1) }} × 0.4) + ({{ number_format($grade->final_score, 1) }} × 0.6) = {{ number_format($grade->total_score, 1) }}</code>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
ℹ️
                            Thông tin bổ sung
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Ngày cập nhật:</strong></td>
                                <td>{{ $grade->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Người nhập điểm:</strong></td>
                                <td>{{ $grade->gradedBy ? $grade->gradedBy->full_name : 'N/A' }}</td>
                            </tr>
                            @if($grade->notes)
                                <tr>
                                    <td><strong>Ghi chú:</strong></td>
                                    <td>{{ $grade->notes }}</td>
                                </tr>
                            @endif
                        </table>

                        @if(!$grade->notes)
                            <div class="text-center text-muted">
                                <em>Không có ghi chú thêm</em>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Thông tin chuyển đổi điểm -->
                <div class="card shadow mt-3">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">
🔄
                            Bảng quy đổi điểm
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <small><strong>Điểm số → Điểm chữ</strong></small>
                                <ul class="list-unstyled small mt-2">
                                    <li>9.0 - 10.0: A+</li>
                                    <li>8.5 - 8.9: A</li>
                                    <li>8.0 - 8.4: B+</li>
                                    <li>7.0 - 7.9: B</li>
                                    <li>6.5 - 6.9: C+</li>
                                    <li>5.5 - 6.4: C</li>
                                    <li>4.0 - 5.4: D</li>
                                    <li>< 4.0: F</li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <small><strong>Điểm chữ → GPA</strong></small>
                                <ul class="list-unstyled small mt-2">
                                    <li>A+, A: 4.0</li>
                                    <li>B+: 3.5</li>
                                    <li>B: 3.0</li>
                                    <li>C+: 2.5</li>
                                    <li>C: 2.0</li>
                                    <li>D: 1.0</li>
                                    <li>F: 0.0</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
