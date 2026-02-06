<?php
    include '../../../backend/config/database.php';

    // Truy vấn lấy danh sách người dùng từ bảng 'users'
    $sql = "SELECT * FROM users";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        // Nếu có dữ liệu
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    } else {
        $users = [];
    }
    $mysqli->close();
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
    <link rel="stylesheet" href="../admin/css/quanlykhachhang.css">
    <title>Quản Lý Khách Hàng</title>
</head>
<body>
    <!-- Start Sidebar -->
    <?php include '../includes/sidebar.php'; ?>
    <!-- End Sidebar -->
    <!-- Start Order-->
    <div class="container my-4" style="margin-left: 250px;">
        <h3 class="mb-4" style="text-align: center; color: #006838;"><b>Danh Sách Khách Hàng</b></h3>  
        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="text-align: center; color: #006838;">ID</th>
                            <th style="text-align: center; color: #006838;">Tên Khách Hàng</th>
                            <th style="text-align: center; color: #006838;">Số Điện Thoại</th>
                            <th style="text-align: center; color: #006838;">Vai Trò</th>
                            <th style="text-align: center; color: #006838;">Ngày Tạo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td style="text-align: center;"><?= htmlspecialchars($user['id']) ?></td>
                                <td style="text-align: center;"><?= htmlspecialchars($user['full_name']) ?></td>
                                <td style="text-align: center;"><?= htmlspecialchars($user['phone_number']) ?></td>
                                <td style="text-align: center;"><?= htmlspecialchars($user['role']) ?></td>
                                <td style="text-align: center;"><?= htmlspecialchars($user['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- End Order-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
</body>
</html>
