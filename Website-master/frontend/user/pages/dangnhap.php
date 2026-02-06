<?php
    // Bao gồm file kết nối cơ sở dữ liệu
    include '../../../backend/config/database.php';

    // Khởi tạo các biến
    $phone_number = '';  // Biến lưu số điện thoại
    $password = '';       // Biến lưu mật khẩu
    $errors = [];         // Mảng lưu các lỗi khi xử lý form

    // Kiểm tra nếu người dùng gửi form
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Lấy dữ liệu từ form và loại bỏ khoảng trắng thừa
        $phone_number = trim($_POST['phone_number'] ?? '');
        $password = trim($_POST['password'] ?? '');

        // Kiểm tra dữ liệu đầu vào
        if (empty($phone_number)) {
            $errors['phone_number'] = 'Vui lòng nhập số điện thoại!';
        } elseif (!preg_match('/^[0-9]{10,15}$/', $phone_number)) { // Số điện thoại chỉ chứa 10-15 số
            $errors['phone_number'] = 'Số điện thoại không hợp lệ!';
        }

        if (empty($password)) {
            $errors['password'] = 'Vui lòng nhập mật khẩu!';
        }

        // Nếu không có lỗi, thực hiện kiểm tra trong cơ sở dữ liệu
        if (empty($errors)) {
            $sql = "SELECT * FROM users WHERE phone_number = ?";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("s", $phone_number);
            $stmt->execute();
            $result = $stmt->get_result();

            // Kiểm tra nếu người dùng tồn tại
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();

                // Kiểm tra mật khẩu
                if ($password === $user['password']) {
                    // Tạo session và chuyển hướng
                    session_start();
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['role'] = $user['role'];

                    if ($user['role'] === 'admin') {
                        header("Location: ../../admin/pages/dashboard.php");
                    } else {
                        header("Location: ../../user/pages/trangchu.php");
                    }
                    exit;
                } else {
                    $errors['password'] = 'Mật khẩu không đúng!';
                }
            } else {
                $errors['phone_number'] = 'Số điện thoại không tồn tại!';
            }

            // Đóng kết nối
            $stmt->close();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="Description" content="Enter your description here"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../../assets/css/dangnhap.css">
    <title>Đăng nhập</title>
</head>
<body>
    <!--Start Header-->
    <?php include '../includes/header.php'; ?>
    <!--End Header-->

    <main class="login" id="login">
        <div class="form-login">
            <div class="logo-image" id="logo-image">
                <img src="../../../assets/images/header/logo.png" alt="Phúc Long Logo">
            </div>
            <div class="title" id="title">
                <h3>Đăng Nhập</h3>
            </div>

            <!-- Form Đăng Nhập -->
            <form action="" method="POST" id="login-form">
                <!-- Input Số Điện Thoại -->
                <div class="mb-3">
                    <input 
                        type="text" 
                        class="form-control <?php echo isset($errors['phone_number']) ? 'is-invalid' : ''; ?>" 
                        id="phone_number" 
                        name="phone_number" 
                        placeholder="Số điện thoại" 
                        value="<?php echo htmlspecialchars($phone_number); ?>">
                    <div class="error" id="phone_number_error">
                        <?php echo $errors['phone_number'] ?? ''; ?>
                    </div>
                </div>

                <!-- Input Mật Khẩu -->
                <div class="mb-3">
                    <input 
                        type="password" 
                        class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" 
                        id="password" 
                        name="password" 
                        placeholder="Mật khẩu">
                    <div class="error" id="password_error">
                        <?php echo $errors['password'] ?? ''; ?>
                    </div>
                </div>

                <button type="submit" class="btn-login">Đăng nhập</button>
            </form>

            <div class="login-links">
                <a href="quenmatkhau.php">Quên mật khẩu?</a> | 
                <a href="dangky.php">Đăng ký</a>
            </div>
        </div>
    </main>

    <!--Start Footer-->
    <?php include '../includes/footer.php'; ?>
    <!--End Footer-->

    <script>
        // JavaScript xử lý lỗi động
        document.getElementById('phone_number').addEventListener('input', function () {
            const phoneField = this;
            const errorElement = document.getElementById('phone_number_error');
            if (phoneField.value.trim() !== '') {
                errorElement.textContent = '';
                phoneField.classList.remove('is-invalid');
            } else {
                errorElement.textContent = 'Vui lòng nhập số điện thoại!';
                phoneField.classList.add('is-invalid');
            }
        });

        document.getElementById('password').addEventListener('input', function () {
            const passwordField = this;
            const errorElement = document.getElementById('password_error');
            if (passwordField.value.trim() !== '') {
                errorElement.textContent = '';
                passwordField.classList.remove('is-invalid');
            } else {
                errorElement.textContent = 'Vui lòng nhập mật khẩu!';
                passwordField.classList.add('is-invalid');
            }
        });
    </script>
</body>
</html>
