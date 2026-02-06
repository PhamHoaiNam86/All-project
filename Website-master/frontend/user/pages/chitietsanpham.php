<?php
    // Kết nối với cơ sở dữ liệu
    include '../../../backend/config/database.php';  // Kết nối tới file cấu hình cơ sở dữ liệu chứa các tham số kết nối như username, password, host, và tên cơ sở dữ liệu

    // Kiểm tra nếu có tham số 'id' trong URL (ID của sản phẩm)
    if (isset($_GET['id'])) {  // Kiểm tra nếu tham số 'id' có tồn tại trong URL, nếu có thì lấy giá trị của nó

        // Lấy giá trị của 'id' từ URL mà không chuyển đổi kiểu   
        $id = $_GET['id'];  // Lấy giá trị 'id' từ URL

        // Truy vấn cơ sở dữ liệu để lấy chi tiết của sản phẩm theo ID
        $sql = "SELECT * FROM products WHERE id = $id";  // Truy vấn cơ sở dữ liệu để lấy sản phẩm có 'id' tương ứng
        $result = $mysqli->query($sql);  // Thực hiện truy vấn SQL và lưu kết quả vào biến $result

        // Kiểm tra nếu có sản phẩm nào được trả về từ cơ sở dữ liệu
        if ($result->num_rows > 0) {  // Kiểm tra nếu có ít nhất một dòng dữ liệu trả về từ cơ sở dữ liệu
            // Lấy dữ liệu của sản phẩm dưới dạng mảng
            $product = $result->fetch_array();  // Dùng fetch_array để lấy kết quả truy vấn dưới dạng mảng thông thường
        } else {
            // Nếu không có sản phẩm nào, hiển thị thông báo lỗi và dừng chương trình
            die("Không tìm thấy sản phẩm.");  // Nếu không tìm thấy sản phẩm, thông báo lỗi và dừng lại
        }
    } else {
        // Nếu không có ID sản phẩm trong URL, hiển thị thông báo lỗi và dừng chương trình
        die("ID sản phẩm không hợp lệ.");  // Nếu không có tham số 'id', thông báo lỗi và dừng lại
    }

    // Đóng kết nối cơ sở dữ liệu sau khi hoàn tất truy vấn
    $mysqli->close();  // Đóng kết nối với cơ sở dữ liệu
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
    <link rel="stylesheet" href="../../../assets/css/chitietsanpham.css">
    <title>Chi tiết sản phẩm</title>
