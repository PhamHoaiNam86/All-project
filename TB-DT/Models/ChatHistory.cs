namespace ThietBiDienTu.Models
{
    public class ChatHistory
    {
        public int Id { get; set; }
        public int? UserId { get; set; } // Nullable nếu khách chưa đăng nhập
        public string SessionId { get; set; } = string.Empty; // Session ID cho khách chưa đăng nhập
        public string Message { get; set; } = string.Empty; // Câu hỏi của user
        public string Response { get; set; } = string.Empty; // Câu trả lời của AI
        public DateTime CreatedAt { get; set; } = DateTime.Now;

        public User? User { get; set; }
    }
}









