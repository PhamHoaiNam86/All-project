-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3309
-- Generation Time: Jan 08, 2026 at 04:14 PM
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
-- Database: `thietbidientudb`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `Id` int NOT NULL,
  `Name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`Id`, `Name`, `Description`, `CreatedAt`) VALUES
(1, 'Điện thoại', 'Điện thoại di động các loại', '2025-12-05 16:54:40'),
(2, 'Laptop', 'Máy tính xách tay', '2025-12-05 16:54:40'),
(3, 'Tivi', 'Tivi thông minh', '2025-12-05 16:54:40'),
(4, 'Tủ lạnh', 'Tủ lạnh gia đình', '2025-12-05 16:54:40'),
(5, 'Máy giặt', 'Máy giặt các loại', '2025-12-05 16:54:40');

-- --------------------------------------------------------

--
-- Table structure for table `chathistories`
--

CREATE TABLE `chathistories` (
  `Id` int NOT NULL,
  `UserId` int DEFAULT NULL,
  `SessionId` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `Response` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chathistories`
--

INSERT INTO `chathistories` (`Id`, `UserId`, `SessionId`, `Message`, `Response`, `CreatedAt`) VALUES
(1, NULL, 'e74abe70-2048-1c26-b54f-a085b6ce4b5d', '1+1', 'Xin chào! Tôi là trợ lý AI của Thiết Bị Điện Tử.\n\nTôi có thể giúp bạn về:\n• Thông tin sản phẩm\n• Giá cả và tồn kho\n• Đơn hàng\n• Giao hàng\n• Chính sách đổi trả\n• Thanh toán\n• Liên hệ\n\nVui lòng đặt câu hỏi cụ thể để tôi hỗ trợ tốt hơn!', '2026-01-07 09:36:30'),
(2, NULL, '53174805-fcbb-f5c1-0634-333ed89e8bd1', '1+1', 'Xin chào! Tôi là trợ lý AI của Thiết Bị Điện Tử.\n\nTôi có thể giúp bạn về:\n• Thông tin sản phẩm\n• Giá cả và tồn kho\n• Đơn hàng\n• Giao hàng\n• Chính sách đổi trả\n• Thanh toán\n• Liên hệ\n\nVui lòng đặt câu hỏi cụ thể để tôi hỗ trợ tốt hơn!', '2026-01-07 09:36:52'),
(3, NULL, 'aabf273c-e8ac-3442-62ae-e9fddca6d601', 'Giá iPhone bao nhiêu?', 'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:40:04'),
(4, NULL, 'f673bc5f-454e-6ec5-4b8f-fbdd94c05067', 'LG giá bao nhiêu?', 'LG OLED 55 inch có giá 32,990,000 đ. Sản phẩm còn 10 trong kho. Tivi OLED cao cấp 4K, độ tương phản vô hạn, Dolby Vision', '2026-01-07 09:40:24'),
(5, NULL, 'e8caddfa-bf92-bce3-0c9a-a686e1b7d42f', 'Thanh toán như thế nào?', 'Chúng tôi hỗ trợ các hình thức thanh toán:\n• Thanh toán khi nhận hàng (COD)\n• Thanh toán online qua VNPay\n• Chuyển khoản ngân hàng\n\nBạn có thể chọn phương thức thanh toán khi đặt hàng!', '2026-01-07 09:40:45'),
(6, NULL, '235d38f4-a72e-d41e-3877-abd47ce19eae', 'LG giá bao nhiêu?', 'LG OLED 55 inch có giá 32,990,000 đ. Sản phẩm còn 10 trong kho. Tivi OLED cao cấp 4K, độ tương phản vô hạn, Dolby Vision', '2026-01-07 09:45:23'),
(7, NULL, '23b536e8-efe8-3855-564c-1f5a633eceb9', 'Giá iPhone bao nhiêu?', 'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:45:28'),
(8, NULL, '7b5cd49f-77d7-490a-3742-46045b1585c5', 'LG giá bao nhiêu?', 'LG OLED 55 inch có giá 32,990,000 đ. Sản phẩm còn 10 trong kho. Tivi OLED cao cấp 4K, độ tương phản vô hạn, Dolby Vision', '2026-01-07 09:45:39'),
(9, NULL, '381351ea-7cc8-e292-c86d-84530cdad508', 'Giá iPhone bao nhiêu?', 'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:47:21'),
(10, NULL, '1c2430f4-a767-924c-a365-91ed0a06afe6', 'Giá iPhone bao nhiêu?', 'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:50:08'),
(11, NULL, 'e93d7705-6707-8dae-b353-2b4915d8a3a0', 'Giá iPhone bao nhiêu?', 'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:50:11'),
(12, NULL, 'ebad20c3-2289-47e0-94d2-35238f608cfe', 'Giá iPhone bao nhiêu?', 'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:50:16'),
(13, NULL, 'd7e193e6-ac18-50a3-8fc2-050b18608fc8', 'Giá iPhone bao nhiêu?', 'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:50:22'),
(14, NULL, 'eabef442-3531-d9e4-cff2-9b33a5ddcf61', 'iphone 15 giá bao nhiêu', '📱 iPhone 15 Pro Max\n📂 Danh mục: Điện thoại\n\n💰 Giá: 29,990,000 đ\n\nBạn có thể xem chi tiết và đặt mua sản phẩm này trên trang chủ!', '2026-01-08 09:04:21'),
(15, NULL, '7b0c7c58-b561-b251-c697-baee53fc62b2', 'Giao hàng iPhone 15 Pro Max mất bao lâu?', '📱 iPhone 15 Pro Max\n📂 Danh mục: Điện thoại\n\n📝 Mô tả: Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch\n💰 Giá: 29,990,000 đ\n📦 Tồn kho: 50 sản phẩm\n\nBạn có thể xem chi tiết và đặt mua sản phẩm này trên trang chủ!', '2026-01-08 09:04:44'),
(16, NULL, '231c74cc-e103-6d8c-65c7-f120ca2cd796', 'Laptop giá dưới 30 triệu', 'Chúng tôi có các sản phẩm trong danh mục Laptop sau:\n• MacBook Pro M3 14 inch - 45,990,000 đ ✅ Còn hàng\n• Dell XPS 15 - 35,990,000 đ ✅ Còn hàng\n• Asus ROG Zephyrus G14 - 38,990,000 đ ✅ Còn hàng\n\nBạn có thể hỏi tên sản phẩm cụ thể để biết thêm chi tiết!', '2026-01-08 09:05:10'),
(17, NULL, 'd408c6c8-713e-f78a-3fea-d9c34bca5541', 'iphone 15 giá bao nhiêu', '📱 iPhone 15 Pro Max\n📂 Danh mục: Điện thoại\n\n💰 Giá: 29,990,000 đ\n\nBạn có thể xem chi tiết và đặt mua sản phẩm này trên trang chủ!', '2026-01-08 13:34:20'),
(18, NULL, 'd450f623-3179-802f-7550-08fafb10e265', 'có mấy loại laptop', 'Chúng tôi có các sản phẩm trong danh mục Laptop sau:\n• MacBook Pro M3 14 inch - 45,990,000 đ ✅ Còn hàng\n• Dell XPS 15 - 35,990,000 đ ✅ Còn hàng\n• Asus ROG Zephyrus G14 - 38,990,000 đ ✅ Còn hàng\n\nBạn có thể hỏi tên sản phẩm cụ thể để biết thêm chi tiết!', '2026-01-08 13:34:30'),
(19, NULL, 'e8d30452-0410-6b1d-f2e9-bf0595c1859e', 'iphone 15 giá bn', '📱 iPhone 15 Pro Max\n📂 Danh mục: Điện thoại\n\n💰 Giá: 29,990,000 đ\n\nBạn có thể xem chi tiết và đặt mua sản phẩm này trên trang chủ!', '2026-01-08 13:37:17'),
(20, 1, '6d312212-085b-3b4f-ec6c-f0c19f56a90c', 'có bao nhiêu danh mục sản phẩm', 'Chúng tôi có các sản phẩm sau:\n• iPhone 15 Pro Max - 29,990,000 đ ✅ Còn hàng\n• Samsung Galaxy S24 Ultra - 22,990,000 đ ✅ Còn hàng\n• Xiaomi 14 Pro - 18,990,000 đ ✅ Còn hàng\n• MacBook Pro M3 14 inch - 45,990,000 đ ✅ Còn hàng\n• Dell XPS 15 - 35,990,000 đ ✅ Còn hàng\n• Asus ROG Zephyrus G14 - 38,990,000 đ ✅ Còn hàng\n• Samsung QLED 65 inch - 25,990,000 đ ✅ Còn hàng\n• LG OLED 55 inch - 32,990,000 đ ✅ Còn hàng\n• Sony Bravia XR 50 inch - 22,990,000 đ ✅ Còn hàng\n• Tủ lạnh Samsung Inverter 280L - 12,990,000 đ ✅ Còn hàng\n\nBạn có thể hỏi tên sản phẩm cụ thể để biết thêm chi tiết!', '2026-01-08 13:40:59'),
(21, 1, '6d312212-085b-3b4f-ec6c-f0c19f56a90c', 'tivi giá bao nhiêu', 'Chúng tôi có các sản phẩm trong danh mục Tivi sau:\n• Samsung QLED 65 inch - 25,990,000 đ ✅ Còn hàng\n• LG OLED 55 inch - 32,990,000 đ ✅ Còn hàng\n• Sony Bravia XR 50 inch - 22,990,000 đ ✅ Còn hàng\n\nBạn có thể hỏi tên sản phẩm cụ thể để biết thêm chi tiết!', '2026-01-08 13:48:12');

