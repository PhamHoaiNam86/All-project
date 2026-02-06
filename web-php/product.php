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

// Lấy ID sản phẩm
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productId <= 0) {
    header('Location: index.php');
    exit;
}

// Lấy thông tin sản phẩm
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Cửa hàng quần áo</title>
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
        <a href="index.php" class="back-link">← Quay lại danh sách</a>
        
        <div class="product-detail">
            <div class="product-image-large">
                <?php if ($product['image']): ?>
                    <img src="uploads/images/<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'500\' height=\'500\'%3E%3Crect fill=\'%23ddd\' width=\'500\' height=\'500\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'24\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\'%3EẢnh sản phẩm%3C/text%3E%3C/svg%3E'">
                <?php else: ?>
                    <div class="placeholder-image-large">Ảnh sản phẩm</div>
                <?php endif; ?>
            </div>
            
            <div class="product-details">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="category-badge"><?php echo htmlspecialchars($product['category_name'] ?? 'Chưa phân loại'); ?></p>
                
                <div class="price-large">
                    <?php echo number_format($product['price'], 0, ',', '.'); ?> đ
                </div>
                
                <div class="stock-info">
                    <strong>Tình trạng:</strong> 
                    <?php if ($product['stock'] > 0): ?>
                        <span class="in-stock">Còn hàng (<?php echo $product['stock']; ?> sản phẩm)</span>
                    <?php else: ?>
                        <span class="out-of-stock">Hết hàng</span>
                    <?php endif; ?>
                </div>
                
                <div class="description-full">
                    <h3>Mô tả sản phẩm</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>
                
                <div class="product-actions">
                    <?php if ($product['stock'] > 0): ?>
                        <form method="POST" action="add_to_cart.php" class="add-to-cart-form">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <div class="quantity-selector">
                                <label for="quantity">Số lượng:</label>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="quantity-input">
                            </div>
                            <button type="submit" class="btn-add-cart">
                                Thêm vào giỏ hàng
                            </button>
                        </form>
                    <?php else: ?>
                        <button class="btn-add-cart" disabled>Hết hàng</button>
                    <?php endif; ?>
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

