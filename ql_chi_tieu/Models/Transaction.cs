namespace QLChiTieu.Models
{
    public class Transaction
    {
        public int TransactionId { get; set; }
        public int UserId { get; set; }
        public int CategoryId { get; set; }
        public string TransactionType { get; set; } = string.Empty; // "Thu" hoặc "Chi"
        public decimal Amount { get; set; }
        public string Description { get; set; } = string.Empty;
        public DateTime TransactionDate { get; set; }
        public DateTime CreatedDate { get; set; }
        
        // Navigation properties
        public string CategoryName { get; set; } = string.Empty;
    }
}




