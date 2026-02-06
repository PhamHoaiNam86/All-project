<?php
/**
 * Xử lý callback từ VNPay sau khi thanh toán
 */
session_start();

include '../../../backend/config/database.php';
require_once '../../../backend/vnpay/VnpayHelper.php';

// Lấy các tham số từ VNPay
$vnp_Params = $_GET;

// Khởi tạo VNPay Helper
$baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];
$returnUrl = $baseUrl . dirname($_SERVER['PHP_SELF']) . '/vnpay_return.php';
$vnpay = new VnpayHelper($returnUrl);

// Xác thực checksum
$isValidSignature = $vnpay->validateSignature($vnp_Params);

// Lấy thông tin response
$responseCode = $vnp_Params['vnp_ResponseCode'] ?? '';
$order_id = $vnp_Params['vnp_TxnRef'] ?? '';
$transactionId = $vnp_Params['vnp_TransactionNo'] ?? '';
$amount = isset($vnp_Params['vnp_Amount']) ? $vnp_Params['vnp_Amount'] / 100 : 0; // VNPay trả về số tiền nhân 100

$responseInfo = $vnpay->getResponseMessage($responseCode);

// Kiểm tra đơn hàng có tồn tại không
$stmt = $mysqli->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    $_SESSION['payment_error'] = 'Không tìm thấy đơn hàng';
    header("Location: thanhtoan.php");
    exit;
}

// Xử lý kết quả thanh toán
if ($isValidSignature && $responseInfo['success']) {
    // Thanh toán thành công
    
    // Kiểm tra số tiền có khớp không
    if ($amount != $order['total_amount']) {
        $_SESSION['payment_error'] = 'Số tiền thanh toán không khớp';
        header("Location: thanhtoan.php");
        exit;
    }
    
    // Cập nhật trạng thái đơn hàng
    $stmt = $mysqli->prepare("UPDATE orders SET order_status = ?, payment_status = ?, vnp_transaction_id = ? WHERE id = ?");
    $order_status = 'Confirmed';
    $payment_status = 'Paid';
    $stmt->bind_param("sssi", $order_status, $payment_status, $transactionId, $order_id);
    $stmt->execute();
    $stmt->close();
    
    // Xóa giỏ hàng sau khi thanh toán thành công
    if (isset($_SESSION['cart'])) {
        unset($_SESSION['cart']);
    }
    
    // Xóa thông tin đơn hàng tạm
    unset($_SESSION['pending_order_id']);
    unset($_SESSION['pending_order_info']);
    
    // Lưu thông tin thành công
    $_SESSION['payment_status'] = 'success';
    $_SESSION['order_id'] = $order_id;
    
    // Chuyển hướng đến trang thành công
    header("Location: thanhtoanthanhcong.php");
    exit;
} else {
    // Thanh toán thất bại
    
    // Xóa order_items và đơn hàng nếu thanh toán thất bại
    $stmt = $mysqli->prepare("DELETE FROM order_items WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $stmt->close();
    
    // Cập nhật trạng thái đơn hàng
    $stmt = $mysqli->prepare("UPDATE orders SET order_status = ?, payment_status = ? WHERE id = ?");
    $order_status = 'Cancelled';
    $payment_status = 'Failed';
    $stmt->bind_param("ssi", $order_status, $payment_status, $order_id);
    $stmt->execute();
    $stmt->close();
    
    // Lưu thông tin lỗi
    $_SESSION['payment_error'] = $responseInfo['message'] ?? 'Thanh toán thất bại';
    $_SESSION['payment_status'] = 'failed';
    
    // Xóa thông tin đơn hàng tạm
    unset($_SESSION['pending_order_id']);
    unset($_SESSION['pending_order_info']);
    
    // Chuyển hướng về trang thanh toán
    header("Location: thanhtoan.php");
    exit;
}

$mysqli->close();

