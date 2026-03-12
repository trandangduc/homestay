# Hướng dẫn Deploy lên máy khác

## 📋 Các bước cần thực hiện

### Bước 1: Copy code lên máy mới

**Nếu dùng Git:**
```bash
git clone <repository-url>
cd homestay
```

**Hoặc copy toàn bộ thư mục project lên máy mới**

---

### Bước 2: Cài đặt dependencies

```bash
# Cài đặt Composer dependencies
composer install --no-dev --optimize-autoloader
```

**Lưu ý:** Nếu máy chưa có Composer, cài đặt trước:
- Windows: Download từ https://getcomposer.org/download/
- Linux/Mac: `curl -sS https://getcomposer.org/installer | php`

---

### Bước 3: Cấu hình môi trường

```bash
# Copy file .env.example thành .env (nếu chưa có)
cp .env.example .env

# Hoặc tạo file .env mới và cấu hình
```

**Cấu hình file `.env`:**
```env
APP_NAME="Homestay"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_TIMEZONE=Asia/Ho_Chi_Minh
APP_URL=http://your-domain.com

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Các cấu hình khác...
```

---

### Bước 4: Generate Application Key

```bash
php artisan key:generate
```

---

### Bước 5: Chạy Migrations

```bash
# Chạy tất cả migrations
php artisan migrate --force
```

**Lưu ý:** `--force` để chạy trong production mode

---

### Bước 6: Clear và Cache Config

```bash
# Clear cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Cache cho production (tùy chọn, tăng tốc độ)
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

### Bước 7: Tạo Storage Link

```bash
# Tạo symbolic link cho storage
php artisan storage:link
```

---

### Bước 8: Set Permissions (Linux/Mac)

```bash
# Set permissions cho storage và cache
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Hoặc nếu dùng user khác
chown -R $USER:www-data storage bootstrap/cache
```

**Windows:** Không cần set permissions, nhưng đảm bảo thư mục `storage` và `bootstrap/cache` có quyền ghi.

---

### Bước 9: Chạy Seeders (Nếu cần)

```bash
# Chạy seeders để tạo dữ liệu mẫu
php artisan db:seed

# Hoặc chạy seeder cụ thể
php artisan db:seed --class=SetSuperAdminSeeder
```

---

## 🚀 Tóm tắt các lệnh (Copy & Paste)

**Cho máy mới (chưa có code):**
```bash
# 1. Clone hoặc copy code
git clone <repository-url>
cd homestay

# 2. Cài đặt dependencies
composer install --no-dev --optimize-autoloader

# 3. Cấu hình .env
cp .env.example .env
# Sau đó sửa file .env với thông tin database của bạn

# 4. Generate key
php artisan key:generate

# 5. Chạy migrations
php artisan migrate --force

# 6. Clear cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# 7. Tạo storage link
php artisan storage:link

# 8. (Linux/Mac) Set permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

**Cho máy đã có code (update):**
```bash
# 1. Pull code mới (nếu dùng Git)
git pull origin main

# 2. Cài đặt dependencies mới
composer install --no-dev --optimize-autoloader

# 3. Chạy migrations mới
php artisan migrate --force

# 4. Clear và cache lại
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Tạo storage link (nếu chưa có)
php artisan storage:link
```

---

## ⚙️ Cấu hình Web Server

### Apache (.htaccess đã có sẵn)

Đảm bảo `mod_rewrite` đã được bật.

### Nginx

Thêm vào config:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    include fastcgi_params;
}
```

---

## 🔍 Kiểm tra sau khi deploy

1. **Kiểm tra database connection:**
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

2. **Kiểm tra routes:**
```bash
php artisan route:list
```

3. **Kiểm tra storage link:**
```bash
ls -la public/storage
# Phải thấy link đến storage/app/public
```

4. **Test ứng dụng:**
- Truy cập URL và kiểm tra trang chủ
- Đăng nhập/đăng ký
- Upload ảnh
- Tạo listing

---

## 🐛 Troubleshooting

### Lỗi: "Class not found"
```bash
composer dump-autoload
php artisan config:clear
```

### Lỗi: "Storage link failed"
```bash
# Xóa link cũ (nếu có)
rm public/storage

# Tạo lại
php artisan storage:link
```

### Lỗi: "Permission denied"
```bash
# Linux/Mac
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Lỗi: "Migration failed"
```bash
# Kiểm tra database connection trong .env
# Sau đó chạy lại
php artisan migrate:status
php artisan migrate --force
```

### Lỗi: "APP_KEY not set"
```bash
php artisan key:generate
php artisan config:clear
```

---

## 📝 Checklist

- [ ] Code đã được copy/clone
- [ ] Composer dependencies đã cài đặt
- [ ] File `.env` đã được cấu hình
- [ ] APP_KEY đã được generate
- [ ] Migrations đã chạy thành công
- [ ] Cache đã được clear
- [ ] Storage link đã được tạo
- [ ] Permissions đã được set (Linux/Mac)
- [ ] Web server đã được cấu hình
- [ ] Ứng dụng đã hoạt động

---

## 💡 Tips

1. **Backup database trước khi migrate:**
```bash
pg_dump -U username -d database_name > backup.sql
```

2. **Chạy migrations từng bước (nếu cần):**
```bash
php artisan migrate --step
```

3. **Rollback migration (nếu có lỗi):**
```bash
php artisan migrate:rollback
```

4. **Xem status migrations:**
```bash
php artisan migrate:status
```

---

**Chúc bạn deploy thành công! 🎉**

