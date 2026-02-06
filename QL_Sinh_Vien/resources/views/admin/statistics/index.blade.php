<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thống kê & Báo cáo - Hệ thống Quản lý Sinh Viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                        <i class="bi bi-bar-chart-line-fill me-2 text-info"></i>
                        Thống kê & Báo cáo
                    </h1>
                    <div>
                        <button onclick="window.print()" class="btn btn-outline-secondary me-2">
                            <i class="bi bi-printer me-1"></i>
                            In báo cáo
                        </button>
                        <button onclick="exportToExcel()" class="btn btn-outline-success">
                            <i class="bi bi-file-earmark-excel me-1"></i>
                            Xuất Excel
                        </button>
                    </div>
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
                        <div class="text-xs fw-bold text-info text-uppercase mb-1">
                            Tổng môn học
                        </div>
                        <div class="h5 mb-0 fw-bold">{{ $stats['total_subjects'] ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                            Tổng lớp học
                        </div>
                        <div class="h5 mb-0 fw-bold">{{ $stats['total_classes'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Biểu đồ và báo cáo chi tiết -->
        <div class="row">
            <!-- Sinh viên theo ngành -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-bar-chart me-2"></i>
                            Sinh viên theo ngành học
                        </h5>
                    </div>
                    <div class="card-body">
                        <canvas id="studentsByMajorChart" width="400" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Lớp học theo kỳ -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-calendar-event me-2"></i>
                            Lớp học theo kỳ học
                        </h5>
                    </div>
                    <div class="card-body">
                        <canvas id="classesBySemesterChart" width="400" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Phân bố điểm -->
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-graph-up me-2"></i>
                            Phân bố điểm số
                        </h5>
                    </div>
                    <div class="card-body">
                        <canvas id="gradeDistributionChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bảng thống kê chi tiết -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-table me-2"></i>
                            Báo cáo chi tiết
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Chỉ số</th>
                                        <th>Số lượng</th>
                                        <th>Tỷ lệ (%)</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Tổng sinh viên</td>
                                        <td>{{ $stats['total_students'] ?? 0 }}</td>
                                        <td>100%</td>
                                        <td><span class="badge bg-success">Hoạt động</span></td>
                                    </tr>
                                    <tr>
                                        <td>Tổng giảng viên</td>
                                        <td>{{ $stats['total_lecturers'] ?? 0 }}</td>
                                        <td>100%</td>
                                        <td><span class="badge bg-success">Hoạt động</span></td>
                                    </tr>
                                    <tr>
                                        <td>Tổng môn học</td>
                                        <td>{{ $stats['total_subjects'] ?? 0 }}</td>
                                        <td>100%</td>
                                        <td><span class="badge bg-success">Hoạt động</span></td>
                                    </tr>
                                    <tr>
                                        <td>Tổng lớp học</td>
                                        <td>{{ $stats['total_classes'] ?? 0 }}</td>
                                        <td>100%</td>
                                        <td><span class="badge bg-success">Hoạt động</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sinh viên theo ngành
        const studentsByMajorCtx = document.getElementById('studentsByMajorChart').getContext('2d');
        const studentsByMajorData = @json($stats['students_by_major'] ?? []);
        const studentsByMajorLabels = studentsByMajorData.map(item => item.major || 'Chưa xác định');
        const studentsByMajorValues = studentsByMajorData.map(item => item.count);

        new Chart(studentsByMajorCtx, {
            type: 'pie',
            data: {
                labels: studentsByMajorLabels,
                datasets: [{
                    data: studentsByMajorValues,
                    backgroundColor: [
                        '#FF6384',
                        '#36A2EB',
                        '#FFCE56',
                        '#4BC0C0',
                        '#9966FF',
                        '#FF9F40'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });

        // Lớp học theo kỳ
        const classesBySemesterCtx = document.getElementById('classesBySemesterChart').getContext('2d');
        const classesBySemesterData = @json($stats['classes_by_semester'] ?? []);
        const classesBySemesterLabels = classesBySemesterData.map(item => item.semester || 'Chưa xác định');
        const classesBySemesterValues = classesBySemesterData.map(item => item.count);

        new Chart(classesBySemesterCtx, {
            type: 'bar',
            data: {
                labels: classesBySemesterLabels,
                datasets: [{
                    label: 'Số lớp',
                    data: classesBySemesterValues,
                    backgroundColor: '#28a745',
                    borderColor: '#28a745',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Phân bố điểm
        const gradeDistributionCtx = document.getElementById('gradeDistributionChart').getContext('2d');
        const gradeDistributionData = @json($stats['grade_distribution'] ?? []);
        const gradeDistributionLabels = gradeDistributionData.map(item => item.grade || 'Chưa xác định');
        const gradeDistributionValues = gradeDistributionData.map(item => item.count);

        new Chart(gradeDistributionCtx, {
            type: 'line',
            data: {
                labels: gradeDistributionLabels,
                datasets: [{
                    label: 'Số sinh viên',
                    data: gradeDistributionValues,
                    borderColor: '#17a2b8',
                    backgroundColor: 'rgba(23, 162, 184, 0.1)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Hàm xuất Excel (placeholder)
        function exportToExcel() {
            alert('Tính năng xuất Excel sẽ được triển khai sau!');
        }
    </script>
</body>
</html>



