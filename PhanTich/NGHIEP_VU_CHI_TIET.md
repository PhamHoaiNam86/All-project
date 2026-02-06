# TÀI LIỆU NGHIỆP VỤ CHI TIẾT - HỆ THỐNG BÁO CÁO BẢO TRÌ THANG MÁY

## 📋 MỤC ĐÍCH

Tài liệu mô tả các nghiệp vụ và quy tắc xử lý chính cần triển khai trong hệ thống.

---

## 1. NGHIỆP VỤ TỔNG QUAN BẢO TRÌ

### 1.1. Tính toán Tỉ lệ Phân loại
- Tính tỉ lệ % cho mỗi loại thang (dự án, gia đình, thuỷ lực, cáp kéo) theo trạng thái (bảo hành, bảo trì, ngừng bảo trì)
- Công thức: `Tỉ lệ = (Số lượng phân loại X / Tổng số thang) × 100%`

### 1.2. Tính Tuổi thọ Thang máy
- Tính dựa trên ngày lắp đặt
- Phân nhóm: < 3 năm, 3-5 năm, > 5 năm, > 10 năm

### 1.3. Thống kê theo Gói dịch vụ
- Phân loại theo GS1, GS2, GS3
- Tính số lượng và tỉ lệ % cho mỗi gói

### 1.4. Thống kê theo Đội phụ trách
- Tính số thang/người, số lượt BT/người
- Công thức: `Tỉ lệ/người = (Số lượng / Số thành viên đội)`

### 1.5. Lịch sử Mất hợp đồng 5 năm
- Lưu trữ từ năm 2020-2025
- Phân loại: Thang GĐ, Thang DA

---

## 2. NGHIỆP VỤ BÁO CÁO CHẤT LƯỢNG BẢO TRÌ

### 2.1. Tính tỷ lệ Lỗi

**Công thức 1:** `Tỷ lệ = (Số thang có lỗi / Tổng số thang đang bảo trì) × 100%`

**Công thức 2:** `Tỷ lệ = (Số lỗi / Tổng số lượt bảo trì) × 100%`

**Công thức 3:** `Tỷ lệ = (Số lỗi loại X / Tổng số lỗi) × 100%`

### 2.2. Xác định Lỗi lặp
- Thang có > 2 lỗi trong cùng 1 tháng = lỗi lặp
- Hoặc cùng 1 lỗi xảy ra nhiều lần

### 2.3. Tính thời gian Xử lý
- Thời gian = resolved_date - reported_date
- Đơn vị: Giờ hoặc Ngày

### 2.4. So sánh theo Tháng
- So sánh tháng hiện tại, tháng trước, 2 tháng trước
- Tính tỷ lệ lỗi riêng cho từng tháng

### 2.5. Phân loại Lỗi theo Nguyên nhân
- 4 nhóm: Thủy lực, Cáp kéo, Gia đình, Dự án
- Tính tỷ lệ % cho mỗi nhóm theo đội

### 2.6. Đánh giá Chất lượng Đội
- **Điểm nóng:** Tỷ lệ lỗi cao, có lỗi lặp, chưa xử lý triệt để
- **Điểm mạnh:** Tỷ lệ lỗi thấp, không có lỗi lặp
- **Ổn định:** Tỷ lệ lỗi trung bình
- **Cần đào tạo:** Tỷ lệ lỗi cao mặc dù tải nhẹ

### 2.7. Mức ưu tiên
- **P1:** Lỗi an toàn (thang nhốt người, mất điện, lỗi phanh)
- **P2:** Lỗi ảnh hưởng sử dụng (không hoạt động), lỗi lặp
- **P3:** Lỗi không ảnh hưởng sử dụng (tiếng kêu, rung lắc)
- **P4:** Lỗi nhỏ (vệ sinh, tra dầu mỡ)

### 2.8. Quản lý Nhật ký Lỗi
- Ghi nhận: năm, tháng, tuần, ngày, mô tả, mã lỗi
- Phân tích nguyên nhân, quá trình khắc phục
- Đánh giá chuyên gia (Đúng/Sai, năng lực KTV, khuyến cáo)

---

## 3. NGHIỆP VỤ BÁO CÁO KINH DOANH BẢO TRÌ

### 3.1. Xác định Trạng thái Hợp đồng
- **Sắp đến hạn:** <= 120 ngày trước khi hết hạn
- **Đến hạn:** <= 90 ngày trước khi hết hạn
- **Quá hạn:** 1-30 ngày sau khi hết hạn
- **Hiệu lực:** Trong khoảng thời gian hợp đồng
- **Ngừng:** Khách hàng đã ngừng dịch vụ

