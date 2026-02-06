<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hệ thống Quản lý Sinh Viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h1 class="h3 mb-0">
                            <i class="bi bi-mortarboard-fill me-2"></i>
                            Hệ thống Quản lý Sinh Viên
                        </h1>
                        <p class="mb-0 opacity-75">Đại học Công nghệ Thông tin</p>
                    </div>
                    <div class="card-body text-center">
                        <p class="text-muted mb-4">Chào mừng bạn đến với hệ thống quản lý sinh viên!</p>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="p-3 bg-primary bg-opacity-10 rounded">
                                    <i class="bi bi-person-lines-fill text-primary fs-2"></i>
                                    <p class="mb-0 mt-2 fw-semibold">Quản lý Sinh viên</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-success bg-opacity-10 rounded">
                                    <i class="bi bi-clipboard-data text-success fs-2"></i>
                                    <p class="mb-0 mt-2 fw-semibold">Nhập điểm</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-info bg-opacity-10 rounded">
                                    <i class="bi bi-search text-info fs-2"></i>
                                    <p class="mb-0 mt-2 fw-semibold">Tra cứu điểm</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-warning bg-opacity-10 rounded">
                                    <i class="bi bi-bar-chart-line text-warning fs-2"></i>
                                    <p class="mb-0 mt-2 fw-semibold">Thống kê</p>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Đăng nhập vào hệ thống
                        </a>
                    </div>
                </div>
                </div>
        </div>
        </div>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
    </body>
</html>