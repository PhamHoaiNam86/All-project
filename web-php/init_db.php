<?php
/**
 * Script khởi tạo database
 * Chạy file này một lần để tạo database và bảng
 */
require_once 'config.php';

echo "Đang tạo database...\n";

// Tạo database nếu chưa tồn tại
createDatabaseIfNotExists();

// Kết nối database
$pdo = getDBConnection();

// Đọc file SQL
$sql = file_get_contents('database.sql');

// Loại bỏ phần CREATE DATABASE và USE (đã được xử lý)
$sql = preg_replace('/CREATE DATABASE.*?;/i', '', $sql);
$sql = preg_replace('/USE.*?;/i', '', $sql);

// Chia nhỏ các câu lệnh SQL
$statements = array_filter(array_map('trim', explode(';', $sql)));

echo "Đang tạo các bảng...\n";

foreach ($statements as $statement) {
    if (!empty($statement)) {
        try {
            $pdo->exec($statement);
            echo "✓ Đã thực thi câu lệnh SQL\n";
        } catch (PDOException $e) {
            // Bỏ qua lỗi nếu bảng đã tồn tại
            if (strpos($e->getMessage(), 'already exists') === false) {
                echo "⚠ Lỗi: " . $e->getMessage() . "\n";
            }
        }
    }
}

echo "\n✓ Hoàn tất! Database đã được khởi tạo.\n";
echo "Bạn có thể truy cập website tại: http://localhost:8082\n";
?>


