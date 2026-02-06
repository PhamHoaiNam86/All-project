# Website bán quần áo - PHP thuần

Website bán quần áo đơn giản được xây dựng bằng PHP thuần, không sử dụng framework.

## Yêu cầu hệ thống

- PHP 7.4 trở lên
- MySQL/MariaDB
- Web server (Apache/Nginx) hoặc PHP built-in server

## Cấu hình

### 1. Cấu hình Database

File `config.php` đã được cấu hình với:
- **Host**: localhost
- **Port MySQL**: 3309
- **Database**: shop_quan_ao
- **User**: root
- **Password**: (để trống)

Nếu cần thay đổi, chỉnh sửa file `config.php`.

### 2. Khởi tạo Database

Có 2 cách để khởi tạo database:

#### Cách 1: Sử dụng script PHP (Khuyến nghị)
```bash
php init_db.php
```

#### Cách 2: Import file SQL thủ công
```bash
mysql -u root -P 3309 < database.sql
```

Hoặc sử dụng phpMyAdmin để import file `database.sql`.

### 3. Chạy website với port 8082

#### Sử dụng PHP Built-in Server:
```bash
php -S localhost:8082
```

#### Sử dụng Laragon (Windows):
1. Mở Laragon
2. Vào Settings → General
3. Thay đổi Apache Port thành 8082
4. Khởi động lại Laragon

#### Sử dụng XAMPP:
1. Mở file `httpd.conf` trong thư mục Apache
2. Tìm dòng `Listen 80` và thay thành `Listen 8082`
3. Tìm dòng `ServerName localhost:80` và thay thành `ServerName localhost:8082`
4. Khởi động lại Apache

#### Sử dụng Nginx:
Chỉnh sửa file cấu hình nginx:
```nginx
server {
    listen 8082;
    server_name localhost;
    root /path/to/web-php;
    index index.php;
    
    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

### 4. Truy cập website

Sau khi khởi động server, truy cập:
```
http://localhost:8082
```

### 5. Truy cập trang Admin

Để quản lý sản phẩm, truy cập:
```
http://localhost:8082/admin/login.php
```

**Thông tin đăng nhập mặc định:**
- Tên đăng nhập: `admin`
- Mật khẩu: `admin123`

**Lưu ý:**
- Trang login sẽ TỰ ĐỘNG tạo tài khoản admin nếu chưa có
- Nếu không đăng nhập được, truy cập: `http://localhost:8082/admin/login.php?reset=1` để reset mật khẩu
- Hoặc click vào link "Reset mật khẩu về mặc định" trên trang login

⚠️ **Lưu ý bảo mật:** Sau khi cài đặt, nên đổi mật khẩu admin ngay lập tức!

## Cấu trúc thư mục

```
web-php/
├── index.php          # Trang chủ - danh sách sản phẩm
├── product.php        # Trang chi tiết sản phẩm
├── config.php         # Cấu hình database
├── database.sql       # File SQL tạo database và dữ liệu mẫu
├── init_db.php        # Script khởi tạo database
├── style.css          # File CSS styling
├── admin/             # Thư mục quản trị
│   ├── login.php      # Trang đăng nhập admin
│   ├── index.php      # Trang quản lý sản phẩm
│   ├── add_product.php # Thêm sản phẩm
│   ├── edit_product.php # Sửa sản phẩm
│   ├── delete_product.php # Xóa sản phẩm
│   ├── logout.php     # Đăng xuất
│   ├── auth.php       # Kiểm tra đăng nhập
│   └── style.css      # CSS cho admin
└── README.md          # File hướng dẫn này
```

## Tính năng

### Trang người dùng:
- ✅ Hiển thị danh sách sản phẩm
- ✅ Lọc sản phẩm theo danh mục
- ✅ Xem chi tiết sản phẩm
- ✅ Responsive design
- ✅ Giao diện đẹp, hiện đại

### Trang quản trị (Admin):
- ✅ Đăng nhập/đăng xuất admin
- ✅ Quản lý sản phẩm (xem danh sách)
- ✅ Thêm sản phẩm mới
- ✅ Sửa thông tin sản phẩm
- ✅ Xóa sản phẩm
- ✅ Giao diện admin chuyên nghiệp

## Dữ liệu mẫu

Database đã bao gồm dữ liệu mẫu:
- 4 danh mục: Áo thun, Quần, Áo sơ mi, Phụ kiện
- 8 sản phẩm mẫu
- 1 tài khoản admin: username `admin`, password `admin123`

## Lưu ý

- Đảm bảo MySQL đang chạy trên port 3309
- Nếu chưa có thư mục `images`, website vẫn hoạt động bình thường (sẽ hiển thị placeholder)
- Để thêm ảnh sản phẩm, tạo thư mục `images/` và đặt ảnh vào đó với tên file khớp với tên trong database

## Hỗ trợ

Nếu gặp vấn đề, kiểm tra:
1. PHP đã được cài đặt và có extension PDO MySQL
2. MySQL đang chạy trên port 3309
3. Database đã được khởi tạo
4. Quyền truy cập database đúng

