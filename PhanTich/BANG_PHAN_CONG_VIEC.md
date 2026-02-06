# BẢNG PHÂN CÔNG VIỆC - HỆ THỐNG BÁO CÁO BẢO TRÌ THANG MÁY

## 📋 TỔNG QUAN DỰ ÁN

**Tên dự án:** Hệ thống Báo cáo Bảo trì Thang máy  
**Mục tiêu:** Xây dựng hệ thống quản lý và báo cáo bảo trì thang máy với 4 module báo cáo chính  
**Công nghệ:** Botble CMS (Laravel)  
**Thời gian ước tính:** 6-8 tuần

---

## 👥 PHÂN CÔNG THEO VAI TRÒ

### 🎨 Frontend Developer (UI/UX)
### 🔧 Backend Developer (API & Logic)
### 🗄️ Database Developer (Database Design)
### 🧪 QA/Tester (Testing & Quality Assurance)

---

## 📅 PHASE 1: SETUP & DATABASE (Tuần 1-2)

### Task 1.1: Thiết kế Database Schema
**Người phụ trách:** Database Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 3 ngày  
**Mô tả:**
- Thiết kế ERD (Entity Relationship Diagram)
- Tạo migration cho các bảng:
  - elevators (thang máy)
  - contracts (hợp đồng)
  - maintenance_teams (đội phụ trách)
  - maintenance_logs (nhật ký bảo trì)
  - maintenance_errors (lỗi bảo trì)
  - consultation_logs (nhật ký tư vấn)
  - customers (khách hàng)
  - identifiers (mã định danh)
  - warning_stickers (tem cảnh báo)
  - sales_methods (phương thức bán)
  - contract_loss_history (lịch sử mất hợp đồng)
- Tạo enum/constants cho các trạng thái
- Tạo indexes cho các trường thường query
- Tạo foreign keys và relationships

**Deliverables:**
- ✅ ERD diagram
- ✅ Migration files
- ✅ Seeder files (dữ liệu mẫu)

**Dependencies:** Không

---

### Task 1.2: Tạo Models & Relationships
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 2 ngày  
**Mô tả:**
- Tạo Models cho tất cả các bảng
- Định nghĩa relationships (hasMany, belongsTo, etc.)
- Tạo Enums cho các trạng thái
- Tạo Scopes (wherePublished, whereActive, etc.)
- Tạo Accessors/Mutators nếu cần

**Deliverables:**
- ✅ Model files
- ✅ Enum classes
- ✅ Relationship methods

**Dependencies:** Task 1.1

---

### Task 1.3: Tạo Repositories
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 2 ngày  
**Mô tả:**
- Tạo Repository Interfaces
- Tạo Repository Implementations
- Implement các methods: get, find, create, update, delete
- Implement advancedGet với filters
- Implement applyBeforeExecuteQuery

**Deliverables:**
- ✅ Repository Interfaces
- ✅ Repository Implementations

**Dependencies:** Task 1.2

---

## 📅 PHASE 2: API DEVELOPMENT (Tuần 2-4)

### Task 2.1: API - Quản lý Thang máy (Elevators)
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 3 ngày  
**Mô tả:**
- API List thang máy (với filters: loại, trạng thái, đội phụ trách)
- API Detail thang máy
- API Create/Update/Delete thang máy
- API Tính tuổi thọ thang máy
- Validation & Error handling

**Endpoints:**
- `GET /api/elevators` - List
- `GET /api/elevators/{id}` - Detail
- `POST /api/elevators` - Create
- `PUT /api/elevators/{id}` - Update
- `DELETE /api/elevators/{id}` - Delete

**Deliverables:**
- ✅ ElevatorController
- ✅ ElevatorResource (List & Detail)
- ✅ ElevatorRequest (Validation)
- ✅ API Routes

**Dependencies:** Task 1.3

---

### Task 2.2: API - Quản lý Hợp đồng (Contracts)
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 4 ngày  
**Mô tả:**
- API List hợp đồng (với filters: trạng thái, gói dịch vụ, thời gian)
- API Detail hợp đồng
- API Create/Update/Delete hợp đồng
- API Tính trạng thái hợp đồng (sắp đến hạn, đến hạn, quá hạn)
- API Lưu lịch sử mất hợp đồng
- Validation & Error handling

**Endpoints:**
- `GET /api/contracts` - List
- `GET /api/contracts/{id}` - Detail
- `POST /api/contracts` - Create
- `PUT /api/contracts/{id}` - Update
- `DELETE /api/contracts/{id}` - Delete
- `GET /api/contracts/status/upcoming` - Sắp đến hạn
- `GET /api/contracts/status/due` - Đến hạn
- `GET /api/contracts/status/overdue` - Quá hạn

**Deliverables:**
- ✅ ContractController
- ✅ ContractResource (List & Detail)
- ✅ ContractRequest (Validation)
- ✅ Contract Status Service

**Dependencies:** Task 1.3

---

### Task 2.3: API - Quản lý Đội phụ trách (Teams)
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🟡 Trung bình  
**Thời gian:** 2 ngày  
**Mô tả:**
- API List đội phụ trách
- API Detail đội
- API Create/Update/Delete đội
- API Thống kê theo đội

**Endpoints:**
- `GET /api/teams` - List
- `GET /api/teams/{id}` - Detail
- `POST /api/teams` - Create
- `PUT /api/teams/{id}` - Update
- `DELETE /api/teams/{id}` - Delete
- `GET /api/teams/{id}/statistics` - Thống kê

