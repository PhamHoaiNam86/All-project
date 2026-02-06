<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GiangVienController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/dashboard');
    }
    return redirect('/login');
});

// Routes đăng nhập (không cần đăng ký)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Route tổng quan (dashboard)
Route::get('/dashboard', function() {
    return view('dashboard-overview');
})->name('dashboard')->middleware('auth');

// Routes quản lý sinh viên (CRUD)
use App\Http\Controllers\SinhVienController;
Route::middleware(['auth'])->group(function () {
    Route::get('/sinhvien', [SinhVienController::class, 'index'])->name('sinhvien.index');
    Route::get('/sinhvien/create', [SinhVienController::class, 'create'])->name('sinhvien.create');
    Route::post('/sinhvien', [SinhVienController::class, 'store'])->name('sinhvien.store');
    Route::get('/sinhvien/{id}/edit', [SinhVienController::class, 'edit'])->name('sinhvien.edit');
    Route::put('/sinhvien/{id}', [SinhVienController::class, 'update'])->name('sinhvien.update');
    Route::delete('/sinhvien/{id}', [SinhVienController::class, 'destroy'])->name('sinhvien.destroy');
    Route::post('/sinhvien/update-nhom', [SinhVienController::class, 'updateNhom'])->name('sinhvien.update-nhom');
    Route::post('/sinhvien/import', [SinhVienController::class, 'import'])->name('sinhvien.import.post');
});

// Routes quản lý giảng viên
Route::resource('giangvien', GiangVienController::class)->middleware('auth');

// Routes phân công hướng dẫn
use App\Http\Controllers\PhanCongController;
Route::middleware(['auth'])->group(function () {
    Route::get('/phancong', [PhanCongController::class, 'index'])->name('phancong.index');
    Route::post('/phancong/update', [PhanCongController::class, 'update'])->name('phancong.update');
    Route::post('/phancong/update-nhom', [PhanCongController::class, 'updateNhom'])->name('phancong.update-nhom');
});

