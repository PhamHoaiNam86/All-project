# 🎥 HƯỚNG DẪN TEST EIS THỰC TẾ

## 📋 CHUẨN BỊ

### Yêu Cầu:
- ✅ App đã được cài đặt trên device thật (không phải emulator)
- ✅ Device có camera sau (back camera)
- ✅ Có không gian để di chuyển khi quay video

---

## 🎯 TEST 1: SO SÁNH VIDEO VỚI EIS BẬT vs TẮT

### **Bước 1: Quay Video Với EIS TẮT**

1. **Mở app Camera EIS**
2. **Kiểm tra EIS Switch** ở góc trên bên phải:
   - Phải hiển thị: **"EIS: TẮT"** (màu xám)
   - Nếu đang BẬT → Tắt đi

3. **Chuẩn bị quay:**
   - Đứng yên tại chỗ
   - Hướng camera về một cảnh tĩnh (ví dụ: tường, cửa sổ, đồ vật)

4. **Bắt đầu quay:**
   - Click nút **"Quay Video"**
   - Đợi 1-2 giây để camera ổn định

5. **Di chuyển device trong khi quay:**
   - **Đi bộ chậm** (5-10 bước) trong khi giữ camera
   - Hoặc **xoay tay** từ trái sang phải (như quét cảnh)
   - Hoặc **di chuyển lên xuống** nhẹ nhàng
   - **Quay trong 10-15 giây**

6. **Dừng quay:**
   - Click nút **"Dừng Quay"**
   - Xem message: "✅ Video đã lưu với EIS TẮT"
   - Ghi nhớ tên file hoặc vị trí lưu video này

---

### **Bước 2: Quay Video Với EIS BẬT**

1. **Bật EIS:**
   - Click **EIS Switch** ở góc trên bên phải
   - Phải hiển thị: **"EIS: BẬT"** (màu xanh)
   - Debug info phải hiển thị: "🎥 EIS: ON"

2. **Chuẩn bị quay:**
   - Đứng ở **CÙNG VỊ TRÍ** như lúc quay video trước
   - Hướng camera về **CÙNG CẢNH** như lúc quay video trước

3. **Bắt đầu quay:**
   - Click nút **"Quay Video"**
   - Đợi 1-2 giây để camera ổn định

4. **Di chuyển device GIỐNG HỆT như lúc quay video trước:**
   - **Đi bộ chậm** cùng số bước, cùng tốc độ
   - Hoặc **xoay tay** cùng cách như trước
   - **Quay trong 10-15 giây** (cùng thời gian)

5. **Dừng quay:**
   - Click nút **"Dừng Quay"**
   - Xem message: "✅ Video đã lưu với EIS BẬT"
   - Ghi nhớ tên file hoặc vị trí lưu video này

---

### **Bước 3: So Sánh 2 Video**

1. **Mở Gallery app** trên device
2. **Tìm 2 video vừa quay:**
   - Video 1: `VID_EIS_OFF_...` (EIS TẮT)
   - Video 2: `VID_EIS_ON_...` (EIS BẬT)

3. **Phát từng video và so sánh:**

   **Video với EIS TẮT:**
   - ❓ Có bị **rung/lắc** nhiều không?
   - ❓ Cảnh có bị **nhảy** khi di chuyển không?
   - ❓ Có cảm giác **không mượt** không?

   **Video với EIS BẬT:**
   - ❓ Có **mượt hơn** video EIS TẮT không?
   - ❓ Có **ít rung** hơn không?
   - ❓ Cảnh có **ổn định** hơn không?

4. **Kết luận:**
   - ✅ **Nếu video EIS BẬT mượt hơn** → EIS hoạt động tốt!
   - ⚠️ **Nếu 2 video giống nhau** → Device có thể không hỗ trợ EIS hardware
   - ❌ **Nếu video EIS BẬT tệ hơn** → Có thể có bug, cần kiểm tra code

