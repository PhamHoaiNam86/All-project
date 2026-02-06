<?php
    session_start(); // Khởi động phiên làm việc, giúp lưu trữ dữ liệu trong $_SESSION (giỏ hàng).

    include '../../../backend/config/database.php';

    $empty_cart = empty($_SESSION['cart']); // Kiểm tra xem giỏ hàng có trống hay không.

    $total_cart = 0; // Khởi tạo biến tổng giá trị giỏ hàng.
    if (!$empty_cart) { // Nếu giỏ hàng không trống.
        foreach ($_SESSION['cart'] as $item) { // Duyệt qua tất cả các sản phẩm trong giỏ hàng.
            $total_cart += $item['price'] * $item['quantity']; // Tính tổng giá trị giỏ hàng (số lượng x giá mỗi sản phẩm).
        }
    }

    $shipping_fee = 0; // Khởi tạo phí vận chuyển mặc định.
    
    // Lấy thông báo lỗi nếu có
    $payment_error = $_SESSION['payment_error'] ?? '';
    unset($_SESSION['payment_error']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Nếu có yêu cầu POST từ biểu mẫu thanh toán.
        // Lấy các giá trị từ biểu mẫu thanh toán.
        $name = $_POST['name'] ?? ''; 
        $email = $_POST['email'] ?? ''; 
        $phone = $_POST['phone'] ?? ''; 
        $address = $_POST['address'] ?? ''; 
        $note = $_POST['note'] ?? ''; 
        $payment_method = $_POST['payment_method'] ?? ''; 
        $shipping_method = $_POST['shipping_method'] ?? ''; 

        // Tính phí vận chuyển dựa trên phương thức giao hàng.
        if ($shipping_method === 'Standard') {
            $shipping_fee = 20000; // Phí vận chuyển cho phương thức giao hàng "Nội thành".
        } elseif ($shipping_method === 'Express') {
            $shipping_fee = 40000; // Phí vận chuyển cho phương thức giao hàng "Ngoại thành".
        }

        // Kiểm tra xem các trường thông tin có bị bỏ trống hay không.
        if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($shipping_method) || empty($payment_method)) {
            $_SESSION['payment_error'] = 'Vui lòng điền đầy đủ thông tin'; // Nếu có trường bị thiếu, lưu thông báo lỗi vào phiên.
            header("Location: thanhtoan.php");
            exit;
        }
        
        // Xử lý theo phương thức thanh toán
        if ($payment_method === 'VNPay') {
            // Lưu thông tin vào session để vnpay_create.php sử dụng
            $_SESSION['vnpay_order_data'] = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'note' => $note,
                'shipping_method' => $shipping_method
            ];
            // Chuyển hướng đến trang tạo thanh toán VNPay
            header("Location: vnpay_create.php");
            exit;
        } else {
            // Xử lý thanh toán COD
            $total_payment = $total_cart + $shipping_fee; // Tính tổng số tiền thanh toán (tổng giỏ hàng + phí vận chuyển).

            // Lệnh SQL để thêm đơn hàng vào cơ sở dữ liệu.
            $stmt = $mysqli->prepare("INSERT INTO orders (customer_name, email, phone, shipping_address, order_note, order_status, total_amount, payment_method, shipping_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $order_status = 'Pending'; // Đơn hàng có trạng thái "Chờ xử lý".
            $stmt->bind_param("ssssssdss", $name, $email, $phone, $address, $note, $order_status, $total_payment, $payment_method, $shipping_method); // Ràng buộc các tham số vào câu lệnh SQL.

            if ($stmt->execute()) { // Nếu câu lệnh SQL thực thi thành công.
                $order_id = $stmt->insert_id; // Lấy ID của đơn hàng vừa thêm vào.
                $stmt->close(); // Đóng câu lệnh chuẩn.

                // Lặp qua các sản phẩm trong giỏ hàng để thêm chúng vào bảng order_items.
                foreach ($_SESSION['cart'] as $item) {
                    $stmt_item = $mysqli->prepare("INSERT INTO order_items (order_id, product_name, product_size, quantity, price, total_price) VALUES (?, ?, ?, ?, ?, ?)");
                    $total_item_price = $item['price'] * $item['quantity']; // Tính tổng giá trị của mỗi sản phẩm.
                    $stmt_item->bind_param("issdss", $order_id, $item['name'], $item['size'], $item['quantity'], $item['price'], $total_item_price); // Ràng buộc các tham số vào câu lệnh SQL.
                    $stmt_item->execute(); // Thực thi câu lệnh SQL.
                    $stmt_item->close(); // Đóng câu lệnh chuẩn.
                }

                unset($_SESSION['cart']); // Xóa giỏ hàng khỏi phiên sau khi đơn hàng được lưu.
                $_SESSION['payment_status'] = 'success'; // Đánh dấu trạng thái thanh toán thành công.
                header("Location: thanhtoanthanhcong.php"); // Chuyển hướng người dùng đến trang thanh toán thành công.
                exit;
            }
        }
    }
    $mysqli->close(); // Đóng kết nối với cơ sở dữ liệu.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="Description" content="Enter your description here"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../../assets/css/thanhtoan.css"> 
    <title>Thanh toán</title>
