# 📊 HƯỚNG DẪN IMPORT VÀO PHPMYADMIN (MySQL)

## ⚡ CÁCH IMPORT NHANH NHẤT

### Bước 1: Tạo Database Trước

1. Mở phpMyAdmin: http://localhost:8082/phpmyadmin/
2. Click tab **"Databases"** ở trên
3. Trong "Create database":
   - Tên: `thietbidientudb` (viết thường)
   - Collation: `utf8mb4_unicode_ci`
4. Click **"Create"**

### Bước 2: Import File SQL

1. Click vào database `thietbidientudb` vừa tạo (bên trái)
2. Click tab **"Import"** ở trên
3. Click **"Choose File"**
4. Chọn file: `Database/ThietBiDienTuDB_MySQL.sql` ⚠️ Dùng file có **_MySQL** nhé!
5. Kéo xuống dưới, click **"Import"**
6. Đợi vài giây... ✅ Done!

---

## ✅ Kiểm Tra Sau Khi Import

### 1. Xem Các Bảng
Click vào database `thietbidientudb`, bạn sẽ thấy 5 bảng:
- `Categories` (5 dòng)
- `OrderDetails` (0 dòng)
- `Orders` (0 dòng)
- `Products` (15 dòng)
- `Users` (2 dòng)

### 2. Xem Dữ Liệu
Click vào bảng `Products`, click tab **"Browse"** để xem 15 sản phẩm mẫu

### 3. Test Login
- Admin: `admin` / `admin123`
- User: `user1` / `123456`

---

## 🔧 Cấu Hình Connection String

Sau khi import xong, sửa file `appsettings.json`:

### Laragon MySQL (Port 3306)
```json
{
  "ConnectionStrings": {
    "DefaultConnection": "Server=localhost;Port=3306;Database=thietbidientudb;User=root;Password=;SslMode=none;"
  }
}
```

### Nếu MySQL có password
```json
{
  "ConnectionStrings": {
    "DefaultConnection": "Server=localhost;Port=3306;Database=thietbidientudb;User=root;Password=your_password;SslMode=none;"
  }
}
```

### Nếu dùng port khác (ví dụ 3309)
```json
{
  "ConnectionStrings": {
    "DefaultConnection": "Server=localhost;Port=3309;Database=thietbidientudb;User=root;Password=;SslMode=none;"
  }
}
```

---

## 📦 Cài Package MySQL cho ASP.NET Core

Cần thay đổi từ SQL Server sang MySQL:

### 1. Gỡ Package SQL Server
```bash
dotnet remove package Microsoft.EntityFrameworkCore.SqlServer
```

### 2. Cài Package MySQL
```bash
dotnet add package Pomelo.EntityFrameworkCore.MySql --version 8.0.0
```

### 3. Sửa Program.cs

Tìm dòng:
```csharp
options.UseSqlServer(builder.Configuration.GetConnectionString("DefaultConnection"))
```

Đổi thành:
```csharp
options.UseMySql(
    builder.Configuration.GetConnectionString("DefaultConnection"),
    new MySqlServerVersion(new Version(8, 0, 30))
)
```

---

## 🚀 Chạy Ứng Dụng

```bash
dotnet restore
dotnet build
dotnet run
```

Truy cập: http://localhost:5000

---

## 🐛 Xử Lý Lỗi

### Lỗi: "#1049 - Unknown database 'master'"
❌ Bạn đang import file SQL Server vào MySQL
✅ **Giải pháp:** Dùng file `ThietBiDienTuDB_MySQL.sql`

### Lỗi: "Foreign key constraint"
❌ Import không đúng thứ tự
✅ **Giải pháp:** 
1. Xóa database cũ
2. Tạo database mới
3. Import lại file `ThietBiDienTuDB_MySQL.sql`

### Lỗi: "Can't connect to MySQL server"
❌ MySQL chưa chạy
✅ **Giải pháp:**
1. Mở Laragon
2. Click **"Start All"**
3. Kiểm tra MySQL đã start

### Lỗi khi chạy app: "Unable to connect to database"
❌ Connection string sai
✅ **Giải pháp:**
1. Kiểm tra port MySQL (thường là 3306 hoặc 3309)
2. Kiểm tra username/password
3. Xem file `appsettings.json`

---

## 💡 Tips

### Xem Port MySQL
Trong phpMyAdmin, nhìn góc trên bên trái:
```
Server: localhost:3309  ← Đây là port của bạn
```

### Xem Version MySQL
Trong phpMyAdmin, tab "Home", xem:
```
Server: localhost via TCP/IP
Server type: MariaDB
Server version: 10.4.32-MariaDB  ← Version
```

### Reset Database
```sql
DROP DATABASE IF EXISTS thietbidientudb;
CREATE DATABASE thietbidientudb CHARACTER SET utf8mb4;
```
Rồi import lại file SQL.

---

## 📖 So Sánh 2 File SQL

| File | Dùng Cho |
|------|----------|
| `ThietBiDienTuDB.sql` | SQL Server / SSMS |
| `ThietBiDienTuDB_MySQL.sql` | MySQL / phpMyAdmin ⭐ |

**⚠️ Quan trọng:** Dùng đúng file cho đúng database!

---

## ✅ Checklist

- [ ] Đã tạo database `thietbidientudb` trong phpMyAdmin
- [ ] Đã import file `ThietBiDienTuDB_MySQL.sql` thành công
- [ ] Thấy 5 bảng trong database
- [ ] Bảng Products có 15 dòng
- [ ] Đã cài package `Pomelo.EntityFrameworkCore.MySql`
- [ ] Đã sửa `Program.cs` dùng `UseMySql`
- [ ] Đã sửa `appsettings.json` connection string
- [ ] App chạy được: `dotnet run`
- [ ] Truy cập được: http://localhost:5000

---

**🎉 Xong! Giờ hệ thống chạy với MySQL rồi!**



