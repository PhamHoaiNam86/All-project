# PHÂN TÍCH CHỨC NĂNG VÀ NGHIỆP VỤ - HỆ THỐNG BÁO CÁO BẢO TRÌ

## 📋 TỔNG QUAN HỆ THỐNG

Hệ thống quản lý và báo cáo bảo trì với 4 module báo cáo chính và quản lý vòng đời hợp đồng bảo trì.

---

## 🎯 CÁC MODULE CHÍNH

### 1. BÁO CÁO TỔNG QUAN BẢO TRÌ (Sheet 1)

**Mục đích:** Tổng hợp tình trạng tổng thể hệ thống bảo trì thang máy

**Dữ liệu cần hiển thị:**

#### 1.1. Thống kê, phân loại thang máy
- **Phân loại thang máy:**
  - Thang dự án
  - Thang gia đình
  - Thang thuỷ lực
  - Thang cáp kéo
- **Gama lắp đặt:** Tổng số thang đã lắp đặt
- **Trạng thái:**
  - Đang bảo hành (số lượng + tỉ lệ %)
  - Đang bảo trì (số lượng + tỉ lệ %)
  - Ngừng bảo trì (số lượng + tỉ lệ %)
- **Tính toán:** Tỉ lệ % theo từng phân loại và trạng thái

#### 1.2. Thống kê thang máy đang bảo trì theo gói dịch vụ
- **Gói dịch vụ:**
  - GS1 (số lượng + tỉ lệ %)
  - GS2 (số lượng + tỉ lệ %)
  - GS3 (số lượng + tỉ lệ %)
- Phân loại theo: Thang dự án, Thang gia đình, Thang thuỷ lực, Thang cáp kéo

#### 1.3. Thống kê thang máy đang bảo trì theo tuổi thọ
- **Nhóm tuổi thọ:**
  - < 3 năm (số lượng + tỉ lệ %)
  - 3 - 5 năm (số lượng + tỉ lệ %)
  - > 5 năm (số lượng + tỉ lệ %)
  - > 10 năm (số lượng + tỉ lệ %)
- Phân loại theo: Thang dự án, Thang gia đình, Thang thuỷ lực, Thang cáp kéo

#### 1.4. Thống kê thang máy đang bảo trì theo đội phụ trách
- **Thông tin đội:**
  - Số thang đang bảo trì (số lượng + tỉ lệ/người)
  - Số lượt bảo trì (số lượng + tỉ lệ/người)
- **Phân bổ theo loại thang:**
  - Thang dự án (số lượng + tỉ lệ/người)
  - Thang gia đình (số lượng + tỉ lệ/người)
  - Thang cáp kéo (số lượng + tỉ lệ/người)
  - Thang thuỷ lực (số lượng + tỉ lệ/tổng)
- Tổng hợp tỉ lệ 100%

#### 1.5. Thống kê thang máy đã mất bảo trì theo tuổi thọ
- **Nhóm tuổi thọ:**
  - < 3 năm (số lượng + tỉ lệ %)
  - 3 - 5 năm (số lượng + tỉ lệ %)
  - > 5 năm (số lượng + tỉ lệ %)
  - > 10 năm (số lượng + tỉ lệ %)
- Phân loại theo: Thang dự án, Thang gia đình, Thang thuỷ lực, Thang cáp kéo

#### 1.6. Quá trình lượng hợp đồng bảo trì bị mất trong 5 năm
- **Thời gian:** 2020 - 2025
- **Phân loại:**
  - Thang GĐ (Thang gia đình)
  - Thang DA (Thang dự án)
  - Tổng số
- **Tổng hợp:** Tổng số hợp đồng mất theo từng năm và tổng 5 năm

**Nghiệp vụ:**
- Tính toán tỉ lệ % theo nhiều tiêu chí (phân loại, trạng thái, gói dịch vụ, tuổi thọ)
- Tính tỉ lệ/người cho đội phụ trách
- Tính tuổi thọ thang máy dựa trên ngày lắp đặt
- Phân loại gói dịch vụ từ hợp đồng
- Lưu trữ lịch sử mất hợp đồng theo năm
- Dashboard tổng quan với biểu đồ và bảng thống kê

---

### 2. BÁO CÁO CHẤT LƯỢNG BẢO TRÌ (Sheet 2)

**Mục đích:** Đánh giá chất lượng dịch vụ bảo trì và phân tích lỗi thang máy

**Dữ liệu cần hiển thị:**

#### 2.1. Báo cáo Lỗi Thang theo Tháng
- **Thông tin chung:**
  - Tên đội phụ trách
  - Số thang đang bảo trì
  - Số lượt bảo trì
  - Tỷ lệ lỗi (số thang lỗi/tổng số thang bảo trì)
  - Tỷ lệ lỗi (số lỗi/tổng số lượt bảo trì)
- **So sánh theo tháng:** Tháng hiện tại, tháng trước, 2 tháng trước (ví dụ: Tháng 11, 10, 9)
- **Phân loại lỗi theo loại thang:**
  - Thủy lực (tỉ lệ số lỗi/tổng số thang, tỉ lệ số lỗi/tổng số lỗi)
  - Cáp kéo (tỉ lệ số lỗi/tổng số thang, tỉ lệ số lỗi/tổng số lỗi)
  - Gia đình (tỉ lệ số lỗi/tổng số thang, tỉ lệ số lỗi/tổng số lỗi)
  - Dự án (tỉ lệ số lỗi/tổng số thang, tỉ lệ số lỗi/tổng số lỗi)
- **Đặc thù lỗi:**
  - Số thang bị lỗi lặp (nhiều hơn 2 lỗi/tháng)
  - Số thang chưa xử lý triệt để lỗi
- **Danh sách chi tiết:**
  - Top 5 lỗi khắc phục lâu nhất
  - Top 5 thang có số lỗi nhiều nhất

#### 2.2. Phân tích Số liệu Báo cáo

**2.2.1. Nhận xét chung:**
- Đánh giá tỷ lệ lỗi của từng đội
- Xác định điểm nóng (đội có tỷ lệ lỗi cao)
- Xác định đội chất lượng tốt nhất
- So sánh giữa các đội

**2.2.2. Phân tích theo nguyên nhân lỗi:**
- **Lỗi thủy lực:** Tỷ lệ % theo từng đội, đánh giá chuyên môn
- **Lỗi cáp kéo:** Tỷ lệ % theo từng đội, đánh giá nguy cơ an toàn
- **Lỗi gia đình:** Tỷ lệ % theo từng đội, nguyên nhân (KH dùng sai, thang cũ, cửa va đập)
- **Lỗi dự án:** Tỷ lệ % theo từng đội, đánh giá quy trình bàn giao

