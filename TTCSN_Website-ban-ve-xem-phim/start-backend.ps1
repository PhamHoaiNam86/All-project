# PowerShell script để chạy Backend CineMax
Write-Host "🚀 Khởi động Backend CineMax..." -ForegroundColor Green
Write-Host ""

# Chuyển đến thư mục Backend
Set-Location "$PSScriptRoot\Backend"

# Set environment variables
$env:DB_HOST = "127.0.0.1"
$env:DB_PORT = "3309"
$env:DB_DATABASE = "cinemax_db"
$env:DB_USERNAME = "root"
$env:DB_PASSWORD = ""

Write-Host "📋 Cấu hình:" -ForegroundColor Cyan
Write-Host "   DB_HOST=$env:DB_HOST"
Write-Host "   DB_PORT=$env:DB_PORT"
Write-Host "   DB_DATABASE=$env:DB_DATABASE"
Write-Host "   DB_USERNAME=$env:DB_USERNAME"
Write-Host ""

# Kiểm tra Maven Wrapper
if (Test-Path "mvnw.cmd") {
    Write-Host "✅ Tìm thấy Maven Wrapper" -ForegroundColor Green
    Write-Host ""
    Write-Host "🚀 Đang khởi động Spring Boot..." -ForegroundColor Yellow
    Write-Host "   Backend sẽ chạy tại: http://localhost:8082/api" -ForegroundColor Cyan
    Write-Host "   API Movies: http://localhost:8082/api/movies" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "   ⏹️  Nhấn Ctrl+C để dừng backend" -ForegroundColor Yellow
    Write-Host ""
    
    # Chạy Spring Boot
    .\mvnw.cmd spring-boot:run
} else {
    Write-Host "❌ Không tìm thấy mvnw.cmd!" -ForegroundColor Red
    Write-Host "💡 Vui lòng cài Maven hoặc đảm bảo Maven Wrapper có trong thư mục Backend" -ForegroundColor Yellow
    exit 1
}