### 3.2. Tính Tỷ lệ Ký được
- Công thức: `Tỷ lệ = (Số thang đã ký / Số thang đến hạn) × 100%`
- Chỉ tính hợp đồng đến hạn trong tháng báo cáo

### 3.3. Phân loại Tình trạng Ký
- **Đã ký:** có signed_date
- **Chưa ký:** chưa có signed_date, có ghi chú lý do
- **Không ký:** khách từ chối hoặc ký với đơn vị khác
- **Đã tặng:** is_gifted = true

### 3.4. Tính Doanh số
- Doanh số = tổng contract_value của hợp đồng đã ký trong kỳ
- Phân loại theo Gia đình/Dự án

### 3.5. Nguồn Ký Hợp đồng
- Đến hạn, Sắp đến hạn, Quá hạn, Trước hạn, Ngừng

---

## 4. NGHIỆP VỤ BÁO CÁO HOẠT ĐỘNG KHÁC

### 4.1. Quản lý Mã định danh
- Tình trạng: Đã dán, Chưa dán, Không dán, Kế hoạch dán
- Tính tỷ lệ: `Tỷ lệ = (Số đã dán / Tổng đã in) × 100%`

### 4.2. Quản lý Tem dán Cảnh báo
- Chỉ tính thang dự án
- Tính tỷ lệ dán tem

### 4.3. Quản lý Lịch sử Bảo trì theo Tháng (2015-2025)
- Ghi nhận từng tháng: PL (phụ lục), KPL (không phụ lục), NGƯNG BẢO TRÌ
- Tính số lần BT:
  - Cần làm = dựa trên tần suất (01 tháng/lần = 12 lần/năm, 02 tháng/lần = 6 lần/năm, 03 tháng/lần = 4 lần/năm)
  - Thực tế = đếm số tháng có dữ liệu
  - Còn phải làm = Cần làm - Thực tế

**Xử lý đặc biệt:**
- COVID-19 (2021): TP.HCM (Tháng 5-9), Hà Nội (Tháng 7-8) → không BT được
- Miền Nam trước 2020: Không có dữ liệu → hiển thị "Không có dữ liệu"

### 4.4. Quản lý Trạng thái Thang máy
- Bảo hành, Bàn giao tạm thời, Bảo trì, Chưa bàn giao, KH hủy HĐ, Ngừng bảo trì

---

## 5. NGHIỆP VỤ BÁO CÁO KINH DOANH LINH KIỆN

### 5.1. Tính Tỷ lệ Chốt Đơn hàng
- Công thức: `Tỷ lệ = (Số đơn đã chốt / Số đơn cần chốt) × 100%`
- Đánh giá: Tốt (>=60%), Trung bình (40-60%), Chưa tốt (<40%)

### 5.2. Phân tích Nguồn phát sinh
- Từ bảo trì, Từ đánh giá khảo sát
- Tính tỷ lệ doanh thu theo nguồn

### 5.3. Quản lý Trạng thái Đơn hàng
- **KH đồng ý (xanh):** Đã thay, Đang chờ hàng, Kế hoạch thay
- **Đang xem xét (vàng):** Đang trình duyệt, Chờ CĐT duyệt, Chờ báo giá NSX
- **Từ chối (đỏ):** Khách từ chối
- **Chưa có báo giá (cam):** Chưa có báo giá

### 5.4. Thời gian Gửi Báo giá
- Mục tiêu: ≤ 6 giờ
- Cảnh báo nếu > 6 giờ

### 5.5. Quản lý Tồn kho
- 10 linh kiện bán chạy nhất
- Cảnh báo khi tồn kho < tồn kho tối thiểu

---

## 6. QUY TRÌNH NGHIỆP VỤ CHÍNH

### 6.1. Quy trình Tái ký Hợp đồng
1. Chuẩn bị (5-6 tháng trước): Tư vấn, chào giá
2. Xin ngân sách (3 tháng trước): Tháng 9 (kỳ 1), Tháng 12 (kỳ 2)
3. Theo dõi: Cảnh báo sắp đến hạn (120 ngày), đến hạn (90 ngày)
4. Xử lý quá hạn: Sau 1-30 ngày hết hạn

### 6.2. Quy trình Xử lý Lỗi
1. Tiếp nhận báo lỗi → Xác định mức ưu tiên (P1-P4)
2. Khảo sát → Phân tích nguyên nhân
3. Khắc phục → Ghi nhận thời gian xử lý
4. Đánh giá → Đề xuất biện pháp triệt để
5. Chuyên gia đánh giá (nếu cần)

