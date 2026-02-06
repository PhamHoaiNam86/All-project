# 🚀 HƯỚNG DẪN CHẠY ANDROID CAMERA EIS APP

## 📋 Yêu Cầu
- **Android Studio**: Arctic Fox 2020.3.1+
- **JDK**: 11+
- **Device**: Android phone với camera

## ⚡ QUICK START

### 1. Mở Project
```
1. Mở Android Studio
2. File > Open
3. Chọn thư mục: CameraEISApp
4. Đợi Gradle sync (2-5 phút)
```

### 2. Chuẩn Bị Device
```
1. Kết nối Android phone qua USB
2. Settings > Developer Options > USB Debugging (ON)
3. Accept authorization khi được hỏi
```

### 3. Chạy App
```
1. Click nút Run (▶️) trên toolbar
2. Chọn device
3. Đợi build & install
```

## 🔧 FIX LỖI THƯỜNG GẶP

### Gradle Sync Failed
```bash
- Kiểm tra internet
- File > Invalidate Caches / Restart
- Delete .gradle folder
```

### No Connected Devices
```bash
- Enable USB Debugging
- Restart ADB: adb kill-server && adb start-server
- Thử USB port khác
```

### Build Failed
```bash
- Build > Clean Project
- File > Project Structure > JDK location (JDK 11+)
```

## 📱 APP FEATURES (Hiện Tại)
- ✅ Camera UI với EIS toggle
- ✅ Permission handling
- ✅ Photo/Video capture buttons (dummy)
- ✅ Material Design 3

## 🎯 NEXT STEPS
Sau khi chạy được, implement:
1. CameraX integration
2. EIS functionality
3. Real media capture

**📖 Chi tiết**: Xem README.md | **🆘 Hỗ trợ**: Google lỗi messages
