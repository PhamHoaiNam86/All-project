# DANH MỤC CHỨC NĂNG TÀI KHOẢN DOANH NGHIỆP

## 📋 DANH MỤC

### 1. Thống kê tổng quát - Dashboard

**Hiển thị thống kê Dashboard các chỉ tiêu theo tháng hiện hành và năm hiện hành**

#### 🔧 Tính năng Tạo Báo cáo Thống kê

**Bộ chỉ tiêu:** Quản trị viên có thể tùy chọn thêm/bớt chỉ tiêu thống kê

**Bảng tiêu chí lọc (Chung):**

| Tiêu chí | Bắt buộc | Mô tả | Giá trị mẫu |
|----------|----------|-------|-------------|
| **Nhóm linh kiện** | ✅ TRUE | Nhóm linh kiện (Bắt buộc khi thống kê linh kiện) | - Cửa<br>- Động cơ<br>- Điều khiển<br>- Thiết bị an toàn<br>- Khung<br>- ... |
| **Linh kiện** | ✅ TRUE | Linh kiện cụ thể | - Kiếm cửa<br>- Điều khiển cửa<br>- Su cửa<br>- ... |
| **Gói dịch vụ** | ✅ TRUE | Gói dịch vụ áp dụng | - Gói 1<br>- Gói 2<br>- Gói 3<br>- ... |
| **Công nghệ thang** | ❌ FALSE | Công nghệ vận hành | - Cáp kéo<br>- Thủy lực<br>- Trục vít<br>- ... |
| **Loại thang** | ❌ FALSE | Phân loại thang máy | - Thang máy<br>- Thang cuốn<br>- Loại khác |
| **Cấp độ** | ✅ TRUE | Cấp độ thang máy | - Thang gia đình<br>- Thang dự án |
| **Địa điểm** | ❌ FALSE | Địa điểm thang máy | - Hà Nội<br>- Hưng Yên<br>- Hải Phòng<br>- Bắc Ninh<br>- ... |

**Bảng tiêu chí lọc - Thống kê Nhân sự:**

**Section 1: Thống kê nhân khẩu học Nhân viên**

| Tiêu chí | Bắt buộc | Mô tả | Giá trị mẫu |
|----------|----------|-------|-------------|
| **Đội kỹ thuật** | ❌ FALSE | Đội kỹ thuật (Có thể dùng Checkbox) | - Đội 1<br>- Đội 2<br>- Đội 3<br>- ... |
| **Kỹ thuật viên** | ✅ TRUE | Kỹ thuật viên cụ thể | - Đỗ Viết Phạ<br>- Nguyễn Chiến<br>- Nguyễn Anh Dũng<br>- ... |
| **Cấp độ** | ✅ TRUE | Cấp độ nhân viên | - Kỹ thuật viên<br>- Chuyên gia<br>- Học việc<br>- Kinh doanh (?)<br>- ... |
| **Trình độ** | ❌ FALSE | Trình độ học vấn | - Đại học<br>- Cao đẳng<br>- Trung cấp<br>- ... |
| **Chuẩn hóa đào tạo** | ✅ TRUE | Trạng thái chuẩn hóa đào tạo | - Đã chuẩn hóa<br>- Chưa chuẩn hóa |
| **Khu vực hoạt động** | ❌ FALSE | Khu vực hoạt động | - Hà Nội<br>- Hưng Yên<br>- Hải Phòng<br>- Bắc Ninh<br>- ... |

**Section 2: Thống kê Hiệu suất hoạt động**

| Tiêu chí | Bắt buộc | Mô tả | Giá trị mẫu |
|----------|----------|-------|-------------|
| **Hiệu suất** | ✅ TRUE | Chỉ tiêu hiệu suất | Xem chi tiết bên dưới |
| **Thời gian** | ✅ TRUE | Khoảng thời gian thống kê | Từ: 01/01/2021<br>Đến: 31/12/2021<br>+ Thêm mốc so sánh |
| **Hiển thị bản ghi chi tiết** | ✅ TRUE | Hiển thị danh sách bản ghi | TRUE/FALSE |

**Các chỉ tiêu Hiệu suất (Section 2):**

