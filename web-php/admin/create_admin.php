<?php
/**
 * Script tạo lại tài khoản admin
 * Chạy file này để tạo hoặc reset tài khoản admin
 */
$config_path = __DIR__ . '/../config.php';
if (file_exists($config_path)) {
    require_once $config_path;
} else {
    die("Không tìm thấy file config.php. Vui lòng chạy script từ thư mục admin/\n");
}

// Tạo database nếu chưa tồn tại
createDatabaseIfNotExists();

// Kết nối database
$pdo = getDBConnection();

// Tạo bảng admins nếu chưa tồn tại
$pdo->exec("CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// Mật khẩu: admin123
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Kiểm tra xem admin đã tồn tại chưa
$stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
$stmt->execute(['admin']);
$existing = $stmt->fetch();

if ($existing) {
    // Cập nhật mật khẩu
    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
    $stmt->execute([$hashed_password, 'admin']);
    echo "✓ Đã cập nhật mật khẩu admin thành công!\n";
} else {
    // Tạo mới admin
    $stmt = $pdo->prepare("INSERT INTO admins (username, password, email) VALUES (?, ?, ?)");
    $stmt->execute(['admin', $hashed_password, 'admin@example.com']);
    echo "✓ Đã tạo tài khoản admin thành công!\n";
}

echo "\n";
echo "Thông tin đăng nhập:\n";
echo "Username: admin\n";
echo "Password: admin123\n";
echo "\n";
echo "Bạn có thể đăng nhập tại: http://localhost:8082/admin/login.php\n";
?>

