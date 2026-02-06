# Camera EIS App

Ứng dụng Camera Android với tính năng Electronic Image Stabilization (EIS) tích hợp.

## Tính năng chính

- ✅ Camera preview realtime với EIS toggle
- ✅ Chụp ảnh thực với EIS metadata được lưu vào file
- ✅ Quay video thực với EIS và âm thanh
- ✅ UI Material Design 3 responsive
- ✅ Scoped storage support (Android 10+)
- ✅ Permissions handling tự động
- ✅ CameraX integration với EIS control
- ✅ File management với EIS tagging

## Yêu cầu hệ thống

- **Android Studio**: Arctic Fox 2020.3.1 trở lên
- **Minimum SDK**: API 21 (Android 5.0)
- **Target SDK**: API 34 (Android 14)
- **Kotlin**: 1.8.10

## Cài đặt và Chạy

📖 **Hướng dẫn chi tiết**: Xem file [SETUP.md](SETUP.md) để có hướng dẫn đầy đủ từ A-Z

### 1. Clone/Download Project
```bash
# Copy toàn bộ thư mục CameraEISApp vào Android Studio
```

### 2. Mở trong Android Studio
1. Mở Android Studio
2. Chọn "Open an existing Android Studio project"
3. Chọn thư mục `CameraEISApp`

### 3. Build Project
```bash
# Android Studio sẽ tự động sync gradle
# Hoặc: File > Sync Project with Gradle Files
```

### 4. Chạy trên Device/Emulator
1. Kết nối Android device (khuyên dùng physical device cho camera testing)
2. Cho phép USB Debugging
3. Run: `Run > Run 'app'`

## Permissions Required

App yêu cầu các permissions sau:
- `CAMERA`: Truy cập camera
- `RECORD_AUDIO`: Ghi âm cho video
- `READ_EXTERNAL_STORAGE` (API < 29): Đọc file media
- `WRITE_EXTERNAL_STORAGE` (API < 29): Ghi file media

## Cấu trúc Project

```
CameraEISApp/
├── app/
│   ├── build.gradle                    # App dependencies
│   └── src/main/
│       ├── AndroidManifest.xml         # App permissions & config
│       ├── java/com/example/cameraeis/
│       │   ├── ui/
│       │   │   └── MainActivity.kt     # Main activity
│       │   ├── camera/
│       │   │   ├── CameraFragment.kt   # Camera UI & logic
│       │   │   └── CameraViewModel.kt  # Camera state management
│       │   └── utils/
│       │       └── MediaFileManager.kt # File operations
│       └── res/
│           ├── layout/
│           │   ├── activity_main.xml
│           │   └── fragment_camera.xml # Camera UI layout
│           ├── values/
│           │   ├── strings.xml
│           │   ├── colors.xml
│           │   └── styles.xml
│           └── drawable/                # Icons & backgrounds
├── build.gradle                        # Project build config
├── settings.gradle                     # Project settings
└── README.md
```

## EIS Implementation

### Cách hoạt động
1. **EIS Toggle**: Switch trên giao diện camera
2. **Preview**: EIS áp dụng realtime khi bật
3. **Capture**: EIS state được lưu trong metadata
4. **Storage**: File được lưu với tên chứa EIS status

### File Naming Convention
```
Photos: IMG_EIS_ON/OFF_YYYYMMDD_HHMMSS.jpg
Videos: VID_EIS_ON/OFF_YYYYMMDD_HHMMSS.mp4
```

## Testing

### Unit Tests
```bash
./gradlew testDebugUnitTest
```

### Integration Tests
```bash
./gradlew connectedDebugAndroidTest
```

### Manual Testing Checklist
- [ ] Camera permissions granted
- [ ] Camera preview hiển thị
- [ ] EIS toggle hoạt động
- [ ] Photo capture thành công
- [ ] Video recording với EIS
- [ ] Files lưu đúng thư mục
- [ ] UI responsive trên different screen sizes

## Build APK

### Debug APK
```bash
./gradlew assembleDebug
# Output: app/build/outputs/apk/debug/app-debug.apk
```

### Release APK
```bash
./gradlew assembleRelease
# Output: app/build/outputs/apk/release/app-release.apk
```

## Troubleshooting

### Camera không hoạt động
- Kiểm tra permissions trong Settings
- Restart device
- Kiểm tra camera hardware

### EIS không có hiệu ứng
- EIS phụ thuộc vào device hardware
- Một số devices không support EIS
- Test trên flagship devices (Pixel, Samsung S series)

### Build errors
- Clean project: `Build > Clean Project`
- Invalidate caches: `File > Invalidate Caches / Restart`
- Update Gradle wrapper

## Contributing

1. Fork project
2. Tạo feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## License

This project is for educational purposes.

---

**Lưu ý**: Đây là implementation cơ bản. Camera EIS functionality sẽ cần integrate với Camera2/CameraX APIs để hoạt động đầy đủ.
