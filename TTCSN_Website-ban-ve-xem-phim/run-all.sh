#!/bin/bash

echo "🚀 Khởi động CineMax Website..."
echo ""

# Màu sắc
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Kiểm tra thư mục
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"
cd "$SCRIPT_DIR" || exit 1

echo "📋 Hướng dẫn chạy website:"
echo ""
echo "   Website cần 2 terminal chạy đồng thời:"
echo "   1. Backend (Spring Boot API)"
echo "   2. Frontend (ReactJS)"
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""

# Kiểm tra Backend
echo "🔍 Kiểm tra Backend..."
if [ -f "start-backend.sh" ]; then
    echo "✅ Script start-backend.sh tồn tại"
else
    echo "❌ Không tìm thấy start-backend.sh"
    exit 1
fi

# Kiểm tra Frontend
echo "🔍 Kiểm tra Frontend..."
if [ -d "Client" ]; then
    echo "✅ Thư mục Client tồn tại"
    
    if [ -f "Client/package.json" ]; then
        echo "✅ package.json tồn tại"
        
        # Kiểm tra node_modules
        if [ ! -d "Client/node_modules" ]; then
            echo "⚠️  node_modules chưa có, đang cài đặt..."
            cd Client && npm install && cd ..
        fi
    else
        echo "❌ Không tìm thấy package.json"
        exit 1
    fi
else
    echo "❌ Không tìm thấy thư mục Client"
    exit 1
fi

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "📝 CÁCH CHẠY:"
echo ""
echo "1. Terminal 1 - Chạy Backend:"
echo "   ${GREEN}cd /var/www/TTCSN_Website-ban-ve-xem-phim${NC}"
echo "   ${GREEN}./start-backend.sh${NC}"
echo ""
echo "2. Terminal 2 - Chạy Frontend (mở terminal mới):"
echo "   ${GREEN}cd /var/www/TTCSN_Website-ban-ve-xem-phim/Client${NC}"
echo "   ${GREEN}npm run dev${NC}"
echo ""
echo "3. Mở Browser:"
echo "   ${YELLOW}http://localhost:3000${NC}"
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "❓ Bạn muốn chạy gì?"
echo ""
echo "1) Chạy Backend"
echo "2) Chạy Frontend"
echo "3) Xem hướng dẫn"
echo "4) Thoát"
echo ""
read -p "Chọn (1-4): " choice

case $choice in
    1)
        echo ""
        echo "🚀 Đang khởi động Backend..."
        ./start-backend.sh
        ;;
    2)
        echo ""
        echo "🚀 Đang khởi động Frontend..."
        cd Client && npm run dev
        ;;
    3)
        echo ""
        echo "📖 Xem file CHAY_WEBSITE.md để biết chi tiết"
        cat CHAY_WEBSITE.md 2>/dev/null || echo "File CHAY_WEBSITE.md không tồn tại"
        ;;
    4)
        echo "👋 Tạm biệt!"
        exit 0
        ;;
    *)
        echo "❌ Lựa chọn không hợp lệ"
        exit 1
        ;;
esac



