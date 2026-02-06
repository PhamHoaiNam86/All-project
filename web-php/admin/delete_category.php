<?php
require_once 'auth.php';

$pdo = getDBConnection();

$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($category_id <= 0) {
    header('Location: categories.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$category_id]);
$category = $stmt->fetch();

if (!$category) {
    header('Location: categories.php');
    exit;
}

// Kiểm tra số sản phẩm
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
$stmt->execute([$category_id]);
$product_count = $stmt->fetch()['count'];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    if ($product_count > 0) {
        $error = "Không thể xóa danh mục này vì còn $product_count sản phẩm!";
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$category_id]);
            header('Location: categories.php?delete=success');
            exit;
        } catch (PDOException $e) {
            $error = "Lỗi khi xóa danh mục: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xóa danh mục - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <h1>Xóa danh mục</h1>
            <div class="admin-info">
                <span>Xin chào, <strong><?php echo htmlspecialchars($admin_username); ?></strong></span>
                <a href="logout.php" class="btn-logout">Đăng xuất</a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="breadcrumb">
            <a href="categories.php">← Quay lại danh sách</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($product_count > 0): ?>
            <div class="alert alert-error">
                Không thể xóa danh mục này vì còn <strong><?php echo $product_count; ?></strong> sản phẩm thuộc danh mục này!
            </div>
        <?php endif; ?>

        <div class="delete-confirm">
            <div class="warning-box">
                <h2>Cảnh báo!</h2>
                <p>Bạn có chắc chắn muốn xóa danh mục này không? Hành động này không thể hoàn tác.</p>
            </div>

            <div class="product-preview">
                <h3>Thông tin danh mục sẽ bị xóa:</h3>
                <div class="preview-item">
                    <strong>Tên:</strong> <?php echo htmlspecialchars($category['name']); ?>
                </div>
                <div class="preview-item">
                    <strong>Mô tả:</strong> <?php echo htmlspecialchars($category['description'] ?? 'Không có'); ?>
                </div>
                <div class="preview-item">
                    <strong>Số sản phẩm:</strong> <?php echo $product_count; ?>
                </div>
            </div>

            <form method="POST" action="" class="delete-form">
                <input type="hidden" name="confirm_delete" value="1">
                <div class="form-actions">
                    <button type="submit" class="btn-delete-confirm" <?php echo $product_count > 0 ? 'disabled' : ''; ?>>Xác nhận xóa</button>
                    <a href="categories.php" class="btn-cancel">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>

