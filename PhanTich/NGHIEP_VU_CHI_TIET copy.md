# TÀI LIỆU NGHIỆP VỤ CHI TIẾT - HỆ THỐNG BÁO CÁO BẢO TRÌ THANG MÁY

## 📋 MỤC ĐÍCH

Tài liệu này mô tả chi tiết các nghiệp vụ, quy tắc xử lý và logic nghiệp vụ cần được triển khai trong hệ thống, không bao gồm chi tiết kỹ thuật về database, API routes hay code implementation.

---

## 1. NGHIỆP VỤ TỔNG QUAN BẢO TRÌ

### 1.1. Tính toán Tỉ lệ Phân loại Thang máy

**Yêu cầu:**
- Tính tỉ lệ % cho mỗi phân loại thang máy (Thang dự án, Thang gia đình, Thang thuỷ lực, Thang cáp kéo)
- Tính theo từng trạng thái (Đang bảo hành, Đang bảo trì, Ngừng bảo trì)
- Công thức: `Tỉ lệ = (Số lượng phân loại X / Tổng số thang) × 100%`

**Quy tắc:**
- Tổng số thang = Tổng số thang đã lắp đặt (Gama lắp đặt)
- Phải đảm bảo tổng tỉ lệ % = 100%
- Nếu số lượng = 0, tỉ lệ = 0% (không chia cho 0)

### 1.2. Tính toán Tuổi thọ Thang máy

**Yêu cầu:**
- Tính tuổi thọ dựa trên ngày lắp đặt (installation_date)
- Phân loại vào nhóm tuổi thọ:
  - < 3 năm: Từ ngày hiện tại - ngày lắp đặt < 3 năm
  - 3 - 5 năm: Từ ngày hiện tại - ngày lắp đặt >= 3 năm và < 5 năm
  - > 5 năm: Từ ngày hiện tại - ngày lắp đặt >= 5 năm và < 10 năm
  - > 10 năm: Từ ngày hiện tại - ngày lắp đặt >= 10 năm

**Quy tắc:**
- Tính theo ngày chính xác (không làm tròn)
- Ngày hiện tại = ngày báo cáo được chọn
- Nếu thiếu ngày lắp đặt, không tính vào nhóm tuổi thọ

### 1.3. Tính toán Tỉ lệ/người cho Đội phụ trách

**Yêu cầu:**
- Tính số lượng thang bảo trì/người cho mỗi đội
- Tính số lượt bảo trì/người cho mỗi đội
- Công thức: `Tỉ lệ/người = (Số lượng / Số thành viên đội)`

**Quy tắc:**
- Số thành viên đội = member_count từ bảng maintenance_teams
- Nếu member_count = 0 hoặc null, không tính tỉ lệ/người
- Làm tròn 2 chữ số thập phân

### 1.4. Thống kê theo Gói dịch vụ (GS1, GS2, GS3)

**Yêu cầu:**
- Phân loại thang máy đang bảo trì theo gói dịch vụ
- Tính số lượng và tỉ lệ % cho mỗi gói
- Tính theo từng loại thang (dự án, gia đình, thuỷ lực, cáp kéo)

**Quy tắc:**
- Chỉ tính thang máy đang bảo trì (status = "bảo trì")
- Gói dịch vụ lấy từ hợp đồng đang hiệu lực
- Nếu không có gói dịch vụ, không tính vào nhóm nào

### 1.5. Lịch sử Mất hợp đồng 5 năm

**Yêu cầu:**
- Lưu trữ và hiển thị lịch sử mất hợp đồng từ năm 2020 - 2025
- Phân loại theo: Thang GĐ, Thang DA, Tổng số
- Tính tổng số theo từng năm và tổng 5 năm

**Quy tắc:**
- Mất hợp đồng = hợp đồng không tái ký sau khi hết hạn
- Năm mất = năm hợp đồng hết hạn
- Chỉ tính hợp đồng đã chính thức mất (lost_date đã được xác nhận)

---

## 2. NGHIỆP VỤ BÁO CÁO CHẤT LƯỢNG BẢO TRÌ

### 2.1. Tính tỷ lệ Lỗi

**Công thức 1: Tỷ lệ số thang lỗi**
```
Tỷ lệ = (Số thang có lỗi / Tổng số thang đang bảo trì) × 100%
```

**Công thức 2: Tỷ lệ số lỗi**
```
Tỷ lệ = (Số lỗi / Tổng số lượt bảo trì) × 100%
```

**Công thức 3: Tỷ lệ lỗi theo loại (theo số thang)**
```
Tỷ lệ = (Số lỗi loại X / Tổng số thang đang bảo trì) × 100%
```

**Công thức 4: Tỷ lệ lỗi theo loại (theo số lỗi)**
```
Tỷ lệ = (Số lỗi loại X / Tổng số lỗi) × 100%
```

**Quy tắc:**
- Số thang có lỗi = số thang máy có ít nhất 1 lỗi trong tháng báo cáo
- Tổng số thang đang bảo trì = số thang có status = "bảo trì" tại thời điểm báo cáo
- Tổng số lượt bảo trì = tổng số lần bảo trì đã thực hiện trong tháng báo cáo
- Làm tròn 1 chữ số thập phân

