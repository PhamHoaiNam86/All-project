# 📊 HƯỚNG DẪN IMPORT DATABASE

## Cách 1: Dùng SQL Server Management Studio (SSMS) - KHUYÊN DÙNG

### Bước 1: Mở SSMS
1. Mở **SQL Server Management Studio**
2. Kết nối với SQL Server của bạn (localhost, localhost\SQLEXPRESS, etc.)

### Bước 2: Mở File SQL
1. Click **File** > **Open** > **File...**
2. Chọn file `ThietBiDienTuDB.sql` trong thư mục `Database`

### Bước 3: Chạy Script
1. Nhấn **F5** hoặc click nút **Execute** (▶)
2. Đợi vài giây để script chạy xong
3. Xem kết quả trong tab **Messages**

### Bước 4: Kiểm Tra
1. Trong **Object Explorer**, click chuột phải vào **Databases** > **Refresh**
2. Bạn sẽ thấy database mới: **ThietBiDienTuDB**
3. Mở rộng để xem các bảng:
   - Users (2 tài khoản)
   - Categories (5 danh mục)
   - Products (15 sản phẩm)
   - Orders (trống)
   - OrderDetails (trống)

---

## Cách 2: Dùng Command Line (sqlcmd)

### Bước 1: Mở Command Prompt
Nhấn **Win + R**, gõ `cmd` và Enter

### Bước 2: Di chuyển đến thư mục Database
```bash
cd C:\laragon\www\TB-DT\Database
```

### Bước 3: Chạy Script
**Nếu dùng Windows Authentication:**
```bash
sqlcmd -S localhost -E -i ThietBiDienTuDB.sql
```

**Nếu dùng SQL Server Authentication:**
```bash
sqlcmd -S localhost -U sa -P YourPassword -i ThietBiDienTuDB.sql
```

**Nếu dùng SQL Server Express:**
```bash
sqlcmd -S localhost\SQLEXPRESS -E -i ThietBiDienTuDB.sql
```

### Bước 4: Kiểm Tra
```bash
sqlcmd -S localhost -E -Q "SELECT name FROM sys.databases WHERE name = 'ThietBiDienTuDB'"
```

Nếu thấy tên database hiện ra là thành công!

---

## Cách 3: Dùng Azure Data Studio

### Bước 1: Mở Azure Data Studio
1. Kết nối với SQL Server

### Bước 2: Mở File
1. **File** > **Open File**
2. Chọn `ThietBiDienTuDB.sql`

### Bước 3: Run
1. Click **Run** hoặc nhấn **F5**
2. Xem kết quả

---

## ✅ Sau Khi Import Xong

### 1. Cập nhật Connection String trong appsettings.json

```json
{
  "ConnectionStrings": {
    "DefaultConnection": "Server=localhost;Database=ThietBiDienTuDB;Trusted_Connection=True;TrustServerCertificate=True;"
  }
}
```

**Chỉnh sửa `Server=` cho phù hợp:**
- `localhost` - Nếu dùng SQL Server default instance
- `localhost\SQLEXPRESS` - Nếu dùng SQL Server Express
- `(localdb)\mssqllocaldb` - Nếu dùng LocalDB

### 2. KHÔNG CẦN chạy Migration nữa!

❌ **KHÔNG CẦN chạy:**
```bash
dotnet ef migrations add InitialCreate
dotnet ef database update
```

### 3. Chỉ cần chạy ứng dụng:

```bash
cd C:\laragon\www\TB-DT
dotnet run
```

### 4. Truy cập:
- http://localhost:5000
- https://localhost:5001

---

## 👤 Tài Khoản Demo

Sau khi import, bạn có:

**Admin:**
- Username: `admin`
- Password: `admin123`

**User thường:**
- Username: `user1`
- Password: `123456`

---

## 🔍 Xem Dữ Liệu

Trong SSMS, chạy các query sau để xem dữ liệu:

```sql
USE ThietBiDienTuDB;

-- Xem tài khoản
SELECT * FROM Users;

-- Xem danh mục
SELECT * FROM Categories;

-- Xem sản phẩm
SELECT p.*, c.Name as CategoryName 
FROM Products p 
JOIN Categories c ON p.CategoryId = c.Id;

-- Xem số lượng
SELECT 
    'Users' as TableName, COUNT(*) as Total FROM Users
UNION ALL
SELECT 'Categories', COUNT(*) FROM Categories
UNION ALL
SELECT 'Products', COUNT(*) FROM Products
UNION ALL
SELECT 'Orders', COUNT(*) FROM Orders;
```

---

## 🐛 Xử Lý Lỗi

### Lỗi: "Cannot open database"

**Nguyên nhân:** Database đang bị khóa

**Giải pháp:**
```sql
USE master;
ALTER DATABASE ThietBiDienTuDB SET SINGLE_USER WITH ROLLBACK IMMEDIATE;
DROP DATABASE ThietBiDienTuDB;
-- Rồi chạy lại script
```

### Lỗi: "Login failed"

**Nguyên nhân:** Không có quyền truy cập

**Giải pháp:**
- Chạy SSMS với quyền Administrator
- Hoặc dùng tài khoản sa

### Lỗi: "Incorrect syntax near"

**Nguyên nhân:** File SQL bị lỗi encoding

**Giải pháp:**
- Mở file bằng Notepad++
- **Encoding** > **Convert to UTF-8**
- Save lại

---

## 🎉 Hoàn Thành!

Bây giờ database đã sẵn sàng, bạn có thể:
1. ✅ Chạy ứng dụng: `dotnet run`
2. ✅ Đăng nhập Admin
3. ✅ Quản lý sản phẩm và đơn hàng
4. ✅ Test mua hàng

---

**Dễ dàng hơn rất nhiều so với migrations phải không? 😊**



