# Cấu hình file .env

## Cấu hình Database cho MySQL port 3309

Thêm hoặc cập nhật các dòng sau vào file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3309
DB_DATABASE=hotel_management
DB_USERNAME=root
DB_PASSWORD=
```

**Lưu ý quan trọng:**
- `DB_PORT=3309` - Port MySQL của bạn
- `DB_DATABASE=hotel_management` - Tên database (đã tạo từ file SQL)
- `DB_USERNAME=root` - Thay đổi nếu username khác
- `DB_PASSWORD=` - Nhập password nếu MySQL có password

## Sau khi cấu hình xong

1. Kiểm tra kết nối:
```bash
php artisan migrate:status
```

2. Nếu đã import SQL rồi, chỉ cần chạy:
```bash
php artisan key:generate
php artisan serve
```

3. Truy cập: http://localhost:8000/login
   - Email: admin@hotel.com
   - Password: password