// Routes theo dõi tiến độ
use App\Http\Controllers\TheoDoiTienDoController;
Route::middleware(['auth', 'role:admin,gvhd,giangvien'])->group(function () {
    Route::get('/theo-doi-tien-do', [TheoDoiTienDoController::class, 'index'])->name('theo-doi-tien-do.index');
    Route::get('/theo-doi-tien-do/{nhomId}/edit', [TheoDoiTienDoController::class, 'edit'])->name('theo-doi-tien-do.edit');
    Route::put('/theo-doi-tien-do/{nhomId}', [TheoDoiTienDoController::class, 'update'])->name('theo-doi-tien-do.update');
    Route::get('/theo-doi-tien-do/export', [TheoDoiTienDoController::class, 'exportCsv'])->name('theo-doi-tien-do.export');
    Route::get('/theo-doi-tien-do/export-excel', [TheoDoiTienDoController::class, 'exportExcel'])->name('theo-doi-tien-do.export-excel');

    // Phân công Giảng viên Phản biện
    Route::get('/phan-bien', [\App\Http\Controllers\PhanBienController::class, 'index'])->name('phan-bien.index');
    Route::post('/phan-bien', [\App\Http\Controllers\PhanBienController::class, 'update'])->name('phan-bien.update');
    Route::get('/phan-bien/export', [\App\Http\Controllers\PhanBienController::class, 'exportCsv'])->name('phan-bien.export');

    // Chấm điểm GV hướng dẫn
    Route::get('/cham-diem-hd', [\App\Http\Controllers\ChamDiemHuongDanController::class, 'index'])->name('cham-diem-hd.index');
    Route::post('/cham-diem-hd', [\App\Http\Controllers\ChamDiemHuongDanController::class, 'store'])->name('cham-diem-hd.store');
    Route::get('/cham-diem-hd/{nhomId}/export-word', [\App\Http\Controllers\ChamDiemHuongDanController::class, 'exportWord'])->name('cham-diem-hd.export-word');
    Route::get('/cham-diem-hd/export-excel', [\App\Http\Controllers\ChamDiemHuongDanController::class, 'exportExcel'])->name('cham-diem-hd.export-excel');
    
    // Chấm điểm GV phản biện
    Route::get('/cham-diem-pb', [\App\Http\Controllers\ChamDiemPhanBienController::class, 'index'])->name('cham-diem-pb.index');
    Route::post('/cham-diem-pb', [\App\Http\Controllers\ChamDiemPhanBienController::class, 'store'])->name('cham-diem-pb.store');
    Route::get('/cham-diem-pb/{nhomId}/export-word', [\App\Http\Controllers\ChamDiemPhanBienController::class, 'exportWord'])->name('cham-diem-pb.export-word');

    // Tạo phiếu giao đề tài
    Route::get('/tao-phieu-giao-detai', [\App\Http\Controllers\TaoPhieuGiaoDeTaiController::class, 'index'])->name('tao-phieu-giao-detai.index');
    Route::post('/tao-phieu-giao-detai/export-word', [\App\Http\Controllers\TaoPhieuGiaoDeTaiController::class, 'exportWord'])->name('tao-phieu-giao-detai.export-word');

    // Hội đồng LVTN
    Route::get('/hoi-dong', [\App\Http\Controllers\HoiDongController::class, 'index'])->name('hoi-dong.index');
    Route::post('/hoi-dong', [\App\Http\Controllers\HoiDongController::class, 'store'])->name('hoi-dong.store');
    Route::put('/hoi-dong/{id}', [\App\Http\Controllers\HoiDongController::class, 'update'])->name('hoi-dong.update');
    Route::delete('/hoi-dong/{id}', [\App\Http\Controllers\HoiDongController::class, 'destroy'])->name('hoi-dong.destroy');
    Route::post('/hoi-dong/assign-detai', [\App\Http\Controllers\HoiDongController::class, 'assignDetai'])->name('hoi-dong.assign-detai');
    Route::post('/hoi-dong/unassign-detai', [\App\Http\Controllers\HoiDongController::class, 'unassignDetai'])->name('hoi-dong.unassign-detai');
    Route::get('/hoi-dong/export', [\App\Http\Controllers\HoiDongController::class, 'exportExcel'])->name('hoi-dong.export');

    // Nhập điểm hội đồng
    Route::get('/nhap-diem-hoi-dong', [\App\Http\Controllers\NhapDiemHoiDongController::class, 'index'])->name('nhap-diem-hoi-dong.index');
    Route::post('/nhap-diem-hoi-dong', [\App\Http\Controllers\NhapDiemHoiDongController::class, 'store'])->name('nhap-diem-hoi-dong.store');
    Route::get('/nhap-diem-hoi-dong/export-excel', [\App\Http\Controllers\NhapDiemHoiDongController::class, 'exportExcel'])->name('nhap-diem-hoi-dong.export-excel');
});

// Routes phân công đề tài cho nhóm (Quản lí & Giảng viên)
use App\Http\Controllers\PhanCongDeTaiController;
Route::middleware(['auth', 'role:admin,gvhd,giangvien'])->group(function () {
    // Form đơn giản: Chọn nhóm + Nhập đề tài
    Route::get('/phancong-detai', [PhanCongDeTaiController::class, 'index'])->name('phancong-detai.index');
    Route::post('/phancong-detai/store-simple', [PhanCongDeTaiController::class, 'storeSimple'])->name('phancong-detai.store-simple');
    
    // CRUD đầy đủ (giữ lại cho advanced users)
    Route::get('/phancong-detai/create/{nhomId}', [PhanCongDeTaiController::class, 'create'])->name('phancong-detai.create');
    Route::post('/phancong-detai/store', [PhanCongDeTaiController::class, 'store'])->name('phancong-detai.store');
    Route::delete('/phancong-detai/{nhomId}', [PhanCongDeTaiController::class, 'destroy'])->name('phancong-detai.destroy');
    
    // API tìm kiếm đề tài (AJAX)
    Route::get('/api/phancong-detai/search', [PhanCongDeTaiController::class, 'searchDeTai'])->name('phancong-detai.search');
    
    // Quản lý đề tài
    Route::get('/phancong-detai/danh-sach', [PhanCongDeTaiController::class, 'danhSachDeTai'])->name('phancong-detai.danh-sach');
    Route::get('/phancong-detai/tao-detai', [PhanCongDeTaiController::class, 'createDeTai'])->name('phancong-detai.create-detai');
    Route::post('/phancong-detai/luu-detai', [PhanCongDeTaiController::class, 'storeDeTai'])->name('phancong-detai.store-detai');
});

