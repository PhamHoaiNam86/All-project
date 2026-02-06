<?php
/**
 * Xử lý tạo thanh toán VNPay
 */
session_start();

include '../../../backend/config/database.php';
require_once '../../../backend/vnpay/VnpayHelper.php';

// Kiểm tra giỏ hàng có trống không
if (empty($_SESSION['cart'])) {
    header("Location: giohang.php");
    exit;
}

// Lấy thông tin từ session (đã được lưu từ thanhtoan.php)
if (!isset($_SESSION['vnpay_order_data'])) {
    header("Location: thanhtoan.php");
    exit;
}

$order_data = $_SESSION['vnpay_order_data'];
$name = $order_data['name'] ?? '';
$email = $order_data['email'] ?? '';
$phone = $order_data['phone'] ?? '';
$address = $order_data['address'] ?? '';
$note = $order_data['note'] ?? '';
$shipping_method = $order_data['shipping_method'] ?? '';

// Xóa dữ liệu tạm sau khi lấy
unset($_SESSION['vnpay_order_data']);

// Validate thông tin
if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($shipping_method)) {
    $_SESSION['payment_error'] = 'Vui lòng điền đầy đủ thông tin';
    header("Location: thanhtoan.php");
    exit;
}

// Tính tổng giỏ hàng
$total_cart = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_cart += $item['price'] * $item['quantity'];
}

// Tính phí vận chuyển
$shipping_fee = 0;
if ($shipping_method === 'Standard') {
    $shipping_fee = 20000;
} elseif ($shipping_method === 'Express') {
    $shipping_fee = 40000;
}

$total_payment = $total_cart + $shipping_fee;

// Lưu thông tin đơn hàng vào database với trạng thái Pending
$stmt = $mysqli->prepare("INSERT INTO orders (customer_name, email, phone, shipping_address, order_note, order_status, total_amount, payment_method, shipping_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$order_status = 'Pending';
$payment_method = 'VNPay';
$stmt->bind_param("ssssssdss", $name, $email, $phone, $address, $note, $order_status, $total_payment, $payment_method, $shipping_method);

if (!$stmt->execute()) {
    $_SESSION['payment_error'] = 'Có lỗi xảy ra khi tạo đơn hàng';
    header("Location: thanhtoan.php");
    exit;
}

$order_id = $stmt->insert_id;
$stmt->close();

// Lưu chi tiết đơn hàng vào database
foreach ($_SESSION['cart'] as $item) {
    $stmt_item = $mysqli->prepare("INSERT INTO order_items (order_id, product_name, product_size, quantity, price, total_price) VALUES (?, ?, ?, ?, ?, ?)");
    $total_item_price = $item['price'] * $item['quantity'];
    $stmt_item->bind_param("issdss", $order_id, $item['name'], $item['size'], $item['quantity'], $item['price'], $total_item_price);
    $stmt_item->execute();
    $stmt_item->close();
}

// Lưu thông tin đơn hàng vào session để sử dụng sau khi thanh toán thành công
$_SESSION['pending_order_id'] = $order_id;
$_SESSION['pending_order_info'] = [
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'address' => $address,
    'note' => $note,
    'shipping_method' => $shipping_method,
    'total_payment' => $total_payment
];

// Tạo URL callback
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$scriptPath = dirname($_SERVER['SCRIPT_NAME']);
$returnUrl = $protocol . "://" . $host . $scriptPath . "/vnpay_return.php";

// Khởi tạo VNPay Helper
$vnpay = new VnpayHelper($returnUrl);

// Tạo thông tin đơn hàng
$order_info = "Thanh toan don hang #" . $order_id;

// Tạo URL thanh toán VNPay
$paymentUrl = $vnpay->createPaymentUrl([
    'order_id' => $order_id,
    'amount' => $total_payment,
    'order_info' => $order_info,
    'order_type' => 'other',
    'locale' => 'vn'
]);

// Chuyển hướng đến VNPay
header("Location: " . $paymentUrl);
exit;

