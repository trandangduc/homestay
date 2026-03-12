# 🔧 Hướng dẫn sửa lỗi Mail Connection

## ❌ Lỗi hiện tại:
```
Connection could not be established with host "127.0.0.1:2525"
```

## ✅ Giải pháp nhanh (Tạm thời - chỉ để test):

### Option 1: Dùng LOG driver (Email chỉ ghi vào file log)

Mở file `.env` và thay đổi:
```env
MAIL_MAILER=log
```

Sau đó chạy:
```bash
php artisan config:clear
```

**Lưu ý:** Với cách này, email sẽ được ghi vào `storage/logs/laravel.log` thay vì gửi thật. Bạn có thể mở file log để xem nội dung email và link reset password.

---

## ✅ Giải pháp đúng (Gửi email thật):

### Option 1: Dùng Gmail SMTP (Khuyến nghị)

1. **Mở file `.env`** và cập nhật:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password-here
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

2. **Tạo App Password cho Gmail:**
   - Vào [Google Account](https://myaccount.google.com/) → **Security**
   - Bật **2-Step Verification** (nếu chưa bật)
   - Vào **Security** → **2-Step Verification** → **App passwords**
   - Chọn **Mail** và **Other (Custom name)**
   - Nhập tên: "Homestay App"
   - Copy **App Password** (16 ký tự)
   - Dán vào `MAIL_PASSWORD` trong `.env`

3. **Clear cache:**
```bash
php artisan config:clear
php artisan cache:clear
```

---

### Option 2: Dùng Mailtrap (Cho testing - Email không gửi thật)

1. Đăng ký tại [Mailtrap.io](https://mailtrap.io/) (miễn phí)
2. Vào **Inboxes** → Chọn inbox → **SMTP Settings** → **Integrations** → **Laravel**
3. Copy thông tin và cập nhật vào `.env`:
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

4. **Clear cache:**
```bash
php artisan config:clear
```

---

### Option 3: Dùng SMTP server khác

Nếu bạn có SMTP server riêng, cập nhật trong `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-server.com
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 🔍 Kiểm tra cấu hình

Sau khi cấu hình xong, test bằng cách:
1. Vào trang `/forgot-password`
2. Nhập email
3. Kiểm tra email inbox (hoặc Mailtrap inbox nếu dùng Mailtrap)

---

## ⚠️ Lưu ý quan trọng

- **KHÔNG BAO GIỜ** commit file `.env` lên Git
- Nếu dùng Gmail, **PHẢI** dùng App Password, không dùng mật khẩu Gmail thường
- Sau khi thay đổi `.env`, **LUÔN** chạy `php artisan config:clear`

---

## 📝 Xem thêm

Xem file `CAU_HINH_MAIL_GUI_THAT.md` để biết chi tiết hơn.

