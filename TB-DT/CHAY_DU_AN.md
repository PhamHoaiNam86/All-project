# 🚀 HƯỚNG DẪN CHẠY DỰ ÁN - TỪNG BƯỚC CHI TIẾT

## ⚡ CHẠY NHANH - 5 BƯỚC

### ✅ Bước 1: Kiểm Tra Laragon Đã Chạy

1. Mở **Laragon**
2. Click **"Start All"** (nếu chưa chạy)
3. Kiểm tra:
   - ✅ Apache đã chạy (màu xanh)
   - ✅ MySQL đã chạy (màu xanh)
   - ✅ Port MySQL: **3306** hoặc **3309** (xem trong Laragon)

---

### ✅ Bước 2: Import Database vào phpMyAdmin

1. Mở trình duyệt: **http://localhost:8082/phpmyadmin/**
2. Click tab **"Databases"** ở trên cùng
3. Tạo database mới:
   - Tên: `thietbidientudb` (viết thường)
   - Collation: `utf8mb4_unicode_ci`
   - Click **"Create"**
4. Click vào database `thietbidientudb` vừa tạo (bên trái)
5. Click tab **"Import"** ở trên
6. Click **"Choose File"**
7. Chọn file: **`Database/ThietBiDienTuDB_MySQL.sql`** ⚠️ (File có chữ _MySQL)
8. Kéo xuống dưới, click **"Import"**
9. ✅ Đợi vài giây... Xong!

**Kiểm tra:** Bạn sẽ thấy 5 bảng:
- `Categories` (5 dòng)
- `Products` (15 dòng)
- `Users` (2 dòng)
- `Orders` (0 dòng)
- `OrderDetails` (0 dòng)

---

### ✅ Bước 3: Cấu Hình Connection String

1. Mở file **`appsettings.json`** trong VS Code
2. Tìm dòng `DefaultConnection`
3. **Kiểm tra port MySQL:**

**Nếu port là 3306** (mặc định):
```json
"DefaultConnection": "Server=localhost;Port=3306;Database=thietbidientudb;User=root;Password=;SslMode=none;"
```

**Nếu port là 3309** (như trong Laragon của bạn):
```json
"DefaultConnection": "Server=localhost;Port=3309;Database=thietbidientudb;User=root;Password=;SslMode=none;"
```

**Nếu MySQL có password:**
```json
"DefaultConnection": "Server=localhost;Port=3306;Database=thietbidientudb;User=root;Password=your_password;SslMode=none;"
```

💡 **Cách xem port:** Trong phpMyAdmin, nhìn góc trên bên trái: `Server: localhost:3309` ← Đây là port

---

### ✅ Bước 4: Cài Package MySQL (Nếu Chưa Cài)

