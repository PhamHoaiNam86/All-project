<?php
    include '../../../backend/config/database.php';

    // Xử lý thêm sản phẩm
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $category = $_POST['category'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $image = $_FILES['image'];
            $imageName = time() . "_" . basename($image['name']);
            $uploadDir = "../../../assets/images/products/"; // Thay đổi đường dẫn phù hợp
            $uploadFilePath = $uploadDir . $imageName;

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (move_uploaded_file($image['tmp_name'], $uploadFilePath)) {
                $imageUrl = $uploadFilePath;

                $sql = "INSERT INTO products (name, price, category, image_url) VALUES (?, ?, ?, ?)";
                $stmt = $mysqli->prepare($sql);
                $stmt->bind_param("sdss", $name, $price, $category, $imageUrl);

                if ($stmt->execute()) {
                    header("Location: quanlysanpham.php"); // Redirect lại trang danh sách sản phẩm
                    exit();
                } else {
                    echo "Lỗi: " . $stmt->error;
                }

                $stmt->close();
            } else {
                echo "Lỗi khi tải lên hình ảnh.";
            }
        } else {
            echo "Vui lòng chọn một hình ảnh.";
        }
    }

    // Cập nhật sản phẩm
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
        $productId = $_POST['update_id'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $category = $_POST['category'];

        // Kiểm tra và xử lý hình ảnh
        $imageUrl = $_POST['current_image']; // Giá trị hình ảnh cũ, giữ nếu không thay đổi

        // Kiểm tra xem người dùng có tải lên hình ảnh mới hay không
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $image = $_FILES['image'];
            $imageName = time() . "_" . basename($image['name']);
            $uploadDir = "../../../assets/images/products/";
            $uploadFilePath = $uploadDir . $imageName;

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (move_uploaded_file($image['tmp_name'], $uploadFilePath)) {
                $imageUrl = $uploadFilePath; // Cập nhật hình ảnh mới
            } else {
                echo "Lỗi khi tải lên hình ảnh.";
                exit();
            }
        }

        // Cập nhật thông tin sản phẩm trong database
        $update_query = "UPDATE products SET name = ?, price = ?, category = ?, image_url = ? WHERE id = ?";
        $stmt = $mysqli->prepare($update_query);
        $stmt->bind_param("sdssi", $name, $price, $category, $imageUrl, $productId);

        if ($stmt->execute()) {
            header("Location: quanlysanpham.php?success=1"); // Redirect sau khi cập nhật thành công
            exit();
        } else {
            echo "Lỗi cập nhật sản phẩm: " . $mysqli->error;
        }

        $stmt->close();
    }

    // Query lấy thông tin sản phẩm cần sửa
    if (isset($_GET['edit_id'])) {
        $edit_id = $_GET['edit_id'];
        $edit_query = "SELECT * FROM products WHERE id = ?";
        $stmt = $mysqli->prepare($edit_query);
        $stmt->bind_param("i", $edit_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        $stmt->close();
    }

    // Xử lý xóa sản phẩm
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
        $delete_id = $_POST['delete_id'];

        // Kiểm tra ID có hợp lệ hay không
        if (!empty($delete_id)) {
            $delete_query = "DELETE FROM products WHERE id = ?";
            $stmt = $mysqli->prepare($delete_query);
            $stmt->bind_param("i", $delete_id);

            if ($stmt->execute()) {
                header("Location: quanlysanpham.php?success=1"); // Redirect sau khi xóa
                exit();
            } else {
                echo "Lỗi xóa sản phẩm: " . $mysqli->error;
            }

            $stmt->close();
        } else {
            echo "ID không hợp lệ.";
        }
    }

    // Query lấy thông tin tất cả các sản phẩm
    $product_query = "SELECT * FROM products";
    $product_result = $mysqli->query($product_query);

    if (!$product_result) {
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
    <link rel="stylesheet" href="../../../assets/css/quanlysanpham.css">
    <title>Quản lý sản phẩm</title>
</head>
<body>
    <!-- Start Sidebar-->
    <div class="sidebar">
        <?php include '../includes/sidebar.php'; ?>
    </div>
    <!-- End Sidebar-->

    <div class="container my-4" style="margin-left: 250px;">
        <h3 class="mb-4" style="text-align: center; color: #006838;"><b>Danh Sách Sản Phẩm</b></h3>
        <!-- Nút thêm sản phẩm -->
        <button class="btn btn-success mb-3" id="btnAddProduct" data-bs-toggle="modal" data-bs-target="#productModal">
            Thêm sản phẩm
        </button>
        <!-- Bảng danh sách sản phẩm -->
        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="text-align: center; color: #006838;">ID</th>
                            <th style="text-align: center; color: #006838;">Hình Ảnh</th>
                            <th style="text-align: center; color: #006838;">Tên Sản Phẩm</th>
                            <th style="text-align: center; color: #006838;">Giá</th>
                            <th style="text-align: center; color: #006838;">Danh Mục</th>
                            <th style="text-align: center; color: #006838;">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($product = $product_result->fetch_assoc()): ?>
                            <tr>
                                <td style="text-align: center;"><?= htmlspecialchars($product['id']) ?></td>
                                <td style="text-align: center;"><img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-image" width="100" height="100"></td>
                                <td style="text-align: center;"><?= htmlspecialchars($product['name']) ?></td>
                                <td style="text-align: center;"><?= number_format($product['price'], 0, ',', '.') ?> ₫</td>
                                <td style="text-align: center;"><?= htmlspecialchars($product['category']) ?></td>
                                <td style="text-align: center;">
                                    <button class="btn btn-primary btn-sm btn-edit" data-id="<?= $product['id'] ?>" 
                                            data-name="<?= htmlspecialchars($product['name']) ?>" 
                                            data-price="<?= $product['price'] ?>" 
                                            data-category="<?= htmlspecialchars($product['category']) ?>"
                                            data-image="<?= htmlspecialchars($product['image_url']) ?>" 
                                            data-bs-toggle="modal" data-bs-target="#editProductModal">
                                        Sửa
                                    </button>
                                    <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $product['id'] ?>" data-bs-toggle="modal" data-bs-target="#deleteProductModal">
                                        Xóa
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Thêm Sản Phẩm -->
    <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="productForm" action="" method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="productModalLabel" style="color: #006838;"><b>Thêm Sản Phẩm</b></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Tên sản phẩm:</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Nhập tên sản phẩm" required >
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Giá:</label>
                            <input type="number" name="price" id="price" class="form-control" step="0.01" placeholder="Nhập giá sản phẩm" required>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">Danh mục:</label>
                            <input type="text" name="category" id="category" class="form-control" placeholder="Nhập danh mục sản phẩm" required>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Hình ảnh:</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary" style="background-color: #006838;"><b>Thêm Sản Phẩm</b></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Sửa Sản Phẩm -->
    <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editProductForm" action="" method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editProductModalLabel" style="color: #006838;"><b>Sửa Sản Phẩm</b></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="update_id" id="editProductId">
                        <input type="hidden" name="current_image" id="currentImage">

                        <div class="mb-3">
                            <label for="editName" class="form-label">Tên sản phẩm:</label>
                            <input type="text" name="name" id="editName" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="editPrice" class="form-label">Giá:</label>
                            <input type="number" name="price" id="editPrice" class="form-control" step="0.01" required>
                        </div>

                        <div class="mb-3">
                            <label for="editCategory" class="form-label">Danh mục:</label>
                            <input type="text" name="category" id="editCategory" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="editImage" class="form-label">Hình ảnh:</label>
                            <input type="file" name="image" id="editImage" class="form-control" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label for="currentImagePreview" class="form-label">Hình ảnh hiện tại:</label>
                            <img src="" id="currentImagePreview" class="img-fluid" width="100" height="100">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary" style="background-color: #006838;"><b>Lưu Thay Đổi</b></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Xóa Sản Phẩm -->
    <div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="deleteProductForm" action="" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteProductModalLabel" style="color: #006838;"><b>Xác Nhận Xóa</b></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Bạn có chắc chắn muốn xóa sản phẩm này?</p>
                        <input type="hidden" name="delete_id" id="deleteProductId">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-danger">Xóa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Gán giá trị cho form sửa sản phẩm
            const editButtons = document.querySelectorAll('.btn-edit');
            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.getAttribute('data-id');
                    const name = this.getAttribute('data-name');
                    const price = this.getAttribute('data-price');
                    const category = this.getAttribute('data-category');
                    const imageUrl = this.getAttribute('data-image');

                    document.getElementById('editProductId').value = id;
                    document.getElementById('editName').value = name;
                    document.getElementById('editPrice').value = price;
                    document.getElementById('editCategory').value = category;
                    document.getElementById('currentImage').value = imageUrl;
                    document.getElementById('currentImagePreview').src = imageUrl;
                });
            });
        });
    </script> 
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Gán ID cho modal xóa sản phẩm
            const deleteButtons = document.querySelectorAll('.btn-delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.getAttribute('data-id');
                    document.getElementById('deleteProductId').value = id;
                });
            });
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
</body>
</html>
