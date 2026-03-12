@echo off
REM Script deploy tự động cho Windows
REM Chạy: DEPLOY_COMMANDS.bat

echo 🚀 Bắt đầu deploy...

REM 1. Cài đặt dependencies
echo 📦 Đang cài đặt Composer dependencies...
composer install --no-dev --optimize-autoloader

REM 2. Cấu hình .env (nếu chưa có)
if not exist .env (
    echo ⚙️  Đang tạo file .env...
    copy .env.example .env
    echo ⚠️  Vui lòng cấu hình file .env trước khi tiếp tục!
    echo    Sau đó chạy lại script này.
    pause
    exit /b 1
)

REM 3. Generate key (nếu chưa có)
findstr /C:"APP_KEY=base64:" .env >nul
if errorlevel 1 (
    echo 🔑 Đang generate application key...
    php artisan key:generate
)

REM 4. Chạy migrations
echo 🗄️  Đang chạy migrations...
php artisan migrate --force

REM 5. Clear cache
echo 🧹 Đang clear cache...
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

REM 6. Tạo storage link
echo 🔗 Đang tạo storage link...
php artisan storage:link

REM 7. Cache cho production
echo ⚡ Đang cache config và routes...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ✅ Deploy hoàn tất!
echo 🌐 Truy cập ứng dụng để kiểm tra.
pause