---

## 🎯 TEST 2: TEST EIS VỚI CÁC CHUYỂN ĐỘNG KHÁC NHAU

### **Test 2.1: Đi Bộ**
- Quay video trong khi **đi bộ bình thường**
- So sánh EIS BẬT vs TẮT

### **Test 2.2: Xoay Device**
- Quay video trong khi **xoay device** từ trái sang phải
- So sánh EIS BẬT vs TẮT

### **Test 2.3: Di Chuyển Lên Xuống**
- Quay video trong khi **di chuyển device lên xuống** nhẹ nhàng
- So sánh EIS BẬT vs TẮT

### **Test 2.4: Zoom In/Out**
- Quay video trong khi **zoom in/out** bằng tay
- So sánh EIS BẬT vs TẮT

---

## 🔍 TEST 3: KIỂM TRA QUA LOGCAT

### **Bước 1: Mở Logcat**
1. Mở **Android Studio**
2. **View > Tool Windows > Logcat**
3. **Filter**: `CameraFragment` hoặc `MediaFileManager`

### **Bước 2: Quay Video Với EIS BẬT**
1. Bật EIS switch
2. Quay video
3. Xem Logcat

### **Bước 3: Kiểm Tra Logs**

**Logs tốt (EIS được áp dụng):**
```
✅ "Camera ready • EIS ON (if supported)"
✅ "Video recording started"
✅ "Video saved: [URI]"
```

**Logs cảnh báo (EIS không được hỗ trợ):**
```
⚠️ "EIS option not applied (unsupported?)"
```
→ Device không hỗ trợ EIS hardware (bình thường)

**Logs lỗi:**
```
❌ "Video recording error: ..."
❌ "Failed to stop video recording"
```
→ Có lỗi, cần kiểm tra

---

## 📊 BẢNG ĐÁNH GIÁ KẾT QUẢ

| Tiêu Chí | EIS TẮT | EIS BẬT | Kết Luận |
|----------|---------|---------|----------|
| **Độ mượt** | ⭐⭐⭐ | ⭐⭐⭐⭐⭐ | EIS hoạt động tốt |
| **Độ rung** | ⭐⭐⭐ | ⭐⭐⭐⭐⭐ | EIS giảm rung tốt |
| **Ổn định** | ⭐⭐⭐ | ⭐⭐⭐⭐⭐ | EIS ổn định tốt |

**Nếu điểm số EIS BẬT cao hơn EIS TẮT → EIS hoạt động tốt! ✅**

---

## ✅ KẾT LUẬN

### **EIS Hoạt Động Tốt Khi:**
- ✅ Video với EIS BẬT **mượt hơn** video EIS TẮT
- ✅ Video với EIS BẬT **ít rung** hơn
- ✅ Cảnh trong video **ổn định** hơn
- ✅ Không có lỗi trong Logcat

### **EIS Không Hoạt Động Khi:**
- ⚠️ 2 video **giống hệt nhau** (không có sự khác biệt)
- ⚠️ Logcat hiển thị: "EIS option not applied (unsupported?)"
- ⚠️ Device không hỗ trợ EIS hardware

### **Cần Sửa Khi:**
- ❌ Video với EIS BẬT **tệ hơn** video EIS TẮT
- ❌ Có lỗi khi quay video
- ❌ App crash khi bật/tắt EIS

---

## 💡 TIPS

1. **Test trên device thật** (không phải emulator) để có kết quả chính xác nhất
2. **Test trong điều kiện ánh sáng tốt** để dễ so sánh
3. **Quay cùng cảnh, cùng cách di chuyển** để so sánh công bằng
4. **Test nhiều lần** để đảm bảo kết quả nhất quán
5. **Flagship devices** (Pixel, Samsung S series) thường hỗ trợ EIS tốt hơn

---

**📖 Sau khi test xong, ghi lại kết quả và cho tôi biết để đánh giá!**


