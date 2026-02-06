# 🚀 HƯỚNG DẪN IMPORT DATABASE MSSQL

## 📋 Thông Tin Database

- **Database Name:** `thietbidientudb`
- **File SQL:** `thietbidientudb_mssql.sql`
- **Chuyển đổi từ:** MySQL → MSSQL

## ⚡ CÁCH IMPORT NHANH

### Bước 1: Mở SQL Server Management Studio (SSMS)

1. Mở **SQL Server Management Studio (SSMS)**
2. Kết nối với SQL Server của bạn
3. Click chuột phải vào **Databases** → **New Query**

### Bước 2: Chạy Script

1. Mở file **`Database/thietbidientudb_mssql.sql`**
2. Copy toàn bộ nội dung
3. Paste vào query window
4. Click **Execute** (F5)

### Bước 3: Kiểm Tra

Sau khi chạy xong, bạn sẽ thấy message:
```
Database thietbidientudb created and populated successfully!
```

## 📊 Kiểm Tra Database

Mở **Object Explorer** và kiểm tra:

### Các Bảng (Tables):
- ✅ `categories` (5 dòng) - Danh mục sản phẩm
- ✅ `chathistories` (21 dòng) - Lịch sử chat
- ✅ `orderdetails` (1 dòng) - Chi tiết đơn hàng
- ✅ `orders` (1 dòng) - Đơn hàng
- ✅ `products` (15 dòng) - Sản phẩm
- ✅ `users` (2 dòng) - Người dùng

### Tài Khoản Mặc Định:
- **Admin:** `admin` / `admin123`
- **User:** `user1` / `123456`

## 🔧 Cấu Hình Connection String

Sau khi import thành công, cập nhật `appsettings.json`:

```json
{
  "ConnectionStrings": {
    "DefaultConnection": "Server=localhost;Database=thietbidientudb;Trusted_Connection=True;TrustServerCertificate=True;"
  }
}
```

**Nếu dùng SQL Authentication:**
```json
{
  "ConnectionStrings": {
    "DefaultConnection": "Server=localhost;Database=thietbidientudb;User Id=sa;Password=your_password;TrustServerCertificate=True;"
  }
}
```

## 🎯 Các Thay Đổi Chính Khi Chuyển Từ MySQL → MSSQL

### 1. **AUTO_INCREMENT** → **IDENTITY**
```sql
-- MySQL
Id int NOT NULL AUTO_INCREMENT

-- MSSQL
Id int IDENTITY(1,1) NOT NULL
```

### 2. **ENGINE=InnoDB** → **Không cần**
```sql
-- MySQL
CREATE TABLE table_name (...) ENGINE=InnoDB;

-- MSSQL
CREATE TABLE table_name (...);
```

### 3. **COLLATE** → **NVARCHAR**
```sql
-- MySQL
Name varchar(100) COLLATE utf8mb4_unicode_ci

-- MSSQL
Name nvarchar(100)
```

### 4. **CURRENT_TIMESTAMP** → **GETDATE()**
```sql
-- MySQL
CreatedAt datetime DEFAULT CURRENT_TIMESTAMP

-- MSSQL
CreatedAt datetime DEFAULT GETDATE()
```

### 5. **TEXT** → **NVARCHAR(MAX)**
```sql
-- MySQL
Description text

-- MSSQL
Description nvarchar(MAX)
```

### 6. **TINYINT** → **BIT**
```sql
-- MySQL
IsAdmin tinyint(1)

-- MSSQL
IsAdmin bit
```

### 7. **INSERT với IDENTITY**
```sql
-- MSSQL cần SET IDENTITY_INSERT ON/OFF
SET IDENTITY_INSERT table_name ON;
INSERT INTO table_name (Id, ...) VALUES (1, ...);
SET IDENTITY_INSERT table_name OFF;
```

## 🚨 Lưu Ý Quan Trọng

### 1. **Unicode Support**
- Tất cả string fields đã chuyển sang `nvarchar` để hỗ trợ Unicode
- Thêm prefix `N` cho string literals: `N'Tiếng Việt'`

### 2. **Identity Columns**
- Các bảng có `IDENTITY(1,1)` sẽ tự động tăng
- Để insert với ID cụ thể, phải dùng `SET IDENTITY_INSERT ON`

### 3. **Foreign Key Constraints**
- Được tạo riêng biệt sau khi tạo bảng
- Hỗ trợ `ON DELETE CASCADE` và `ON DELETE SET NULL`

### 4. **Indexes**
- Tạo indexes riêng biệt sau khi insert data
- Đặt tên index theo quy tắc `idx_tablename_columnname`

## 🔍 Troubleshooting

### Lỗi: "Database already exists"
```sql
-- Xóa database cũ trước khi tạo mới
USE master;
DROP DATABASE thietbidientudb;
```

### Lỗi: "Login failed"
- Kiểm tra SQL Server authentication mode
- Đảm bảo user có quyền tạo database

### Lỗi: "Cannot drop database because it is currently in use"
```sql
USE master;
ALTER DATABASE thietbidientudb SET SINGLE_USER WITH ROLLBACK IMMEDIATE;
DROP DATABASE thietbidientudb;
```

## ✅ Kiểm Tra Sau Khi Import

Chạy các query test:

```sql
-- Đếm số dòng mỗi bảng
SELECT 'Categories' as TableName, COUNT(*) as Count FROM categories
UNION ALL
SELECT 'Products', COUNT(*) FROM products
UNION ALL
SELECT 'Users', COUNT(*) FROM users
UNION ALL
SELECT 'Orders', COUNT(*) FROM orders
UNION ALL
SELECT 'OrderDetails', COUNT(*) FROM orderdetails
UNION ALL
SELECT 'ChatHistories', COUNT(*) FROM chathistories;
```

**Kết quả mong đợi:**
```
TableName     Count
Categories    5
Products      15
Users         2
Orders        1
OrderDetails  1
ChatHistories 21
```

## 🎉 Hoàn Thành!

Sau khi import thành công:
1. ✅ Database `thietbidientudb` đã tạo
2. ✅ Tất cả bảng và dữ liệu đã import
3. ✅ Indexes và constraints đã tạo
4. ✅ Connection string đã cập nhật
5. ✅ Sẵn sàng chạy ứng dụng!

---

**Chúc bạn import thành công! 🎯**
