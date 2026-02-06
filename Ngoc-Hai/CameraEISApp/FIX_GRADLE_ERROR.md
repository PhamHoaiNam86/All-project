# 🔧 SỬA LỖI GRADLE BUILD

## ❌ Lỗi gặp phải:
```
Unable to find method 'org.gradle.api.artifacts.Dependency org.gradle.api.artifacts.dsl.DependencyHandler.module(java.lang.Object)'
```

## 🔍 Nguyên nhân:
- Gradle wrapper đang dùng version **beta/preview** (9.0-milestone-1) không ổn định
- Gradle cache có thể bị corrupt
- Gradle daemon bị lỗi

## ✅ ĐÃ SỬA:
- ✅ Đã đổi Gradle version từ `9.0-milestone-1` → `8.5` (ổn định)

---

## 🚀 CÁCH SỬA (Chọn 1 trong 3 cách):

### **Cách 1: Dùng Script Tự Động (Khuyến nghị)**

1. **Chạy file `fix_gradle.bat`**:
   ```bash
   # Double-click vào file fix_gradle.bat
   # Hoặc chạy trong terminal:
   cd CameraEISApp
   fix_gradle.bat
   ```

2. **Mở Android Studio** → File > Sync Project with Gradle Files

---

### **Cách 2: Sửa Thủ Công Trong Android Studio**

1. **Stop Gradle daemon**:
   - File > Settings > Build, Execution, Deployment > Build Tools > Gradle
   - Click "Stop Gradle daemon"

2. **Invalidate Caches**:
   - File > Invalidate Caches / Restart
   - Chọn "Invalidate and Restart"

3. **Sync lại project**:
   - File > Sync Project with Gradle Files

4. **Clean và Rebuild**:
   - Build > Clean Project
   - Build > Rebuild Project

---

### **Cách 3: Sửa Bằng Command Line**

```bash
# 1. Stop Gradle daemon
cd CameraEISApp
gradlew.bat --stop

# 2. Clean project
gradlew.bat clean

# 3. Xóa Gradle cache (optional)
# Windows:
rd /s /q %USERPROFILE%\.gradle\caches

# 4. Rebuild với refresh dependencies
gradlew.bat build --refresh-dependencies

# 5. Sync trong Android Studio
# File > Sync Project with Gradle Files
```

---

## 🔍 KIỂM TRA ĐÃ SỬA XONG:

### **Trong Android Studio:**
1. Mở **File > Project Structure**
2. Xem **Gradle Version** → Phải là `8.5` (không phải 9.0-milestone)
3. Click **OK**

### **Kiểm tra file:**
- Mở `gradle/wrapper/gradle-wrapper.properties`
- Dòng `distributionUrl` phải là:
  ```
  distributionUrl=https\://services.gradle.org/distributions/gradle-8.5-bin.zip
  ```

---

## ⚠️ NẾU VẪN BỊ LỖI:

### **Bước 1: Xóa toàn bộ Gradle cache**
```bash
# Windows PowerShell:
Remove-Item -Recurse -Force $env:USERPROFILE\.gradle\caches

# Hoặc thủ công:
# Xóa folder: C:\Users\[YourName]\.gradle\caches
```

### **Bước 2: Xóa .gradle folder trong project**
```bash
# Xóa folder: CameraEISApp\.gradle
```

### **Bước 3: Xóa build folders**
```bash
# Xóa folder: CameraEISApp\app\build
# Xóa folder: CameraEISApp\build
```

### **Bước 4: Restart Android Studio**
- Đóng Android Studio hoàn toàn
- Mở lại và sync project

---

## 📋 CHECKLIST SỬA LỖI:

- [ ] Đã đổi Gradle version về 8.5
- [ ] Đã stop Gradle daemon
- [ ] Đã invalidate caches và restart Android Studio
- [ ] Đã sync project với Gradle Files
- [ ] Đã clean và rebuild project
- [ ] Build thành công không còn lỗi

---

## 🎯 SAU KHI SỬA XONG:

1. **Sync project**: File > Sync Project with Gradle Files
2. **Build project**: Build > Make Project
3. **Run app**: Run > Run 'app'

Nếu build thành công → Đã sửa xong! ✅

---

## 💡 TIPS:

- **Luôn dùng Gradle version ổn định** (không dùng milestone/beta)
- **Thường xuyên sync project** sau khi thay đổi dependencies
- **Nếu build lâu**, tăng memory trong `gradle.properties`:
  ```
  org.gradle.jvmargs=-Xmx4096m -Dfile.encoding=UTF-8
  ```

---

**📖 Tham khảo**: [Gradle Compatibility](https://developer.android.com/studio/releases/gradle-plugin#updating-gradle)


