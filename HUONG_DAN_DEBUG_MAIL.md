# Hướng dẫn Debug Mail - Quên mật khẩu

## Cách kiểm tra lỗi gửi mail

### 1. Kiểm tra cấu hình mail hiện tại

Truy cập: `http://127.0.0.1:8000/test-mail-config` (chỉ hoạt động khi `APP_DEBUG=true`)

Hoặc kiểm tra file `.env`:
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

### 2. Kiểm tra log file

Xem log chi tiết tại: `storage/logs/laravel.log`

Tìm các dòng có chứa:
- `Password reset attempt`
- `Failed to send password reset email`
- `SMTP Connection Error`

### 3. Các lỗi thường gặp

#### Lỗi 1: Mail driver là "log"
**Triệu chứng:** Email không được gửi, chỉ ghi vào log
**Giải pháp:** Đổi `MAIL_MAILER=log` thành `MAIL_MAILER=smtp` trong `.env`

#### Lỗi 2: SMTP Connection Error
**Triệu chứng:** Lỗi kết nối SMTP
**Giải pháp:** 
- Kiểm tra `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`
- Với Gmail: Sử dụng App Password (không phải mật khẩu thường)
- Kiểm tra firewall/antivirus có chặn port 587/465 không

#### Lỗi 3: Authentication failed
**Triệu chứng:** Lỗi xác thực
**Giải pháp:**
- Gmail: Tạo App Password tại https://myaccount.google.com/apppasswords
- Đảm bảo 2-Step Verification đã bật

### 4. Test gửi mail

Sau khi cấu hình, thử quên mật khẩu:
1. Vào trang quên mật khẩu
2. Nhập email
3. Xem alert/error message hiển thị
4. Kiểm tra `storage/logs/laravel.log` để xem chi tiết

### 5. Debug trong code

Controller đã được cải thiện với:
- ✅ Logging chi tiết mọi bước
- ✅ Kiểm tra cấu hình mail trước khi gửi
- ✅ Hiển thị lỗi cụ thể trong alert
- ✅ Console log mail config (khi APP_DEBUG=true)

### 6. Cấu hình Gmail nhanh

1. Vào https://myaccount.google.com/security
2. Bật 2-Step Verification
3. Tạo App Password: https://myaccount.google.com/apppasswords
4. Copy App Password (16 ký tự)
5. Cập nhật `.env`:
   ```
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=your-email@gmail.com
   MAIL_PASSWORD=xxxx xxxx xxxx xxxx  (App Password, không có dấu cách)
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS=your-email@gmail.com
   MAIL_FROM_NAME="Homestay.com"
   ```
6. Chạy: `php artisan config:clear`
7. Test lại

