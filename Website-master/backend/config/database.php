<?php
    // Kết nối cơ sở dữ liệu
    $servername = "localhost"; // Tên máy chủ cơ sở dữ liệu (ở đây là localhost, tức là máy chủ hiện tại)
    $username = "root"; // Tên người dùng kết nối cơ sở dữ liệu (ở đây là 'root', tài khoản mặc định của MySQL)
    $password = ""; // Mật khẩu của người dùng (ở đây là mật khẩu trống)
    $dbname = "phuclong"; // Tên cơ sở dữ liệu cần kết nối (ở đây là cơ sở dữ liệu "phuclong")
    $port = 3309; // Port mặc định của MySQL (thay đổi nếu MySQL của bạn dùng port khác)

    // Kết nối MySQL không chọn database trước (để có thể tạo database nếu chưa có)
    $mysqli = new mysqli($servername, $username, $password, '', $port);
    
    // Kiểm tra kết nối
    if ($mysqli->connect_error) {
        die("Kết nối thất bại: " . $mysqli->connect_error);
    }
    
    // Tạo database nếu chưa tồn tại
    $createDbQuery = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
    if (!$mysqli->query($createDbQuery)) {
        die("Lỗi tạo database: " . $mysqli->error);
    }
    
    // Chọn database
    $mysqli->select_db($dbname);
    
    // Thiết lập charset
    $mysqli->set_charset("utf8mb4");
?>
