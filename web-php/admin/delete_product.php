<?php
require_once 'auth.php';

$pdo = getDBConnection();

// Lấy ID sản phẩm
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header('Location: index.php');
    exit;
}

// Lấy thông tin sản phẩm
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php');
    exit;
}

// Xử lý xóa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        header('Location: index.php?delete=success');
        exit;
    } catch (PDOException $e) {
        $error = "Lỗi khi xóa sản phẩm: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xóa sản phẩm - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <h1>Xóa sản phẩm</h1>
            <div class="admin-info">
                <span>Xin chào, <strong><?php echo htmlspecialchars($admin_username); ?></strong></span>
                <a href="logout.php" class="btn-logout">Đăng xuất</a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="breadcrumb">
            <a href="index.php">← Quay lại danh sách</a>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="delete-confirm">
            <div class="warning-box">
                <h2>Cảnh báo!</h2>
                <p>Bạn có chắc chắn muốn xóa sản phẩm này không? Hành động này không thể hoàn tác.</p>
            </div>

            <div class="product-preview">
                <h3>Thông tin sản phẩm sẽ bị xóa:</h3>
                <div class="preview-item">
                    <strong>Tên:</strong> <?php echo htmlspecialchars($product['name']); ?>
                </div>
                <div class="preview-item">
                    <strong>Giá:</strong> <?php echo number_format($product['price'], 0, ',', '.'); ?> đ
                </div>
                <div class="preview-item">
                    <strong>Tồn kho:</strong> <?php echo $product['stock']; ?> sản phẩm
                </div>
            </div>

            <form method="POST" action="" class="delete-form">
                <input type="hidden" name="confirm_delete" value="1">
                <div class="form-actions">
                    <button type="submit" class="btn-delete-confirm">Xác nhận xóa</button>
                    <a href="index.php" class="btn-cancel">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>

