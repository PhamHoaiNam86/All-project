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

// Lấy thông tin từ POST
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($product_id <= 0 || $quantity <= 0) {
    $_SESSION['cart_error'] = 'Thông tin không hợp lệ!';
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
    exit;
}

// Kiểm tra sản phẩm có tồn tại và còn hàng không
$stmt = $pdo->prepare("SELECT id, name, price, stock, image FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    $_SESSION['cart_error'] = 'Sản phẩm không tồn tại!';
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
    exit;
}

// Kiểm tra số lượng tồn kho
if ($product['stock'] < $quantity) {
    $_SESSION['cart_error'] = 'Số lượng sản phẩm không đủ! Chỉ còn ' . $product['stock'] . ' sản phẩm.';
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
    exit;
}

// Kiểm tra xem sản phẩm đã có trong giỏ hàng chưa
if (isset($_SESSION['cart'][$product_id])) {
    // Cập nhật số lượng
    $new_quantity = $_SESSION['cart'][$product_id]['quantity'] + $quantity;
    
    // Kiểm tra lại tồn kho
    if ($product['stock'] < $new_quantity) {
        $_SESSION['cart_error'] = 'Số lượng sản phẩm không đủ! Chỉ còn ' . $product['stock'] . ' sản phẩm.';
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
        exit;
    }
    
    $_SESSION['cart'][$product_id]['quantity'] = $new_quantity;
} else {
    // Thêm mới vào giỏ hàng
    $_SESSION['cart'][$product_id] = [
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => $product['image'],
        'quantity' => $quantity
    ];
}

$_SESSION['cart_success'] = 'Đã thêm sản phẩm vào giỏ hàng!';
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit;
?>


