# 💳 HƯỚNG DẪN TÍCH HỢP VNPAY

## ✅ Đã Hoàn Thành

Hệ thống đã được tích hợp VNPay thành công với:
- ✅ Cấu hình VNPay Sandbox
- ✅ Library xử lý VNPay
- ✅ Payment Controller
- ✅ Giao diện chọn phương thức thanh toán
- ✅ Xử lý callback từ VNPay
- ✅ Cập nhật trạng thái đơn hàng

---

## 🔧 Cấu Hình

Thông tin VNPay đã được cấu hình trong `appsettings.json`:

```json
{
  "VnPay": {
    "TmnCode": "GO7OHQFB",
    "HashSecret": "SGBMNG4ESY98MTMZYN3I75YEMEKM9MV6",
    "PaymentUrl": "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html",
    "ReturnUrl": "http://localhost:5000/Payment/VnPayReturn"
  }
}
```

**⚠️ LƯU Ý:** Nếu bạn đổi port, nhớ sửa `ReturnUrl` cho đúng!

---

## 📊 Cập Nhật Database

### Cách 1: Chạy Script Update (KHUYÊN DÙNG)

1. Mở SSMS
2. Mở file: `Database/UPDATE_VNPAY.sql`
3. Nhấn **F5** để chạy
4. ✅ Xong!

Script này sẽ thêm các cột:
- `PaymentMethod` - Phương thức thanh toán (0=COD, 1=VNPay)
- `PaymentStatus` - Trạng thái thanh toán (0=Pending, 1=Paid, 2=Failed)
- `PaymentTransactionId` - Mã giao dịch VNPay
- `PaymentDate` - Ngày thanh toán

### Cách 2: Dùng Migration (Nếu dùng EF Core)

```bash
dotnet ef migrations add AddVNPayPayment
dotnet ef database update
```

---

## 🎯 Luồng Thanh Toán VNPay

### Bước 1: Khách hàng đặt hàng
1. Thêm sản phẩm vào giỏ hàng
2. Click "Thanh toán"
3. Nhập thông tin giao hàng
4. **Chọn "Thanh toán qua VNPay"**
5. Click "Xác nhận đặt hàng"

### Bước 2: Chuyển đến VNPay
- Hệ thống tạo đơn hàng với status: `Pending`
- Tự động redirect đến trang thanh toán VNPay
- Khách hàng thấy form thanh toán của VNPay

### Bước 3: Thanh toán trên VNPay Sandbox
**Thông tin test VNPay Sandbox:**

**Thẻ ATM (Domestic):**
- Ngân hàng: NCB
- Số thẻ: `9704198526191432198`
- Tên chủ thẻ: `NGUYEN VAN A`
- Ngày phát hành: `07/15`
- Mật khẩu OTP: `123456`

**Thẻ quốc tế (International):**
- Số thẻ: `4456530000001005`
- Tên: `NGUYEN VAN A`
- Ngày hết hạn: `12/25`
- CVV: `123`

### Bước 4: VNPay xử lý
- VNPay kiểm tra thẻ
- Khách nhập OTP
- VNPay xác nhận thanh toán

### Bước 5: Callback về hệ thống
- VNPay redirect về: `/Payment/VnPayReturn`
- Hệ thống kiểm tra chữ ký
- **Nếu thành công:**
  - PaymentStatus = `Paid` ✅
  - OrderStatus = `Confirmed`
  - Lưu mã giao dịch VNPay
  - Hiện thông báo: "Thanh toán thành công!"
- **Nếu thất bại:**
  - PaymentStatus = `Failed` ❌
  - Hiện thông báo: "Thanh toán thất bại!"

---

## 🧪 Test VNPay Sandbox

### Test Case 1: Thanh toán thành công

