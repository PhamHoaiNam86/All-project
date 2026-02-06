# 🛒 Hệ Thống Bán Hàng Thiết Bị Điện Tử

Hệ thống bán hàng đơn giản được xây dựng bằng **ASP.NET Core MVC 8.0** và **SQL Server**.

## 📋 Tính Năng

### 👤 Khách Hàng
- ✅ Đăng ký / Đăng nhập
- ✅ Xem danh sách sản phẩm
- ✅ Tìm kiếm và lọc sản phẩm theo danh mục
- ✅ Xem chi tiết sản phẩm
- ✅ Thêm sản phẩm vào giỏ hàng
- ✅ Đặt hàng và thanh toán (COD + **VNPay**)
- ✅ Thanh toán online qua VNPay
- ✅ Xem lịch sử đơn hàng

### 👨‍💼 Quản Trị Viên
- ✅ Dashboard thống kê tổng quan
- ✅ Quản lý sản phẩm (Thêm / Sửa / Xóa)
- ✅ Quản lý đơn hàng
- ✅ Lọc đơn hàng theo ngày và trạng thái
- ✅ Cập nhật trạng thái đơn hàng
- ✅ Xem chi tiết đơn hàng

## 🛠️ Công Nghệ Sử Dụng

- **Framework:** ASP.NET Core MVC 8.0
- **Database:** SQL Server
- **ORM:** Entity Framework Core 8.0
- **UI:** Bootstrap 5.3, Bootstrap Icons
- **JavaScript:** jQuery

## 📦 Cài Đặt

### Yêu Cầu
- .NET 8.0 SDK
- SQL Server (LocalDB hoặc SQL Server Express)
- Visual Studio 2022 hoặc VS Code

### Các Bước Cài Đặt

1. **Clone hoặc tải project về**

2. **Cấu hình Connection String**

Mở file `appsettings.json` và chỉnh sửa connection string phù hợp với SQL Server của bạn:

```json
{
  "ConnectionStrings": {
    "DefaultConnection": "Server=localhost;Database=ThietBiDienTuDB;Trusted_Connection=True;TrustServerCertificate=True;"
  }
}
```

3. **Tạo Database - CÁCH ĐỂN GIẢN NHẤT**

**Cách 1: Import File SQL (KHUYÊN DÙNG - NHANH NHẤT)**

1. Mở **SQL Server Management Studio (SSMS)**
2. Kết nối với SQL Server của bạn
3. Mở file: `Database/ThietBiDienTuDB.sql`
4. Nhấn **F5** để chạy script
5. Xong! Database đã sẵn sàng

👉 **Chi tiết:** Xem file `Database/HUONG_DAN_IMPORT.md`

**Cách 2: Dùng Migration (Nếu muốn)**

```bash
dotnet tool install --global dotnet-ef
dotnet ef migrations add InitialCreate
dotnet ef database update
```

4. **Chạy Ứng Dụng**

```bash
dotnet run
```

Hoặc nhấn `F5` trong Visual Studio.

5. **Truy Cập Website**

Mở trình duyệt và truy cập: `https://localhost:5001` hoặc `http://localhost:5000`

## 👥 Tài Khoản Mặc Định

### Admin
- **Username:** admin
- **Password:** admin123

Database sẽ tự động có:
- 1 tài khoản admin
- 5 danh mục sản phẩm (Điện thoại, Laptop, Tivi, Tủ lạnh, Máy giặt)
- 8 sản phẩm mẫu

## 📂 Cấu Trúc Project

```
ThietBiDienTu/
├── Controllers/          # Controllers
│   ├── HomeController.cs
│   ├── AuthController.cs
│   ├── CartController.cs
│   └── AdminController.cs
├── Models/              # Models
│   ├── User.cs
│   ├── Category.cs
│   ├── Product.cs
│   ├── Order.cs
│   ├── OrderDetail.cs
│   └── CartItem.cs
├── Views/               # Razor Views
│   ├── Shared/
│   ├── Home/
│   ├── Auth/
│   ├── Cart/
│   └── Admin/
├── Data/                # DbContext
│   └── AppDbContext.cs
├── Helpers/             # Helper Classes
│   └── SessionHelper.cs
├── appsettings.json
└── Program.cs
```

## 🎯 Hướng Dẫn Sử Dụng

### Khách Hàng

1. **Đăng ký tài khoản**
   - Click "Đăng ký" trên thanh menu
   - Điền thông tin và submit

2. **Mua hàng**
   - Duyệt sản phẩm trên trang chủ
   - Click "Thêm vào giỏ" hoặc "Chi tiết" để xem thêm
   - Vào giỏ hàng để xem và chỉnh sửa
   - Click "Thanh toán" và điền thông tin giao hàng
   - Hoàn tất đặt hàng

3. **Xem đơn hàng**
   - Click "Đơn hàng" trên menu để xem lịch sử

### Quản Trị Viên

1. **Đăng nhập Admin**
   - Username: admin / Password: admin123

2. **Quản lý sản phẩm**
   - Vào "Quản trị" > "Quản lý sản phẩm"
   - Thêm, sửa, xóa sản phẩm

3. **Quản lý đơn hàng**
   - Vào "Quản trị" > "Quản lý đơn hàng"
   - Lọc theo ngày và trạng thái
   - Cập nhật trạng thái đơn hàng
   - Xem chi tiết từng đơn

## 🔧 Các Lệnh Hữu Ích

```bash
# Restore packages
dotnet restore

# Build project
dotnet build

# Run project
dotnet run

# Run với watch (auto reload)
dotnet watch run

# Tạo Migration mới
dotnet ef migrations add [TenMigration]

# Cập nhật Database
dotnet ef database update

# Xóa Database
dotnet ef database drop

# Xem danh sách Migrations
dotnet ef migrations list
```

## 📝 Lưu Ý

- ⚠️ Đây là project demo đơn giản, **không nên dùng cho production**
- ⚠️ Mật khẩu lưu dạng plain text (nên mã hóa khi thực tế)
- ⚠️ Session-based cart (mất khi đóng browser)
- ⚠️ Chưa có upload ảnh (dùng URL ảnh)
- ⚠️ Chưa có email notification
- ⚠️ Chưa có payment gateway

## 🚀 Phát Triển Thêm

Nếu muốn mở rộng, có thể thêm:
- 🔐 Hash password với BCrypt
- 📧 Email notification
- 💳 Payment gateway (VNPay, Momo)
- 📸 Upload ảnh sản phẩm
- 📊 Báo cáo thống kê chi tiết
- 🔍 Search nâng cao
- ⭐ Đánh giá sản phẩm
- 💬 Chat support

## 📞 Hỗ Trợ

Nếu có vấn đề, vui lòng:
1. Kiểm tra SQL Server đã chạy chưa
2. Kiểm tra connection string
3. Chạy lại migrations

## 📄 License

MIT License - Sử dụng tự do cho mục đích học tập.

---

**Chúc bạn code vui vẻ! 🎉**