### 6.3. Quy trình Bán Linh kiện
1. Phát hiện nhu cầu (từ BT định kỳ hoặc khảo sát)
2. Lập báo cáo kỹ thuật (có hình ảnh, đánh giá rủi ro)
3. Lập báo giá → Gửi khách trong vòng 6 giờ
4. Theo dõi phản hồi
5. Xử lý đơn hàng (đồng ý/từ chối/xem xét)
6. Thay thế và hoàn tất

---

## 7. QUY TẮC VALIDATION VÀ BUSINESS RULES

### 7.1. Validation Dữ liệu
- Thang máy: Mã unique, ngày hợp lệ
- Hợp đồng: Ngày hợp lệ, giá trị > 0 (trừ tặng), 1 thang = 1 HĐ hiệu lực
- Lỗi: Ngày xử lý >= ngày báo, có người sửa, có đội phụ trách

### 7.2. Business Rules Tự động
- Tự động cập nhật trạng thái hợp đồng (job hàng ngày)
- Tự động tính tuổi thọ dựa trên ngày lắp đặt
- Tự động đánh dấu lỗi lặp (> 2 lỗi/tháng)
- Tự động cảnh báo thời gian gửi báo giá > 6 giờ
- Tự động cảnh báo tồn kho < tồn kho tối thiểu
- Tự động tính số lần BT (cần làm, thực tế, còn phải làm)

---

## 8. XỬ LÝ TRƯỜNG HỢP ĐẶC BIỆT

### 8.1. Dữ liệu Thiếu
- Miền Nam trước 2020: Hiển thị "Không có dữ liệu", không tính vào thống kê
- COVID-19 (2021): Đánh dấu "Tạm hoãn dịch covid 19", không tính vào số lần BT

### 8.2. Hợp đồng Tặng
- is_gifted = true, contract_value có thể = 0 hoặc "-"
- signing_status = "Đã tặng"

---

## 9. CÔNG THỨC TÍNH TOÁN

### 9.1. Tỉ lệ %
```
Tỉ lệ = (Giá trị / Tổng giá trị) × 100%
```
- Tổng tỉ lệ = 100% (sai số ±0.1%)
- Chia cho 0 → "N/A"

### 9.2. Tuổi thọ
```
Tuổi thọ = Ngày hiện tại - Ngày lắp đặt
```
- < 3 năm: < 1095 ngày
- 3-5 năm: 1095-1825 ngày
- > 5 năm: 1825-3650 ngày
- > 10 năm: >= 3650 ngày

### 9.3. Số lần BT Cần làm
- 01 tháng/lần: 12 lần/năm
- 02 tháng/lần: 6 lần/năm
- 03 tháng/lần: 4 lần/năm

### 9.4. Doanh số
```
Doanh số = Tổng (contract_value) của hợp đồng đã ký trong kỳ
```

---

## 10. CẢNH BÁO VÀ THÔNG BÁO

### 10.1. Hợp đồng
- Sắp đến hạn (120 ngày): Màu vàng
- Đến hạn (90 ngày): Màu cam
- Quá hạn: Màu đỏ

### 10.2. Lỗi
- P1: Màu đỏ, cảnh báo ngay
- Lỗi lặp: Màu cam
- Chưa xử lý triệt để: Màu vàng

### 10.3. Linh kiện
- Tồn kho thấp: Màu đỏ (< 50% tồn kho tối thiểu) hoặc vàng
- Báo giá chậm (> 6 giờ): Màu đỏ

---

## 11. NGUYÊN TẮC HIỂN THỊ

- Tỉ lệ %: 1 chữ số thập phân
- Giá trị tiền: Làm tròn đến hàng nghìn
- Null/Trống: Hiển thị "-" hoặc "N/A"
- Chia cho 0: Hiển thị "N/A"

---

## 12. PHÂN QUYỀN

- **Admin:** Toàn quyền
- **Quản lý:** Xem tất cả, sửa (trừ lịch sử), không xóa
- **Kỹ thuật viên:** Xem/sửa dữ liệu đội mình, không xóa
- **Kinh doanh:** Xem/sửa hợp đồng, đơn hàng linh kiện
- **Xem chỉ:** Chỉ xem báo cáo

---

## 📝 LƯU Ý QUAN TRỌNG

1. Test kỹ tất cả công thức với dữ liệu thực tế
2. Xác nhận quy tắc nghiệp vụ với khách hàng
3. Xử lý edge cases (null, chia cho 0)
4. Đảm bảo tính nhất quán giữa các báo cáo
5. Xử lý hiệu năng với dữ liệu lớn (132 tháng)
