# ⚡ HƯỚNG DẪN NHANH - 5 PHÚT LÀ CHẠY!

## 🚀 Chỉ Cần 5 Bước

### Bước 1️⃣: Start Laragon (10 giây)

1. Mở **Laragon**
2. Click **"Start All"**
3. ✅ Đợi MySQL và Apache chạy xong

### Bước 2️⃣: Import Database (1 phút)

1. Mở: **http://localhost:8082/phpmyadmin/**
2. Tạo database: `thietbidientudb` (Collation: utf8mb4_unicode_ci)
3. Click vào database vừa tạo
4. Tab **"Import"** → Chọn file: **`Database/ThietBiDienTuDB_MySQL.sql`**
5. Click **"Import"**
6. ✅ Xong!

### Bước 3️⃣: Cấu Hình Connection String (30 giây)

Mở file `appsettings.json`, kiểm tra port MySQL:

**Nếu port 3306 (mặc định):**
```json
"Server=localhost;Port=3306;Database=thietbidientudb;User=root;Password=;SslMode=none;"
```

**Nếu port 3309 (Laragon):**
```json
"Server=localhost;Port=3309;Database=thietbidientudb;User=root;Password=;SslMode=none;"
```

💡 **Xem port:** Trong phpMyAdmin góc trên bên trái

### Bước 4️⃣: Cài Package MySQL (Nếu Chưa Có)

```bash
cd C:\laragon\www\TB-DT
dotnet add package Pomelo.EntityFrameworkCore.MySql --version 8.0.0
dotnet restore
```

### Bước 5️⃣: Chạy Ứng Dụng (1 phút)

```bash
dotnet build
dotnet run
```

### Bước 4️⃣: Truy Cập Website

Mở trình duyệt: **http://localhost:5000**

**Đăng nhập Admin:**
- Username: `admin`
- Password: `admin123`

---

## 🎉 XEM DEMO NGAY!

### Tính năng khách hàng:
1. 🏠 Xem 15 sản phẩm mẫu
2. 🔍 Tìm kiếm và lọc theo danh mục
3. 🛒 Thêm vào giỏ hàng
4. 💳 Đặt hàng và thanh toán

### Tính năng Admin:
1. 📊 Dashboard thống kê
2. 📦 Quản lý sản phẩm (Thêm/Sửa/Xóa)
3. 📋 Quản lý đơn hàng
4. 🔍 Lọc đơn hàng theo ngày và trạng thái

---

## 🐛 Gặp Lỗi?

### Lỗi: "Unable to connect to database"

**Giải pháp:**
1. Kiểm tra Laragon đã Start All chưa
2. Kiểm tra port MySQL (3306 hay 3309?) trong phpMyAdmin
3. Sửa port trong `appsettings.json` cho đúng

### Lỗi: "Table 'Users' doesn't exist"

**Giải pháp:** Chưa import database
1. Vào phpMyAdmin
2. Import file `Database/ThietBiDienTuDB_MySQL.sql`

### Lỗi khác?

Xem file chi tiết:
- **`CHAY_DU_AN.md`** ← Hướng dẫn chi tiết từng bước
- `README.md` - Hướng dẫn đầy đủ
- `Database/IMPORT_PHPMYADMIN.md` - Hướng dẫn import MySQL

---

## 📊 Dữ Liệu Có Sẵn

✅ 2 tài khoản (1 admin, 1 user)
✅ 5 danh mục sản phẩm
✅ 15 sản phẩm đầy đủ thông tin
✅ UI đẹp với Bootstrap 5

---

## 🎯 Mục Đích Học Tập

Project này được tạo đơn giản để:
- ✅ Học ASP.NET Core MVC
- ✅ Học Entity Framework Core
- ✅ Hiểu cách làm website bán hàng
- ✅ Practice Bootstrap và responsive design

---

**Chúc bạn code vui vẻ! 🎉**

Nếu thấy hữu ích, hãy để lại ⭐ nhé!