**Deliverables:**
- ✅ TeamController
- ✅ TeamResource
- ✅ TeamRequest

**Dependencies:** Task 1.3

---

### Task 2.4: API - Quản lý Nhật ký Bảo trì (Maintenance Logs)
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🟡 Trung bình  
**Thời gian:** 2 ngày  
**Mô tả:**
- API List nhật ký bảo trì
- API Detail nhật ký
- API Create/Update/Delete nhật ký
- API Thống kê tần suất bảo trì

**Endpoints:**
- `GET /api/maintenance-logs` - List
- `GET /api/maintenance-logs/{id}` - Detail
- `POST /api/maintenance-logs` - Create
- `PUT /api/maintenance-logs/{id}` - Update
- `DELETE /api/maintenance-logs/{id}` - Delete

**Deliverables:**
- ✅ MaintenanceLogController
- ✅ MaintenanceLogResource
- ✅ MaintenanceLogRequest

**Dependencies:** Task 1.3

---

### Task 2.5: API - Quản lý Lỗi Bảo trì (Maintenance Errors)
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 3 ngày  
**Mô tả:**
- API List lỗi bảo trì (với filters: loại lỗi, tháng, đội, trạng thái)
- API Detail lỗi
- API Create/Update/Delete lỗi
- API Phân loại nhóm lỗi
- API Tính thời gian xử lý
- API Xác định lỗi lặp (nhiều hơn 2 lỗi/tháng)
- API Đánh dấu đã xử lý triệt để
- API Top 5 lỗi khắc phục lâu nhất
- API Top 5 thang có số lỗi nhiều nhất

**Endpoints:**
- `GET /api/maintenance-errors` - List
- `GET /api/maintenance-errors/{id}` - Detail
- `POST /api/maintenance-errors` - Create
- `PUT /api/maintenance-errors/{id}` - Update
- `DELETE /api/maintenance-errors/{id}` - Delete
- `GET /api/maintenance-errors/by-group` - Theo nhóm lỗi
- `GET /api/maintenance-errors/repeated` - Lỗi lặp
- `GET /api/maintenance-errors/top-5-longest-resolution` - Top 5 lỗi khắc phục lâu nhất
- `GET /api/maintenance-errors/top-5-elevators` - Top 5 thang có số lỗi nhiều nhất

**Deliverables:**
- ✅ MaintenanceErrorController
- ✅ MaintenanceErrorResource
- ✅ MaintenanceErrorRequest
- ✅ ErrorAnalysisService (Business logic)

**Dependencies:** Task 1.3

---

### Task 2.6: API - Quản lý Khách hàng (Customers)
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🟡 Trung bình  
**Thời gian:** 2 ngày  
**Mô tả:**
- API List khách hàng
- API Detail khách hàng
- API Create/Update/Delete khách hàng
- API Đánh dấu khó tiếp cận

**Endpoints:**
- `GET /api/customers` - List
- `GET /api/customers/{id}` - Detail
- `POST /api/customers` - Create
- `PUT /api/customers/{id}` - Update
- `DELETE /api/customers/{id}` - Delete

**Deliverables:**
- ✅ CustomerController
- ✅ CustomerResource
- ✅ CustomerRequest

**Dependencies:** Task 1.3

---

## 📅 PHASE 3: BÁO CÁO API (Tuần 4-5)

### Task 3.1: API Báo cáo Tổng quan (Sheet 1)
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 5 ngày  
**Mô tả:**
- API Thống kê phân loại thang máy (theo loại, trạng thái)
- API Thống kê theo gói dịch vụ (GS1, GS2, GS3)
- API Thống kê theo tuổi thọ (< 3 năm, 3-5 năm, > 5 năm, > 10 năm)
- API Thống kê theo đội phụ trách (số thang, số lượt bảo trì, tỉ lệ/người)
- API Thống kê thang máy đã mất bảo trì theo tuổi thọ
- API Lịch sử mất hợp đồng 5 năm (2020-2025)
- Tính toán tỉ lệ % cho tất cả các thống kê

**Endpoints:**
- `GET /api/reports/overview/classification` - Phân loại thang máy
- `GET /api/reports/overview/service-packages` - Theo gói dịch vụ
- `GET /api/reports/overview/age-groups` - Theo tuổi thọ
- `GET /api/reports/overview/teams` - Theo đội phụ trách
- `GET /api/reports/overview/lost-by-age` - Mất bảo trì theo tuổi thọ
- `GET /api/reports/overview/contract-loss-history` - Lịch sử mất hợp đồng

**Deliverables:**
- ✅ ReportOverviewController
- ✅ ReportOverviewService (Business logic)
- ✅ ReportOverviewResource

**Dependencies:** Task 2.1, Task 2.2, Task 2.3

---

### Task 3.2: API Báo cáo Chất lượng (Sheet 2)
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 6 ngày  
**Mô tả:**
- API Báo cáo lỗi thang theo tháng (tháng hiện tại, tháng trước, 2 tháng trước)
- API Tỷ lệ lỗi theo đội (số thang lỗi/tổng số thang, số lỗi/tổng số lượt bảo trì)
- API Phân loại lỗi theo loại thang (Thủy lực, Cáp kéo, Gia đình, Dự án)
- API Số thang bị lỗi lặp (nhiều hơn 2 lỗi/tháng)
- API Số thang chưa xử lý triệt để lỗi
- API Top 5 lỗi khắc phục lâu nhất
- API Top 5 thang có số lỗi nhiều nhất
- API Phân tích theo nguyên nhân lỗi (thủy lực, cáp kéo, gia đình, dự án)
- API Đánh giá các đội (điểm nóng, điểm mạnh, chất lượng)
- API Tần suất bảo trì (số lần/tháng/quý)
- API Đánh giá xử lý lỗi (thời gian xử lý trung bình)
- API Phản hồi từ khách hàng
- API Xu hướng chất lượng theo thời gian

