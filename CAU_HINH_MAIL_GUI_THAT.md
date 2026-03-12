# Hướng dẫn cấu hình Mail để GỬI EMAIL THẬT

## ⚠️ VẤN ĐỀ HIỆN TẠI

Hiện tại email chỉ được **LOG vào file** (`storage/logs/laravel.log`), **KHÔNG GỬI THẬT** vì:
- `MAIL_MAILER=log` trong `.env`

## ✅ GIẢI PHÁP: Cấu hình SMTP

### Bước 1: Mở file `.env` và cập nhật

**Tìm và thay đổi:**
```env
MAIL_MAILER=log
```

**Thành:**
```env
MAIL_MAILER=smtp
```

### Bước 2: Thêm cấu hình SMTP

#### Option 1: Gmail (Khuyến nghị cho development)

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

**⚠️ QUAN TRỌNG với Gmail:**
1. Vào [Google Account](https://myaccount.google.com/) → **Security**
2. Bật **2-Step Verification** (nếu chưa bật)
3. Tạo **App Password**:
   - Vào **Security** → **2-Step Verification** → **App passwords**
   - Chọn **Mail** và **Other (Custom name)**
   - Nhập tên: "Homestay App"
   - Copy **App Password** (16 ký tự, không có khoảng trắng)
4. Dùng **App Password** này trong `MAIL_PASSWORD`, KHÔNG dùng mật khẩu Gmail thường

#### Option 2: Mailtrap (Cho testing - Email không gửi thật, chỉ test)

1. Đăng ký tại [Mailtrap.io](https://mailtrap.io/) (miễn phí)
2. Vào **Inboxes** → Chọn inbox → **SMTP Settings**
3. Copy thông tin và cập nhật `.env`:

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

#### Option 3: Outlook/Hotmail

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

### Bước 3: Clear cache

Sau khi cập nhật `.env`, chạy:

```bash
php artisan config:clear
php artisan cache:clear
```

### Bước 4: Test gửi email

1. Vào trang quản lý phòng: `/landlord/rooms`
2. Tạo hóa đơn cho một hợp đồng
3. Kiểm tra email của người thuê

## 🔍 KIỂM TRA CẤU HÌNH

Chạy lệnh để xem cấu hình hiện tại:

```bash
php artisan config:show mail.default
```

Nếu thấy `log` → Email chỉ ghi vào log, không gửi thật
Nếu thấy `smtp` → Email sẽ được gửi qua SMTP

## ❌ XỬ LÝ LỖI

### Lỗi: "Connection could not be established"

- Kiểm tra `MAIL_HOST` và `MAIL_PORT` có đúng không
- Kiểm tra firewall/antivirus có chặn port không
- Thử đổi `MAIL_ENCRYPTION` từ `tls` sang `ssl` (port 465)

### Lỗi: "Authentication failed"

- **Gmail**: Đảm bảo đã dùng **App Password**, không phải mật khẩu thường
- Kiểm tra `MAIL_USERNAME` và `MAIL_PASSWORD` có đúng không
- Với Gmail: Đảm bảo đã bật 2-Step Verification

### Email không đến

- Kiểm tra **Spam/Junk folder**
- Nếu dùng Mailtrap, kiểm tra Mailtrap inbox
- Kiểm tra log: `storage/logs/laravel.log`
- Kiểm tra queue: Nếu dùng queue, chạy `php artisan queue:work`

## 📝 VÍ DỤ CẤU HÌNH ĐẦY ĐỦ

File `.env` của bạn nên có:

```env
# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=abcd efgh ijkl mnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Homestay.com"
```

**Lưu ý:** Với Gmail App Password, nếu có khoảng trắng, hãy bỏ khoảng trắng đi:
- ❌ `MAIL_PASSWORD=abcd efgh ijkl mnop`
- ✅ `MAIL_PASSWORD=abcdefghijklmnop`

## 🚀 PRODUCTION

Khi deploy lên production, nên dùng:
- **SendGrid**
- **Mailgun**
- **Amazon SES**
- **Postmark**

Các dịch vụ này có API key riêng và cấu hình khác nhau.

