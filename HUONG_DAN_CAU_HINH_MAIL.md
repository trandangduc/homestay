# Hướng dẫn cấu hình Mail cho chức năng Quên mật khẩu

## 1. Cấu hình trong file `.env`

Thêm các dòng sau vào file `.env` của bạn:

### Cấu hình Gmail (Khuyến nghị cho development)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Lưu ý:** Với Gmail, bạn cần tạo "App Password" thay vì dùng mật khẩu thường:
1. Vào Google Account → Security
2. Bật 2-Step Verification
3. Tạo App Password cho "Mail"
4. Dùng App Password này trong `MAIL_PASSWORD`

### Cấu hình Mailtrap (Cho testing)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@homestay.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Cấu hình SMTP khác (Outlook, Yahoo, etc.)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-mail.outlook.com  # Hoặc smtp.mail.yahoo.com
MAIL_PORT=587
MAIL_USERNAME=your-email@outlook.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@outlook.com
MAIL_FROM_NAME="${APP_NAME}"
```

## 2. Kiểm tra cấu hình

Sau khi cấu hình, chạy lệnh sau để clear cache:

```bash
php artisan config:clear
php artisan cache:clear
```

## 3. Test gửi email

### Cách 1: Test trực tiếp từ form quên mật khẩu

1. Vào trang `/forgot-password`
2. Nhập email của bạn
3. Kiểm tra hộp thư đến (hoặc Mailtrap inbox nếu dùng Mailtrap)

### Cách 2: Test bằng Tinker

```bash
php artisan tinker
```

```php
$user = \App\Models\User::where('email', 'your-email@example.com')->first();
$user->sendPasswordResetNotification('test-token');
```

## 4. Xử lý lỗi thường gặp

### Lỗi: "Connection could not be established"

- Kiểm tra `MAIL_HOST` và `MAIL_PORT` có đúng không
- Kiểm tra firewall có chặn port không
- Thử đổi `MAIL_ENCRYPTION` từ `tls` sang `ssl` hoặc ngược lại

### Lỗi: "Authentication failed"

- Với Gmail: Đảm bảo đã dùng App Password, không phải mật khẩu thường
- Kiểm tra `MAIL_USERNAME` và `MAIL_PASSWORD` có đúng không
- Với Gmail: Đảm bảo đã bật "Less secure app access" hoặc dùng App Password

### Email không đến

- Kiểm tra spam/junk folder
- Nếu dùng Mailtrap, kiểm tra Mailtrap inbox
- Kiểm tra log: `storage/logs/laravel.log`
- Kiểm tra queue: Nếu dùng queue, chạy `php artisan queue:work`

## 5. Sử dụng Queue (Tùy chọn)

Để gửi email qua queue (không chặn request), cập nhật:

```env
QUEUE_CONNECTION=database
```

Sau đó chạy:
```bash
php artisan queue:work
```

Và cập nhật `ResetPasswordNotification` để implement `ShouldQueue`:

```php
class ResetPasswordNotification extends Notification implements ShouldQueue
{
    // ...
}
```

## 6. Cấu hình cho Production

Khi deploy lên production, nên sử dụng:
- **SendGrid**
- **Mailgun**
- **Amazon SES**
- **Postmark**

Ví dụ với SendGrid:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your-sendgrid-api-key
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

## 7. Kiểm tra email đã được gửi

Nếu dùng `MAIL_MAILER=log`, email sẽ được lưu vào:
- `storage/logs/laravel.log`

Để xem email trong log:
```bash
tail -f storage/logs/laravel.log | grep "ResetPasswordNotification"
```

