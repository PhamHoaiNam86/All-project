<link rel="stylesheet" href="../css/sidebar.css">
<div class="sidebar">
    <div class="logo"><i class="fa fa-user"></i></div>
    <h2>Username</h2>
    <input type="text" class="search-box" placeholder="search">
    <ul>
        <li class="active"><i class="fa fa-home"></i><a href="admin.php">Số liệu</a></li>
        <li><i class="fa fa-chart-bar"></i><a href="bieu_do.php">Biểu đồ</a></li>
        <li><i class="fa fa-map"></i><a href="google_map.php">Google Map</a></li>
        <li><i class="fa fa-bell"></i><a href="themsanpham.php">Thêm sản phẩm</a></li>
        <li><i class="fa fa-sign-out-alt"></i><a href="login.php">Đăng xuất</a></li>
    </ul>
</div>
<script>
    // 1. Lấy URL tuyệt đối của trang hiện tại
    const currentUrl = window.location.href;

    // 2. Lặp qua tất cả các liên kết trong sidebar
    document.querySelectorAll('.sidebar ul li a').forEach(function(link) {

        // Lấy thẻ <li> cha của liên kết
        const listItem = link.parentElement;

        // Lấy URL tuyệt đối của liên kết (đảm bảo so sánh chính xác)
        const linkUrl = link.href;

        // 3. So sánh URL hiện tại với URL của liên kết
        if (currentUrl.includes(linkUrl)) {
            // Loại bỏ lớp 'active' khỏi tất cả <li> trước (đề phòng)
            document.querySelectorAll('.sidebar ul li').forEach(function(li) {
                li.classList.remove('active');
            });
            // Thêm lớp 'active' vào mục hiện tại nếu khớp
            listItem.classList.add('active');
        }
    });
</script>