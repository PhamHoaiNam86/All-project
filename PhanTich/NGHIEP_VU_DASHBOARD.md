# NGHIỆP VỤ DASHBOARD - TÀI KHOẢN DOANH NGHIỆP

## 📊 TỔNG QUAN

Dashboard thống kê tổng quát cho tài khoản Doanh nghiệp với khả năng tạo báo cáo động theo nhiều tiêu chí lọc.

**Hiển thị:** Thống kê các chỉ tiêu theo tháng hiện hành và năm hiện hành

**Trường thời gian:** Ngày đưa vào hoạt động

---

## 🎯 4 NHÓM THỐNG KÊ CHÍNH

1. **Thống kê Thang máy**
2. **Thống kê Dịch vụ**
3. **Thống kê Linh kiện**
4. **Thống kê Nhân sự** (2 Section)

---

## 🔧 LOGIC TẠO BÁO CÁO - 3 BƯỚC

### Bước 1: Chọn tiêu chí thống kê
- Chọn các tiêu chí lọc từ danh sách
- Có thể chọn nhiều giá trị cho mỗi tiêu chí
- **Quy tắc:** Nếu chọn tiêu chí nhưng không chọn chỉ tiêu con cụ thể → Thống kê toàn bộ dữ liệu của chỉ tiêu con và liệt kê tất cả chỉ số

### Bước 2: Tạo báo cáo thống kê
- Bấm nút **"Tạo báo cáo"**
- Hệ thống tự động:
  - Tạo báo cáo theo tiêu chí đã chọn
  - Vẽ biểu đồ (nếu có dữ liệu)
  - Hiển thị kết quả
- Sau khi tạo xong, xuất hiện tùy chọn **"Xuất báo cáo"**

### Bước 3: Xuất báo cáo
- Định dạng: **PDF / Excel / In**

---

## 📋 BỘ TIÊU CHÍ LỌC

### Tiêu chí chung (áp dụng cho Thang máy, Dịch vụ, Linh kiện)

| Tiêu chí | Bắt buộc | Giá trị mẫu |
|----------|----------|-------------|
| **Nhóm linh kiện** | ✅ TRUE* | Cửa, Động cơ, Điều khiển, Thiết bị an toàn, Khung |
| **Linh kiện** | ✅ TRUE* | Kiếm cửa, Điều khiển cửa, Su cửa, ... |
| **Gói dịch vụ** | ✅ TRUE | Gói 1, Gói 2, Gói 3, ... |
| **Cấp độ** | ✅ TRUE | Thang gia đình, Thang dự án |
| **Công nghệ thang** | ❌ FALSE | Cáp kéo, Thủy lực, Trục vít, ... |
| **Loại thang** | ❌ FALSE | Thang máy, Thang cuốn, Loại khác |
| **Địa điểm** | ❌ FALSE | Hà Nội, Hưng Yên, Hải Phòng, Bắc Ninh, ... |

*Bắt buộc khi thống kê Linh kiện

### Thống kê Nhân sự - Section 1: Nhân khẩu học

| Tiêu chí | Bắt buộc | Giá trị mẫu |
|----------|----------|-------------|
| **Đội kỹ thuật** | ❌ FALSE | Đội 1, Đội 2, Đội 3, ... (Checkbox) |
| **Kỹ thuật viên** | ✅ TRUE | Đỗ Viết Phạ, Nguyễn Chiến, Nguyễn Anh Dũng, ... |
| **Cấp độ** | ✅ TRUE | Kỹ thuật viên, Chuyên gia, Học việc, Kinh doanh |
| **Trình độ** | ❌ FALSE | Đại học, Cao đẳng, Trung cấp, ... |
| **Chuẩn hóa đào tạo** | ✅ TRUE | Đã chuẩn hóa, Chưa chuẩn hóa |
| **Khu vực hoạt động** | ❌ FALSE | Hà Nội, Hưng Yên, Hải Phòng, Bắc Ninh, ... |

**Lưu ý:** Section 1 không cần thời gian (thống kê tổng quát)

### Thống kê Nhân sự - Section 2: Hiệu suất

| Tiêu chí | Bắt buộc | Mô tả |
|----------|----------|-------|
| **Hiệu suất** | ✅ TRUE | 8 chỉ tiêu (xem bên dưới) |
| **Thời gian** | ✅ TRUE | Bắt buộc, có thể thêm nhiều mốc so sánh |
| **Hiển thị bản ghi chi tiết** | ✅ TRUE | TRUE/FALSE |

**8 chỉ tiêu Hiệu suất:**
1. Số hợp đồng thực hiện
2. Số lỗi phát sinh
3. Tỉ lệ xử lý thành công
4. Thời gian xử lý trung bình
5. Tỉ lệ lỗi lặp
6. Tỉ lệ khách hàng hài lòng
7. Số HĐ đã bán
8. Tỉ lệ bán dịch vụ

**Lưu ý:** Section 2 kết hợp với số Dịch vụ thực hiện và Bán hợp đồng Dịch vụ

---

## ⏰ QUY TẮC THỜI GIAN