### 2.2. Xác định Lỗi lặp

**Yêu cầu:**
- Xác định thang máy có lỗi lặp = thang có nhiều hơn 2 lỗi trong cùng 1 tháng
- Hoặc thang máy có cùng 1 lỗi xảy ra nhiều lần trong tháng (is_repeated_error = true)

**Quy tắc:**
- Đếm số lỗi của mỗi thang máy trong tháng báo cáo
- Nếu số lỗi > 2, đánh dấu là lỗi lặp
- Lưu trữ thông tin lỗi lặp để phân tích

### 2.3. Tính thời gian Xử lý Lỗi

**Yêu cầu:**
- Tính thời gian từ khi báo lỗi đến khi xử lý xong
- Đơn vị: Giờ hoặc Ngày

**Quy tắc:**
- Thời gian xử lý = resolved_date - reported_date
- Nếu có resolution_time_detail (ví dụ: "07h10 -11h30"), tính chính xác số giờ
- Nếu chỉ có ngày, tính theo ngày
- Nếu chưa xử lý xong (resolved_date = null), thời gian = null

### 2.4. So sánh dữ liệu giữa các tháng

**Yêu cầu:**
- So sánh tháng hiện tại với tháng trước và 2 tháng trước
- Hiển thị tỷ lệ lỗi của 3 tháng để phân tích xu hướng

**Quy tắc:**
- Tháng hiện tại = tháng được chọn trong báo cáo
- Tháng trước = tháng hiện tại - 1 tháng
- 2 tháng trước = tháng hiện tại - 2 tháng
- Tính tỷ lệ lỗi riêng cho từng tháng

### 2.5. Phân loại Lỗi theo Nguyên nhân

**Yêu cầu:**
- Phân loại lỗi theo 4 nhóm: Thủy lực, Cáp kéo, Gia đình, Dự án
- Tính tỷ lệ % cho mỗi nhóm theo từng đội

**Quy tắc:**
- Lỗi thủy lực: error_type = "thủy lực" hoặc loại công nghệ = "Thủy lực"
- Lỗi cáp kéo: error_type = "cáp kéo" hoặc loại công nghệ = "Cáp kéo"
- Lỗi gia đình: đối tượng khách hàng = "GĐ" hoặc "Gia đình"
- Lỗi dự án: đối tượng khách hàng = "DA" hoặc "Dự án"

### 2.6. Đánh giá Chất lượng Đội

**Yêu cầu:**
- Đánh giá đội dựa trên nhiều tiêu chí:
  - Tỷ lệ lỗi (càng thấp càng tốt)
  - Số thang bị lỗi lặp (càng ít càng tốt)
  - Số thang chưa xử lý triệt để (càng ít càng tốt)
  - Thời gian xử lý trung bình (càng ngắn càng tốt)

**Phân loại:**
- **Điểm nóng (cần can thiệp ngay):**
  - Tỷ lệ lỗi cao (> mức trung bình + 20%)
  - Số thang lỗi lặp > 0
  - Số thang chưa xử lý triệt để > 0
- **Điểm mạnh (đội mẫu):**
  - Tỷ lệ lỗi thấp (< mức trung bình - 20%)
  - Không có lỗi lặp
  - Tất cả lỗi đã xử lý triệt để
- **Ổn định (cần hỗ trợ):**
  - Tỷ lệ lỗi ở mức trung bình
  - Ít lỗi lặp
- **Cần đào tạo:**
  - Tỷ lệ lỗi cao mặc dù tải nhẹ
  - Nhiều lỗi lặp

### 2.7. Quản lý Nhật ký Lỗi Bảo trì

**Yêu cầu:**
- Ghi nhận đầy đủ thông tin lỗi (năm, tháng, tuần, ngày, mô tả, mã lỗi)
- Phân tích nguyên nhân chi tiết (hiện trạng, nguyên nhân)
- Ghi nhận quá trình khắc phục (các bước xử lý, thời gian, người xử lý)

**Quy tắc:**
- Mỗi lỗi phải có ít nhất: reported_date, error_description, technician_name
- Nguyên nhân phải được phân tích rõ ràng (cause_analysis)
- Các bước khắc phục phải được ghi chi tiết (solution_steps)
- Nếu có linh kiện cần thay thế, phải ghi nhận đầy đủ thông tin báo giá

### 2.8. Đánh giá của Chuyên gia

**Yêu cầu:**
- Chuyên gia đánh giá tính chính xác của báo cáo lỗi (Đúng/Sai)
- Nếu Sai: phải ghi rõ sai ở đâu, như thế nào mới đúng
- Đánh giá năng lực kỹ thuật viên (Tốt/Trung Bình/Kém)
- Đưa ra khuyến cáo về thay thế linh kiện, rủi ro kỹ thuật, tình trạng khẩn cấp

**Quy tắc:**
- Đánh giá phải được thực hiện bởi chuyên gia có quyền
- Khuyến cáo phải cụ thể và có thể thực hiện
- Nếu đánh giá năng lực = Kém, cần có kế hoạch đào tạo

### 2.9. Xác định Mức ưu tiên

