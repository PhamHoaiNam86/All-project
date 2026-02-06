<?php
    include '../../../backend/config/database.php';

    $order_query = "SELECT * FROM orders";
    $order_result = $mysqli->query($order_query);

    if (!$order_result) {
        die("Lỗi truy vấn: " . $mysqli->error);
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../../../assets/css/quanlydonhang.css">
    <title>Quản lý đơn hàng</title>
</head>
<body>
    <!-- Start Sidebar-->
    <div class="sidebar">
        <?php include '../includes/sidebar.php'; ?>
    </div>
    <!-- End Sidebar-->
    <div class="container my-4" style="margin-left: 250px;">
        <h3 class="mb-4" style="text-align: center; color: #006838;"><b>Danh Sách Đơn Hàng</b></h3>  
        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="text-align: center; color: #006838;">ID</th>
                            <th style="text-align: center; color: #006838;">Tên Khách Hàng</th>
                            <th style="text-align: center; color: #006838;">Email</th>
                            <th style="text-align: center; color: #006838;">Số Điện Thoại</th>
                            <th style="text-align: center; color: #006838;">Địa Chỉ Giao Hàng</th>
                            <th style="text-align: center; color: #006838;">Trạng Thái Đơn Hàng</th>
                            <th style="text-align: center; color: #006838;">Tổng Tiền</th>
                            <th style="text-align: center; color: #006838;">Phương Thức Thanh Toán</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $order_result->fetch_assoc()): ?>
                            <tr>
                                <td style="text-align: center;"><?= htmlspecialchars($order['id']) ?></td>
                                <td style="text-align: center;"><?= htmlspecialchars($order['customer_name']) ?></td>
                                <td style="text-align: center;"><?= htmlspecialchars($order['email']) ?></td>
                                <td style="text-align: center;"><?= htmlspecialchars($order['phone']) ?></td>
                                <td style="text-align: center;"><?= htmlspecialchars($order['shipping_address']) ?></td>
                                <td style="text-align: center;"><?= htmlspecialchars($order['order_status']) ?></td>
                                <td style="text-align: center;"><?= number_format($order['total_amount'], 0, ',', '.') ?> ₫</td>
                                <td style="text-align: center;"><?= htmlspecialchars($order['payment_method']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
</body>
</html>
