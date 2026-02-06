#!/bin/bash

echo "🚀 Khởi động Backend CineMax..."
echo ""

# Chuyển đến thư mục Backend
cd "$(dirname "$0")/Backend" || exit 1

# Kiểm tra Maven
if ! command -v mvn &> /dev/null; then
    echo "❌ Maven chưa được cài đặt!"
    echo ""
    echo "💡 Cài Maven bằng lệnh:"
    echo "   sudo apt update && sudo apt install maven -y"
    exit 1
fi

# Kiểm tra MySQL
if ! command -v mysql &> /dev/null; then
    echo "⚠️  MySQL chưa được cài đặt hoặc không có trong PATH"
    echo ""
fi

# Set environment variables
export DB_HOST=127.0.0.1
export DB_PORT=3309
export DB_DATABASE=cinemax_db
export DB_USERNAME=root
export DB_PASSWORD=

echo "📋 Cấu hình:"
echo "   DB_HOST=$DB_HOST"
echo "   DB_PORT=$DB_PORT"
echo "   DB_DATABASE=$DB_DATABASE"
echo "   DB_USERNAME=$DB_USERNAME"
echo ""

# Kiểm tra database
echo "🔍 Kiểm tra database..."
if mysql -u root -P 3309 -e "USE cinemax_db;" 2>/dev/null; then
    MOVIE_COUNT=$(mysql -u root -P 3309 -e "SELECT COUNT(*) FROM cinemax_db.movies;" 2>/dev/null | tail -1)
    if [ "$MOVIE_COUNT" -gt 0 ] 2>/dev/null; then
        echo "✅ Database có $MOVIE_COUNT phim"
    else
        echo "⚠️  Database trống - Có thể cần import dữ liệu"
        echo "   Chạy: cd Backend && ./import-db-simple.sh"
    fi
else
    echo "⚠️  Database chưa tồn tại - Có thể cần import database"
    echo "   Chạy: cd Backend && ./import-db-simple.sh"
fi

echo ""
echo "🚀 Đang khởi động Spring Boot..."
echo "   Backend sẽ chạy tại: http://localhost:8082/api"
echo "   API Movies: http://localhost:8082/api/movies"
echo ""
echo "   ⏹️  Nhấn Ctrl+C để dừng backend"
echo ""

# Chạy Spring Boot
mvn spring-boot:run




