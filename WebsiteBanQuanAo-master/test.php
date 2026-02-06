<!DOCTYPE html>
<html>

<head>
    <title>Test Page</title>
    <style>
        .product-detail-container {
            display: flex;
            gap: 30px;
            margin: 30px auto;
            max-width: 1200px;
        }

        .product-gallery {
            flex: 1;
        }

        .main-image {
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .thumbnails {
            display: flex;
            gap: 10px;
            margin-top: 12px;
        }

        .thumbnails img {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .thumbnails img:hover {
            transform: scale(1.05);
        }

        .product-info {
            flex: 1;
        }

        .product-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .product-price {
            font-size: 22px;
            color: #e74c3c;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .product-options label {
            font-weight: bold;
            margin-right: 10px;
        }

        .product-options select {
            padding: 6px;
            margin-bottom: 12px;
            display: block;
        }

        .product-description {
            margin: 20px 0;
            line-height: 1.6;
        }

        .button-group {
            display: flex;
            gap: 12px;
        }

        .btn-buy {
            background: #e74c3c;
            color: #fff;
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-cart {
            background: #27ae60;
            color: #fff;
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-wishlist {
            background: #fff;
            color: #e74c3c;
            border: 1px solid #e74c3c;
            padding: 12px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        .related-products {
            max-width: 1200px;
            margin: 50px auto;
        }

        .related-products h2 {
            margin-bottom: 20px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .product-grid img {
            width: 100%;
            border-radius: 10px;
        }
    </style>
</head>

<body>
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
            <p class="product-price"> <?= number_format($product['gia'], 0, ',', '.') ?>đ </p>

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
                <button class="btn-buy">Mua ngay</button>
                <button class="btn-cart">Thêm vào giỏ</button>
                <button class="btn-wishlist"><i class="fa fa-heart"></i> Yêu thích</button>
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

    <script>
        function changeImage(img) {
            document.querySelector('.main-image').src = img.src;
        }
    </script>

</html>