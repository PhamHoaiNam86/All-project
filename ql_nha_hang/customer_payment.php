<?php
session_start();
require_once 'config.php';
require_once 'auth.php';
require_once 'promotions.php';

// Yêu cầu đăng nhập
requireLogin();

$conn = getDBConnection();
$user = getCurrentUser();
$user_id = $_SESSION['user_id'];

$success_message = '';
$error_message = '';

// Lấy thông báo thanh toán thành công từ session
if (isset($_SESSION['payment_success'])) {
    $success_message = $_SESSION['payment_success'];
    unset($_SESSION['payment_success']);
}

// Xử lý áp dụng mã giảm giá
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['apply_promotion'])) {
    $promotion_code = trim($_POST['promotion_code'] ?? '');
    $table_id = isset($_POST['table_id']) ? intval($_POST['table_id']) : 0;
    
    if (!empty($promotion_code) && $table_id > 0) {
        // Tính tổng tiền tạm thời
        $temp_total = 0;
        $orders_temp = $conn->query("
            SELECT total_amount FROM orders 
            WHERE table_id = $table_id AND user_id = $user_id AND status != 'paid'
        ");
        while ($o = $orders_temp->fetch_assoc()) {
            $temp_total += floatval($o['total_amount']);
        }
        
        $result = applyPromotionCode($conn, $promotion_code, $user_id, $temp_total);
        if ($result['success']) {
            $_SESSION['promotion_code'] = $promotion_code;
            $_SESSION['promotion_success'] = 'Mã giảm giá đã được áp dụng thành công!';
            redirect("customer_payment.php?table=$table_id");
            exit;
        } else {
            $_SESSION['promotion_error'] = $result['message'] ?? 'Mã giảm giá không hợp lệ';
            redirect("customer_payment.php?table=$table_id");
            exit;
        }
    }
}

// Xử lý xóa mã giảm giá
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['remove_promotion'])) {
    $table_id = isset($_POST['table_id']) ? intval($_POST['table_id']) : 0;
    unset($_SESSION['promotion_code']);
    unset($_SESSION['promotion_id']);
    if ($table_id > 0) {
        redirect("customer_payment.php?table=$table_id");
        exit;
    }
}

