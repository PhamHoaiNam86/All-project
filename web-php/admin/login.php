<?php
session_start();
require_once '../config.php';

// Tạo database và bảng nếu chưa có
createDatabaseIfNotExists();
$pdo = getDBConnection();

// Tự động tạo bảng admins nếu chưa có
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    
    // Kiểm tra xem đã có admin chưa
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM admins");
    $result = $stmt->fetch();
    
    // Nếu chưa có admin nào, tạo admin mặc định
    if ($result['count'] == 0) {
        $password = 'admin123';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admins (username, password, email) VALUES (?, ?, ?)");
        $stmt->execute(['admin', $hashed_password, 'admin@example.com']);
    }
} catch (PDOException $e) {
    // Bỏ qua lỗi nếu bảng đã tồn tại
}

// Nếu đã đăng nhập, chuyển về trang admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Vui lòng nhập đầy đủ thông tin!';
    } else {
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();
            
            if ($admin) {
                // Kiểm tra mật khẩu
                if (password_verify($password, $admin['password'])) {
                    // Đăng nhập thành công
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    header('Location: index.php');
                    exit;
                } else {
                    $error = 'Mật khẩu không đúng!';
                }
            } else {
                $error = 'Tên đăng nhập không tồn tại!';
            }
        } catch (PDOException $e) {
            $error = 'Lỗi kết nối database: ' . $e->getMessage();
            // Debug: Hiển thị thông tin lỗi chi tiết (chỉ trong môi trường development)
            if (isset($_GET['debug'])) {
                $error .= '<br><small>Chi tiết: ' . htmlspecialchars($e->getMessage()) . '</small>';
            }
        } catch (Exception $e) {
            $error = 'Lỗi: ' . $e->getMessage();
        }
    }
}

// Nếu có tham số ?reset=1, reset lại mật khẩu admin
if (isset($_GET['reset']) && $_GET['reset'] == '1') {
    try {
        $password = 'admin123';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
        $stmt->execute([$hashed_password, 'admin']);
        $success_msg = 'Đã reset mật khẩu admin thành công! Username: admin, Password: admin123';
    } catch (PDOException $e) {
        $error = 'Lỗi khi reset mật khẩu: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <h1>Đăng nhập Admin</h1>
            
            <?php if (isset($success_msg)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Tên đăng nhập:</label>
                    <input type="text" id="username" name="username" required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password">Mật khẩu:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn-login">Đăng nhập</button>
            </form>
            
            <div class="login-info">
                <p><strong>Thông tin đăng nhập mặc định:</strong></p>
                <p>Tên đăng nhập: <code>admin</code></p>
                <p>Mật khẩu: <code>admin123</code></p>
                <p style="margin-top: 1rem;">
                    <a href="?reset=1" style="color: #667eea; text-decoration: underline;">Reset mật khẩu về mặc định</a>
                </p>
                <p style="margin-top: 1rem;">
                    <a href="debug_login.php" style="color: #e74c3c; text-decoration: underline;" target="_blank">🔍 Kiểm tra lỗi đăng nhập (Debug)</a>
                </p>
            </div>
            
            <div class="back-link">
                <a href="../index.php">← Về trang chủ</a>
            </div>
        </div>
    </div>
</body>
</html>

