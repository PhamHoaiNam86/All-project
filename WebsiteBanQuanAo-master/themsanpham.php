<?php
include "Database/connectdb.php";
include "Database/function.php";

// Xử lý thêm sản phẩm
if (isset($_POST['them_san_pham'])) {
    $ten_san_pham = $_POST['ten_san_pham'];
    $gia          = $_POST['gia'];
    $mo_ta        = $_POST['mo_ta'];
    $phan_loai    = $_POST['phan_loai'];
    $nhom_san_pham = $_POST['nhom_san_pham'];
    $hinh_anh     = $_FILES['hinh_anh'];

    $ket_qua = them_san_pham($ten_san_pham, $gia, $mo_ta, $hinh_anh, $phan_loai, $nhom_san_pham);

    if ($ket_qua === true) {
        echo "<script>alert('Thêm sản phẩm thành công!'); window.location.href='ds_sanpham.php';</script>";
        exit;
    } else {
        echo "<div class='alert alert-danger text-center'>$ket_qua</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Sản Phẩm</title>
    <style>
        /* MAIN chứa nội dung chính */
        main.main-content {
            flex: 1;
            width: 100%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            box-sizing: border-box;
        }

        /* FORM .container (form thêm sản phẩm) */
        .form-container {
            width: 820px;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            animation: fadeIn 0.6s ease;
            margin: 0 auto 40px;
            max-width: calc(100% - 40px);
        }

        /* tránh bị giới hạn chiều cao */
        .form-container,
        .product-grid,
        main.main-content {
            max-height: none;
        }


        /* ANIMATION */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-success {
            margin-bottom: 20px;
            display: inline-block;
            background-color: #198754;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-success:hover {
            background-color: #13653f;
            text-decoration: none;
        }

        /* FORM INPUTS */
        h2 {
            text-align: center;
            color: #2d3436;
            margin: 0 0 18px;
            font-size: 25px;
        }

        label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            color: #2d3436;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"],
        select {
            width: 80%;
            /* nhỏ hơn full width */
            padding: 12px;
            margin: 0 auto 18px;
            /* căn giữa */
            display: block;
            /* để margin auto hoạt động */
            border: 1px solid #dfe6e9;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
            background: #fff;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #6c5ce7;
            box-shadow: 0 0 6px rgba(108, 92, 231, 0.18);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        /* BUTTON */
        .btn-primary {
            display: block;
            width: 50%;
            /* nhỏ lại */
            max-width: 200px;
            /* không vượt quá 200px */
            margin: 10px auto 0;
            /* căn giữa */
            padding: 10px;
            background: linear-gradient(135deg, #6c5ce7, #0984e3);
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
        }

        .btn-primary :hover {
            opacity: 0.95;
            transform: translateY(-2px);
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php include 'sidebar.php'; ?>
        <!-- FORM THÊM SẢN PHẨM -->
        <div class="form-container">
            <h2>Thêm sản phẩm quần áo</h2>
            <a href="ds_sanpham.php" class="btn btn-success mb-3">Tổng sản phẩm</a>
            <form action="" method="post" enctype="multipart/form-data" class="border rounded p-4 shadow-sm bg-light">

                <div class="mb-3">
                    <label for="ten_san_pham" class="form-label">Tên sản phẩm</label>
                    <input type="text" class="form-control" id="ten_san_pham" name="ten_san_pham" required>
                </div>

                <div class="mb-3">
                    <label for="gia" class="form-label">Giá</label>
                    <input type="number" step="0.01" class="form-control" id="gia" name="gia" required>
                </div>

                <div class="mb-3">
                    <label for="mo_ta" class="form-label">Mô tả</label>
                    <textarea class="form-control" id="mo_ta" name="mo_ta" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label for="hinh_anh" class="form-label">Hình ảnh</label>
                    <input type="file" class="form-control" id="hinh_anh" name="hinh_anh">
                </div>

                <div class="mb-3">
                    <label for="nhom_san_pham" class="form-label">Nhóm sản phẩm</label>
                    <select class="form-select" id="nhom_san_pham" name="nhom_san_pham" required>
                        <option value="Áo">Áo</option>
                        <option value="Quần">Quần</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="phan_loai" class="form-label">Loại sản phẩm</label>
                    <input type="text" class="form-control" id="phan_loai" name="phan_loai" placeholder="VD: Áo thun, Quần jean..." required>
                </div>

                <button type="submit" class="btn btn-primary" name="them_san_pham">Thêm sản phẩm</button>
            </form>
        </div>
    </div>
</body>

</html>