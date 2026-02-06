# Script chạy ứng dụng - PowerShell
Write-Host "========================================" -ForegroundColor Green
Write-Host "CHAY UNG DUNG THIET BI DIEN TU" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""

# Tìm đường dẫn dotnet
$dotnetPath = $null
if (Test-Path "C:\Program Files\dotnet\dotnet.exe") {
    $dotnetPath = "C:\Program Files\dotnet\dotnet.exe"
} elseif (Test-Path "C:\Program Files (x86)\dotnet\dotnet.exe") {
    $dotnetPath = "C:\Program Files (x86)\dotnet\dotnet.exe"
} else {
    Write-Host "[LOI] Khong tim thay .NET SDK!" -ForegroundColor Red
    Write-Host "Vui long cai dat .NET SDK 8.0 tu: https://dotnet.microsoft.com/download" -ForegroundColor Yellow
    exit 1
}

# Kiểm tra version
$version = & $dotnetPath --version 2>&1
if ($LASTEXITCODE -ne 0) {
    Write-Host "[LOI] .NET SDK khong hoat dong!" -ForegroundColor Red
    exit 1
}

Write-Host "[OK] .NET SDK da san sang: $version" -ForegroundColor Green
Write-Host ""
Write-Host "[DANG KHOI DONG] Ung dung tren port 8085..." -ForegroundColor Cyan
Write-Host "[TRUY CAP] http://localhost:8085" -ForegroundColor Yellow
Write-Host ""
Write-Host "Nhan Ctrl+C de dung ung dung" -ForegroundColor Gray
Write-Host ""

# Chạy ứng dụng
Set-Location $PSScriptRoot
& $dotnetPath run --urls "http://localhost:8085"
