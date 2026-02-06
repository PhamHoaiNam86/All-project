# 🎬 CineMax - Website Bán Vé Xem Phim

Website bán vé xem phim với Frontend (HTML/CSS/JS) và Backend (Spring Boot/Java).

## 📋 Tổng Quan

Dự án bao gồm:
- **Frontend**: HTML, CSS, JavaScript (trong thư mục `Client/`)
- **Backend**: Spring Boot API với Java (trong thư mục `Backend/`)
- **Database**: MySQL

## 🚀 Quick Start

### 1. Setup Database

```bash
cd Backend
mysql -u root -p < database/schema.sql
```

### 2. Cấu hình Backend

Sửa file `Backend/src/main/resources/application.properties`:
```properties
spring.datasource.url=jdbc:mysql://localhost:3306/cinemax_db
spring.datasource.username=root
spring.datasource.password=your_password
```

### 3. Chạy Backend

```bash
cd Backend
mvn spring-boot:run
```

API sẽ chạy tại: `http://localhost:8080/api`

### 4. Chạy Frontend

Mở các file HTML trong thư mục `Client/TrangChu/` bằng trình duyệt hoặc dùng local server.

## 📁 Cấu Trúc Project

```
TTCSN_Website-ban-ve-xem-phim/
├── Client/                      # Frontend (HTML/CSS/JS)
│   ├── TrangChu/               # Các trang HTML
│   │   ├── TrangChu.html       # Trang chủ
│   │   ├── Phim.html           # Danh sách phim
│   │   ├── DatVe.html          # Đặt vé
│   │   ├── XemLichChieu.html   # Lịch chiếu
│   │   └── ...
│   ├── config.js
│   └── package.json
├── Backend/                     # Backend (Spring Boot)
│   ├── src/
│   │   └── main/
│   │       ├── java/com/cinemax/
│   │       │   ├── controller/  # REST API Controllers
│   │       │   ├── service/     # Business Logic
│   │       │   ├── repository/  # Data Access
│   │       │   ├── entity/      # Database Models
│   │       │   └── dto/         # Data Transfer Objects
│   │       └── resources/
│   │           └── application.properties
│   ├── database/
│   │   └── schema.sql          # Database Schema
│   ├── pom.xml
│   └── README.md
└── README.md
```

## 🔗 API Endpoints

### Authentication
- `POST /api/auth/register` - Đăng ký
- `POST /api/auth/login` - Đăng nhập

### Movies
- `GET /api/movies` - Lấy tất cả phim
- `GET /api/movies/{id}` - Lấy phim theo ID
- `GET /api/movies/search?keyword=...` - Tìm kiếm phim

### Cinemas
- `GET /api/cinemas` - Lấy tất cả rạp
- `GET /api/cinemas/{id}` - Lấy rạp theo ID
- `GET /api/cinemas/city/{city}` - Lấy rạp theo thành phố

### Showtimes
- `GET /api/showtimes/date/{date}` - Lấy suất chiếu theo ngày
- `GET /api/showtimes/{id}` - Lấy suất chiếu theo ID

### Bookings
- `POST /api/bookings` - Tạo đặt vé
- `GET /api/bookings/code/{bookingCode}` - Lấy đặt vé theo mã

Xem chi tiết tại [Backend/README.md](Backend/README.md)

## 🛠️ Công Nghệ

### Frontend
- HTML5
- CSS3
- Vanilla JavaScript
- Font Awesome Icons

### Backend
- Spring Boot 3.1.5
- Java 17
- Spring Data JPA
- Spring Security + JWT
- MySQL 8.0
- Maven

## 📝 Yêu Cầu

- Java JDK 17+
- Maven 3.6+
- MySQL 8.0+
- Modern web browser

## 🎯 Tính Năng

- ✅ Xem danh sách phim
- ✅ Tìm kiếm phim
- ✅ Xem thông tin rạp chiếu
- ✅ Xem lịch chiếu
- ✅ Đặt vé online
- ✅ Chọn ghế ngồi
- ✅ Thanh toán
- ✅ Đăng ký/Đăng nhập
- ✅ Quản lý hội viên

## 🔐 Security

- JWT-based authentication
- Password encryption (BCrypt)
- CORS configuration
- Input validation

## 📞 Hỗ Trợ

Nếu có vấn đề, vui lòng:
1. Kiểm tra [Backend/README.md](Backend/README.md) để xem hướng dẫn chi tiết
2. Kiểm tra logs trong console
3. Tạo issue để được hỗ trợ

---

**Phát triển bởi Team CineMax** 🎬
