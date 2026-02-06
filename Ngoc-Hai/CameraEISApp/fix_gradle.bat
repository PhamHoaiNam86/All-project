@echo off
echo ========================================
echo FIX GRADLE BUILD ERROR
echo ========================================
echo.

echo [1/4] Stopping Gradle daemon...
call gradlew.bat --stop
if errorlevel 1 (
    echo Warning: gradlew.bat not found, trying alternative...
    cd ..
    call gradlew.bat --stop
    cd CameraEISApp
)
echo.

echo [2/4] Cleaning project...
call gradlew.bat clean
if errorlevel 1 (
    echo Warning: gradlew.bat not found, skipping clean...
)
echo.

echo [3/4] Invalidating Gradle cache...
if exist "%USERPROFILE%\.gradle\caches" (
    echo Deleting Gradle cache...
    rd /s /q "%USERPROFILE%\.gradle\caches" 2>nul
    echo Cache deleted.
) else (
    echo Cache folder not found, skipping...
)
echo.

echo [4/4] Rebuilding project...
call gradlew.bat build --refresh-dependencies
if errorlevel 1 (
    echo.
    echo ========================================
    echo ERROR: Build failed!
    echo ========================================
    echo.
    echo Please try:
    echo 1. Open Android Studio
    echo 2. File ^> Invalidate Caches / Restart
    echo 3. File ^> Sync Project with Gradle Files
    echo.
    pause
    exit /b 1
)

echo.
echo ========================================
echo SUCCESS: Build completed!
echo ========================================
echo.
echo Next steps:
echo 1. Open Android Studio
echo 2. File ^> Sync Project with Gradle Files
echo 3. Run the app
echo.
pause