**2.2.3. Số thang bị lỗi lặp & Top 5 lỗi:**
- Thống kê số thang lỗi lặp theo từng đội
- Top 5 lỗi thường gặp
- Đánh giá: Bảo trì không triệt để, kiểm tra không đủ sâu, tải công việc quá lớn

**2.2.4. Đánh giá chung các đội:**
- Đội có khối lượng lớn nhưng tỷ lệ lỗi cao → cần can thiệp
- Đội có tải cao, lỗi ổn định → cần hỗ trợ
- Đội chất lượng tốt nhất → đội mẫu
- Đội tỷ lệ lỗi thấp → duy trì tốt
- Đội tải nhẹ nhưng lỗi không thấp → cần đào tạo

**2.2.5. Kết luận chung:**
- Điểm nóng cần xử lý ngay
- Điểm mạnh cần nhân rộng
- Xu hướng chung (lỗi thủy lực & cáp kéo chiếm tỷ trọng lớn)

#### 2.3. Các thống kê khác
- Tần suất bảo trì (số lần/tháng/quý)
- Đánh giá xử lý lỗi (thời gian xử lý, hiệu quả)
- Phản hồi từ khách hàng (rating, comment)
- Báo cáo xu hướng chất lượng theo thời gian

**Nghiệp vụ:**
- Tính tỷ lệ lỗi theo nhiều công thức:
  - Tỷ lệ lỗi = (Số thang lỗi / Tổng số thang bảo trì) × 100%
  - Tỷ lệ lỗi = (Số lỗi / Tổng số lượt bảo trì) × 100%
  - Tỷ lệ lỗi theo loại = (Số lỗi loại X / Tổng số thang) × 100%
  - Tỷ lệ lỗi theo loại = (Số lỗi loại X / Tổng số lỗi) × 100%
- Xác định lỗi lặp: Thang có > 2 lỗi trong cùng 1 tháng
- Tính thời gian xử lý lỗi (từ ngày báo lỗi đến ngày xử lý xong)
- So sánh dữ liệu giữa các tháng (tháng hiện tại, tháng trước, 2 tháng trước)
- Phân tích xu hướng lỗi theo thời gian
- Đánh giá chất lượng đội dựa trên nhiều tiêu chí
- **Quản lý nhật ký lỗi bảo trì:**
  - Ghi nhận thông tin lỗi chi tiết (năm, tháng, tuần, ngày, mô tả lỗi, mã lỗi)
  - Phân tích nguyên nhân (hiện trạng, nguyên nhân chi tiết)
  - Ghi nhận quá trình khắc phục (các bước xử lý, thời gian xử lý, người xử lý)
  - Đề xuất biện pháp xử lý triệt để và kế hoạch thực hiện
  - Theo dõi tình trạng thay thế linh kiện (nếu có): báo giá nội bộ, báo giá khách, kết quả (đồng ý/không đồng ý), giá trị đơn hàng, tình trạng thay thế
  - Đánh giá của chuyên gia: tính chính xác báo cáo lỗi (Đúng/Sai), năng lực kỹ thuật viên (Tốt/Trung Bình/Kém), khuyến cáo
  - Xác định mức ưu tiên (P1, P2, P3, P4) dựa trên mức độ nghiêm trọng và khẩn cấp

---

### 3. BÁO CÁO KINH DOANH BẢO TRÌ (Sheet 3)

**Mục đích:** Quản lý doanh số, hợp đồng bảo trì và kế hoạch kinh doanh

**Dữ liệu cần hiển thị:**

#### 3.1. Bảng Tổng hợp Doanh số Toàn Công ty
- **Thời gian:** Từ tháng 9 đến ngày hiện tại (ví dụ: 15/11/2025)
- **Cột (1) - Số thang bảo trì trong kỳ ký được:**
  - Thang máy có hợp đồng hết hạn vào tháng 12+1+2/2026
  - Phân loại: Gia đình (SL + Giá trị VNĐ), Dự án (SL + Giá trị VNĐ)
  - Tổng giá trị
- **Cột (2) - Số thang sắp đến hạn phải ký HĐ:**
  - Thang máy có hợp đồng hết hạn vào tháng 3
  - Phân loại: Gia đình (SL + Giá trị VNĐ), Dự án (SL + Giá trị VNĐ)
  - Tổng giá trị
- **Thống kê theo tháng:** Tháng 9, Tháng 10, Tháng 11, Tổng

#### 3.2. Bảng Tổng hợp Thang chia theo Từng Đội
- **Thông tin đội:**
  - Số thang được giao
  - Số thang còn bảo trì (đến ngày báo cáo)
  - Số thang mất bảo trì (đến ngày báo cáo)
  - Số thang ký được bảo trì trong tháng báo cáo (ví dụ: tháng 11)
  - Số thang mất bảo trì trong tháng báo cáo
- **Thang đến hạn phải ký HĐ:**
  - Thời gian: Tháng báo cáo + 12 + 1/2026 hết hạn (ví dụ: Tháng 11+12+1/2026)
  - Số thang đến hạn phải ký
  - Số thang đến hạn đã ký được trong kỳ
  - Tỷ lệ ký được (%)
- **Thang sắp đến hạn phải ký HĐ:**
  - Thời gian: Tháng 2 (ví dụ: Tháng 2/2026)
  - Số lượng
- **Thang ký HĐ trước hạn:**
  - Từ tháng 3/2026 trở đi
  - Số lượng
- **Thang quá hạn:**
  - Trong tháng báo cáo chưa ký được
  - Số lượng
- **Thang ngừng bảo trì, khó tiếp cận:**
  - Từ tháng trước báo cáo trở về trước (ví dụ: từ tháng 10/2025)
  - Số lượng

#### 3.3. Bảng Chi tiết Tình hình Kinh doanh Bảo trì
- **Thông tin hợp đồng:**
  - Kinh doanh phụ trách (tên người/đội)
  - Số lượng thang
  - Tên công trình
  - Giá trị hợp đồng (VNĐ)
  - Thời gian ký hợp đồng (nếu ký lại) / Hết hợp đồng (nếu chưa ký)
  - Tình trạng (Đã ký, Chưa ký, Không ký, Đã tặng)
  - Nguồn ký HĐ (Đến hạn, Sắp đến hạn, Quá hạn, Trước hạn, Ngừng)
  - Ghi chú (lý do chưa ký, tình trạng, v.v.)
- **Lọc theo:** Thời gian hết hợp đồng (ví dụ: Tháng 12+1/2026)

#### 3.4. Kế hoạch Kinh doanh Hợp đồng Bảo trì (Tháng tiếp theo)
- **Thông tin:**
  - Kinh doanh phụ trách
  - Số lượng thang đã ngừng
  - Số lượng thang bảo trì sắp đến hạn (ví dụ: Tháng 2+3+4/2026)
  - Ghi chú (có bảng theo dõi chi tiết, v.v.)

