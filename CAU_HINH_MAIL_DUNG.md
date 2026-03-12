# ✅ Cấu hình Mail ĐÚNG

## ❌ Cấu hình SAI (của bạn):
```env
MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

**Vấn đề:**
- `127.0.0.1:2525` không có SMTP server chạy
- `MAIL_USERNAME=null` và `MAIL_PASSWORD=null` nên là chuỗi rỗng `""` hoặc giá trị thực

---

## ✅ Cấu hình ĐÚNG - Option 1: Mailtrap (Cho testing)

### Bước 1: Đăng ký Mailtrap
1. Vào [https://mailtrap.io/](https://mailtrap.io/)
2. Đăng ký tài khoản miễn phí
3. Vào **Inboxes** → Chọn inbox → **SMTP Settings** → **Integrations** → **Laravel**

### Bước 2: Copy thông tin và cập nhật `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username-here
MAIL_PASSWORD=your-mailtrap-password-here
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@homestay.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Lưu ý:** 
- Thay `your-mailtrap-username-here` và `your-mailtrap-password-here` bằng thông tin thật từ Mailtrap
- KHÔNG dùng `null`, phải có giá trị thật

### Bước 3: Clear cache
```bash
php artisan config:clear
```

---

## ✅ Cấu hình ĐÚNG - Option 2: Gmail SMTP (Gửi email thật)

### Bước 1: Tạo App Password cho Gmail
1. Vào [Google Account](https://myaccount.google.com/) → **Security**
2. Bật **2-Step Verification** (nếu chưa bật)
3. Vào **Security** → **2-Step Verification** → **App passwords**
4. Chọn **Mail** và **Other (Custom name)**
5. Nhập tên: "Homestay App"
6. Copy **App Password** (16 ký tự, không có khoảng trắng)

### Bước 2: Cập nhật `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-16-char-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Lưu ý:**
- Thay `your-email@gmail.com` bằng email Gmail của bạn
- Thay `your-16-char-app-password` bằng App Password vừa tạo
- KHÔNG dùng mật khẩu Gmail thường, PHẢI dùng App Password

### Bước 3: Clear cache
```bash
php artisan config:clear
```

---

## ✅ Cấu hình ĐÚNG - Option 3: Tạm thời dùng LOG (Chỉ để test)

Nếu bạn chỉ muốn test mà không cần gửi email thật:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@homestay.com
MAIL_FROM_NAME="${APP_NAME}"
```

Với cách này, email sẽ được ghi vào `storage/logs/laravel.log`. Bạn có thể mở file log để xem nội dung email.

---

## 🔍 Kiểm tra cấu hình

Sau khi cấu hình xong, test bằng cách:
1. Vào trang `/forgot-password`
2. Nhập email
3. Kiểm tra:
   - Nếu dùng Mailtrap: Vào Mailtrap inbox để xem email
   - Nếu dùng Gmail: Kiểm tra hộp thư đến (và spam)
   - Nếu dùng LOG: Mở `storage/logs/laravel.log` để xem

---

## ⚠️ Lưu ý quan trọng

1. **KHÔNG BAO GIỜ** commit file `.env` lên Git
2. Sau khi thay đổi `.env`, **LUÔN** chạy `php artisan config:clear`
3. Nếu dùng Gmail, **PHẢI** dùng App Password, không dùng mật khẩu thường
4. `MAIL_USERNAME` và `MAIL_PASSWORD` không được là `null`, phải là chuỗi rỗng `""` hoặc giá trị thật

---

## 📝 So sánh

| Cấu hình | Ưu điểm | Nhược điểm |
|----------|--------|------------|
| **Mailtrap** | Miễn phí, dễ test, không spam inbox | Email không gửi thật, chỉ test |
| **Gmail** | Gửi email thật, miễn phí | Cần App Password, có giới hạn |
| **LOG** | Không cần cấu hình | Email không gửi thật, chỉ ghi log |

