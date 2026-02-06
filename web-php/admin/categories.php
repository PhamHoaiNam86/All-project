<?php
require_once 'auth.php';

$pdo = getDBConnection();

$error = '';
$success = '';

// Xử lý xóa danh mục
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $category_id = (int)$_GET['id'];
    if ($_GET['delete'] === 'confirm') {
        try {
            // Kiểm tra xem có sản phẩm nào thuộc danh mục này không
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
            $stmt->execute([$category_id]);
            $result = $stmt->fetch();
            
            if ($result['count'] > 0) {
                $error = "Không thể xóa danh mục này vì còn " . $result['count'] . " sản phẩm!";
            } else {
                $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
                $stmt->execute([$category_id]);
                $success = "Đã xóa danh mục thành công!";
            }
        } catch (PDOException $e) {
            $error = "Lỗi khi xóa danh mục: " . $e->getMessage();
        }
    }
}

// Lấy danh sách danh mục
$stmt = $pdo->query("
    SELECT c.*, COUNT(p.id) as product_count 
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    GROUP BY c.id 
    ORDER BY c.name
");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý danh mục - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <h1>Quản lý danh mục</h1>
            <div class="admin-info">
                <span>Xin chào, <strong><?php echo htmlspecialchars($admin_username); ?></strong></span>
                <a href="logout.php" class="btn-logout">Đăng xuất</a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="breadcrumb">
            <a href="index.php">Quản lý sản phẩm</a> | 
            <a href="categories.php">Quản lý danh mục</a> | 
            <a href="stats.php">Thống kê</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="admin-actions">
            <a href="add_category.php" class="btn-add">Thêm danh mục mới</a>
            <a href="index.php" class="btn-view-site">Quản lý sản phẩm</a>
        </div>

        <div class="products-table-container">
            <h2>Danh sách danh mục (<?php echo count($categories); ?>)</h2>
            
            <?php if (empty($categories)): ?>
                <p class="no-data">Chưa có danh mục nào. <a href="add_category.php">Thêm danh mục đầu tiên</a></p>
            <?php else: ?>
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên danh mục</th>
                            <th>Mô tả</th>
                            <th>Số sản phẩm</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?php echo $category['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($category['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($category['description'] ?? ''); ?></td>
                                <td><?php echo $category['product_count']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($category['created_at'])); ?></td>
                                <td class="actions">
                                    <a href="edit_category.php?id=<?php echo $category['id']; ?>" class="btn-edit">Sửa</a>
                                    <a href="delete_category.php?id=<?php echo $category['id']; ?>" class="btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')">Xóa</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>