**Yêu cầu:**
- Xác định mức ưu tiên P1, P2, P3, P4 cho mỗi lỗi
- P1 = cao nhất (khẩn cấp, ảnh hưởng an toàn)
- P4 = thấp nhất (không khẩn cấp)

**Quy tắc:**
- P1: Lỗi ảnh hưởng an toàn (thang nhốt người, mất điện, lỗi phanh), lỗi ở công trình quan trọng
- P2: Lỗi ảnh hưởng sử dụng (không hoạt động, cửa không mở), lỗi lặp
- P3: Lỗi không ảnh hưởng sử dụng (tiếng kêu, rung lắc nhẹ)
- P4: Lỗi nhỏ, không ảnh hưởng (vệ sinh, tra dầu mỡ)

---

## 3. NGHIỆP VỤ BÁO CÁO KINH DOANH BẢO TRÌ

### 3.1. Xác định Trạng thái Hợp đồng

**Yêu cầu:**
- Xác định trạng thái hợp đồng dựa trên thời gian hết hạn

**Quy tắc:**
- **Sắp đến hạn:** Ngày hiện tại < ngày hết hạn và ngày hết hạn - ngày hiện tại <= 120 ngày
- **Đến hạn:** Ngày hết hạn - ngày hiện tại <= 90 ngày và > 0 ngày
- **Quá hạn:** Ngày hiện tại > ngày hết hạn và ngày hiện tại - ngày hết hạn <= 30 ngày
- **Hiệu lực:** Ngày hiện tại trong khoảng từ ngày bắt đầu đến ngày hết hạn
- **Hết hạn:** Ngày hiện tại > ngày hết hạn > 30 ngày
- **Ngừng:** Khách hàng đã ngừng dịch vụ (status = "ngừng bảo trì")

### 3.2. Tính Tỷ lệ Ký được Hợp đồng

**Yêu cầu:**
- Tính tỷ lệ ký được = (Số thang đã ký / Số thang đến hạn) × 100%

**Quy tắc:**
- Số thang đã ký = số hợp đồng có signing_status = "Đã ký" trong tháng báo cáo
- Số thang đến hạn = số hợp đồng có contract_status = "Đến hạn" trong tháng báo cáo
- Chỉ tính hợp đồng đến hạn trong tháng báo cáo
- Làm tròn 1 chữ số thập phân

### 3.3. Phân loại Nguồn Ký Hợp đồng

**Yêu cầu:**
- Phân loại hợp đồng theo nguồn ký: Đến hạn, Sắp đến hạn, Quá hạn, Trước hạn, Ngừng

**Quy tắc:**
- **Đến hạn:** Hợp đồng có contract_status = "Đến hạn" khi ký
- **Sắp đến hạn:** Hợp đồng có contract_status = "Sắp đến hạn" khi ký
- **Quá hạn:** Hợp đồng có contract_status = "Quá hạn" khi ký
- **Trước hạn:** Hợp đồng được ký trước khi đến trạng thái "Sắp đến hạn"
- **Ngừng:** Hợp đồng từ thang ngừng bảo trì

### 3.4. Phân loại Tình trạng Ký Hợp đồng

**Yêu cầu:**
- Phân loại: Đã ký, Chưa ký, Không ký, Đã tặng

**Quy tắc:**
- **Đã ký:** signing_status = "Đã ký", có signed_date
- **Chưa ký:** signing_status = "Chưa ký", chưa có signed_date, có ghi chú lý do
- **Không ký:** signing_status = "Không ký", khách từ chối hoặc ký với đơn vị khác
- **Đã tặng:** signing_status = "Đã tặng", is_gifted = true, có gifted_duration

### 3.5. Quản lý Lý do Chưa ký Hợp đồng

**Yêu cầu:**
- Lưu trữ và phân loại lý do chưa ký hợp đồng

**Các lý do thường gặp:**
- Khách hàng chưa nghiệm thu
- Đã ký với đơn vị khác
- Chê giá cao
- Đang sửa nhà
- Đang đi nước ngoài
- Đợi phê duyệt
- Đang xem xét
- Và các lý do khác

**Quy tắc:**
- Lý do phải được ghi trong trường notes
- Có thể phân loại lý do để thống kê
- Cần theo dõi và cập nhật định kỳ

### 3.6. Tính Doanh số Bảo trì

**Yêu cầu:**
- Tính doanh số theo nhiều tiêu chí: tháng, quý, năm, đội, loại thang, người kinh doanh

**Quy tắc:**
- Doanh số = tổng contract_value của các hợp đồng đã ký trong kỳ
- Chỉ tính hợp đồng có signing_status = "Đã ký"
- Phân loại theo Gia đình/Dự án để tính riêng
- Tính tổng giá trị cho mỗi nhóm

### 3.7. Tính Số thang Ký được/Mất trong Tháng

**Yêu cầu:**
- Tính số thang ký được hợp đồng mới trong tháng báo cáo
- Tính số thang mất bảo trì trong tháng báo cáo

**Quy tắc:**
- Số thang ký được = số hợp đồng mới có signed_date trong tháng báo cáo
- Số thang mất bảo trì = số hợp đồng có lost_date trong tháng báo cáo
- Hoặc số thang chuyển từ status "bảo trì" sang "ngừng bảo trì" trong tháng

