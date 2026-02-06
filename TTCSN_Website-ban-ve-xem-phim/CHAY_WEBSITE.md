# 🚀 Hướng Dẫn Chạy Website CineMax

## 📋 Tóm Tắt

Website cần **2 terminal** chạy đồng thời:
1. **Terminal 1**: Backend (Spring Boot API)
2. **Terminal 2**: Frontend (ReactJS)

## ✅ Cách 1: Chạy Từng Bước (Khuyên dùng)

### Bước 1: Chạy Backend

Mở **Terminal 1** và chạy:

```bash
cd /var/www/TTCSN_Website-ban-ve-xem-phim
./start-backend.sh
```

Hoặc:

```bash
cd Backend
./run-simple.sh
```

**Đợi đến khi thấy:**
```
Started CineMaxApplication
Tomcat started on port(s): 8086 (http)
```

✅ Backend đã chạy tại: `http://localhost:8082/api`

### Bước 2: Chạy Frontend

Mở **Terminal 2 mới** (giữ Terminal 1 chạy backend) và chạy:

```bash
cd /var/www/TTCSN_Website-ban-ve-xem-phim/Client
npm run dev
```

**Đợi đến khi thấy:**
```
  VITE v4.x.x  ready in xxx ms

  ➜  Local:   http://localhost:3000/
  ➜  Network: use --host to expose
```

✅ Frontend đã chạy tại: `http://localhost:3000`

### Bước 3: Mở Browser

Mở trình duyệt và truy cập:
```
http://localhost:3000
```

🎉 **Website đã chạy!**

---

## ✅ Cách 2: Chạy Nhanh (Script tự động)

Tạo script để chạy cả 2 cùng lúc:

```bash
cd /var/www/TTCSN_Website-ban-ve-xem-phim
```

**Chạy Backend:**
```bash
./start-backend.sh
```

**Chạy Frontend (terminal mới):**
```bash
cd Client && npm run dev
```

---

## 📋 Checklist

Trước khi chạy, đảm bảo:

- [ ] **MySQL đã chạy:**
  ```bash
  sudo systemctl status mysql
  ```

- [ ] **Database đã có dữ liệu:**
  ```bash
  mysql -u root -p -P 3309 cinemax_db -e "SELECT COUNT(*) FROM movies;"
  ```
  
  Nếu = 0, import database:
  ```bash
  cd Backend
  ./import-db-simple.sh
  ```

- [ ] **Java đã cài:**
  ```bash
  java -version
  # Cần Java 17+
  ```

- [ ] **Maven đã cài:**
  ```bash
  mvn -version
  ```

- [ ] **Node.js đã cài:**
  ```bash
  node -v
  npm -v
  ```

- [ ] **Dependencies đã cài:**
  ```bash
  cd Client
  npm install
  ```

---

## 🔍 Kiểm Tra

### Kiểm tra Backend:

```bash
curl http://localhost:8082/api/movies
```

Nếu thấy JSON data → ✅ Backend OK

### Kiểm tra Frontend:

Mở browser: `http://localhost:3000`

Nếu thấy trang chủ → ✅ Frontend OK

---

## 🐛 Troubleshooting

### ❌ Backend không chạy được

**Lỗi: "Maven chưa được cài đặt"**
```bash
sudo apt update
sudo apt install maven -y
```

**Lỗi: "Java chưa được cài đặt"**
```bash
sudo apt install openjdk-17-jdk -y
```

**Lỗi: "Port 8082 đã được sử dụng"**
```bash
# Tìm process đang dùng port 8086
sudo lsof -i :8082

# Kill process
sudo kill -9 <PID>
```

**Lỗi: "Database connection failed"**
```bash
# Kiểm tra MySQL đã chạy
sudo systemctl start mysql

# Kiểm tra database (port 3309)
mysql -u root -p -P 3309 -e "SHOW DATABASES;"
```

### ❌ Frontend không chạy được

**Lỗi: "npm: command not found"**
```bash
# Cài Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs
```

**Lỗi: "Dependencies chưa cài"**
```bash
cd Client
npm install
```

**Lỗi: "Port 3000 đã được sử dụng"**
```bash
# Kill process
sudo kill -9 $(lsof -t -i:3000)
```

### ❌ Website không hiển thị dữ liệu

**Kiểm tra Backend logs:**
- Xem có lỗi database không?
- Xem có lỗi CORS không?

**Kiểm tra Browser Console (F12):**
- Xem có lỗi API call không?
- Xem có lỗi CORS không?

**Kiểm tra Network tab:**
- Xem API call có trả về data không?

---

## 📝 Lưu Ý

1. **Backend phải chạy trước Frontend** để API có sẵn
2. **Giữ cả 2 terminal chạy** - không tắt terminal
3. **Database phải có dữ liệu** mới hiển thị được phim
4. **CORS đã được cấu hình** trong backend

---

## 🎯 Quick Start (Tóm Tắt)

```bash
# Terminal 1: Backend
cd /var/www/TTCSN_Website-ban-ve-xem-phim
./start-backend.sh

# Terminal 2: Frontend (mở terminal mới)
cd /var/www/TTCSN_Website-ban-ve-xem-phim/Client
npm run dev

# Mở browser
# http://localhost:3000
```

---

## 📞 Hỗ Trợ

Nếu vẫn gặp vấn đề:
1. Xem logs trong terminal
2. Kiểm tra Browser Console (F12)
3. Xem `QUICK_START.md` và `DEBUG.md`

---

**🎉 Chúc bạn chạy thành công!**



