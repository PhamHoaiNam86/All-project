<?php
/**
 * File kiểm tra đăng nhập admin
 */
session_start();

require_once '../config.php';

// Kiểm tra nếu đã đăng nhập
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Lấy thông tin admin từ session
$admin_id = $_SESSION['admin_id'] ?? null;
$admin_username = $_SESSION['admin_username'] ?? null;

// Kiểm tra lại thông tin admin trong database
if ($admin_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT id, username FROM admins WHERE id = ?");
        $stmt->execute([$admin_id]);
        $admin = $stmt->fetch();
        
        if (!$admin) {
            // Admin không tồn tại, đăng xuất
            session_destroy();
            header('Location: login.php');
            exit;
        }
    } catch (PDOException $e) {
        // Lỗi database, đăng xuất
        session_destroy();
        header('Location: login.php');
        exit;
    }
}
?>


