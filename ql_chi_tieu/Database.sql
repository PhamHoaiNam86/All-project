-- Script tạo Database và các bảng cho ứng dụng Quản lý Chi tiêu
-- SQL Server

-- Tạo Database
IF NOT EXISTS (SELECT * FROM sys.databases WHERE name = 'QLChiTieu')
BEGIN
    CREATE DATABASE QLChiTieu;
END
GO

USE QLChiTieu;
GO

-- Bảng Người dùng
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'Users')
BEGIN
    CREATE TABLE Users (
        UserId INT PRIMARY KEY IDENTITY(1,1),
        Username NVARCHAR(50) UNIQUE NOT NULL,
        Password NVARCHAR(255) NOT NULL,
        FullName NVARCHAR(100),
        Email NVARCHAR(100),
        CreatedDate DATETIME DEFAULT GETDATE()
    );
END
GO

-- Bảng Danh mục
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'Categories')
BEGIN
    CREATE TABLE Categories (
        CategoryId INT PRIMARY KEY IDENTITY(1,1),
        CategoryName NVARCHAR(100) NOT NULL,
        CategoryType NVARCHAR(10) NOT NULL CHECK (CategoryType IN ('Thu', 'Chi')),
        UserId INT,
        CreatedDate DATETIME DEFAULT GETDATE(),
        FOREIGN KEY (UserId) REFERENCES Users(UserId) ON DELETE CASCADE
    );
END
GO

-- Bảng Giao dịch (Thu/Chi)
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'Transactions')
BEGIN
    CREATE TABLE Transactions (
        TransactionId INT PRIMARY KEY IDENTITY(1,1),
        UserId INT NOT NULL,
        CategoryId INT NOT NULL,
        TransactionType NVARCHAR(10) NOT NULL CHECK (TransactionType IN ('Thu', 'Chi')),
        Amount DECIMAL(18,2) NOT NULL,
        Description NVARCHAR(500),
        TransactionDate DATETIME NOT NULL,
        CreatedDate DATETIME DEFAULT GETDATE(),
        FOREIGN KEY (UserId) REFERENCES Users(UserId) ON DELETE CASCADE,
        FOREIGN KEY (CategoryId) REFERENCES Categories(CategoryId) ON DELETE NO ACTION
    );
END
GO

-- Tạo Index để tối ưu truy vấn
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_Transactions_UserId_Date')
BEGIN
    CREATE INDEX IX_Transactions_UserId_Date ON Transactions(UserId, TransactionDate);
END
GO

IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_Transactions_CategoryId')
BEGIN
    CREATE INDEX IX_Transactions_CategoryId ON Transactions(CategoryId);
END
GO

-- Chèn dữ liệu mẫu - Danh mục mặc định
-- Lưu ý: UserId = NULL nghĩa là danh mục chung cho tất cả người dùng
-- Hoặc bạn có thể tạo user admin trước và dùng UserId của admin

-- Chèn user admin mặc định (password: admin123 - đã hash)
-- Password hash cho "admin123" (MD5 hoặc SHA256, ở đây dùng plain text để demo, nên hash trong code)
INSERT INTO Users (Username, Password, FullName, Email)
SELECT 'admin', 'admin123', N'Quản trị viên', 'admin@example.com'
WHERE NOT EXISTS (SELECT 1 FROM Users WHERE Username = 'admin');
GO

-- Danh mục Chi tiêu mặc định
IF NOT EXISTS (SELECT 1 FROM Categories WHERE CategoryName = N'Ăn uống' AND CategoryType = 'Chi')
BEGIN
    INSERT INTO Categories (CategoryName, CategoryType, UserId)
    SELECT N'Ăn uống', 'Chi', UserId FROM Users WHERE Username = 'admin';
END
GO

IF NOT EXISTS (SELECT 1 FROM Categories WHERE CategoryName = N'Đi lại' AND CategoryType = 'Chi')
BEGIN
    INSERT INTO Categories (CategoryName, CategoryType, UserId)
    SELECT N'Đi lại', 'Chi', UserId FROM Users WHERE Username = 'admin';
END
GO

IF NOT EXISTS (SELECT 1 FROM Categories WHERE CategoryName = N'Học tập' AND CategoryType = 'Chi')
BEGIN
    INSERT INTO Categories (CategoryName, CategoryType, UserId)
    SELECT N'Học tập', 'Chi', UserId FROM Users WHERE Username = 'admin';
END
GO

IF NOT EXISTS (SELECT 1 FROM Categories WHERE CategoryName = N'Giải trí' AND CategoryType = 'Chi')
BEGIN
    INSERT INTO Categories (CategoryName, CategoryType, UserId)
    SELECT N'Giải trí', 'Chi', UserId FROM Users WHERE Username = 'admin';
END
GO

-- Danh mục Thu nhập mặc định
IF NOT EXISTS (SELECT 1 FROM Categories WHERE CategoryName = N'Lương' AND CategoryType = 'Thu')
BEGIN
    INSERT INTO Categories (CategoryName, CategoryType, UserId)
    SELECT N'Lương', 'Thu', UserId FROM Users WHERE Username = 'admin';
END
GO

IF NOT EXISTS (SELECT 1 FROM Categories WHERE CategoryName = N'Thưởng' AND CategoryType = 'Thu')
BEGIN
    INSERT INTO Categories (CategoryName, CategoryType, UserId)
    SELECT N'Thưởng', 'Thu', UserId FROM Users WHERE Username = 'admin';
END
GO

IF NOT EXISTS (SELECT 1 FROM Categories WHERE CategoryName = N'Khác' AND CategoryType = 'Thu')
BEGIN
    INSERT INTO Categories (CategoryName, CategoryType, UserId)
    SELECT N'Khác', 'Thu', UserId FROM Users WHERE Username = 'admin';
END
GO

PRINT N'Database và các bảng đã được tạo thành công!';
PRINT N'User mặc định: admin / admin123';