**Endpoints:**
- `GET /api/reports/quality/monthly-errors` - Báo cáo lỗi theo tháng
- `GET /api/reports/quality/error-rates-by-team` - Tỷ lệ lỗi theo đội
- `GET /api/reports/quality/errors-by-elevator-type` - Lỗi theo loại thang
- `GET /api/reports/quality/repeated-errors` - Lỗi lặp
- `GET /api/reports/quality/unresolved-errors` - Lỗi chưa xử lý triệt để
- `GET /api/reports/quality/top-5-longest-resolution` - Top 5 lỗi khắc phục lâu nhất
- `GET /api/reports/quality/top-5-elevators-with-errors` - Top 5 thang có nhiều lỗi
- `GET /api/reports/quality/analysis-by-cause` - Phân tích theo nguyên nhân
- `GET /api/reports/quality/team-evaluation` - Đánh giá các đội
- `GET /api/reports/quality/frequency` - Tần suất bảo trì
- `GET /api/reports/quality/resolution-time` - Thời gian xử lý
- `GET /api/reports/quality/customer-feedback` - Phản hồi khách hàng
- `GET /api/reports/quality/trends` - Xu hướng

**Deliverables:**
- ✅ ReportQualityController
- ✅ ReportQualityService (Business logic phức tạp)
- ✅ ReportQualityResource
- ✅ ErrorAnalysisService (Phân tích lỗi)

**Dependencies:** Task 2.4, Task 2.5

---

### Task 3.3: API Báo cáo Kinh doanh (Sheet 3)
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 6 ngày  
**Mô tả:**
- API Bảng tổng hợp doanh số toàn công ty (từ tháng X đến ngày Y)
  - Số thang bảo trì trong kỳ ký được (phân loại Gia đình/Dự án)
  - Số thang sắp đến hạn phải ký HĐ (phân loại Gia đình/Dự án)
  - Tính giá trị hợp đồng (VNĐ)
- API Bảng tổng hợp thang chia theo từng đội
  - Số thang được giao, còn bảo trì, mất bảo trì
  - Số thang ký được/mất trong tháng báo cáo
  - Thang đến hạn phải ký HĐ (số lượng, đã ký, tỷ lệ %)
  - Thang sắp đến hạn, ký trước hạn, quá hạn
  - Thang ngừng bảo trì, khó tiếp cận
- API Bảng chi tiết tình hình kinh doanh bảo trì
  - Danh sách hợp đồng theo người kinh doanh
  - Thông tin: tên công trình, giá trị, thời gian ký/hết hạn
  - Tình trạng (Đã ký, Chưa ký, Không ký, Đã tặng)
  - Nguồn ký HĐ (Đến hạn, Sắp đến hạn, Quá hạn, Trước hạn, Ngừng)
  - Ghi chú chi tiết
- API Kế hoạch kinh doanh hợp đồng bảo trì (tháng tiếp theo)
  - Số lượng thang đã ngừng
  - Số lượng thang sắp đến hạn
- API Doanh số bảo trì (theo tháng/quý/năm)
- API Hợp đồng mất (không tái ký)
- API Hợp đồng cần xử lý (sắp đến hạn, đến hạn, quá hạn)
- API Phương thức bán (trực tiếp, online, đối tác)
- API Phân tích doanh số theo đội/người phụ trách
- API Xu hướng doanh số
- API Thuyết minh báo cáo (tổng quan, kết quả, đề xuất)

**Endpoints:**
- `GET /api/reports/business/company-revenue-summary` - Tổng hợp doanh số công ty
- `GET /api/reports/business/team-summary` - Tổng hợp theo đội
- `GET /api/reports/business/detailed-contracts` - Chi tiết hợp đồng
- `GET /api/reports/business/next-month-plan` - Kế hoạch tháng tiếp theo
- `GET /api/reports/business/revenue` - Doanh số
- `GET /api/reports/business/lost-contracts` - Hợp đồng mất
- `GET /api/reports/business/pending-contracts` - Hợp đồng cần xử lý
- `GET /api/reports/business/signing-rate` - Tỷ lệ ký được (%)
- `GET /api/reports/business/sales-methods` - Phương thức bán
- `GET /api/reports/business/by-teams` - Theo đội
- `GET /api/reports/business/by-sales-persons` - Theo người kinh doanh
- `GET /api/reports/business/trends` - Xu hướng
- `GET /api/reports/business/explanation` - Thuyết minh báo cáo

**Deliverables:**
- ✅ ReportBusinessController
- ✅ ReportBusinessService (Business logic phức tạp)
- ✅ ReportBusinessResource
- ✅ ContractAnalysisService (Phân tích hợp đồng)

**Dependencies:** Task 2.2, Task 2.3

---

