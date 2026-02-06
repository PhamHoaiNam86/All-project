<?php
    // Kết nối cơ sở dữ liệu
    include '../../../backend/config/database.php';

    // Các biến ngày tháng
    $today = date('Y-m-d'); // Ngày hiện tại
    $this_week = date('Y-m-d', strtotime('-7 days')); // Ngày cách đây 7 ngày
    $this_month = date('Y-m-01'); // Ngày đầu tiên của tháng

    // 1. Tổng số sản phẩm
    $total_products_query = "SELECT COUNT(*) AS total_products FROM products";
    $total_products = $mysqli->query($total_products_query)->fetch_assoc()['total_products'];

    // 2. Tổng số đơn hàng hôm nay
    $order_count_today_query = "SELECT COUNT(*) AS total_orders_today FROM orders WHERE DATE(created_at) = '$today'";
    $order_count_today = $mysqli->query($order_count_today_query)->fetch_assoc()['total_orders_today'];

    // 3. Tổng số đơn hàng tuần này
    $order_count_week_query = "SELECT COUNT(*) AS total_orders_week FROM orders WHERE DATE(created_at) >= '$this_week'";
    $order_count_week = $mysqli->query($order_count_week_query)->fetch_assoc()['total_orders_week'];

    // 4. Tổng số đơn hàng tháng này
    $order_count_month_query = "SELECT COUNT(*) AS total_orders_month FROM orders WHERE DATE(created_at) >= '$this_month'";
    $order_count_month = $mysqli->query($order_count_month_query)->fetch_assoc()['total_orders_month'];

    // 5. Doanh thu hôm nay
    $revenue_today_query = "SELECT SUM(total_amount) AS revenue_today FROM orders WHERE DATE(created_at) = '$today'";
    $revenue_today = $mysqli->query($revenue_today_query)->fetch_assoc()['revenue_today'] ?? 0;

    // 6. Doanh thu tháng này
    $revenue_month_query = "SELECT SUM(total_amount) AS revenue_month FROM orders WHERE DATE(created_at) >= '$this_month'";
    $revenue_month = $mysqli->query($revenue_month_query)->fetch_assoc()['revenue_month'] ?? 0;

    // 7. Top 5 sản phẩm bán chạy
    $top_products_query = "
        SELECT product_name, SUM(quantity) AS total_quantity 
        FROM order_items 
        GROUP BY product_name 
        ORDER BY total_quantity DESC 
        LIMIT 5";
    $top_products_result = $mysqli->query($top_products_query);

    // 8. Tổng số khách hàng
    $total_customers_query = "SELECT COUNT(*) AS total_customers FROM users";
    $total_customers = $mysqli->query($total_customers_query)->fetch_assoc()['total_customers'];

    // 9. Doanh thu theo ngày trong tuần vừa qua
    $daily_revenue_query = "
    SELECT DATE(created_at) AS date, SUM(total_amount) AS revenue 
    FROM orders 
    WHERE created_at >= CURDATE() - INTERVAL 30 DAY
    GROUP BY DATE(created_at)
    ORDER BY DATE(created_at) ASC";
    $daily_revenue_result = $mysqli->query($daily_revenue_query);

    $daily_revenue_data = [];
    while ($row = $daily_revenue_result->fetch_assoc()) {
        $daily_revenue_data[] = [
            'date' => $row['date'],
            'revenue' => $row['revenue']
        ];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="Description" content="Dashboard tổng quan e-commerce">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../../../assets/css/dashboard.css">
    <title>Tổng Quan</title>
</head>
<body>
    <!-- Start Sidebar -->
    <div class="sidebar">
        <?php include '../includes/sidebar.php'; ?>
    </div>
    <!-- End Sidebar -->

    <!-- Start Dashboard -->
    <div class="content-wrapper">
        <h3 class="mb-4 text-center text-success"><b>Tổng Quan</b></h3>
        <div class="container my-4">
            <!-- Tổng hợp dữ liệu chính -->
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Tổng Sản Phẩm</h5>
                            <h3><?= $total_products ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Khách Hàng Đăng Ký</h5>
                            <h3><?= $total_customers ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Doanh Thu Tháng Này</h5>
                            <h3><?= number_format($revenue_month, 0, ',', '.') ?> ₫</h3>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Đơn hàng -->
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Đơn Hàng Hôm Nay</h5>
                            <h3><?= $order_count_today ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Đơn Hàng Tuần Này</h5>
                            <h3><?= $order_count_week ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Đơn Hàng Tháng Này</h5>
                            <h3><?= $order_count_month ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Top sản phẩm bán chạy -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Top 5 Sản Phẩm Bán Chạy</h5>
                    <ul class="list-group">
                        <?php while ($product = $top_products_result->fetch_assoc()): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?= htmlspecialchars($product['product_name']) ?>
                                <span class="badge bg-primary rounded-pill"><?= $product['total_quantity'] ?> bán</span>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
            </div>
            <!-- Biểu đồ doanh thu -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Biểu Đồ Doanh Thu Theo Tháng</h5>
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
    <!-- End Dashboard -->
    
    <script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const dailyRevenueData = <?= json_encode($daily_revenue_data) ?>;
    
    const labels = dailyRevenueData.map(data => data.date); // Lấy danh sách ngày
    const revenues = dailyRevenueData.map(data => data.revenue); // Lấy doanh thu tương ứng với mỗi ngày

    // Tạo biểu đồ đường (line chart) cho doanh thu theo ngày với đường cong mượt mà
    new Chart(ctx, {
        type: 'line', // Loại biểu đồ
        data: {
            labels: labels, // Dữ liệu trục x (ngày)
            datasets: [{
                label: 'Doanh Thu (₫)', // Nhãn của đường
                data: revenues, // Dữ liệu doanh thu
                borderColor: '#4CAF50', // Màu của đường
                backgroundColor: 'rgba(76, 175, 80, 0.2)', // Vùng mờ dưới đường
                borderWidth: 2, // Độ dày của đường
                pointRadius: 4, // Kích thước điểm
                pointBackgroundColor: '#4CAF50', // Màu của các điểm
                pointHoverRadius: 6, // Kích thước điểm khi hover
                tension: 0.4, // Độ cong của đường (điều chỉnh giá trị này để thay đổi độ cong)
            }]
        },
        options: {
            responsive: true,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            // Định dạng doanh thu trong tooltip
                            return `Doanh Thu: ${new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(context.raw)}`;
                        }
                    }
                },
                legend: {
                    display: true, // Hiển thị nhãn
                    labels: {
                        color: '#333', // Màu nhãn
                        font: {
                            size: 12 // Kích thước chữ nhãn
                        }
                    }
                }
            },
            scales: {
                x: {
                    title: {
                        display: true, // Hiển thị tiêu đề trục x
                        text: 'Ngày', // Tiêu đề trục x
                        font: {
                            size: 14 // Kích thước tiêu đề
                        }
                    },
                    ticks: {
                        color: '#444', // Màu chữ của nhãn trục x
                    }
                },
                y: {
                    title: {
                        display: true, // Hiển thị tiêu đề trục y
                        text: 'Doanh Thu (₫)', // Tiêu đề trục y
                        font: {
                            size: 14 // Kích thước tiêu đề
                        }
                    },
                    ticks: {
                        color: '#444', // Màu chữ của nhãn trục y
                        callback: function(value) {
                            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
                        }
                    }
                }
            }
        }
    });
</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
</body>
</html>
