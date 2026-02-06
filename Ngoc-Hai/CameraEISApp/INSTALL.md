# 📱 HƯỚNG DẪN CÀI ĐẶT APP LÊN DEVICE

## 🎯 CÁCH 1: CÀI ĐẶT QUA ANDROID STUDIO (Khuyến nghị)

### **Bước 1: Kết Nối Device**

1. **Kết nối Android phone qua USB** vào máy tính
2. **Bật USB Debugging** trên phone:
   - Settings > About Phone > Tap "Build Number" 7 lần (để enable Developer Options)
   - Settings > Developer Options > USB Debugging (BẬT)
3. **Chấp nhận authorization** khi được hỏi trên phone
   - Có thể có popup hỏi "Allow USB debugging?" → Chọn **"Allow"** hoặc **"OK"**

### **Bước 2: Kiểm Tra Device Đã Kết Nối**

1. **Mở Android Studio**
2. **Xem thanh toolbar trên cùng:**
   - Dropdown device phải hiển thị tên device của bạn (ví dụ: "OPPO CPH2743")
   - Nếu không thấy → Xem phần "Troubleshooting" bên dưới

### **Bước 3: Build và Cài Đặt**

1. **Chọn device** từ dropdown (nếu chưa chọn)
2. **Click nút Run (▶️)** trên toolbar
   - Hoặc: **Run > Run 'app'**
   - Hoặc: Nhấn **Shift + F10**
3. **Đợi build và cài đặt:**
   - Android Studio sẽ tự động build APK
   - Tự động cài đặt lên device
   - Tự động mở app

### **Bước 4: Kiểm Tra App Đã Cài Đặt**

1. **Trên phone:** Tìm icon "Camera EIS" trong app drawer
2. **Mở app** và kiểm tra camera hoạt động

---

## 🎯 CÁCH 2: CÀI ĐẶT QUA APK FILE

### **Bước 1: Build APK**

1. **Mở Android Studio**
2. **Build > Build Bundle(s) / APK(s) > Build APK(s)**
3. **Đợi build xong** (có thể mất 1-2 phút)
4. **Click "locate"** khi build xong
   - Hoặc tìm file tại: `CameraEISApp/app/build/outputs/apk/debug/app-debug.apk`

### **Bước 2: Copy APK Sang Phone**

**Cách 1: Qua USB**
1. Copy file `app-debug.apk` vào phone qua USB
2. Mở file manager trên phone
3. Tìm file APK và click để cài đặt

**Cách 2: Qua Email/Cloud**
1. Upload APK lên Google Drive / Dropbox
2. Tải về trên phone
3. Mở file và cài đặt

**Cách 3: Qua ADB**
```bash
adb install app-debug.apk
```

### **Bước 3: Cài Đặt APK Trên Phone**

1. **Mở file APK** trên phone
2. **Cho phép "Install from Unknown Sources"** nếu được hỏi:
   - Settings > Security > Unknown Sources (BẬT)
3. **Click "Install"**
4. **Đợi cài đặt xong**
5. **Click "Open"** để mở app

---

## 🔧 TROUBLESHOOTING

### **Không Thấy Device Trong Android Studio**

**Kiểm tra:**
1. **USB Debugging đã bật chưa?**
   - Settings > Developer Options > USB Debugging

2. **USB cable có tốt không?**
   - Thử cable khác
   - Thử USB port khác

3. **Restart ADB:**
   ```bash
   adb kill-server
   adb start-server
   adb devices
   ```

4. **Kiểm tra device có hiển thị không:**
   ```bash
   adb devices
   ```
   - Phải hiển thị: `[device_id]    device`
   - Nếu hiển thị `unauthorized` → Chấp nhận trên phone

### **Lỗi "Installation failed"**

**Nguyên nhân:**
- App đã được cài đặt với signature khác
- Không đủ dung lượng
- Permissions không đủ

**Fix:**
1. **Gỡ app cũ:**
   - Settings > Apps > Camera EIS > Uninstall

2. **Cài đặt lại:**
   - Build và cài đặt lại qua Android Studio

### **Lỗi "App not installed"**

**Nguyên nhân:**
- APK bị corrupt
- Device không tương thích

**Fix:**
1. **Build lại APK:**
   - Build > Clean Project
   - Build > Rebuild Project
   - Build APK lại

2. **Kiểm tra minSdk:**
   - Device phải có Android 5.0+ (API 21+)

### **USB Debugging Không Hoạt Động**

**Fix:**
1. **Enable Developer Options:**
   - Settings > About Phone > Tap "Build Number" 7 lần

2. **Bật USB Debugging:**
   - Settings > Developer Options > USB Debugging (BẬT)

3. **Restart phone** và thử lại

---

## ✅ KIỂM TRA ĐÃ CÀI ĐẶT THÀNH CÔNG

### **Trên Phone:**
- ✅ Tìm thấy icon "Camera EIS" trong app drawer
- ✅ Mở app được
- ✅ Camera preview hiển thị
- ✅ Không crash

### **Trong Android Studio:**
- ✅ Device hiển thị trong dropdown
- ✅ Build thành công
- ✅ "BUILD SUCCESSFUL" trong Build Output

---

## 📋 CHECKLIST CÀI ĐẶT

- [ ] USB Debugging đã bật
- [ ] Device đã kết nối và được nhận diện
- [ ] Build thành công không có lỗi
- [ ] App đã được cài đặt trên device
- [ ] App mở được và camera hoạt động
- [ ] Không có crash

---

## 🎯 SAU KHI CÀI ĐẶT XONG

1. **Mở app** trên device
2. **Cho phép permissions** (Camera, Microphone)
3. **Kiểm tra camera preview** có hiển thị không
4. **Bắt đầu test EIS** theo hướng dẫn trong `TEST_EIS.md`

---

**📖 Chi tiết hơn**: Xem [SETUP.md](SETUP.md) để có hướng dẫn đầy đủ về setup project