#### 3.5. Thuyết minh Báo cáo
- Tổng quan tình hình
- Kết quả tái ký hợp đồng bảo trì
- Tình hình thang bị mất hợp đồng bảo trì
- Đề xuất và kiến nghị

**Nghiệp vụ:**
- Tính toán doanh số theo nhiều tiêu chí (tháng, quý, năm, đội, loại thang)
- Tính tỷ lệ ký được hợp đồng = (Số thang đã ký / Số thang đến hạn) × 100%
- Phân loại hợp đồng theo trạng thái:
  - Đã ký (có ngày ký)
  - Chưa ký (chưa ký, có lý do)
  - Không ký (đã từ chối, ký với đơn vị khác)
  - Đã tặng (tặng 1 năm, v.v.)
- Phân loại nguồn ký HĐ:
  - Đến hạn (90 ngày trước khi hết hạn)
  - Sắp đến hạn (120 ngày trước khi hết hạn)
  - Quá hạn (đã quá ngày hết hạn)
  - Trước hạn (ký trước thời hạn)
  - Ngừng (khách hàng ngừng bảo trì)
- Theo dõi lý do chưa ký (ghi chú chi tiết):
  - Khách hàng chưa nghiệm thu
  - Đã ký với đơn vị khác
  - Chê giá cao
  - Đang sửa nhà
  - Đang đi nước ngoài
  - Đợi phê duyệt
  - Và các lý do khác
- Cảnh báo hợp đồng sắp hết hạn
- Theo dõi tỷ lệ tái ký hợp đồng
- Phân tích hiệu quả phương thức bán hàng
- Báo cáo xu hướng doanh số
- Lập kế hoạch kinh doanh tháng tiếp theo

---

### 4. BÁO CÁO HOẠT ĐỘNG KHÁC (Sheet 4)

**Mục đích:** Quản lý mã định danh, tem cảnh báo và danh sách chi tiết công trình bảo trì

**Dữ liệu cần hiển thị:**

#### 4.1. Số liệu Tổng hợp Mã định danh
- **Tổng đã in:** Tổng số mã định danh đã được in (ví dụ: 394)
- **Chưa dán:** Số lượng mã định danh chưa dán (ví dụ: 38)
- **Đã dán:** Số lượng mã định danh đã dán (ví dụ: 233)
- **Không dán:** Số lượng mã định danh không dán được (ví dụ: 6)
  - Lý do: KH không đồng ý dán mã định danh
- **Kế hoạch dán:**
  - Tháng 11, 12 (ví dụ: 87)
  - Ký lại HĐ bảo trì sẽ dán (ví dụ: 26)

#### 4.1.1. Số liệu Tổng hợp Tem dán Cảnh báo (từ Sheet 4 trước)
- **Tổng số thang dự án:** Số lượng thang dự án cần dán tem
- **Số thang đã dán:** Số lượng thang đã hoàn thành dán tem
- **Số thang sẽ dán nốt trong tháng:** Số lượng thang còn lại cần dán
- **Ghi chú:** 
  - Lý do chưa dán (khách hàng không đồng ý, đang ngưng bảo trì, v.v.)
  - Thang gia đình hiện tại chưa dán (do cửa kính, thiết kế khác, đang nghiên cứu phương án)

#### 4.2. Bảng Chi tiết Quản lý Mã định danh
- **ID:** ID của bản ghi
- **Mã định danh:** Mã định danh thang máy (ví dụ: 29A2-0031-01, 14C2-0002-01)
- **Mã KH:** Mã khách hàng (ví dụ: NHN-BTHCM-01, DHQN22-29)
- **Chủ sở hữu:** Tên chủ sở hữu/công trình
- **Địa chỉ:** Địa chỉ chi tiết
- **Tình trạng bảo trì:** Trạng thái bảo trì (Bảo trì, Bảo hành, Bàn giao tạm thời, Ngưng bảo trì, Đang thực hiện lắp đặt)
- **Tháng in:** Tháng in mã định danh (in tháng 8, in tháng 9, in tháng 10, in tháng 11, in t7, in t10, Đã in, hoặc để trống)
- **Đội:** Đội phụ trách (Nguyễn Hữu Khâm, Phan Chiến, Đỗ Viết Phạ, Nguyễn Văn Linh, Lương Huyền Đức, Huỳnh Trung Chí, v.v. hoặc 0 nếu chưa phân công)
- **KẾT QUẢ GẮN MÃ ĐỊNH DANH:**
  - **Tình trạng:** Đã dán, Chưa dán, Không dán, Tháng X dán (ví dụ: Tháng 11 dán)
  - **Thời gian:** Thời gian dán (ví dụ: đã dán tháng 10, đã dán tháng 9, đã dán tháng 8, đã dán tem tháng 8)
  - **Nguyên nhân:** Lý do nếu không dán được (ví dụ: "KH báo cô già rồi không biết dùng để xem và tra cứu", "Thang ngưng bảo trì, ký lại hđ sẽ dán")

#### 4.3. Nhật ký Lỗi Bảo trì (Chi tiết)
- **Thông tin chung về công trình:**
  - Năm, Tháng, Tuần (ví dụ: Tuần 01 tháng 11, Tuần 02 tháng 11)
  - Ngày (ví dụ: 11/3/2025, 11/5/2025)
  - Mã KH (ví dụ: IHN19-32, VHN23-DA-44)
  - Tên công trình/Chủ sở hữu
  - Địa chỉ, Tỉnh
  - Loại thang (NPEX, Nippon, Orona, IGV, Lotus, Fujitec, Vilea, Bamboo, Koyo, v.v.)
  - Loại công nghệ (Cáp kéo, Thủy lực)
  - Đối tượng khách hàng (Dự án/DA, Gia đình/GĐ)
  - Thông số thang (tải trọng/tầng/tốc độ)
- **Báo cáo của đội kỹ thuật:**
  - **Lỗi:** Mô tả lỗi được báo cáo (ví dụ: "thang lỗi, out of service", "báo lỗi E56-103", "thang nhốt người")
  - **Nguyên nhân:** Phân tích nguyên nhân gây lỗi (hiện trạng, nguyên nhân chi tiết)
  - **Cách khắc phục:** Mô tả quá trình xử lý, các bước thực hiện
  - **Thời gian xử lý:** Thời gian cụ thể xử lý (ví dụ: "Ngày 03/11/2025", "07h10 -11h30 ngày 04/011/2025", "15h40 đến 18h ngày 7/11/2025")
  - **Người sửa:** Tên kỹ thuật viên xử lý (ví dụ: Nguyễn Văn Linh, Nguyễn Đình Hiệp, Trương Xuân Toàn, Nguyễn Anh Dũng, v.v.)
  - **Biện pháp xử lý triệt để:** Các biện pháp để tránh lỗi lặp lại
  - **Kế hoạch xử lý triệt để:** Kế hoạch thực hiện biện pháp triệt để
  - **Ghi chú:** Ghi chú thêm
  - **Đội phụ trách:** Đội chịu trách nhiệm (Nguyễn Văn Linh, Đỗ Viết Phạ, Phan Chiến, Lương Huyền Đức, v.v.)
