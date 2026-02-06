<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['tk'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* GIỎ HÀNG */
        .cart-container {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            max-width: 1100px;
            margin: 76px auto 0 auto;
        }

        .breadcrumb a {
            height: 10px;
            font-size: 16px;
            margin-bottom: 20px;
            color: #777;
            cursor: pointer;
            transition: color 0s;
            text-decoration: none;
        }

        .breadcrumb {
            width: 100%;
            margin-bottom: 10px;
            margin-top: 20px;
            color: black;
        }

        .breadcrumb a:hover {
            color: #2196f3;
        }

        .cart-main {
            flex: 2;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .cart-main h2 {
            margin-bottom: 20px;
        }

        .cart-main h3 {
            margin-bottom: 30px;
        }

        .cart-main p {
            font-size: 18px;
            margin-bottom: 10px;
            color: #555;
        }

        .buy-btn {
            background-color: #fbfbfbff;
            color: #000000ff;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            transition: color 0.3s, background-color 0.3s;
        }

        .buy-btn:hover {
            background-color: black;
            color: white;
        }

        .cart-sidebar {
            flex: 1;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
        }

        .cart-sidebar h3 {
            margin-bottom: 15px;
        }

        .cart-sidebar input,
        .cart-sidebar select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .voucher-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .voucher-box input {
            flex: 1;
        }

        .voucher-box button {
            background: #002f87;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
        }

        .cart-sidebar label {
            display: block;
            margin-bottom: 10px;
        }

        .checkout-btn {
            width: 100%;
            padding: 15px;
            background: #007bff;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
        }
    </style>
    <!-- Font Awesome CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <!-- GIỎ HÀNG -->
    <div class="cart-container">
        <nav class="breadcrumb"><a href="maincustomer.php">Trang chủ</a> / Giỏ hàng</nav>
        <!-- Giỏ hàng -->
        <div class="cart-main">
            <h2> Giỏ hàng của bạn</h2>
            <h3>Giỏ hàng của bạn không có sản phẩm nào!</h3>
            <img src="shopping_cart.png" alt="Shopping Image" width="200px" height="200px">
            <p>Let go shopping!</p>
            <button class="buy-btn" onclick="window.location.href='aothun.php'">Mua sắm ngay!</button>
        </div>

        <!-- Thông tin đơn hàng -->
        <div class="cart-sidebar">
            <h3>📦 Thông tin nhận hàng</h3>
            <input type="text" placeholder="Họ và tên">
            <input type="text" placeholder="Số điện thoại">
            <input type="text" placeholder="Địa chỉ nhận hàng">

            <select>
                <option>Chọn tỉnh/thành phố</option>
            </select>
            <select>
                <option>Chọn quận/huyện</option>
            </select>

            <!-- Mã giảm giá -->
            <div class="voucher-box">
                <input type="text" placeholder="Nhập mã giảm giá">
                <button>Áp dụng</button>
            </div>

            <!-- Thanh toán -->
            <h3>💳 Phương thức thanh toán</h3>
            <label><input type="radio" name="payment" checked> COD (Khi nhận hàng)</label>
            <label><input type="radio" name="payment"> VNPay</label>
            <label><input type="radio" name="payment"> MoMo</label>

            <button class="checkout-btn">Thanh toán</button>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>

</html>