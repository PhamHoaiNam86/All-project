# 📦 HƯỚNG DẪN BUILD APK RELEASE ĐỂ GỬI KHÁCH TEST

## 🎯 CÁCH 1: BUILD APK RELEASE TRONG ANDROID STUDIO (Khuyến nghị)

### **Bước 1: Build Release APK**

1. **Mở Android Studio**
2. **Mở project CameraEISApp**
3. **Build > Generate Signed Bundle / APK**
4. **Chọn "APK"** → Click **"Next"**
5. **Tạo keystore mới** (nếu chưa có):
   - Click **"Create new..."**
   - **Key store path**: Chọn thư mục và đặt tên `cameraeis-release.jks`
   - **Password**: Nhập password (nhớ lưu lại!)
   - **Key alias**: `cameraeis`
   - **Key password**: Nhập password (có thể giống keystore password)
   - **Validity**: 25 years
   - **Certificate information**: Điền thông tin (First and Last Name, Organization Unit, etc.)
   - Click **"OK"**
6. **Chọn keystore** vừa tạo → Nhập passwords
7. **Chọn "release"** build variant
8. **Click "Finish"**
9. **Đợi build** (có thể mất 2-5 phút)

### **Bước 2: Tìm File APK**

Sau khi build xong:
- **File location**: `CameraEISApp\app\release\app-release.apk`
- Hoặc click **"locate"** trong popup notification

---

## 🎯 CÁCH 2: BUILD APK RELEASE QUA MENU BUILD (Nhanh hơn)

### **Bước 1: Build Release APK**

1. **Mở Android Studio**
2. **Build > Build Bundle(s) / APK(s) > Build APK(s)**
3. **Chọn "release"** nếu được hỏi
4. **Đợi build xong**
5. **Click "locate"** để mở thư mục chứa APK

### **Bước 2: Tìm File APK**

- **File location**: `CameraEISApp\app\build\outputs\apk\release\app-release.apk`

**Lưu ý**: APK này sẽ được signed với debug key (phù hợp cho test)

---

## 🎯 CÁCH 3: BUILD QUA COMMAND LINE

```bash
cd CameraEISApp
gradlew.bat assembleRelease
```

**File APK**: `app\build\outputs\apk\release\app-release.apk`

---

## 📋 ĐỔI TÊN APK ĐỂ DỄ NHẬN BIẾT

Sau khi build xong, đổi tên file để dễ gửi:

**Tên đề xuất:**
- `CameraEIS-v1.0-release.apk`
- `CameraEIS-App-Test.apk`
- `CameraEIS-v1.0.apk`

---

## ✅ CHECKLIST TRƯỚC KHI GỬI KHÁCH

- [ ] APK đã được build thành công
- [ ] Đã test APK trên device của bạn trước
- [ ] App mở được và camera hoạt động
- [ ] Không có crash
- [ ] Đã đổi tên APK cho dễ nhận biết
- [ ] File size hợp lý (thường < 50MB)

---

## 📤 CÁCH GỬI APK CHO KHÁCH

### **Cách 1: Qua Email**
1. Đính kèm file APK vào email
2. Gửi cho khách
3. Hướng dẫn khách cài đặt

### **Cách 2: Qua Google Drive / Dropbox**
1. Upload APK lên Drive/Dropbox
2. Share link cho khách
3. Khách tải về và cài đặt

### **Cách 3: Qua Telegram / Zalo**
1. Gửi file APK trực tiếp
2. Khách tải về và cài đặt

---

## 📝 HƯỚNG DẪN CHO KHÁCH CÀI ĐẶT

**Gửi kèm hướng dẫn này cho khách:**

```
Hướng dẫn cài đặt Camera EIS App:

1. Tải file APK về điện thoại
2. Mở file APK
3. Nếu có cảnh báo "Install from Unknown Sources":
   - Settings > Security > Unknown Sources (BẬT)
   - Hoặc Settings > Apps > Special access > Install unknown apps
4. Click "Install"
5. Mở app và cho phép permissions (Camera, Microphone)
6. Bắt đầu sử dụng!

Lưu ý: Cần Android 5.0 trở lên
```

---

## 🔒 VỀ SIGNING KEY

**Cho test:**
- Có thể dùng debug signing (tự động)
- Hoặc tạo keystore mới như hướng dẫn trên

**Cho production:**
- **BẮT BUỘC** phải có keystore riêng
- **LƯU LẠI** keystore và password cẩn thận!
- Mất keystore = không thể update app sau này

---

## 📊 THÔNG TIN APK

- **Package name**: `com.example.cameraeis`
- **Version**: 1.0
- **Min SDK**: Android 5.0 (API 21)
- **Target SDK**: Android 14 (API 34)
- **File size**: ~15-25 MB (ước tính)

---

**✅ Sau khi build xong, file APK sẽ sẵn sàng để gửi cho khách test!**