### 3.8. Kế hoạch Kinh doanh Tháng tiếp theo

**Yêu cầu:**
- Lập kế hoạch kinh doanh cho tháng tiếp theo
- Xác định số lượng thang đã ngừng cần theo dõi
- Xác định số lượng thang sắp đến hạn cần tư vấn

**Quy tắc:**
- Thang đã ngừng = hợp đồng có status = "Ngừng bảo trì" từ tháng trước
- Thang sắp đến hạn = hợp đồng có contract_status = "Sắp đến hạn" trong tháng tiếp theo (120 ngày trước khi hết hạn)

---

## 4. NGHIỆP VỤ BÁO CÁO HOẠT ĐỘNG KHÁC

### 4.1. Quản lý Mã định danh

**Yêu cầu:**
- Quản lý quy trình in và gắn mã định danh
- Theo dõi tình trạng gắn mã định danh

**Quy tắc:**
- Mã định danh phải được in trước khi gắn
- Tháng in phải được ghi nhận
- Tình trạng gắn: Đã dán, Chưa dán, Không dán, Kế hoạch dán
- Nếu không dán được, phải ghi rõ nguyên nhân

**Tính tỷ lệ:**
- Tỷ lệ đã dán = (Số đã dán / Tổng đã in) × 100%
- Tỷ lệ chưa dán = (Số chưa dán / Tổng đã in) × 100%
- Tỷ lệ không dán = (Số không dán / Tổng đã in) × 100%

### 4.2. Quản lý Tem dán Cảnh báo

**Yêu cầu:**
- Quản lý tem cảnh báo cho thang dự án
- Tính tỷ lệ dán tem

**Quy tắc:**
- Chỉ tính thang dự án (loại thang = "Dự án" hoặc "DA")
- Thang gia đình hiện tại chưa dán (do đặc thù thiết kế)
- Tỷ lệ dán tem = (Số thang đã dán / Tổng số thang dự án) × 100%

**Lý do không dán được:**
- Khách hàng không đồng ý
- Đang ngưng bảo trì
- Thiết kế không phù hợp (cửa kính, v.v.)

### 4.3. Quản lý Lịch sử Bảo trì theo Tháng

**Yêu cầu:**
- Lưu trữ lịch sử bảo trì từ năm 2015 đến hiện tại (11 năm = 132 tháng)
- Ghi nhận từng tháng: Số ngày thực hiện BT, PL (phụ lục), KPL (không phụ lục), NGƯNG BẢO TRÌ

**Quy tắc:**
- **PL (Phụ lục):** Bảo trì có phát sinh thêm công việc (thay linh kiện, sửa chữa)
- **KPL (Không phụ lục):** Bảo trì định kỳ thông thường
- **NGƯNG BẢO TRÌ:** Thang ngừng bảo trì trong tháng đó
- **Để trống:** Không có dữ liệu hoặc không bảo trì trong tháng

**Tính số lần BT:**
- Số lần cần làm = tính dựa trên tần suất bảo trì (01 tháng/lần = 12 lần/năm, 02 tháng/lần = 6 lần/năm, 03 tháng/lần = 4 lần/năm)
- Số lần thực tế = đếm số tháng có dữ liệu (PL hoặc KPL)
- Số lần còn phải làm = Số lần cần làm - Số lần thực tế

**Xử lý trường hợp đặc biệt:**
- **COVID-19 (2021):** Đánh dấu các tháng giãn cách (TP.HCM: Tháng 5-9, Hà Nội: Tháng 7-8)
- **Dữ liệu thiếu:** Năm 2020 trở về trước miền Nam không có dữ liệu → hiển thị trống hoặc đánh dấu "Không có dữ liệu"
- **Lụt việc làm bù:** Ghi chú trong notes của tháng đó

### 4.4. Quản lý Thay đổi Đội phụ trách

**Yêu cầu:**
- Lưu trữ đội cũ, đội hiện tại, đội từ T7.2025
- Theo dõi lịch sử thay đổi đội

**Quy tắc:**
- Đội cũ = đội phụ trách trước khi thay đổi
- Đội hiện tại = đội phụ trách tại thời điểm hiện tại
- Đội từ T7.2025 = đội phụ trách từ tháng 7/2025 (đánh dấu mốc thời gian)
- Cần lưu trữ ngày thay đổi đội

### 4.5. Quản lý Trạng thái Thang máy

**Yêu cầu:**
- Phân loại trạng thái: Bảo hành, Bàn giao tạm thời, Bảo trì, Chưa bàn giao, KH hủy HĐ, Ngừng bảo trì

**Quy tắc:**
- **Bảo hành:** Trong thời gian bảo hành (từ handover_date đến warranty_end_date)
- **Bàn giao tạm thời:** Đã bàn giao nhưng chưa nghiệm thu chính thức
- **Bảo trì:** Đang có hợp đồng bảo trì hiệu lực
- **Chưa bàn giao:** Chưa đến ngày bàn giao
- **KH hủy HĐ:** Khách hàng hủy hợp đồng
- **Ngừng bảo trì:** Hợp đồng hết hạn và không tái ký

---

## 5. NGHIỆP VỤ BÁO CÁO KINH DOANH LINH KIỆN

