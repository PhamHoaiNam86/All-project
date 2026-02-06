using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using ThietBiDienTu.Data;
using ThietBiDienTu.Helpers;
using ThietBiDienTu.Models;

namespace ThietBiDienTu.Controllers
{
    public class PaymentController : Controller
    {
        private readonly AppDbContext _context;
        private readonly IConfiguration _configuration;

        public PaymentController(AppDbContext context, IConfiguration configuration)
        {
            _context = context;
            _configuration = configuration;
        }

        [HttpGet]
        [HttpPost]
        public async Task<IActionResult> CreateVnPayPayment(int orderId)
        {
            try
            {
                var order = await _context.Orders
                    .Include(o => o.OrderDetails)
                    .ThenInclude(od => od.Product)
                    .FirstOrDefaultAsync(o => o.Id == orderId);

                if (order == null)
                {
                    TempData["Error"] = "Không tìm thấy đơn hàng!";
                    return RedirectToAction("OrderHistory", "Cart");
                }

                // Kiểm tra đơn hàng đã thanh toán chưa
                if (order.PaymentStatus == PaymentStatus.Paid)
                {
                    TempData["Error"] = "Đơn hàng này đã được thanh toán rồi!";
                    return RedirectToAction("OrderHistory", "Cart");
                }

                // Tạo URL thanh toán VNPay
                var vnpay = new VnPayLibrary();
                
                vnpay.AddRequestData("vnp_Version", _configuration["VnPay:Version"] ?? "2.1.0");
                vnpay.AddRequestData("vnp_Command", _configuration["VnPay:Command"] ?? "pay");
                vnpay.AddRequestData("vnp_TmnCode", _configuration["VnPay:TmnCode"] ?? "");
                vnpay.AddRequestData("vnp_Amount", ((long)(order.TotalAmount * 100)).ToString()); // VNPay yêu cầu số tiền * 100
                vnpay.AddRequestData("vnp_CreateDate", DateTime.Now.ToString("yyyyMMddHHmmss"));
                vnpay.AddRequestData("vnp_CurrCode", _configuration["VnPay:CurrCode"] ?? "VND");
                vnpay.AddRequestData("vnp_IpAddr", GetIpAddress());
                vnpay.AddRequestData("vnp_Locale", _configuration["VnPay:Locale"] ?? "vn");
                vnpay.AddRequestData("vnp_OrderInfo", $"Thanh toan don hang #{order.Id}");
                vnpay.AddRequestData("vnp_OrderType", "other");
                vnpay.AddRequestData("vnp_ReturnUrl", _configuration["VnPay:ReturnUrl"] ?? "");
                vnpay.AddRequestData("vnp_TxnRef", order.Id.ToString());

                var hashSecret = _configuration["VnPay:HashSecret"] ?? "";
                var paymentUrl = _configuration["VnPay:PaymentUrl"] ?? "";

                if (string.IsNullOrEmpty(hashSecret) || string.IsNullOrEmpty(paymentUrl))
                {
                    TempData["Error"] = "Cấu hình VNPay chưa đầy đủ!";
                    return RedirectToAction("OrderHistory", "Cart");
                }

                var vnpayUrl = vnpay.CreateRequestUrl(paymentUrl, hashSecret);

                return Redirect(vnpayUrl);
            }
            catch (Exception ex)
            {
                TempData["Error"] = $"Lỗi khi tạo thanh toán: {ex.Message}";
                return RedirectToAction("OrderHistory", "Cart");
            }
        }

        public async Task<IActionResult> VnPayReturn()
        {
            try
            {
                if (Request.Query.Count > 0)
                {
                    var vnpay = new VnPayLibrary();

                    foreach (var (key, value) in Request.Query)
                    {
                        if (!string.IsNullOrEmpty(key) && key.StartsWith("vnp_"))
                        {
                            vnpay.AddResponseData(key, value.ToString());
                        }
                    }

                    var orderIdStr = vnpay.GetResponseData("vnp_TxnRef");
                    if (string.IsNullOrEmpty(orderIdStr) || !int.TryParse(orderIdStr, out int orderId))
                    {
                        TempData["Error"] = "Mã đơn hàng không hợp lệ!";
                        return RedirectToAction("OrderHistory", "Cart");
                    }

                    var vnpayTranId = vnpay.GetResponseData("vnp_TransactionNo");
                    var vnpResponseCode = vnpay.GetResponseData("vnp_ResponseCode");
                    var vnpSecureHash = Request.Query["vnp_SecureHash"].ToString();

                    if (string.IsNullOrEmpty(vnpSecureHash))
                    {
                        TempData["Error"] = "Thiếu thông tin chữ ký từ VNPay!";
                        return RedirectToAction("OrderHistory", "Cart");
                    }

                    // Kiểm tra chữ ký
                    var hashSecret = _configuration["VnPay:HashSecret"] ?? "";
                    var checkSignature = vnpay.ValidateSignature(vnpSecureHash, hashSecret);

                    if (checkSignature)
                    {
                        var order = await _context.Orders.FindAsync(orderId);
                        if (order != null)
                        {
                            if (vnpResponseCode == "00") // Giao dịch thành công
                            {
                                order.PaymentStatus = PaymentStatus.Paid;
                                order.PaymentTransactionId = vnpayTranId;
                                order.PaymentDate = DateTime.Now;
                                order.Status = OrderStatus.Confirmed;

                                await _context.SaveChangesAsync();

                                TempData["Success"] = $"Thanh toán thành công! Mã giao dịch: {vnpayTranId}";
                                return RedirectToAction("OrderHistory", "Cart");
                            }
                            else // Giao dịch thất bại
                            {
                                order.PaymentStatus = PaymentStatus.Failed;
                                await _context.SaveChangesAsync();

                                TempData["Error"] = $"Thanh toán thất bại! Mã lỗi: {vnpResponseCode}";
                                return RedirectToAction("OrderHistory", "Cart");
                            }
                        }
                        else
                        {
                            TempData["Error"] = "Không tìm thấy đơn hàng!";
                            return RedirectToAction("OrderHistory", "Cart");
                        }
                    }
                    else
                    {
                        TempData["Error"] = "Chữ ký không hợp lệ! Có thể bị giả mạo.";
                        return RedirectToAction("OrderHistory", "Cart");
                    }
                }

                TempData["Error"] = "Không nhận được thông tin từ VNPay!";
                return RedirectToAction("OrderHistory", "Cart");
            }
            catch (Exception ex)
            {
                TempData["Error"] = $"Lỗi khi xử lý thanh toán: {ex.Message}";
                return RedirectToAction("OrderHistory", "Cart");
            }
        }

        private string GetIpAddress()
        {
            var ipAddress = string.Empty;
            try
            {
                var remoteIpAddress = HttpContext.Connection.RemoteIpAddress;

                if (remoteIpAddress != null)
                {
                    if (remoteIpAddress.AddressFamily == System.Net.Sockets.AddressFamily.InterNetworkV6)
                    {
                        remoteIpAddress = System.Net.Dns.GetHostEntry(remoteIpAddress).AddressList
                            .FirstOrDefault(x => x.AddressFamily == System.Net.Sockets.AddressFamily.InterNetwork);
                    }

                    if (remoteIpAddress != null) ipAddress = remoteIpAddress.ToString();

                    return ipAddress;
                }
            }
            catch (Exception)
            {
                return "127.0.0.1";
            }

            return "127.0.0.1";
        }
    }
}


