using Microsoft.EntityFrameworkCore;
using ThietBiDienTu.Models;

namespace ThietBiDienTu.Data
{
    public class AppDbContext : DbContext
    {
        public AppDbContext(DbContextOptions<AppDbContext> options) : base(options)
        {
        }

        public DbSet<User> Users { get; set; }
        public DbSet<Category> Categories { get; set; }
        public DbSet<Product> Products { get; set; }
        public DbSet<Order> Orders { get; set; }
        public DbSet<OrderDetail> OrderDetails { get; set; }
        public DbSet<ChatHistory> ChatHistories { get; set; }

        protected override void OnModelCreating(ModelBuilder modelBuilder)
        {
            base.OnModelCreating(modelBuilder);

            // Seed data - Admin account
            modelBuilder.Entity<User>().HasData(
                new User
                {
                    Id = 1,
                    Username = "admin",
                    Password = "admin123", // Trong thực tế nên mã hóa
                    FullName = "Administrator",
                    Email = "admin@thietbidientu.com",
                    Phone = "0123456789",
                    Address = "Hà Nội",
                    IsAdmin = true,
                    CreatedAt = DateTime.Now
                }
            );

            // Seed Categories
            modelBuilder.Entity<Category>().HasData(
                new Category { Id = 1, Name = "Điện thoại", Description = "Điện thoại di động các loại", CreatedAt = DateTime.Now },
                new Category { Id = 2, Name = "Laptop", Description = "Máy tính xách tay", CreatedAt = DateTime.Now },
                new Category { Id = 3, Name = "Tivi", Description = "Tivi thông minh", CreatedAt = DateTime.Now },
                new Category { Id = 4, Name = "Tủ lạnh", Description = "Tủ lạnh gia đình", CreatedAt = DateTime.Now },
                new Category { Id = 5, Name = "Máy giặt", Description = "Máy giặt các loại", CreatedAt = DateTime.Now }
            );

            // Seed Products
            modelBuilder.Entity<Product>().HasData(
                new Product { Id = 1, Name = "iPhone 15 Pro Max", Description = "Điện thoại cao cấp", Price = 29990000, Stock = 50, CategoryId = 1, CreatedAt = DateTime.Now },
                new Product { Id = 2, Name = "Samsung Galaxy S24", Description = "Flagship Samsung", Price = 22990000, Stock = 30, CategoryId = 1, CreatedAt = DateTime.Now },
                new Product { Id = 3, Name = "MacBook Pro M3", Description = "Laptop chuyên nghiệp", Price = 45990000, Stock = 20, CategoryId = 2, CreatedAt = DateTime.Now },
                new Product { Id = 4, Name = "Dell XPS 15", Description = "Laptop hiệu suất cao", Price = 35990000, Stock = 15, CategoryId = 2, CreatedAt = DateTime.Now },
                new Product { Id = 5, Name = "Samsung QLED 65 inch", Description = "Tivi thông minh 4K", Price = 25990000, Stock = 25, CategoryId = 3, CreatedAt = DateTime.Now },
                new Product { Id = 6, Name = "LG OLED 55 inch", Description = "Tivi OLED cao cấp", Price = 32990000, Stock = 10, CategoryId = 3, CreatedAt = DateTime.Now },
                new Product { Id = 7, Name = "Tủ lạnh Samsung Inverter", Description = "Tủ lạnh tiết kiệm điện", Price = 12990000, Stock = 40, CategoryId = 4, CreatedAt = DateTime.Now },
                new Product { Id = 8, Name = "Máy giặt LG Inverter 9kg", Description = "Máy giặt lồng ngang", Price = 8990000, Stock = 35, CategoryId = 5, CreatedAt = DateTime.Now }
            );
        }
    }
}















