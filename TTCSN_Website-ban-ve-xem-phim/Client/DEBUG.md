# 🐛 Debug Guide - Không có dữ liệu hiển thị

## ✅ Kiểm tra các bước sau:

### 1. Backend đã chạy chưa?

**Kiểm tra:**
```bash
curl http://localhost:8082/api/movies
```

**Nếu không có response, chạy backend:**
```bash
cd Backend
./run-simple.sh
```

Hoặc:
```bash
cd Backend
mvn spring-boot:run
```

### 2. Database có dữ liệu chưa?

**Kiểm tra database:**
```bash
mysql -u root -p cinemax_db
```

```sql
SELECT COUNT(*) FROM movies;
SELECT * FROM movies LIMIT 5;
```

**Nếu không có dữ liệu, import database:**
```bash
cd Backend
./import-db-simple.sh
```

Hoặc:
```bash
mysql -u root -p cinemax_db < database/schema.sql
```

### 3. CORS Configuration

**Kiểm tra Backend/src/main/resources/application.properties:**
```properties
spring.web.cors.allowed-origins=http://localhost:3000,http://localhost:8082
spring.web.cors.allowed-methods=GET,POST,PUT,DELETE,OPTIONS
spring.web.cors.allowed-headers=*
spring.web.cors.allow-credentials=true
```

### 4. API URL đúng chưa?

**Kiểm tra Client/config.js:**
```javascript
const config = {
  API_URL: import.meta.env.VITE_API_URL || 'http://localhost:8082/api'
};
```

**Hoặc tạo file .env:**
```env
VITE_API_URL=http://localhost:8082/api
```

### 5. Console Logs

**Mở Browser Console (F12) và kiểm tra:**
- Xem có lỗi CORS không?
- Xem có lỗi network không?
- Xem API response có data không?

**Logs sẽ hiển thị:**
```
Fetching movies...
API Response: GET /movies 200
Movies response: {...}
Movies data: [...]
```

### 6. Test API trực tiếp

**Test bằng curl:**
```bash
# Test movies API
curl http://localhost:8082/api/movies

# Test với status
curl http://localhost:8082/api/movies/status/NOW_SHOWING

# Test cinemas
curl http://localhost:8082/api/cinemas
```

**Test bằng browser:**
- Mở: `http://localhost:8082/api/movies`
- Nếu thấy JSON data thì backend OK
- Nếu thấy 404 hoặc lỗi thì backend chưa chạy đúng

### 7. Common Issues

#### ❌ Error: Network Error / Failed to fetch
**Nguyên nhân:** Backend chưa chạy hoặc URL sai
**Giải pháp:** 
- Kiểm tra backend đã chạy: `curl http://localhost:8082/api/movies`
- Kiểm tra API URL trong config.js

#### ❌ Error: CORS policy
**Nguyên nhân:** Backend chưa cấu hình CORS
**Giải pháp:** 
- Kiểm tra `application.properties` có CORS config
- Restart backend

#### ❌ Error: 404 Not Found
**Nguyên nhân:** API endpoint sai
**Giải pháp:**
- Kiểm tra context-path trong application.properties: `server.servlet.context-path=/api`
- URL phải là: `http://localhost:8082/api/movies` (không phải `/api/api/movies`)

#### ❌ Response có nhưng không có data
**Nguyên nhân:** Database chưa có dữ liệu
**Giải pháp:**
- Import database: `./import-db-simple.sh`
- Kiểm tra database có dữ liệu: `SELECT COUNT(*) FROM movies;`

### 8. Debug trong Browser

**Mở Console (F12) và xem:**
1. Network tab - xem API calls
2. Console tab - xem logs và errors
3. Response tab - xem response data

**Nếu thấy:**
- `Fetching movies...` → API call đã bắt đầu
- `API Response: GET /movies 200` → API call thành công
- `Movies data: []` → Database chưa có dữ liệu
- `Error: Network Error` → Backend chưa chạy

### 9. Quick Fix

**Nếu vẫn không có dữ liệu, thử:**

1. **Restart backend:**
```bash
cd Backend
mvn spring-boot:run
```

2. **Import database:**
```bash
cd Backend
./import-db-simple.sh
```

3. **Restart frontend:**
```bash
cd Client
npm run dev
```

4. **Clear browser cache:**
- Hard refresh: `Ctrl + Shift + R` (Windows/Linux)
- Hoặc `Cmd + Shift + R` (Mac)

### 10. Kiểm tra Database Connection

**Kiểm tra Backend logs:**
- Xem có lỗi database connection không?
- Xem có `HikariPool-1 - Start completed` không?

**Nếu có lỗi database:**
```bash
# Kiểm tra MySQL đã chạy
sudo systemctl status mysql

# Kiểm tra database tồn tại
mysql -u root -p -e "SHOW DATABASES;"
```

---

**Nếu vẫn không được, kiểm tra:**
1. Backend logs
2. Browser console
3. Network tab trong DevTools
4. Database có dữ liệu chưa




