# 🚀 Quick Start - Chạy Backend và Frontend

## ⚠️ Lỗi: "Không thể kết nối đến backend!"

Nếu bạn thấy alert này, nghĩa là **Backend chưa chạy**.

## ✅ Cách khắc phục:

### Bước 1: Chạy Backend

**Cách 1: Dùng script tự động (Khuyên dùng)**
```bash
cd /var/www/TTCSN_Website-ban-ve-xem-phim
./start-backend.sh
```

**Cách 2: Chạy thủ công**
```bash
cd Backend
./run-simple.sh
```

**Cách 3: Chạy với Maven trực tiếp**
```bash
cd Backend
export DB_HOST=127.0.0.1
export DB_PORT=3309
export DB_DATABASE=cinemax_db
export DB_USERNAME=root
export DB_PASSWORD=
mvn spring-boot:run
```

### Bước 2: Kiểm tra Backend đã chạy

Mở terminal mới và chạy:
```bash
curl http://localhost:8082/api/movies
```

Nếu thấy JSON data → Backend đã chạy ✅
Nếu lỗi "Connection refused" → Backend chưa chạy ❌

### Bước 3: Kiểm tra Database có dữ liệu

```bash
mysql -u root -p -P 3309 cinemax_db -e "SELECT COUNT(*) FROM movies;"
```

Nếu số lượng = 0 → Cần import database:
```bash
cd Backend
./import-db-simple.sh
```

### Bước 4: Chạy Frontend (nếu chưa chạy)

Mở terminal mới:
```bash
cd Client
npm run dev
```

Frontend sẽ chạy tại: `http://localhost:3000`

## 📋 Checklist

- [ ] Backend đang chạy tại `http://localhost:8082/api`
- [ ] Database `cinemax_db` đã tồn tại
- [ ] Database có dữ liệu (movies > 0)
- [ ] Frontend đang chạy tại `http://localhost:3000`
- [ ] CORS đã được cấu hình (đã có sẵn trong code)

## 🔍 Debug

### Kiểm tra Backend logs
Backend sẽ hiển thị logs khi khởi động:
```
Started CineMaxApplication
Tomcat started on port(s): 8086 (http)
```

### Kiểm tra Browser Console
Mở Browser Console (F12) và xem:
- ✅ `API Response: GET /movies 200` → Backend OK
- ❌ `Network Error` → Backend chưa chạy
- ❌ `CORS policy` → CORS chưa cấu hình

### Test API trực tiếp
```bash
# Test movies API
curl http://localhost:8082/api/movies

# Test với status
curl http://localhost:8082/api/movies/status/NOW_SHOWING

# Test cinemas
curl http://localhost:8082/api/cinemas
```

## 🐛 Common Issues

### 1. Backend không khởi động được

**Kiểm tra Java:**
```bash
java -version
# Cần Java 17+
```

**Kiểm tra Maven:**
```bash
mvn -version
```

**Kiểm tra MySQL:**
```bash
sudo systemctl status mysql
```

### 2. Database connection error

**Kiểm tra MySQL đã chạy:**
```bash
sudo systemctl start mysql
```

**Kiểm tra database:**
```bash
mysql -u root -p -e "SHOW DATABASES;"
```

### 3. Port 8082 đã được sử dụng

**Tìm process đang dùng port 8086:**
```bash
sudo lsof -i :8082
```

**Kill process:**
```bash
sudo kill -9 <PID>
```

### 4. CORS Error

CORS đã được cấu hình trong `Backend/src/main/resources/application.properties`:
```properties
spring.web.cors.allowed-origins=http://localhost:3000,http://localhost:8082
```

Nếu vẫn lỗi, restart backend sau khi sửa.

## 📝 Lưu ý

1. **Backend và Frontend chạy trên 2 terminal riêng:**
   - Terminal 1: Backend (`./start-backend.sh`)
   - Terminal 2: Frontend (`cd Client && npm run dev`)

2. **Backend cần chạy trước Frontend** để API có sẵn

3. **Database phải có dữ liệu** mới hiển thị được phim

4. **Nếu import database lần đầu**, có thể mất vài phút

## 🎯 Sau khi chạy thành công

1. Backend: `http://localhost:8082/api/movies` → Thấy JSON data
2. Frontend: `http://localhost:3000` → Thấy trang chủ với phim

---

**Nếu vẫn gặp vấn đề, xem thêm:**
- `Client/DEBUG.md` - Hướng dẫn debug chi tiết
- `Backend/README.md` - Hướng dẫn setup backend




