# Hướng dẫn Setup trên máy mới

## Yêu cầu trước khi setup
- PHP >= 8.1
- Composer
- PostgreSQL hoặc MySQL
- Node.js và npm (nếu có frontend assets)

## Các bước setup

### Bước 1: Copy project và cấu hình .env

1. Copy toàn bộ project vào thư mục web server
2. Copy file `.env.example` thành `.env` (hoặc đã có file `.env` với cấu hình sẵn)
3. Kiểm tra các cấu hình trong `.env`:
   - `APP_NAME`
   - `APP_URL`
   - `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, etc.

### Bước 2: Cài đặt dependencies

```bash
composer install
```

### Bước 3: Tạo Application Key (nếu chưa có)

```bash
php artisan key:generate
```

**Lưu ý:** Nếu file `.env` đã có `APP_KEY` thì bỏ qua bước này.

### Bước 4: Chạy migrations

```bash
php artisan migrate
```

Hoặc nếu muốn chạy lại từ đầu (XÓA DỮ LIỆU CŨ):

```bash
php artisan migrate:fresh
```

### Bước 5: Chạy seeders (nếu có)

```bash
php artisan db:seed
```

Hoặc chạy seeder cụ thể:

```bash
php artisan db:seed --class=SetSuperAdminSeeder
```

### Bước 6: Tạo symbolic link cho storage

```bash
php artisan storage:link
```

**Quan trọng:** Bước này cần thiết để hiển thị ảnh đã upload.

### Bước 7: Clear cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### Bước 8: Set permissions (Linux/Mac)

Nếu trên Linux/Mac, cần set permissions:

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

**Windows:** Không cần bước này.

### Bước 9: Build assets (nếu có)

Nếu project có sử dụng Vite/Laravel Mix:

```bash
npm install
npm run build
```

Hoặc cho development:

```bash
npm run dev
```

## Tóm tắt các lệnh cần chạy (Windows)

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## Tóm tắt các lệnh cần chạy (Linux/Mac)

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
chmod -R 775 storage bootstrap/cache
```

## Kiểm tra sau khi setup

1. Truy cập `http://localhost:8000` (hoặc URL của bạn)
2. Kiểm tra đăng nhập/đăng ký
3. Kiểm tra upload ảnh có hoạt động không
4. Kiểm tra gửi email (nếu đã cấu hình mail)

## Lưu ý quan trọng

1. **Database:** Đảm bảo database đã được tạo trước khi chạy `migrate`
2. **Storage:** Sau khi chạy `storage:link`, kiểm tra xem có thư mục `public/storage` không
3. **Mail:** Nếu cần gửi email, cấu hình đầy đủ trong `.env` (xem `CAU_HINH_MAIL_NHANH.md`)
4. **Permissions:** Trên Linux/Mac, đảm bảo web server có quyền ghi vào `storage` và `bootstrap/cache`

## Troubleshooting

### Lỗi: "No application encryption key"
- Chạy: `php artisan key:generate`

### Lỗi: "SQLSTATE[HY000] [2002] Connection refused"
- Kiểm tra database đã chạy chưa
- Kiểm tra cấu hình `DB_HOST`, `DB_PORT` trong `.env`

### Lỗi: "The stream or file could not be opened"
- Chạy: `php artisan storage:link`
- Kiểm tra permissions trên `storage` và `bootstrap/cache`

### Ảnh không hiển thị
- Chạy: `php artisan storage:link`
- Kiểm tra `public/storage` có tồn tại không
- Kiểm tra permissions

### Email không gửi được
- Kiểm tra cấu hình mail trong `.env`
- Xem `CAU_HINH_MAIL_NHANH.md` để cấu hình SMTP

