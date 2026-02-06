#!/bin/bash

# Script để restart backend
echo "=== Restart Backend ==="
echo ""

# Tìm process Java đang chạy Spring Boot
PID=$(ps aux | grep -i "CineMaxApplication\|spring-boot:run" | grep -v grep | awk '{print $2}' | head -1)

if [ -n "$PID" ]; then
    echo "Đang dừng backend (PID: $PID)..."
    kill $PID
    sleep 2
    
    # Kiểm tra xem đã dừng chưa
    if ps -p $PID > /dev/null 2>&1; then
        echo "Force kill..."
        kill -9 $PID
    fi
    echo "✅ Đã dừng backend"
else
    echo "⚠️  Không tìm thấy backend đang chạy"
fi

echo ""
echo "Đang khởi động lại backend..."
cd Backend
nohup mvn spring-boot:run > ../backend.log 2>&1 &
NEW_PID=$!

echo "Backend đang khởi động (PID: $NEW_PID)..."
echo "Log file: backend.log"
echo ""
echo "Đợi 10 giây để backend khởi động..."
sleep 10

# Kiểm tra xem backend đã chạy chưa
if ps -p $NEW_PID > /dev/null 2>&1; then
    echo "✅ Backend đã khởi động thành công!"
    echo "   PID: $NEW_PID"
    echo "   Xem log: tail -f backend.log"
else
    echo "❌ Backend có thể chưa khởi động. Kiểm tra log:"
    echo "   tail -f backend.log"
fi