- Số hợp đồng thực hiện
- Số lỗi phát sinh
- Tỉ lệ xử lý thành công
- Thời gian xử lý trung bình
- Tỉ lệ lỗi lặp
- Tỉ lệ khách hàng hài lòng
- Số HĐ đã bán
- Tỉ lệ bán dịch vụ

**Lưu ý:** Có thể chia thành 2 section hoặc 2 trang chức năng:
- **Section 1 / Trang 1:** Thống kê nhân khẩu học Nhân viên
- **Section 2 / Trang 2:** Thống kê Hiệu suất hoạt động (theo thời gian, kết hợp với số Dịch vụ thực hiện và Bán hợp đồng Dịch vụ)

**Chi tiết giá trị mẫu (Chung):**

- **Nhóm linh kiện:** Cửa, Động cơ, Điều khiển, Thiết bị an toàn, Khung, ...
- **Linh kiện:** 
  - Nhóm Cửa: Kiếm cửa, Điều khiển cửa, Su cửa, ...
  - Nhóm Động cơ: ...
  - Nhóm Điều khiển: ...
  - Nhóm Thiết bị an toàn: ...
  - Nhóm Khung: ...
  - ... (tùy theo từng nhóm)
- **Gói dịch vụ:** Gói 1, Gói 2, Gói 3, ...
- **Công nghệ thang:** Cáp kéo, Thủy lực, Trục vít, ...
- **Loại thang:** Thang máy, Thang cuốn, Loại khác
- **Cấp độ (Thang máy):** Thang gia đình, Thang dự án
- **Địa điểm:** Hà Nội, Hưng Yên, Hải Phòng, Bắc Ninh, ...

**Chi tiết giá trị mẫu - Thống kê Nhân sự:**

**Section 1 - Nhân khẩu học:**
- **Đội kỹ thuật:** Đội 1, Đội 2, Đội 3, ... (Có thể dùng Checkbox để chọn nhiều)
- **Kỹ thuật viên:** Đỗ Viết Phạ, Nguyễn Chiến, Nguyễn Anh Dũng, ...
- **Cấp độ (Nhân viên):** Kỹ thuật viên, Chuyên gia, Học việc, Kinh doanh (?), ...
- **Trình độ:** Đại học, Cao đẳng, Trung cấp, ...
- **Chuẩn hóa đào tạo:** Đã chuẩn hóa, Chưa chuẩn hóa
- **Khu vực hoạt động:** Hà Nội, Hưng Yên, Hải Phòng, Bắc Ninh, ...

**Section 2 - Hiệu suất:**
- **Thời gian:** ✅ TRUE
  - Mốc 1: 01/01/2021 - 31/12/2021
  - Mốc 2: 01/01/2022 - 31/12/2022
  - Mốc 3: 01/01/2023 - 31/12/2023
  - ... (có thể thêm nhiều mốc)
  - Tùy chọn: Cố định mốc thời gian (FALSE/TRUE)
- **Các chỉ tiêu Hiệu suất:**
  - Số hợp đồng thực hiện
  - Số lỗi phát sinh
  - Tỉ lệ xử lý thành công
  - Thời gian xử lý trung bình
  - Tỉ lệ lỗi lặp
  - Tỉ lệ khách hàng hài lòng
  - Số HĐ đã bán
  - Tỉ lệ bán dịch vụ

**Logic tạo báo cáo - 3 bước:**

