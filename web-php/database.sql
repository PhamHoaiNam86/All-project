-- Tạo database
CREATE DATABASE IF NOT EXISTS shop_quan_ao CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_quan_ao;

-- Tạo bảng danh mục
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tạo bảng sản phẩm
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    category_id INT,
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Chèn dữ liệu mẫu - Danh mục
INSERT INTO categories (name, description) VALUES
('Áo thun', 'Các loại áo thun nam nữ'),
('Quần', 'Quần jean, quần short, quần dài'),
('Áo sơ mi', 'Áo sơ mi công sở, áo sơ mi thời trang'),
('Phụ kiện', 'Mũ, túi xách, giày dép');

-- Tạo bảng admin
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Chèn dữ liệu mẫu - Sản phẩm
INSERT INTO products (name, description, price, image, category_id, stock) VALUES
('Áo thun nam cổ tròn', 'Áo thun cotton 100%, thoáng mát, dễ giặt', 150000, 'ao-thun-nam.jpg', 1, 50),
('Áo thun nữ tay ngắn', 'Áo thun nữ form rộng, nhiều màu sắc', 180000, 'ao-thun-nu.jpg', 1, 30),
('Quần jean nam', 'Quần jean nam ống đứng, chất liệu bền', 450000, 'quan-jean-nam.jpg', 2, 25),
('Quần short nữ', 'Quần short nữ thể thao, co giãn tốt', 200000, 'quan-short-nu.jpg', 2, 40),
('Áo sơ mi nam trắng', 'Áo sơ mi công sở, form chuẩn', 350000, 'ao-so-mi-nam.jpg', 3, 35),
('Áo sơ mi nữ hoa', 'Áo sơ mi nữ kiểu dáng thời trang', 320000, 'ao-so-mi-nu.jpg', 3, 28),
('Mũ lưỡi trai', 'Mũ lưỡi trai unisex, nhiều màu', 120000, 'mu-luoi-trai.jpg', 4, 60),
('Túi xách da', 'Túi xách da thật, phong cách cổ điển', 550000, 'tui-xach-da.jpg', 4, 15);

-- Tạo bảng đơn hàng
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20),
    customer_email VARCHAR(100),
    customer_address TEXT,
    total_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tạo bảng chi tiết đơn hàng
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Chèn tài khoản admin mặc định (username: admin, password: admin123)
-- Mật khẩu được hash bằng password_hash() với bcrypt
INSERT INTO admins (username, password, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com');
-- Mật khẩu gốc: admin123

-- Chèn dữ liệu đơn hàng mẫu để test thống kê
INSERT INTO orders (customer_name, customer_phone, customer_email, total_amount, status, created_at) VALUES
('Nguyễn Văn A', '0123456789', 'nguyenvana@example.com', 150000, 'completed', '2024-01-15 10:00:00'),
('Trần Thị B', '0987654321', 'tranthib@example.com', 630000, 'completed', '2024-01-20 14:30:00'),
('Lê Văn C', '0912345678', 'levanc@example.com', 350000, 'completed', '2024-02-05 09:15:00'),
('Phạm Thị D', '0909876543', 'phamthid@example.com', 200000, 'completed', '2024-02-10 16:45:00'),
('Hoàng Văn E', '0923456789', 'hoangvane@example.com', 550000, 'completed', '2024-02-15 11:20:00'),
('Vũ Thị F', '0934567890', 'vuthif@example.com', 180000, 'completed', '2024-03-01 13:00:00'),
('Đỗ Văn G', '0945678901', 'dovang@example.com', 450000, 'completed', '2024-03-10 15:30:00'),
('Bùi Thị H', '0956789012', 'buithih@example.com', 320000, 'completed', '2024-03-20 10:45:00');

