#!/bin/bash

# Script deploy tự động cho Linux/Mac
# Chạy: bash DEPLOY_COMMANDS.sh

echo "🚀 Bắt đầu deploy..."

# 1. Cài đặt dependencies
echo "📦 Đang cài đặt Composer dependencies..."
composer install --no-dev --optimize-autoloader

# 2. Cấu hình .env (nếu chưa có)
if [ ! -f .env ]; then
    echo "⚙️  Đang tạo file .env..."
    cp .env.example .env
    echo "⚠️  Vui lòng cấu hình file .env trước khi tiếp tục!"
    echo "   Sau đó chạy lại script này."
    exit 1
fi

# 3. Generate key (nếu chưa có)
if ! grep -q "APP_KEY=base64:" .env; then
    echo "🔑 Đang generate application key..."
    php artisan key:generate
fi

# 4. Chạy migrations
echo "🗄️  Đang chạy migrations..."
php artisan migrate --force

# 5. Clear cache
echo "🧹 Đang clear cache..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# 6. Tạo storage link
echo "🔗 Đang tạo storage link..."
php artisan storage:link

# 7. Set permissions (Linux/Mac)
echo "🔐 Đang set permissions..."
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || chown -R $USER:www-data storage bootstrap/cache

# 8. Cache cho production
echo "⚡ Đang cache config và routes..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Deploy hoàn tất!"
echo "🌐 Truy cập ứng dụng để kiểm tra."

