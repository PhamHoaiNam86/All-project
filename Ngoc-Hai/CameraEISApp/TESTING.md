# 🧪 HƯỚNG DẪN KIỂM TRA CAMERA APP

## ✅ CHECKLIST KIỂM TRA CƠ BẢN

### 1. **Camera Preview (Quan trọng nhất)**
- [ ] **Preview hiển thị rõ ràng, không bị nhòe/mờ**
- [ ] **Preview không bị đen/xám**
- [ ] **Preview không bị lag/giật**
- [ ] **Preview tự động focus khi chạm vào màn hình**
- [ ] **Preview hiển thị đúng hướng (không bị xoay ngược)**

### 2. **Permissions**
- [ ] **App yêu cầu CAMERA permission khi mở lần đầu**
- [ ] **App yêu cầu RECORD_AUDIO permission**
- [ ] **Permissions được cấp thành công**
- [ ] **Không có crash khi từ chối permissions**

### 3. **EIS Toggle**
- [ ] **Switch EIS hoạt động (bật/tắt)**
- [ ] **Text thay đổi: "EIS disabled" ↔ "EIS enabled"**
- [ ] **Indicator màu thay đổi (xám ↔ xanh)**
- [ ] **Message hiển thị: "Camera ready • EIS ON/OFF"**
- [ ] **Camera không bị crash khi toggle EIS**

### 4. **Chụp Ảnh**
- [ ] **Nút "Capture Photo" hoạt động**
- [ ] **Ảnh được lưu thành công**
- [ ] **Message hiển thị: "Ảnh đã lưu với EIS BẬT/TẮT"**
- [ ] **Ảnh có thể mở được trong Gallery**
- [ ] **Tên file chứa EIS status (IMG_EIS_ON/OFF_...)**

### 5. **Quay Video**
- [ ] **Nút "Start Recording" hoạt động**
- [ ] **Recording indicator hiển thị khi đang quay**
- [ ] **Nút đổi thành "Stop Recording" khi đang quay**
- [ ] **Video được lưu thành công khi dừng**
- [ ] **Message hiển thị: "Video đã lưu"**
- [ ] **Video có thể phát được**
- [ ] **Tên file chứa EIS status (VID_EIS_ON/OFF_...)**

### 6. **Performance**
- [ ] **App mở nhanh (< 3 giây)**
- [ ] **Camera khởi động nhanh (< 2 giây)**
- [ ] **Không có memory leak (test bằng cách mở/đóng app nhiều lần)**
- [ ] **Không crash khi xoay màn hình (nếu support)**

---

## 🔍 KIỂM TRA CHI TIẾT

### **Kiểm tra Logcat**

1. **Mở Android Studio**
2. **View > Tool Windows > Logcat**
3. **Filter: `CameraFragment`**

#### **Logs cần thấy:**
```
✅ "Starting camera..." - Camera đang khởi động
✅ "Camera ready • EIS ON/OFF" - Camera sẵn sàng
```

#### **Logs cảnh báo (không nghiêm trọng):**
```
⚠️ "EIS option not applied (unsupported?)" - Device không hỗ trợ EIS
```

#### **Logs lỗi (cần fix):**
```
❌ "Camera start failed" - Camera không khởi động được
❌ "Camera init failed: ..." - Lỗi khởi tạo camera
```

---

### **Kiểm tra Permissions**

**Cách 1: Trong App**
- Mở app lần đầu → Xem có dialog yêu cầu permissions không
- Settings > Apps > CameraEISApp > Permissions → Kiểm tra CAMERA và MICROPHONE

**Cách 2: Qua ADB**
```bash
adb shell dumpsys package com.example.cameraeis | grep permission
```

---

### **Kiểm tra Camera Hardware**

**Test trên device thật:**
- ✅ **Khuyến nghị**: Dùng device thật (không phải emulator)
- ✅ **Flagship devices**: Pixel, Samsung S series (hỗ trợ EIS tốt hơn)
- ⚠️ **Budget devices**: Có thể không hỗ trợ EIS hardware