### 5.1. Tính Tỷ lệ Chốt Đơn hàng

**Yêu cầu:**
- Tính tỷ lệ chốt đơn = (Số đơn hàng đã chốt / Số đơn hàng cần chốt) × 100%

**Quy tắc:**
- Số đơn hàng đã chốt = số đơn có status = "KH đồng ý"
- Số đơn hàng cần chốt = tổng số đơn hàng đang trong quá trình tư vấn (không bao gồm "Từ chối")
- Đánh giá mức độ:
  - Tốt: >= 60%
  - Trung bình: 40% - 60%
  - Chưa tốt: < 40%

### 5.2. Phân tích Nguồn phát sinh Linh kiện

**Yêu cầu:**
- Phân loại nguồn: Từ bảo trì, Từ đánh giá khảo sát
- Tính tỷ lệ doanh thu theo nguồn

**Quy tắc:**
- Doanh thu từ bảo trì = tổng order_value của các đơn có source_type = "Bảo trì"
- Doanh thu từ khảo sát = tổng order_value của các đơn có source_type = "Đánh giá khảo sát"
- Tỷ lệ % = (Doanh thu từ nguồn X / Tổng doanh thu) × 100%

**Phân tích:**
- Nếu tỷ lệ từ bảo trì > 80% → Bảo trì là nguồn chính
- Nếu tỷ lệ từ khảo sát < 20% → Cần khai thác mạnh hơn

### 5.3. Quản lý Trạng thái Đơn hàng

**Yêu cầu:**
- Phân loại trạng thái: KH đồng ý, Đã tư vấn đang xem xét, Từ chối, Chưa có báo giá

**Quy tắc:**
- **KH đồng ý (màu xanh):**
  - Đã thay thế (replacement_status = "Đã thay")
  - Đang chờ hàng về (replacement_status = "Đang chờ hàng")
  - Kế hoạch thay thế (replacement_status = "Kế hoạch")
- **Đã tư vấn đang xem xét (màu vàng):**
  - KH đang xem xét
  - KH đang trình lên giám đốc để duyệt
  - CĐT đang trình để duyệt chọn PA thay thế
  - Chờ CĐT duyệt
  - Đang chờ báo giá NSX
- **Từ chối (màu đỏ):** status = "Từ chối"
- **Chưa có báo giá (màu cam):** status = "Chưa có báo giá"

### 5.4. Quản lý Thời gian Gửi Báo giá

**Yêu cầu:**
- Theo dõi thời gian từ khi tư vấn đến khi gửi báo giá cho khách hàng
- Mục tiêu: ≤ 6 giờ

**Quy tắc:**
- Thời gian gửi báo giá = thời gian báo giá được gửi - thời gian tư vấn
- Nếu > 6 giờ: cảnh báo (màu đỏ)
- Nếu <= 6 giờ: đạt mục tiêu (màu xanh)
- Nếu chưa gửi: đang chờ (màu vàng)

### 5.5. Quản lý Tồn kho Linh kiện

**Yêu cầu:**
- Quản lý 10 linh kiện bán chạy nhất
- Theo dõi tồn kho tối thiểu

**Quy tắc:**
- 10 linh kiện bán chạy = 10 linh kiện có số lượng bán nhiều nhất trong kỳ
- Tồn kho tối thiểu = min_stock (số lượng tối thiểu cần duy trì)
- Cảnh báo khi current_stock < min_stock
- Cần có danh sách các linh kiện đã có giá (has_price_list = true) để không cần xin giá NSX

### 5.6. Quản lý Khảo sát Đánh giá Linh kiện

**Yêu cầu:**
- Tổ chức khảo sát định kỳ miễn phí cho KH 06 tháng/lần
- Tạo nguồn phát sinh mới

**Quy tắc:**
- Khảo sát định kỳ = survey_type = "Định kỳ 6 tháng"
- Cần chuẩn hóa quy trình, tài liệu đánh giá khảo sát
- Kỹ thuật bảo trì cũng có thể thực hiện được
- Đánh giá mức độ rủi ro nếu không thay (risk_level: cao, trung bình, thấp)

### 5.7. Quy trình Tư vấn và Báo giá

**Yêu cầu:**
- Đánh giá theo checklist trong biên bản bảo trì
- Căn cứ theo tiêu chuẩn cơ sở để lập báo cáo kỹ thuật
- Đối với thiết bị đến thời điểm cần thay thế (có kèm hình ảnh)

**Quy tắc:**
- Không ép khách mua → chỉ đề xuất theo thực tế xuống cấp
- Sau khi có báo giá cần gửi ngay cho khách trong vòng 6 giờ
- Bộ phận kế hoạch bảo trì: Nhắn tin theo dõi định kỳ sau bảo trì, gửi báo cáo kỹ thuật cho khách hàng

---

## 6. QUY TRÌNH NGHIỆP VỤ CHUNG

### 6.1. Quy trình Tái ký Hợp đồng Bảo trì

**Giai đoạn 1: Chuẩn bị (5-6 tháng trước khi hết hạn)**
- Tháng 5-6: Tư vấn, chào giá, lập kế hoạch
- Chuẩn bị hồ sơ, tài liệu

