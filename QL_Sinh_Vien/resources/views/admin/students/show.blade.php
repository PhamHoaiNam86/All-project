<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chi tiết Sinh viên - Hệ thống Quản lý Sinh Viên</title>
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
                        <i class="bi bi-person-fill me-2 text-primary"></i>
                        Chi tiết Sinh viên
                    </h1>
                    <div>
                        <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-warning me-2">
                            <i class="bi bi-pencil me-1"></i>
                            Chỉnh sửa
                        </a>
                        <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Quay lại danh sách
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Thông tin cá nhân -->
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-person-circle me-2"></i>
                            Thông tin Cá nhân
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle-fill text-primary" style="font-size: 4rem;"></i>
                        </div>

                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Mã SV:</strong></td>
                                <td>{{ $student->student_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Họ tên:</strong></td>
                                <td>{{ $student->full_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Giới tính:</strong></td>
                                <td>
                                    @if($student->gender === 'male')
                                        <span class="badge bg-primary">Nam</span>
                                    @elseif($student->gender === 'female')
                                        <span class="badge bg-danger">Nữ</span>
                                    @else
                                        <span class="badge bg-secondary">Khác</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Ngày sinh:</strong></td>
                                <td>{{ $student->date_of_birth ? $student->date_of_birth->format('d/m/Y') : 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Trạng thái:</strong></td>
                                <td>
                                    @if($student->status === 'active')
                                        <span class="badge bg-success">Đang học</span>
                                    @elseif($student->status === 'inactive')
                                        <span class="badge bg-warning">Tạm nghỉ</span>
                                    @elseif($student->status === 'graduated')
                                        <span class="badge bg-info">Đã tốt nghiệp</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $student->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Thông tin tài khoản -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-shield-lock me-2"></i>
                            Thông tin Tài khoản
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Tên đăng nhập:</strong></td>
                                <td>{{ $student->user->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>{{ $student->user->email }}</td>
                            </tr>
                            <tr>
                                <td><strong>Vai trò:</strong></td>
                                <td><span class="badge bg-primary">Sinh viên</span></td>
                            </tr>
                            <tr>
                                <td><strong>Ngày tạo:</strong></td>
                                <td>{{ $student->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Thông tin học tập và liên hệ -->
            <div class="col-lg-8">
                <!-- Thông tin học tập -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-mortarboard-fill me-2"></i>
                            Thông tin Học tập
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Lớp:</strong></td>
                                        <td>{{ $student->class ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Ngành học:</strong></td>
                                        <td>{{ $student->major ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Năm nhập học:</strong></td>
                                        <td>{{ $student->enrollment_year ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="p-2 bg-primary bg-opacity-10 rounded">
                                            <div class="h4 text-primary mb-0">{{ $student->enrollments->count() }}</div>
                                            <small class="text-muted">Lớp đã đăng ký</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-2 bg-success bg-opacity-10 rounded">
                                            <div class="h4 text-success mb-0">{{ $student->enrollments->where('status', 'completed')->count() }}</div>
                                            <small class="text-muted">Đã hoàn thành</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-2 bg-warning bg-opacity-10 rounded">
                                            <div class="h4 text-warning mb-0">{{ $student->enrollments->where('status', 'enrolled')->count() }}</div>
                                            <small class="text-muted">Đang học</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Thông tin liên hệ -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-telephone-fill me-2"></i>
                            Thông tin Liên hệ
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Số điện thoại:</strong></td>
                                        <td>{{ $student->phone ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td>{{ $student->email ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <strong>Địa chỉ:</strong><br>
                                {{ $student->address ?? 'Chưa cập nhật' }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Danh sách lớp đã đăng ký -->
                @if($student->enrollments->count() > 0)
                    <div class="card shadow">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-book me-2"></i>
                                Lớp đã đăng ký ({{ $student->enrollments->count() }})
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Mã lớp</th>
                                            <th>Tên lớp</th>
                                            <th>Môn học</th>
                                            <th>Giảng viên</th>
                                            <th>Trạng thái</th>
                                            <th>Điểm</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($student->enrollments as $enrollment)
                                            <tr>
                                                <td>
                                                    @if($enrollment->schoolClass)
                                                        <span class="badge bg-secondary">{{ $enrollment->schoolClass->class_code }}</span>
                                                    @else
                                                        <span class="badge bg-danger">N/A</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($enrollment->schoolClass)
                                                        {{ $enrollment->schoolClass->class_name }}
                                                    @else
                                                        <span class="text-muted">Lớp học không tồn tại</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($enrollment->schoolClass)
                                                        {{ $enrollment->schoolClass->subject->name }}
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($enrollment->schoolClass)
                                                        {{ $enrollment->schoolClass->lecturer->full_name }}
                                                    @else
                                                        <span class="text-muted">-</span>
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
                                                <td>
                                                    @php
                                                        $grade = $enrollment->grades->first();
                                                    @endphp
                                                    @if($grade)
                                                        @if($grade->total_score)
                                                            <span class="badge bg-info">{{ number_format($grade->total_score, 1) }}</span>
                                                        @else
                                                            <span class="text-muted">Chưa có điểm</span>
                                                        @endif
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
                            <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                            <h5 class="text-muted mt-3">Chưa đăng ký lớp học nào</h5>
                            <p class="text-muted">Sinh viên này chưa đăng ký bất kỳ lớp học nào.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
