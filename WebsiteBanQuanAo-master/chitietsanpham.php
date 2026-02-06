<?php
include "Database/connectdb.php";

if (!isset($_GET['id'])) {
    die("Không có sản phẩm nào được chọn!");
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM san_pham WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Không tìm thấy sản phẩm!");
}
$product = mysqli_fetch_assoc($result);

// Phân quyền truy cập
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
    <title><?= htmlspecialchars($product['ten_san_pham']) ?></title>
    <link rel="stylesheet" href="../css/chitietsanpham.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <div class="product-detail-container">
        <!-- Hình ảnh sản phẩm -->
        <div class="product-gallery">
            <img class="main-image" src="<?= !empty($product['hinh_anh']) ? $product['hinh_anh'] : '../uploads/no-image.png' ?>"
                alt="<?= htmlspecialchars($product['ten_san_pham']) ?>">

            <div class="thumbnails">
                <img src="<?= $product['hinh_anh'] ?>" onclick="changeImage(this)">
                <img src="../uploads/sample1.jpg" onclick="changeImage(this)">
                <img src="../uploads/sample2.jpg" onclick="changeImage(this)">
            </div>
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="product-info">
            <h1 class="product-title"><?= htmlspecialchars($product['ten_san_pham']) ?></h1>
            <p class="product-price"><?= number_format($product['gia'], 0, ',', '.') ?>đ</p>

            <div class="product-options">
                <label>Size:</label>
                <select>
                    <option>S</option>
                    <option>M</option>
                    <option>L</option>
                    <option>XL</option>
                </select>

                <label>Màu sắc:</label>
                <select>
                    <option>Đen</option>
                    <option>Trắng</option>
                    <option>Xám</option>
                </select>
            </div>

            <p class="product-description"><?= nl2br(htmlspecialchars($product['mo_ta'])) ?></p>

            <div class="button-group">
                <button class="btn-cart">Thêm vào giỏ</button>
                <button class="btn-wishlist"><i class="fa fa-heart"></i> Yêu thích</button>
                <button class="btn-back"><a href="maincustomer.php" style="color: white; text-decoration: none;">Quay lại</a></button>
            </div>
            <div class="button-buy">
                <button class="btn btn-buy">MUA NGAY</button>
            </div>
        </div>
    </div>

    <!-- Sản phẩm liên quan -->
    <div class="related-products">
        <h2>Sản phẩm liên quan</h2>
        <div class="product-grid">
            <?php
            $sql_related = "SELECT * FROM san_pham WHERE phan_loai = '" . mysqli_real_escape_string($conn, $product['phan_loai']) . "' AND id != $id LIMIT 4";
            $related = mysqli_query($conn, $sql_related);
            while ($item = mysqli_fetch_assoc($related)) {
                echo '<div class="related-item">
                        <a href="chitietsanpham.php?id=' . $item['id'] . '">
                            <img src="' . $item['hinh_anh'] . '" alt="">
                            <p>' . $item['ten_san_pham'] . '</p>
                            <span>' . number_format($item['gia'], 0, ',', '.') . 'đ</span>
                        </a>
                      </div>';
            }
            ?>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <script>
        function changeImage(img) {
            document.querySelector('.main-image').src = img.src;
        }
    </script>
</body>

</html>