</head>
<body>
    <!-- Start Header -->
    <?php include '../includes/header.php'; ?>
    <!-- End Header -->

    <!-- Start Product Detail -->
    <div class="product__detail">
        <!-- Hiển thị hình ảnh của sản phẩm -->
        <div class="product__detail__image">
            <img src="<?= $product['image_url'] ?>" alt="<?= $product['name'] ?>" class="product-detail__image">
        </div>
        <!-- Hiển thị chi tiết sản phẩm -->
        <div class="product__detail__info">
            <!-- Hiển thị tên sản phẩm -->
            <div class="product-detail__name"><?= $product['name'] ?></div>
            <!-- Hiển thị giá sản phẩm, định dạng giá theo kiểu số -->
            <div class="product-detail__price"><?= number_format($product['price'], 0, ',', '.') ?> ₫</div>
            <!-- Hiển thị các lựa chọn size sản phẩm -->
            <div class="product-detail__size">
                <label for="size">Chọn size:</label>
                <!-- Các lựa chọn size -->
                <div class="product-detail__size-options">
                    <input type="radio" id="size-m" name="size" value="M" checked>
                    <label for="size-m">M</label>
                    <input type="radio" id="size-l" name="size" value="L" >
                    <label for="size-l">L</label>
                </div>
            </div>
            <!-- Lựa chọn số lượng -->
            <div class="product-detail__quantity">
                <label for="quantity">Số lượng:</label>
                <input type="number" id="quantity" name="quantity" min="1" value="1">
            </div>

            <!-- Nhập ghi chú -->
            <div class="product-detail__note">
                <label for="note">Ghi chú:</label>
                <textarea id="note" name="note" rows="3" placeholder="Nhập ghi chú cho đơn hàng..."></textarea>
            </div>

            <!-- Form gửi dữ liệu đến giỏ hàng -->
            <form action="giohang.php" method="POST">
                <!-- Trường ẩn để gửi ID của sản phẩm -->
                <input type="hidden" name="id" value="<?= $product['id'] ?>"> <!-- ID sản phẩm lấy từ cơ sở dữ liệu -->

                <!-- Trường ẩn để gửi tên của sản phẩm -->
                <input type="hidden" name="name" value="<?= $product['name'] ?>"> <!-- Tên sản phẩm lấy từ cơ sở dữ liệu -->

                <!-- Trường ẩn để gửi giá của sản phẩm -->
                <input type="hidden" name="price" value="<?= $product['price'] ?>"> <!-- Giá sản phẩm lấy từ cơ sở dữ liệu -->

                <!-- Trường ẩn để gửi URL của hình ảnh sản phẩm -->
                <input type="hidden" name="image_url" value="<?= $product['image_url'] ?>"> <!-- URL của ảnh sản phẩm lấy từ cơ sở dữ liệu -->

                <!-- Trường ẩn để gửi kích thước của sản phẩm (mặc định là 'L') -->
                <input type="hidden" name="size" id="size" value="L"> <!-- Giá trị size mặc định là 'L' -->

                <!-- Trường ẩn để gửi số lượng sản phẩm (mặc định là 1) -->
                <input type="hidden" name="quantity" id="quantity-value" value="1"> <!-- Giá trị số lượng mặc định là 1 -->

                <!-- Trường ẩn để gửi ghi chú về sản phẩm -->
                <input type="hidden" name="note" id="note-value" value=""> <!-- Ghi chú mặc định là rỗng -->

                <!-- Nút để người dùng nhấn vào và gửi form -->
                <button class="product-detail__btn" type="submit">
                    <i class="fa-solid fa-cart-shopping"></i>
                    Thêm vào giỏ hàng: <?= number_format($product['price'], 0, ',', '.') ?> ₫
                </button>
            </form>
        </div>
    </div>
    <!--End Product Detail-->

    <!--Start Footer-->
    <?php include '../includes/footer.php'; ?>
    <!--End Footer-->

    <script>
        // Lắng nghe sự kiện khi người dùng thay đổi lựa chọn kích thước "M"
        document.getElementById('size-m').addEventListener('change', function() {
            // Khi người dùng chọn kích thước "M", thay đổi giá trị của trường ẩn 'size' thành 'M'
            document.getElementById('size').value = 'M';  
        });

        // Lắng nghe sự kiện khi người dùng thay đổi lựa chọn kích thước "L"
        document.getElementById('size-l').addEventListener('change', function() {
            // Khi người dùng chọn kích thước "L", thay đổi giá trị của trường ẩn 'size' thành 'L'
            document.getElementById('size').value = 'L';  
        });

        // Lắng nghe sự kiện khi người dùng nhập dữ liệu vào trường ghi chú (textarea)
        document.getElementById('note').addEventListener('input', function() {
            // Khi người dùng nhập dữ liệu vào trường ghi chú, cập nhật giá trị của trường ẩn 'note-value'
            document.getElementById('note-value').value = this.value;
        });

        // Lắng nghe sự kiện khi người dùng thay đổi giá trị của số lượng (input)
        document.getElementById('quantity').addEventListener('input', function() {
            // Khi người dùng thay đổi số lượng, cập nhật giá trị của trường ẩn 'quantity-value'
            document.getElementById('quantity-value').value = this.value;
        });
    </script>
</body>
</html>
