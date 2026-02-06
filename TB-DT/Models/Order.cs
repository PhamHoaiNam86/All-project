namespace ThietBiDienTu.Models
{
    public enum OrderStatus
    {
        Pending,      // Chờ xử lý
        Confirmed,    // Đã xác nhận
        Shipping,     // Đang giao
        Completed,    // Hoàn thành
        Cancelled     // Đã hủy
    }

    public enum PaymentMethod
    {
        COD,          // Thanh toán khi nhận hàng
        VNPay         // Thanh toán qua VNPay
    }

    public enum PaymentStatus
    {
        Pending,      // Chờ thanh toán
        Paid,         // Đã thanh toán
        Failed        // Thanh toán thất bại
    }

    public class Order
    {
        public int Id { get; set; }
        public int UserId { get; set; }
        public decimal TotalAmount { get; set; }
        public OrderStatus Status { get; set; } = OrderStatus.Pending;
        public PaymentMethod PaymentMethod { get; set; } = PaymentMethod.COD;
        public PaymentStatus PaymentStatus { get; set; } = PaymentStatus.Pending;
        public string? PaymentTransactionId { get; set; } // Mã giao dịch VNPay
        public DateTime? PaymentDate { get; set; } // Ngày thanh toán
        public string CustomerName { get; set; } = string.Empty;
        public string CustomerPhone { get; set; } = string.Empty;
        public string CustomerAddress { get; set; } = string.Empty;
        public string? Notes { get; set; }
        public DateTime CreatedAt { get; set; } = DateTime.Now;

        public User? User { get; set; }
        public ICollection<OrderDetail>? OrderDetails { get; set; }
    }
}

