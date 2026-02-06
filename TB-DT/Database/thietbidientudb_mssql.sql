-- MSSQL Script - Converted from MySQL
-- Database: thietbidientudb
-- Generated: January 14, 2026

USE master;
GO

-- Create database if not exists
IF NOT EXISTS (SELECT name FROM sys.databases WHERE name = 'thietbidientudb')
BEGIN
    CREATE DATABASE thietbidientudb;
END
GO

USE thietbidientudb;
GO

-- Set SQL options
SET NOCOUNT ON;
GO

-- Create tables section
-- Table structure for table categories
CREATE TABLE categories (
    Id int IDENTITY(1,1) NOT NULL,
    Name nvarchar(100) NOT NULL,
    Description nvarchar(255) NULL,
    CreatedAt datetime NOT NULL DEFAULT GETDATE(),
    CONSTRAINT PK_categories PRIMARY KEY (Id)
);

-- Table structure for table chathistories
CREATE TABLE chathistories (
    Id int IDENTITY(1,1) NOT NULL,
    UserId int NULL,
    SessionId nvarchar(255) NOT NULL,
    Message nvarchar(MAX) NOT NULL,
    Response nvarchar(MAX) NOT NULL,
    CreatedAt datetime NOT NULL DEFAULT GETDATE(),
    CONSTRAINT PK_chathistories PRIMARY KEY (Id)
);

-- Table structure for table orderdetails
CREATE TABLE orderdetails (
    Id int IDENTITY(1,1) NOT NULL,
    OrderId int NOT NULL,
    ProductId int NOT NULL,
    Quantity int NOT NULL,
    Price decimal(18,0) NOT NULL,
    CONSTRAINT PK_orderdetails PRIMARY KEY (Id)
);

-- Table structure for table orders
CREATE TABLE orders (
    Id int IDENTITY(1,1) NOT NULL,
    UserId int NOT NULL,
    TotalAmount decimal(18,0) NOT NULL,
    Status int NOT NULL DEFAULT 0,
    PaymentMethod int NOT NULL DEFAULT 0,
    PaymentStatus int NOT NULL DEFAULT 0,
    PaymentTransactionId nvarchar(100) NULL,
    PaymentDate datetime NULL,
    CustomerName nvarchar(100) NOT NULL,
    CustomerPhone nvarchar(20) NOT NULL,
    CustomerAddress nvarchar(255) NOT NULL,
    Notes nvarchar(MAX) NULL,
    CreatedAt datetime NOT NULL DEFAULT GETDATE(),
    CONSTRAINT PK_orders PRIMARY KEY (Id)
);

-- Table structure for table products
CREATE TABLE products (
    Id int IDENTITY(1,1) NOT NULL,
    Name nvarchar(200) NOT NULL,
    Description nvarchar(MAX) NULL,
    Price decimal(18,0) NOT NULL,
    Stock int NOT NULL DEFAULT 0,
    Image nvarchar(255) NULL DEFAULT '/images/default-product.jpg',
    CategoryId int NOT NULL,
    CreatedAt datetime NOT NULL DEFAULT GETDATE(),
    CONSTRAINT PK_products PRIMARY KEY (Id)
);

-- Table structure for table users
CREATE TABLE users (
    Id int IDENTITY(1,1) NOT NULL,
    Username nvarchar(50) NOT NULL,
    Password nvarchar(100) NOT NULL,
    FullName nvarchar(100) NOT NULL,
    Email nvarchar(100) NOT NULL,
    Phone nvarchar(20) NOT NULL,
    Address nvarchar(255) NOT NULL,
    IsAdmin bit NOT NULL DEFAULT 0,
    CreatedAt datetime NOT NULL DEFAULT GETDATE(),
    CONSTRAINT PK_users PRIMARY KEY (Username),
    CONSTRAINT UQ_users_Username UNIQUE (Username)
);

-- Insert data section
-- Dumping data for table categories
SET IDENTITY_INSERT categories ON;
INSERT INTO categories (Id, Name, Description, CreatedAt) VALUES
(1, N'Điện thoại', N'Điện thoại di động các loại', '2025-12-05 16:54:40'),
(2, N'Laptop', N'Máy tính xách tay', '2025-12-05 16:54:40'),
(3, N'Tivi', N'Tivi thông minh', '2025-12-05 16:54:40'),
(4, N'Tủ lạnh', N'Tủ lạnh gia đình', '2025-12-05 16:54:40'),
(5, N'Máy giặt', N'Máy giặt các loại', '2025-12-05 16:54:40');
SET IDENTITY_INSERT categories OFF;

