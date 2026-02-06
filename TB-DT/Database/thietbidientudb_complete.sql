-- =============================================
-- HỆ THỐNG BÁN HÀNG THIẾT BỊ ĐIỆN TỬ
-- Database Script Complete for phpMyAdmin Import
-- =============================================
-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 10, 2025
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

-- Xóa database cũ nếu có
DROP DATABASE IF EXISTS `thietbidientudb`;

-- Tạo database mới
CREATE DATABASE `thietbidientudb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `thietbidientudb`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `Address` varchar(255) NOT NULL,
  `IsAdmin` tinyint(1) NOT NULL DEFAULT '0',
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  UNIQUE KEY `Username` (`Username`),
  KEY `idx_username` (`Username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`Id`, `Username`, `Password`, `FullName`, `Email`, `Phone`, `Address`, `IsAdmin`, `CreatedAt`) VALUES
(1, 'admin', 'admin123', 'Administrator', 'admin@thietbidientu.com', '0123456789', 'Hà Nội', 1, '2025-12-05 16:54:40'),
(2, 'user1', '123456', 'Nguyễn Văn A', 'nguyenvana@gmail.com', '0987654321', 'Hồ Chí Minh', 0, '2025-12-05 16:54:40');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`)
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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(200) NOT NULL,
  `Description` text,
  `Price` decimal(18,0) NOT NULL,
  `Stock` int NOT NULL DEFAULT '0',
  `Image` varchar(255) DEFAULT '/images/default-product.jpg',
  `CategoryId` int NOT NULL,
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `idx_products_categoryid` (`CategoryId`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`CategoryId`) REFERENCES `categories` (`Id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`Id`, `Name`, `Description`, `Price`, `Stock`, `Image`, `CategoryId`, `CreatedAt`) VALUES
(1, 'iPhone 15 Pro Max', 'Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', 29990000, 50, '/images/default-product.jpg', 1, '2025-12-05 16:54:40'),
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
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `UserId` int NOT NULL,
  `TotalAmount` decimal(18,0) NOT NULL,
  `Status` int NOT NULL DEFAULT '0' COMMENT '0:Pending, 1:Confirmed, 2:Shipping, 3:Completed, 4:Cancelled',
  `PaymentMethod` int NOT NULL DEFAULT '0' COMMENT '0:COD, 1:VNPay',
  `PaymentStatus` int NOT NULL DEFAULT '0' COMMENT '0:Pending, 1:Paid, 2:Failed',
  `PaymentTransactionId` varchar(100) DEFAULT NULL,
  `PaymentDate` datetime DEFAULT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `CustomerPhone` varchar(20) NOT NULL,
  `CustomerAddress` varchar(255) NOT NULL,
  `Notes` text,
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `idx_orders_userid` (`UserId`),
  KEY `idx_orders_status` (`Status`),
  KEY `idx_orders_createdat` (`CreatedAt`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`UserId`) REFERENCES `users` (`Id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orderdetails`
--

CREATE TABLE `orderdetails` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `OrderId` int NOT NULL,
  `ProductId` int NOT NULL,
  `Quantity` int NOT NULL,
  `Price` decimal(18,0) NOT NULL,
  PRIMARY KEY (`Id`),
  KEY `idx_orderdetails_orderid` (`OrderId`),
  KEY `idx_orderdetails_productid` (`ProductId`),
  CONSTRAINT `orderdetails_ibfk_1` FOREIGN KEY (`OrderId`) REFERENCES `orders` (`Id`) ON DELETE CASCADE,
  CONSTRAINT `orderdetails_ibfk_2` FOREIGN KEY (`ProductId`) REFERENCES `products` (`Id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chathistories`
--

CREATE TABLE `chathistories` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `UserId` int DEFAULT NULL,
  `SessionId` varchar(255) NOT NULL,
  `Message` text NOT NULL,
  `Response` text NOT NULL,
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `idx_userid` (`UserId`),
  KEY `idx_sessionid` (`SessionId`),
  KEY `idx_createdat` (`CreatedAt`),
  CONSTRAINT `chathistories_ibfk_1` FOREIGN KEY (`UserId`) REFERENCES `users` (`Id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  MODIFY `Id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orderdetails`
--
ALTER TABLE `orderdetails`
  MODIFY `Id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `Id` int NOT NULL AUTO_INCREMENT;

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

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- =============================================
-- HOÀN THÀNH
-- =============================================
-- Database: thietbidientudb
-- Số bảng: 6 (Users, Categories, Products, Orders, OrderDetails, ChatHistories)
-- Tài khoản Admin:
--   Username: admin
--   Password: admin123
-- =============================================




