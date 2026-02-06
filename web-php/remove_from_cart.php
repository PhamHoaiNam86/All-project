<?php
session_start();

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {
    unset($_SESSION['cart'][$product_id]);
    $_SESSION['cart_success'] = 'Đã xóa sản phẩm khỏi giỏ hàng!';
}

header('Location: cart.php');
exit;
?>


