<?php
// Kết nối đến cơ sở dữ liệu
// Lưu ý: Sinh viên cần thay đổi đường dẫn đúng theo cấu trúc thư mục của dự án của mình.
include '../../../backend/config/database.php'; // Đảm bảo rằng tệp cấu hình database.php đúng và tồn tại.

// Khởi tạo mảng để lưu trữ các lỗi từ form đăng ký
$errors = [
    'full_name' => '',  // Lỗi cho trường họ và tên
    'phone_number' => '', // Lỗi cho trường số điện thoại
    'password' => ''  // Lỗi cho trường mật khẩu
];

// Kiểm tra xem người dùng có gửi form hay không (phương thức POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Lấy giá trị người dùng nhập vào từ form
    $full_name = trim($_POST['full_name']); // Họ và tên
    $phone_number = trim($_POST['phone_number']); // Số điện thoại
    $password = trim($_POST['password']); // Mật khẩu

    // Kiểm tra trường họ và tên không được để trống
    if (empty($full_name)) {
        $errors['full_name'] = "Vui lòng nhập họ và tên!";
    }

    // Kiểm tra trường số điện thoại
    if (empty($phone_number)) {
        $errors['phone_number'] = "Vui lòng nhập số điện thoại!";
    } elseif (!preg_match('/^[0-9]{10,15}$/', $phone_number)) {
        // Kiểm tra số điện thoại phải đúng định dạng (chỉ có số và từ 10 đến 15 ký tự)
        $errors['phone_number'] = "Số điện thoại không hợp lệ!";
    } else {
        // Kiểm tra xem số điện thoại đã được đăng ký chưa (truy vấn cơ sở dữ liệu)
        $sql_check_phone = "SELECT * FROM users WHERE phone_number = ?"; // Câu lệnh SQL chuẩn bị kiểm tra số điện thoại
        $stmt_check_phone = $mysqli->prepare($sql_check_phone);
        $stmt_check_phone->bind_param("s", $phone_number);  // Sử dụng prepared statement để ngăn ngừa SQL Injection
        $stmt_check_phone->execute();
        $result_check_phone = $stmt_check_phone->get_result();
        
        // Kiểm tra nếu có người dùng đã đăng ký với số điện thoại này
        if ($result_check_phone->num_rows > 0) {
            $errors['phone_number'] = "Số điện thoại này đã được đăng ký!";
        }
        $stmt_check_phone->close(); // Đóng statement sau khi sử dụng
    }

    // Kiểm tra mật khẩu (ít nhất phải có 6 ký tự)
    if (empty($password)) {
        $errors['password'] = "Vui lòng nhập mật khẩu!";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Mật khẩu phải có ít nhất 6 ký tự!";
    }

    // Nếu không có lỗi nào, tiến hành lưu thông tin vào cơ sở dữ liệu
    if (empty(array_filter($errors))) {  // Kiểm tra nếu mảng lỗi không có giá trị
        // Không mã hóa mật khẩu mà lưu trực tiếp vào cơ sở dữ liệu
        // Lưu mật khẩu dưới dạng văn bản thuần túy, tuy nhiên điều này không an toàn trong thực tế.
        
        // Câu lệnh SQL để lưu thông tin người dùng vào cơ sở dữ liệu
        $sql = "INSERT INTO users (full_name, phone_number, password, role) VALUES (?, ?, ?, 'user')";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sss", $full_name, $phone_number, $password);  // Bind các tham số vào câu lệnh SQL

        // Thực thi câu lệnh và kiểm tra nếu thành công
        if ($stmt->execute()) {
            // Sau khi đăng ký thành công, chuyển hướng đến trang đăng nhập
            header("Location: dangnhap.php");
            exit;
        } else {
            // Nếu có lỗi trong quá trình lưu dữ liệu, thông báo lỗi cho người dùng
            $errors['general'] = "Đã có lỗi xảy ra. Vui lòng thử lại!";
        }
        $stmt->close(); // Đóng statement sau khi sử dụng
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../../assets/css/dangky.css">
    <title>Đăng ký tài khoản</title>
</head>
<body>
    <!-- Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Form đăng ký -->
    <main class="register" id="register">
        <div class="form-register">
            <div class="logo-image" id="logo-image">
                <img src="../../../assets/images/header/logo.png" alt="Logo Phúc Long">
            </div>
            <div class="title" id="title">
                <h3>Đăng Ký Tài Khoản</h3>
            </div>

            <form action="" method="POST" id="register-form">
                <!-- Họ và tên -->
                <div class="mb-3">
                    <input type="text" 
                           class="form-control <?php echo $errors['full_name'] ? 'is-invalid' : ''; ?>" 
                           name="full_name" 
                           placeholder="Họ và tên" 
                           value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>"
                           id="full_name">
                    <div class="error"><?php echo $errors['full_name'] ?? ''; ?></div>
                </div>

                <!-- Số điện thoại -->
                <div class="mb-3">
                    <input type="text" 
                           class="form-control <?php echo $errors['phone_number'] ? 'is-invalid' : ''; ?>" 
                           name="phone_number" 
                           placeholder="Số điện thoại" 
                           value="<?php echo htmlspecialchars($_POST['phone_number'] ?? ''); ?>"
                           id="phone_number">
                    <div class="error"><?php echo $errors['phone_number'] ?? ''; ?></div>
                </div>

                <!-- Mật khẩu -->
                <div class="mb-3">
                    <input type="password" 
                           class="form-control <?php echo $errors['password'] ? 'is-invalid' : ''; ?>" 
                           name="password" 
                           placeholder="Mật khẩu"
                           id="password">
                    <div class="error"><?php echo $errors['password'] ?? ''; ?></div>
                </div>

                <button type="submit" class="btn-register">Đăng ký</button>
            </form>

            <div class="login-links">
                <a href="#">Bạn đã có tài khoản?</a> | 
                <a href="dangnhap.php">Đăng nhập</a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
    <script>
        // Kiểm tra khi người dùng nhập dữ liệu vào các trường
        document.getElementById('full_name').addEventListener('input', function() {
            const full_name = this.value.trim();
            const errorElement = this.nextElementSibling;
            if (full_name === '') {
                errorElement.textContent = 'Vui lòng nhập họ và tên!';
                this.classList.add('is-invalid');
            } else {
                errorElement.textContent = '';
                this.classList.remove('is-invalid');
            }
        });

        document.getElementById('phone_number').addEventListener('input', function() {
            const phone_number = this.value.trim();
            const errorElement = this.nextElementSibling;
            const phoneRegex = /^[0-9]{10,15}$/;
            if (phone_number === '') {
                errorElement.textContent = 'Vui lòng nhập số điện thoại!';
                this.classList.add('is-invalid');
            } else if (!phoneRegex.test(phone_number)) {
                errorElement.textContent = 'Số điện thoại không hợp lệ!';
                this.classList.add('is-invalid');
            } else {
                errorElement.textContent = '';
                this.classList.remove('is-invalid');
            }
        });

        document.getElementById('password').addEventListener('input', function() {
            const password = this.value.trim();
            const errorElement = this.nextElementSibling;
            if (password === '') {
                errorElement.textContent = 'Vui lòng nhập mật khẩu!';
                this.classList.add('is-invalid');
            } else if (password.length < 6) {
                errorElement.textContent = 'Mật khẩu phải có ít nhất 6 ký tự!';
                this.classList.add('is-invalid');
            } else {
                errorElement.textContent = '';
                this.classList.remove('is-invalid');
            }
        });
    </script>
</body>
</html>