- **Tình trạng thay thế linh kiện (nếu có):**
  - **Linh kiện cần thay thế:** Tên linh kiện cần thay (ví dụ: sensor, bo mạch, nguồn 24V, diode cầu, v.v.)
  - **Tình trạng báo giá nội bộ:** Trạng thái báo giá trong nội bộ
  - **Tình trạng báo giá cho khách:** Trạng thái báo giá đã gửi cho khách hàng
  - **Kết quả:** Đồng ý/Không đồng ý (nêu rõ lý do nếu không đồng ý)
  - **Giá trị đơn hàng:** Giá trị đơn hàng linh kiện (VNĐ)
  - **Tình trạng thay thế linh kiện:** Trạng thái thực tế của việc thay thế
- **Đánh giá của chuyên gia:**
  - **Đánh giá tính chính xác của báo cáo lỗi:** Đúng/Sai (nếu Sai: ghi sai ở đâu, như thế nào mới đúng)
  - **Đánh giá năng lực của Kỹ thuật viên:** Tốt/Trung Bình/Kém
  - **Khuyến cáo:** Về thay thế linh kiện, về rủi ro kỹ thuật, về tình trạng khẩn cấp, v.v.
  - **Ghi chú:** Ghi chú từ chuyên gia
- **Kết quả cuối cùng:**
  - **Mức ưu tiên:** P1, P2, P3, P4 (P1 = cao nhất, P4 = thấp nhất)

#### 4.4. Nhật ký Tư vấn Bảo trì (Chi tiết)
- Danh sách đầy đủ các lần tư vấn
- Thông tin chi tiết: ngày tư vấn, nội dung, kết quả, v.v.

#### 4.5. Bảng Quản lý Các Công trình Bảo trì (Chi tiết)
- **Thông tin phân loại theo thời gian:**
  - Năm (ví dụ: 2025, 2026)
  - Tháng ký HĐ (ví dụ: Tháng 8, Tháng 9, Tháng 10, Tháng 11, Tháng 12, Tháng 1, Tháng 2, Tháng 3, Tháng 4)
- **Thông tin cơ bản:**
  - Loại thang: GĐ (Gia đình) hoặc DA (Dự án)
  - Mã KH (mã khách hàng, ví dụ: HHNKN01-23, DHHN21-29, OHN15-07)
  - Tên công trình/Chủ sở hữu (ví dụ: Trần Thị Mỹ Linh, Vũ Tiêu Ngọc, Lưu Quang Thịnh)
  - Địa chỉ chi tiết
  - Loại thang máy (Hisa, DEPA-H, Orona, Lotus, IGV, Nippon, Fujitec, Koyo, Vilea, Bamboo, NPEX, v.v.)
  - Thông số thang (tải trọng/tầng/tốc độ, ví dụ: 450/5F/1.0, 400kg/4F/0.3)
- **Thông tin đội phụ trách:**
  - Đội phụ trách (ví dụ: Lương Huyền Đức, Phan Chiến, Nguyễn Hữu Khâm, Đỗ Viết Phạ, Nguyễn Văn Linh, Huỳnh Quốc Việt, Trương Xuân Toàn)
  - KD phụ trách (người kinh doanh phụ trách, ví dụ: Lương Huyền Đức, Hoàng Trọng Vinh, Võ Văn Tý DA, Nguyễn Duy Hiệp)
- **Thông tin hợp đồng:**
  - Ngày hết hạn HĐ (ví dụ: 31-08-2025, 31-07-2025, 11/10/2025)
  - Ngày ký HĐ (ví dụ: 3/9/2025, 4/9/2025, 6/9/2025)
  - Ngày hết hạn (ví dụ: 20-09-2025, 1/10/2025, 11/10/2025)
  - Tình trạng ký HĐ: Đã ký, Chưa ký, Không ký, Đã tặng
- **Thông tin bảo trì:**
  - Tần suất làm (01 tháng/lần, 02 tháng/lần, 03 tháng/lần)
  - Gói dịch vụ (GS1, GS2, GS3, hoặc để trống)
  - Giá trị hợp đồng (VNĐ, ví dụ: 17,900,000, 49,500,000, hoặc "-" nếu tặng)
- **Ghi chú:** 
  - Các thông tin đặc biệt (ví dụ: "nợ bản cứng", "chưa có bản cứng", "đã ký", ngày cụ thể như "19/11/2025", "15/11/2025")
- **Lịch sử bảo trì theo tháng (từ năm 2015-2025):**
  - Mỗi tháng có thể có: Số ngày thực hiện BT, PL (phụ lục), KPL (không phụ lục), NGƯNG BẢO TRÌ, hoặc để trống
  - Theo dõi từng tháng trong 11 năm (132 tháng)
  - Có thể có ghi chú đặc biệt cho từng tháng (ví dụ: "Tạm hoãn dịch covid 19", "Lụt việc làm bù tháng 4")
- **Lưu ý đặc biệt:**
  - Năm 2020 trở về trước: Các công trình khu vực miền Nam không có dữ liệu (data theo dõi trắng, báo cáo bảo trì trắng, không có biên bản bảo trì bản gốc lưu trữ)
  - Năm 2021: TP.HCM bị giãn cách xã hội do COVID từ Tháng 5-9, đa số công trình TP.HCM giai đoạn này không bảo trì được. Hà Nội giãn cách xã hội Tháng 7,8
  - Từ tháng 11/2022: VP miền Nam không gửi BB ra mà tự lưu trữ BB

**Nghiệp vụ:**
- **Quản lý mã định danh:**
  - Quản lý mã định danh thiết bị/công trình
  - Quản lý quy trình in mã định danh (tháng in)
  - Tính tỷ lệ: Đã dán, Chưa dán, Không dán, Kế hoạch dán
  - Theo dõi kết quả gắn mã định danh (tình trạng, thời gian, nguyên nhân)
  - Quản lý lý do không dán được (KH không đồng ý, KH già không biết dùng, thang ngưng bảo trì, v.v.)
  - Lập kế hoạch dán theo tháng (Tháng 11, 12, v.v.)
  - Quản lý thang ngưng bảo trì (ký lại HĐ bảo trì sẽ dán)
- **Quản lý tem cảnh báo:**
  - Tính tỷ lệ dán tem = (Số thang đã dán / Tổng số thang dự án) × 100%
  - Theo dõi tiến độ dán tem theo tháng
  - Quản lý lý do chưa dán tem (khách hàng không đồng ý, đang ngưng bảo trì, v.v.)
  - Phân loại theo loại thang (dự án, gia đình)
  - Lưu ý: Thang gia đình hiện tại chưa dán do đặc thù thiết kế (cửa kính, thiết kế khác)
  - Theo dõi tem cảnh báo (ngày dán, ngày hết hạn, vị trí dán)
