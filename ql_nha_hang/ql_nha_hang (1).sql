-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3309
-- Generation Time: Jan 02, 2026 at 04:16 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ql_nha_hang`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Khai vị', '2025-12-03 03:30:04'),
(2, 'Món chính', '2025-12-03 03:30:04'),
(3, 'Món phụ', '2025-12-03 03:30:04'),
(4, 'Tráng miệng', '2025-12-03 03:30:04'),
(5, 'Đồ uống', '2025-12-03 03:30:04');

-- --------------------------------------------------------

--
-- Table structure for table `dishes`
--

CREATE TABLE `dishes` (
  `id` int NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `status` enum('available','unavailable') DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dishes`
--

INSERT INTO `dishes` (`id`, `name`, `description`, `price`, `image`, `category_id`, `status`, `created_at`) VALUES
(1, 'Salad trộn', 'Salad rau củ tươi ngon', 45000.00, 'salad.jpg', 1, 'available', '2025-12-03 03:30:04'),
(2, 'Gỏi cuốn', 'Gỏi cuốn tôm thịt', 35000.00, 'assets/images/dishes/692fbdee9c1cb_1764736494.png', 1, 'available', '2025-12-03 03:30:04'),
(3, 'Bò bít tết', 'Bít tết bò Úc cao cấp', 250000.00, 'bo-bitet.jpg', 2, 'available', '2025-12-03 03:30:04'),
(4, 'Cá hồi nướng', 'Cá hồi Na Uy nướng muối ớt', 280000.00, 'ca-hoi.jpg', 2, 'available', '2025-12-03 03:30:04'),
(5, 'Cơm chiên dương châu', 'Cơm chiên hải sản', 65000.00, 'com-chien.jpg', 2, 'available', '2025-12-03 03:30:04'),
(6, 'Mì Ý sốt bò bằm', 'Mì Ý spaghetti sốt bò bằm', 85000.00, 'mi-y.jpg', 2, 'available', '2025-12-03 03:30:04'),
(7, 'Rau củ xào', 'Rau củ xào thập cẩm', 45000.00, 'rau-xao.jpg', 3, 'available', '2025-12-03 03:30:04'),
(8, 'Khoai tây chiên', 'Khoai tây chiên giòn', 35000.00, 'khoai-chien.jpg', 3, 'available', '2025-12-03 03:30:04'),
(9, 'Kem vani', 'Kem vani Ý', 35000.00, 'kem.jpg', 4, 'available', '2025-12-03 03:30:04'),
(10, 'Tiramisu', 'Bánh Tiramisu truyền thống', 55000.00, 'tiramisu.jpg', 4, 'available', '2025-12-03 03:30:04'),
(11, 'Nước ngọt', 'Coca/Pepsi/7Up', 15000.00, 'nuoc-ngot.jpg', 5, 'available', '2025-12-03 03:30:04'),
(12, 'Nước cam ép', 'Nước cam tươi ép', 25000.00, 'nuoc-cam.jpg', 5, 'available', '2025-12-03 03:30:04'),
(13, 'Trà đá', 'Trà đá miễn phí', 0.00, 'tra-da.jpg', 5, 'available', '2025-12-03 03:30:04'),
(14, 'Cà phê đen', 'Cà phê đen nóng/đá', 20000.00, 'ca-phe.jpg', 5, 'available', '2025-12-03 03:30:04');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `table_id` int NOT NULL,
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_amount` decimal(10,2) DEFAULT '0.00',
  `discount_amount` decimal(10,2) DEFAULT '0.00' COMMENT 'Số tiền giảm giá',
  `final_amount` decimal(10,2) DEFAULT '0.00' COMMENT 'Thành tiền cuối cùng',
  `status` enum('pending','preparing','completed','paid') DEFAULT 'pending',
  `payment_method` enum('cash','card','transfer') DEFAULT 'cash'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `table_id`, `order_date`, `total_amount`, `discount_amount`, `final_amount`, `status`, `payment_method`) VALUES
(1, NULL, 3, '2025-12-03 10:42:28', 450000.00, 0.00, 450000.00, 'pending', 'cash'),
(5, 4, 4, '2025-12-06 08:50:00', 665000.00, 0.00, 665000.00, 'pending', 'cash');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `dish_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('pending','preparing','ready','served') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `dish_id`, `quantity`, `price`, `status`, `created_at`) VALUES
(1, 1, 3, 1, 250000.00, 'pending', '2025-12-03 03:42:28'),
(2, 1, 5, 1, 65000.00, 'pending', '2025-12-03 03:42:28'),
(3, 1, 6, 1, 85000.00, 'pending', '2025-12-03 03:42:28'),
(4, 1, 9, 1, 35000.00, 'pending', '2025-12-03 03:42:28'),
(5, 1, 11, 1, 15000.00, 'pending', '2025-12-03 03:42:28'),
(12, 5, 3, 1, 250000.00, 'preparing', '2025-12-03 04:06:45'),
(13, 5, 4, 1, 280000.00, 'preparing', '2025-12-03 04:06:45'),
(14, 5, 1, 1, 45000.00, 'preparing', '2025-12-03 04:06:45'),
(15, 5, 1, 2, 45000.00, 'preparing', '2025-12-03 04:06:45');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` int NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Mã giảm giá (VD: VIP10, LOYALTY5)',
  `name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tên chương trình khuyến mãi',
  `description` text COLLATE utf8mb4_unicode_ci COMMENT 'Mô tả chi tiết',
  `discount_type` enum('percentage','fixed') COLLATE utf8mb4_unicode_ci DEFAULT 'percentage' COMMENT 'Loại giảm giá: phần trăm hoặc số tiền cố định',
  `discount_value` decimal(10,2) NOT NULL COMMENT 'Giá trị giảm giá (phần trăm hoặc số tiền)',
  `min_order_amount` decimal(10,2) DEFAULT '0.00' COMMENT 'Đơn hàng tối thiểu để áp dụng',
  `max_discount_amount` decimal(10,2) DEFAULT NULL COMMENT 'Số tiền giảm tối đa (cho loại percentage)',
  `min_reservations` int DEFAULT '0' COMMENT 'Số lần đặt bàn tối thiểu để áp dụng',
  `min_orders` int DEFAULT '0' COMMENT 'Số lần đặt món tối thiểu để áp dụng',
  `start_date` date DEFAULT NULL COMMENT 'Ngày bắt đầu',
  `end_date` date DEFAULT NULL COMMENT 'Ngày kết thúc',
  `usage_limit` int DEFAULT NULL COMMENT 'Giới hạn số lần sử dụng (NULL = không giới hạn)',
  `used_count` int DEFAULT '0' COMMENT 'Số lần đã sử dụng',
  `status` enum('active','inactive','expired') COLLATE utf8mb4_unicode_ci DEFAULT 'active' COMMENT 'Trạng thái',
  `auto_apply` tinyint(1) DEFAULT '0' COMMENT 'Tự động áp dụng cho khách hàng đủ điều kiện',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng khuyến mãi và mã giảm giá';

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`id`, `code`, `name`, `description`, `discount_type`, `discount_value`, `min_order_amount`, `max_discount_amount`, `min_reservations`, `min_orders`, `start_date`, `end_date`, `usage_limit`, `used_count`, `status`, `auto_apply`, `created_at`, `updated_at`) VALUES
(1, 'LOYALTY5', 'Khách hàng thân thiết - 5%', 'Giảm giá 5% cho khách hàng đã đặt bàn từ 3 lần trở lên', 'percentage', 5.00, 0.00, NULL, 3, 0, NULL, NULL, NULL, 0, 'active', 1, '2025-12-28 10:25:35', '2025-12-28 10:25:35'),
(2, 'LOYALTY10', 'Khách hàng VIP - 10%', 'Giảm giá 10% cho khách hàng đã đặt bàn từ 5 lần trở lên', 'percentage', 10.00, 0.00, NULL, 5, 0, NULL, NULL, NULL, 0, 'active', 1, '2025-12-28 10:25:35', '2025-12-28 10:25:35'),
(3, 'LOYALTY15', 'Khách hàng VVIP - 15%', 'Giảm giá 15% cho khách hàng đã đặt bàn từ 10 lần trở lên', 'percentage', 15.00, 0.00, NULL, 10, 0, NULL, NULL, NULL, 0, 'active', 1, '2025-12-28 10:25:35', '2025-12-28 10:25:35'),
(4, 'BIGORDER50K', 'Đơn hàng lớn - 50K', 'Giảm giá 50.000đ cho đơn hàng từ 500.000đ trở lên', 'fixed', 50000.00, 500000.00, NULL, 0, 0, NULL, NULL, NULL, 0, 'active', 1, '2025-12-28 10:25:35', '2025-12-28 10:25:35'),
(5, 'WELCOME10', 'Chào mừng - 10%', 'Giảm giá 10% cho đơn hàng đầu tiên', 'percentage', 10.00, 0.00, NULL, 0, 0, NULL, NULL, 100, 1, 'active', 0, '2025-12-28 10:25:35', '2025-12-28 10:33:08');

