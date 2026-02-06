@echo off
setlocal enabledelayedexpansion
echo ========================================
echo CHAY UNG DUNG THIET BI DIEN TU
echo ========================================
echo.

REM Tìm đường dẫn dotnet
set "DOTNET_PATH="
if exist "C:\Program Files\dotnet\dotnet.exe" (
    set "DOTNET_PATH=C:\Program Files\dotnet\dotnet.exe"
) else if exist "C:\Program Files (x86)\dotnet\dotnet.exe" (
    set "DOTNET_PATH=C:\Program Files (x86)\dotnet\dotnet.exe"
) else (
    echo [LOI] Khong tim thay .NET SDK!
    echo Vui long cai dat .NET SDK 8.0 tu: https://dotnet.microsoft.com/download
    pause
    exit /b 1
)

REM Kiểm tra version
"%DOTNET_PATH%" --version >nul 2>&1
if !errorlevel! neq 0 (
    echo [LOI] .NET SDK khong hoat dong!
    pause
    exit /b 1
)

echo [OK] .NET SDK da san sang
"%DOTNET_PATH%" --version
echo.
echo [DANG KHOI DONG] Ung dung tren port 8085...
echo [TRUY CAP] http://localhost:8085
echo.
echo Nhan Ctrl+C de dung ung dung
echo.

REM Chạy ứng dụng
cd /d "%~dp0"
"%DOTNET_PATH%" run --urls "http://localhost:8085"

pause

