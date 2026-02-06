using System.Data;
using System.Data.SqlClient;
using System.Configuration;
using QLChiTieu.Models;

namespace QLChiTieu.Helpers
{
    public class DatabaseHelper
    {
        private static string GetConnectionString()
        {
            return ConfigurationManager.ConnectionStrings["QLChiTieuConnection"]?.ConnectionString 
                ?? "Data Source=localhost;Initial Catalog=QLChiTieu;Integrated Security=True;TrustServerCertificate=True;";
        }

        // User Operations
        public static User? Login(string username, string password)
        {
            using (SqlConnection conn = new SqlConnection(GetConnectionString()))
            {
                conn.Open();
                string query = "SELECT UserId, Username, Password, FullName, Email, CreatedDate FROM Users WHERE Username = @Username AND Password = @Password";
                using (SqlCommand cmd = new SqlCommand(query, conn))
                {
                    cmd.Parameters.AddWithValue("@Username", username);
                    cmd.Parameters.AddWithValue("@Password", password);
                    
                    using (SqlDataReader reader = cmd.ExecuteReader())
                    {
                        if (reader.Read())
                        {
                            return new User
                            {
                                UserId = (int)reader["UserId"],
                                Username = reader["Username"].ToString() ?? "",
                                Password = reader["Password"].ToString() ?? "",
                                FullName = reader["FullName"].ToString() ?? "",
                                Email = reader["Email"].ToString() ?? "",
                                CreatedDate = (DateTime)reader["CreatedDate"]
                            };
                        }
                    }
                }
            }
            return null;
        }

        public static bool Register(string username, string password, string fullName, string email)
        {
            using (SqlConnection conn = new SqlConnection(GetConnectionString()))
            {
                conn.Open();
                string query = "INSERT INTO Users (Username, Password, FullName, Email) VALUES (@Username, @Password, @FullName, @Email)";
                using (SqlCommand cmd = new SqlCommand(query, conn))
                {
                    cmd.Parameters.AddWithValue("@Username", username);
                    cmd.Parameters.AddWithValue("@Password", password);
                    cmd.Parameters.AddWithValue("@FullName", fullName);
                    cmd.Parameters.AddWithValue("@Email", email);
                    
                    try
                    {
                        return cmd.ExecuteNonQuery() > 0;
                    }
                    catch (SqlException)
                    {
                        return false; // Username đã tồn tại
                    }
                }
            }
        }

        // Category Operations
        public static List<Category> GetCategories(int? userId = null, string? categoryType = null)
        {
            List<Category> categories = new List<Category>();
            using (SqlConnection conn = new SqlConnection(GetConnectionString()))
            {
                conn.Open();
                string query = "SELECT CategoryId, CategoryName, CategoryType, UserId, CreatedDate FROM Categories WHERE 1=1";
                
                if (userId.HasValue)
                    query += " AND (UserId = @UserId OR UserId IS NULL)";
                if (!string.IsNullOrEmpty(categoryType))
                    query += " AND CategoryType = @CategoryType";
                
                query += " ORDER BY CategoryType, CategoryName";
                
                using (SqlCommand cmd = new SqlCommand(query, conn))
                {
                    if (userId.HasValue)
                        cmd.Parameters.AddWithValue("@UserId", userId);
                    if (!string.IsNullOrEmpty(categoryType))
                        cmd.Parameters.AddWithValue("@CategoryType", categoryType);
                    
                    using (SqlDataReader reader = cmd.ExecuteReader())
                    {
                        while (reader.Read())
                        {
                            categories.Add(new Category
                            {
                                CategoryId = (int)reader["CategoryId"],
                                CategoryName = reader["CategoryName"].ToString() ?? "",
                                CategoryType = reader["CategoryType"].ToString() ?? "",
                                UserId = reader["UserId"] == DBNull.Value ? null : (int?)reader["UserId"],
                                CreatedDate = (DateTime)reader["CreatedDate"]
                            });
                        }
                    }
                }
            }
            return categories;
        }

        public static bool AddCategory(string categoryName, string categoryType, int? userId)
        {
            using (SqlConnection conn = new SqlConnection(GetConnectionString()))
            {
                conn.Open();
                string query = "INSERT INTO Categories (CategoryName, CategoryType, UserId) VALUES (@CategoryName, @CategoryType, @UserId)";
                using (SqlCommand cmd = new SqlCommand(query, conn))
                {
                    cmd.Parameters.AddWithValue("@CategoryName", categoryName);
                    cmd.Parameters.AddWithValue("@CategoryType", categoryType);
                    cmd.Parameters.AddWithValue("@UserId", userId.HasValue ? (object)userId.Value : DBNull.Value);
                    
                    return cmd.ExecuteNonQuery() > 0;
                }
            }
        }

