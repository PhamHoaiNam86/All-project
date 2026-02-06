-- =============================================
-- CẬP NHẬT DATABASE CHO VNPAY
-- Chạy script này AFTER đã import ThietBiDienTuDB.sql
-- =============================================

USE ThietBiDienTuDB;
GO

-- Kiểm tra và thêm cột PaymentMethod nếu chưa có
IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'Orders') AND name = 'PaymentMethod')
BEGIN
    ALTER TABLE Orders ADD PaymentMethod INT NOT NULL DEFAULT 0;
    PRINT 'Đã thêm cột PaymentMethod';
END
ELSE
BEGIN
    PRINT 'Cột PaymentMethod đã tồn tại';
END
GO

-- Kiểm tra và thêm cột PaymentStatus nếu chưa có
IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'Orders') AND name = 'PaymentStatus')
BEGIN
    ALTER TABLE Orders ADD PaymentStatus INT NOT NULL DEFAULT 0;
    PRINT 'Đã thêm cột PaymentStatus';
END
ELSE
BEGIN
    PRINT 'Cột PaymentStatus đã tồn tại';
END
GO

-- Kiểm tra và thêm cột PaymentTransactionId nếu chưa có
IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'Orders') AND name = 'PaymentTransactionId')
BEGIN
    ALTER TABLE Orders ADD PaymentTransactionId NVARCHAR(100) NULL;
    PRINT 'Đã thêm cột PaymentTransactionId';
END
ELSE
BEGIN
    PRINT 'Cột PaymentTransactionId đã tồn tại';
END
GO

-- Kiểm tra và thêm cột PaymentDate nếu chưa có
IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'Orders') AND name = 'PaymentDate')
BEGIN
    ALTER TABLE Orders ADD PaymentDate DATETIME NULL;
    PRINT 'Đã thêm cột PaymentDate';
END
ELSE
BEGIN
    PRINT 'Cột PaymentDate đã tồn tại';
END
GO

PRINT '';
PRINT '========================================';
PRINT 'CẬP NHẬT HOÀN TẤT!';
PRINT '========================================';
PRINT 'Đã thêm các cột cho VNPay:';
PRINT '  - PaymentMethod (0=COD, 1=VNPay)';
PRINT '  - PaymentStatus (0=Pending, 1=Paid, 2=Failed)';
PRINT '  - PaymentTransactionId (Mã GD VNPay)';
PRINT '  - PaymentDate (Ngày thanh toán)';
PRINT '========================================';
PRINT '';
PRINT 'Giờ bạn có thể chạy ứng dụng và test VNPay!';
PRINT '';

GO

-- Xem cấu trúc bảng Orders sau khi update
EXEC sp_help 'Orders';
GO



