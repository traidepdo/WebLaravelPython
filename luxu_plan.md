# Kế hoạch triển khai trợ lý mua hàng AI "Luxu"

> [!NOTE]
> Mặc định dùng model nhẹ, tiết kiệm chi phí: `GEMINI_MODEL=gemini-2.0-flash-lite` (có thể đổi bất kỳ lúc nào trong `.env`).

---

## 1. Kiến trúc & cơ chế chạy

```mermaid
sequenceDiagram
    actor User as Khách hàng
    participant UI as Blade UI + voice-agent.js
    participant Server as VoiceAgentController (/agent/command)
    participant Gemini as Gemini API (generateContent)
    participant DB as Database / Session Cart

    User->>UI: Nói "Hello Luxu ..." hoặc gõ chữ
    UI->>UI: Kiểm tra wake word (nếu dùng mic) & lưu lịch sử vào localStorage
    UI->>Server: POST /agent/command (X-CSRF-TOKEN, message)
    Server->>Gemini: Gửi message + ngữ cảnh + functionDeclarations
    Gemini-->>Server: Trả text hoặc functionCall (kèm tham số)
    alt Có functionCall
        Server->>Server: Validate tham số AI trả về
        Server->>DB: Truy vấn sản phẩm / giỏ hàng / địa chỉ / tạo đơn (khi đã xác nhận)
        DB-->>Server: Kết quả thật từ DB
        Server->>Gemini: Gửi functionResponse để AI diễn đạt lại tự nhiên
        Gemini-->>Server: Câu trả lời tiếng Việt cuối cùng
    end
    Server-->>UI: JSON { reply, products?, actions?, pending_order? }
    UI->>UI: Render chữ thuần (textContent) + cập nhật UI
    UI->>User: Đọc bằng speechSynthesis (tạm tắt mic khi đang đọc)
```

### Luồng trạng thái phía Client (`voice-agent.js`)

```mermaid
stateDiagram-v2
    [*] --> Idle: Tắt mic / Chờ lệnh
    Idle --> Listening: Bấm bật mic (id="luxu-btn")
    Listening --> Processing: Nhận wake word "Hello Luxu" hoặc gửi chữ
    Idle --> Processing: Gõ chữ + Gửi
    Processing --> Speaking: Nhận phản hồi từ /agent/command
    Speaking --> Listening: Đọc xong (nếu mic đang bật)
    Speaking --> Idle: Đọc xong (nếu mic đang tắt)
```

- **Nhớ ngữ cảnh ngắn hạn (server session):**
  - `luxu_last_products`: danh sách sản phẩm vừa hiển thị (gồm `id`, `name`, `variant_id`, `price`, `slug`) để hiểu các câu như *"cái đầu tiên"*, *"số 2"*.
  - `luxu_pending_order`: tóm tắt đơn hàng chờ người dùng nói/bấm **"Xác nhận"** mới ghi vào bảng `orders`.
  - `luxu_history`: vài lượt hội thoại gần nhất gửi kèm Gemini.
- **Giữ trạng thái qua nhiều trang (client `localStorage`):**
  - Lưu lịch sử chat dạng chữ thuần và trạng thái bật/tắt mic để khi chuyển giữa `/`, `/products`, `/cart`, `/orders` không bị mất.

---

## 2. Cấu hình & bảo mật

| Hạng mục | Cách làm |
|---|---|
| **API Key** | Chỉ đọc ở server qua `config('services.gemini.api_key')` từ `.env` (`GEMINI_API_KEY`). Tuyệt đối không đưa ra JS. |
| **Model** | `GEMINI_MODEL=gemini-2.0-flash-lite` (đọc từ `.env`, fallback trong `config/services.php`). |
| **CSRF & Rate limit** | Gửi kèm `X-CSRF-TOKEN`, route `POST /agent/command` gắn `throttle:30,1`. |
| **Chống XSS** | Render tin nhắn và tên sản phẩm hoàn toàn bằng `textContent` / DOM API (`createElement`), không dùng `innerHTML` cho dữ liệu AI hoặc user. |
| **An toàn dữ liệu** | Mọi tham số từ Gemini (`functionCall.args`) đều validate lại qua `Validator`. Giá, tồn kho, trạng thái sản phẩm luôn lấy trực tiếp từ DB. |
| **Xác nhận đặt hàng** | `place_order` bắt buộc qua 2 bước: tạo `luxu_pending_order` → hiển thị tóm tắt → chỉ tạo `Order` khi người dùng nói hoặc bấm **"Xác nhận"**. |