### Task 3.4: API Báo cáo Hoạt động khác (Sheet 4)
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🟡 Trung bình  
**Thời gian:** 5 ngày  
**Mô tả:**
- API Số liệu tổng hợp mã định danh
  - Tổng đã in
  - Chưa dán, Đã dán, Không dán
  - Kế hoạch dán (Tháng 11, 12, Ký lại HĐ bảo trì sẽ dán)
  - Tính tỷ lệ các trạng thái
- API Số liệu tổng hợp tem dán cảnh báo
  - Tổng số thang dự án
  - Số thang đã dán
  - Số thang sẽ dán nốt trong tháng
  - Tính tỷ lệ dán tem
  - Ghi chú về lý do chưa dán
- API Bảng chi tiết quản lý mã định danh
  - ID, Mã định danh, Mã KH, Chủ sở hữu, Địa chỉ
  - Tình trạng bảo trì, Tháng in, Đội
  - Kết quả gắn mã định danh (Tình trạng, Thời gian, Nguyên nhân)
- API Bảng chi tiết danh sách thang với mã định danh
  - Thông tin đầy đủ: STT, mã định danh, MKH, tên công trình, địa chỉ, tỉnh/TP
  - Loại thang, thông số thang, đội phụ trách, KD phụ trách
  - Tình trạng dán tem
- API Bảng Quản lý Các Công trình Bảo trì (Chi tiết)
  - Thông tin đầy đủ công trình (tất cả các cột)
  - Thông tin hợp đồng (HĐKT, HĐBT, ngày ký, ngày hết hạn)
  - Thông tin bảo trì (số lần cần làm, thực tế, còn phải làm)
  - Tình trạng thang (bảo hành, bàn giao tạm thời, bảo trì, v.v.)
  - Lịch sử bảo trì theo tháng (từ 2015-2025)
  - Lọc và tìm kiếm theo nhiều tiêu chí
- API Lịch sử bảo trì theo tháng
  - Lấy lịch sử theo tháng/năm cụ thể
  - Lấy lịch sử theo khoảng thời gian
  - Tính toán số lần BT thực tế, còn phải làm
- API Danh sách mã định danh (với filters)
- API Tem dán cảnh báo (số lượng, vị trí, trạng thái, lý do không dán)
- API Nhật ký lỗi bảo trì (chi tiết)
- API Nhật ký tư vấn bảo trì (chi tiết)

**Endpoints:**
- `GET /api/reports/activities/identifier-summary` - Tổng hợp mã định danh
- `GET /api/reports/activities/identifiers-detail` - Bảng chi tiết quản lý mã định danh
- `GET /api/reports/activities/sticker-summary` - Tổng hợp tem dán
- `GET /api/reports/activities/elevators-with-identifiers` - Danh sách thang với mã định danh
- `GET /api/reports/activities/maintenance-works` - Bảng quản lý công trình bảo trì
- `GET /api/reports/activities/maintenance-works/{id}` - Chi tiết công trình
- `GET /api/reports/activities/maintenance-works/{id}/monthly-history` - Lịch sử theo tháng
- `GET /api/reports/activities/maintenance-works/{id}/monthly-history/{year}/{month}` - Lịch sử tháng cụ thể
- `GET /api/reports/activities/identifiers` - Mã định danh
- `GET /api/reports/activities/warning-stickers` - Tem cảnh báo
- `GET /api/reports/activities/sticker-progress` - Tiến độ dán tem
- `GET /api/reports/activities/cannot-stick-reasons` - Lý do không dán được
- `GET /api/reports/activities/cannot-attach-reasons` - Lý do không gắn mã định danh được
- `GET /api/reports/activities/error-logs` - Nhật ký lỗi
- `GET /api/reports/activities/consultation-logs` - Nhật ký tư vấn

**Deliverables:**
- ✅ ReportActivityController
- ✅ ReportActivityService
- ✅ ReportActivityResource
- ✅ StickerManagementService (Quản lý tem dán)
- ✅ MaintenanceHistoryService (Quản lý lịch sử bảo trì)

**Dependencies:** Task 2.1, Task 2.4, Task 2.5

---

### Task 3.5: API Báo cáo Kinh doanh Linh kiện
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🟡 Trung bình  
**Thời gian:** 5 ngày  
**Mô tả:**
- API Tổng hợp tình hình kinh doanh linh kiện
  - Tỷ lệ chốt đơn hàng (số đơn đã chốt / số đơn cần chốt)
  - Thống kê công trình (cần tư vấn, đã chốt, đang tư vấn, từ chối, chưa có báo giá)
  - Đánh giá và nhận xét
- API Phân tích nguồn phát sinh linh kiện
  - Tỷ lệ doanh thu từ bảo trì
  - Tỷ lệ doanh thu từ đánh giá khảo sát
  - Phân tích chi tiết
- API Bảng chi tiết kinh doanh linh kiện
  - Danh sách đơn hàng với filters
  - Thông tin đầy đủ: công trình, mã đơn, nguồn phát sinh, linh kiện, giá trị, tình trạng
  - Phân loại theo màu (KH đồng ý, đang xem xét, từ chối, chưa có báo giá)
  - Ghi chú chi tiết
- API Quản lý đơn hàng linh kiện (CRUD)
- API Quản lý danh mục linh kiện
- API Quản lý tồn kho (10 linh kiện bán chạy)
- API Theo dõi thời gian gửi báo giá (mục tiêu ≤ 6 giờ)
- API Quản lý khảo sát đánh giá linh kiện

