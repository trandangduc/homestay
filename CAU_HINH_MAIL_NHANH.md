# Cấu hình Mail nhanh - Gửi email thật

## Vấn đề hiện tại
Email đang được log vào `storage/logs/laravel.log` thay vì gửi thật vì `MAIL_MAILER=log`.

## Giải pháp: Cấu hình SMTP

### Bước 1: Mở file `.env` và thêm/sửa các dòng sau:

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

### Bước 2: Tạo Gmail App Password (Nếu dùng Gmail)

1. Vào https://myaccount.google.com/security
2. Bật **2-Step Verification** (nếu chưa bật)
3. Vào **App passwords** (Mật khẩu ứng dụng)
4. Chọn **Mail** và **Other (Custom name)**
5. Nhập tên: "Homestay App"
6. Copy mật khẩu 16 ký tự được tạo
7. Dán vào `MAIL_PASSWORD` trong `.env`

**Lưu ý:** Không dùng mật khẩu Gmail thường, phải dùng App Password!

### Bước 3: Clear cache

```bash
php artisan config:clear
php artisan cache:clear
```

### Bước 4: Test lại

1. Vào `/forgot-password`
2. Nhập email của bạn
3. Kiểm tra hộp thư đến (và cả spam folder)

## Các lựa chọn khác

### Option 1: Mailtrap (Cho testing - Miễn phí)

1. Đăng ký tại https://mailtrap.io (miễn phí)
2. Lấy thông tin SMTP từ inbox
3. Cấu hình:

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

### Option 2: Outlook/Hotmail

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-mail.outlook.com
MAIL_PORT=587
MAIL_USERNAME=your-email@outlook.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@outlook.com
MAIL_FROM_NAME="${APP_NAME}"
```

## Kiểm tra email đã được gửi

Sau khi cấu hình, email sẽ được gửi thật đến hộp thư của bạn. Nếu không thấy:
1. Kiểm tra **Spam/Junk folder**
2. Kiểm tra log: `storage/logs/laravel.log` xem có lỗi không
3. Kiểm tra lại cấu hình trong `.env`
4. Đảm bảo đã clear cache

## Troubleshooting

### Lỗi: "Connection could not be established"
- Kiểm tra `MAIL_HOST` và `MAIL_PORT` có đúng không
- Thử đổi `MAIL_ENCRYPTION` từ `tls` sang `ssl` hoặc ngược lại

### Lỗi: "Authentication failed"
- Với Gmail: Đảm bảo dùng **App Password**, không phải mật khẩu thường
- Kiểm tra `MAIL_USERNAME` và `MAIL_PASSWORD` có đúng không

### Email vẫn không đến
- Kiểm tra spam folder
- Kiểm tra log file xem có lỗi gì không
- Thử dùng Mailtrap để test trước

