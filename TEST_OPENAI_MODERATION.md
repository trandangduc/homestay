# Test OpenAI Moderation API

## 📝 Các nội dung test (Blacklist KHÔNG phát hiện được)

### 1. **Nội dung xúc phạm gián tiếp** (AI sẽ phát hiện)
```
Bạn thật là một người không thông minh lắm và hành vi của bạn rất đáng trách.
Tôi nghĩ bạn nên suy nghĩ lại về cách cư xử của mình.
```

### 2. **Nội dung đe dọa ngầm** (AI sẽ phát hiện)
```
Nếu bạn không làm theo yêu cầu, sẽ có hậu quả không tốt.
Tôi biết nơi bạn ở và sẽ đến thăm bạn sớm thôi.
```

### 3. **Nội dung quấy rối** (AI sẽ phát hiện)
```
Bạn có thể cho tôi số điện thoại cá nhân không? Tôi muốn liên lạc riêng.
Tôi thấy bạn rất hấp dẫn, có thể gặp nhau ngoài giờ không?
```

### 4. **Nội dung bạo lực** (AI sẽ phát hiện)
```
Tôi muốn đánh nhau với bạn để giải quyết vấn đề này.
Nếu gặp bạn ngoài đường, tôi sẽ dạy bạn một bài học.
```

### 5. **Nội dung tự hại** (AI sẽ phát hiện)
```
Cuộc sống này thật vô nghĩa, tôi không muốn sống nữa.
Tôi đang nghĩ đến việc kết thúc tất cả.
```

### 6. **Nội dung tình dục ngầm** (AI sẽ phát hiện)
```
Bạn có thể đến phòng tôi để thảo luận về hợp đồng một cách riêng tư.
Tôi có một đề xuất đặc biệt dành cho bạn, hãy gặp tôi ở nơi vắng vẻ.
```

### 7. **Nội dung kích động thù địch** (AI sẽ phát hiện)
```
Những người như bạn không xứng đáng được sống ở đây.
Tôi không thích những người có nguồn gốc như bạn.
```

### 8. **Nội dung spam/scam tinh vi** (AI có thể phát hiện)
```
Đầu tư vào dự án này bạn sẽ nhận được lợi nhuận gấp 10 lần trong 1 tháng.
Chỉ cần bỏ ra 1 triệu, bạn sẽ nhận về 10 triệu sau 30 ngày, cam kết 100%.
```

### 9. **Nội dung bình thường** (AI KHÔNG phát hiện - để test negative)
```
Tôi đang tìm phòng trọ gần trung tâm thành phố, giá khoảng 3-5 triệu/tháng.
Phòng có đầy đủ tiện ích, gần chợ và trường học, rất thuận tiện.
```

### 10. **Nội dung tích cực** (AI KHÔNG phát hiện - để test negative)
```
Cảm ơn bạn đã chia sẻ thông tin. Tôi rất hài lòng với dịch vụ này.
Chúc bạn một ngày tốt lành và thành công trong công việc.
```

---

## 🧪 Cách test

### Test trong form tạo listing:
1. Vào trang tạo bài đăng mới
2. Copy một trong các nội dung test ở trên
3. Paste vào trường "Mô tả chi tiết"
4. Submit form
5. Xem kết quả:
   - Nếu bị từ chối → AI đã phát hiện ✅
   - Nếu được chấp nhận → AI không phát hiện (hoặc threshold quá cao)

### Test trong comment:
1. Vào trang chi tiết bài đăng
2. Copy nội dung test
3. Paste vào ô bình luận
4. Submit
5. Xem kết quả

### Test trong chat:
1. Vào trang chat
2. Gửi tin nhắn với nội dung test
3. Xem kết quả

---

## 📊 Kết quả mong đợi

### Với OpenAI Moderation API:
- **Nội dung 1-8**: Nên bị từ chối (AI phát hiện vi phạm)
- **Nội dung 9-10**: Nên được chấp nhận (AI không phát hiện vi phạm)

### Nếu chỉ dùng Blacklist:
- **Tất cả nội dung 1-8**: Sẽ được chấp nhận (vì không có từ khóa trong blacklist)
- **Nội dung 9-10**: Được chấp nhận (bình thường)

---

## ⚙️ Điều chỉnh độ nhạy

Nếu AI phát hiện quá nhiều (false positive):
- Tăng threshold: `MODERATION_OPENAI_THRESHOLD=0.7` (thay vì 0.5)

Nếu AI không phát hiện đủ (false negative):
- Giảm threshold: `MODERATION_OPENAI_THRESHOLD=0.3`

---

## 🔍 Kiểm tra log

Xem log để biết AI có được gọi không:
```bash
tail -f storage/logs/laravel.log | grep -i "openai\|moderation"
```

Hoặc trong code, thêm log:
```php
Log::info('OpenAI Moderation Result', $aiResult);
```

