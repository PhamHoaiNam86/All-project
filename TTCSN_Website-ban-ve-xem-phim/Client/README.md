# 🎬 CineMax - ReactJS Frontend

Frontend ReactJS cho website bán vé xem phim CineMax.

## 📋 Yêu Cầu

- Node.js 18+ 
- npm hoặc yarn
- Backend API chạy tại `http://localhost:8082/api`

## 🚀 Cài Đặt và Chạy

### 1. Cài đặt dependencies

```bash
cd Client
npm install
```

### 2. Chạy development server

```bash
npm run dev
```

Ứng dụng sẽ chạy tại: `http://localhost:3000`

### 3. Build cho production

```bash
npm run build
```

### 4. Preview production build

```bash
npm run preview
```

## 📁 Cấu Trúc Project

```
Client/
├── src/
│   ├── components/          # Shared components
│   │   ├── Header.jsx       # Header navigation
│   │   └── Footer.jsx       # Footer
│   ├── pages/               # Page components
│   │   ├── HomePage.jsx     # Trang chủ
│   │   ├── MoviesPage.jsx   # Danh sách phim
│   │   ├── MovieDetailPage.jsx  # Chi tiết phim
│   │   ├── CinemasPage.jsx  # Danh sách rạp
│   │   ├── ShowtimesPage.jsx # Lịch chiếu
│   │   ├── BookingPage.jsx  # Đặt vé
│   │   ├── AccountPage.jsx   # Đăng nhập/Đăng ký
│   │   ├── PromotionsPage.jsx # Khuyến mãi
│   │   └── ContactPage.jsx   # Liên hệ
│   ├── services/            # API services
│   │   └── api.js           # API client với axios
│   ├── App.jsx              # Main app component với routing
│   ├── main.jsx             # Entry point
│   └── index.css            # Global styles
├── index.html               # HTML template
├── vite.config.js           # Vite configuration
├── config.js                # API configuration
└── package.json             # Dependencies
```

## 🔗 API Endpoints

Frontend gọi các API sau từ backend:

### Movies
- `GET /api/movies` - Danh sách tất cả phim
- `GET /api/movies/{id}` - Chi tiết phim
- `GET /api/movies/status/{status}` - Phim theo trạng thái
- `GET /api/movies/search?keyword={keyword}` - Tìm kiếm phim

### Auth
- `POST /api/auth/register` - Đăng ký
- `POST /api/auth/login` - Đăng nhập

### Cinemas
- `GET /api/cinemas` - Danh sách rạp
- `GET /api/cinemas/{id}` - Chi tiết rạp
- `GET /api/cinemas/city/{city}` - Rạp theo thành phố
- `GET /api/cinemas/cities` - Danh sách thành phố

### Showtimes
- `GET /api/showtimes/date/{date}` - Lịch chiếu theo ngày
- `GET /api/showtimes/date/{date}/cinema/{cinemaId}` - Lịch chiếu theo ngày và rạp
- `GET /api/showtimes/date/{date}/movie/{movieId}` - Lịch chiếu theo ngày và phim

### Bookings
- `POST /api/bookings` - Tạo đặt vé
- `GET /api/bookings/code/{bookingCode}` - Lấy đặt vé theo mã
- `GET /api/bookings/user/{userId}` - Lấy đặt vé theo user

## 🎨 Features

✅ **Trang chủ**
- Hero slider với slides tự động
- Hiển thị phim đang chiếu
- Responsive design

✅ **Danh sách phim**
- Lọc theo trạng thái (Đang chiếu, Sắp chiếu)
- Tìm kiếm phim
- Grid layout responsive

✅ **Chi tiết phim**
- Thông tin đầy đủ về phim
- Đặt vé ngay
- Xem lịch chiếu

✅ **Lịch chiếu**
- Lọc theo ngày, phim, rạp
- Hiển thị suất chiếu

✅ **Đặt vé**
- Chọn suất chiếu
- Chọn ghế (đang phát triển)
- Thanh toán

✅ **Đăng nhập/Đăng ký**
- Form validation
- JWT token authentication
- Local storage để lưu token

## 🔧 Configuration

API URL có thể được cấu hình trong `config.js` hoặc qua environment variable:

```javascript
// config.js
const config = {
  API_URL: import.meta.env.VITE_API_URL || 'http://localhost:8082/api'
}
```

Hoặc tạo file `.env`:

```env
VITE_API_URL=http://localhost:8082/api
```

## 🐛 Troubleshooting

### Lỗi CORS
Đảm bảo backend đã cấu hình CORS cho phép `http://localhost:3000`

### Lỗi API connection
Kiểm tra backend đã chạy tại `http://localhost:8082/api`

### Lỗi authentication
Kiểm tra token được lưu trong localStorage sau khi đăng nhập

## 📝 Notes

- Frontend sử dụng React Router v6 cho routing
- Axios được sử dụng cho HTTP requests
- Token được lưu trong localStorage
- API interceptor tự động thêm token vào headers

---

**Phát triển bởi Team CineMax** 🎬




