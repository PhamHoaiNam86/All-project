<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="Description" content="Enter your description here"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../../assets/css/menu.css">
    <title>Menu</title>
</head>
<body>
    
    <!--Start Header-->
    <?php include '../includes/header.php'; ?>
    <!--End Header-->

    <!--Start Menu-->
    <menu class="menu" id="menu">
        <!--Start Slider-->
        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="../../../assets/images/slider/slide-1.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="../../../assets/images/slider/slide-2.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="../../../assets/images/slider/slide-3.jpg" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <!--End Slider-->

        <!--Start Products-->
        <div class="products">
            <div class="products-title">
                <h2>SẢN PHẨM PHÚC LONG</h2>
            </div>
            <div class="products-items">
                <?php
                    // Kết nối với cơ sở dữ liệu từ file cấu hình
                    include '../../../backend/config/database.php';

                    // Truy vấn để lấy tất cả sản phẩm từ bảng "products"
                    $sql = "SELECT * FROM products";
                    // Thực thi câu lệnh SQL để lấy kết quả từ cơ sở dữ liệu
                    $result = $mysqli->query($sql);
                    
                    // Kiểm tra xem có bất kỳ dòng dữ liệu nào được trả về từ truy vấn SQL
                    if ($result->num_rows > 0) {
                        // Nếu có dữ liệu, bắt đầu vòng lặp để duyệt qua từng sản phẩm
                        while ($row = $result->fetch_assoc()) {
                            // Mở một thẻ div để chứa thông tin của mỗi sản phẩm
                            echo '<div class="items">';

                            // Mở thẻ div chứa hình ảnh của sản phẩm, bao gồm một liên kết tới trang chi tiết sản phẩm
                            echo '<div class="items-images"><a href="chitietsanpham.php?id=' . $row['id'] . '">';
                            // Hiển thị hình ảnh sản phẩm từ URL được lưu trong cơ sở dữ liệu
                            echo '<img src="' . $row['image_url'] . '" alt="' . $row['name'] . '"></a></div>';

                            // Hiển thị tên sản phẩm
                            echo '<div class="items-product-name">' . $row['name'] . '</div>';

                            // Hiển thị giá của sản phẩm, định dạng theo kiểu tiền tệ với dấu chấm phân cách phần nghìn
                            echo '<div class="items-product-price">' . number_format($row['price'], 0, ',', '.') . ' ₫</div>';

                            // Hiển thị một nút "Đặt mua", liên kết tới trang chi tiết sản phẩm
                            echo '<div class="items-button-button"><a href="chitietsanpham.php?id=' . $row['id'] . '">Đặt mua</a></div>';

                            // Đóng thẻ div của mỗi sản phẩm
                            echo '</div>';
                        }
                    } else {
                        // Nếu không có sản phẩm nào được tìm thấy trong cơ sở dữ liệu, hiển thị thông báo
                        echo "Không có sản phẩm nào.";
                    }

                    // Đóng kết nối đến cơ sở dữ liệu MySQL sau khi hoàn tất truy vấn
                    $mysqli->close();
                ?>
            </div>
        </div>
    </menu>
    <!--End Menu-->

    <!--Start Footer-->
    <?php include '../includes/footer.php'; ?>
    <!--End Footer-->
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
</body>
</html>
