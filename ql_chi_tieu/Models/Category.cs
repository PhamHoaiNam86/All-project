namespace QLChiTieu.Models
{
    public class Category
    {
        public int CategoryId { get; set; }
        public string CategoryName { get; set; } = string.Empty;
        public string CategoryType { get; set; } = string.Empty; // "Thu" hoặc "Chi"
        public int? UserId { get; set; }
        public DateTime CreatedDate { get; set; }
    }
}




