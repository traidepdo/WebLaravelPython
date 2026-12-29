# Giới thiệu Trợ lý Mua sắm AI "Luxu" (Hybrid RAG + Voice Agent)

**Luxu** là trợ lý mua sắm AI tích hợp trực tiếp vào cửa hàng thời trang **LUXE**, hỗ trợ tương tác bằng **giọng nói tiếng Việt** và **tin nhắn văn bản**. Luxu kết hợp **RAG (tìm kiếm ngữ nghĩa bằng vector)** với **Function Calling & SQL thật** để vừa tư vấn tự nhiên, vừa đảm bảo giá bán và tồn kho luôn chính xác tuyệt đối.

---

## Tính năng nổi bật

- **Nhận diện giọng nói rảnh tay:** dùng Web Speech API (`vi-VN`), từ đánh thức **"Hello Luxu"** (hỗ trợ biến thể `lu xu`, `luxu`, `luxe`), đọc lại câu trả lời bằng `speechSynthesis` và hiển thị thanh sóng phát sáng kiểu Siri.
- **Tư vấn & hỏi đáp bằng RAG (`answer_knowledge`):** trả lời chính xác về chính sách giao hàng, đổi trả, đổi size, thanh toán COD, giờ mở cửa, cách chọn size và hướng dẫn giặt ủi bảo quản vải.
- **Tìm kiếm sản phẩm lai (`HYBRID` — `search_products`):** hiểu ngữ cảnh như *"áo dài mặc Tết dưới 1 triệu"* bằng vector similarity để lấy `product_id`, sau đó lọc lại trực tiếp trong database theo giá hiện tại, size, màu và tồn kho (`stock > 0`).
- **Hành động mua sắm thật (`ACTION`):** thêm vào giỏ hàng (`add_to_cart`), chuẩn bị thông tin thanh toán (`fill_checkout`), và đặt hàng COD (`place_order`) **chỉ sau khi người dùng nói hoặc bấm "Xác nhận"**.
- **An toàn & không ảo giác:** API key chỉ đặt phía server (`.env`), có CSRF & rate limit (`throttle:30,1`), render nội dung chat dạng chữ thuần (`textContent`), và mọi giá/tồn kho đều lấy trực tiếp từ DB.

---

## Kiến trúc tổng thể

```text
Khách nói / gõ chữ (voice-agent.js)
        │
        ▼
POST /agent/command (VoiceAgentController)
        │
        ├── ACTION  ──► SQL / Session Cart / Order COD
        ├── RAG     ──► RagService (Cosine Similarity trên knowledge_chunks)
        └── HYBRID  ──► RAG lấy product_id + SQL lọc giá / size / tồn kho
        │
        ▼
Gemini API tổng hợp câu trả lời tiếng Việt
        │
        ▼
Trả JSON { reply, products, actions, pending_order, redirect_url, cart_count }
```

---

## Các thành phần chính

| Thành phần | Đường dẫn |
|---|---|
| Bảng kho vector | `database/migrations/2026_12_29_164500_create_knowledge_chunks_table.php` |
| Model kho vector | `app/Models/KnowledgeChunk.php` |
| Tài liệu kiến thức tĩnh | `storage/app/knowledge/*.md` (`about.md`, `policies.md`, `size_and_care.md`) |
| Embedding & Cosine | `app/Services/EmbeddingService.php` |
| Tìm kiếm ngữ nghĩa | `app/Services/RagService.php` |
| Lệnh đồng bộ vector | `app/Console/Commands/IndexLuxuKnowledge.php` |
| Hybrid Router & AI | `app/Http/Controllers/VoiceAgentController.php` |
| Giao diện & Sóng Siri | `resources/views/components/user/luxu-assistant.blade.php` |
| Giọng nói & Client JS | `public/js/voice-agent.js` |

---

## Cách cài đặt & vận hành

1. Cấu hình trong `.env`:
   ```env
   GEMINI_API_KEY=your_api_key
   GEMINI_MODEL=gemini-3.5-flash-lite
   GEMINI_EMBEDDING_MODEL=text-embedding-004
   ```
2. Chạy migration và đồng bộ dữ liệu vào kho vector:
   ```sh
   php artisan migrate
   php artisan luxu:index-knowledge
   ```
3. Mở website, bấm nút trợ lý **Luxu** ở góc dưới bên phải và thử 3 luồng:
   - **RAG:** *"Shop có cho đổi size không? Vải lụa giặt máy được không?"*
   - **HYBRID:** *"Gợi ý đồ tối giản mặc Tết dưới 1 triệu"*
   - **ACTION:** *"Thêm cái đầu tiên vào giỏ"* → *"Thanh toán giúp tôi"* → *"Xác nhận"*