- Ghi nhận nhật ký lỗi và tư vấn
- Liên kết với công trình bảo trì
- Quản lý thông tin công trình (địa chỉ, thông số kỹ thuật, đội phụ trách, người kinh doanh)
- **Quản lý lịch sử bảo trì theo tháng:**
  - Lưu trữ lịch sử bảo trì từ năm 2015 đến hiện tại (11 năm)
  - Ghi nhận từng tháng: Số ngày thực hiện BT, PL (phụ lục), KPL (không phụ lục), NGƯNG BẢO TRÌ
  - Tính số lần BT cần làm, thực tế, còn phải làm
  - Theo dõi tần suất bảo trì (01 tháng/lần, 02 tháng/lần, 03 tháng/lần, 04 tháng/lần)
  - Quản lý các trường hợp đặc biệt (COVID, lụt việc, làm bù, v.v.)
- **Quản lý trạng thái thang:**
  - Bảo hành, Bàn giao tạm thời, Bảo trì, Chưa bàn giao, KH hủy HĐ, Ngừng bảo trì
- **Quản lý thay đổi đội phụ trách:**
  - Lưu trữ đội cũ, đội hiện tại, đội từ T7.2025
  - Theo dõi lịch sử thay đổi

---

### 5. BÁO CÁO KINH DOANH LINH KIỆN

**Mục đích:** Quản lý và theo dõi kinh doanh linh kiện thang máy, phân tích nguồn phát sinh và tỷ lệ chốt đơn hàng

**Dữ liệu cần hiển thị:**

#### 5.1. Tổng hợp Tình hình Kinh doanh Linh kiện
- **Tỷ lệ chốt đơn hàng:**
  - Tỷ lệ chốt đơn = (Số lượng đơn hàng đã chốt / Số đơn hàng cần chốt) × 100%
  - Ví dụ: Tỷ lệ chốt đơn hiện tại = ~52%
  - Đánh giá mức độ (tốt, trung bình, chưa tốt)
- **Thống kê công trình:**
  - Tổng số công trình cần tư vấn (ví dụ: 21)
  - Tổng số công trình đã chốt (ví dụ: 11)
  - Tổng công trình đang tư vấn (ví dụ: 9)
  - Tổng công trình từ chối (ví dụ: 0)
  - Tổng công trình chưa có báo giá (ví dụ: 1)
- **Đánh giá và nhận xét:**
  - Phân tích tỷ lệ chốt đơn (ví dụ: mức trung bình, chưa thực sự tốt vì còn gần nửa số đơn chưa chốt)
  - Đánh giá tiềm năng (ví dụ: không có đơn hàng bị từ chối → tiềm năng chốt vẫn rất cao)
  - Đề xuất cải thiện (ví dụ: đẩy mạnh chăm sóc và theo dõi)

#### 5.2. Phân tích Nguồn phát sinh Linh kiện
- **Phân loại nguồn:**
  - Từ bảo trì: % doanh thu (ví dụ: 86%)
  - Từ đánh giá khảo sát: % doanh thu (ví dụ: 14%)
- **Phân tích chi tiết:**
  - **Bảo trì là nguồn cơ hội bán linh kiện lớn nhất và ổn định nhất:**
    - Hơn 8/10 đơn hàng linh kiện đến từ hoạt động bảo trì định kỳ
    - Cứ nơi nào có bảo trì → rất dễ phát sinh nhu cầu thay linh kiện
  - **Khách hàng tin tưởng đơn vị bảo trì → dễ ra quyết định mua linh kiện:**
    - Khi kỹ thuật đánh giá linh kiện hỏng hoặc xuống cấp, khách hàng thường tin và đồng ý thay thế
    - Chất lượng tư vấn kỹ thuật đang tạo ra doanh thu trực tiếp
    - Tiếp tục tận dụng niềm tin này sẽ tăng mạnh doanh thu linh kiện
  - **Công tác khảo sát, đánh giá độc lập chưa được khai thác mạnh:**
    - Chỉ 14% linh kiện xuất phát từ khảo sát → quá thấp
    - Đây là điểm nghẽn khiến sản lượng bán linh kiện chưa tăng trưởng mạnh
    - Cần khai thác được nguồn doanh thu tiềm năng từ đánh giá thiết bị

#### 5.3. Bảng Chi tiết Kinh doanh Linh kiện
- **Thông tin đơn hàng:**
  - Kinh doanh phụ trách (tên người/đội: Phan Chiến, Đỗ Viết Phạ, Nguyễn Đức Tiến, Nguyễn Thành Dương, Võ Văn Tý)
  - Tên công trình
  - Mã đơn hàng
  - Nguồn phát sinh linh kiện (Từ bảo trì / Đánh giá khảo sát)
  - Tên linh kiện (chi tiết từng linh kiện, ví dụ: Bo mạch hiển thị cửa tầng, Ắc quy 12V-7AH, Tụ đề 45µF, v.v.)
  - Giá trị Hợp đồng/Đơn hàng (VNĐ)
  - Thời gian ký Hợp đồng
- **Tình trạng đơn hàng (phân loại theo màu):**
  - **KH đồng ý (màu xanh):**
    - Đã thay thế
    - Đang chờ hàng về
    - Kế hoạch thay thế (ví dụ: tuần 1 tháng 12, khi nào bảo trì thì thay thế, kết hợp thay thế trong lần bảo trì tháng 1)
  - **Đã tư vấn đang xem xét (màu vàng):**
    - KH đang xem xét
    - KH đang trình lên giám đốc để duyệt
    - CĐT đang trình để duyệt chọn PA thay thế
    - Chờ CĐT duyệt
    - Đang chờ báo giá NSX
  - **Từ chối (màu đỏ):** Khách hàng từ chối mua
  - **Chưa có báo giá (màu cam):** Chưa có báo giá
- **Ghi chú chi tiết:**
  - Tình trạng cụ thể (đã thay thế, đang chờ hàng, kế hoạch thay thế, v.v.)
  - Lý do, vấn đề (giá cao, cần sửa chữa, đang trình duyệt, v.v.)
  - Kế hoạch thực hiện (tuần 1 tháng 12, dự kiến tuần 1/12, v.v.)
  - Các phương án thay thế (PA1, PA2, v.v.)
  - Thông tin đặc biệt (ví dụ: "kh phản hồi nhờ công ty xem xét bộ doorlock có sửa chữa được ko, vì giá cao")

#### 5.4. Hành động Cụ thể theo Bộ phận

