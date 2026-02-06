# ⚡ KIỂM TRA NHANH APP CAMERA

## 🎯 3 BƯỚC KIỂM TRA CƠ BẢN

### ✅ Bước 1: Kiểm tra Preview (Quan trọng nhất!)
**Mở app và xem:**
- [ ] Preview có **RÕ RÀNG** không? (không bị nhòe/mờ)
- [ ] Preview có **HIỂN THỊ** không? (không bị đen)
- [ ] Preview có **MƯỢT** không? (không bị lag)

**Nếu preview RÕ RÀNG → App hoạt động tốt! ✅**

---

### ✅ Bước 2: Kiểm tra Debug Info
**Nhìn góc trên bên trái màn hình:**
- [ ] Hiển thị: `📷 Camera: READY`
- [ ] Hiển thị: `🎥 EIS: ON/OFF`
- [ ] Không có: `❌ Camera: FAILED`

**Nếu thấy "READY" → Camera đã khởi động thành công! ✅**

---

### ✅ Bước 3: Test Chức Năng
**Thử các nút:**
- [ ] **EIS Switch**: Bật/tắt → Text và màu indicator thay đổi
- [ ] **Capture Photo**: Chụp ảnh → Message "Ảnh đã lưu"
- [ ] **Record Video**: Quay video → Indicator hiển thị khi đang quay

**Nếu tất cả hoạt động → App hoàn toàn OK! ✅**

---

## 🚨 NẾU PREVIEW BỊ NHÒE/MỜ

### **Nguyên nhân thường gặp:**

1. **Camera chưa focus**
   - ✅ **Fix**: Chờ 2-3 giây hoặc chạm vào màn hình
   
2. **Lens bị bẩn**
   - ✅ **Fix**: Lau sạch camera lens bằng vải mềm

3. **Permissions chưa được cấp**
   - ✅ **Fix**: Settings > Apps > CameraEISApp > Permissions > Bật CAMERA

4. **Camera đang được app khác dùng**
   - ✅ **Fix**: Đóng tất cả app camera khác, restart app

5. **Device không hỗ trợ**
   - ⚠️ **Fix**: Test trên device khác (khuyến nghị: device thật, không phải emulator)

---

## 📱 KIỂM TRA QUA LOGCAT

**Nếu muốn kiểm tra chi tiết hơn:**

1. **Mở Android Studio**
2. **View > Tool Windows > Logcat**
3. **Filter**: `CameraFragment`

**Logs tốt:**
```
✅ "Starting camera..."
✅ "Camera ready • EIS ON/OFF"
```

**Logs cảnh báo (không nghiêm trọng):**
```
⚠️ "EIS option not applied (unsupported?)"
```
→ Device không hỗ trợ EIS hardware (bình thường)

**Logs lỗi (cần fix):**
```
❌ "Camera start failed"
❌ "Camera init failed: ..."
```
→ Xem phần Debug trong TESTING.md

---

## ✅ KẾT LUẬN

**App hoạt động tốt khi:**
- ✅ Preview **RÕ RÀNG** (không nhòe)
- ✅ Debug info hiển thị **"READY"**
- ✅ Tất cả buttons hoạt động
- ✅ Không crash

**Nếu đáp ứng 4 điều trên → App hoạt động tốt! 🎉**

---

**📖 Chi tiết hơn**: Xem [TESTING.md](TESTING.md)