**Endpoints:**
- `GET /api/reports/spare-parts/summary` - Tổng hợp tình hình
- `GET /api/reports/spare-parts/source-analysis` - Phân tích nguồn phát sinh
- `GET /api/reports/spare-parts/orders` - Danh sách đơn hàng
- `GET /api/reports/spare-parts/orders/{id}` - Chi tiết đơn hàng
- `GET /api/reports/spare-parts/quote-time` - Thời gian gửi báo giá
- `GET /api/spare-parts/orders` - Quản lý đơn hàng (CRUD)
- `GET /api/spare-parts` - Danh mục linh kiện
- `GET /api/spare-parts/popular` - 10 linh kiện bán chạy
- `GET /api/spare-parts/inventory` - Tồn kho
- `GET /api/spare-parts/surveys` - Khảo sát đánh giá

**Deliverables:**
- ✅ ReportSparePartController
- ✅ ReportSparePartService
- ✅ ReportSparePartResource
- ✅ SparePartOrderController
- ✅ SparePartOrderService
- ✅ SparePartManagementService

**Dependencies:** Task 2.1, Task 2.2

---

## 📅 PHASE 4: FRONTEND DEVELOPMENT (Tuần 5-7)

### Task 4.1: UI - Dashboard Tổng quan
**Người phụ trách:** Frontend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 3 ngày  
**Mô tả:**
- Thiết kế layout dashboard
- Hiển thị các thống kê tổng quan
- Biểu đồ (Chart.js hoặc tương tự)
- Cards hiển thị số liệu
- Responsive design

**Components:**
- DashboardLayout
- StatCard
- ChartComponent
- FilterBar

**Deliverables:**
- ✅ Dashboard page
- ✅ Stat cards
- ✅ Charts integration

**Dependencies:** Task 3.1

---

### Task 4.2: UI - Báo cáo Tổng quan (Sheet 1)
**Người phụ trách:** Frontend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 5 ngày  
**Mô tả:**
- Bảng thống kê phân loại thang máy
- Bảng thống kê theo gói dịch vụ
- Bảng thống kê theo tuổi thọ
- Bảng thống kê theo đội phụ trách
- Bảng thống kê mất bảo trì
- Bảng lịch sử mất hợp đồng 5 năm
- Bộ lọc theo thời gian
- Xuất Excel/PDF

**Components:**
- ReportOverviewPage
- ClassificationTable
- ServicePackageTable
- AgeGroupTable
- TeamStatisticsTable
- ContractLossHistoryTable
- ExportButton

**Deliverables:**
- ✅ Report Overview page
- ✅ All tables
- ✅ Export functionality

**Dependencies:** Task 3.1

---

### Task 4.3: UI - Báo cáo Chất lượng (Sheet 2)
**Người phụ trách:** Frontend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 6 ngày  
**Mô tả:**
- **Báo cáo Lỗi Thang theo Tháng:**
  - Bảng thông tin chung (tên đội, số thang bảo trì, số lượt bảo trì, tỷ lệ lỗi)
  - So sánh 3 tháng (tháng hiện tại, tháng trước, 2 tháng trước)
  - Bảng phân loại lỗi theo loại thang (Thủy lực, Cáp kéo, Gia đình, Dự án)
  - Bảng đặc thù lỗi (lỗi lặp, chưa xử lý triệt để)
  - Danh sách Top 5 lỗi khắc phục lâu nhất
  - Danh sách Top 5 thang có số lỗi nhiều nhất
- **Phân tích Số liệu Báo cáo:**
  - Nhận xét chung (điểm nóng, điểm mạnh)
  - Phân tích theo nguyên nhân lỗi (thủy lực, cáp kéo, gia đình, dự án)
  - Số thang bị lỗi lặp & Top 5 lỗi
  - Đánh giá chung các đội
  - Kết luận chung
- Bảng tần suất bảo trì
- Bảng đánh giá xử lý lỗi
- Bảng phản hồi khách hàng
- Biểu đồ xu hướng chất lượng
- Bộ lọc theo tháng, đội, loại thang
- Xuất file Excel/PDF

**Components:**
- ReportQualityPage
- MonthlyErrorReportTable (Báo cáo lỗi theo tháng)
- ErrorRateByTeamTable (Tỷ lệ lỗi theo đội)
- ErrorByElevatorTypeTable (Lỗi theo loại thang)
- RepeatedErrorTable (Lỗi lặp)
- Top5ErrorsTable (Top 5 lỗi)
- Top5ElevatorsTable (Top 5 thang)
- ErrorAnalysisSection (Phân tích số liệu)
- TeamEvaluationSection (Đánh giá đội)
- FrequencyTable
- ResolutionTimeTable
- CustomerFeedbackTable
- QualityTrendChart
- MonthComparisonChart (So sánh 3 tháng)

**Deliverables:**
- ✅ Report Quality page
- ✅ All tables & charts
- ✅ Export functionality
- ✅ Month comparison view
- ✅ Error analysis sections

**Dependencies:** Task 3.2

---

### Task 4.4: UI - Báo cáo Kinh doanh (Sheet 3)
**Người phụ trách:** Frontend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 4 ngày  
**Mô tả:**
- Bảng doanh số bảo trì
- Bảng hợp đồng mất
- Bảng hợp đồng cần xử lý (cảnh báo màu)
- Bảng phương thức bán
- Bảng phân tích theo đội
- Biểu đồ xu hướng doanh số
- Bộ lọc và xuất file

**Components:**
- ReportBusinessPage
- RevenueTable
- LostContractsTable
- PendingContractsTable (với cảnh báo)
- SalesMethodTable
- TeamRevenueTable
- RevenueTrendChart

