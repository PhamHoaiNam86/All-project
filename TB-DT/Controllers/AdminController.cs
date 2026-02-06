using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using ThietBiDienTu.Data;
using ThietBiDienTu.Models;
using System.IO;

namespace ThietBiDienTu.Controllers
{
    public class AdminController : Controller
    {
        private readonly AppDbContext _context;

        public AdminController(AppDbContext context)
        {
            _context = context;
        }

        private bool IsAdmin()
        {
            var isAdmin = HttpContext.Session.GetString("IsAdmin");
            return isAdmin == "True";
        }

        public async Task<IActionResult> Index()
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            ViewBag.TotalProducts = await _context.Products.CountAsync();
            ViewBag.TotalOrders = await _context.Orders.CountAsync();
            ViewBag.TotalRevenue = await _context.Orders
                .Where(o => o.Status == OrderStatus.Completed)
                .SumAsync(o => o.TotalAmount);
            ViewBag.PendingOrders = await _context.Orders
                .CountAsync(o => o.Status == OrderStatus.Pending);
            ViewBag.TotalUsers = await _context.Users.CountAsync();

            return View();
        }

        // Quản lý sản phẩm
        public async Task<IActionResult> Products(int page = 1)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            const int pageSize = 10;
            var totalItems = await _context.Products.CountAsync();
            var totalPages = (int)Math.Ceiling(totalItems / (double)pageSize);
            
            if (page < 1) page = 1;
            if (page > totalPages && totalPages > 0) page = totalPages;

            var products = await _context.Products
                .Include(p => p.Category)
                .OrderByDescending(p => p.CreatedAt)
                .Skip((page - 1) * pageSize)
                .Take(pageSize)
                .ToListAsync();

            ViewBag.CurrentPage = page;
            ViewBag.TotalPages = totalPages;
            ViewBag.TotalItems = totalItems;
            ViewBag.PageSize = pageSize;