**Giai đoạn 2: Xin ngân sách (3 tháng trước khi hết hạn)**
- Tháng 9: Xin ngân sách kỳ 1 (cho các hợp đồng hết hạn đầu năm sau)
- Tháng 12: Xin ngân sách kỳ 2 (cho các hợp đồng hết hạn giữa/cuối năm sau)

**Giai đoạn 3: Theo dõi và Nhắc nhở**
- Theo dõi hàng tuần: Tổng hợp danh sách, nhắc nhở liên tục
- Cảnh báo sắp đến hạn (120 ngày)
- Cảnh báo đến hạn (90 ngày)
- Xử lý quá hạn (sau khi hết hạn)

**Giai đoạn 4: Xử lý Quá hạn**
- Sau 1-30 ngày hết hạn: Đánh dấu quá hạn
- Liên hệ khẩn cấp với khách hàng
- Phân tích lý do chưa ký
- Đề xuất giải pháp

### 6.2. Quy trình Xử lý Lỗi Bảo trì

**Bước 1: Tiếp nhận Báo lỗi**
- Ghi nhận thông tin: Ngày báo, người báo, mô tả lỗi
- Xác định mức ưu tiên (P1, P2, P3, P4)
- Phân công kỹ thuật viên xử lý

**Bước 2: Khảo sát và Phân tích**
- Kỹ thuật viên đến công trình
- Kiểm tra hiện trạng
- Phân tích nguyên nhân (cause_analysis)
- Xác định mã lỗi (error_code)

**Bước 3: Khắc phục**
- Thực hiện các bước khắc phục (solution_steps)
- Ghi nhận thời gian xử lý
- Kiểm tra lại sau khi sửa

**Bước 4: Đánh giá và Khuyến cáo**
- Nếu cần thay linh kiện: Lập báo giá, gửi khách hàng
- Đề xuất biện pháp xử lý triệt để (permanent_solution)
- Lập kế hoạch xử lý triệt để (permanent_solution_plan)

**Bước 5: Đánh giá của Chuyên gia (nếu cần)**
- Chuyên gia đánh giá tính chính xác báo cáo
- Đánh giá năng lực kỹ thuật viên
- Đưa ra khuyến cáo

### 6.3. Quy trình Bán Linh kiện

**Bước 1: Phát hiện Nhu cầu**
- Từ bảo trì định kỳ: Kỹ thuật viên đánh giá, phát hiện linh kiện hỏng/xuống cấp
- Từ khảo sát đánh giá: Khảo sát định kỳ hoặc đánh giá độc lập

**Bước 2: Lập Báo cáo Kỹ thuật**
- Đánh giá theo checklist trong biên bản bảo trì
- Căn cứ theo tiêu chuẩn cơ sở để lập báo cáo
- Có kèm hình ảnh (nếu cần)
- Đánh giá mức độ rủi ro nếu không thay

**Bước 3: Lập Báo giá**
- Kiểm tra tồn kho (nếu có)
- Xin giá NSX (nếu chưa có giá)
- Lập báo giá cho khách hàng
- Gửi báo giá trong vòng 6 giờ

**Bước 4: Theo dõi Phản hồi**
- Theo dõi phản hồi khách hàng
- Cập nhật trạng thái đơn hàng
- Nhắc nhở nếu chưa có phản hồi

**Bước 5: Xử lý Đơn hàng**
- Nếu khách đồng ý: Đặt hàng, chuẩn bị linh kiện, lập kế hoạch thay thế
- Nếu khách từ chối: Ghi nhận lý do, lưu trữ để phân tích
- Nếu đang xem xét: Tiếp tục theo dõi, hỗ trợ tư vấn

**Bước 6: Thay thế và Hoàn tất**
- Thực hiện thay thế linh kiện
- Kiểm tra hoạt động sau thay thế
- Cập nhật trạng thái: Đã thay thế
- Lưu trữ thông tin bảo hành (nếu có)

---

## 7. QUY TẮC VALIDATION VÀ BUSINESS RULES

### 7.1. Validation Dữ liệu

**Thang máy:**
- Mã thang máy phải unique
- Ngày lắp đặt không được sau ngày hiện tại
- Ngày bàn giao không được trước ngày lắp đặt
- Ngày hết bảo hành phải sau ngày bắt đầu bảo hành

**Hợp đồng:**
- Ngày ký không được sau ngày hiện tại
- Ngày hết hạn phải sau ngày bắt đầu
- Giá trị hợp đồng phải > 0 (trừ trường hợp tặng)
- Mỗi thang máy chỉ có 1 hợp đồng hiệu lực tại 1 thời điểm

**Lỗi bảo trì:**
- Ngày xử lý không được trước ngày báo lỗi
- Thời gian xử lý phải > 0 (nếu đã xử lý)
- Người sửa phải được chỉ định
- Đội phụ trách phải được chỉ định

**Đơn hàng linh kiện:**
- Giá trị đơn hàng phải >= 0
- Thời gian gửi báo giá phải >= 0
- Nếu status = "KH đồng ý", phải có signed_date
- Nếu có linh kiện cần thay, phải có thông tin báo giá

### 7.2. Business Rules

