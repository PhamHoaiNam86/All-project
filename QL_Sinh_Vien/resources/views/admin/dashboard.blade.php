<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Hệ thống Quản lý Sinh Viên</title>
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
                <h1 class="h3 mb-4">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard Quản trị viên
                </h1>
            </div>
        </div>

        <!-- Thống kê tổng quan -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col me-2">
                                <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                    Tổng sinh viên
                                </div>
                                <div class="h5 mb-0 fw-bold">{{ $stats['total_students'] ?? 0 }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-people-fill fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col me-2">
                                <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                    Tổng giảng viên
                                </div>
                                <div class="h5 mb-0 fw-bold">{{ $stats['total_lecturers'] ?? 0 }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-person-check-fill fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col me-2">
                                <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                    Tổng môn học
                                </div>
                                <div class="h5 mb-0 fw-bold">{{ $stats['total_subjects'] ?? 0 }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-book-fill fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col me-2">
                                <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                    Tổng lớp học
                                </div>
                                <div class="h5 mb-0 fw-bold">{{ $stats['total_classes'] ?? 0 }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-house-door-fill fa-2x text-warning"></i>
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
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-gear-fill me-2"></i>
                            Chức năng quản lý
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="{{ route('admin.students.index') }}" class="btn btn-outline-primary w-100 p-3">
                                    <i class="bi bi-people-fill fs-1 d-block mb-2"></i>
                                    <span>Quản lý sinh viên</span>
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.lecturers.index') }}" class="btn btn-outline-success w-100 p-3">
                                    <i class="bi bi-person-check-fill fs-1 d-block mb-2"></i>
                                    <span>Quản lý giảng viên</span>
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.subjects.index') }}" class="btn btn-outline-info w-100 p-3">
                                    <i class="bi bi-book-fill fs-1 d-block mb-2"></i>
                                    <span>Quản lý môn học</span>
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-warning w-100 p-3">
                                    <i class="bi bi-house-door-fill fs-1 d-block mb-2"></i>
                                    <span>Quản lý lớp học</span>
                                </a>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <a href="{{ route('admin.statistics.index') }}" class="btn btn-outline-secondary w-100 p-3">
                                    <i class="bi bi-bar-chart-line-fill fs-1 d-block mb-2"></i>
                                    <span>Thống kê & Báo cáo</span>
                                </a>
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