### Thời gian mặc định
- **Bắt buộc:** Toàn khung thời gian
- **Trường thời gian:** Ngày đưa vào hoạt động

### Thêm mốc so sánh
- Có thể thêm số lượng mốc thời gian tùy ý
- Ví dụ:
  - Mốc 1: 01/01/2021 - 31/12/2021
  - Mốc 2: 01/01/2022 - 31/12/2022
  - Mốc 3: 01/01/2023 - 31/12/2023
  - ...

### Cố định mốc thời gian
- **FALSE (Mặc định):** So sánh tuần tự - Mốc sau so với mốc liền trước
- **TRUE:** Cố định mốc - Tất cả mốc sau so với mốc đầu tiên

### Khi so sánh thời gian
- Thêm 2 cột:
  - **Số lượng (tăng/giảm)**
  - **Tỉ lệ %**

---

## 🔍 QUY TẮC ĐẶC BIỆT

### Linh kiện
- **Định nghĩa:** Linh kiện đã được kê khai và sử dụng cho 1 dịch vụ tại 1 công trình
- **Nhóm linh kiện:** BẮT BUỘC, có thể chọn nhiều nhóm
- **Nếu không chọn linh kiện cụ thể:** Thống kê toàn bộ nhóm
- **Chỉ số thống kê:**
  - Số lượng linh kiện đã sử dụng
  - Doanh thu (nếu linh kiện có nhập giá)

### Tỉ lệ lỗi
- **Công thức:** Tỉ lệ lỗi = Số lỗi / Số thang xuất hiện lỗi
- Áp dụng khi thống kê theo tiêu chí "Loại lỗi"

### Hiển thị bản ghi chi tiết
- Khi chọn = TRUE:
  - Kèm theo chỉ số tổng quát
  - Có Section liệt kê danh sách bản ghi tương ứng
  - Hiển thị đầy đủ thông tin các bản ghi thỏa mãn điều kiện

---

## 🎨 CẤU TRÚC GIAO DIỆN

### Thống kê Nhân sự
Có thể chia thành:
- **2 Section** trên cùng 1 trang
- **2 Trang** chức năng riêng biệt

**Section 1 / Trang 1:** Thống kê nhân khẩu học Nhân viên (không cần thời gian)

**Section 2 / Trang 2:** Thống kê Hiệu suất hoạt động (theo thời gian)

---

## 🔘 CÁC NÚT CHỨC NĂNG

1. **"Tạo báo cáo"** - Tạo báo cáo và vẽ biểu đồ
2. **"Vẽ biểu đồ"** - Hiển thị biểu đồ trực quan
3. **"Xuất báo cáo"** - Xuất PDF / Excel / In

---

## 📝 GHI CHÚ QUAN TRỌNG

1. **Quản trị viên** có thể tùy chọn thêm/bớt chỉ tiêu thống kê
2. **Thời gian** là bắt buộc cho Section 2 (Hiệu suất), không cần cho Section 1 (Nhân khẩu học)
3. **Khi không chọn chỉ tiêu con cụ thể:** Hệ thống tự động thống kê và liệt kê toàn bộ chỉ số của các chỉ tiêu con
4. **Linh kiện:** Nhóm linh kiện là bắt buộc, có thể chọn nhiều nhóm cùng lúc
5. **Đội kỹ thuật:** Có thể dùng Checkbox để chọn nhiều đội cùng lúc

---

## 🎯 CÁC CHỈ TIÊU THỐNG KÊ

### Thống kê Thang máy
- Tổng số
- Thang gia đình (❌ cần trường dữ liệu mới)
- Thang Dự án (❌ cần trường dữ liệu mới)
- Đã định danh
- Có dịch vụ (❌ cần trường dữ liệu mới)
- Dừng dịch vụ (❌ cần trường dữ liệu mới)

### Thống kê Dịch vụ
- Tổng số
- Dịch vụ theo loại: Bảo trì, Sửa chữa, Cứu hộ
- Dịch vụ theo gói: GS 1, GS 2, GS 3, ... (❌ cần trường dữ liệu mới)

### Thống kê Linh kiện
- Tổng số
- Linh kiện đã sử dụng theo nhóm: Cửa, Động cơ, Điều khiển, Thiết bị an toàn, Khung

### Thống kê Nhân sự
- **Section 1:** Tổng số theo các tiêu chí nhân khẩu học
- **Section 2:** 8 chỉ tiêu hiệu suất (xem mục trên)

---

## ⚠️ YÊU CẦU KỸ THUẬT

### Module cần có
- **Module "Bán Dịch vụ":** Cần có module giao việc cho Kinh doanh, Đội KTV, KTV để có thống kê "Bán dịch vụ"

### Trường dữ liệu cần bổ sung
- Thang gia đình / Thang Dự án
- Có dịch vụ / Dừng dịch vụ
- Dịch vụ theo gói (GS 1, GS 2, GS 3, ...)
- Kỹ thuật viên Đạt chuẩn / Chưa đạt chuẩn

---

**Tài liệu này tóm tắt đầy đủ nghiệp vụ Dashboard cho tài khoản Doanh nghiệp**


