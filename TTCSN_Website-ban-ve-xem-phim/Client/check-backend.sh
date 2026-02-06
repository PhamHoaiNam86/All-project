#!/bin/bash

echo "🔍 Kiểm tra Backend và Database..."
echo ""

# Check backend
echo "1. Kiểm tra Backend API..."
if curl -s http://localhost:8080/api/movies > /dev/null 2>&1; then
    echo "✅ Backend đang chạy tại http://localhost:8080/api"
    echo ""
    echo "   Test API:"
    curl -s http://localhost:8080/api/movies | head -20
    echo ""
else
    echo "❌ Backend chưa chạy!"
    echo ""
    echo "   Chạy backend bằng lệnh:"
    echo "   cd Backend && ./run-simple.sh"
    echo ""
fi

# Check database
echo "2. Kiểm tra Database..."
if mysql -u root -e "USE cinemax_db;" 2>/dev/null; then
    echo "✅ Database cinemax_db tồn tại"
    echo ""
    echo "   Số lượng phim trong database:"
    mysql -u root -e "SELECT COUNT(*) as 'Total Movies' FROM cinemax_db.movies;" 2>/dev/null || echo "   Không thể kết nối database"
    echo ""
    echo "   Mẫu dữ liệu phim:"
    mysql -u root -e "SELECT id, title, titleVietnamese, status FROM cinemax_db.movies LIMIT 5;" 2>/dev/null || echo "   Không thể truy vấn database"
    echo ""
else
    echo "❌ Database cinemax_db chưa tồn tại!"
    echo ""
    echo "   Import database bằng lệnh:"
    echo "   cd Backend && ./import-db-simple.sh"
    echo ""
fi

echo "3. Kiểm tra CORS..."
echo "   Kiểm tra Backend/src/main/resources/application.properties"
echo "   Đảm bảo có: spring.web.cors.allowed-origins=http://localhost:3000"
echo ""

echo "✅ Kiểm tra hoàn tất!"
echo ""
echo "📝 Nếu có lỗi, xem thêm: Client/DEBUG.md"




