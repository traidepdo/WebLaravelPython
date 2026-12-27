# Nguyên lý hoạt động của trợ lý mua hàng AI "Luxu"

Tài liệu này mô tả cách **Luxu** nhận lệnh (gõ chữ hoặc giọng nói), kết nối **Gemini API**, thao tác **database / giỏ hàng / đơn hàng**, và phản hồi lại cho người dùng.

---

## 1. Kiến trúc tổng thể

Luxu gồm 4 thành phần chính:

| Thành phần | File | Vai trò |
|---|---|---|
| **Giao diện (UI)** | `resources/views/components/user/luxu-assistant.blade.php` | Nút nổi góc dưới phải, khung chat, thanh sóng Siri, ô nhập, nút gửi, nút mic (`#luxu-btn`), dòng trạng thái (`#luxu-status`). Nhúng trong layout chung `resources/views/layouts/app.blade.php`. |
| **Xử lý client & giọng nói** | `public/js/voice-agent.js` | Quản lý Web Speech API (`vi-VN`), từ đánh thức, `speechSynthesis`, gửi `POST /agent/command`, lưu lịch sử & trạng thái mic vào `localStorage`, render chữ thuần (`textContent`). |
| **Cấu hình & Route** | `config/services.php`, `routes/web.php` | Đọc `GEMINI_API_KEY` và `GEMINI_MODEL` từ `.env`. Đăng ký route `POST /agent/command` kèm CSRF và `throttle:30,1`. |
| **Xử lý server & AI** | `app/Http/Controllers/VoiceAgentController.php` | Gọi Gemini REST API (`generateContent` + `functionDeclarations`), validate tham số, truy vấn DB thật, quản lý session (`luxu_history`, `luxu_last_products`, `luxu_pending_order`). |

---

## 2. Luồng hoạt động chi tiết

```text
[Người dùng]
   │  (1) Nói "Hello Luxu ..." hoặc gõ chữ
   ▼
[voice-agent.js]
   │  (2) Lọc wake word (nếu dùng mic)
   │      Gọi sendCommand(text) (dùng chung cho nói & gõ)
   │      Bật trạng thái "is-processing" (hiện sóng Siri)
   ▼
[POST /agent/command]  (CSRF + throttle:30,1)
   │  (3) VoiceAgentController kiểm tra:
   │      - Nếu đang có đơn chờ (luxu_pending_order) và khách nói "xác nhận" / "huỷ"
   │        → Xử lý ngay không cần gọi lại AI
   │      - Ngược lại → Gửi message + lịch sử + danh sách hàm tới Gemini API
   ▼
[Gemini API (gemini-2.0-flash-lite)]
   │  (4) Trả về:
   │      - Văn bản trả lời bình thường, HOẶC
   │      - Yêu cầu gọi hàm (functionCall) kèm tham số
   ▼
[VoiceAgentController]
   │  (5) Nếu có functionCall:
   │      - Validate toàn bộ tham số bằng Validator
   │      - Chạy hàm tương ứng với DB / session cart thật
   │      - Gửi kết quả (functionResponse) lại cho Gemini để diễn đạt tự nhiên
   ▼
[voice-agent.js]
   │  (6) Render tin nhắn bằng textContent (không chèn HTML)
   │      Hiển thị thẻ sản phẩm / nút xác nhận đặt hàng nếu có
   │      Cập nhật số lượng giỏ hàng trên header (#cart-count)
   │      Nếu mic đang bật → tạm tắt mic, đọc câu trả lời bằng speechSynthesis, đọc xong tự bật lại mic
```

---

## 3. Cơ chế giọng nói & giữ trạng thái

1. **Từ đánh thức (Wake word):**
   - Dùng `SpeechRecognition` / `webkitSpeechRecognition` ngôn ngữ `vi-VN`, chế độ `continuous = true`.
   - Chấp nhận `"Hello Luxu"` và các biến thể dễ nghe nhầm: `lu xu`, `luxu`, `luxe`, `hello luxe`, `xin chào luxu`.
   - Chỉ phần câu **sau** từ đánh thức mới được gửi tới server.
2. **Đọc phản hồi & tránh tự nghe lại chính mình:**
   - Khi `speechSynthesis` bắt đầu đọc (`is-speaking`), mic sẽ tạm `stop()`.
   - Khi đọc xong (`onend` / `onerror`), nếu người dùng vẫn đang bật mic thì tự `start()` lại.
3. **Chuyển trang không mất ngữ cảnh:**
   - **Client (`localStorage`):** `luxu_chat_history_v1`, `luxu_mic_enabled_v1`, `luxu_panel_open_v1`.
   - **Server (Session):** `luxu_history`, `luxu_last_products`, `luxu_pending_order`.

---

## 4. Năm hàm (Function Calling) Luxu hỗ trợ

| Hàm | Chức năng | Ghi chú an toàn |
|---|---|---|
| `search_products` | Tìm theo từ khoá, danh mục, màu, size, khoảng giá | Validate tham số, chỉ lấy sản phẩm `is_active = true`, lưu vào `luxu_last_products`. |
| `suggest_products` | Gợi ý sản phẩm nổi bật / bán chạy | Giá và tồn kho lấy trực tiếp từ DB. |
| `add_to_cart` | Thêm sản phẩm vào session `cart` | Yêu cầu đăng nhập, hiểu *"cái đầu tiên"* qua `product_index`, kiểm tra `stock`. |
| `fill_checkout` | Chuẩn bị tóm tắt thanh toán COD | Lấy địa chỉ mặc định từ `UserAddress`, lưu `luxu_pending_order`. |
| `place_order` | Tạo đơn hàng COD thật trong DB | **Chỉ tạo đơn sau khi khách nói hoặc bấm "Xác nhận"** (`confirmed = true`). |

---

## 5. 3 trạng thái giao diện

- **`is-listening`:** Nút mic sáng đỏ + hiệu ứng sóng Siri chuyển động bình thường.
- **`is-processing`:** Vòng orb xoay tròn + sóng Siri chuyển động nhanh hơn.
- **`is-speaking`:** Sóng Siri phát sáng khi Luxu đang đọc câu trả lời.

---

## 6. Bảo mật & giới hạn

- `GEMINI_API_KEY` chỉ tồn tại trong `.env` phía server, không bao giờ gửi xuống trình duyệt.
- Mọi request tới `/agent/command` bắt buộc có `X-CSRF-TOKEN` và bị giới hạn tối đa **30 request/phút**.
- Toàn bộ nội dung chat và tên sản phẩm được hiển thị bằng `textContent` / DOM API (`createElement`), chống XSS.
- Không tin dữ liệu giá/ID do AI tự bịa — mọi thông tin đều lấy và kiểm tra lại từ database.