        public static bool UpdateCategory(int categoryId, string categoryName, string categoryType)
        {
            using (SqlConnection conn = new SqlConnection(GetConnectionString()))
            {
                conn.Open();
                string query = "UPDATE Categories SET CategoryName = @CategoryName, CategoryType = @CategoryType WHERE CategoryId = @CategoryId";
                using (SqlCommand cmd = new SqlCommand(query, conn))
                {
                    cmd.Parameters.AddWithValue("@CategoryId", categoryId);
                    cmd.Parameters.AddWithValue("@CategoryName", categoryName);
                    cmd.Parameters.AddWithValue("@CategoryType", categoryType);
                    
                    return cmd.ExecuteNonQuery() > 0;
                }
            }
        }

        public static bool DeleteCategory(int categoryId)
        {
            using (SqlConnection conn = new SqlConnection(GetConnectionString()))
            {
                conn.Open();
                string query = "DELETE FROM Categories WHERE CategoryId = @CategoryId";
                using (SqlCommand cmd = new SqlCommand(query, conn))
                {
                    cmd.Parameters.AddWithValue("@CategoryId", categoryId);
                    
                    return cmd.ExecuteNonQuery() > 0;
                }
            }
        }

        // Transaction Operations
        public static bool AddTransaction(int userId, int categoryId, string transactionType, decimal amount, string description, DateTime transactionDate)
        {
            using (SqlConnection conn = new SqlConnection(GetConnectionString()))
            {
                conn.Open();
                string query = "INSERT INTO Transactions (UserId, CategoryId, TransactionType, Amount, Description, TransactionDate) VALUES (@UserId, @CategoryId, @TransactionType, @Amount, @Description, @TransactionDate)";
                using (SqlCommand cmd = new SqlCommand(query, conn))
                {
                    cmd.Parameters.AddWithValue("@UserId", userId);
                    cmd.Parameters.AddWithValue("@CategoryId", categoryId);
                    cmd.Parameters.AddWithValue("@TransactionType", transactionType);
                    cmd.Parameters.AddWithValue("@Amount", amount);
                    cmd.Parameters.AddWithValue("@Description", description);
                    cmd.Parameters.AddWithValue("@TransactionDate", transactionDate);
                    
                    return cmd.ExecuteNonQuery() > 0;
                }
            }
        }

        public static bool UpdateTransaction(int transactionId, int categoryId, decimal amount, string description, DateTime transactionDate)
        {
            using (SqlConnection conn = new SqlConnection(GetConnectionString()))
            {
                conn.Open();
                string query = "UPDATE Transactions SET CategoryId = @CategoryId, Amount = @Amount, Description = @Description, TransactionDate = @TransactionDate WHERE TransactionId = @TransactionId";
                using (SqlCommand cmd = new SqlCommand(query, conn))
                {
                    cmd.Parameters.AddWithValue("@TransactionId", transactionId);
                    cmd.Parameters.AddWithValue("@CategoryId", categoryId);
                    cmd.Parameters.AddWithValue("@Amount", amount);
                    cmd.Parameters.AddWithValue("@Description", description);
                    cmd.Parameters.AddWithValue("@TransactionDate", transactionDate);
                    
                    return cmd.ExecuteNonQuery() > 0;
                }
            }
        }

        public static bool DeleteTransaction(int transactionId)
        {
            using (SqlConnection conn = new SqlConnection(GetConnectionString()))
            {
                conn.Open();
                string query = "DELETE FROM Transactions WHERE TransactionId = @TransactionId";
                using (SqlCommand cmd = new SqlCommand(query, conn))
                {
                    cmd.Parameters.AddWithValue("@TransactionId", transactionId);
                    
                    return cmd.ExecuteNonQuery() > 0;
                }
            }
        }