---

## 3. Các file sẽ tạo / cập nhật

1. **Cấu hình:** `config/services.php` (thêm mục `gemini`).
2. **Route:** `routes/web.php` (thêm `POST /agent/command` có `throttle:30,1`).
3. **Controller:** `app/Http/Controllers/VoiceAgentController.php`.
4. **Blade component:** `resources/views/components/user/luxu-assistant.blade.php`.
5. **Layout chung:** `resources/views/layouts/app.blade.php` (nhúng component).
6. **JavaScript:** `public/js/voice-agent.js`.

---

## 4. Lộ trình thực hiện 5 bước

### Bước 1 — Giao diện chat (Blade component)
- Tạo nút tròn nổi góc dưới phải có hiệu ứng phát sáng kiểu Siri.
- Khung chat responsive cho điện thoại, gồm: lịch sử chat, ô nhập, nút gửi, nút mic `id="luxu-btn"`, dòng trạng thái `id="luxu-status"`.
- CSS hiệu ứng cho 3 trạng thái: **đang nghe**, **đang xử lý**, **đang trả lời**.
- **Cách test:** mở bất kỳ trang user nào, đóng/mở khung chat trên desktop và chế độ mobile.

### Bước 2 — Nối Gemini API & thử bằng chữ
- Thêm `services.gemini` trong `config/services.php`.
- Tạo `VoiceAgentController` + route `POST /agent/command`.
- Gọi Gemini `generateContent` với `functionDeclarations` cho 5 hàm: `search_products`, `suggest_products`, `add_to_cart`, `fill_checkout`, `place_order`.
- **Cách test:** nhập tin nhắn chữ trong khung chat, kiểm tra phản hồi từ Gemini.

### Bước 3 — Giọng nói (`public/js/voice-agent.js`)
- Web Speech API (`vi-VN`), từ đánh thức **"Hello Luxu"** (chấp nhận biến thể: `lu xu`, `luxu`, `luxe`, `hello luxe`, `xin chào luxu`...).
- Đọc câu trả lời bằng `speechSynthesis` (`vi-VN`), tự tạm tắt mic khi đang đọc.
- Gõ chữ và nói dùng chung 1 hàm `sendCommand(text)`.
- Giữ lịch sử chat và trạng thái mic khi chuyển trang (`localStorage`).
- **Cách test:** bật mic, nói *"Hello Luxu, bạn là ai?"*, chuyển sang `/products` kiểm tra lịch sử vẫn còn.

### Bước 4 — Tìm kiếm & gợi ý sản phẩm
- Cài đặt hàm `search_products` và `suggest_products` đọc trực tiếp từ `products`, `product_variants`, `categories`, `brands`, `reviews`.
- Lưu kết quả vào session `luxu_last_products`.
- Trả danh sách sản phẩm về UI để hiển thị thẻ gọn (render bằng DOM API an toàn).
- **Cách test:** hỏi *"tìm áo màu đen"*, *"gợi ý sản phẩm dưới 500k"*.

### Bước 5 — Giỏ hàng & đặt hàng
- Cài đặt `add_to_cart` (tái sử dụng session `cart`, hiểu *"cái đầu tiên"* từ `luxu_last_products`).
- Cài đặt `fill_checkout` (lấy địa chỉ `UserAddress` mặc định của user và phương thức COD).
- Cài đặt `place_order` (2 bước xác nhận qua `luxu_pending_order` → tạo đơn COD thật trong bảng `orders` và `order_items`).
- **Cách test:** *"thêm cái đầu tiên vào giỏ"* → *"thanh toán giúp tôi"* → xem tóm tắt → nói/bấm **"Xác nhận"** → kiểm tra đơn tại `/orders`.

---

## 5. Điểm cần xác nhận trước khi code

1. Bạn có đồng ý dùng mặc định `GEMINI_MODEL=gemini-2.0-flash-lite` không? (Nếu tài khoản của bạn dùng tên model nhẹ khác như `gemini-2.5-flash-lite`, cứ báo tôi đổi.)
2. Với khách **chưa đăng nhập**, `search_products` / `suggest_products` dùng bình thường, còn `add_to_cart` / `place_order` sẽ nhắc đăng nhập kèm link `/login`.