            return View(products);
        }

        [HttpGet]
        public async Task<IActionResult> CreateProduct()
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            ViewBag.Categories = await _context.Categories.ToListAsync();
            return View();
        }

        [HttpPost]
        public async Task<IActionResult> CreateProduct(Product product, IFormFile? imageFile)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            if (imageFile != null && imageFile.Length > 0)
            {
                var savedPath = await SaveProductImage(imageFile);
                if (!string.IsNullOrEmpty(savedPath))
                {
                    product.Image = savedPath;
                }
            }

            if (string.IsNullOrWhiteSpace(product.Image))
            {
                product.Image = "/images/default-product.jpg";
            }

            product.CreatedAt = DateTime.Now;
            _context.Products.Add(product);
            await _context.SaveChangesAsync();

            TempData["Success"] = "Thêm sản phẩm thành công!";
            return RedirectToAction("Products");
        }

        [HttpGet]
        public async Task<IActionResult> EditProduct(int id)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            var product = await _context.Products.FindAsync(id);
            if (product == null) return NotFound();

            ViewBag.Categories = await _context.Categories.ToListAsync();
            return View(product);
        }

        [HttpPost]
        public async Task<IActionResult> EditProduct(Product product, IFormFile? imageFile)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            var dbProduct = await _context.Products.FindAsync(product.Id);
            if (dbProduct == null) return NotFound();

            dbProduct.Name = product.Name;
            dbProduct.Description = product.Description;
            dbProduct.Price = product.Price;
            dbProduct.Stock = product.Stock;
            dbProduct.CategoryId = product.CategoryId;
            dbProduct.CreatedAt = product.CreatedAt;

            if (imageFile != null && imageFile.Length > 0)
            {
                var savedPath = await SaveProductImage(imageFile);
                if (!string.IsNullOrEmpty(savedPath))
                {
                    dbProduct.Image = savedPath;
                }
            }
            else if (!string.IsNullOrWhiteSpace(product.Image))
            {
                // Nếu người dùng chỉnh URL thủ công
                dbProduct.Image = product.Image;
            }

            if (string.IsNullOrWhiteSpace(dbProduct.Image))
            {
                dbProduct.Image = "/images/default-product.jpg";
            }

            _context.Products.Update(dbProduct);
            await _context.SaveChangesAsync();

            TempData["Success"] = "Cập nhật sản phẩm thành công!";
            return RedirectToAction("Products");
        }

        private async Task<string> SaveProductImage(IFormFile file)
        {
            var allowedExtensions = new[] { ".jpg", ".jpeg", ".png", ".webp" };
            var ext = Path.GetExtension(file.FileName).ToLowerInvariant();
            if (!allowedExtensions.Contains(ext))
            {
                TempData["Error"] = "Định dạng ảnh không hợp lệ (chỉ jpg, jpeg, png, webp).";
                return string.Empty;
            }

            var uploadsDir = Path.Combine(Directory.GetCurrentDirectory(), "wwwroot", "uploads", "products");
            if (!Directory.Exists(uploadsDir))
            {
                Directory.CreateDirectory(uploadsDir);
            }

            var fileName = $"{Guid.NewGuid()}{ext}";
            var filePath = Path.Combine(uploadsDir, fileName);
            await using (var stream = new FileStream(filePath, FileMode.Create))
            {
                await file.CopyToAsync(stream);
            }

            // Trả về đường dẫn tương đối để lưu vào DB
            return $"/uploads/products/{fileName}";
        }

        [HttpPost]
        public async Task<IActionResult> DeleteProduct(int id)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            var product = await _context.Products.FindAsync(id);
            if (product != null)
            {
                _context.Products.Remove(product);
                await _context.SaveChangesAsync();
            }

            return Json(new { success = true });
        }

        // Quản lý danh mục
        public async Task<IActionResult> Categories(int page = 1)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            const int pageSize = 10;
            var totalItems = await _context.Categories.CountAsync();
            var totalPages = (int)Math.Ceiling(totalItems / (double)pageSize);
            
            if (page < 1) page = 1;
            if (page > totalPages && totalPages > 0) page = totalPages;

            var categories = await _context.Categories
                .Include(c => c.Products)
                .OrderByDescending(c => c.CreatedAt)
                .Skip((page - 1) * pageSize)
                .Take(pageSize)
                .ToListAsync();

            ViewBag.CurrentPage = page;
            ViewBag.TotalPages = totalPages;
            ViewBag.TotalItems = totalItems;
            ViewBag.PageSize = pageSize;

            return View(categories);
        }

        [HttpGet]
        public IActionResult CreateCategory()
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");
            return View();
        }

        [HttpPost]
        public async Task<IActionResult> CreateCategory(Category category)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            if (ModelState.IsValid)
            {
                category.CreatedAt = DateTime.Now;
                _context.Categories.Add(category);
                await _context.SaveChangesAsync();

                TempData["Success"] = "Thêm danh mục thành công!";
                return RedirectToAction("Categories");
            }

            return View(category);
        }

        [HttpGet]
        public async Task<IActionResult> EditCategory(int id)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            var category = await _context.Categories.FindAsync(id);
            if (category == null) return NotFound();

            return View(category);
        }

        [HttpPost]
        public async Task<IActionResult> EditCategory(Category category)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            if (ModelState.IsValid)
            {
                var dbCategory = await _context.Categories.FindAsync(category.Id);
                if (dbCategory == null) return NotFound();

                dbCategory.Name = category.Name;
                dbCategory.Description = category.Description;
                dbCategory.CreatedAt = category.CreatedAt;

                _context.Categories.Update(dbCategory);
                await _context.SaveChangesAsync();

                TempData["Success"] = "Cập nhật danh mục thành công!";
                return RedirectToAction("Categories");
            }

            return View(category);
        }

        [HttpPost]
        public async Task<IActionResult> DeleteCategory(int id)
        {
            if (!IsAdmin()) return Json(new { success = false, message = "Không có quyền!" });

            var category = await _context.Categories
                .Include(c => c.Products)
                .FirstOrDefaultAsync(c => c.Id == id);
            
            if (category != null)
            {
                // Kiểm tra xem danh mục có sản phẩm không
                if (category.Products != null && category.Products.Any())
                {
                    return Json(new { success = false, message = "Không thể xóa danh mục đã có sản phẩm!" });
                }

                _context.Categories.Remove(category);
                await _context.SaveChangesAsync();
                return Json(new { success = true });
            }

            return Json(new { success = false, message = "Không tìm thấy danh mục!" });
        }

        // Quản lý đơn hàng
        public async Task<IActionResult> Orders(DateTime? fromDate, DateTime? toDate, OrderStatus? status, int page = 1)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            var ordersQuery = _context.Orders
                .Include(o => o.User)
                .Include(o => o.OrderDetails)
                .ThenInclude(od => od.Product)
                .AsQueryable();

            if (fromDate.HasValue)
            {
                ordersQuery = ordersQuery.Where(o => o.CreatedAt >= fromDate.Value);
                ViewBag.FromDate = fromDate.Value.ToString("yyyy-MM-dd");
            }

            if (toDate.HasValue)
            {
                ordersQuery = ordersQuery.Where(o => o.CreatedAt <= toDate.Value.AddDays(1));
                ViewBag.ToDate = toDate.Value.ToString("yyyy-MM-dd");
            }

            if (status.HasValue)
            {
                ordersQuery = ordersQuery.Where(o => o.Status == status.Value);
                ViewBag.Status = status.Value;
            }

            const int pageSize = 10;
            var totalItems = await ordersQuery.CountAsync();
            var totalPages = (int)Math.Ceiling(totalItems / (double)pageSize);
            
            if (page < 1) page = 1;
            if (page > totalPages && totalPages > 0) page = totalPages;

            var orders = await ordersQuery
                .OrderByDescending(o => o.CreatedAt)
                .Skip((page - 1) * pageSize)
                .Take(pageSize)
                .ToListAsync();

            ViewBag.CurrentPage = page;
            ViewBag.TotalPages = totalPages;
            ViewBag.TotalItems = totalItems;
            ViewBag.PageSize = pageSize;

            return View(orders);
        }

        [HttpPost]
        public async Task<IActionResult> UpdateOrderStatus(int orderId, OrderStatus status)
        {
            if (!IsAdmin()) return Json(new { success = false });

            var order = await _context.Orders.FindAsync(orderId);
            if (order != null)
            {
                order.Status = status;
                await _context.SaveChangesAsync();
                return Json(new { success = true });
            }

            return Json(new { success = false });
        }

        public async Task<IActionResult> OrderDetail(int id)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            var order = await _context.Orders
                .Include(o => o.User)
                .Include(o => o.OrderDetails)
                .ThenInclude(od => od.Product)
                .FirstOrDefaultAsync(o => o.Id == id);

            if (order == null) return NotFound();

            return View(order);
        }

        // Thống kê doanh thu
        public async Task<IActionResult> Revenue(DateTime? startDate, DateTime? endDate, int? month, int? year)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            var completedOrders = _context.Orders
                .Where(o => o.Status == OrderStatus.Completed)
                .AsQueryable();

            // Thống kê theo ngày
            DateTime startDateValue, endDateValue;
            if (startDate.HasValue && endDate.HasValue)
            {
                startDateValue = startDate.Value.Date;
                endDateValue = endDate.Value.Date;
            }
            else
            {
                // Mặc định hiển thị 30 ngày gần nhất
                endDateValue = DateTime.Now.Date;
                startDateValue = endDateValue.AddDays(-29);
            }

            var dailyRevenueData = await completedOrders
                .Where(o => o.CreatedAt.Date >= startDateValue && o.CreatedAt.Date <= endDateValue)
                .GroupBy(o => o.CreatedAt.Date)
                .Select(g => new
                {
                    Date = g.Key,
                    Revenue = g.Sum(o => o.TotalAmount),
                    OrderCount = g.Count()
                })
                .OrderBy(x => x.Date)
                .ToListAsync();

            ViewBag.DailyRevenue = dailyRevenueData;
            ViewBag.StartDate = startDateValue.ToString("yyyy-MM-dd");
            ViewBag.EndDate = endDateValue.ToString("yyyy-MM-dd");

            // Thống kê theo tháng
            int selectedYear = year ?? DateTime.Now.Year;

            var monthlyRevenueData = await completedOrders
                .Where(o => o.CreatedAt.Year == selectedYear)
                .GroupBy(o => new { o.CreatedAt.Year, o.CreatedAt.Month })
                .Select(g => new
                {
                    Year = g.Key.Year,
                    Month = g.Key.Month,
                    Revenue = g.Sum(o => o.TotalAmount),
                    OrderCount = g.Count()
                })
                .OrderBy(x => x.Year)
                .ThenBy(x => x.Month)
                .ToListAsync();

            ViewBag.MonthlyRevenue = monthlyRevenueData;

            ViewBag.SelectedYear = selectedYear;

            // Tổng doanh thu
            ViewBag.TotalDailyRevenue = dailyRevenueData.Sum(x => x.Revenue);
            ViewBag.TotalMonthlyRevenue = monthlyRevenueData.Sum(x => x.Revenue);

            return View();
        }

        // Quản lý người dùng
        public async Task<IActionResult> Users(string search = "", int page = 1)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            var usersQuery = _context.Users.AsQueryable();

            if (!string.IsNullOrWhiteSpace(search))
            {
                usersQuery = usersQuery.Where(u => 
                    u.Username.Contains(search) || 
                    u.FullName.Contains(search) || 
                    u.Email.Contains(search) ||
                    u.Phone.Contains(search));
            }

            const int pageSize = 10;
            var totalItems = await usersQuery.CountAsync();
            var totalPages = (int)Math.Ceiling(totalItems / (double)pageSize);
            
            if (page < 1) page = 1;
            if (page > totalPages && totalPages > 0) page = totalPages;

            var users = await usersQuery
                .OrderByDescending(u => u.CreatedAt)
                .Skip((page - 1) * pageSize)
                .Take(pageSize)
                .ToListAsync();

            ViewBag.Search = search;
            ViewBag.CurrentPage = page;
            ViewBag.TotalPages = totalPages;
            ViewBag.TotalItems = totalItems;
            ViewBag.PageSize = pageSize;

            return View(users);
        }

        [HttpGet]
        public async Task<IActionResult> EditUser(int id)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            var user = await _context.Users.FindAsync(id);
            if (user == null) return NotFound();

            return View(user);
        }

        [HttpPost]
        public async Task<IActionResult> EditUser(User user)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            var dbUser = await _context.Users.FindAsync(user.Id);
            if (dbUser == null) return NotFound();

            dbUser.FullName = user.FullName;
            dbUser.Email = user.Email;
            dbUser.Phone = user.Phone;
            dbUser.Address = user.Address;
            dbUser.IsAdmin = user.IsAdmin;

            // Chỉ cập nhật password nếu có thay đổi
            if (!string.IsNullOrWhiteSpace(user.Password))
            {
                dbUser.Password = user.Password;
            }

            _context.Users.Update(dbUser);
            await _context.SaveChangesAsync();

            TempData["Success"] = "Cập nhật thông tin người dùng thành công!";
            return RedirectToAction("Users");
        }

        [HttpPost]
        public async Task<IActionResult> DeleteUser(int id)
        {
            if (!IsAdmin()) return Json(new { success = false });

            // Không cho phép xóa chính mình
            var currentUserId = HttpContext.Session.GetInt32("UserId");
            if (currentUserId == id)
            {
                return Json(new { success = false, message = "Không thể xóa chính tài khoản của bạn!" });
            }

            var user = await _context.Users.FindAsync(id);
            if (user != null)
            {
                // Kiểm tra xem user có đơn hàng không
                var hasOrders = await _context.Orders.AnyAsync(o => o.UserId == id);
                if (hasOrders)
                {
                    return Json(new { success = false, message = "Không thể xóa người dùng đã có đơn hàng!" });
                }

                _context.Users.Remove(user);
                await _context.SaveChangesAsync();
                return Json(new { success = true });
            }

            return Json(new { success = false, message = "Không tìm thấy người dùng!" });
        }

        // Quản lý lịch sử chat
        public async Task<IActionResult> ChatHistory(int page = 1)
        {
            if (!IsAdmin()) return RedirectToAction("Login", "Auth");

            const int pageSize = 10;
            var totalItems = await _context.ChatHistories.CountAsync();
            var totalPages = (int)Math.Ceiling(totalItems / (double)pageSize);
            
            if (page < 1) page = 1;
            if (page > totalPages && totalPages > 0) page = totalPages;

            var chatHistories = await _context.ChatHistories
                .Include(c => c.User)
                .OrderByDescending(c => c.CreatedAt)
                .Skip((page - 1) * pageSize)
                .Take(pageSize)
                .ToListAsync();

            ViewBag.CurrentPage = page;
            ViewBag.TotalPages = totalPages;
            ViewBag.TotalItems = totalItems;
            ViewBag.PageSize = pageSize;

            return View(chatHistories);
        }
    }
}