1. **Bước 1: Chọn tiêu chí thống kê**
   - Chọn các tiêu chí lọc từ danh sách trên
   - Có thể chọn nhiều giá trị cho mỗi tiêu chí
   - **Quy tắc quan trọng:** 
     - Có tích chọn **Tiêu chí** nhưng **Không chọn chỉ tiêu con cụ thể** 
     - → Mặc định là thống kê theo tiêu chí đó và lấy **toàn bộ dữ liệu của chỉ tiêu con**
     - → **Liệt kê toàn bộ chỉ số của các tiêu chí con**
     - Ví dụ: 
       - Tích chọn "Loại thang" nhưng không chọn "Thang máy" hay "Thang cuốn" cụ thể 
       - → Thống kê tất cả các loại thang và hiển thị chỉ số cho từng loại (Thang máy, Thang cuốn, Loại khác)
       - Tích chọn "Cấp độ" (Nhân sự) nhưng không chọn cụ thể
       - → Thống kê tất cả các cấp độ (Kỹ thuật viên, Chuyên gia, Học việc, Kinh doanh) và hiển thị chỉ số cho từng cấp độ
   
   - **Quy tắc đặc biệt cho Linh kiện:**
     - **Nhóm linh kiện là BẮT BUỘC** khi thống kê linh kiện
     - Có thể chọn **nhiều nhóm linh kiện cùng lúc**
     - Nếu **không chọn linh kiện cụ thể** → Thống kê cho **toàn bộ nhóm đó**
     - **Linh kiện** ở đây là các linh kiện đã được **kê khai và sử dụng** cho 1 dịch vụ tại 1 công trình nào đó
     - Thống kê bao gồm:
       - **Số lượng** linh kiện đã sử dụng
       - **Doanh thu** (nếu linh kiện có nhập giá)

2. **Bước 2: Tạo báo cáo thống kê**
   - Sau khi bấm nút **"Tạo báo cáo"**, hệ thống sẽ thực hiện:
     1. Tạo báo cáo theo các tiêu chí đã chọn
     2. **Vẽ biểu đồ** tự động (nếu có dữ liệu)
     3. Hiển thị kết quả thống kê trên màn hình
   - **Sau khi tạo báo cáo thành công**, xuất hiện tùy chọn **"Xuất báo cáo"**
   - Người dùng có thể:
     - Xem báo cáo trên màn hình
     - Xem biểu đồ trực quan
     - Chọn xuất báo cáo nếu cần

3. **Bước 3: Xuất báo cáo thống kê**
   - Sau khi tạo báo cáo, có tùy chọn **"Xuất báo cáo"**
   - Định dạng xuất: **PDF / Excel / In**

**Quy tắc thời gian:**

- **Thời gian mặc định:** Bắt buộc toàn khung thời gian
  - Lấy trường thời gian là **Ngày đưa vào hoạt động**

- **Thêm mốc so sánh:** Có thể thêm số lượng mốc thời gian tùy ý
  - Ví dụ:
    - Mốc 1: 01/01/2021 - 31/12/2021
    - Mốc 2: 01/01/2022 - 31/12/2022
    - Mốc 3: 01/01/2023 - 31/12/2024
    - ... (có thể thêm nhiều mốc)

- **Cố định mốc thời gian (FALSE/TRUE):**
  - **FALSE (Mặc định):** So sánh tuần tự - Mốc sau so với mốc liền trước
    - Ví dụ: Mốc 2 so với Mốc 1, Mốc 3 so với Mốc 2, ...
  - **TRUE:** Cố định mốc - Lấy mốc đầu tiên làm gốc, các mốc sau so với mốc gốc
    - Ví dụ: Mốc 2 so với Mốc 1, Mốc 3 so với Mốc 1, ...

- **Khi chọn so sánh về thời gian:** Cần có thêm 2 cột:
  - **Cột Số lượng (tăng/giảm):** Hiển thị số lượng tăng hoặc giảm cho từng tiêu chí đã chọn
  - **Cột Tỉ lệ:** Hiển thị tỉ lệ % tăng/giảm cho từng tiêu chí đã chọn

**Tính toán tỉ lệ lỗi:**

- **Công thức:** Tỉ lệ lỗi = Số lỗi / Số thang xuất hiện lỗi
- Áp dụng khi thống kê theo tiêu chí "Loại lỗi"

**Thống kê Linh kiện - Quy tắc đặc biệt:**

- **Định nghĩa:** Linh kiện ở đây là các linh kiện đã được **kê khai và sử dụng** cho 1 dịch vụ tại 1 công trình nào đó

- **Quy tắc chọn:**
  - **Nhóm linh kiện là BẮT BUỘC** khi thống kê linh kiện
  - Có thể chọn **nhiều nhóm linh kiện cùng lúc**
  - Nếu **không chọn linh kiện cụ thể** → Thống kê cho **toàn bộ nhóm đó**

- **Các chỉ số thống kê:**
  - **Số lượng:** Số lượng linh kiện đã sử dụng
  - **Doanh thu:** Doanh thu từ linh kiện (nếu linh kiện có nhập giá)

