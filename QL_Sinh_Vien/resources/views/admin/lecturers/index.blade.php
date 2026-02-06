<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý Giảng viên - Hệ thống Quản lý Sinh Viên</title>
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
                        <i class="bi bi-person-check-fill me-2 text-success"></i>
                        Quản lý Giảng viên
                    </h1>
                    <a href="{{ route('admin.lecturers.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i>
                        Thêm giảng viên mới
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

        <!-- Bảng danh sách giảng viên -->
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-list-ul me-2"></i>
                    Danh sách giảng viên
                </h5>
            </div>
            <div class="card-body">
                @if($lecturers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Mã GV</th>
                                    <th>Họ tên</th>
                                    <th>Email</th>
                                    <th>Khoa</th>
                                    <th>Học vị</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lecturers as $lecturer)
                                    <tr>
                                        <td>{{ $loop->iteration + ($lecturers->currentPage() - 1) * $lecturers->perPage() }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $lecturer->lecturer_code }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $lecturer->full_name }}</strong>
                                        </td>
                                        <td>{{ $lecturer->user->email }}</td>
                                        <td>{{ $lecturer->department ?? 'Chưa cập nhật' }}</td>
                                        <td>{{ $lecturer->academic_degree ?? 'Chưa cập nhật' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.lecturers.edit', $lecturer) }}" class="btn btn-sm btn-outline-success">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form method="POST" action="{{ route('admin.lecturers.destroy', $lecturer) }}" class="d-inline"
                                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa giảng viên này?')">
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
                        {{ $lecturers->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-person-check text-muted" style="font-size: 3rem;"></i>
                        <h5 class="text-muted mt-3">Chưa có giảng viên nào</h5>
                        <p class="text-muted">Hãy thêm giảng viên đầu tiên để bắt đầu.</p>
                        <a href="{{ route('admin.lecturers.create') }}" class="btn btn-success">
                            <i class="bi bi-plus-circle me-1"></i>
                            Thêm giảng viên đầu tiên
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