**5.4.1. Bộ phận Kỹ thuật:**
- Đánh giá theo checklist trong biên bản bảo trì
- Căn cứ theo tiêu chuẩn cơ sở của Vilea để lập báo cáo kỹ thuật
- Đối với thiết bị đến thời điểm cần thay thế (có kèm hình ảnh)
- Mức độ rủi ro nếu không thay
- Không ép khách mua → chỉ đề xuất theo thực tế xuống cấp
- Sau khi có báo giá cần gửi ngay cho khách trong vòng 6 giờ

**5.4.2. Bộ phận Kế hoạch Bảo trì:**
- Nhắn tin theo dõi định kỳ sau bảo trì
- Gửi báo cáo kỹ thuật cho khách hàng

**5.4.3. Bộ phận Khảo sát:**
- Tổ chức khảo sát định kỳ miễn phí cho KH 06 tháng/lần
- Tạo nguồn phát sinh mới
- Chuẩn hóa quy trình, tài liệu đánh giá khảo sát
- Kỹ thuật bảo trì cũng có thể thực hiện được

**5.4.4. Bộ phận Báo giá, Mua hàng:**
- Chuẩn hóa tồn kho tối thiểu cho 10 linh kiện bán chạy
- Tránh tình trạng "KH đồng ý mà không có hàng"
- Rút ngắn thời gian báo giá NSX
- Tạo danh sách các linh kiện đã có giá
- Chỉ xin giá NSX cho linh kiện hiếm

**Nghiệp vụ:**
- Tính tỷ lệ chốt đơn hàng = (Số đơn hàng đã chốt / Số đơn hàng cần chốt) × 100%
- Phân loại nguồn phát sinh: Bảo trì, Đánh giá khảo sát
- Tính tỷ lệ doanh thu theo nguồn phát sinh
- Quản lý trạng thái đơn hàng:
  - KH đồng ý (với các trạng thái con: đã thay thế, đang chờ hàng, kế hoạch thay thế)
  - Đã tư vấn đang xem xét (với các trạng thái con: đang trình duyệt, chờ CĐT duyệt, chờ báo giá NSX)
  - Từ chối
  - Chưa có báo giá
- Theo dõi thời gian từ khi tư vấn đến khi gửi báo giá (mục tiêu: ≤ 6 giờ)
- Quản lý tồn kho linh kiện (10 linh kiện bán chạy)
- Quản lý danh sách linh kiện đã có giá (không cần xin giá NSX)
- Lập kế hoạch khảo sát định kỳ (06 tháng/lần)
- Gửi báo cáo kỹ thuật sau bảo trì
- Theo dõi và nhắc nhở định kỳ

---

## 🔑 NGHIỆP VỤ QUAN TRỌNG - QUẢN LÝ HỢP ĐỒNG

### Trạng thái hợp đồng theo thời gian:

1. **Sắp đến hạn** (120 ngày trước khi hết hạn)
   - Cần gửi hồ sơ chào giá
   - Tư vấn gói dịch vụ
   - Chuẩn bị thủ tục tái ký

2. **Đến hạn** (90 ngày trước khi hết hạn)
   - Cần hoàn thành ngay
   - Đảm bảo đúng tiến độ
   - Ưu tiên xử lý

3. **Quá hạn** (1-30 ngày sau khi hết hạn)
   - Hợp đồng đã hết hiệu lực
   - Cần xử lý khẩn cấp
   - Nguy cơ mất khách hàng

4. **Ngừng bảo trì và khó tiếp cận**
   - Khách hàng đã ngừng dịch vụ
   - Khó liên hệ, phản hồi
   - Cần theo dõi và phân tích nguyên nhân

### Quy trình nghiệp vụ:

- **Tháng 5-6:** Tư vấn, chào giá, lập kế hoạch
- **Tháng 9:** Xin ngân sách (kỳ 1)
- **Tháng 12:** Xin ngân sách (kỳ 2)
- **Theo dõi hàng tuần:** Tổng hợp danh sách, nhắc nhở liên tục

---

## 📊 CẤU TRÚC DỮ LIỆU CẦN THIẾT

### Bảng chính:

1. **elevators** - Thang máy
   - id, code (mã thang máy)
   - customer_id (khách hàng)
   - elevator_type (loại: dự án, gia đình, thuỷ lực, cáp kéo)
   - elevator_brand (hãng thang: NPEX, Vilea, Orona, Nippon, Lotus, Fujitec, Thyssenkrupp, An Vinh, HISA, Sakura, Bamboo, Depa-H, v.v.)
   - elevator_specs (thông số thang: tải trọng/tầng/tốc độ, ví dụ: 1600kg/5F/1.0)
   - project_name (tên công trình)
   - address (địa chỉ chi tiết)
   - province_city (tỉnh/thành phố)
   - contact_person (người liên hệ)
   - contact_phone (điện thoại liên hệ)
   - contract_company (công ty ký HĐ)
   - installation_date (ngày lắp đặt - để tính tuổi thọ)
   - handover_date (ngày bàn giao sử dụng)
   - warranty_start_date, warranty_end_date (bảo hành)
   - warranty_duration (thời gian bảo hành thiết bị - năm)
   - status (bảo hành, bàn giao tạm thời, bảo trì, chưa bàn giao, khách hàng hủy HĐ, ngừng bảo trì)
   - old_team_id (đội cũ)
   - current_team_id (đội hiện tại)
   - team_id (đội phụ trách từ T7.2025)
   - sales_person_id (người kinh doanh phụ trách)
   - identifier_id (mã định danh)
   - customer_code (MKH - mã khách hàng, ví dụ: NHN-BTHCM-01)
   - maintenance_frequency (tần suất làm: 01 tháng/lần, 02 tháng/lần, 03 tháng/lần, 04 tháng/lần)
   - service_package (gói: GS1, GS2, GS3, 03 tháng/2lần)
   - elevator_count (SL Thang - số lượng thang)
   - notes (ghi chú)
   - created_at, updated_at

2. **contracts** - Hợp đồng bảo trì
   - id, code
   - elevator_id (thang máy)
   - customer_id (khách hàng)
   - sales_person_id (người kinh doanh phụ trách)
   - service_package (GS1, GS2, GS3)
   - contract_value (giá trị hợp đồng - VNĐ)
   - start_date, end_date (thời hạn hợp đồng)
   - signed_date (ngày ký hợp đồng - nếu đã ký)
   - contract_status (sắp đến hạn, đến hạn, quá hạn, hiệu lực, hết hạn, ngừng)
   - contract_source (nguồn ký HĐ: đến hạn, sắp đến hạn, quá hạn, trước hạn, ngừng)
   - signing_status (đã ký, chưa ký, không ký, đã tặng)
   - notes (ghi chú - lý do chưa ký, tình trạng, v.v.)
   - old_contract_name (tên hợp đồng cũ - nếu đổi tên)
   - sales_method_id (phương thức bán)
   - lost_reason (lý do mất hợp đồng - nếu có)
   - lost_date (ngày mất hợp đồng)
   - is_gifted (đã tặng: true/false)
   - gifted_duration (thời gian tặng - ví dụ: 1 năm)
   - created_at, updated_at