1. Chạy ứng dụng: `dotnet run`
2. Truy cập: http://localhost:5000
3. Đăng nhập (user1 / 123456 hoặc tạo tài khoản mới)
4. Thêm sản phẩm vào giỏ
5. Thanh toán > Chọn VNPay
6. Trên trang VNPay:
   - Chọn "Thanh toán qua thẻ ATM"
   - Chọn ngân hàng: **NCB**
   - Nhập số thẻ: `9704198526191432198`
   - Click Tiếp tục
   - Nhập OTP: `123456`
7. ✅ Xem kết quả thanh toán thành công!

### Test Case 2: Thanh toán thất bại

- Làm tương tự nhưng click "Hủy giao dịch" trên trang VNPay
- ❌ Xem thông báo thanh toán thất bại

---

## 📱 API Endpoints

### 1. Tạo thanh toán VNPay
```
POST /Payment/CreateVnPayPayment?orderId={orderId}
```
- Tạo URL thanh toán VNPay
- Redirect đến VNPay

### 2. Callback từ VNPay
```
GET /Payment/VnPayReturn?vnp_TxnRef=...&vnp_ResponseCode=...
```
- Nhận kết quả từ VNPay
- Cập nhật trạng thái đơn hàng
- Redirect về OrderHistory

---

## 🔍 Kiểm Tra Đơn Hàng

### Admin Panel
1. Đăng nhập Admin (admin / admin123)
2. Vào "Quản lý đơn hàng"
3. Xem đơn hàng có:
   - Payment Method: VNPay
   - Payment Status: Paid
   - Transaction ID: Mã GD từ VNPay

### Customer
1. Vào "Đơn hàng" trên menu
2. Xem chi tiết đơn hàng
3. Thấy:
   - Badge "VNPay"
   - Badge "Đã thanh toán"
   - Mã giao dịch VNPay
   - Thời gian thanh toán

---

## 🎨 Giao Diện

### Trang Checkout
- Radio button chọn:
  - ⭕ Thanh toán khi nhận hàng (COD)
  - ⭕ Thanh toán qua VNPay

### Trang VNPay
- Logo VNPay
- Form thanh toán đẹp
- Nhiều phương thức: ATM, Visa, MasterCard, QR

### Trang Kết Quả
- ✅ Thành công: Alert xanh + mã giao dịch
- ❌ Thất bại: Alert đỏ + thông báo lỗi

---

## 🔐 Bảo Mật

VNPay sử dụng:
- ✅ HMAC SHA512 để mã hóa
- ✅ Secret Key để verify
- ✅ Checksum để đảm bảo dữ liệu không bị sửa đổi
- ✅ HTTPS cho tất cả request

---

## 🚀 Production

Khi lên production, cần:

1. **Đăng ký VNPay thật:**
   - Website: https://vnpay.vn
   - Liên hệ sale để có tài khoản production

2. **Cập nhật appsettings.json:**
```json
{
  "VnPay": {
    "TmnCode": "YOUR_REAL_TMN_CODE",
    "HashSecret": "YOUR_REAL_SECRET_KEY",
    "PaymentUrl": "https://pay.vnpay.vn/vpcpay.html",
    "ReturnUrl": "https://yourdomain.com/Payment/VnPayReturn"
  }
}
```

3. **Cấu hình domain và SSL**

4. **Test kỹ trước khi go-live**

---

## 📞 Hỗ Trợ VNPay

- Website: https://vnpay.vn
- Hotline: 1900 55 55 77
- Email: support@vnpay.vn
- Tài liệu: https://sandbox.vnpayment.vn/apis/

---

## ✅ Checklist

- [x] Cấu hình VNPay trong appsettings.json
- [x] Tạo VnPayLibrary helper
- [x] Tạo PaymentController
- [x] Cập nhật Order model
- [x] Cập nhật CartController
- [x] Cập nhật Checkout view
- [x] Cập nhật OrderHistory view
- [x] Update database schema
- [x] Test thanh toán thành công
- [x] Test thanh toán thất bại
- [ ] Test trên nhiều ngân hàng khác nhau
- [ ] Test trên mobile

---

**🎉 Tích hợp VNPay hoàn tất! Giờ bạn có thể nhận thanh toán online rồi!**



