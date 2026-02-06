# 🔧 CÀI ĐẶT .NET SDK - HƯỚNG DẪN CHI TIẾT

## ❌ Lỗi: "dotnet is not recognized"

Lỗi này có nghĩa là:
- ❌ .NET SDK chưa được cài đặt
- ❌ Hoặc đã cài nhưng chưa thêm vào PATH

---

## ✅ CÁCH 1: CÀI ĐẶT .NET SDK (KHUYÊN DÙNG)

### Bước 1: Tải .NET SDK

1. Truy cập: **https://dotnet.microsoft.com/download/dotnet/8.0**
2. Tải **.NET 8.0 SDK** (không phải Runtime)
   - Windows x64: **SDK 8.0.x** (khoảng 200MB)
   - Click **"Download .NET SDK x64"**

### Bước 2: Cài Đặt

1. Chạy file `.exe` vừa tải
2. Click **"Install"**
3. Đợi cài đặt xong (2-3 phút)
4. ✅ Hoàn thành!

### Bước 3: Kiểm Tra

**Mở PowerShell MỚI** (quan trọng - phải mở lại):
```powershell
dotnet --version
```

Nếu hiện số phiên bản (ví dụ: `8.0.xxx`) → ✅ Thành công!

---

## ✅ CÁCH 2: CÀI QUA WINGET (Nhanh Hơn)

Nếu bạn có Windows 10/11 và đã có winget:

```powershell
winget install Microsoft.DotNet.SDK.8
```

Sau đó **mở lại PowerShell** và test:
```powershell
dotnet --version
```

---

## ✅ CÁCH 3: CÀI QUA CHOCOLATEY

Nếu bạn có Chocolatey:

```powershell
choco install dotnet-8.0-sdk
```

---

## 🔄 SAU KHI CÀI XONG

### 1. Đóng TẤT CẢ PowerShell/Terminal

### 2. Mở Lại PowerShell Mới

### 3. Test Lại:
```powershell
cd C:\laragon\www\TB-DT
dotnet --version
```

Nếu hiện version → ✅ OK!

### 4. Chạy Project:
```powershell
dotnet restore
dotnet build
dotnet run
```

---

## 🐛 VẪN KHÔNG ĐƯỢC?

### Kiểm Tra PATH

1. Nhấn **Win + R**
2. Gõ: `sysdm.cpl`
3. Tab **"Advanced"** → **"Environment Variables"**
4. Trong **"System variables"**, tìm **"Path"**
5. Click **"Edit"**
6. Kiểm tra có đường dẫn:
   - `C:\Program Files\dotnet`
   - Hoặc `C:\Program Files (x86)\dotnet`
7. Nếu không có, click **"New"** và thêm:
   ```
   C:\Program Files\dotnet
   ```
8. Click **OK** → **OK** → **OK**
9. **Mở lại PowerShell** và test lại

---

## 📋 YÊU CẦU HỆ THỐNG

- ✅ Windows 10/11 (64-bit)
- ✅ RAM: Tối thiểu 2GB
- ✅ Dung lượng: ~500MB trống

---

## 🎯 PHIÊN BẢN CẦN CÀI

**Bắt buộc:** .NET 8.0 SDK (không phải Runtime)

**Link tải:**
- https://dotnet.microsoft.com/download/dotnet/8.0
- Chọn: **".NET SDK 8.0.x"** (Windows x64)

---

## ✅ SAU KHI CÀI XONG - CHẠY LẠI

```powershell
# Kiểm tra version
dotnet --version

# Di chuyển vào project
cd C:\laragon\www\TB-DT

# Restore packages
dotnet restore

# Build project
dotnet build

# Chạy ứng dụng
dotnet run
```

---

## 💡 TIPS

### Nếu vẫn lỗi sau khi cài:

1. **Restart máy tính** (để PATH được cập nhật)
2. Hoặc **mở lại PowerShell với quyền Administrator**
3. Hoặc thử **Command Prompt** thay vì PowerShell:
   ```cmd
   dotnet --version
   ```

### Kiểm tra đã cài chưa:

Mở **File Explorer**, vào:
```
C:\Program Files\dotnet
```

Nếu thấy folder này có file `dotnet.exe` → Đã cài rồi, chỉ cần thêm vào PATH

---

## 📞 CẦN TRỢ GIÚP?

1. Kiểm tra Windows version: `Win + R` → `winver`
2. Kiểm tra đã cài .NET chưa: Vào `C:\Program Files\dotnet`
3. Xem log cài đặt nếu có lỗi

---

**🎉 Sau khi cài xong .NET SDK, bạn sẽ chạy được project!**






