**Quy tắc 1: Trạng thái Hợp đồng tự động**
- Hệ thống tự động cập nhật trạng thái hợp đồng dựa trên ngày hết hạn
- Chạy job tự động hàng ngày để cập nhật trạng thái

**Quy tắc 2: Tính Tuổi thọ tự động**
- Tuổi thọ được tính tự động dựa trên ngày lắp đặt
- Cập nhật nhóm tuổi thọ khi chạy báo cáo

**Quy tắc 3: Xác định Lỗi lặp**
- Tự động đánh dấu lỗi lặp nếu thang máy có > 2 lỗi trong cùng 1 tháng
- Hoặc nếu cùng 1 loại lỗi xảy ra nhiều lần

**Quy tắc 4: Cảnh báo Thời gian Gửi Báo giá**
- Tự động cảnh báo nếu thời gian gửi báo giá > 6 giờ
- Gửi thông báo cho người phụ trách

**Quy tắc 5: Cảnh báo Tồn kho Linh kiện**
- Tự động cảnh báo khi tồn kho < tồn kho tối thiểu
- Ưu tiên cảnh báo cho 10 linh kiện bán chạy

**Quy tắc 6: Tính Số lần BT tự động**
- Tự động tính số lần BT cần làm dựa trên tần suất
- Tự động tính số lần BT thực tế dựa trên lịch sử
- Tự động tính số lần còn phải làm

---

## 8. XỬ LÝ TRƯỜNG HỢP ĐẶC BIỆT

### 8.1. Dữ liệu Thiếu hoặc Không có

**Miền Nam trước năm 2020:**
- Không có dữ liệu báo cáo bảo trì
- Không có biên bản bảo trì bản gốc lưu trữ
- Hiển thị: "Không có dữ liệu" hoặc để trống
- Không tính vào thống kê

**COVID-19 (2021):**
- TP.HCM: Giãn cách xã hội Tháng 5-9 → không bảo trì được
- Hà Nội: Giãn cách xã hội Tháng 7-8 → không bảo trì được
- Đánh dấu trong notes: "Tạm hoãn dịch covid 19"
- Không tính vào số lần BT thực tế

**Văn phòng miền Nam (từ tháng 11/2022):**
- Không gửi biên bản ra mà tự lưu trữ
- Cần xử lý dữ liệu từ văn phòng miền Nam riêng

### 8.2. Trường hợp Làm bù

**Lụt việc làm bù:**
- Ghi chú trong notes: "Lụt việc làm bù tháng X"
- Tính vào số lần BT thực tế
- Có thể bù vào tháng khác

### 8.3. Trường hợp Đặc biệt về Hợp đồng

**Hợp đồng Tặng:**
- is_gifted = true
- contract_value có thể = 0 hoặc "-"
- Có gifted_duration (ví dụ: "1 năm")
- signing_status = "Đã tặng"

**Đổi tên Hợp đồng:**
- Lưu tên hợp đồng cũ trong old_contract_name
- Hiển thị cả tên mới và tên cũ

**Ngừng bảo trì và Khó tiếp cận:**
- Khách hàng đã ngừng sử dụng dịch vụ
- Khó liên hệ, phản hồi
- Cần phân tích nguyên nhân
- Lưu trữ để theo dõi

---

## 9. CÔNG THỨC TÍNH TOÁN TỔNG HỢP

### 9.1. Công thức Tỉ lệ %

**Chung:**
```
Tỉ lệ = (Giá trị / Tổng giá trị) × 100%
```

**Đảm bảo:**
- Tổng tỉ lệ = 100% (sau khi làm tròn, có thể có sai số ±0.1%)
- Nếu chia cho 0, trả về 0% hoặc "N/A"

### 9.2. Công thức Tính Tuổi thọ

```
Tuổi thọ = Ngày hiện tại - Ngày lắp đặt
```

**Nhóm tuổi thọ:**
- < 3 năm: Tuổi thọ < 1095 ngày (3 × 365)
- 3-5 năm: 1095 <= Tuổi thọ < 1825 ngày (5 × 365)
- > 5 năm: 1825 <= Tuổi thọ < 3650 ngày (10 × 365)
- > 10 năm: Tuổi thọ >= 3650 ngày

### 9.3. Công thức Tính Số lần BT Cần làm

**Theo tần suất:**
- 01 tháng/lần: 12 lần/năm = 1 lần/tháng
- 02 tháng/lần: 6 lần/năm = 0.5 lần/tháng
- 03 tháng/lần: 4 lần/năm = 0.33 lần/tháng
- 04 tháng/lần: 3 lần/năm = 0.25 lần/tháng

**Tính theo kỳ:**
```
Số lần cần làm = (Số tháng trong kỳ × Tần suất) / Số tháng giữa 2 lần BT
```

### 9.4. Công thức Tính Doanh số

```
Doanh số = Tổng (contract_value) của các hợp đồng đã ký trong kỳ
```

**Theo nhóm:**
- Doanh số Gia đình = Tổng contract_value (loại thang = "Gia đình")
- Doanh số Dự án = Tổng contract_value (loại thang = "Dự án")
- Tổng doanh số = Doanh số Gia đình + Doanh số Dự án

---

## 10. CẢNH BÁO VÀ THÔNG BÁO

