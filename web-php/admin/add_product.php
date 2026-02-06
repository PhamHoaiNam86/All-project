<?php
require_once 'auth.php';

$pdo = getDBConnection();

// Lấy danh sách danh mục
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';
    $category_id = $_POST['category_id'] ?? null;
    $stock = $_POST['stock'] ?? 0;
    $image = '';
    
    // Xử lý upload ảnh
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/../uploads/images/';
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        $file = $_FILES['image'];
        $file_type = $file['type'];
        $file_size = $file['size'];
        
        if (!in_array($file_type, $allowed_types)) {
            $error = 'Chỉ chấp nhận file ảnh định dạng: JPG, PNG, GIF, WEBP!';
        } elseif ($file_size > $max_size) {
            $error = 'Kích thước file không được vượt quá 5MB!';
        } else {
            // Tạo tên file unique
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $image = uniqid('product_') . '_' . time() . '.' . $extension;
            $upload_path = $upload_dir . $image;
            
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                // Upload thành công
            } else {
                $error = 'Lỗi khi upload ảnh!';
            }
        }
    } elseif (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $error = 'Lỗi khi upload ảnh: ' . $_FILES['image']['error'];
    }
    
    // Validation
    if (empty($name)) {
        $error = 'Vui lòng nhập tên sản phẩm!';
    } elseif (empty($price) || !is_numeric($price) || $price <= 0) {
        $error = 'Vui lòng nhập giá hợp lệ!';
    } elseif (!is_numeric($stock) || $stock < 0) {
        $error = 'Số lượng tồn kho không hợp lệ!';
    } elseif (empty($error)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, category_id, stock) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $name,
                $description,
                $price,
                $image ?: null,
                $category_id ?: null,
                (int)$stock
            ]);
            
            $success = "Đã thêm sản phẩm thành công!";
            
            // Reset form
            $name = $description = $price = '';
            $category_id = null;
            $stock = 0;
        } catch (PDOException $e) {
            $error = "Lỗi khi thêm sản phẩm: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <h1>Thêm sản phẩm mới</h1>
            <div class="admin-info">
                <span>Xin chào, <strong><?php echo htmlspecialchars($admin_username); ?></strong></span>
                <a href="logout.php" class="btn-logout">Đăng xuất</a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="breadcrumb">
            <a href="index.php">← Quay lại danh sách</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Tên sản phẩm <span class="required">*</span>:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="description">Mô tả:</label>
                    <textarea id="description" name="description" rows="5"><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Giá (VNĐ) <span class="required">*</span>:</label>
                        <input type="number" id="price" name="price" value="<?php echo htmlspecialchars($price ?? ''); ?>" min="0" step="1000" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Số lượng tồn kho:</label>
                        <input type="number" id="stock" name="stock" value="<?php echo htmlspecialchars($stock ?? 0); ?>" min="0" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="category_id">Danh mục:</label>
                    <select id="category_id" name="category_id">
                        <option value="">-- Chọn danh mục --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo (isset($category_id) && $category_id == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="image">Hình ảnh sản phẩm:</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                    <small>Chấp nhận: JPG, PNG, GIF, WEBP (tối đa 5MB)</small>
                    <div id="image-preview" style="margin-top: 10px;"></div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">Lưu sản phẩm</button>
                    <a href="index.php" class="btn-cancel">Hủy</a>
                </div>
            </form>
        </div>
        
        <script>
            document.getElementById('image').addEventListener('change', function(e) {
                const file = e.target.files[0];
                const preview = document.getElementById('image-preview');
                
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.innerHTML = '<img src="' + e.target.result + '" style="max-width: 300px; max-height: 300px; border-radius: 5px; margin-top: 10px;">';
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.innerHTML = '';
                }
            });
        </script>
    </main>
</body>
</html>

