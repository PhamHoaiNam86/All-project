<?php
/**
 * Trang debug để kiểm tra vấn đề đăng nhập
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Debug Đăng Nhập Admin</h2>";
echo "<pre>";

// 1. Kiểm tra file config
echo "1. Kiểm tra file config.php...\n";
$config_path = __DIR__ . '/../config.php';
if (file_exists($config_path)) {
    require_once $config_path;
    echo "   ✓ File config.php tồn tại\n";
} else {
    die("   ✗ Không tìm thấy file config.php tại: $config_path\n");
}

// 2. Kiểm tra kết nối database
echo "\n2. Kiểm tra kết nối database...\n";
try {
    createDatabaseIfNotExists();
    echo "   ✓ Database đã được tạo/kiểm tra\n";
    
    $pdo = getDBConnection();
    echo "   ✓ Kết nối database thành công\n";
} catch (Exception $e) {
    die("   ✗ Lỗi kết nối database: " . $e->getMessage() . "\n");
}

// 3. Kiểm tra bảng admins
echo "\n3. Kiểm tra bảng admins...\n";
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'admins'");
    $table_exists = $stmt->fetch();
    
    if ($table_exists) {
        echo "   ✓ Bảng admins tồn tại\n";
    } else {
        echo "   ✗ Bảng admins KHÔNG tồn tại. Đang tạo...\n";
        $pdo->exec("CREATE TABLE admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        echo "   ✓ Đã tạo bảng admins\n";
    }
} catch (PDOException $e) {
    echo "   ✗ Lỗi: " . $e->getMessage() . "\n";
}

// 4. Kiểm tra admin
echo "\n4. Kiểm tra tài khoản admin...\n";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM admins");
    $result = $stmt->fetch();
    echo "   Số lượng admin trong database: " . $result['count'] . "\n";
    
    if ($result['count'] == 0) {
        echo "   ✗ Chưa có admin nào. Đang tạo admin mặc định...\n";
        $password = 'admin123';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admins (username, password, email) VALUES (?, ?, ?)");
        $stmt->execute(['admin', $hashed_password, 'admin@example.com']);
        echo "   ✓ Đã tạo admin mặc định\n";
    } else {
        $stmt = $pdo->query("SELECT id, username, email FROM admins");
        $admins = $stmt->fetchAll();
        echo "   Danh sách admin:\n";
        foreach ($admins as $admin) {
            echo "   - ID: {$admin['id']}, Username: {$admin['username']}, Email: {$admin['email']}\n";
        }
    }
} catch (PDOException $e) {
    echo "   ✗ Lỗi: " . $e->getMessage() . "\n";
}

// 5. Test mật khẩu
echo "\n5. Test mật khẩu...\n";
try {
    $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username = ?");
    $stmt->execute(['admin']);
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "   Tìm thấy admin: {$admin['username']}\n";
        echo "   Password hash: " . substr($admin['password'], 0, 30) . "...\n";
        
        $test_password = 'admin123';
        if (password_verify($test_password, $admin['password'])) {
            echo "   ✓ Mật khẩu 'admin123' KHỚP!\n";
        } else {
            echo "   ✗ Mật khẩu 'admin123' KHÔNG khớp!\n";
            echo "   Đang reset mật khẩu...\n";
            $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
            $stmt->execute([$new_hash, 'admin']);
            echo "   ✓ Đã reset mật khẩu\n";
            
            // Test lại
            if (password_verify($test_password, $new_hash)) {
                echo "   ✓ Mật khẩu mới hoạt động!\n";
            }
        }
    } else {
        echo "   ✗ Không tìm thấy admin với username 'admin'\n";
    }
} catch (PDOException $e) {
    echo "   ✗ Lỗi: " . $e->getMessage() . "\n";
}

// 6. Test session
echo "\n6. Kiểm tra session...\n";
session_start();
echo "   Session ID: " . session_id() . "\n";
echo "   Session data: ";
print_r($_SESSION);

// 7. Test password_hash function
echo "\n7. Kiểm tra hàm password_hash...\n";
if (function_exists('password_hash')) {
    echo "   ✓ Hàm password_hash có sẵn\n";
    $test = password_hash('test', PASSWORD_DEFAULT);
    echo "   Test hash: " . substr($test, 0, 30) . "...\n";
    if (password_verify('test', $test)) {
        echo "   ✓ password_verify hoạt động đúng\n";
    } else {
        echo "   ✗ password_verify KHÔNG hoạt động!\n";
    }
} else {
    echo "   ✗ Hàm password_hash KHÔNG có sẵn!\n";
}

echo "\n========================================\n";
echo "KẾT QUẢ:\n";
echo "Thông tin đăng nhập:\n";
echo "Username: admin\n";
echo "Password: admin123\n";
echo "\nTruy cập: http://localhost:8082/admin/login.php\n";
echo "========================================\n";

echo "</pre>";
echo "<p><a href='login.php'>← Quay lại trang đăng nhập</a></p>";
?>

