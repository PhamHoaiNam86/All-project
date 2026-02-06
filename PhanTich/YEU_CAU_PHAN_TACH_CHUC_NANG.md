# YÊU CẦU PHÂN TÁCH CHỨC NĂNG ADMIN VÀ KINH DOANH

## 📋 DANH MỤC CHỨC NĂNG ADMIN

### 1. Thống kê hệ thống - Dashboard
- Hiển thị các thống kê tổng quát về hệ thống
- Báo cáo tổng hợp

### 2. Quản lý Tài khoản
- Tạo tài khoản
- Cập nhật tài khoản
- Phê duyệt tài khoản

### 3. Quản lý Thang máy
- Phê duyệt thang máy
- Cấp mã định danh thang máy

### 4. Quản lý Doanh nghiệp
- Phê duyệt doanh nghiệp
- Cấp tài khoản Doanh nghiệp

### 5. Quản lý Kỹ thuật viên
- Phê duyệt kỹ thuật viên
- Cấp tài khoản Kỹ thuật viên
- Có thể tích hợp module Chứng chỉ đào tạo

### 6. Quản lý nền tảng vận hành
- Tạo và Chuẩn hóa các Danh mục:
  - Thang máy
  - Linh kiện
  - Đối tượng phù hợp với yêu cầu vận hành hệ thống quản trị

---

## 🔄 PHÂN TÁCH CHỨC NĂNG KINH DOANH RA KHỎI ADMIN

### Nguyên tắc phân tách:
- **Admin chỉ quản lý về mặt thủ tục / phê duyệt đăng ký / thống kê tổng quát**
- **Tài khoản Doanh nghiệp là tài khoản phía người dùng** (giống Kỹ thuật viên, Chủ sở hữu)

### Chuyển đổi chức năng:
1. **Chuyển tính năng Kinh doanh sang tài khoản Doanh nghiệp**
   - Tất cả các chức năng liên quan đến kinh doanh sẽ được chuyển từ Admin sang tài khoản Doanh nghiệp
   
2. **Hoạt động của Gama Service chuyển sang tài khoản Doanh nghiệp**
   - Các hoạt động vận hành, quản lý dịch vụ của Gama Service sẽ được thực hiện bởi tài khoản Doanh nghiệp

---

## 📝 GHI CHÚ

- Admin tập trung vào quản lý hệ thống, phê duyệt và thống kê
- Doanh nghiệp tự quản lý các hoạt động kinh doanh của mình
- Phân quyền rõ ràng giữa Admin và Doanh nghiệp


