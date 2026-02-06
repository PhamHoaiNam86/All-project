# 🚀 CÁCH CHẠY BACKEND NGAY BÂY GIỜ

## ⚠️ VẤN ĐỀ

**Laragon Nginx đang chiếm port 8082** → Backend không chạy được!

## ✅ GIẢI PHÁP

### Bước 1: Dừng Nginx

1. Mở **Laragon Control Panel**
2. Tìm **Nginx** 
3. Click nút **Stop** (màu đỏ)

### Bước 2: Chạy Backend

**Mở PowerShell MỚI** và copy/paste các lệnh sau:

```powershell
cd C:\laragon\www\TTCSN_Website-ban-ve-xem-phim\Backend

$env:DB_HOST = "127.0.0.1"
$env:DB_PORT = "3309"
$env:DB_DATABASE = "cinemax_db"
$env:DB_USERNAME = "root"
$env:DB_PASSWORD = ""

.\mvnw.cmd spring-boot:run
```

### Bước 3: Đợi Backend Khởi Động

**Đợi đến khi thấy:**
```
Started CineMaxApplication
Tomcat started on port(s): 8082 (http)
```

**Có thể mất 30-60 giây!**

### Bước 4: Test Backend

Mở PowerShell khác và chạy:
```powershell
curl http://localhost:8082/api/movies
```

**Nếu thấy JSON data** → ✅ Backend đã chạy thành công!

## 🎯 SAU KHI BACKEND CHẠY

1. **Frontend sẽ tự động kết nối** (nếu đang chạy)
2. **Refresh browser** (Ctrl+Shift+R)
3. **Website sẽ hoạt động bình thường!**

---

**Lưu ý:** 
- Giữ terminal chạy backend - KHÔNG TẮT!
- Nếu Laragon tự động start lại Nginx, cần config Laragon để không dùng port 8082


