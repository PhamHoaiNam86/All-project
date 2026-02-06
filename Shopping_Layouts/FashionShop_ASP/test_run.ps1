# Test script for Fashion Shop ASP.NET project
Write-Host "=======================================" -ForegroundColor Green
Write-Host "    Fashion Shop ASP.NET Test" -ForegroundColor Green
Write-Host "=======================================" -ForegroundColor Green
Write-Host ""

# Check if project files exist
$projectFile = "FashionShop.csproj"
$webConfig = "Web.config"
$globalAsax = "Global.asax"

Write-Host "Checking project files..." -ForegroundColor Yellow
if (Test-Path $projectFile) {
    Write-Host "✓ $projectFile exists" -ForegroundColor Green
} else {
    Write-Host "✗ $projectFile missing" -ForegroundColor Red
}

if (Test-Path $webConfig) {
    Write-Host "✓ $webConfig exists" -ForegroundColor Green
} else {
    Write-Host "✗ $webConfig missing" -ForegroundColor Red
}

if (Test-Path $globalAsax) {
    Write-Host "✓ $globalAsax exists" -ForegroundColor Green
} else {
    Write-Host "✗ $globalAsax missing" -ForegroundColor Red
}

# Check directories
$dirs = @("Controllers", "Views", "Content", "Scripts", "images", "fonts")
Write-Host ""
Write-Host "Checking directories..." -ForegroundColor Yellow
foreach ($dir in $dirs) {
    if (Test-Path $dir) {
        Write-Host "✓ $dir/ exists" -ForegroundColor Green
    } else {
        Write-Host "✗ $dir/ missing" -ForegroundColor Red
    }
}

# Check port configuration
Write-Host ""
Write-Host "Checking port configuration..." -ForegroundColor Yellow
$content = Get-Content $projectFile -Raw
if ($content -match "8086") {
    Write-Host "✓ Port configured to 8086" -ForegroundColor Green
} else {
    Write-Host "✗ Port not configured correctly" -ForegroundColor Red
}

Write-Host ""
Write-Host "=======================================" -ForegroundColor Green
Write-Host "Test completed. Check results above." -ForegroundColor Green
Write-Host "To run the project:" -ForegroundColor Yellow
Write-Host "1. Open in Visual Studio" -ForegroundColor White
Write-Host "2. Restore NuGet packages" -ForegroundColor White
Write-Host "3. Press F5 or click Start" -ForegroundColor White
Write-Host "4. Visit: http://localhost:8086/" -ForegroundColor White
Write-Host "=======================================" -ForegroundColor Green

Read-Host "Press Enter to exit"

