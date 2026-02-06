# Ứng dụng Quản lý Chi tiêu - WinForms

Ứng dụng quản lý chi tiêu cá nhân được xây dựng bằng C# WinForms và SQL Server.

## Tính năng

### 1. Đăng nhập / Đăng ký người dùng
- Đăng nhập với tên đăng nhập và mật khẩu
- Đăng ký tài khoản mới với đầy đủ thông tin

### 2. Quản lý danh mục chi tiêu – thu nhập
- Thêm danh mục mới (Ăn uống, Đi lại, Học tập, Giải trí, v.v.)
- Sửa danh mục đã có
- Xóa danh mục
- Phân loại theo Thu/Chi

### 3. Ghi chép chi tiêu – thu nhập hằng ngày
- Thêm khoản chi tiêu
- Thêm khoản thu nhập
- Sửa các khoản đã ghi
- Xóa các khoản đã ghi
- Ghi chú cho từng giao dịch
- Chọn ngày tháng cho giao dịch

### 4. Thống kê – báo cáo
- Tổng chi theo ngày/tháng
- Tổng thu theo ngày/tháng
- Thống kê theo danh mục
- So sánh thu – chi

### 5. Tìm kiếm & lọc dữ liệu
- Lọc theo khoảng thời gian
- Lọc theo loại thu/chi
- Lọc theo danh mục

## Yêu cầu hệ thống

- .NET 6.0 hoặc cao hơn
- SQL Server (2012 trở lên) hoặc SQL Server Express
- Windows OS

## Cài đặt

### Bước 1: Tạo Database

1. Mở SQL Server Management Studio (SSMS)
2. Kết nối đến SQL Server của bạn
3. Mở file `Database.sql` và chạy script để tạo database và các bảng

Hoặc chạy lệnh sau trong SQL Server:
```sql
-- Chạy toàn bộ nội dung file Database.sql
```

### Bước 2: Cấu hình Connection String

Mở file `App.config` và cập nhật connection string phù hợp với SQL Server của bạn:

```xml
<connectionStrings>
    <add name="QLChiTieuConnection" 
         connectionString="Data Source=localhost;Initial Catalog=QLChiTieu;Integrated Security=True;TrustServerCertificate=True;" 
         providerName="System.Data.SqlClient" />
</connectionStrings>
```

**Lưu ý:**
- `Data Source`: Tên server SQL Server (ví dụ: `localhost`, `.\SQLEXPRESS`, `localhost\SQLEXPRESS`)
- `Initial Catalog`: Tên database (QLChiTieu)
- `Integrated Security=True`: Sử dụng Windows Authentication
- Nếu dùng SQL Server Authentication, thay bằng: `User ID=sa;Password=yourpassword;`

### Bước 3: Build và chạy ứng dụng

1. Mở terminal/command prompt tại thư mục project
2. Chạy lệnh:
```bash
dotnet restore
dotnet build
dotnet run
```

Hoặc mở project trong Visual Studio và nhấn F5 để chạy.

## Tài khoản mặc định

Sau khi chạy script SQL, bạn có thể đăng nhập với:
- **Tên đăng nhập:** `admin`
- **Mật khẩu:** `admin123`

## Cấu trúc Project

```
QLChiTieu/
├── Models/
│   ├── User.cs
│   ├── Category.cs
│   └── Transaction.cs
├── Forms/
│   ├── LoginForm.cs
│   ├── RegisterForm.cs
│   ├── MainForm.cs
│   ├── CategoryForm.cs
│   ├── TransactionForm.cs
│   ├── StatisticsForm.cs
│   └── SearchForm.cs
├── Helpers/
│   └── DatabaseHelper.cs
├── App.config
├── Program.cs
├── QLChiTieu.csproj
└── Database.sql
```

## Hướng dẫn sử dụng

1. **Đăng nhập:** Nhập tên đăng nhập và mật khẩu, hoặc đăng ký tài khoản mới
2. **Dashboard:** Xem tổng quan thu/chi trong tháng hiện tại
3. **Quản lý Danh mục:** Thêm/sửa/xóa các danh mục chi tiêu và thu nhập
4. **Nhập Thu/Chi:** Ghi chép các giao dịch hàng ngày
5. **Thống kê:** Xem báo cáo chi tiết theo thời gian và danh mục
6. **Tìm kiếm:** Lọc và tìm kiếm các giao dịch theo nhiều tiêu chí

## Ghi chú

- Mật khẩu hiện tại được lưu dạng plain text (không mã hóa). Để bảo mật hơn, nên implement mã hóa password trong phiên bản production.
- Database script đã bao gồm một số danh mục mặc định và tài khoản admin.

## Tác giả

Project được tạo để hỗ trợ quản lý chi tiêu cá nhân.




