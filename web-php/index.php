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

// Lấy danh sách sản phẩm
$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
$products = $stmt->fetchAll();

// Lấy danh sách danh mục
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cửa hàng quần áo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Cửa hàng quần áo</h1>
            <nav>
                <a href="index.php">Trang chủ</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="index.php?category=<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></a>
                <?php endforeach; ?>
                <a href="cart.php" class="cart-link">Giỏ hàng 
                    <?php if (count($_SESSION['cart']) > 0): ?>
                        <span class="cart-count">(<?php echo count($_SESSION['cart']); ?>)</span>
                    <?php endif; ?>
                </a>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php if (isset($_SESSION['cart_success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['cart_success']); unset($_SESSION['cart_success']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['cart_error'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($_SESSION['cart_error']); unset($_SESSION['cart_error']); ?></div>
        <?php endif; ?>
        
        <h2>Danh sách sản phẩm</h2>
        
        <?php if (isset($_GET['category'])): ?>
            <?php
            $categoryId = (int)$_GET['category'];
            $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? ORDER BY p.created_at DESC");
            $stmt->execute([$categoryId]);
            $products = $stmt->fetchAll();
            ?>
        <?php endif; ?>

        <div class="products-grid">
            <?php if (empty($products)): ?>
                <p class="no-products">Chưa có sản phẩm nào.</p>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if ($product['image']): ?>
                                <img src="uploads/images/<?php echo htmlspecialchars($product['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'300\'%3E%3Crect fill=\'%23ddd\' width=\'300\' height=\'300\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'18\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\'%3EẢnh sản phẩm%3C/text%3E%3C/svg%3E'">
                            <?php else: ?>
                                <div class="placeholder-image">Ảnh sản phẩm</div>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="category"><?php echo htmlspecialchars($product['category_name'] ?? 'Chưa phân loại'); ?></p>
                            <p class="description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                            <div class="product-footer">
                                <span class="price"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</span>
                                <span class="stock">Còn: <?php echo $product['stock']; ?> sản phẩm</span>
                            </div>
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-view">Xem chi tiết</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Cửa hàng quần áo. Tất cả quyền được bảo lưu.</p>
        </div>
    </footer>
</body>
</html>
