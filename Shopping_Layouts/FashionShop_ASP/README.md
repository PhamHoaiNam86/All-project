# Fashion Shop ASP.NET Web Application

Đây là dự án ASP.NET Web Application về thời trang được xây dựng bằng MVC framework.

## Cấu trúc dự án

```
FashionShop_ASP/
├── App_Start/
│   ├── BundleConfig.cs      # Cấu hình bundling CSS/JS
│   └── RouteConfig.cs       # Cấu hình routing
├── Content/                 # CSS files
├── Controllers/             # MVC Controllers
│   ├── HomeController.cs
│   ├── ProductsController.cs
│   ├── AboutController.cs
│   └── ContactController.cs
├── fonts/                   # Font files
├── images/                  # Image assets
├── Models/                  # Data models
├── Scripts/                 # JavaScript files
├── Views/                   # Razor views
│   ├── Home/
│   ├── Products/
│   ├── About/
│   ├── Contact/
│   └── Shared/
└── Web.config              # Web configuration
```

## Tính năng

- **Trang chủ**: Hiển thị sản phẩm nổi bật và banner
- **Sản phẩm**: Danh sách sản phẩm và chi tiết sản phẩm
- **Giới thiệu**: Thông tin về cửa hàng
- **Liên hệ**: Form liên hệ và thông tin liên hệ
- **Bootstrap**: Giao diện responsive
- **Navigation**: Menu điều hướng động

## Cách chạy dự án

### Yêu cầu hệ thống
- Visual Studio 2017/2019/2022 hoặc Visual Studio Code
- .NET Framework 4.7.2
- IIS Express (tích hợp trong Visual Studio)

### Các bước chạy:

1. **Mở dự án trong Visual Studio:**
   - Mở Visual Studio
   - Chọn "Open a project or solution"
   - Chọn file `FashionShop.csproj`

2. **Khôi phục NuGet packages:**
   - Click chuột phải vào solution trong Solution Explorer
   - Chọn "Restore NuGet Packages"

3. **Chạy dự án:**
   - Nhấn F5 hoặc click nút "Start" (IIS Express)
   - Dự án sẽ chạy trên `http://localhost:8086/` (hoặc port khác)

### Sử dụng Visual Studio Code:

1. Cài đặt extension C# và C# Dev Kit
2. Mở folder dự án
3. Mở terminal tích hợp (Ctrl + `)
4. Chạy lệnh: `dotnet restore`
5. Nhấn F5 hoặc click Run and Debug để chạy với IIS Express

### Thay đổi Port (nếu cần):

1. Mở file `FashionShop.csproj`
2. Tìm dòng: `<IISUrl>http://localhost:8086/</IISUrl>`
3. Thay đổi port theo ý muốn (ví dụ: 8080, 3000, etc.)
4. Lưu file và restart Visual Studio/VS Code
5. Hoặc xem file `config.txt` để biết chi tiết

## Controllers và Views

### HomeController
- `Index()` - Trang chủ
- `About()` - Trang giới thiệu
- `Contact()` - Trang liên hệ

### ProductsController
- `Index()` - Danh sách sản phẩm
- `Detail(id)` - Chi tiết sản phẩm
- `Category(category)` - Sản phẩm theo danh mục

### AboutController
- `Index()` - Trang giới thiệu

### ContactController
- `Index()` - Trang liên hệ
- `SendMessage()` - Xử lý form liên hệ

## Assets được sử dụng

- **Bootstrap 3.4.1**: Framework CSS responsive
- **jQuery 3.4.1**: JavaScript library
- **Custom CSS**: `style.css`, `style4.css`
- **Images**: Logo, sản phẩm, banner từ Shopping_2 template
- **Fonts**: Glyphicons, Oxygen, Ubuntu

## Routing

- `/` hoặc `/Home/Index` - Trang chủ
- `/Products` - Danh sách sản phẩm
- `/Products/Detail/1` - Chi tiết sản phẩm ID 1
- `/About` - Trang giới thiệu
- `/Contact` - Trang liên hệ

## Phát triển thêm

Để thêm tính năng mới:

1. Tạo Controller mới trong thư mục `Controllers/`
2. Tạo Views tương ứng trong `Views/ControllerName/`
3. Cập nhật routing trong `RouteConfig.cs` nếu cần
4. Thêm menu navigation trong `_Layout.cshtml`

## Ghi chú

- Dự án sử dụng ASP.NET MVC 5
- Bootstrap được tích hợp thủ công (không qua NuGet để dễ quản lý)
- Responsive design cho mobile và desktop
- Sử dụng Razor syntax cho Views
