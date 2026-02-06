# Hệ thống Quản lý Khách sạn

Hệ thống quản lý khách sạn được xây dựng bằng Laravel 12, PHP 8.2 và MySQL.

## Tính năng

- ✅ Đăng nhập, đăng xuất, đổi mật khẩu
- ✅ Quản lý phòng (thêm, sửa, xóa, xem chi tiết)
- ✅ Quản lý dịch vụ
- ✅ Quản lý khách hàng
- ✅ Quản lý đơn đặt phòng
- ✅ Check-in / Check-out phòng
- ✅ Thanh toán đặt phòng
- ✅ Báo cáo thống kê

## Cài đặt

1. **Clone repository hoặc giải nén project**

2. **Cài đặt dependencies:**
```bash
composer install
npm install
```

3. **Cấu hình môi trường:**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Cấu hình database trong file `.env`:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3309
DB_DATABASE=hotel_management
DB_USERNAME=root
DB_PASSWORD=
```

   **HOẶC import file SQL trực tiếp vào phpMyAdmin:**
   - Mở phpMyAdmin
   - Import file: `database/hotel_management.sql`
   - File SQL đã bao gồm tất cả cấu trúc và dữ liệu mẫu

5. **Chạy migrations và seeders (chỉ nếu CHƯA import SQL):**
```bash
php artisan migrate
php artisan db:seed
```

   **Nếu đã import file SQL rồi thì BỎ QUA bước này!**

6. **Khởi chạy server:**
```bash
php artisan serve
```

## Thông tin đăng nhập mặc định

- **Email:** admin@hotel.com
- **Mật khẩu:** password

## Cấu trúc dự án

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/          # Authentication controllers
│   │   ├── RoomController.php
│   │   ├── ServiceController.php
│   │   ├── CustomerController.php
│   │   ├── BookingController.php
│   │   ├── PaymentController.php
│   │   ├── DashboardController.php
│   │   └── ReportController.php
│   └── Models/
│       ├── Room.php
│       ├── Service.php
│       ├── Customer.php
│       ├── Booking.php
│       ├── BookingRoom.php
│       ├── BookingService.php
│       └── Payment.php
database/
├── migrations/            # Database migrations
└── seeders/              # Database seeders
resources/
└── views/                # Blade templates
routes/
└── web.php               # Web routes
```

## Database Schema

- `rooms` - Thông tin phòng
- `services` - Dịch vụ khách sạn
- `customers` - Khách hàng
- `bookings` - Đơn đặt phòng
- `booking_rooms` - Chi tiết phòng trong đơn đặt
- `booking_services` - Chi tiết dịch vụ trong đơn đặt
- `payments` - Thanh toán

## Hướng dẫn sử dụng

1. **Đăng nhập** vào hệ thống với thông tin mặc định
2. **Quản lý phòng:** Thêm, sửa, xóa phòng trong menu "Phòng"
3. **Quản lý dịch vụ:** Thêm, sửa, xóa dịch vụ trong menu "Dịch vụ"
4. **Quản lý khách hàng:** Thêm, sửa, xóa khách hàng trong menu "Khách hàng"
5. **Tạo đơn đặt:** Tạo đơn đặt mới trong menu "Đơn đặt"
6. **Check-in/Check-out:** Xử lý check-in và check-out từ chi tiết đơn đặt
7. **Thanh toán:** Thêm thanh toán cho đơn đặt
8. **Báo cáo:** Xem báo cáo thống kê trong menu "Báo cáo"

## Lưu ý

- Đảm bảo MySQL đang chạy trước khi chạy migrations
- Tất cả routes đều yêu cầu authentication (trừ login)
- Hệ thống sử dụng Tailwind CSS cho giao diện

## Công nghệ sử dụng

- Laravel 12
- PHP 8.2+
- MySQL
- Tailwind CSS
- Font Awesome Icons