-- --------------------------------------------------------

--
-- Table structure for table `orderdetails`
--

CREATE TABLE `orderdetails` (
  `Id` int NOT NULL,
  `OrderId` int NOT NULL,
  `ProductId` int NOT NULL,
  `Quantity` int NOT NULL,
  `Price` decimal(18,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orderdetails`
--

INSERT INTO `orderdetails` (`Id`, `OrderId`, `ProductId`, `Quantity`, `Price`) VALUES
(1, 1, 1, 2, 29990000);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `Id` int NOT NULL,
  `UserId` int NOT NULL,
  `TotalAmount` decimal(18,0) NOT NULL,
  `Status` int NOT NULL DEFAULT '0' COMMENT '0:Pending, 1:Confirmed, 2:Shipping, 3:Completed, 4:Cancelled',
  `PaymentMethod` int NOT NULL DEFAULT '0' COMMENT '0:COD, 1:VNPay',
  `PaymentStatus` int NOT NULL DEFAULT '0' COMMENT '0:Pending, 1:Paid, 2:Failed',
  `PaymentTransactionId` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `PaymentDate` datetime DEFAULT NULL,
  `CustomerName` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `CustomerPhone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `CustomerAddress` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Notes` text COLLATE utf8mb4_unicode_ci,
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`Id`, `UserId`, `TotalAmount`, `Status`, `PaymentMethod`, `PaymentStatus`, `PaymentTransactionId`, `PaymentDate`, `CustomerName`, `CustomerPhone`, `CustomerAddress`, `Notes`, `CreatedAt`) VALUES
(1, 1, 59980000, 4, 0, 0, NULL, NULL, 'Winifred Duffy', '+1 (567) 704-9148', 'Consectetur sit nemo', 'Aut rerum dolores in', '2026-01-08 13:39:25');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `Id` int NOT NULL,
  `Name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Description` text COLLATE utf8mb4_unicode_ci,
  `Price` decimal(18,0) NOT NULL,
  `Stock` int NOT NULL DEFAULT '0',
  `Image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '/images/default-product.jpg',
  `CategoryId` int NOT NULL,
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`Id`, `Name`, `Description`, `Price`, `Stock`, `Image`, `CategoryId`, `CreatedAt`) VALUES
(1, 'iPhone 15 Pro Max', 'Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', 29990000, 48, '/uploads/products/f12b3690-f2fe-4c84-b164-eef6e2e4aace.png', 1, '2025-12-05 16:54:40'),
(2, 'Samsung Galaxy S24 Ultra', 'Flagship Samsung với bút S Pen, camera 200MP, màn hình Dynamic AMOLED 2X', 22990000, 30, '/images/default-product.jpg', 1, '2025-12-05 16:54:40'),
(3, 'Xiaomi 14 Pro', 'Smartphone cao cấp với Snapdragon 8 Gen 3, camera Leica', 18990000, 40, '/images/default-product.jpg', 1, '2025-12-05 16:54:40'),
(4, 'MacBook Pro M3 14 inch', 'Laptop chuyên nghiệp với chip M3, 16GB RAM, SSD 512GB, màn hình Retina', 45990000, 20, '/images/default-product.jpg', 2, '2025-12-05 16:54:40'),
(5, 'Dell XPS 15', 'Laptop hiệu suất cao Intel Core i7, RTX 4050, 16GB RAM, màn hình 4K', 35990000, 15, '/images/default-product.jpg', 2, '2025-12-05 16:54:40'),
(6, 'Asus ROG Zephyrus G14', 'Laptop gaming mỏng nhẹ, Ryzen 9, RTX 4060, màn hình 165Hz', 38990000, 25, '/images/default-product.jpg', 2, '2025-12-05 16:54:40'),
(7, 'Samsung QLED 65 inch', 'Tivi thông minh 4K với công nghệ QLED, HDR10+, tần số quét 120Hz', 25990000, 25, '/images/default-product.jpg', 3, '2025-12-05 16:54:40'),
(8, 'LG OLED 55 inch', 'Tivi OLED cao cấp 4K, độ tương phản vô hạn, Dolby Vision', 32990000, 10, '/images/default-product.jpg', 3, '2025-12-05 16:54:40'),
(9, 'Sony Bravia XR 50 inch', 'Tivi 4K với công nghệ Cognitive Processor XR, Google TV', 22990000, 18, '/images/default-product.jpg', 3, '2025-12-05 16:54:40'),
(10, 'Tủ lạnh Samsung Inverter 280L', 'Tủ lạnh tiết kiệm điện, công nghệ Digital Inverter, ngăn đông mềm', 12990000, 40, '/images/default-product.jpg', 4, '2025-12-05 16:54:40'),
(11, 'Tủ lạnh LG InstaView 635L', 'Tủ lạnh side by side, cửa kính, làm đá tự động', 28990000, 12, '/images/default-product.jpg', 4, '2025-12-05 16:54:40'),
(12, 'Tủ lạnh Panasonic 234L', 'Tủ lạnh 2 cửa, công nghệ Inverter tiết kiệm điện', 8990000, 35, '/images/default-product.jpg', 4, '2025-12-05 16:54:40'),
(13, 'Máy giặt LG Inverter 9kg', 'Máy giặt lồng ngang, công nghệ 6 Motion DD, hơi nước diệt khuẩn', 8990000, 35, '/images/default-product.jpg', 5, '2025-12-05 16:54:40'),
(14, 'Máy giặt Samsung AI 10kg', 'Máy giặt cửa trước, AI tự động, AddWash thêm quần áo', 11990000, 28, '/images/default-product.jpg', 5, '2025-12-05 16:54:40'),
(15, 'Máy giặt Electrolux UltimateCare 8kg', 'Máy giặt lồng ngang, công nghệ hơi nước, inverter', 9990000, 30, '/images/default-product.jpg', 5, '2025-12-05 16:54:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `Id` int NOT NULL,
  `Username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Password` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `FullName` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `IsAdmin` tinyint(1) NOT NULL DEFAULT '0',
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`Id`, `Username`, `Password`, `FullName`, `Email`, `Phone`, `Address`, `IsAdmin`, `CreatedAt`) VALUES
(1, 'admin', 'admin123', 'Administrator', 'admin@thietbidientu.com', '0123456789', 'Hà Nội', 1, '2025-12-05 16:54:40'),
(2, 'user1', '123456', 'Nguyễn Văn A', 'nguyenvana@gmail.com', '0987654321', 'Hồ Chí Minh', 0, '2025-12-05 16:54:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `chathistories`
--
ALTER TABLE `chathistories`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `idx_userid` (`UserId`),
  ADD KEY `idx_sessionid` (`SessionId`),
  ADD KEY `idx_createdat` (`CreatedAt`);

--
-- Indexes for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `idx_orderdetails_orderid` (`OrderId`),
  ADD KEY `idx_orderdetails_productid` (`ProductId`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `idx_orders_userid` (`UserId`),
  ADD KEY `idx_orders_status` (`Status`),
  ADD KEY `idx_orders_createdat` (`CreatedAt`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `idx_products_categoryid` (`CategoryId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD KEY `idx_username` (`Username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `Id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `chathistories`
--
ALTER TABLE `chathistories`
  MODIFY `Id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `orderdetails`
--
ALTER TABLE `orderdetails`
  MODIFY `Id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `Id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `Id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `Id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chathistories`
--
ALTER TABLE `chathistories`
  ADD CONSTRAINT `chathistories_ibfk_1` FOREIGN KEY (`UserId`) REFERENCES `users` (`Id`) ON DELETE SET NULL;

--
-- Constraints for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD CONSTRAINT `orderdetails_ibfk_1` FOREIGN KEY (`OrderId`) REFERENCES `orders` (`Id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orderdetails_ibfk_2` FOREIGN KEY (`ProductId`) REFERENCES `products` (`Id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`UserId`) REFERENCES `users` (`Id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`CategoryId`) REFERENCES `categories` (`Id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