Mở **Terminal** trong VS Code (Ctrl + `) hoặc Command Prompt:

```bash
# Di chuyển vào thư mục project
cd C:\laragon\www\TB-DT

# Cài package MySQL (nếu chưa có)
dotnet add package Pomelo.EntityFrameworkCore.MySql --version 8.0.0

# Restore packages
dotnet restore
```

---

### ✅ Bước 5: Chạy Ứng Dụng

Trong Terminal, chạy:

```bash
# Build project
dotnet build

# Chạy ứng dụng
dotnet run
```

**Kết quả:** Bạn sẽ thấy:
```
info: Microsoft.Hosting.Lifetime[14]
      Now listening on: http://localhost:5000
      Now listening on: https://localhost:5001
```

---

### ✅ Bước 6: Truy Cập Website

Mở trình duyệt và truy cập:

- **HTTP:** http://localhost:5000
- **HTTPS:** https://localhost:5001

**Đăng nhập Admin:**
- Username: `admin`
- Password: `admin123`

---

## 🎉 HOÀN THÀNH! XEM DEMO NGAY!

### Tính Năng Khách Hàng:
1. 🏠 Xem 15 sản phẩm mẫu
2. 🔍 Tìm kiếm và lọc theo danh mục
3. 🛒 Thêm vào giỏ hàng
4. 💳 Đặt hàng (COD hoặc VNPay)

### Tính Năng Admin:
1. 📊 Dashboard thống kê
2. 📦 Quản lý sản phẩm (Thêm/Sửa/Xóa)
3. 📋 Quản lý đơn hàng
4. 🔍 Lọc đơn hàng theo ngày và trạng thái

---

## 🐛 XỬ LÝ LỖI THƯỜNG GẶP

### ❌ Lỗi: "Unable to connect to database"

**Nguyên nhân:** Connection string sai hoặc MySQL chưa chạy

**Giải pháp:**
1. Kiểm tra Laragon đã Start All chưa
2. Kiểm tra port MySQL (3306 hay 3309?)
3. Kiểm tra `appsettings.json` có đúng port không
4. Kiểm tra database `thietbidientudb` đã tạo chưa

**Test kết nối:**
```bash
# Test MySQL đang chạy
mysql -u root -p -h localhost -P 3306
```

---

### ❌ Lỗi: "Package Pomelo.EntityFrameworkCore.MySql not found"

**Giải pháp:**
```bash
dotnet add package Pomelo.EntityFrameworkCore.MySql --version 8.0.0
dotnet restore
```

---

### ❌ Lỗi: "Port 5000 already in use"

**Giải pháp 1:** Tắt ứng dụng đang chạy trên port 5000

**Giải pháp 2:** Đổi port trong `Properties/launchSettings.json`:
```json
"applicationUrl": "http://localhost:8080"
```

Rồi chạy lại: `dotnet run`

---

### ❌ Lỗi: "Table 'Users' doesn't exist"

**Nguyên nhân:** Chưa import database

**Giải pháp:**
1. Vào phpMyAdmin
2. Kiểm tra database `thietbidientudb` có 5 bảng chưa
3. Nếu chưa có, import lại file `ThietBiDienTuDB_MySQL.sql`

---

### ❌ Lỗi: "Access denied for user 'root'@'localhost'"

**Nguyên nhân:** MySQL có password nhưng connection string không có

**Giải pháp:** Sửa `appsettings.json`:
```json
"Password=your_mysql_password;"
```

---

## 📋 CHECKLIST TRƯỚC KHI CHẠY

- [ ] Laragon đã Start All
- [ ] MySQL đang chạy (port 3306 hoặc 3309)
- [ ] Database `thietbidientudb` đã tạo trong phpMyAdmin
- [ ] Đã import file `ThietBiDienTuDB_MySQL.sql` thành công
- [ ] Đã cài package `Pomelo.EntityFrameworkCore.MySql`
- [ ] Đã sửa `appsettings.json` đúng port MySQL
- [ ] Đã chạy `dotnet restore`
- [ ] Đã chạy `dotnet build` (không lỗi)
- [ ] Đã chạy `dotnet run` thành công
- [ ] Truy cập được http://localhost:5000

---

## 🎯 CÁC LỆNH HỮU ÍCH

```bash
# Xem version .NET
dotnet --version

# Restore packages
dotnet restore

# Build project
dotnet build

# Chạy project
dotnet run

# Chạy với watch (tự động reload khi sửa code)
dotnet watch run

# Clean build
dotnet clean
dotnet build

# Xem danh sách packages
dotnet list package
```

---

## 💡 TIPS

### Chạy Nhanh Nhất:
```bash
cd C:\laragon\www\TB-DT
dotnet restore
dotnet run
```

### Chạy với Watch Mode (Tự động reload):
```bash
dotnet watch run
```
→ Mỗi khi sửa code, app tự động restart!

### Chạy trên Port Khác:
```bash
dotnet run --urls "http://localhost:8080"
```

### Chạy Chỉ HTTP (Không HTTPS):
```bash
dotnet run --launch-profile http
```

---

## 📞 CẦN TRỢ GIÚP?

1. Kiểm tra log trong Terminal khi chạy `dotnet run`
2. Xem lỗi cụ thể và Google
3. Kiểm tra file `README.md` hoặc `HUONG_DAN_CAI_DAT.md`

---

## ✅ SAU KHI CHẠY THÀNH CÔNG

Bạn sẽ thấy:
- ✅ Trang chủ hiển thị 15 sản phẩm
- ✅ Đăng nhập được với admin/admin123
- ✅ Thêm sản phẩm vào giỏ hàng được
- ✅ Đặt hàng được
- ✅ Admin quản lý được sản phẩm và đơn hàng

---

**🎉 Chúc bạn chạy thành công! Nếu gặp lỗi, xem phần "Xử Lý Lỗi" ở trên!**






