- **Ví dụ:**
  - Chọn nhóm "Cửa" nhưng không chọn linh kiện cụ thể
  - → Thống kê tất cả linh kiện trong nhóm Cửa (Kiếm cửa, Điều khiển cửa, Su cửa, ...)
  - → Hiển thị số lượng và doanh thu cho từng linh kiện trong nhóm

**Thống kê Nhân sự - 2 Section:**

- **Có thể chia thành 2 section hoặc 2 trang chức năng:**

  **Section 1 / Trang 1: Thống kê nhân khẩu học Nhân viên**
  - Thống kê theo các tiêu chí: Đội kỹ thuật, Kỹ thuật viên, Cấp độ, Trình độ, Chuẩn hóa đào tạo, Khu vực hoạt động
  - Không cần thời gian (thống kê tổng quát)
  - Có thể dùng Checkbox để chọn nhiều Đội kỹ thuật cùng lúc

  **Section 2 / Trang 2: Thống kê Hiệu suất hoạt động**
  - Thống kê theo thời gian (bắt buộc)
  - Kết hợp với số Dịch vụ thực hiện và Bán hợp đồng Dịch vụ
  - Các chỉ tiêu hiệu suất:
    - Số hợp đồng thực hiện
    - Số lỗi phát sinh
    - Tỉ lệ xử lý thành công
    - Thời gian xử lý trung bình
    - Tỉ lệ lỗi lặp
    - Tỉ lệ khách hàng hài lòng
    - Số HĐ đã bán
    - Tỉ lệ bán dịch vụ
  - Có tùy chọn "Hiển thị bản ghi chi tiết"

**Hiển thị bản ghi chi tiết:**

- Khi chọn **"Hiển thị bản ghi chi tiết" = TRUE:**
  - Kèm theo chỉ số tổng quát (số liệu thống kê)
  - Có **Section** để liệt kê danh sách bản ghi tương ứng
  - Hiển thị đầy đủ thông tin các bản ghi thỏa mãn điều kiện lọc đã chọn
  - Cho phép xem chi tiết từng bản ghi trong kết quả thống kê

**Ghi chú về module "Bán Dịch vụ":**

- ⚠️ **Để có thống kê "Bán dịch vụ" thì cần có module giao việc cho:**
  - Kinh doanh
  - Đội Kỹ thuật viên
  - Kỹ thuật viên
- Module này sẽ quản lý việc giao hợp đồng, theo dõi tiến độ và thu thập dữ liệu cho thống kê

**Các nút chức năng:**

- **"Tạo báo cáo"**: Tạo báo cáo thống kê theo các tiêu chí đã chọn và vẽ biểu đồ
- **"Vẽ biểu đồ"**: Hiển thị biểu đồ trực quan hóa dữ liệu thống kê
- **"Xuất báo cáo"**: Xuất báo cáo ra file PDF / Excel hoặc in trực tiếp

#### 1.1. Thống kê Thang máy
| Chỉ tiêu | Trạng thái | Ghi chú |
|----------|------------|---------|
| Tổng số | | |
| Thang gia đình | ❌ x | Cần có trường dữ liệu mới |
| Thang Dự án | ❌ x | Cần có trường dữ liệu mới |
| Đã định danh | | |
| Có dịch vụ | ❌ x | Cần có trường dữ liệu mới |
| Dừng dịch vụ | ❌ x | Cần có trường dữ liệu mới |

#### 1.2. Thống kê Dịch vụ
| Chỉ tiêu | Trạng thái | Ghi chú |
|----------|------------|---------|
| Tổng số | | |
| Dịch vụ (theo loại) | | |
| - Bảo trì | | |
| - Sửa chữa | | |
| - Cứu hộ | | |
| Dịch vụ (theo gói) | ❌ x | Cần có trường dữ liệu mới |
| - GS 1 | ❌ x | Cần có trường dữ liệu mới |
| - GS 2 | ❌ x | Cần có trường dữ liệu mới |
| - GS 3 | ❌ x | Cần có trường dữ liệu mới |
| - ... | ❌ x | Cần có trường dữ liệu mới |

