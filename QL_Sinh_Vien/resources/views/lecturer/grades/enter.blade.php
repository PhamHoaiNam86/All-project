<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nhập điểm - Giảng viên</title>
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
                <a href="{{ route('lecturer.classes') }}" class="btn btn-outline-light btn-sm me-2">
🏠
                    Danh sách lớp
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
✏️
                        Nhập điểm: {{ $class->class_name }}
                    </h1>
                    <div>
                        <a href="{{ route('lecturer.class.detail', $class) }}" class="btn btn-secondary me-2">
⬅️
                            Quay lại
                        </a>
                        <a href="{{ route('lecturer.reports.grades', $class) }}" class="btn btn-info">
📊
                            Báo cáo
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thông báo -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
✅
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
⚠️
                <strong>Có lỗi xảy ra:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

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
                                {{ $enrollments->count() }}/{{ $class->max_students }}
                            </div>
                            <div class="col-md-3">
                                <strong>Trạng thái:</strong><br>
                                @if($class->status === 'active')
                                    <span class="badge bg-success">Đang giảng dạy</span>
                                @elseif($class->status === 'completed')
                                    <span class="badge bg-info">Hoàn thành</span>
                                @else
                                    <span class="badge bg-secondary">{{ $class->status }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form nhập điểm -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
✏️
                            Nhập điểm sinh viên
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($enrollments->count() > 0)
                            <form method="POST" action="{{ route('lecturer.grades.store', $class) }}">
                                @csrf

                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>STT</th>
                                                <th>Mã SV</th>
                                                <th>Họ tên</th>
                                                <th>Lớp</th>
                                                <th class="text-center">Điểm giữa kỳ<br><small>(0-10)</small></th>
                                                <th class="text-center">Điểm cuối kỳ<br><small>(0-10)</small></th>
                                                <th class="text-center">Điểm tổng</th>
                                                <th class="text-center">Điểm chữ</th>
                                                <th>Ghi chú</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($enrollments as $index => $enrollment)
                                                @php
                                                    $grade = $enrollment->grades->first();
                                                @endphp
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>
                                                        <span class="badge bg-secondary">{{ $enrollment->student->student_code }}</span>
                                                    </td>
                                                    <td>{{ $enrollment->student->full_name }}</td>
                                                    <td>{{ $enrollment->student->class }}</td>
                                                    <td class="text-center">
                                                        <input type="number" class="form-control form-control-sm"
                                                               name="grades[{{ $index }}][midterm_score]"
                                                               value="{{ $grade ? $grade->midterm_score : '' }}"
                                                               min="0" max="10" step="0.1"
                                                               placeholder="0.0">
                                                        <input type="hidden" name="grades[{{ $index }}][enrollment_id]" value="{{ $enrollment->id }}">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="number" class="form-control form-control-sm"
                                                               name="grades[{{ $index }}][final_score]"
                                                               value="{{ $grade ? $grade->final_score : '' }}"
                                                               min="0" max="10" step="0.1"
                                                               placeholder="0.0">
                                                    </td>
                                                    <td class="text-center">
                                                        @if($grade && $grade->total_score)
                                                            <span class="badge bg-info">{{ number_format($grade->total_score, 1) }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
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
                                                        <textarea class="form-control form-control-sm" rows="1"
                                                                  name="grades[{{ $index }}][notes]"
                                                                  placeholder="Ghi chú (tùy chọn)">{{ $grade ? $grade->notes : '' }}</textarea>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-4 text-center">
                                    <button type="submit" class="btn btn-success btn-lg">
                        ✅
                                        Lưu điểm
                                    </button>
                                    <p class="text-muted mt-2 mb-0">
                                        <small>Công thức tính điểm: (Giữa kỳ × 40%) + (Cuối kỳ × 60%)</small>
                                    </p>
                                </div>
                            </form>
                        @else
                            <div class="text-center py-5">
👥
                                <h4 class="text-muted mt-3">Không có sinh viên nào</h4>
                                <p class="text-muted">Lớp học này chưa có sinh viên đăng ký.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Bảng quy đổi điểm -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0">
🔄
                            Bảng quy đổi điểm
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Điểm số → Điểm chữ:</h6>
                                <ul class="list-unstyled">
                                    <li><strong>9.0 - 10.0:</strong> A+</li>
                                    <li><strong>8.5 - 8.9:</strong> A</li>
                                    <li><strong>8.0 - 8.4:</strong> B+</li>
                                    <li><strong>7.0 - 7.9:</strong> B</li>
                                    <li><strong>6.5 - 6.9:</strong> C+</li>
                                    <li><strong>5.5 - 6.4:</strong> C</li>
                                    <li><strong>4.0 - 5.4:</strong> D</li>
                                    <li><strong>&lt; 4.0:</strong> F</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Điểm chữ → GPA:</h6>
                                <ul class="list-unstyled">
                                    <li><strong>A+, A:</strong> 4.0</li>
                                    <li><strong>B+:</strong> 3.5</li>
                                    <li><strong>B:</strong> 3.0</li>
                                    <li><strong>C+:</strong> 2.5</li>
                                    <li><strong>C:</strong> 2.0</li>
                                    <li><strong>D:</strong> 1.0</li>
                                    <li><strong>F:</strong> 0.0</li>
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