        public static List<Transaction> GetTransactions(int userId, DateTime? startDate = null, DateTime? endDate = null, string? transactionType = null, int? categoryId = null)
        {
            List<Transaction> transactions = new List<Transaction>();
            using (SqlConnection conn = new SqlConnection(GetConnectionString()))
            {
                conn.Open();
                string query = @"SELECT t.TransactionId, t.UserId, t.CategoryId, t.TransactionType, t.Amount, 
                                t.Description, t.TransactionDate, t.CreatedDate, c.CategoryName
                                FROM Transactions t
                                INNER JOIN Categories c ON t.CategoryId = c.CategoryId
                                WHERE t.UserId = @UserId";
                
                if (startDate.HasValue)
                    query += " AND t.TransactionDate >= @StartDate";
                if (endDate.HasValue)
                    query += " AND t.TransactionDate <= @EndDate";
                if (!string.IsNullOrEmpty(transactionType))
                    query += " AND t.TransactionType = @TransactionType";
                if (categoryId.HasValue)
                    query += " AND t.CategoryId = @CategoryId";
                
                query += " ORDER BY t.TransactionDate DESC";
                
                using (SqlCommand cmd = new SqlCommand(query, conn))
                {
                    cmd.Parameters.AddWithValue("@UserId", userId);
                    if (startDate.HasValue)
                        cmd.Parameters.AddWithValue("@StartDate", startDate.Value);
                    if (endDate.HasValue)
                        cmd.Parameters.AddWithValue("@EndDate", endDate.Value);
                    if (!string.IsNullOrEmpty(transactionType))
                        cmd.Parameters.AddWithValue("@TransactionType", transactionType);
                    if (categoryId.HasValue)
                        cmd.Parameters.AddWithValue("@CategoryId", categoryId.Value);
                    
                    using (SqlDataReader reader = cmd.ExecuteReader())
                    {
                        while (reader.Read())
                        {
                            transactions.Add(new Transaction
                            {
                                TransactionId = (int)reader["TransactionId"],
                                UserId = (int)reader["UserId"],
                                CategoryId = (int)reader["CategoryId"],
                                TransactionType = reader["TransactionType"].ToString() ?? "",
                                Amount = (decimal)reader["Amount"],
                                Description = reader["Description"].ToString() ?? "",
                                TransactionDate = (DateTime)reader["TransactionDate"],
                                CreatedDate = (DateTime)reader["CreatedDate"],
                                CategoryName = reader["CategoryName"].ToString() ?? ""
                            });
                        }
                    }
                }
            }
            return transactions;
        }

        // Statistics
        public static decimal GetTotalByType(int userId, string transactionType, DateTime? startDate = null, DateTime? endDate = null)
        {
            using (SqlConnection conn = new SqlConnection(GetConnectionString()))
            {
                conn.Open();
                string query = "SELECT ISNULL(SUM(Amount), 0) FROM Transactions WHERE UserId = @UserId AND TransactionType = @TransactionType";
                
                if (startDate.HasValue)
                    query += " AND TransactionDate >= @StartDate";
                if (endDate.HasValue)
                    query += " AND TransactionDate <= @EndDate";
                
                using (SqlCommand cmd = new SqlCommand(query, conn))
                {
                    cmd.Parameters.AddWithValue("@UserId", userId);
                    cmd.Parameters.AddWithValue("@TransactionType", transactionType);
                    if (startDate.HasValue)
                        cmd.Parameters.AddWithValue("@StartDate", startDate.Value);
                    if (endDate.HasValue)
                        cmd.Parameters.AddWithValue("@EndDate", endDate.Value);
                    
                    object result = cmd.ExecuteScalar();
                    return result != DBNull.Value ? (decimal)result : 0;
                }
            }
        }

        public static DataTable GetStatisticsByCategory(int userId, DateTime? startDate = null, DateTime? endDate = null)
        {
            DataTable dt = new DataTable();
            using (SqlConnection conn = new SqlConnection(GetConnectionString()))
            {
                conn.Open();
                string query = @"SELECT c.CategoryName, c.CategoryType, 
                                ISNULL(SUM(CASE WHEN t.TransactionType = 'Thu' THEN t.Amount ELSE 0 END), 0) AS TotalThu,
                                ISNULL(SUM(CASE WHEN t.TransactionType = 'Chi' THEN t.Amount ELSE 0 END), 0) AS TotalChi
                                FROM Categories c
                                LEFT JOIN Transactions t ON c.CategoryId = t.CategoryId AND t.UserId = @UserId";
                
                if (startDate.HasValue || endDate.HasValue)
                {
                    query += " AND (";
                    if (startDate.HasValue)
                        query += "t.TransactionDate >= @StartDate";
                    if (startDate.HasValue && endDate.HasValue)
                        query += " AND ";
                    if (endDate.HasValue)
                        query += "t.TransactionDate <= @EndDate";
                    query += " OR t.TransactionId IS NULL)";
                }
                else
                {
                    query += " OR t.TransactionId IS NULL";
                }
                
                query += @" WHERE (c.UserId = @UserId OR c.UserId IS NULL)
                           GROUP BY c.CategoryName, c.CategoryType
                           ORDER BY c.CategoryType, c.CategoryName";
                
                using (SqlCommand cmd = new SqlCommand(query, conn))
                {
                    cmd.Parameters.AddWithValue("@UserId", userId);
                    if (startDate.HasValue)
                        cmd.Parameters.AddWithValue("@StartDate", startDate.Value);
                    if (endDate.HasValue)
                        cmd.Parameters.AddWithValue("@EndDate", endDate.Value);
                    
                    using (SqlDataAdapter adapter = new SqlDataAdapter(cmd))
                    {
                        adapter.Fill(dt);
                    }
                }
            }
            return dt;
        }
    }
}