3. **maintenance_teams** - Đội phụ trách
   - id, name (tên đội)
   - leader_name (tên trưởng đội, ví dụ: Đỗ Viết Phạ)
   - member_count (số thành viên)
   - created_at, updated_at

4. **maintenance_logs** - Nhật ký bảo trì
   - id
   - elevator_id (thang máy)
   - team_id (đội thực hiện)
   - maintenance_date (ngày bảo trì)
   - maintenance_type (định kỳ, sửa chữa, khẩn cấp)
   - description (mô tả)
   - created_at, updated_at

5. **maintenance_errors** - Lỗi bảo trì
   - id
   - elevator_id (thang máy)
   - customer_id (khách hàng)
   - maintenance_log_id (liên kết với nhật ký bảo trì)
   - **Thông tin thời gian:**
     - error_year (năm)
     - error_month (tháng)
     - error_week (tuần - ví dụ: Tuần 01 tháng 11)
     - error_day (ngày cụ thể - ví dụ: 11/3/2025)
     - reported_date (ngày báo lỗi)
     - resolved_date (ngày xử lý)
     - resolution_time_detail (thời gian xử lý chi tiết - ví dụ: "07h10 -11h30 ngày 04/11/2025", "15h40 đến 18h ngày 7/11/2025")
     - resolution_time_hours (thời gian xử lý tính bằng giờ - để tính toán)
   - **Thông tin lỗi:**
     - error_type (loại lỗi: thủy lực, cáp kéo, gia đình, dự án, đặc thù)
     - error_group (nhóm lỗi - chi tiết hơn)
     - reported_error (mô tả lỗi được báo cáo - ví dụ: "thang lỗi, out of service", "báo lỗi E56-103")
     - error_description (mô tả lỗi chi tiết)
     - error_code (mã lỗi nếu có - ví dụ: E56-103, E115, Reset faull 99, OverC CCI, v.v.)
     - cause_analysis (phân tích nguyên nhân chi tiết - hiện trạng, nguyên nhân)
     - solution_steps (các bước khắc phục - mô tả quá trình xử lý)
     - root_cause (nguyên nhân gốc rễ - tóm tắt)
   - **Thông tin xử lý:**
     - technician_name (tên người sửa - ví dụ: Nguyễn Văn Linh, Nguyễn Đình Hiệp, Trương Xuân Toàn)
     - team_responsible_id (đội phụ trách)
     - team_responsible_name (tên đội phụ trách - ví dụ: Nguyễn Văn Linh, Đỗ Viết Phạ, Phan Chiến)
     - permanent_solution (biện pháp xử lý triệt để)
     - permanent_solution_plan (kế hoạch xử lý triệt để)
     - is_resolved_completely (đã xử lý triệt để: true/false)
     - is_repeated_error (lỗi lặp lại: true/false - > 2 lỗi/tháng)
     - notes (ghi chú)
   - **Thông tin linh kiện:**
     - spare_parts_needed (linh kiện cần thay thế - tên linh kiện)
     - internal_quote_status (tình trạng báo giá nội bộ)
     - customer_quote_status (tình trạng báo giá cho khách)
     - customer_decision (kết quả: đồng ý/không đồng ý)
     - customer_decision_reason (lý do nếu không đồng ý)
     - order_value (giá trị đơn hàng - VNĐ)
     - replacement_status (tình trạng thay thế linh kiện)
   - **Đánh giá chuyên gia:**
     - expert_accuracy_assessment (đánh giá tính chính xác: Đúng/Sai)
     - expert_accuracy_details (chi tiết nếu Sai - sai ở đâu, như thế nào mới đúng)
     - technician_competence_assessment (đánh giá năng lực: Tốt/Trung Bình/Kém)
     - expert_recommendations (khuyến cáo - về thay thế linh kiện, rủi ro kỹ thuật, tình trạng khẩn cấp, v.v.)
     - expert_notes (ghi chú của chuyên gia)
   - **Kết quả:**
     - priority_level (mức ưu tiên: P1, P2, P3, P4 - P1 = cao nhất)
     - priority (độ ưu tiên: cao, trung bình, thấp - map từ priority_level)
   - created_at, updated_at

6. **consultation_logs** - Nhật ký tư vấn
   - id
   - elevator_id (thang máy)
   - customer_id (khách hàng)
   - consultation_date (ngày tư vấn)
   - consultation_type (tư vấn tái ký, tư vấn gói dịch vụ, v.v.)
   - content (nội dung tư vấn)
   - created_at, updated_at

7. **customers** - Khách hàng
   - id, name (tên khách hàng)
   - phone, email
   - address
   - contact_person (người liên hệ)
   - customer_type (dự án, gia đình)
   - status (active, inactive, hard_to_reach)
   - created_at, updated_at

8. **identifiers** - Mã định danh
   - id, code (mã định danh, ví dụ: 29A2-0031-01, 14C2-0002-01)
   - elevator_id (thang máy)
   - customer_code (mã KH - mã khách hàng, ví dụ: NHN-BTHCM-01, DHQN22-29)
   - owner_name (chủ sở hữu/công trình)
   - address (địa chỉ chi tiết)
   - maintenance_status (tình trạng bảo trì: bảo trì, bảo hành, bàn giao tạm thời, ngưng bảo trì, đang thực hiện lắp đặt)
   - print_month (tháng in mã định danh - có thể null nếu chưa in)
   - print_year (năm in - có thể null)
   - team_id (đội phụ trách)
   - attachment_status (tình trạng gắn: đã dán, chưa dán, không dán, kế hoạch dán)
   - attachment_time (thời gian dán: đã dán tháng X, Tháng X dán, v.v.)
   - cannot_attach_reason (nguyên nhân không dán được: KH không đồng ý, KH già không biết dùng, thang ngưng bảo trì, v.v.)
   - attachment_plan (kế hoạch dán: Tháng 11, 12, Ký lại HĐ bảo trì sẽ dán, v.v.)
   - description (mô tả)
   - created_at, updated_at

9. **warning_stickers** - Tem cảnh báo
   - id
   - elevator_id (thang máy)
   - sticker_code (mã tem)
   - location (vị trí dán)
   - stick_date (ngày dán)
   - expiry_date (ngày hết hạn)
   - status (active, expired, not_stuck, will_stick, cannot_stick)
   - cannot_stick_reason (lý do không dán được: khách hàng không đồng ý, đang ngưng bảo trì, v.v.)
   - notes (ghi chú)
   - created_at, updated_at

10. **sales_methods** - Phương thức bán
    - id, name (trực tiếp, online, đối tác, v.v.)
    - description
    - created_at, updated_at

