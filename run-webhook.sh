#!/bin/bash

# Script chạy Bot qua Webhook (Local) bằng Ngrok
# Yêu cầu: Đã cài ngrok và cấu hình authtoken (ngrok config add-authtoken <token>)

set -e

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_ROOT"

# Màu cho terminal output
RED='\033[0;31m'
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m'

echo -e "${BLUE}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║     Laravel Server + Telegram Webhook (Ngrok)             ║${NC}"
echo -e "${BLUE}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""

if ! command -v ngrok &> /dev/null; then
    echo -e "${RED}❌ Ngrok chưa được cài đặt!${NC}"
    echo "Hãy cài ngrok (brew install ngrok) và chạy: ngrok config add-authtoken <token_cua_ban>"
    exit 1
fi

# Cleanup tiến trình cũ nếu bị treo
pkill -f "artisan serve" 2>/dev/null || true
pkill -f "ngrok" 2>/dev/null || true

LOCAL_DB_HOST="${LOCAL_DB_HOST:-127.0.0.1}"
LOCAL_DB_PORT="${LOCAL_DB_PORT:-3306}"
LOCAL_REDIS_HOST="${LOCAL_REDIS_HOST:-127.0.0.1}"
LOCAL_REDIS_PORT="${LOCAL_REDIS_PORT:-6379}"

echo -e "${GREEN}✓ Starting Laravel server...${NC}"
env DB_HOST="$LOCAL_DB_HOST" DB_PORT="$LOCAL_DB_PORT" REDIS_HOST="$LOCAL_REDIS_HOST" REDIS_PORT="$LOCAL_REDIS_PORT" php artisan serve --host=127.0.0.1 --port=8000 &
SERVER_PID=$!

sleep 2

echo -e "${GREEN}✓ Khởi động ngrok port 8000...${NC}"
# Khởi động ngrok ngầm và lưu log
ngrok http 8000 --log=stdout > ngrok.log &
NGROK_PID=$!

echo -e "${YELLOW}Đang đợi ngrok lấy URL công khai...${NC}"
sleep 4

# Lấy URL HTTPS từ API local của ngrok (sử dụng curl chuẩn)
if command -v curl &> /dev/null; then
    NGROK_URL=$(curl -s http://localhost:4040/api/tunnels | grep -o '"public_url":"https://[^"]*"' | grep -m 1 . | cut -d '"' -f 4)
else
    echo -e "${RED}Lỗi: curl không khả dụng.${NC}"
    kill $SERVER_PID $NGROK_PID
    exit 1
fi

if [ -z "$NGROK_URL" ]; then
    echo -e "${RED}❌ Không thể lấy được URL từ ngrok. Kiểm tra ngrok.log${NC}"
    kill $SERVER_PID $NGROK_PID
    exit 1
fi

echo -e "${GREEN}✓ Ngrok URL: ${NGROK_URL}${NC}"

echo -e "${GREEN}✓ Đăng ký Webhook với Telegram...${NC}"
php artisan nutgram:hook:set "${NGROK_URL}/telegram-webhook"

echo ""
echo -e "${BLUE}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}✓ Hệ thống đã sẵn sàng với Webhook siêu tốc!${NC}"
echo -e "${BLUE}╠════════════════════════════════════════════════════════════╣${NC}"
echo -e "  Admin Panel:  ${YELLOW}http://127.0.0.1:8000${NC}"
echo -e "  Webhook URL:  ${YELLOW}${NGROK_URL}/telegram-webhook${NC}"
echo ""
echo -e "  Process IDs:"
echo -e "    - Laravel: ${YELLOW}$SERVER_PID${NC}"
echo -e "    - Ngrok:   ${YELLOW}$NGROK_PID${NC}"
echo -e "${BLUE}╠════════════════════════════════════════════════════════════╣${NC}"
echo -e "  Để dừng, nhấn Ctrl+C (Webhook sẽ tự được gỡ bỏ)"
echo -e "${BLUE}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""

# Xóa webhook khi script dừng
cleanup() {
    echo ""
    echo -e "${YELLOW}Đang gỡ bỏ Webhook và tắt server...${NC}"
    php artisan nutgram:hook:remove || true
    kill $SERVER_PID $NGROK_PID 2>/dev/null
    exit
}

trap cleanup EXIT INT TERM

wait
