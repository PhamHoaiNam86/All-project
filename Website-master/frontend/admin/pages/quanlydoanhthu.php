<?php
    // Kết nối cơ sở dữ liệu
    include '../../../backend/config/database.php';

    // 1. Tổng số sản phẩm
    $total_products_query = "SELECT COUNT(*) AS total_products FROM products";
    $total_products_result = $mysqli->query($total_products_query)->fetch_assoc();
    $total_products = $total_products_result['total_products'];

    // 2. Số lượng đơn hàng
    $today = date('Y-m-d');
    $this_week = date('Y-m-d', strtotime('-7 days'));
    $this_month = date('Y-m-01');

    $order_count_today_query = "SELECT COUNT(*) AS total_orders_today FROM orders WHERE DATE(created_at) = '$today'";
    $order_count_today = $mysqli->query($order_count_today_query)->fetch_assoc()['total_orders_today'];

    $order_count_week_query = "SELECT COUNT(*) AS total_orders_week FROM orders WHERE DATE(created_at) >= '$this_week'";
    $order_count_week = $mysqli->query($order_count_week_query)->fetch_assoc()['total_orders_week'];

    $order_count_month_query = "SELECT COUNT(*) AS total_orders_month FROM orders WHERE DATE(created_at) >= '$this_month'";
    $order_count_month = $mysqli->query($order_count_month_query)->fetch_assoc()['total_orders_month'];

    // 3. Doanh thu hôm nay và tháng này
    $revenue_today_query = "SELECT SUM(total_amount) AS revenue_today FROM orders WHERE DATE(created_at) = '$today'";
    $revenue_today = $mysqli->query($revenue_today_query)->fetch_assoc()['revenue_today'] ?? 0;

    $revenue_month_query = "SELECT SUM(total_amount) AS revenue_month FROM orders WHERE DATE(created_at) >= '$this_month'";
    $revenue_month = $mysqli->query($revenue_month_query)->fetch_assoc()['revenue_month'] ?? 0;

    // 6. Dữ liệu biểu đồ doanh thu (12 tháng gần nhất)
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
    <meta name="Description" content="Header template for e-commerce">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../../../assets/css/dashboard.css">
    <title>Tổng quan</title>
</head>
<body>
    <!-- Start Sidebar-->
    <div class="sidebar">
        <?php include '../includes/sidebar.php'; ?>
    </div>
    <!-- End Sidebar-->

    <!-- Start Dashboard-->
    <div class="content-wrapper">
        <h3 class="mb-4" style="text-align: center; color: #006838;"><b>Doanh Thu</b></h3>  
        <div class="container my-4">
            <div class="row text-center">
                <!-- Tổng sản phẩm -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Tổng Sản Phẩm</h5>
                            <h3><?= $total_products ?></h3>
                        </div>
                    </div>
                </div>
                <!-- Tổng doanh thu tháng này -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Doanh Thu Tháng Này</h5>
                            <h3><?= number_format($revenue_month, 0, ',', '.') ?> ₫</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row text-center">
                <!-- Đơn hàng hôm nay -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Đơn Hàng Hôm Nay</h5>
                            <h3><?= $order_count_today ?></h3>
                        </div>
                    </div>
                </div>
                <!-- Đơn hàng tuần này -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Đơn Hàng Tuần Này</h5>
                            <h3><?= $order_count_week ?></h3>
                        </div>
                    </div>
                </div>
                <!-- Đơn hàng tháng này -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Đơn Hàng Tháng Này</h5>
                            <h3><?= $order_count_month ?></h3>
                        </div>
                    </div>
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
    <!-- End Dashboard-->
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
