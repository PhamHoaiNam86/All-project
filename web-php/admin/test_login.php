<?php
/**
 * Script test đăng nhập admin
 */
$config_path = __DIR__ . '/../config.php';
if (file_exists($config_path)) {
    require_once $config_path;
} else {
    die("Không tìm thấy file config.php.\n");
}

// Tạo database nếu chưa tồn tại
createDatabaseIfNotExists();

// Kết nối database
$pdo = getDBConnection();

// Kiểm tra admin
$stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username = ?");
$stmt->execute(['admin']);
$admin = $stmt->fetch();

if ($admin) {
    echo "Tìm thấy admin:\n";
    echo "ID: " . $admin['id'] . "\n";
    echo "Username: " . $admin['username'] . "\n";
    echo "Password hash: " . substr($admin['password'], 0, 20) . "...\n\n";
    
    // Test mật khẩu
    $test_password = 'admin123';
    if (password_verify($test_password, $admin['password'])) {
        echo "✓ Mật khẩu 'admin123' KHỚP!\n";
    } else {
        echo "✗ Mật khẩu 'admin123' KHÔNG khớp!\n";
        echo "Đang tạo lại mật khẩu...\n";
        
        $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
        $stmt->execute([$new_hash, 'admin']);
        echo "✓ Đã cập nhật mật khẩu mới!\n";
        
        // Test lại
        if (password_verify($test_password, $new_hash)) {
            echo "✓ Mật khẩu mới hoạt động!\n";
        }
    }
} else {
    echo "Không tìm thấy admin! Đang tạo mới...\n";
    $password = 'admin123';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO admins (username, password, email) VALUES (?, ?, ?)");
    $stmt->execute(['admin', $hashed_password, 'admin@example.com']);
    echo "✓ Đã tạo admin mới!\n";
}

echo "\nThông tin đăng nhập:\n";
echo "Username: admin\n";
echo "Password: admin123\n";
?>


