<?php
require_once 'auth.php';

$pdo = getDBConnection();

// Lấy tham số filter
$filter = $_GET['filter'] ?? 'day'; // day, month, year
$selected_date = $_GET['date'] ?? date('Y-m-d');
$selected_month = $_GET['month'] ?? date('Y-m');
$selected_year = $_GET['year'] ?? date('Y');

$stats = [];

if ($filter === 'day') {
    // Thống kê theo ngày
    $stmt = $pdo->prepare("
        SELECT 
            DATE(created_at) as period,
            COUNT(*) as total_orders,
            SUM(total_amount) as total_revenue
        FROM orders 
        WHERE status = 'completed' 
        AND DATE(created_at) = ?
        GROUP BY DATE(created_at)
    ");
    $stmt->execute([$selected_date]);
    $day_stats = $stmt->fetch();
    
    $stats = $day_stats;
    
} elseif ($filter === 'month') {
    // Thống kê theo tháng
    $stmt = $pdo->prepare("
        SELECT 
            DATE_FORMAT(created_at, '%Y-%m') as period,
            COUNT(*) as total_orders,
            SUM(total_amount) as total_revenue
        FROM orders 
        WHERE status = 'completed' 
        AND DATE_FORMAT(created_at, '%Y-%m') = ?
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ");
    $stmt->execute([$selected_month]);
    $month_stats = $stmt->fetch();
    
    // Thống kê theo ngày trong tháng
    $stmt = $pdo->prepare("
        SELECT 
            DATE(created_at) as date,
            COUNT(*) as orders,
            SUM(total_amount) as revenue
        FROM orders 
        WHERE status = 'completed' 
        AND DATE_FORMAT(created_at, '%Y-%m') = ?
        GROUP BY DATE(created_at)
        ORDER BY date
    ");
    $stmt->execute([$selected_month]);
    $daily_stats = $stmt->fetchAll();
    
    $stats = $month_stats;
    
} else {
    // Thống kê theo năm
    $stmt = $pdo->prepare("
        SELECT 
            DATE_FORMAT(created_at, '%Y') as period,
            COUNT(*) as total_orders,
            SUM(total_amount) as total_revenue
        FROM orders 
        WHERE status = 'completed' 
        AND DATE_FORMAT(created_at, '%Y') = ?
        GROUP BY DATE_FORMAT(created_at, '%Y')
    ");
    $stmt->execute([$selected_year]);
    $year_stats = $stmt->fetch();
    
    // Thống kê theo tháng trong năm
    $stmt = $pdo->prepare("
        SELECT 
            DATE_FORMAT(created_at, '%Y-%m') as month,
            COUNT(*) as orders,
            SUM(total_amount) as revenue
        FROM orders 
        WHERE status = 'completed' 
        AND DATE_FORMAT(created_at, '%Y') = ?
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY month
    ");
    $stmt->execute([$selected_year]);
    $monthly_stats = $stmt->fetchAll();
    
    $stats = $year_stats;
}

// Tổng doanh thu tất cả thời gian
$stmt = $pdo->query("SELECT COUNT(*) as total_orders, SUM(total_amount) as total_revenue FROM orders WHERE status = 'completed'");
$total_stats = $stmt->fetch();

// Top sản phẩm bán chạy
$stmt = $pdo->query("
    SELECT 
        p.name,
        p.id,
        SUM(oi.quantity) as total_sold,
        SUM(oi.quantity * oi.price) as revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status = 'completed'
    GROUP BY p.id, p.name
    ORDER BY total_sold DESC
    LIMIT 10
");
$top_products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống kê doanh thu - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <h1>Thống kê doanh thu</h1>
            <div class="admin-info">
                <span>Xin chào, <strong><?php echo htmlspecialchars($admin_username); ?></strong></span>
                <a href="logout.php" class="btn-logout">Đăng xuất</a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="breadcrumb">
            <a href="index.php">← Quản lý sản phẩm</a> | 
            <a href="categories.php">Quản lý danh mục</a> | 
            <a href="stats.php">Thống kê</a>
        </div>

        <!-- Tổng quan -->
        <div class="stats-overview">
            <div class="stat-card">
                <h3>Tổng doanh thu</h3>
                <p class="stat-value"><?php echo number_format($total_stats['total_revenue'] ?? 0, 0, ',', '.'); ?> đ</p>
            </div>
            <div class="stat-card">
                <h3>Tổng đơn hàng</h3>
                <p class="stat-value"><?php echo number_format($total_stats['total_orders'] ?? 0, 0, ',', '.'); ?></p>
            </div>
            <div class="stat-card">
                <h3>Doanh thu trung bình/đơn</h3>
                <p class="stat-value">
                    <?php 
                    $avg = ($total_stats['total_orders'] > 0) ? ($total_stats['total_revenue'] / $total_stats['total_orders']) : 0;
                    echo number_format($avg, 0, ',', '.'); 
                    ?> đ
                </p>
            </div>
        </div>

        <!-- Bộ lọc -->
        <div class="filter-section">
            <form method="GET" action="" class="filter-form">
                <div class="form-group">
                    <label>
                        <input type="radio" name="filter" value="day" <?php echo $filter === 'day' ? 'checked' : ''; ?> onchange="this.form.submit()">
                        Theo ngày
                    </label>
                    <label>
                        <input type="radio" name="filter" value="month" <?php echo $filter === 'month' ? 'checked' : ''; ?> onchange="this.form.submit()">
                        Theo tháng
                    </label>
                    <label>
                        <input type="radio" name="filter" value="year" <?php echo $filter === 'year' ? 'checked' : ''; ?> onchange="this.form.submit()">
                        Theo năm
                    </label>
                </div>
                
                <?php if ($filter === 'day'): ?>
                    <div class="form-group">
                        <label>Chọn ngày:</label>
                        <input type="date" name="date" value="<?php echo htmlspecialchars($selected_date); ?>" onchange="this.form.submit()">
                    </div>
                <?php elseif ($filter === 'month'): ?>
                    <div class="form-group">
                        <label>Chọn tháng:</label>
                        <input type="month" name="month" value="<?php echo htmlspecialchars($selected_month); ?>" onchange="this.form.submit()">
                    </div>
                <?php else: ?>
                    <div class="form-group">
                        <label>Chọn năm:</label>
                        <input type="number" name="year" value="<?php echo htmlspecialchars($selected_year); ?>" min="2020" max="<?php echo date('Y'); ?>" onchange="this.form.submit()">
                    </div>
                <?php endif; ?>
            </form>
        </div>

        <!-- Thống kê chi tiết -->
        <?php if ($stats): ?>
            <div class="stats-detail">
                <h2>
                    Thống kê 
                    <?php 
                    if ($filter === 'day') {
                        echo 'ngày ' . date('d/m/Y', strtotime($selected_date));
                    } elseif ($filter === 'month') {
                        echo 'tháng ' . date('m/Y', strtotime($selected_month . '-01'));
                    } else {
                        echo 'năm ' . $selected_year;
                    }
                    ?>
                </h2>
                <div class="detail-cards">
                    <div class="detail-card">
                        <h4>Số đơn hàng</h4>
                        <p><?php echo number_format($stats['total_orders'] ?? 0, 0, ',', '.'); ?></p>
                    </div>
                    <div class="detail-card">
                        <h4>Doanh thu</h4>
                        <p><?php echo number_format($stats['total_revenue'] ?? 0, 0, ',', '.'); ?> đ</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Top sản phẩm -->
        <?php if (!empty($top_products)): ?>
            <div class="top-products">
                <h2>Top 10 sản phẩm bán chạy</h2>
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên sản phẩm</th>
                            <th>Số lượng bán</th>
                            <th>Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top_products as $index => $product): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo number_format($product['total_sold'], 0, ',', '.'); ?></td>
                                <td class="price"><?php echo number_format($product['revenue'], 0, ',', '.'); ?> đ</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>