11. **sales_persons** - Người kinh doanh phụ trách
    - id, name (tên người kinh doanh, ví dụ: Đỗ Viết Phạ, Phan Chiến, Võ Văn Tý)
    - team_id (đội phụ trách - có thể null nếu là người độc lập)
    - phone, email
    - is_project_specialist (chuyên dự án: true/false)
    - status (active, inactive)
    - created_at, updated_at

12. **contract_loss_history** - Lịch sử mất hợp đồng (5 năm)
    - id
    - contract_id (hợp đồng đã mất)
    - elevator_id (thang máy)
    - loss_year (năm mất: 2020-2025)
    - elevator_type (Thang GĐ, Thang DA)
    - loss_reason (lý do mất)
    - created_at, updated_at

13. **maintenance_monthly_history** - Lịch sử bảo trì theo tháng
    - id
    - elevator_id (thang máy)
    - year (năm: 2015-2025)
    - month (tháng: 1-12)
    - maintenance_day (số ngày thực hiện BT trong tháng - có thể null)
    - status (PL - phụ lục, KPL - không phụ lục, NGƯNG BẢO TRÌ, hoặc null)
    - notes (ghi chú đặc biệt cho tháng đó, ví dụ: "Tạm hoãn dịch covid 19", "Lụt việc làm bù tháng 4")
    - created_at, updated_at
    - Index: (elevator_id, year, month) để query nhanh

14. **maintenance_contracts** - Hợp đồng kỹ thuật và bảo trì
    - id
    - elevator_id (thang máy)
    - contract_number_kt (số HĐKT - số hợp đồng kỹ thuật)
    - contract_number_bt (số HĐ đang thực hiện - số hợp đồng bảo trì)
    - signed_date_kt (ngày ký HĐKT)
    - signed_date_bt (ngày thực hiện BT)
    - signed_month (tháng ký HĐ)
    - signed_year (năm ký HĐ)
    - expiry_date (ngày hết hạn BT)
    - expiry_month (tháng hết hạn)
    - expiry_year (năm hết hạn)
    - required_maintenance_count (số lần BT cần làm)
    - actual_maintenance_count (số lần BT thực tế)
    - remaining_maintenance_count (số lần còn phải làm)
    - created_at, updated_at

15. **spare_parts_orders** - Đơn hàng linh kiện
    - id
    - order_code (mã đơn hàng)
    - elevator_id (thang máy)
    - project_id (công trình - có thể null nếu không liên kết với thang cụ thể)
    - sales_person_id (người kinh doanh phụ trách)
    - source_type (nguồn phát sinh: bảo trì, đánh giá khảo sát)
    - order_value (giá trị đơn hàng - VNĐ)
    - signed_date (thời gian ký hợp đồng)
    - status (kh_dong_y, dang_xem_xet, tu_choi, chua_co_bao_gia)
    - status_detail (chi tiết trạng thái: đã thay thế, đang chờ hàng, kế hoạch thay thế, đang trình duyệt, v.v.)
    - notes (ghi chú chi tiết)
    - created_at, updated_at

16. **spare_parts_order_items** - Chi tiết linh kiện trong đơn hàng
    - id
    - order_id (đơn hàng)
    - spare_part_id (linh kiện)
    - spare_part_name (tên linh kiện - có thể nhập tự do nếu chưa có trong danh mục)
    - quantity (số lượng)
    - unit_price (đơn giá)
    - total_price (thành tiền)
    - replacement_plan (kế hoạch thay thế: tuần 1 tháng 12, khi nào bảo trì thì thay, v.v.)
    - replacement_status (trạng thái thay thế: chua_thay, dang_cho_hang, da_thay, ke_hoach)
    - notes (ghi chú)
    - created_at, updated_at

17. **spare_parts** - Danh mục linh kiện
    - id
    - code (mã linh kiện)
    - name (tên linh kiện)
    - category (loại: bo_mach, ac_quy, tu_de, doorlock, cam_bien, dong_co, v.v.)
    - brand (hãng: Vilea, Nippon, Orona, v.v.)
    - is_popular (là linh kiện bán chạy: true/false - 10 linh kiện bán chạy)
    - min_stock (tồn kho tối thiểu)
    - current_stock (tồn kho hiện tại)
    - has_price_list (đã có giá trong danh sách: true/false)
    - price (giá - có thể null nếu cần xin giá NSX)
    - created_at, updated_at

18. **spare_parts_surveys** - Khảo sát đánh giá linh kiện
    - id
    - elevator_id (thang máy)
    - survey_date (ngày khảo sát)
    - survey_type (loại: định kỳ 6 tháng, đánh giá độc lập, v.v.)
    - surveyor_id (người khảo sát)
    - technical_report (báo cáo kỹ thuật)
    - images (hình ảnh đính kèm)
    - risk_level (mức độ rủi ro nếu không thay: cao, trung bình, thấp)
    - recommendations (đề xuất)
    - created_at, updated_at

### Enum/Constants:

- **ElevatorType:** PROJECT (dự án), FAMILY (gia đình), HYDRAULIC (thuỷ lực), CABLE (cáp kéo)
- **ElevatorStatus:** WARRANTY (bảo hành), MAINTAINING (bảo trì), STOPPED (ngừng bảo trì)
- **ServicePackage:** GS1, GS2, GS3
- **ContractStatus:** UPCOMING (sắp đến hạn - 120 ngày), DUE (đến hạn - 90 ngày), OVERDUE (quá hạn), ACTIVE (hiệu lực), EXPIRED (hết hạn)
- **AgeGroup:** LESS_THAN_3 (dưới 3 năm), THREE_TO_FIVE (3-5 năm), MORE_THAN_5 (trên 5 năm), MORE_THAN_10 (trên 10 năm)
- **SparePartSourceType:** MAINTENANCE (từ bảo trì), SURVEY (từ đánh giá khảo sát)
- **SparePartOrderStatus:** CUSTOMER_APPROVED (KH đồng ý), UNDER_REVIEW (đã tư vấn đang xem xét), REJECTED (từ chối), NO_QUOTE (chưa có báo giá)
- **SparePartOrderStatusDetail:** REPLACED (đã thay thế), WAITING_STOCK (đang chờ hàng về), PLANNED (kế hoạch thay thế), PENDING_APPROVAL (đang trình duyệt), WAITING_QUOTE (chờ báo giá NSX)
- **ReplacementStatus:** NOT_REPLACED (chưa thay), WAITING_STOCK (đang chờ hàng), REPLACED (đã thay), PLANNED (kế hoạch)

---

## 🎨 GIAO DIỆN VÀ TRẢI NGHIỆM

- Dashboard tổng quan với biểu đồ
- 4 sheet báo cáo riêng biệt
- Bộ lọc theo thời gian, đội, trạng thái
- Xuất file Excel/PDF
- Cảnh báo hợp đồng sắp hết hạn
- Tìm kiếm và phân trang