// Route test phân công đề tài (tạm thời để debug)
Route::get('/test-phancong-detai', function() {
    try {
        $nhom = \App\Models\NhomSinhVien::first();
        $giangVien = \App\Models\GiangVien::first();
        
        if (!$nhom) {
            return "❌ Không tìm thấy nhóm nào!";
        }
        
        if (!$giangVien) {
            return "❌ Không tìm thấy giảng viên nào!";
        }
        
        // Kiểm tra cột nhom_sinhvien_id
        $columns = \Illuminate\Support\Facades\DB::select("SHOW COLUMNS FROM detai LIKE 'nhom_sinhvien_id'");
        if (empty($columns)) {
            return "❌ Cột nhom_sinhvien_id chưa tồn tại trong bảng detai!<br><a href='/add-nhom-column'>Thêm cột</a>";
        }
        
        return "✅ OK!<br>Nhóm: {$nhom->ten_nhom} (ID: {$nhom->id})<br>Giảng viên: {$giangVien->hoten} (ID: {$giangVien->id})<br>Cột nhom_sinhvien_id: ✓";
    } catch (\Exception $e) {
        return "❌ Lỗi: " . $e->getMessage();
    }
});

// Route test database (tạm thời để kiểm tra)
Route::get('/test-db', function() {
    try {
        $dbName = DB::connection()->getDatabaseName();
        $sinhVienCount = DB::table('sinhvien')->count();
        $sinhViens = DB::table('sinhvien')->limit(5)->get();
        
        return response()->json([
            'status' => 'success',
            'database' => $dbName,
            'sinh_vien_count' => $sinhVienCount,
            'sample_data' => $sinhViens
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Route để reset password user (chỉ để test, nên xóa sau)
Route::get('/reset-password/{email}', function($email) {
    try {
        $user = \App\Models\NguoiDung::where('email', $email)->first();
        if ($user) {
            $user->matkhau = \Hash::make('123456');
            $user->save();
            return "Đã reset password cho {$email}. Password mới: 123456<br><a href='/login'>Đăng nhập ngay</a>";
        }
        return "Không tìm thấy user với email: {$email}";
    } catch (\Exception $e) {
        return "Lỗi: " . $e->getMessage();
    }
});

// Route debug đăng nhập
Route::get('/debug-login', function() {
    $users = \App\Models\NguoiDung::all();
    $result = "<h2>Danh sách user trong database:</h2><ul>";
    foreach ($users as $user) {
        $result .= "<li>Email: {$user->email}, Tên: {$user->hoten}, Vai trò: {$user->vaitro}</li>";
    }
    $result .= "</ul>";
    $result .= "<h2>Test password:</h2>";
    $testUser = \App\Models\NguoiDung::where('email', 'admin.cntt@stu.edu.vn')->first();
    if ($testUser) {
        $result .= "User found: {$testUser->email}<br>";
        $result .= "Password hash: " . substr($testUser->matkhau, 0, 30) . "...<br>";
        $result .= "Test '123456': " . (\Hash::check('123456', $testUser->matkhau) ? 'MATCH ✓' : 'NO MATCH ✗') . "<br>";
        $result .= "<a href='/reset-password/admin.cntt@stu.edu.vn'>Reset password</a>";
    }
    return $result;
});

// Route tạo bảng sessions (chạy trước khi đăng nhập)
Route::get('/create-sessions-table', function() {
    try {
        // Kiểm tra xem bảng đã tồn tại chưa bằng cách query trực tiếp
        $exists = false;
        try {
            DB::select('SELECT 1 FROM sessions LIMIT 1');
            $exists = true;
        } catch (\Exception $e) {
            $exists = false;
        }
        
        if (!$exists) {
            DB::statement("
                CREATE TABLE IF NOT EXISTS sessions (
                    id VARCHAR(255) PRIMARY KEY,
                    user_id BIGINT UNSIGNED NULL,
                    ip_address VARCHAR(45) NULL,
                    user_agent TEXT NULL,
                    payload LONGTEXT NOT NULL,
                    last_activity INT NOT NULL,
                    INDEX idx_user_id (user_id),
                    INDEX idx_last_activity (last_activity)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            return "<h2>✓ Bảng sessions đã được tạo thành công!</h2><br><a href='/login' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Đăng nhập ngay</a>";
        } else {
            return "<h2>✓ Bảng sessions đã tồn tại.</h2><br><a href='/login' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Đăng nhập ngay</a>";
        }
    } catch (\Exception $e) {
        return "<h2>✗ Lỗi:</h2><pre>" . htmlspecialchars($e->getMessage()) . "</pre><br><a href='/login'>Thử lại</a>";
    }
});

// Route thêm sinh viên vào nhóm (data test)
Route::get('/add-sinhvien-to-nhom', function() {
    try {
        // Xóa dữ liệu cũ
        DB::table('nhom_sinhvien_chitiet')->delete();
        
        // Thêm sinh viên vào Nhóm 1
        DB::table('nhom_sinhvien_chitiet')->insert([
            ['nhom_sinhvien_id' => 1, 'sinhvien_id' => 1, 'vai_tro' => 'truong_nhom', 'created_at' => now(), 'updated_at' => now()],
            ['nhom_sinhvien_id' => 1, 'sinhvien_id' => 2, 'vai_tro' => 'thanh_vien', 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        // Thêm sinh viên vào Nhóm 2
        DB::table('nhom_sinhvien_chitiet')->insert([
            ['nhom_sinhvien_id' => 2, 'sinhvien_id' => 3, 'vai_tro' => 'truong_nhom', 'created_at' => now(), 'updated_at' => now()],
            ['nhom_sinhvien_id' => 2, 'sinhvien_id' => 4, 'vai_tro' => 'thanh_vien', 'created_at' => now(), 'updated_at' => now()],
            ['nhom_sinhvien_id' => 2, 'sinhvien_id' => 5, 'vai_tro' => 'thanh_vien', 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        $count = DB::table('nhom_sinhvien_chitiet')->count();
        return "<h2 style='color: #28a745;'>✓ Đã thêm {$count} sinh viên vào nhóm!</h2>
                <ul style='line-height: 2; font-size: 16px;'>
                    <li>✅ Nhóm 1: 2 người (Nguyen Van Anh, Tran Thi Bong)</li>
                    <li>✅ Nhóm 2: 3 người (Le Van Cuong, Pham Thi Dung, Do Van Em)</li>
                </ul>
                <br>
                <a href='/phancong' style='padding: 12px 24px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; font-size: 16px;'>Phân công hướng dẫn</a>
                <a href='/phancong-detai' style='padding: 12px 24px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-left: 10px; font-size: 16px;'>Phân công đề tài</a>
                <a href='/sinhvien' style='padding: 12px 24px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; margin-left: 10px; font-size: 16px;'>Quản lý sinh viên</a>";
    } catch (\Exception $e) {
        return "<h2 style='color: #dc3545;'>✗ Lỗi:</h2><pre style='background: #f8d7da; padding: 15px; border-radius: 5px;'>" . htmlspecialchars($e->getMessage()) . "</pre>";
    }
});

// Route tạo bảng theo_doi_tien_do
Route::get('/create-theo-doi-tien-do-table', function() {
    try {
        // Kiểm tra bảng đã tồn tại chưa
        $exists = false;
        try {
            DB::select('SELECT 1 FROM theo_doi_tien_do LIMIT 1');
            $exists = true;
        } catch (\Exception $e) {
            $exists = false;
        }
        
        if (!$exists) {
            // Tạo bảng không có FOREIGN KEY trước
            DB::statement("
                CREATE TABLE theo_doi_tien_do (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    nhom_sinhvien_id BIGINT UNSIGNED NOT NULL,
                    detai_id BIGINT UNSIGNED NULL,
                    tien_do INT DEFAULT 0,
                    quyet_dinh ENUM('duoc_lam_tiep', 'tam_dung', 'huy') DEFAULT 'duoc_lam_tiep',
                    ghi_chu TEXT NULL,
                    giangvien_id BIGINT UNSIGNED NULL,
                    ngay_cap_nhat TIMESTAMP NULL,
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL,
                    UNIQUE KEY unique_nhom (nhom_sinhvien_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            
            // Thêm FOREIGN KEY sau
            try {
                DB::statement("ALTER TABLE theo_doi_tien_do ADD CONSTRAINT theo_doi_tien_do_nhom_sinhvien_id_foreign FOREIGN KEY (nhom_sinhvien_id) REFERENCES nhom_sinhvien(id) ON DELETE CASCADE");
            } catch (\Exception $e) {
                // Bỏ qua nếu lỗi foreign key
            }
            
            try {
                DB::statement("ALTER TABLE theo_doi_tien_do ADD CONSTRAINT theo_doi_tien_do_detai_id_foreign FOREIGN KEY (detai_id) REFERENCES detai(id) ON DELETE SET NULL");
            } catch (\Exception $e) {
                // Bỏ qua nếu lỗi foreign key
            }
            
            try {
                DB::statement("ALTER TABLE theo_doi_tien_do ADD CONSTRAINT theo_doi_tien_do_giangvien_id_foreign FOREIGN KEY (giangvien_id) REFERENCES giangvien(id) ON DELETE SET NULL");
            } catch (\Exception $e) {
                // Bỏ qua nếu lỗi foreign key
            }
            
            return "<h2 style='color: #28a745;'>✓ Đã tạo bảng theo_doi_tien_do thành công!</h2>
                    <br><a href='/theo-doi-tien-do' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Truy cập Theo dõi tiến độ</a>";
        } else {
            return "<h2 style='color: #28a745;'>✓ Bảng theo_doi_tien_do đã tồn tại.</h2>
                    <br><a href='/theo-doi-tien-do' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Truy cập Theo dõi tiến độ</a>";
        }
    } catch (\Exception $e) {
        return "<h2 style='color: #dc3545;'>✗ Lỗi:</h2><pre style='background: #f8d7da; padding: 15px; border-radius: 5px;'>" . htmlspecialchars($e->getMessage()) . "</pre><br><p>Hãy thử chạy SQL trực tiếp trong phpMyAdmin:</p><pre style='background: #f0f0f0; padding: 15px; border-radius: 5px;'>CREATE TABLE theo_doi_tien_do (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nhom_sinhvien_id BIGINT UNSIGNED NOT NULL,
    detai_id BIGINT UNSIGNED NULL,
    tien_do INT DEFAULT 0,
    quyet_dinh ENUM('duoc_lam_tiep', 'tam_dung', 'huy') DEFAULT 'duoc_lam_tiep',
    ghi_chu TEXT NULL,
    giangvien_id BIGINT UNSIGNED NULL,
    ngay_cap_nhat TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY unique_nhom (nhom_sinhvien_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;</pre>";
    }
});

// Route thêm cột nhom_sinhvien_id vào bảng detai
Route::get('/add-nhom-column', function() {
    try {
        // Kiểm tra cột đã tồn tại chưa
        $columns = DB::select("SHOW COLUMNS FROM detai LIKE 'nhom_sinhvien_id'");
        if (count($columns) == 0) {
            DB::statement("ALTER TABLE detai ADD COLUMN nhom_sinhvien_id BIGINT UNSIGNED NULL AFTER giangvien_id");
            DB::statement("ALTER TABLE detai ADD CONSTRAINT detai_nhom_sinhvien_id_foreign FOREIGN KEY (nhom_sinhvien_id) REFERENCES nhom_sinhvien(id) ON DELETE SET NULL");
            return "<h2>✓ Đã thêm cột nhom_sinhvien_id vào bảng detai!</h2><br><a href='/phancong-detai' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Truy cập Phân công đề tài</a>";
        } else {
            return "<h2>✓ Cột nhom_sinhvien_id đã tồn tại.</h2><br><a href='/phancong-detai' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Truy cập Phân công đề tài</a>";
        }
    } catch (\Exception $e) {
        return "<h2>✗ Lỗi:</h2><pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    }
});

// Route thêm cột remember_token vào bảng nguoidung
Route::get('/add-remember-token', function() {
    try {
        $columns = DB::select("SHOW COLUMNS FROM nguoidung LIKE 'remember_token'");
        if (count($columns) == 0) {
            DB::statement("ALTER TABLE nguoidung ADD COLUMN remember_token VARCHAR(100) NULL AFTER matkhau");
            return "<h2>✓ Đã thêm cột remember_token vào bảng nguoidung!</h2><br><a href='/login' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Đăng nhập ngay</a>";
        } else {
            return "<h2>✓ Cột remember_token đã tồn tại.</h2><br><a href='/login' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Đăng nhập ngay</a>";
        }
    } catch (\Exception $e) {
        return "<h2>✗ Lỗi:</h2><pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    }
});

// Route test giảng viên
Route::get('/test-giangvien', function() {
    try {
        $count = DB::table('giangvien')->count();
        $giangViens = DB::table('giangvien')->limit(5)->get();
        return response()->json([
            'status' => 'success',
            'count' => $count,
            'data' => $giangViens,
            'route_exists' => route('giangvien.index'),
            'all_columns' => DB::select('SHOW COLUMNS FROM giangvien')
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
})->middleware('auth');
