<?php
    // Kiểm tra xem session đã được khởi tạo chưa
    if (session_status() == PHP_SESSION_NONE) {
        // Nếu chưa khởi tạo session, khởi tạo session mới
        session_start();
    }
    // Biến để lưu số lượng sản phẩm trong giỏ hàng
    $cart_count = 0;
    // Kiểm tra xem giỏ hàng có tồn tại trong session hay không
    if (isset($_SESSION['cart'])) {
        // Mảng để lưu các sản phẩm duy nhất trong giỏ hàng
        $unique_products = [];

        // Lặp qua từng sản phẩm trong giỏ hàng và sử dụng id sản phẩm làm khóa để lọc sản phẩm duy nhất
        foreach ($_SESSION['cart'] as $item) {
            $unique_products[$item['id']] = true; 
        }
        // Đếm số lượng sản phẩm duy nhất trong giỏ hàng và gán vào biến $cart_count
        $cart_count = count($unique_products);
    }
    // Kiểm tra nếu có yêu cầu đăng xuất từ URL (thông qua tham số 'logout')
    if (isset($_GET['logout'])) {
        // Xóa toàn bộ dữ liệu trong session
        session_unset();
        // Hủy session (xóa session ID và các dữ liệu liên quan)
        session_destroy();
        // Chuyển hướng người dùng về trang chủ sau khi đăng xuất
        header("Location: trangchu.php");
        // Dừng chương trình sau khi chuyển hướng
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="Description" content="Header template for e-commerce">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../../assets/css/header.css">
    <title>Header</title>
</head>
<body>
    <!--Start Header-->
    <header class="header" id="header">
        <div class="header-container">
            <div class="header-logo">
                <a href="#">
                    <img src="../../../assets/images/header/logo.png" alt="Logo">
                </a>
            </div>
            <div class="header-search">
                <input type="text" class="search-input" placeholder="Bạn muốn mua gì...">
            </div>
            <div class="header-icons">
                <div class="delivery-method">
                    <div class="delivery-icon">
                        <img src="../../../assets/images/header/delivery.png" alt="Delivery Icon">
                    </div>
                    <div class="delivery-text">Chọn Phương Thức Nhận Hàng</div>
                </div>
            </div>
            <!-- Biểu tượng giỏ hàng -->
            <div class="cart-icon">
                <!-- Liên kết đến trang giỏ hàng -->
                <a href="giohang.php" title="Giỏ hàng của bạn">
                    <!-- Biểu tượng giỏ hàng từ Font Awesome -->
                    <i class="fa-solid fa-cart-shopping"></i>

                    <!-- Kiểm tra nếu số lượng sản phẩm trong giỏ hàng lớn hơn 0 -->
                    <?php if ($cart_count > 0): ?>
                        <!-- Hiển thị số lượng sản phẩm trong giỏ hàng -->
                        <span class="cart-count"><?= $cart_count ?></span>
                    <?php endif; ?>
                </a>
            </div>
            <!-- Biểu tượng tài khoản người dùng -->
            <div class="profile-icon">
                <!-- Kiểm tra nếu người dùng đã đăng nhập (session chứa user_id) -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Hiển thị thông tin tài khoản người dùng -->
                    <a href="#" title="Tài khoản của bạn">
                        <!-- Biểu tượng người dùng từ Font Awesome -->
                        <i class="fa-regular fa-user"></i> 
                        <!-- Hiển thị tên đầy đủ của người dùng (lấy từ session) -->
                        <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                    </a>
                <?php else: ?>
                    <!-- Nếu người dùng chưa đăng nhập, hiển thị liên kết đăng nhập -->
                    <a href="dangnhap.php" title="Tài khoản của bạn">
                        <!-- Biểu tượng người dùng từ Font Awesome -->
                        <i class="fa-regular fa-user"></i> 
                        <!-- Chữ "Đăng nhập" nếu người dùng chưa đăng nhập -->
                        Đăng nhập
                    </a>
                <?php endif; ?>
            </div>
            <!-- Kiểm tra nếu người dùng đã đăng nhập (session chứa user_id) -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- Hiển thị nút đăng xuất -->
                <div class="logout">
                    <!-- Liên kết đăng xuất, sẽ gửi tham số logout=true trong URL -->
                    <a href="?logout=true" class="logout-link">Đăng xuất</a>
                </div>
            <?php endif; ?>
        </div>
        <nav class="navbar">
            <a href="trangchu.php" class="navbar-link">TRANG CHỦ</a>
            <a href="gioithieu.php" class="navbar-link">GIỚI THIỆU</a>
            <a href="menu.php" class="navbar-link">MENU</a>
            <a href="khuyenmai.php" class="navbar-link">KHUYẾN MÃI</a>
            <a href="hoivien.php" class="navbar-link">HỘI VIÊN</a>
        </nav>
    </header>
    <!--End Header-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
</body>
</html>
