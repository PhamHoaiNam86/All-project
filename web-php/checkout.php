<?php
session_start();
require_once 'config.php';

// Tạo database nếu chưa tồn tại
createDatabaseIfNotExists();

// Kết nối database
$pdo = getDBConnection();

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

// Lấy thông tin sản phẩm từ database
$cart_items = [];
$total = 0;

foreach ($_SESSION['cart'] as $product_id => $item) {
    $stmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if ($product) {
        $item['price'] = $product['price'];
        $item['stock'] = $product['stock'];
        
        // Kiểm tra số lượng
        if ($item['quantity'] > $product['stock']) {
            $item['quantity'] = $product['stock'];
        }
        
        $item['subtotal'] = $item['price'] * $item['quantity'];
        $total += $item['subtotal'];
        $cart_items[] = $item;
    }
}

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

$error = '';
$success = '';
$customer_name = '';
$customer_phone = '';
$customer_email = '';
$customer_address = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $customer_phone = trim($_POST['customer_phone'] ?? '');
    $customer_email = trim($_POST['customer_email'] ?? '');
    $customer_address = trim($_POST['customer_address'] ?? '');
    
    if (empty($customer_name)) {
        $error = 'Vui lòng nhập họ tên!';
    } elseif (empty($customer_phone)) {
        $error = 'Vui lòng nhập số điện thoại!';
    } elseif (empty($customer_address)) {
        $error = 'Vui lòng nhập địa chỉ!';
    } else {
        try {
            // Bắt đầu transaction
            $pdo->beginTransaction();
            
            // Tạo đơn hàng
            $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_phone, customer_email, customer_address, total_amount, status) VALUES (?, ?, ?, ?, ?, 'completed')");
            $stmt->execute([$customer_name, $customer_phone, $customer_email ?: null, $customer_address, $total]);
            $order_id = $pdo->lastInsertId();
            
            // Thêm chi tiết đơn hàng và cập nhật tồn kho
            foreach ($cart_items as $item) {
                // Thêm chi tiết đơn hàng
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$order_id, $item['id'], $item['name'], $item['quantity'], $item['price']]);
                
                // Cập nhật tồn kho
                $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$item['quantity'], $item['id']]);
            }
            
            // Commit transaction
            $pdo->commit();
            
            // Xóa giỏ hàng
            $_SESSION['cart'] = [];
            $_SESSION['order_success'] = true;
            $_SESSION['order_id'] = $order_id;
            
            header('Location: order_success.php');
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Lỗi khi đặt hàng: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - Cửa hàng quần áo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Cửa hàng quần áo</h1>
            <nav>
                <a href="index.php">Trang chủ</a>
                <a href="cart.php">Giỏ hàng</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Thanh toán</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="checkout-container">
            <div class="checkout-form-section">
                <h3>Thông tin khách hàng</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="customer_name">Họ và tên <span class="required">*</span>:</label>
                        <input type="text" id="customer_name" name="customer_name" 
                               value="<?php echo htmlspecialchars($customer_name); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="customer_phone">Số điện thoại <span class="required">*</span>:</label>
                        <input type="tel" id="customer_phone" name="customer_phone" 
                               value="<?php echo htmlspecialchars($customer_phone); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="customer_email">Email:</label>
                        <input type="email" id="customer_email" name="customer_email" 
                               value="<?php echo htmlspecialchars($customer_email); ?>">
                    </div>

                    <div class="form-group">
                        <label for="customer_address">Địa chỉ giao hàng <span class="required">*</span>:</label>
                        <textarea id="customer_address" name="customer_address" rows="3" required><?php echo htmlspecialchars($customer_address); ?></textarea>
                    </div>

                    <div class="form-actions">
                        <a href="cart.php" class="btn-cancel">← Quay lại giỏ hàng</a>
                        <button type="submit" class="btn-submit">Đặt hàng</button>
                    </div>
                </form>
            </div>

            <div class="checkout-summary">
                <h3>Đơn hàng của bạn</h3>
                <div class="order-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="order-item">
                            <div class="order-item-info">
                                <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                <span><?php echo $item['quantity']; ?> x <?php echo number_format($item['price'], 0, ',', '.'); ?> đ</span>
                            </div>
                            <div class="order-item-total">
                                <?php echo number_format($item['subtotal'], 0, ',', '.'); ?> đ
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="order-total">
                    <strong>Tổng tiền: <span class="total-price"><?php echo number_format($total, 0, ',', '.'); ?> đ</span></strong>
                </div>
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

