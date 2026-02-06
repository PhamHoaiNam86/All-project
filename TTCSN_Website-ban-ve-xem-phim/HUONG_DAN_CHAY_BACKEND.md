# 🚀 Hướng Dẫn Chạy Backend - Port 8082

## ⚠️ Vấn Đề Thường Gặp

**Laragon Nginx đang chiếm port 8082** → Cần dừng Nginx trước khi chạy backend.

## ✅ Các Bước Chạy Backend

### Bước 1: Dừng Nginx (Laragon)

**Cách 1: Qua Laragon Control Panel**
- Mở Laragon
- Click **Stop** ở Nginx

**Cách 2: Qua PowerShell (nếu Laragon không có sẵn)**
```powershell
# Tìm process nginx
netstat -ano | findstr ":8082"

# Kill process (thay <PID> bằng số process ID)
taskkill /F /PID <PID>
```

### Bước 2: Chạy Backend

**Mở PowerShell mới và chạy:**

```powershell
cd C:\laragon\www\TTCSN_Website-ban-ve-xem-phim\Backend

# Set environment variables
$env:DB_HOST = "127.0.0.1"
$env:DB_PORT = "3309"
$env:DB_DATABASE = "cinemax_db"
$env:DB_USERNAME = "root"
$env:DB_PASSWORD = ""

# Chạy Spring Boot
.\mvnw.cmd spring-boot:run
```

**Hoặc dùng script tự động:**
```powershell
cd C:\laragon\www\TTCSN_Website-ban-ve-xem-phim
.\start-backend.ps1
```

### Bước 3: Kiểm Tra Backend Đã Chạy

**Đợi đến khi thấy log:**
```
Started CineMaxApplication in X.XXX seconds
Tomcat started on port(s): 8082 (http)
```

**Test API:**
```powershell
curl http://localhost:8082/api/movies
```

Nếu thấy JSON data → ✅ Backend OK!

## 🔧 Cấu Hình

- **Backend Port**: 8082
- **MySQL Port**: 3309
- **Database**: cinemax_db
- **Username**: root
- **Password**: (trống)

## 🐛 Troubleshooting

### ❌ Port 8082 đã được sử dụng

```powershell
# Tìm process đang dùng port 8082
netstat -ano | findstr ":8082"

# Kill process
taskkill /F /PID <PID>
```

### ❌ Backend không khởi động

1. Kiểm tra Java đã cài:
```powershell
java -version
```

2. Kiểm tra Maven Wrapper:
```powershell
cd Backend
Test-Path mvnw.cmd
```

3. Kiểm tra database connection:
- MySQL phải chạy trên port 3309
- Database `cinemax_db` phải tồn tại

### ❌ Database connection failed

```powershell
# Test MySQL connection
mysql -u root -P 3309 -e "SHOW DATABASES;"
```

## 📝 Lưu Ý

1. **Luôn dừng Nginx trước khi chạy backend**
2. **Backend cần 30-60 giây để khởi động**
3. **Giữ terminal chạy backend - không tắt**
4. **Nếu Laragon tự động start Nginx, cần config Laragon để không dùng port 8082**

---

**Sau khi backend chạy thành công, Frontend sẽ tự động kết nối!** 🎉