#### 1.3. Thống kê Linh kiện
| Chỉ tiêu | Trạng thái | Ghi chú |
|----------|------------|---------|
| Tổng số | | |
| Linh kiện (đã sử dụng) | | |
| - Cửa | | |
| - Động cơ | | |
| - Điều khiển | | |
| - Thiết bị an toàn | | |
| - Khung | | |

#### 1.4. Thống kê Nhân sự

**Section 1: Thống kê nhân khẩu học Nhân viên**

| Chỉ tiêu | Trạng thái | Ghi chú |
|----------|------------|---------|
| Tổng số | | |
| Theo Đội kỹ thuật | | Có thể dùng Checkbox |
| Theo Kỹ thuật viên | | |
| Theo Cấp độ | | Kỹ thuật viên, Chuyên gia, Học việc, Kinh doanh (?) |
| Theo Trình độ | | Đại học, Cao đẳng, Trung cấp, ... |
| Theo Chuẩn hóa đào tạo | | Đã chuẩn hóa, Chưa chuẩn hóa |
| Theo Khu vực hoạt động | | Hà Nội, Hưng Yên, Hải Phòng, Bắc Ninh, ... |

**Section 2: Thống kê Hiệu suất hoạt động**

| Chỉ tiêu | Trạng thái | Ghi chú |
|----------|------------|---------|
| Số hợp đồng thực hiện | | |
| Số lỗi phát sinh | | |
| Tỉ lệ xử lý thành công | | |
| Thời gian xử lý trung bình | | |
| Tỉ lệ lỗi lặp | | |
| Tỉ lệ khách hàng hài lòng | | |
| Số HĐ đã bán | | |
| Tỉ lệ bán dịch vụ | | |
| Hiển thị bản ghi chi tiết | ✅ TRUE | Tùy chọn |

### 2. Quản lý thang máy
- Tạo hồ sơ thang máy
- Đăng ký định danh thang máy

### 3. Quản lý Dịch vụ
- Tạo dịch vụ
- Thực thi dịch vụ
- Cập nhật dịch vụ

### 4. Quản lý nhân sự (kết hợp phân quyền)
- Thêm tài khoản Kỹ thuật viên (KTV)
- Tạo đội nhóm
- Phân quyền
- Giao thang máy

### 5. Quản lý linh kiện
- Tạo linh kiện
- Cập nhật linh kiện

### 6. Kiểm duyệt thông tin
- Phê duyệt nghiệp vụ của Kỹ thuật viên (KTV)

### 7. Thông tin, hỗ trợ khách hàng
- Quản lý thông tin khách hàng
- Hỗ trợ khách hàng

---

## 🎨 QUY ƯỚC MÀU SẮC

| Màu | Ý nghĩa |
|-----|---------|
| 🔴 **Màu đỏ** | Chưa có tính năng |
| 🟠 **Màu cam** | Có nhưng chưa đủ |
| 🟢 **Màu xanh** | Đã có |
| ❌ **x** | Cần có trường dữ liệu mới |

### Lưu ý:
- **Màu của mục con kế thừa mục cha**
- **Hiển thị Thống kê Dashboard các chỉ tiêu theo tháng hiện hành và năm hiện hành**

---

## 📝 GHI CHÚ PHÂN TÍCH

