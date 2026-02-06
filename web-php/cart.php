<?php
session_start();
require_once 'config.php';

// Tạo database nếu chưa tồn tại
createDatabaseIfNotExists();

// Kết nối database
$pdo = getDBConnection();

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Lấy thông tin sản phẩm từ database để đảm bảo giá và tồn kho chính xác
$cart_items = [];
$total = 0;

foreach ($_SESSION['cart'] as $product_id => $item) {
    $stmt = $pdo->prepare("SELECT id, name, price, stock, image FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if ($product) {
        // Cập nhật giá từ database
        $item['price'] = $product['price'];
        $item['stock'] = $product['stock'];
        $item['image'] = $product['image'];
        
        // Kiểm tra số lượng không vượt quá tồn kho
        if ($item['quantity'] > $product['stock']) {
            $item['quantity'] = $product['stock'];
            $_SESSION['cart'][$product_id]['quantity'] = $product['stock'];
        }
        
        $item['subtotal'] = $item['price'] * $item['quantity'];
        $total += $item['subtotal'];
        $cart_items[] = $item;
    } else {
        // Sản phẩm không còn tồn tại, xóa khỏi giỏ hàng
        unset($_SESSION['cart'][$product_id]);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - Cửa hàng quần áo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Cửa hàng quần áo</h1>
            <nav>
                <a href="index.php">Trang chủ</a>
                <a href="cart.php" class="cart-link">Giỏ hàng 
                    <?php if (count($_SESSION['cart']) > 0): ?>
                        <span class="cart-count">(<?php echo count($_SESSION['cart']); ?>)</span>
                    <?php endif; ?>
                </a>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Giỏ hàng của bạn</h2>
        
        <?php if (isset($_SESSION['cart_success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['cart_success']); unset($_SESSION['cart_success']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['cart_error'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($_SESSION['cart_error']); unset($_SESSION['cart_error']); ?></div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <p>Giỏ hàng của bạn đang trống.</p>
                <a href="index.php" class="btn-continue-shopping">Tiếp tục mua sắm</a>
            </div>
        <?php else: ?>
            <div class="cart-container">
                <div class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                                <tr>
                                    <td class="product-info">
                                        <div class="product-cart-image">
                                            <?php if ($item['image']): ?>
                                                <img src="uploads/images/<?php echo htmlspecialchars($item['image']); ?>" 
                                                     alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                     onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'80\' height=\'80\'%3E%3Crect fill=\'%23ddd\' width=\'80\' height=\'80\'/%3E%3C/svg%3E'">
                                            <?php else: ?>
                                                <div class="no-image-small">No image</div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="product-cart-name">
                                            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                            <?php if ($item['quantity'] > $item['stock']): ?>
                                                <small style="color: #e74c3c;">Chỉ còn <?php echo $item['stock']; ?> sản phẩm</small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="price"><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                                    <td>
                                        <form method="POST" action="update_cart.php" class="quantity-form">
                                            <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                                   min="1" max="<?php echo $item['stock']; ?>" 
                                                   class="quantity-input" 
                                                   onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td class="price"><?php echo number_format($item['subtotal'], 0, ',', '.'); ?> đ</td>
                                    <td>
                                        <a href="remove_from_cart.php?id=<?php echo $item['id']; ?>" 
                                           class="btn-remove" 
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">
                                            🗑️ Xóa
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="cart-summary">
                    <h3>Tổng kết đơn hàng</h3>
                    <div class="summary-row">
                        <span>Tổng tiền:</span>
                        <strong class="total-price"><?php echo number_format($total, 0, ',', '.'); ?> đ</strong>
                    </div>
                    <div class="cart-actions">
                        <a href="index.php" class="btn-continue-shopping">← Tiếp tục mua sắm</a>
                        <a href="checkout.php" class="btn-checkout">Thanh toán →</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Cửa hàng quần áo. Tất cả quyền được bảo lưu.</p>
        </div>
    </footer>
</body>
</html>