**Deliverables:**
- ✅ Report Business page
- ✅ All tables & charts
- ✅ Export functionality

**Dependencies:** Task 3.3

---

### Task 4.5: UI - Báo cáo Hoạt động khác (Sheet 4)
**Người phụ trách:** Frontend Developer  
**Ưu tiên:** 🟡 Trung bình  
**Thời gian:** 6 ngày  
**Mô tả:**
- **Số liệu tổng hợp mã định danh:**
  - Cards hiển thị: Tổng đã in, Chưa dán, Đã dán, Không dán
  - Kế hoạch dán: Tháng 11, 12; Ký lại HĐ bảo trì sẽ dán
  - Tính tỷ lệ các trạng thái (%)
  - Màu sắc phân biệt trạng thái
- **Số liệu tổng hợp tem dán cảnh báo:**
  - Cards hiển thị: Tổng số thang dự án, Số thang đã dán, Số thang sẽ dán
  - Tính tỷ lệ dán tem (%)
  - Hiển thị ghi chú về lý do chưa dán
- **Bảng chi tiết danh sách thang với mã định danh:**
  - Cột: STT, Mã định danh, MKH, Tên công trình, Địa chỉ, Tỉnh/TP
  - Loại thang, Thông số thang, Đội phụ trách, KD phụ trách
  - Tình trạng dán (màu sắc phân biệt)
  - Bộ lọc theo đội, loại thang, tình trạng dán
- **Bảng Quản lý Các Công trình Bảo trì (Chi tiết):**
  - Hiển thị đầy đủ thông tin công trình (tất cả các cột)
  - Thông tin hợp đồng (HĐKT, HĐBT, ngày ký, ngày hết hạn)
  - Thông tin bảo trì (số lần cần làm, thực tế, còn phải làm)
  - Tình trạng thang với màu sắc phân biệt
  - **Lịch sử bảo trì theo tháng (2015-2025):**
    - Hiển thị dạng bảng với 132 cột (11 năm × 12 tháng)
    - Màu sắc phân biệt: PL (phụ lục), KPL (không phụ lục), NGƯNG BẢO TRÌ
    - Hiển thị số ngày thực hiện BT
    - Tooltip hiển thị ghi chú đặc biệt
    - Có thể scroll ngang để xem toàn bộ lịch sử
    - Có thể filter theo năm
    - Có thể export toàn bộ hoặc theo năm
  - Bộ lọc và tìm kiếm mạnh mẽ
  - Phân trang (do dữ liệu lớn)
- **Bảng chi tiết quản lý mã định danh:**
  - Cột: ID, Mã định danh, Mã KH, Chủ sở hữu, Địa chỉ
  - Tình trạng bảo trì, Tháng in, Đội
  - Kết quả gắn mã định danh: Tình trạng (màu sắc), Thời gian, Nguyên nhân (tooltip)
  - Bộ lọc theo: tình trạng gắn, tình trạng bảo trì, đội, tháng in
- **Bảng mã định danh** (với filters)
- **Bảng tem cảnh báo** (số lượng, vị trí, trạng thái, lý do không dán)
- **Bảng nhật ký lỗi bảo trì** (chi tiết)
- **Bảng nhật ký tư vấn** (chi tiết)
- Bộ lọc theo thời gian, đội, loại thang, tình trạng
- Xuất file Excel/PDF (hỗ trợ export bảng lớn với lịch sử)

**Components:**
- ReportActivityPage
- IdentifierSummaryCards (Tổng hợp mã định danh)
- IdentifierDetailTable (Bảng chi tiết quản lý mã định danh)
- StickerSummaryCards (Tổng hợp tem dán)
- ElevatorWithIdentifierTable (Danh sách thang với mã định danh)
- MaintenanceWorkManagementTable (Bảng quản lý công trình - chính)
- MaintenanceMonthlyHistoryTable (Lịch sử bảo trì theo tháng - sub-table)
- MonthlyHistoryCell (Cell hiển thị từng tháng với màu sắc)
- IdentifierTable
- WarningStickerTable
- ErrorLogTable
- ConsultationLogTable
- StickerProgressChart (Biểu đồ tiến độ dán tem)

**Deliverables:**
- ✅ Report Activity page
- ✅ All tables & cards
- ✅ Export functionality (hỗ trợ export bảng lớn)
- ✅ Identifier summary & detail section (Quản lý mã định danh)
- ✅ Sticker summary section
- ✅ Maintenance work management với lịch sử theo tháng
- ✅ Horizontal scroll cho lịch sử 11 năm

**Dependencies:** Task 3.4

---

### Task 4.6: UI - Báo cáo Kinh doanh Linh kiện
**Người phụ trách:** Frontend Developer  
**Ưu tiên:** 🟡 Trung bình  
**Thời gian:** 5 ngày  
**Mô tả:**
- **Tổng hợp tình hình kinh doanh linh kiện:**
  - Cards hiển thị: Tỷ lệ chốt đơn hàng (%), Tổng số công trình cần tư vấn, đã chốt, đang tư vấn, từ chối, chưa có báo giá
  - Đánh giá và nhận xét (màu sắc phân biệt mức độ)
- **Phân tích nguồn phát sinh linh kiện:**
  - Biểu đồ tròn hiển thị tỷ lệ % (Bảo trì vs Đánh giá khảo sát)
  - Phân tích chi tiết với các điểm chính