### 1. Thống kê tổng quát - Dashboard
- [x] Đã xác định các chỉ số thống kê cụ thể (Thang máy, Dịch vụ, Linh kiện, Nhân sự)
- [x] Đã xác định bộ tiêu chí lọc cập nhật (Nhóm linh kiện, Linh kiện, Gói dịch vụ, Công nghệ thang, Loại thang, Cấp độ, Địa điểm)
- [x] Đã xác định bộ tiêu chí lọc cho Thống kê Nhân sự - Section 1 (Đội kỹ thuật, Kỹ thuật viên, Cấp độ, Trình độ, Chuẩn hóa đào tạo, Khu vực hoạt động)
- [x] Đã xác định bộ tiêu chí lọc cho Thống kê Nhân sự - Section 2 (Hiệu suất, Thời gian, Hiển thị bản ghi chi tiết)
- [x] Đã xác định logic tạo báo cáo 3 bước
- [x] Đã xác định quy tắc so sánh thời gian (tuần tự vs cố định mốc)
- [x] Đã xác định trường thời gian: "Ngày đưa vào hoạt động"
- [x] Đã xác định quy tắc liệt kê toàn bộ chỉ số của các tiêu chí con khi không chọn cụ thể
- [x] Đã xác định quy tắc đặc biệt cho Linh kiện (Nhóm linh kiện bắt buộc, có thể chọn nhiều nhóm, thống kê số lượng và doanh thu)
- [x] Đã xác định cấu trúc 2 section/trang cho Thống kê Nhân sự (Nhân khẩu học và Hiệu suất)
- [x] Đã xác định các chỉ tiêu Hiệu suất (8 chỉ tiêu: Số hợp đồng thực hiện, Số lỗi phát sinh, Tỉ lệ xử lý thành công, Thời gian xử lý tb, Tỉ lệ lỗi lặp, Tỉ lệ KH hài lòng, Số HĐ đã bán, Tỉ lệ bán dịch vụ)
- [ ] Cần xác định quyền truy cập dữ liệu
- [ ] Cần xây dựng API thống kê theo tháng hiện hành và năm hiện hành
- [ ] Cần xây dựng chức năng tạo báo cáo động với các tiêu chí lọc
- [ ] Cần xây dựng chức năng vẽ biểu đồ tự động
- [ ] Cần xây dựng chức năng xuất báo cáo (PDF/Excel/In)
- [ ] Cần xây dựng tính năng so sánh nhiều mốc thời gian
- [ ] Cần tính toán tỉ lệ lỗi (Số lỗi / Số thang xuất hiện lỗi)
- [ ] Cần xây dựng thống kê Linh kiện: Số lượng và Doanh thu (nếu có giá)
- [ ] Cần xây dựng logic kê khai linh kiện đã sử dụng cho dịch vụ tại công trình
- [ ] Cần xây dựng Section 1: Thống kê nhân khẩu học Nhân viên (không cần thời gian)
- [ ] Cần xây dựng Section 2: Thống kê Hiệu suất hoạt động (theo thời gian, kết hợp Dịch vụ thực hiện và Bán hợp đồng)
- [ ] Cần tính toán các chỉ tiêu Hiệu suất (8 chỉ tiêu)
- [ ] Cần bổ sung các trường dữ liệu mới cho các chỉ tiêu có dấu ❌ x
- [ ] Cần xây dựng tính năng hiển thị bản ghi chi tiết kèm theo thống kê (tùy chọn cho Section 2)

### 2. Quản lý thang máy
- [ ] Tạo hồ sơ thang máy: Cần form và validation
- [ ] Đăng ký định danh: Cần tích hợp với hệ thống Admin

### 3. Quản lý Dịch vụ
- [ ] Tạo dịch vụ: Form tạo, validation
- [ ] Thực thi dịch vụ: Workflow thực thi
- [ ] Cập nhật dịch vụ: Form cập nhật, lịch sử thay đổi

### 4. Quản lý nhân sự (kết hợp phân quyền)
- [ ] Thêm tài khoản KTV: Form tạo, gửi yêu cầu phê duyệt
- [ ] Tạo đội nhóm: Quản lý nhóm KTV
- [ ] Phân quyền: Hệ thống phân quyền cho KTV (tích hợp với module phân quyền)
- [ ] Giao thang: Phân công thang máy cho KTV/đội nhóm
- [ ] Cần tích hợp module Chứng chỉ đào tạo để phân loại KTV (Đạt chuẩn/Chưa đạt chuẩn)

### 5. Quản lý linh kiện
- [ ] Tạo linh kiện: Form tạo, danh mục linh kiện
- [ ] Cập nhật linh kiện: Form cập nhật, quản lý tồn kho

### 6. Kiểm duyệt thông tin
- [ ] Phê duyệt nghiệp vụ KTV: Workflow phê duyệt
- [ ] Quản lý các loại nghiệp vụ cần phê duyệt

### 7. Thông tin, hỗ trợ khách hàng
- [ ] Quản lý thông tin khách hàng: CRUD khách hàng
- [ ] Hỗ trợ khách hàng: Ticket, chat, lịch sử hỗ trợ

