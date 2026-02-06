<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý Lớp học - Hệ thống Quản lý Sinh Viên</title>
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
                        Quản lý Lớp học
                    </h1>
                    <a href="{{ route('admin.classes.create') }}" class="btn btn-warning">
                        <i class="bi bi-plus-circle me-1"></i>
                        Thêm lớp học mới
                    </a>
                </div>
            </div>
        </div>

        <!-- Thông báo -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Bảng danh sách lớp học -->
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="bi bi-list-ul me-2"></i>
                    Danh sách lớp học
                </h5>
            </div>
            <div class="card-body">
                @if($classes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Mã lớp</th>
                                    <th>Tên lớp</th>
                                    <th>Môn học</th>
                                    <th>Giảng viên</th>
                                    <th>Kỳ học</th>
                                    <th>Năm học</th>
                                    <th>Sĩ số</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($classes as $class)
                                    <tr>
                                        <td>{{ $loop->iteration + ($classes->currentPage() - 1) * $classes->perPage() }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $class->class_code }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $class->class_name }}</strong>
                                        </td>
                                        <td>{{ $class->subject->name ?? 'N/A' }}</td>
                                        <td>{{ $class->lecturer->full_name ?? 'N/A' }}</td>
                                        <td>{{ $class->semester }}</td>
                                        <td>{{ $class->academic_year }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $class->enrollments->count() }}/{{ $class->max_students }}</span>
                                        </td>
                                        <td>
                                            @if($class->status === 'active')
                                                <span class="badge bg-success">Đang học</span>
                                            @elseif($class->status === 'cancelled')
                                                <span class="badge bg-danger">Đã hủy</span>
                                            @elseif($class->status === 'completed')
                                                <span class="badge bg-primary">Hoàn thành</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $class->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-sm btn-outline-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="{{ route('admin.classes.show', $class) }}" class="btn btn-sm btn-outline-info">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" class="d-inline"
                                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa lớp học này?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Phân trang -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $classes->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-house-door text-muted" style="font-size: 3rem;"></i>
                        <h5 class="text-muted mt-3">Chưa có lớp học nào</h5>
                        <p class="text-muted">Hãy thêm lớp học đầu tiên để bắt đầu.</p>
                        <a href="{{ route('admin.classes.create') }}" class="btn btn-warning">
                            <i class="bi bi-plus-circle me-1"></i>
                            Thêm lớp học đầu tiên
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



