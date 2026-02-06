<?php
session_start();

if (!isset($_SESSION['order_success']) || !$_SESSION['order_success']) {
    header('Location: index.php');
    exit;
}

$order_id = $_SESSION['order_id'] ?? 0;
unset($_SESSION['order_success']);
unset($_SESSION['order_id']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng thành công - Cửa hàng quần áo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Cửa hàng quần áo</h1>
            <nav>
                <a href="index.php">Trang chủ</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="order-success">
            <div class="success-icon">✓</div>
            <h2>Đặt hàng thành công!</h2>
            <p>Cảm ơn bạn đã mua sắm tại cửa hàng của chúng tôi.</p>
            <?php if ($order_id): ?>
                <p><strong>Mã đơn hàng: #<?php echo $order_id; ?></strong></p>
            <?php endif; ?>
            <p>Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất để xác nhận đơn hàng.</p>
            <div class="success-actions">
                <a href="index.php" class="btn-continue-shopping">Tiếp tục mua sắm</a>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Cửa hàng quần áo. Tất cả quyền được bảo lưu.</p>
        </div>
    </footer>
</body>
</html>

