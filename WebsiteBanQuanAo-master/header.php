<!-- header.php -->
<?php
include "Database/connectdb.php";

// Lấy danh sách các loại 'Áo'
$sql_ao = "SELECT DISTINCT phan_loai FROM san_pham WHERE phan_loai LIKE 'Áo%'";
$result_ao = mysqli_query($conn, $sql_ao);

// Lấy danh sách các loại 'Quần'
$sql_quan = "SELECT DISTINCT phan_loai FROM san_pham WHERE phan_loai LIKE 'Quần%'";
$result_quan = mysqli_query($conn, $sql_quan);
?>

<link rel="stylesheet" href="../css/header.css">
<header class="site-header">
    <!-- NAVBAR -->
    <div class="navbar">
        <div class="navbar-logo">
            <!-- Font Awesome 6 -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
            <a href="maincustomer.php"><img src="../Img/ClothiX.jpg" alt="Clothix.vn" style="height:80px"></a>
        </div>
        <div class="navbar-menu">
            <div class="dropdown">
                <a href="#" class="dropdown-toggle">Sản phẩm <i class="fa fa-caret-down"></i></a>
                <div class="dropdown-menu">
                    <div class="dropdown-column">
                        <div class="dropdown-title">Áo</div>
                        <?php while ($row = mysqli_fetch_assoc($result_ao)) { ?>
                            <a href="listsanpham.php?phan_loai=<?php echo urlencode($row['phan_loai']); ?>">
                                <?php echo $row['phan_loai']; ?>
                            </a>
                        <?php } ?>
                    </div>

                    <div class="dropdown-column">
                        <div class="dropdown-title">Quần</div>
                        <?php while ($row = mysqli_fetch_assoc($result_quan)) { ?>
                            <a href="listsanpham.php?phan_loai=<?php echo urlencode($row['phan_loai']); ?>">
                                <?php echo $row['phan_loai']; ?>
                            </a>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="dropdown">
                <a href="#">Hàng Mới <i class="fa fa-caret-down"></i></a>
                <div class="dropdown-menu">
                    <div class="dropdown-column">
                        <div class="dropdown-title">Áo mới</div>
                        <?php
                        $sql_new_ao = "SELECT DISTINCT phan_loai 
                            FROM san_pham 
                            WHERE phan_loai LIKE 'Áo%' 
                            AND ngay_tao >= DATE_SUB(NOW(), INTERVAL 1 MINUTE)";
                        $result_new_ao = mysqli_query($conn, $sql_new_ao);


                        if (mysqli_num_rows($result_new_ao) > 0) {
                            while ($row = mysqli_fetch_assoc($result_new_ao)) {
                                echo '<a href="listsanpham.php?phan_loai=' . urlencode($row['phan_loai']) . '">' . $row['phan_loai'] . '</a>';
                            }
                        } else {
                            echo '<span style="padding: 10px; display: block;">Không có sản phẩm mới</span>';
                        }
                        ?>
                    </div>

                    <div class="dropdown-column">
                        <div class="dropdown-title">Quần mới</div>
                        <?php
                        $sql_new_quan = "SELECT DISTINCT phan_loai 
                            FROM san_pham 
                            WHERE phan_loai LIKE 'Quần%' 
                            AND ngay_tao >= DATE_SUB(NOW(), INTERVAL 30 MINUTE)";
                        $result_new_quan = mysqli_query($conn, $sql_new_quan);


                        if (mysqli_num_rows($result_new_quan) > 0) {
                            while ($row = mysqli_fetch_assoc($result_new_quan)) {
                                echo '<a href="listsanpham.php?phan_loai=' . urlencode($row['phan_loai']) . '">' . $row['phan_loai'] . '</a>';
                            }
                        } else {
                            echo '<span style="padding: 10px; display: block;">Không có sản phẩm mới</span>';
                        }
                        ?>
                    </div>
                </div>
            </div>
            <a href="#">DENIM <i class="fa fa-caret-down"></i></a>
            <a href="#">TechUrban <i class="fa fa-caret-down"></i></a>
            <span class="outlet">
                <span>
                    <span class="sale">-50%</span>
                    <span>OUTLET</span>
                </span>
            </span>
        </div>

        <div class="navbar-icons">
            <i class="fa fa-search icon"></i>
            <?php

            if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                // Nếu là admin
                echo '<a href="admin.php"><i class="fa fa-user-shield icon"></i></a>';
            } else {
                // Nếu là user
                echo '<a href="profile.php"><i class="fa fa-user icon"></i></a>';
            }
            ?>
            <a href="location.php"><i class="fa fa-map-marker-alt icon"></i></a>
            <a href="shoppingcart.php" style="position:relative;">
                <i class="fa fa-shopping-cart icon"></i>
                <span class="cart-badge">0</span>
            </a>
        </div>
    </div>

    <!-- THANH TÌM KIẾM -->
    <div id="search-bar-container">
        <div class="search-wrapper">
            <input type="text" class="search-bar" placeholder="Tìm kiếm sản phẩm...">
            <button class="search-btn"><i class="fa fa-search"></i></button>
        </div>
        <div class="hot-keywords">
            <strong>Từ khóa nổi bật hôm nay</strong><br>
            <span>smartjean</span>
            <span>Áo thun</span>
            <span>Áo polo</span>
            <span>Quần short</span>
            <span>Áo khoác</span>
            <span>Quần tây</span>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const searchIcon = document.querySelector('.fa-search');
            const searchBar = document.getElementById('search-bar-container');
            const input = document.querySelector('.search-bar');

            searchIcon.addEventListener('click', function() {
                searchBar.classList.toggle('active');
                if (searchBar.classList.contains('active')) {
                    input.focus();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === "Escape") {
                    searchBar.classList.remove('active');
                }
            });
        });
    </script>
</header>