- **Bảng chi tiết kinh doanh linh kiện:**
  - Cột: Kinh doanh phụ trách, Tên công trình, Mã đơn hàng, Nguồn phát sinh, Tên linh kiện, Giá trị, Thời gian ký, Tình trạng
  - Phân loại theo màu:
    - KH đồng ý (màu xanh) - với trạng thái con: đã thay thế, đang chờ hàng, kế hoạch thay thế
    - Đã tư vấn đang xem xét (màu vàng) - với trạng thái con: đang trình duyệt, chờ CĐT duyệt, chờ báo giá NSX
    - Từ chối (màu đỏ)
    - Chưa có báo giá (màu cam)
  - Hiển thị ghi chú chi tiết (tooltip hoặc expand row)
  - Bộ lọc theo: nguồn phát sinh, tình trạng, kinh doanh phụ trách, thời gian
- **Quản lý đơn hàng linh kiện:**
  - Form thêm/sửa đơn hàng
  - Quản lý chi tiết linh kiện trong đơn hàng
  - Theo dõi thời gian gửi báo giá (cảnh báo nếu > 6 giờ)
- **Quản lý danh mục linh kiện:**
  - Danh sách linh kiện
  - Quản lý 10 linh kiện bán chạy
  - Quản lý tồn kho
  - Danh sách linh kiện đã có giá
- Bộ lọc và tìm kiếm
- Xuất file Excel/PDF

**Components:**
- ReportSparePartPage
- SparePartSummaryCards (Tổng hợp)
- SparePartSourceChart (Biểu đồ nguồn phát sinh)
- SparePartOrderTable (Bảng chi tiết đơn hàng)
- SparePartOrderForm (Form quản lý đơn hàng)
- SparePartManagementTable (Danh mục linh kiện)
- SparePartInventoryTable (Tồn kho)
- StatusBadge (Badge màu sắc cho trạng thái)

**Deliverables:**
- ✅ Report Spare Part page
- ✅ All tables & cards & charts
- ✅ Export functionality
- ✅ Order management forms
- ✅ Color-coded status system

**Dependencies:** Task 3.5

---

### Task 4.7: UI - Quản lý Thang máy
**Người phụ trách:** Frontend Developer  
**Ưu tiên:** 🟡 Trung bình  
**Thời gian:** 3 ngày  
**Mô tả:**
- Danh sách thang máy (với filters)
- Form thêm/sửa thang máy
- Chi tiết thang máy
- Tính tuổi thọ tự động
- Validation form

**Components:**
- ElevatorListPage
- ElevatorForm
- ElevatorDetailPage
- ElevatorFilters

**Deliverables:**
- ✅ Elevator management pages
- ✅ Forms & validation

**Dependencies:** Task 2.1

---

### Task 4.8: UI - Quản lý Hợp đồng
**Người phụ trách:** Frontend Developer  
**Ưu tiên:** 🟡 Trung bình  
**Thời gian:** 4 ngày  
**Mô tả:**
- Danh sách hợp đồng (với filters)
- Form thêm/sửa hợp đồng
- Chi tiết hợp đồng
- Cảnh báo trạng thái (sắp đến hạn, đến hạn, quá hạn)
- Validation form

**Components:**
- ContractListPage
- ContractForm
- ContractDetailPage
- ContractFilters
- ContractStatusBadge

**Deliverables:**
- ✅ Contract management pages
- ✅ Forms & validation
- ✅ Status warnings

**Dependencies:** Task 2.2

---

## 📅 PHASE 5: TESTING & OPTIMIZATION (Tuần 7-8)

### Task 5.1: Unit Testing
**Người phụ trách:** QA/Tester + Backend Developer  
**Ưu tiên:** 🟡 Trung bình  
**Thời gian:** 3 ngày  
**Mô tả:**
- Viết unit tests cho Models
- Viết unit tests cho Services
- Viết unit tests cho Repositories
- Coverage > 70%

**Deliverables:**
- ✅ Unit test files
- ✅ Test coverage report

**Dependencies:** Task 2.1 - Task 2.6

---

### Task 5.2: API Testing
**Người phụ trách:** QA/Tester  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 4 ngày  
**Mô tả:**
- Test tất cả API endpoints
- Test validation
- Test error handling
- Test pagination
- Test filters
- Test authentication (nếu có)

**Deliverables:**
- ✅ API test cases
- ✅ Test results report

**Dependencies:** Task 2.1 - Task 3.4

---

### Task 5.3: Integration Testing
**Người phụ trách:** QA/Tester  
**Ưu tiên:** 🟡 Trung bình  
**Thời gian:** 2 ngày  
**Mô tả:**
- Test tích hợp Frontend - Backend
- Test luồng nghiệp vụ hoàn chỉnh
- Test tính toán tỉ lệ, thống kê
- Test xuất file Excel/PDF

**Deliverables:**
- ✅ Integration test cases
- ✅ Test results report

**Dependencies:** Task 4.1 - Task 4.7

---

### Task 5.4: Performance Optimization
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🟡 Trung bình  
**Thời gian:** 2 ngày  
**Mô tả:**
- Optimize queries (N+1 problem)
- Add indexes nếu cần
- Cache các báo cáo thường dùng
- Optimize API response time

**Deliverables:**
- ✅ Optimized queries
- ✅ Cache implementation
- ✅ Performance report

**Dependencies:** Task 3.1 - Task 3.4

---