-- Dumping data for table chathistories
SET IDENTITY_INSERT chathistories ON;
INSERT INTO chathistories (Id, UserId, SessionId, Message, Response, CreatedAt) VALUES
(1, NULL, N'e74abe70-2048-1c26-b54f-a085b6ce4b5d', N'1+1', N'Xin chào! Tôi là trợ lý AI của Thiết Bị Điện Tử.

Tôi có thể giúp bạn về:
• Thông tin sản phẩm
• Giá cả và tồn kho
• Đơn hàng
• Giao hàng
• Chính sách đổi trả
• Thanh toán
• Liên hệ

Vui lòng đặt câu hỏi cụ thể để tôi hỗ trợ tốt hơn!', '2026-01-07 09:36:30'),
(2, NULL, N'53174805-fcbb-f5c1-0634-333ed89e8bd1', N'1+1', N'Xin chào! Tôi là trợ lý AI của Thiết Bị Điện Tử.

Tôi có thể giúp bạn về:
• Thông tin sản phẩm
• Giá cả và tồn kho
• Đơn hàng
• Giao hàng
• Chính sách đổi trả
• Thanh toán
• Liên hệ

Vui lòng đặt câu hỏi cụ thể để tôi hỗ trợ tốt hơn!', '2026-01-07 09:36:52'),
(3, NULL, N'aabf273c-e8ac-3442-62ae-e9fddca6d601', N'Giá iPhone bao nhiêu?', N'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:40:04'),
(4, NULL, N'f673bc5f-454e-6ec5-4b8f-fbdd94c05067', N'LG giá bao nhiêu?', N'LG OLED 55 inch có giá 32,990,000 đ. Sản phẩm còn 10 trong kho. Tivi OLED cao cấp 4K, độ tương phản vô hạn, Dolby Vision', '2026-01-07 09:40:24'),
(5, NULL, N'e8caddfa-bf92-bce3-0c9a-a686e1b7d42f', N'Thanh toán như thế nào?', N'Chúng tôi hỗ trợ các hình thức thanh toán:
• Thanh toán khi nhận hàng (COD)
• Thanh toán online qua VNPay
• Chuyển khoản ngân hàng

Bạn có thể chọn phương thức thanh toán khi đặt hàng!', '2026-01-07 09:40:45'),
(6, NULL, N'235d38f4-a72e-d41e-3877-abd47ce19eae', N'LG giá bao nhiêu?', N'LG OLED 55 inch có giá 32,990,000 đ. Sản phẩm còn 10 trong kho. Tivi OLED cao cấp 4K, độ tương phản vô hạn, Dolby Vision', '2026-01-07 09:45:23'),
(7, NULL, N'23b536e8-efe8-3855-564c-1f5a633eceb9', N'Giá iPhone bao nhiêu?', N'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:45:28'),
(8, NULL, N'7b5cd49f-77d7-490a-3742-46045b1585c5', N'LG giá bao nhiêu?', N'LG OLED 55 inch có giá 32,990,000 đ. Sản phẩm còn 10 trong kho. Tivi OLED cao cấp 4K, độ tương phản vô hạn, Dolby Vision', '2026-01-07 09:45:39'),
(9, NULL, N'381351ea-7cc8-e292-c86d-84530cdad508', N'Giá iPhone bao nhiêu?', N'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:47:21'),
(10, NULL, N'1c2430f4-a767-924c-a365-91ed0a06afe6', N'Giá iPhone bao nhiêu?', N'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:50:08'),
(11, NULL, N'e93d7705-6707-8dae-b353-2b4915d8a3a0', N'Giá iPhone bao nhiêu?', N'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:50:11'),
(12, NULL, N'ebad20c3-2289-47e0-94d2-35238f608cfe', N'Giá iPhone bao nhiêu?', N'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:50:16'),
(13, NULL, N'd7e193e6-ac18-50a3-8fc2-050b18608fc8', N'Giá iPhone bao nhiêu?', N'iPhone 15 Pro Max có giá 29,990,000 đ. Sản phẩm còn 50 trong kho. Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', '2026-01-07 09:50:22'),
(14, NULL, N'eabef442-3531-d9e4-cff2-9b33a5ddcf61', N'iphone 15 giá bao nhiêu', N'📱 iPhone 15 Pro Max
📂 Danh mục: Điện thoại

💰 Giá: 29,990,000 đ

Bạn có thể xem chi tiết và đặt mua sản phẩm này trên trang chủ!', '2026-01-08 09:04:21'),
(15, NULL, N'7b0c7c58-b561-b251-c697-baee53fc62b2', N'Giao hàng iPhone 15 Pro Max mất bao lâu?', N'📱 iPhone 15 Pro Max
📂 Danh mục: Điện thoại

📝 Mô tả: Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch
💰 Giá: 29,990,000 đ
📦 Tồn kho: 50 sản phẩm

Bạn có thể xem chi tiết và đặt mua sản phẩm này trên trang chủ!', '2026-01-08 09:04:44'),
(16, NULL, N'231c74cc-e103-6d8c-65c7-f120ca2cd796', N'Laptop giá dưới 30 triệu', N'Chúng tôi có các sản phẩm trong danh mục Laptop sau:
• MacBook Pro M3 14 inch - 45,990,000 đ ✅ Còn hàng
• Dell XPS 15 - 35,990,000 đ ✅ Còn hàng
• Asus ROG Zephyrus G14 - 38,990,000 đ ✅ Còn hàng

Bạn có thể hỏi tên sản phẩm cụ thể để biết thêm chi tiết!', '2026-01-08 09:05:10'),
(17, NULL, N'd408c6c8-713e-f78a-3fea-d9c34bca5541', N'iphone 15 giá bao nhiêu', N'📱 iPhone 15 Pro Max
📂 Danh mục: Điện thoại

💰 Giá: 29,990,000 đ

Bạn có thể xem chi tiết và đặt mua sản phẩm này trên trang chủ!', '2026-01-08 13:34:20'),
(18, NULL, N'd450f623-3179-802f-7550-08fafb10e265', N'có mấy loại laptop', N'Chúng tôi có các sản phẩm trong danh mục Laptop sau:
• MacBook Pro M3 14 inch - 45,990,000 đ ✅ Còn hàng
• Dell XPS 15 - 35,990,000 đ ✅ Còn hàng
• Asus ROG Zephyrus G14 - 38,990,000 đ ✅ Còn hàng

Bạn có thể hỏi tên sản phẩm cụ thể để biết thêm chi tiết!', '2026-01-08 13:34:30'),
(19, NULL, N'e8d30452-0410-6b1d-f2e9-bf0595c1859e', N'iphone 15 giá bn', N'📱 iPhone 15 Pro Max
📂 Danh mục: Điện thoại

💰 Giá: 29,990,000 đ

Bạn có thể xem chi tiết và đặt mua sản phẩm này trên trang chủ!', '2026-01-08 13:37:17'),
(20, 1, N'6d312212-085b-3b4f-ec6c-f0c19f56a90c', N'có bao nhiêu danh mục sản phẩm', N'Chúng tôi có các sản phẩm sau:
• iPhone 15 Pro Max - 29,990,000 đ ✅ Còn hàng
• Samsung Galaxy S24 Ultra - 22,990,000 đ ✅ Còn hàng
• Xiaomi 14 Pro - 18,990,000 đ ✅ Còn hàng
• MacBook Pro M3 14 inch - 45,990,000 đ ✅ Còn hàng
• Dell XPS 15 - 35,990,000 đ ✅ Còn hàng
• Asus ROG Zephyrus G14 - 38,990,000 đ ✅ Còn hàng
• Samsung QLED 65 inch - 25,990,000 đ ✅ Còn hàng
• LG OLED 55 inch - 32,990,000 đ ✅ Còn hàng
• Sony Bravia XR 50 inch - 22,990,000 đ ✅ Còn hàng
• Tủ lạnh Samsung Inverter 280L - 12,990,000 đ ✅ Còn hàng

Bạn có thể hỏi tên sản phẩm cụ thể để biết thêm chi tiết!', '2026-01-08 13:40:59'),
(21, 1, N'6d312212-085b-3b4f-ec6c-f0c19f56a90c', N'tivi giá bao nhiêu', N'Chúng tôi có các sản phẩm trong danh mục Tivi sau:
• Samsung QLED 65 inch - 25,990,000 đ ✅ Còn hàng
• LG OLED 55 inch - 32,990,000 đ ✅ Còn hàng
• Sony Bravia XR 50 inch - 22,990,000 đ ✅ Còn hàng

Bạn có thể hỏi tên sản phẩm cụ thể để biết thêm chi tiết!', '2026-01-08 13:48:12');
SET IDENTITY_INSERT chathistories OFF;

-- Dumping data for table orderdetails
SET IDENTITY_INSERT orderdetails ON;
INSERT INTO orderdetails (Id, OrderId, ProductId, Quantity, Price) VALUES
(1, 1, 1, 2, 29990000);
SET IDENTITY_INSERT orderdetails OFF;

-- Dumping data for table orders
SET IDENTITY_INSERT orders ON;
INSERT INTO orders (Id, UserId, TotalAmount, Status, PaymentMethod, PaymentStatus, PaymentTransactionId, PaymentDate, CustomerName, CustomerPhone, CustomerAddress, Notes, CreatedAt) VALUES
(1, 1, 59980000, 4, 0, 0, NULL, NULL, N'Winifred Duffy', N'+1 (567) 704-9148', N'Consectetur sit nemo', N'Aut rerum dolores in', '2026-01-08 13:39:25');
SET IDENTITY_INSERT orders OFF;

-- Dumping data for table products
SET IDENTITY_INSERT products ON;
INSERT INTO products (Id, Name, Description, Price, Stock, Image, CategoryId, CreatedAt) VALUES
(1, N'iPhone 15 Pro Max', N'Điện thoại cao cấp từ Apple với chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch', 29990000, 48, N'/uploads/products/f12b3690-f2fe-4c84-b164-eef6e2e4aace.png', 1, '2025-12-05 16:54:40'),
(2, N'Samsung Galaxy S24 Ultra', N'Flagship Samsung với bút S Pen, camera 200MP, màn hình Dynamic AMOLED 2X', 22990000, 30, N'/images/default-product.jpg', 1, '2025-12-05 16:54:40'),
(3, N'Xiaomi 14 Pro', N'Smartphone cao cấp với Snapdragon 8 Gen 3, camera Leica', 18990000, 40, N'/images/default-product.jpg', 1, '2025-12-05 16:54:40'),
(4, N'MacBook Pro M3 14 inch', N'Laptop chuyên nghiệp với chip M3, 16GB RAM, SSD 512GB, màn hình Retina', 45990000, 20, N'/images/default-product.jpg', 2, '2025-12-05 16:54:40'),
(5, N'Dell XPS 15', N'Laptop hiệu suất cao Intel Core i7, RTX 4050, 16GB RAM, màn hình 4K', 35990000, 15, N'/images/default-product.jpg', 2, '2025-12-05 16:54:40'),
(6, N'Asus ROG Zephyrus G14', N'Laptop gaming mỏng nhẹ, Ryzen 9, RTX 4060, màn hình 165Hz', 38990000, 25, N'/images/default-product.jpg', 2, '2025-12-05 16:54:40'),
(7, N'Samsung QLED 65 inch', N'Tivi thông minh 4K với công nghệ QLED, HDR10+, tần số quét 120Hz', 25990000, 25, N'/images/default-product.jpg', 3, '2025-12-05 16:54:40'),
(8, N'LG OLED 55 inch', N'Tivi OLED cao cấp 4K, độ tương phản vô hạn, Dolby Vision', 32990000, 10, N'/images/default-product.jpg', 3, '2025-12-05 16:54:40'),
(9, N'Sony Bravia XR 50 inch', N'Tivi 4K với công nghệ Cognitive Processor XR, Google TV', 22990000, 18, N'/images/default-product.jpg', 3, '2025-12-05 16:54:40'),
(10, N'Tủ lạnh Samsung Inverter 280L', N'Tủ lạnh tiết kiệm điện, công nghệ Digital Inverter, ngăn đông mềm', 12990000, 40, N'/images/default-product.jpg', 4, '2025-12-05 16:54:40'),
(11, N'Tủ lạnh LG InstaView 635L', N'Tủ lạnh side by side, cửa kính, làm đá tự động', 28990000, 12, N'/images/default-product.jpg', 4, '2025-12-05 16:54:40'),
(12, N'Tủ lạnh Panasonic 234L', N'Tủ lạnh 2 cửa, công nghệ Inverter tiết kiệm điện', 8990000, 35, N'/images/default-product.jpg', 4, '2025-12-05 16:54:40'),
(13, N'Máy giặt LG Inverter 9kg', N'Máy giặt lồng ngang, công nghệ 6 Motion DD, hơi nước diệt khuẩn', 8990000, 35, N'/images/default-product.jpg', 5, '2025-12-05 16:54:40'),
(14, N'Máy giặt Samsung AI 10kg', N'Máy giặt cửa trước, AI tự động, AddWash thêm quần áo', 11990000, 28, N'/images/default-product.jpg', 5, '2025-12-05 16:54:40'),
(15, N'Máy giặt Electrolux UltimateCare 8kg', N'Máy giặt lồng ngang, công nghệ hơi nước, inverter', 9990000, 30, N'/images/default-product.jpg', 5, '2025-12-05 16:54:40');
SET IDENTITY_INSERT products OFF;

-- Dumping data for table users
SET IDENTITY_INSERT users ON;
INSERT INTO users (Id, Username, Password, FullName, Email, Phone, Address, IsAdmin, CreatedAt) VALUES
(1, N'admin', N'admin123', N'Administrator', N'admin@thietbidientu.com', N'0123456789', N'Hà Nội', 1, '2025-12-05 16:54:40'),
(2, N'user1', N'123456', N'Nguyễn Văn A', N'nguyenvana@gmail.com', N'0987654321', N'Hồ Chí Minh', 0, '2025-12-05 16:54:40');
SET IDENTITY_INSERT users OFF;

-- Create indexes section
-- Indexes for table chathistories
CREATE INDEX idx_userid ON chathistories (UserId);
CREATE INDEX idx_sessionid ON chathistories (SessionId);
CREATE INDEX idx_createdat ON chathistories (CreatedAt);

-- Indexes for table orderdetails
CREATE INDEX idx_orderdetails_orderid ON orderdetails (OrderId);
CREATE INDEX idx_orderdetails_productid ON orderdetails (ProductId);

-- Indexes for table orders
CREATE INDEX idx_orders_userid ON orders (UserId);
CREATE INDEX idx_orders_status ON orders (Status);
CREATE INDEX idx_orders_createdat ON orders (CreatedAt);

-- Indexes for table products
CREATE INDEX idx_products_categoryid ON products (CategoryId);

-- Indexes for table users
CREATE INDEX idx_username ON users (Username);

-- Create foreign key constraints
-- Constraints for table chathistories
ALTER TABLE chathistories ADD CONSTRAINT FK_chathistories_users
    FOREIGN KEY (UserId) REFERENCES users(Id) ON DELETE SET NULL;

-- Constraints for table orderdetails
ALTER TABLE orderdetails ADD CONSTRAINT FK_orderdetails_orders
    FOREIGN KEY (OrderId) REFERENCES orders(Id) ON DELETE CASCADE;
ALTER TABLE orderdetails ADD CONSTRAINT FK_orderdetails_products
    FOREIGN KEY (ProductId) REFERENCES products(Id) ON DELETE CASCADE;

-- Constraints for table orders
ALTER TABLE orders ADD CONSTRAINT FK_orders_users
    FOREIGN KEY (UserId) REFERENCES users(Id) ON DELETE CASCADE;

-- Constraints for table products
ALTER TABLE products ADD CONSTRAINT FK_products_categories
    FOREIGN KEY (CategoryId) REFERENCES categories(Id) ON DELETE CASCADE;

-- Reset identity seeds to match original auto_increment values
DBCC CHECKIDENT ('categories', RESEED, 6);
DBCC CHECKIDENT ('chathistories', RESEED, 22);
DBCC CHECKIDENT ('orderdetails', RESEED, 2);
DBCC CHECKIDENT ('orders', RESEED, 2);
DBCC CHECKIDENT ('products', RESEED, 16);
DBCC CHECKIDENT ('users', RESEED, 3);

PRINT 'Database thietbidientudb created and populated successfully!';
GO
