namespace ThietBiDienTu.Models
{
    // Sử dụng cho Session Cart
    public class CartItem
    {
        public int ProductId { get; set; }
        public string ProductName { get; set; } = string.Empty;
        public decimal Price { get; set; }
        public int Quantity { get; set; }
        public string Image { get; set; } = string.Empty;

        public decimal TotalPrice => Price * Quantity;
    }
}























