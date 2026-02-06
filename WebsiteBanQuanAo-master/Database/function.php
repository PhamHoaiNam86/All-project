<?php
include "connectdb.php";
session_start();

function dang_ky($tai_khoan, $mat_khau, $email): bool|int {
    global $conn;

    // Kiểm tra tài khoản đã tồn tại chưa
    $sql_check = "SELECT * FROM `user` WHERE tai_khoan = '$tai_khoan' OR email = '$email'";
    $kq_check = mysqli_query($conn, $sql_check);

    if (mysqli_num_rows($kq_check) > 0) {
        return 0; // tài khoản đã tồn tại
    }

    // Mã hóa mật khẩu trước khi lưu (MD5)
    $mat_khau = md5($mat_khau);

    // Nếu chưa tồn tại thì thêm mới
    $sql = "INSERT INTO `user`(`tai_khoan`, `mat_khau`, `email`)
            VALUES ('$tai_khoan','$mat_khau','$email')";

    if (mysqli_query($conn, $sql)) {
        return 1; // thành công
    } else {
        return -1; // lỗi
    }
}

function check_exist_account($tai_khoan){
    global $conn;
    $sql = "SELECT * FROM `user` WHERE `tai_khoan` = '$tai_khoan'";
    $kq = mysqli_query($conn,$sql);
    if(mysqli_num_rows($kq) > 0){
        return 1;
    } else {
        return 0;
    }
}

function check_dang_nhap($tai_khoan, $mat_khau){
    global $conn;

    $sql = "SELECT * FROM `user` 
            WHERE (`tai_khoan` = '$tai_khoan' OR `email` = '$tai_khoan') 
              AND `mat_khau` = '$mat_khau'";

              echo "<pre>DEBUG SQL: $sql</pre>";

    $kq = mysqli_query($conn, $sql);

    if (!$kq) {
        die("Lỗi SQL: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($kq) > 0){
        return 1;
    } else {
        return 0;
    }
}

function lay_tai_khoan($tk, $mk){
    global $conn;

    $sql = "SELECT * FROM `user` 
            WHERE (`tai_khoan` = '$tk' OR `email` = '$tk') 
              AND `mat_khau` = '$mk'";
    $kq = mysqli_query($conn,$sql);

    if(mysqli_num_rows($kq) > 0){
        $row = mysqli_fetch_array($kq);
        return $row;
    } else {
        return 0;
    }
}
?>

<?php
// Thêm sản phẩm
function them_san_pham($ten_san_pham, $gia, $mo_ta, $file, $phan_loai) {
    global $conn;
    $hinh_anh = "";

    // Upload ảnh
    if (isset($file) && $file['error'] == 0) {
        $target_dir  = "../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $hinh_anh = $target_dir . basename($file["name"]);
        move_uploaded_file($file["tmp_name"], $hinh_anh);
    }

    // Câu lệnh SQL thêm sản phẩm
    $sql = "INSERT INTO san_pham (ten_san_pham, gia, mo_ta, hinh_anh, phan_loai) 
            VALUES ('$ten_san_pham', '$gia', '$mo_ta', '$hinh_anh', '$phan_loai')";

    if (mysqli_query($conn, $sql)) {
        return true;
    } else {
        return "Lỗi: " . mysqli_error($conn);
    }
}

?>
<?php
// Lấy danh sách sản phẩm
function get_all_products() {
    global $conn;
    $sql = "SELECT * FROM san_pham ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    $products = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
    }
    return $products;
}
?>