-- --------------------------------------------------------

--
-- Table structure for table `promotion_usage`
--

CREATE TABLE `promotion_usage` (
  `id` int NOT NULL,
  `promotion_id` int NOT NULL COMMENT 'ID mã giảm giá',
  `user_id` int DEFAULT NULL COMMENT 'ID người dùng',
  `order_id` int NOT NULL COMMENT 'ID đơn hàng',
  `discount_amount` decimal(10,2) NOT NULL COMMENT 'Số tiền đã giảm',
  `used_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian sử dụng'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Lịch sử sử dụng mã giảm giá';

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `reservation_date` date NOT NULL,
  `reservation_time` time NOT NULL,
  `number_of_guests` int NOT NULL,
  `table_id` int DEFAULT NULL,
  `notes` text,
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `customer_name`, `phone`, `email`, `reservation_date`, `reservation_time`, `number_of_guests`, `table_id`, `notes`, `status`, `created_at`) VALUES
(1, 4, 'phạm hoài Nam', '0987654321', 'demo@gmail.com', '2025-12-05', '04:39:00', 4, 3, '', 'pending', '2025-12-03 03:39:48'),
(2, 4, 'phạm hoài Nam', '0987654321', 'demo@gmail.com', '2025-12-06', '08:50:00', 3, 4, '\nĐã đặt món trước: 2 món, 45.000 đ\nĐã đặt món trước: 3 món, 530.000 đ\nĐã đặt món trước: 4 món, 575.000 đ\nĐã đặt món trước: 5 món, 665.000 đ', 'completed', '2025-12-03 03:50:52');

-- --------------------------------------------------------

--
-- Table structure for table `tables`
--

CREATE TABLE `tables` (
  `id` int NOT NULL,
  `table_number` varchar(10) NOT NULL,
  `capacity` int NOT NULL,
  `status` enum('empty','occupied','reserved') DEFAULT 'empty',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tables`
--

INSERT INTO `tables` (`id`, `table_number`, `capacity`, `status`, `created_at`) VALUES
(1, 'B01', 2, 'empty', '2025-12-03 03:30:04'),
(2, 'B02', 2, 'empty', '2025-12-03 03:30:04'),
(3, 'B03', 4, 'occupied', '2025-12-03 03:30:04'),
(4, 'B04', 4, 'reserved', '2025-12-03 03:30:04'),
(5, 'B05', 6, 'empty', '2025-12-03 03:30:04'),
(6, 'B06', 6, 'empty', '2025-12-03 03:30:04'),
(7, 'B07', 8, 'empty', '2025-12-03 03:30:04'),
(8, 'B08', 4, 'empty', '2025-12-03 03:30:04'),
(9, 'B09', 2, 'empty', '2025-12-03 03:30:04'),
(10, 'B10', 4, 'empty', '2025-12-03 03:30:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `full_name`, `phone`, `role`, `status`, `created_at`, `last_login`) VALUES
(1, 'admin@huongviet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Quản Trị Viên', '0901234567', 'admin', 'active', '2025-12-03 03:30:04', '2025-12-03 09:27:50'),
(2, 'khach1@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nguyễn Văn A', '0912345678', 'customer', 'active', '2025-12-03 03:30:04', NULL),
(3, 'khach2@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Trần Thị B', '0923456789', 'customer', 'active', '2025-12-03 03:30:04', NULL),
(4, 'demo@gmail.com', '$2y$10$iY0y.37PuWM668JUl5wuk.eYnps1IpFY2bUUDXkvy2xqNCD07W3e2', 'phạm hoài Nam', '0987654321', 'customer', 'active', '2025-12-03 03:32:56', '2025-12-03 09:25:30'),
(5, 'demo1@gmail.com', '$2y$10$OOSmZp39JedUl8Yjz3FEde8OwpckN/qhULz1DgAtuuUswcUkPS4Qm', 'demo 123', '0987654321', 'customer', 'active', '2025-12-28 09:56:55', NULL),
(6, 'demo2@gmail.com', '$2y$10$wmqyBfoA6rUmEOQgTj41le0s03PLls6g5kgYpXmmnulOscN8SqhJe', 'demo 1234', '0987654321', 'admin', 'active', '2025-12-28 09:58:03', '2025-12-28 10:01:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dishes`
--
ALTER TABLE `dishes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `table_id` (`table_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `dish_id` (`dish_id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_code` (`code`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_auto_apply` (`auto_apply`),
  ADD KEY `idx_dates` (`start_date`,`end_date`);

--
-- Indexes for table `promotion_usage`
--
ALTER TABLE `promotion_usage`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_promotion_id` (`promotion_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_used_at` (`used_at`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `table_id` (`table_id`);

--
-- Indexes for table `tables`
--
ALTER TABLE `tables`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `table_number` (`table_number`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `dishes`
--
ALTER TABLE `dishes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `promotion_usage`
--
ALTER TABLE `promotion_usage`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tables`
--
ALTER TABLE `tables`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dishes`
--
ALTER TABLE `dishes`
  ADD CONSTRAINT `dishes_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`dish_id`) REFERENCES `dishes` (`id`);

--
-- Constraints for table `promotion_usage`
--
ALTER TABLE `promotion_usage`
  ADD CONSTRAINT `promotion_usage_ibfk_1` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `promotion_usage_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `promotion_usage_ibfk_3` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