// Xử lý thanh toán
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pay'])) {
    $table_id = intval($_POST['table_id']);
    $payment_method = $conn->real_escape_string($_POST['payment_method']);
    $all_order_ids = json_decode($_POST['all_order_ids'], true);
    $discount_amount = floatval($_POST['discount_amount'] ?? 0);
    $promotion_id = isset($_POST['promotion_id']) ? intval($_POST['promotion_id']) : null;
    
    if (!empty($all_order_ids) && is_array($all_order_ids)) {
        // Kiểm tra đơn hàng có thuộc về user không
        $order_ids_str = implode(',', array_map('intval', $all_order_ids));
        $check_orders = $conn->query("
            SELECT COUNT(*) as count FROM orders 
            WHERE id IN ($order_ids_str) AND user_id = $user_id
        ")->fetch_assoc()['count'];
        
        if ($check_orders == count($all_order_ids)) {
            // Tính lại tổng tiền và giảm giá
            $total_before_discount = 0;
            foreach ($all_order_ids as $oid) {
                $o = $conn->query("SELECT total_amount FROM orders WHERE id = $oid")->fetch_assoc();
                if ($o) {
                    $total_before_discount += floatval($o['total_amount']);
                }
            }
            
            // Phân bổ giảm giá theo tỷ lệ cho từng đơn hàng
            foreach ($all_order_ids as $oid) {
                $o = $conn->query("SELECT total_amount FROM orders WHERE id = $oid")->fetch_assoc();
                if ($o) {
                    $order_discount = $total_before_discount > 0 ? 
                        ($discount_amount * floatval($o['total_amount']) / $total_before_discount) : 0;
                    $order_final = floatval($o['total_amount']) - $order_discount;
                    
                    $conn->query("
                        UPDATE orders 
                        SET status = 'paid', 
                            payment_method = '$payment_method',
                            discount_amount = $order_discount,
                            final_amount = $order_final
                        WHERE id = $oid
                    ");
                    
                    // Lưu lịch sử sử dụng mã giảm giá
                    if ($promotion_id && $oid == $all_order_ids[0]) {
                        recordPromotionUsage($conn, $promotion_id, $user_id, $oid, $order_discount);
                    }
                }
            }
            
            // Xóa mã giảm giá khỏi session
            unset($_SESSION['promotion_code']);
            unset($_SESSION['promotion_id']);
            
            // KHÔNG xóa đơn hàng, chỉ cập nhật status = 'paid' để giữ lại lịch sử
            // Đơn hàng đã được cập nhật status = 'paid' ở trên
            
            // Cập nhật trạng thái đặt bàn thành 'completed' thay vì xóa
            $conn->query("UPDATE reservations SET status = 'completed' WHERE table_id = $table_id AND user_id = $user_id");
            
            // Cập nhật trạng thái bàn
            $conn->query("UPDATE tables SET status = 'empty' WHERE id = $table_id");
            
            // Thông báo thanh toán thành công
            $_SESSION['payment_success'] = 'Thanh toán thành công! Tổng tiền: ' . formatCurrency($final_amount);
            
            // Quay về trang chủ với thông báo thành công
            redirect("index.php");
            exit;
        } else {
            $error_message = "Bạn không có quyền thanh toán đơn hàng này!";
        }
    }
}

// Lấy danh sách bàn có đơn hàng chưa thanh toán của khách hàng
$tables = $conn->query("
    SELECT DISTINCT t.* 
    FROM tables t
    JOIN orders o ON t.id = o.table_id
    WHERE o.user_id = $user_id 
    AND o.status != 'paid'
    ORDER BY t.table_number
");

$selected_table = isset($_GET['table']) ? intval($_GET['table']) : 0;
$order_info = null;
$order_items = [];

if ($selected_table > 0) {
    // Lấy TẤT CẢ các đơn hàng chưa thanh toán của bàn (chỉ của khách hàng này)
    $orders_result = $conn->query("
        SELECT o.*, t.table_number 
        FROM orders o
        JOIN tables t ON o.table_id = t.id
        WHERE o.table_id = $selected_table 
        AND o.user_id = $user_id 
        AND o.status != 'paid'
        ORDER BY o.order_date ASC
    ");
    
    $all_order_ids = [];
    $total_amount = 0;
    
    if ($orders_result->num_rows > 0) {
        $first_order = $orders_result->fetch_assoc();
        $order_info = [
            'id' => $first_order['id'],
            'table_id' => $first_order['table_id'],
            'table_number' => $first_order['table_number'],
            'order_date' => $first_order['order_date'],
            'total_amount' => 0
        ];
        
        $orders_result->data_seek(0);
        while ($order = $orders_result->fetch_assoc()) {
            $all_order_ids[] = $order['id'];
            $total_amount += floatval($order['total_amount']);
        }
        
        $order_info['total_amount'] = $total_amount;
        $order_info['all_order_ids'] = $all_order_ids;
        
        // Tính giảm giá
        $applied_promotion = null;
        $discount_amount = 0;
        $final_amount = $total_amount;
        $promotion_error = '';
        
        // Kiểm tra mã giảm giá từ session
        $promotion_code = isset($_SESSION['promotion_code']) ? trim($_SESSION['promotion_code']) : '';
        
        if (!empty($promotion_code)) {
            $result = applyPromotionCode($conn, $promotion_code, $user_id, $total_amount);
            if ($result['success']) {
                $applied_promotion = $result['promotion'];
                $discount_amount = calculateDiscount($applied_promotion, $total_amount);
                $final_amount = $total_amount - $discount_amount;
                $_SESSION['promotion_id'] = $applied_promotion['id'];
            } else {
                $promotion_error = $result['message'] ?? 'Mã giảm giá không hợp lệ';
                unset($_SESSION['promotion_code']);
                unset($_SESSION['promotion_id']);
            }
        } else {
            // Tự động áp dụng giảm giá cho khách hàng thân thiết
            $auto_promotion = getAutoDiscount($conn, $user_id, $total_amount);
            if ($auto_promotion) {
                $applied_promotion = $auto_promotion;
                $discount_amount = calculateDiscount($auto_promotion, $total_amount);
                $final_amount = $total_amount - $discount_amount;
            }
        }
        
        $order_info['discount_amount'] = $discount_amount;
        $order_info['final_amount'] = $final_amount;
        $order_info['applied_promotion'] = $applied_promotion;
        $order_info['promotion_error'] = $promotion_error;
        
        // Lấy thông báo từ session
        if (isset($_SESSION['promotion_success'])) {
            $order_info['promotion_success'] = $_SESSION['promotion_success'];
            unset($_SESSION['promotion_success']);
        }
        if (isset($_SESSION['promotion_error']) && empty($promotion_error)) {
            $order_info['promotion_error'] = $_SESSION['promotion_error'];
            unset($_SESSION['promotion_error']);
        }
        
        // Lấy chi tiết TẤT CẢ các món từ tất cả đơn hàng
        if (!empty($all_order_ids)) {
            $order_ids_str = implode(',', $all_order_ids);
            $items_result = $conn->query("
                SELECT oi.*, d.name as dish_name, o.order_date as order_date, oi.order_id
                FROM order_items oi
                JOIN dishes d ON oi.dish_id = d.id
                JOIN orders o ON oi.order_id = o.id
                WHERE oi.order_id IN ($order_ids_str)
                ORDER BY o.order_date ASC, oi.id ASC
            ");
            
            while ($item = $items_result->fetch_assoc()) {
                $order_items[] = $item;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán - QL Nhà Hàng</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .payment-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            text-align: center;
            margin-bottom: 2rem;
        }
        .payment-header h1 {
            margin: 0;
            font-size: 2.5rem;
        }
        .payment-header p {
            margin: 0.5rem 0 0;
            opacity: 0.9;
        }
        .table-card-customer {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            text-decoration: none;
            color: #333;
            border: 3px solid #667eea;
            transition: all 0.3s;
            cursor: pointer;
            display: block;
        }
        .table-card-customer:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            border-color: #764ba2;
        }
        .table-card-customer .table-number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        .payment-summary {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid #dee2e6;
        }
        .summary-row:last-child {
            border-bottom: none;
            font-size: 1.3rem;
            font-weight: bold;
            color: #667eea;
            margin-top: 1rem;
            padding-top: 1.5rem;
            border-top: 2px solid #667eea;
        }
        .discount-badge {
            background: #10b981;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            display: inline-block;
            margin-left: 0.5rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h2>🍽️ QL Nhà Hàng</h2>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="menu.php">Thực đơn</a></li>
                <li><a href="about.php">Giới thiệu</a></li>
                <li><a href="reservation.php">Đặt bàn</a></li>
                <li><a href="customer_payment.php" class="active">💳 Thanh toán</a></li>
                <?php if ($user): ?>
                    <li><a href="customer_dashboard.php">👤 <?php echo htmlspecialchars($user['full_name']); ?></a></li>
                    <li><a href="logout.php">Đăng xuất</a></li>
                <?php else: ?>
                    <li><a href="login.php">Đăng nhập</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="payment-header">
        <div class="container">
            <h1>💳 Thanh Toán</h1>
            <p>Xin chào, <?php echo htmlspecialchars($user['full_name']); ?>!</p>
        </div>
    </div>

    <div class="container">
        <?php if ($success_message): ?>
        <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 1.1rem; font-weight: bold;">
            ✓ <?php echo htmlspecialchars($success_message); ?>
        </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
        <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if ($selected_table == 0): ?>
        <!-- Chọn bàn -->
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2 style="color: #667eea; margin-bottom: 2rem;">Chọn Bàn Cần Thanh Toán</h2>
            <div class="tables-grid">
                <?php if ($tables->num_rows > 0): ?>
                    <?php while ($table = $tables->fetch_assoc()): ?>
                    <a href="?table=<?php echo $table['id']; ?>" class="table-card-customer">
                        <div class="table-number">Bàn <?php echo $table['table_number']; ?></div>
                        <div style="color: #666; margin-top: 0.5rem;">
                            <small>Click để xem chi tiết</small>
                        </div>
                    </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; padding: 3rem; background: white; border-radius: 15px;">
                        <div style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
                        <h3 style="color: #10b981;">Bạn không có đơn hàng nào cần thanh toán</h3>
                        <p style="color: #666; margin-top: 1rem;">
                            Tất cả đơn hàng của bạn đã được thanh toán!
                        </p>
                        <a href="customer_dashboard.php" class="btn btn-primary" style="margin-top: 1.5rem;">
                            Xem Lịch Sử Đơn Hàng
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <?php elseif ($order_info): ?>
        <!-- Chi tiết thanh toán -->
        <div class="billing-content">
            <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <div>
                        <h2 style="color: #667eea; margin: 0;">Bàn <?php echo $order_info['table_number']; ?></h2>
                        <p style="color: #666; margin: 0.5rem 0 0;"><?php echo formatDateTime($order_info['order_date']); ?></p>
                    </div>
                    <div style="text-align: right;">
                        <a href="customer_payment.php" class="btn btn-secondary">← Chọn bàn khác</a>
                    </div>
                </div>

                <!-- Danh sách món ăn -->
                <div style="margin-bottom: 2rem;">
                    <h3 style="color: #333; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e5e7eb;">
                        📋 Chi Tiết Đơn Hàng
                    </h3>
                    <?php if (!empty($order_items)): ?>
                    <table class="invoice-table">
                        <thead>
                            <tr>
                                <th>Món ăn</th>
                                <th>SL</th>
                                <th>Đơn giá</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $current_order_id = 0;
                            $order_counter = 0;
                            $has_multiple = count($order_info['all_order_ids']) > 1;
                            
                            foreach ($order_items as $item): 
                                $item_date = date('d/m/Y H:i', strtotime($item['order_date']));
                                
                                if ($has_multiple && $current_order_id != $item['order_id']):
                                    $current_order_id = $item['order_id'];
                                    $order_counter++;
                                    $order_label = ($order_counter == 1) ? 'Đơn đặt online' : 'Đơn gọi thêm tại bàn';
                            ?>
                            <tr style="background: #f0f0f0;">
                                <td colspan="4" style="font-weight: 600; color: #667eea; padding: 10px;">
                                    📋 <?php echo $order_label; ?> - <?php echo $item_date; ?>
                                </td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['dish_name']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo formatCurrency($item['price']); ?></td>
                                <td><?php echo formatCurrency($item['price'] * $item['quantity']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div style="padding: 2rem; text-align: center; background: #fff3cd; border-radius: 8px; color: #856404;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">⚠️</div>
                        <strong>Chưa có món nào trong đơn hàng này</strong>
                        <p style="margin-top: 0.5rem; color: #666;">Vui lòng kiểm tra lại đơn hàng hoặc liên hệ quản trị viên.</p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Mã giảm giá -->
                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1rem; color: #667eea;">🎁 Mã Giảm Giá</h3>
                    <?php if (!empty($order_info['promotion_success'])): ?>
                        <div style="background: #d1fae5; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                            <strong style="color: #065f46;">✓ <?php echo htmlspecialchars($order_info['promotion_success']); ?></strong>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($order_info['promotion_error'])): ?>
                        <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                            <strong>⚠️ Lỗi:</strong> <?php echo htmlspecialchars($order_info['promotion_error']); ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($order_info['discount_amount'] > 0): ?>
                        <div style="background: #d1fae5; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <strong style="color: #065f46;">✓ Đã áp dụng giảm giá:</strong>
                                    <div style="color: #666; margin-top: 0.5rem;">
                                        <?php echo htmlspecialchars($order_info['applied_promotion']['name']); ?>
                                        <?php if ($order_info['applied_promotion']['code']): ?>
                                            <span class="discount-badge"><?php echo htmlspecialchars($order_info['applied_promotion']['code']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="table_id" value="<?php echo $order_info['table_id']; ?>">
                                    <input type="hidden" name="remove_promotion" value="1">
                                    <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <form method="POST" style="display: flex; gap: 0.5rem;">
                            <input type="hidden" name="table_id" value="<?php echo $order_info['table_id']; ?>">
                            <input type="text" name="promotion_code" placeholder="Nhập mã giảm giá (VD: VIP10, LOYALTY5)" 
                                   class="form-control" style="flex: 1;" required>
                            <button type="submit" name="apply_promotion" class="btn btn-primary">Áp dụng</button>
                        </form>
                        <small style="color: #666; margin-top: 0.5rem; display: block;">
                            💡 Mã giảm giá sẽ tự động áp dụng cho khách hàng thân thiết
                        </small>
                    <?php endif; ?>
                </div>

                <!-- Tóm tắt thanh toán -->
                <div class="payment-summary">
                    <h3 style="margin-bottom: 1.5rem; color: #667eea;">💰 Tóm Tắt Thanh Toán</h3>
                    <div class="summary-row">
                        <span>Tổng tiền:</span>
                        <strong><?php echo formatCurrency($order_info['total_amount']); ?></strong>
                    </div>
                    <?php if ($order_info['discount_amount'] > 0): ?>
                    <div class="summary-row" style="color: #10b981;">
                        <span>Giảm giá:</span>
                        <strong>-<?php echo formatCurrency($order_info['discount_amount']); ?></strong>
                    </div>
                    <?php endif; ?>
                    <?php if (count($order_info['all_order_ids']) > 1): ?>
                    <div class="summary-row" style="font-size: 0.9rem; color: #666;">
                        <span>💡 Đã gộp <?php echo count($order_info['all_order_ids']); ?> đơn hàng</span>
                        <span></span>
                    </div>
                    <?php endif; ?>
                    <div class="summary-row">
                        <span>Thành tiền:</span>
                        <strong><?php echo formatCurrency($order_info['final_amount']); ?></strong>
                    </div>
                </div>

                <!-- Form thanh toán -->
                <form method="POST" class="payment-form">
                    <input type="hidden" name="table_id" value="<?php echo $order_info['table_id']; ?>">
                    <input type="hidden" name="all_order_ids" value="<?php echo htmlspecialchars(json_encode($order_info['all_order_ids'])); ?>">
                    <input type="hidden" name="discount_amount" value="<?php echo $order_info['discount_amount']; ?>">
                    <input type="hidden" name="promotion_id" value="<?php echo $order_info['applied_promotion'] ? $order_info['applied_promotion']['id'] : ''; ?>">
                    
                    <div class="form-group">
                        <label style="font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem; display: block;">
                            Phương thức thanh toán:
                        </label>
                        <div class="payment-methods">
                            <label class="payment-method">
                                <input type="radio" name="payment_method" value="cash" checked>
                                <span>💵 Tiền mặt</span>
                            </label>
                            <label class="payment-method">
                                <input type="radio" name="payment_method" value="card">
                                <span>💳 Thẻ</span>
                            </label>
                            <label class="payment-method">
                                <input type="radio" name="payment_method" value="transfer">
                                <span>📱 Chuyển khoản</span>
                            </label>
                        </div>
                    </div>

                    <div class="payment-actions" style="margin-top: 2rem;">
                        <button type="submit" name="pay" class="btn btn-primary btn-lg" style="width: 100%; padding: 1rem; font-size: 1.2rem;" 
                                onsubmit="return confirm('Xác nhận thanh toán đơn hàng này?')">
                            💳 Thanh Toán Ngay - <?php echo formatCurrency($order_info['final_amount']); ?>
                        </button>
                        <p style="text-align: center; color: #666; margin-top: 1rem; font-size: 0.9rem;">
                            Bằng cách thanh toán, bạn xác nhận đã nhận đủ món ăn và đồng ý với số tiền trên
                        </p>
                    </div>
                </form>
            </div>
        </div>
        
        <?php else: ?>
        <div class="alert alert-info">
            <p>Không tìm thấy đơn hàng cho bàn này</p>
            <a href="customer_payment.php" class="btn btn-primary">Quay lại</a>
        </div>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Liên Hệ</h3>
                    <p>📍 123 Đường ABC, Quận 1, TP.HCM</p>
                    <p>📞 (028) 1234 5678</p>
                    <p>✉️ info@qlnhahang.com</p>
                </div>
                <div class="footer-section">
                    <h3>Giờ Mở Cửa</h3>
                    <p>Thứ 2 - Thứ 6: 10:00 - 22:00</p>
                    <p>Thứ 7 - Chủ nhật: 09:00 - 23:00</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 QL Nhà Hàng. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>

