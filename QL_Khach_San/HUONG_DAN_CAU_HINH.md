# Hướng dẫn cấu hình hệ thống

## 1. Cấu hình Database

### Bước 1: Tạo database trong phpMyAdmin

1. Mở phpMyAdmin (http://localhost/phpmyadmin)
2. Chọn tab "Import"
3. Chọn file `database/hotel_management.sql`
4. Click "Go" để import

Hoặc tạo database thủ công:

```sql
CREATE DATABASE hotel_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sau đó import file SQL.

### Bước 2: Cấu hình file .env

Mở file `.env` và cập nhật thông tin database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3309
DB_DATABASE=hotel_management
DB_USERNAME=root
DB_PASSWORD=
```

**Lưu ý:** Port MySQL của bạn là **3309**, hãy đảm bảo cấu hình đúng trong file `.env`.

## 2. Chạy migrations (nếu không import SQL)

Nếu bạn đã import file SQL rồi thì có thể bỏ qua bước này.

```bash
php artisan migrate
php artisan db:seed
```

## 3. Tạo Application Key

```bash
php artisan key:generate
```

## 4. Chạy server

```bash
php artisan serve
```

Truy cập: http://localhost:8000

## 5. Thông tin đăng nhập

- **Email:** admin@hotel.com
- **Mật khẩu:** password

## Lưu ý về Password Hash

Nếu bạn import file SQL trực tiếp, password đã được hash. Nếu bạn muốn đổi mật khẩu, chạy lệnh sau trong Laravel Tinker:

```bash
php artisan tinker
```

Sau đó chạy:

```php
$user = App\Models\User::find(1);
$user->password = Hash::make('password_mới');
$user->save();
```

Hoặc sử dụng password hash có sẵn trong file SQL (password: "password")