**Kiểm tra device có camera không:**
```bash
adb shell pm list features | grep camera
```

---

### **Kiểm tra File Output**

**Vị trí file:**
- **Android 10+**: `Android/data/com.example.cameraeis/files/Pictures/` hoặc `Movies/`
- **Android < 10**: `DCIM/CameraEISApp/`

**Kiểm tra qua ADB:**
```bash
# List ảnh
adb shell ls -la /sdcard/Android/data/com.example.cameraeis/files/Pictures/

# List video
adb shell ls -la /sdcard/Android/data/com.example.cameraeis/files/Movies/
```

**Tên file format:**
- Ảnh: `IMG_EIS_ON_20240101_120000.jpg` hoặc `IMG_EIS_OFF_20240101_120000.jpg`
- Video: `VID_EIS_ON_20240101_120000.mp4` hoặc `VID_EIS_OFF_20240101_120000.mp4`

---

## 🐛 DEBUG KHI CÓ VẤN ĐỀ

### **Preview bị nhòe/mờ**

**Nguyên nhân có thể:**
1. **Camera chưa focus** → Chờ 2-3 giây hoặc chạm vào màn hình
2. **Lens bị bẩn** → Lau sạch camera lens
3. **Device không hỗ trợ** → Test trên device khác
4. **Permissions chưa được cấp** → Kiểm tra Settings

**Fix:**
- Restart app
- Restart device
- Clear app data: Settings > Apps > CameraEISApp > Storage > Clear Data

---

### **Camera không khởi động**

**Kiểm tra:**
1. **Logcat** → Xem error message
2. **Permissions** → Đảm bảo CAMERA permission được cấp
3. **Camera đang được app khác dùng** → Đóng tất cả app camera khác
4. **Device có camera không** → Test camera app mặc định

**Fix:**
```bash
# Kill tất cả app camera
adb shell am force-stop com.android.camera2
adb shell am force-stop com.google.android.GoogleCamera

# Restart app
adb shell am start -n com.example.cameraeis/.ui.MainActivity
```

---

### **EIS không hoạt động**

**Lưu ý:**
- ⚠️ **EIS chỉ hoạt động khi quay VIDEO**, không áp dụng cho preview/ảnh
- ⚠️ **Một số device không hỗ trợ EIS hardware** → Sẽ thấy warning trong logcat
- ✅ **EIS được test tốt nhất khi quay video và di chuyển device**

**Cách test EIS:**
1. Bật EIS toggle
2. Quay video trong khi di chuyển device
3. So sánh với video quay khi EIS tắt
4. Video với EIS ON sẽ mượt hơn, ít rung hơn

---

### **App crash**

**Thu thập thông tin:**
1. **Logcat** → Copy toàn bộ error stack trace
2. **Steps to reproduce** → Ghi lại các bước gây crash
3. **Device info** → Model, Android version

**Common crashes:**
- **NullPointerException** → Camera chưa được khởi tạo
- **SecurityException** → Permissions chưa được cấp
- **CameraAccessException** → Camera đang được app khác dùng

---

## 📊 TEST REPORT TEMPLATE

```
Device: [Model]
Android Version: [Version]
Test Date: [Date]

✅ Camera Preview: PASS/FAIL
✅ Permissions: PASS/FAIL
✅ EIS Toggle: PASS/FAIL
✅ Photo Capture: PASS/FAIL
✅ Video Recording: PASS/FAIL
✅ Performance: PASS/FAIL

Issues Found:
- [Issue 1]
- [Issue 2]

Logcat Errors:
[Paste errors here]
```

---

## 🎯 KẾT LUẬN

**App hoạt động tốt khi:**
- ✅ Preview rõ ràng, không nhòe
- ✅ Tất cả buttons hoạt động
- ✅ Ảnh/video được lưu thành công
- ✅ Không có crash
- ✅ Performance tốt

**Nếu có vấn đề:**
1. Kiểm tra Logcat
2. Kiểm tra Permissions
3. Test trên device khác
4. Xem phần Debug ở trên