### 10.1. Cảnh báo Hợp đồng

**Sắp đến hạn (120 ngày):**
- Màu vàng
- Thông báo: "Hợp đồng sắp đến hạn, cần chuẩn bị tư vấn"

**Đến hạn (90 ngày):**
- Màu cam
- Thông báo: "Hợp đồng đến hạn, cần xử lý ngay"

**Quá hạn (1-30 ngày):**
- Màu đỏ
- Thông báo: "Hợp đồng quá hạn, nguy cơ mất khách hàng"

### 10.2. Cảnh báo Lỗi

**Lỗi ưu tiên P1:**
- Màu đỏ
- Thông báo ngay lập tức
- Ưu tiên xử lý

**Lỗi lặp:**
- Màu cam
- Thông báo: "Thang máy có lỗi lặp, cần xử lý triệt để"

**Chưa xử lý triệt để:**
- Màu vàng
- Thông báo: "Lỗi chưa xử lý triệt để, có thể lặp lại"

### 10.3. Cảnh báo Linh kiện

**Tồn kho thấp:**
- Màu đỏ (nếu < 50% tồn kho tối thiểu)
- Màu vàng (nếu < tồn kho tối thiểu nhưng >= 50%)

**Thời gian gửi báo giá > 6 giờ:**
- Màu đỏ
- Thông báo: "Báo giá chậm, vượt mục tiêu 6 giờ"

**Đơn hàng đang chờ hàng quá lâu:**
- Màu vàng
- Thông báo: "Đơn hàng đang chờ hàng quá lâu, cần kiểm tra"

---

## 11. BÁO CÁO VÀ THỐNG KÊ

### 11.1. Chu kỳ Báo cáo

**Báo cáo hàng ngày:**
- Danh sách lỗi mới
- Cảnh báo hợp đồng
- Cảnh báo tồn kho

**Báo cáo hàng tuần:**
- Tổng hợp lỗi trong tuần
- Tiến độ tái ký hợp đồng
- Tiến độ bán linh kiện

**Báo cáo hàng tháng:**
- Báo cáo chất lượng bảo trì
- Báo cáo kinh doanh bảo trì
- Báo cáo kinh doanh linh kiện
- Báo cáo hoạt động khác

**Báo cáo hàng quý/năm:**
- Tổng hợp và phân tích xu hướng
- Đánh giá hiệu quả
- Kế hoạch phát triển

### 11.2. Nguyên tắc Hiển thị Số liệu

**Làm tròn:**
- Tỉ lệ %: 1 chữ số thập phân
- Giá trị tiền: Làm tròn đến hàng nghìn
- Số lượng: Số nguyên

**Xử lý Null/Trống:**
- Hiển thị "-" hoặc "N/A" thay vì null
- Hiển thị "0" nếu giá trị = 0

**Xử lý Lỗi chia cho 0:**
- Hiển thị "N/A" hoặc "-"
- Không hiển thị "Infinity" hoặc "#DIV/0!"

---

## 12. QUY TẮC PHÂN QUYỀN VÀ BẢO MẬT

### 12.1. Phân quyền Truy cập

**Admin:**
- Truy cập tất cả dữ liệu
- Chỉnh sửa tất cả dữ liệu
- Xóa dữ liệu (cẩn thận)

**Quản lý:**
- Xem tất cả báo cáo
- Chỉnh sửa dữ liệu (trừ dữ liệu lịch sử)
- Không xóa dữ liệu

**Kỹ thuật viên:**
- Xem dữ liệu của đội mình
- Thêm/sửa nhật ký lỗi, nhật ký bảo trì
- Không xóa dữ liệu

**Kinh doanh:**
- Xem báo cáo kinh doanh
- Thêm/sửa hợp đồng, đơn hàng linh kiện
- Không xem đánh giá chuyên gia (nếu nhạy cảm)

**Xem chỉ:**
- Chỉ xem báo cáo, không chỉnh sửa

### 12.2. Bảo mật Dữ liệu

**Dữ liệu Nhạy cảm:**
- Giá trị hợp đồng: Chỉ người có quyền mới xem
- Đánh giá chuyên gia: Có thể ẩn với một số vai trò
- Thông tin khách hàng: Tuân thủ quy định bảo vệ dữ liệu

**Lịch sử Dữ liệu:**
- Không cho phép xóa dữ liệu lịch sử (năm 2015-2025)
- Chỉ cho phép sửa dữ liệu hiện tại
- Lưu trữ log thay đổi dữ liệu

---

## 📝 LƯU Ý QUAN TRỌNG

1. **Tất cả các công thức tính toán phải được test kỹ** với dữ liệu thực tế
2. **Cần xác nhận lại các quy tắc nghiệp vụ** với khách hàng trước khi triển khai
3. **Xử lý các trường hợp edge cases** (dữ liệu null, chia cho 0, v.v.)
4. **Đảm bảo tính nhất quán** giữa các báo cáo
5. **Lưu trữ lịch sử thay đổi** để có thể truy vết
6. **Xử lý hiệu năng** với dữ liệu lớn (132 tháng × số lượng thang)
7. **Đảm bảo độ chính xác** của các phép tính tỉ lệ và thống kê

