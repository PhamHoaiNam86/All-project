<?php
    // Bắt đầu phiên làm việc để có thể sử dụng $_SESSION
    session_start();

    // Kiểm tra xem giỏ hàng có trống hay không
    $empty_cart = empty($_SESSION['cart']);

    // Kiểm tra xem có yêu cầu xóa sản phẩm trong giỏ hàng hay không
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $id_to_delete = $_GET['id'];
    
        // Duyệt qua giỏ hàng và tìm sản phẩm có id tương ứng, sau đó xóa
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $id_to_delete) {
                unset($_SESSION['cart'][$key]); // Xóa sản phẩm khỏi giỏ hàng
                break;
            }
        }
    
        // Re-index lại mảng giỏ hàng sau khi xóa sản phẩm
        $_SESSION['cart'] = array_values($_SESSION['cart']); 

        // Cập nhật lại số lượng sản phẩm trong giỏ hàng
        $_SESSION['cart_count'] = count($_SESSION['cart']);
        $empty_cart = empty($_SESSION['cart']);
    }

    // Kiểm tra phương thức yêu cầu là POST (cập nhật giỏ hàng)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Kiểm tra nếu có yêu cầu cập nhật số lượng
        if (isset($_POST['action']) && $_POST['action'] === 'update_quantity') {
            $id = $_POST['id'];
            $size = $_POST['size'];
            $quantity_action = $_POST['quantity_action'];

            // Duyệt qua giỏ hàng để tìm sản phẩm cần cập nhật
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] === $id && $item['size'] === $size) {
                    // Tăng số lượng nếu người dùng chọn "increase"
                    if ($quantity_action === 'increase') {
                        $item['quantity'] += 1;
                    } 
                    // Giảm số lượng nếu người dùng chọn "decrease", nhưng không giảm dưới 1
                    elseif ($quantity_action === 'decrease' && $item['quantity'] > 1) {
                        $item['quantity'] -= 1;
                    }
                    break;
                }
            }
            unset($item); // Giải phóng tham chiếu sau khi duyệt mảng

            // Cập nhật lại số lượng sản phẩm trong giỏ hàng
            $_SESSION['cart_count'] = count($_SESSION['cart']);
            header("Location: giohang.php"); // Chuyển hướng về trang giỏ hàng
            exit;
        }

        // Lấy các thông tin sản phẩm từ POST
        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
        $size = $_POST['size'] ?? '';
        $quantity = isset($_POST['quantity']) ? max(1, intval($_POST['quantity'])) : 1;
        $note = $_POST['note'] ?? '';
        $image_url = $_POST['image_url'] ?? '';

        // Kiểm tra tính hợp lệ của thông tin sản phẩm
        if (empty($id) || empty($name) || $price <= 0) {
            header("Location: chitietsanpham.php"); // Nếu không hợp lệ, chuyển hướng về trang chi tiết sản phẩm
            exit;
        }

        // Nếu giỏ hàng chưa được khởi tạo, tạo một giỏ hàng mới
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $isExist = false;
        // Kiểm tra xem sản phẩm đã có trong giỏ hàng chưa
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] === $id && $item['size'] === $size) {
                // Nếu sản phẩm đã có, chỉ cập nhật số lượng và ghi chú
                $item['quantity'] += $quantity;
                $item['note'] = $note;
                $isExist = true;
                break;
            }
        }
        unset($item); // Giải phóng tham chiếu

        // Nếu sản phẩm chưa có trong giỏ, thêm mới vào giỏ hàng
        if (!$isExist) {
            $_SESSION['cart'][] = [
                'id' => $id,
                'name' => $name,
                'price' => $price,
                'size' => $size,
                'quantity' => $quantity,
                'note' => $note,
                'image_url' => $image_url,
            ];
        }

        // Cập nhật lại số lượng sản phẩm trong giỏ hàng
        $_SESSION['cart_count'] = count($_SESSION['cart']);
        header("Location: giohang.php"); // Chuyển hướng về trang giỏ hàng
        exit;
    }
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
    <link rel="stylesheet" href="../../../assets/css/giohang.css">
    <title>Giỏ hàng</title>
</head>
<body>
    
    <!--Start Header-->
    <?php include '../includes/header.php'; ?>
    <!--End Header-->

    <!--Start Cart-->
    <div class="cart-container">
        <div class="cart-title">
            <h2><b>GIỎ HÀNG CỦA BẠN</b></h2>
        </div>

        <!-- Kiểm tra nếu giỏ hàng không trống -->
        <?php if (!$empty_cart): ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Kích cỡ</th>
                        <th>Số lượng</th>
                        <th>Đơn giá</th>
                        <th>Thành tiền</th>
                        <th>Ghi chú</th>
                        <th>Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0; // Khởi tạo tổng giá trị giỏ hàng
                    foreach ($_SESSION['cart'] as $item): 
                        $item_total = $item['price'] * $item['quantity']; // Tính tổng giá trị của mỗi sản phẩm
                        $total += $item_total; // Cộng dồn tổng giỏ hàng
                    ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" width="100"></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= htmlspecialchars($item['size']) ?></td>
                        <td>
                            <!-- Form để cập nhật số lượng sản phẩm -->
                            <form method="POST" action="giohang.php">
                                <input type="hidden" name="action" value="update_quantity">
                                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                <input type="hidden" name="size" value="<?= $item['size'] ?>">
                                
                                <!-- Các nút tăng/giảm số lượng -->
                                <button type="submit" name="quantity_action" value="decrease" class="decrease">-</button>
                                <span class="quantity"><?= intval($item['quantity']) ?></span>
                                <button type="submit" name="quantity_action" value="increase" class="increase">+</button>
                            </form>
                        </td>
                        <td><?= number_format($item['price'], 0, ',', '.') ?> ₫</td>
                        <td><?= number_format($item_total, 0, ',', '.') ?> ₫</td>
                        <td><?= htmlspecialchars($item['note']) ?></td>
                        <td>
                            <!-- Liên kết xóa sản phẩm khỏi giỏ hàng -->
                            <a href="?action=delete&id=<?= $item['id'] ?>" class="delete-btn">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <!-- Hiển thị tổng giỏ hàng và nút thanh toán -->
            <div class="cart-total">
                <h3><b>Tổng cộng: <?= number_format($total, 0, ',', '.') ?> ₫</b></h3>
                <a href="thanhtoan.php">
                    <button class="checkout" id="checkout"><b>Thanh toán</b></button>
                </a>
            </div>
        <?php else: ?>
            <p>Giỏ hàng của bạn đang trống.</p> <!-- Nếu giỏ hàng trống -->
        <?php endif; ?>
    </div>
    <!--End Cart-->

    <!--Start Footer-->
    <?php include '../includes/footer.php'; ?>
    <!--End Footer-->
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
</body>
</html>