</head>
<body>
    <!--Start Header-->
    <?php include '../includes/header.php'; ?> <!-- Gọi tệp header.php để hiển thị phần đầu trang -->
    <!--End Header-->

    <!--Start Checkout-->
    <div class="checkout-container">
        <div class="checkout-title">
            <h2><b>THANH TOÁN</b></h2>
        </div>

        <!-- Hiển thị thông báo lỗi nếu có -->
        <?php if (!empty($payment_error)): ?>
            <div class="alert alert-danger" role="alert" style="margin: 20px auto; max-width: 800px; padding: 15px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px;">
                <strong>Lỗi:</strong> <?= htmlspecialchars($payment_error) ?>
            </div>
        <?php endif; ?>

        <!-- Kiểm tra xem giỏ hàng có trống hay không -->
        <?php if (!$empty_cart): ?>
            <form action="thanhtoan.php" method="POST"> <!-- Biểu mẫu gửi yêu cầu thanh toán -->
                <div class="checkout-content">
                    <div class="checkout-info">
                        <h3>THÔNG TIN KHÁCH HÀNG</h3>
                        <!-- Các trường thông tin của khách hàng -->
                        <label for="name">Họ và tên:</label>
                        <input type="text" id="name" name="name" placeholder="Nhập họ và tên" required>
                        
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" placeholder="Nhập địa chỉ email" required>
                        
                        <label for="phone">Số điện thoại:</label>
                        <input type="text" id="phone" name="phone" placeholder="Nhập số điện thoại"required>
                        
                        <label for="address">Địa chỉ giao hàng:</label>
                        <input type="text" id="address" name="address" placeholder="Nhập địa chỉ giao hàng" required>
                        
                        <label for="note">Ghi chú (tùy chọn):</label>
                        <textarea id="note" name="note" placeholder="Nhập ghi chú cho đơn hàng" rows="3"></textarea>
                    </div>

                    <div class="cart-info">
                        <h3>GIỎ HÀNG CỦA BẠN</h3>
                        <div class="cart-items">
                            <?php 
                            foreach ($_SESSION['cart'] as $item): 
                                $item_total = $item['price'] * $item['quantity']; // Tính tổng giá trị của sản phẩm trong giỏ hàng.
                            ?>
                            <div class="cart-item">
                                <span class="cart-item-image">
                                    <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" width="60" height="60"> <!-- Hiển thị hình ảnh sản phẩm -->
                                </span>
                                <span class="cart-item-name">
                                    <?= htmlspecialchars($item['name']) ?> (<?= htmlspecialchars($item['size']) ?>) x <?= intval($item['quantity']) ?> <!-- Hiển thị tên sản phẩm và số lượng -->
                                </span>
                                <span class="cart-item-total">
                                    <?= number_format($item_total, 0, ',', '.') ?> ₫ <!-- Hiển thị thành tiền của sản phẩm -->
                                </span>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="payment-method">
                            <h3>Phương thức thanh toán</h3>
                            <!-- Phương thức thanh toán COD -->
                            <label><input type="radio" name="payment_method" value="COD" required> Thanh toán khi nhận hàng (COD)</label><br>
                            <!-- Phương thức thanh toán VNPay -->
                            <label><input type="radio" name="payment_method" value="VNPay" required> Thanh toán qua VNPay</label><br>
                        </div>

                        <div class="shipping-method">
                            <h3>Phương thức giao hàng</h3>
                            <!-- Phương thức giao hàng Nội thành -->
                            <label>
                                <input type="radio" name="shipping_method" value="Standard" id="shipping-standard" required onchange="updateShippingFee()"> Nội thành (20.000₫)
                            </label><br>
                            <!-- Phương thức giao hàng Ngoại thành -->
                            <label>
                                <input type="radio" name="shipping_method" value="Express" id="shipping-express" onchange="updateShippingFee()"> Ngoại thành (40.000₫)
                            </label><br>
                        </div>

                        <div class="cart-total">
                            <h3>Phí vận chuyển: <span id="shipping-fee">0 ₫</span></h3> <!-- Hiển thị phí vận chuyển -->
                            <h3>Tổng tiền hàng: <?= number_format($total_cart, 0, ',', '.') ?> ₫</h3> <!-- Hiển thị tổng tiền hàng -->
                            <h3>Tổng thanh toán: <span id="total-payment"><?= number_format($total_cart, 0, ',', '.') ?> ₫</span></h3> <!-- Hiển thị tổng thanh toán (tính phí vận chuyển) -->
                        </div>
                    </div>
                </div>

                <!-- Nút thanh toán -->
                <div class="checkout-submit" href="">
                    <button type="submit">Thanh toán</button>
                </div>
            </form>
        <?php else: ?>
            <p style="text-align: center">Giỏ hàng của bạn đang trống.</p> <!-- Thông báo giỏ hàng trống -->
        <?php endif; ?>
    </div>
    <!--End Checkout-->

    <!--Start Footer-->
    <?php include '../includes/footer.php'; ?> <!-- Gọi tệp footer.php để hiển thị phần chân trang -->
    <!--End Footer-->

    <script>
        // Cập nhật phí vận chuyển và tổng thanh toán khi người dùng chọn phương thức giao hàng.
        function updateShippingFee() {
            const standardShipping = document.getElementById('shipping-standard');
            const expressShipping = document.getElementById('shipping-express');
            const shippingFeeDisplay = document.getElementById('shipping-fee');
            const totalPaymentDisplay = document.getElementById('total-payment');
            const totalCart = <?= $total_cart ?>;

            let shippingFee = 0;

            if (standardShipping.checked) {
                shippingFee = 20000; // Phí vận chuyển nội thành
            } else if (expressShipping.checked) {
                shippingFee = 40000; // Phí vận chuyển ngoại thành
            }

            shippingFeeDisplay.textContent = shippingFee.toLocaleString('vi-VN') + " ₫"; // Hiển thị phí vận chuyển
            totalPaymentDisplay.textContent = (totalCart + shippingFee).toLocaleString('vi-VN') + " ₫"; // Hiển thị tổng thanh toán
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
</body>
</html>
