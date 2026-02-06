@echo off
echo ========================================
echo   CAMERA EIS APP - TEST SCRIPT
echo ========================================
echo.

cd /d "%~dp0"

echo [1/3] Building project...
call gradlew assembleDebug
if %errorlevel% neq 0 (
    echo BUILD FAILED!
    pause
    exit /b 1
)

echo.
echo [2/3] Installing on connected device...
call gradlew installDebug
if %errorlevel% neq 0 (
    echo INSTALL FAILED! Please check:
    echo - Device is connected and USB debugging enabled
    echo - Only one device connected
    pause
    exit /b 1
)

echo.
echo [3/3] Launching app...
echo App should now be running on your device!
echo.
echo TEST CHECKLIST:
echo - Camera permission granted
echo - Camera preview visible
echo - EIS toggle works
echo - Photo capture saves file
echo - Video recording works
echo.
pause