### Task 5.5: Bug Fixing
**Người phụ trách:** Tất cả team  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 3 ngày  
**Mô tả:**
- Fix các bugs phát hiện trong testing
- Fix UI/UX issues
- Fix calculation errors
- Fix validation issues

**Deliverables:**
- ✅ Bug fix list
- ✅ Fixed issues

**Dependencies:** Task 5.1 - Task 5.4

---

## 📅 PHASE 6: DEPLOYMENT & DOCUMENTATION (Tuần 8)

### Task 6.1: Documentation
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🟢 Thấp  
**Thời gian:** 2 ngày  
**Mô tả:**
- API Documentation (Swagger/Postman)
- User Manual
- Technical Documentation
- Database Schema Documentation

**Deliverables:**
- ✅ API docs
- ✅ User manual
- ✅ Technical docs

**Dependencies:** Tất cả tasks

---

### Task 6.2: Deployment
**Người phụ trách:** Backend Developer  
**Ưu tiên:** 🔴 Cao  
**Thời gian:** 2 ngày  
**Mô tả:**
- Setup production environment
- Deploy database
- Deploy backend API
- Deploy frontend
- Setup monitoring

**Deliverables:**
- ✅ Production deployment
- ✅ Environment setup

**Dependencies:** Task 5.5

---

## 📊 TỔNG KẾT

### Thời gian ước tính:
- **Phase 1:** 7 ngày
- **Phase 2:** 16 ngày (+1 ngày cho Task 2.5)
- **Phase 3:** 26 ngày (+2 ngày cho Task 3.2, +2 ngày cho Task 3.3, +1 ngày cho Task 3.4, +5 ngày cho Task 3.5)
- **Phase 4:** 32 ngày (+2 ngày cho Task 4.3, +2 ngày cho Task 4.5, +5 ngày cho Task 4.6)
- **Phase 5:** 14 ngày
- **Phase 6:** 4 ngày
- **Tổng:** ~99 ngày làm việc (~14 tuần)

### Phân bổ công việc:
- **Backend Developer:** ~59 ngày (+5 ngày cho báo cáo lỗi, +2 ngày cho báo cáo kinh doanh, +1 ngày cho báo cáo hoạt động, +5 ngày cho báo cáo linh kiện)
- **Frontend Developer:** ~32 ngày (+2 ngày cho UI báo cáo lỗi, +2 ngày cho UI báo cáo hoạt động với lịch sử theo tháng, +5 ngày cho UI báo cáo linh kiện)
- **Database Developer:** ~3 ngày
- **QA/Tester:** ~8 ngày

### Rủi ro và lưu ý:
- ⚠️ Tính toán tỉ lệ % phức tạp, cần test kỹ (đặc biệt báo cáo lỗi và báo cáo kinh doanh)
- ⚠️ **Dữ liệu rất lớn** - Bảng quản lý công trình bảo trì có lịch sử 11 năm (132 tháng × số lượng thang) → cần optimize database và pagination
- ⚠️ **Performance UI** - Hiển thị bảng với 132+ cột có thể rất chậm → cần virtual scrolling hoặc lazy loading
- ⚠️ **Export Excel** - Export bảng lớn với lịch sử 11 năm có thể mất nhiều thời gian → cần xử lý background job
- ⚠️ Cần đồng bộ với business logic nghiệp vụ
- ⚠️ Cần xác nhận lại các công thức tính toán với khách hàng
- ⚠️ Logic xác định lỗi lặp (> 2 lỗi/tháng) cần test kỹ
- ⚠️ Báo cáo lỗi theo tháng có nhiều công thức tính tỉ lệ phức tạp
- ⚠️ Phân tích nguyên nhân lỗi cần business rules rõ ràng
- ⚠️ Báo cáo kinh doanh có nhiều trạng thái hợp đồng phức tạp (đã ký, chưa ký, không ký, đã tặng)
- ⚠️ Quản lý ghi chú hợp đồng cần lưu trữ đầy đủ và có thể tìm kiếm
- ⚠️ Báo cáo tem dán cảnh báo cần phân biệt rõ thang dự án và thang gia đình
- ⚠️ Lý do không dán tem cần được phân loại và quản lý tốt
- ⚠️ **Lịch sử bảo trì theo tháng** - Cần xử lý các trường hợp đặc biệt: PL, KPL, NGƯNG BẢO TRÌ, số ngày, ghi chú
- ⚠️ **Dữ liệu thiếu** - Năm 2020 trở về trước miền Nam không có dữ liệu, cần xử lý hiển thị phù hợp
- ⚠️ **Dữ liệu COVID** - Năm 2021 có giãn cách, cần đánh dấu và xử lý đặc biệt
- ⚠️ **Module Kinh doanh Linh kiện** - Cần quản lý thời gian gửi báo giá (mục tiêu ≤ 6 giờ), cần cảnh báo tự động
- ⚠️ **Quản lý tồn kho linh kiện** - Cần theo dõi 10 linh kiện bán chạy, cảnh báo khi hết hàng
- ⚠️ **Phân loại trạng thái đơn hàng** - Nhiều trạng thái con phức tạp, cần UI rõ ràng với màu sắc

---

## ✅ CHECKLIST HOÀN THÀNH

- [ ] Phase 1: Setup & Database
- [ ] Phase 2: API Development
- [ ] Phase 3: Báo cáo API
- [ ] Phase 4: Frontend Development
- [ ] Phase 5: Testing & Optimization
- [ ] Phase 6: Deployment & Documentation

