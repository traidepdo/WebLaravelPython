# Cơ chế hoạt động chi tiết — Trợ lý AI giọng nói & Hybrid RAG "Luxu"

Tài liệu này mô tả đầy đủ từng file, từng hàm và luồng dữ liệu của hệ thống **Luxu** (giao diện, nhận diện/đọc giọng nói, gọi Gemini API, tìm kiếm ngữ nghĩa RAG, tạo embedding và tự động đồng bộ vector) để bạn dễ nghiên cứu và tối ưu.

---

## 1. Sơ đồ kiến trúc tổng thể

```text
┌──────────────────────────────────────────────────────────────────────┐
│                         CHU TRÌNH 1: INDEXING                        │
│  (A) Thủ công: php artisan luxu:index-knowledge                      │
│  (B) Tự động:  Admin tạo / sửa / xoá Product (ProductController)     │
│                                                                      │
│   Product / storage/app/knowledge/*.md                               │
│        │  Ghép thành chuỗi văn bản sạch (tên, mô tả, chất liệu...)   │
│        ▼                                                             │
│   EmbeddingService::embedText($content)  ──► Gemini Embedding API    │
│        │  Trả về mảng float[]                                        │
│        ▼                                                             │
│   KnowledgeChunk::updateOrCreate(...)    ──► Bảng knowledge_chunks   │
└──────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│                         CHU TRÌNH 2: RUNTIME                         │
│                                                                      │
│   Khách nói "Hello Luxu ..." hoặc gõ chữ                             │
│        │                                                             │
│        ▼                                                             │
│   public/js/voice-agent.js                                           │
│     • Lọc wake word + chờ im lặng 2.2s (nếu dùng mic)                │
│     • Gửi POST /agent/command (X-CSRF-TOKEN, JSON { message })       │
│        │                                                             │
│        ▼                                                             │
│   VoiceAgentController::command()                                    │
│     • Kiểm tra đơn chờ xác nhận (luxu_pending_order)                 │
│     • Gửi prompt + lịch sử + functionDeclarations tới Gemini API     │
│        │                                                             │
│        ├── RAG (answer_knowledge)                                    │
│        │     └── RagService::search() → Embedding + Cosine           │
│        ├── HYBRID (search_products)                                  │
│        │     └── RagService::search('product') → SQL lọc giá/kho     │
│        └── ACTION (add_to_cart / fill_checkout / place_order)        │
│              └── Thao tác trực tiếp Session cart / Order COD         │
│        │                                                             │
│        ▼                                                             │
│   Gửi functionResponse lại cho Gemini để diễn đạt tiếng Việt         │
│        │                                                             │
│        ▼                                                             │
│   Trả JSON { reply, products, actions, pending_order, redirect_url } │
│        │                                                             │
│        ▼                                                             │
│   voice-agent.js                                                     │
│     • Render chữ thuần (textContent) + thẻ sản phẩm / nút xác nhận   │
│     • Đọc bằng speechSynthesis (tạm tắt mic khi đọc)                 │
│     • Nếu có redirect_url → đóng khung chat & chuyển trang           │
└──────────────────────────────────────────────────────────────────────┘
```

---

## 2. Chi tiết từng file & từng hàm

### A. Giao diện — `resources/views/components/user/luxu-assistant.blade.php`
Được nhúng trong layout chung `resources/views/layouts/app.blade.php` (kèm `<script src="{{ asset('js/voice-agent.js') }}" defer></script>`).

- **Các phần tử DOM chính:**
  - `#luxu-root`: container gốc, giữ các `data-*` URL (`data-command-url`, `data-login-url`, `data-cart-url`, `data-orders-url`) và gắn class trạng thái (`is-listening`, `is-processing`, `is-speaking`).
  - `#luxu-fab`: nút tròn nổi góc dưới phải dạng quả cầu kính iridescent (CSS thuần + SVG sparkle, viền `conic-gradient` tự xoay, không dùng WebGL/Spline để nhẹ máy).
  - `#luxu-panel`: khung chat nổi, responsive cho điện thoại.
  - `#luxu-messages`: vùng hiển thị lịch sử tin nhắn.
  - `#luxu-status`: dòng trạng thái hiện tại.
  - `#luxu-btn`: nút bật/tắt micro.
  - `.luxu-siri-overlay`: thanh sóng Siri phát sáng phía dưới màn hình, tự hiện khi có 1 trong 3 class trạng thái.
- **3 trạng thái CSS:**
  - `.is-listening`: nút mic đỏ, viền sáng đỏ, sóng Siri chuyển động vừa.
  - `.is-processing`: vòng orb xoay tròn, sóng Siri chuyển động nhanh (`0.7s`).
  - `.is-speaking`: quả cầu phóng nhẹ, sóng Siri chuyển động (`0.85s`).

---

### B. Client & Giọng nói — `public/js/voice-agent.js`
Toàn bộ code chạy trong IIFE (`(() => { ... })()`).

#### Biến trạng thái & bộ nhớ trình duyệt
- `STORAGE_HISTORY` (`luxu_chat_history_v1`): lưu tối đa 40 tin nhắn gần nhất trong `localStorage`.
- `STORAGE_MIC` (`luxu_mic_enabled_v1`): nhớ trạng thái bật/tắt mic khi chuyển trang.
- `STORAGE_OPEN` (`luxu_panel_open_v1`): nhớ trạng thái đóng/mở khung chat.
- `WAKE_PATTERNS`: mảng Regex nhận diện **"Hello Luxu"** và các biến thể nghe nhầm tiếng Việt (`helo`, `hê lô`, `alo`, `chào`, `lu xu`, `lu xù`, `lu su`, `lúc xu`, `lưu xu`, `lục xu`, `lô xu`, `lux`, `luxe`...).
- `SILENCE_DELAY_MS = 2200`: sau khi người dùng ngừng nói 2.2 giây mới gửi lệnh.
- `isRecognizing`, `isSpeaking`, `isProcessing`, `isAwake`, `commandBuffer`, `silenceTimer`: các cờ chống xung đột giữa nghe, xử lý và đọc phản hồi.

#### Danh sách hàm
| Hàm | Nhiệm vụ |
|---|---|
| `setState(state, text)` | Xoá 3 class trạng thái cũ trên `#luxu-root`, gắn class mới và cập nhật chữ trên cả `#luxu-status` lẫn `.luxu-siri-label`. |
| `saveHistory()` / `loadHistory()` | Đọc/ghi lịch sử chat dạng JSON trong `localStorage`. |
| `appendMessageNode(role, text, products, actions, pendingOrder)` | Tạo DOM bằng `document.createElement` và gán nội dung bằng `textContent` (chống XSS). Tự vẽ thẻ sản phẩm, link action, hoặc 2 nút **Xác nhận đặt hàng (COD)** / **Huỷ**. |
| `addMessage(...)` | Gọi `appendMessageNode` rồi push vào `history` và lưu `localStorage`. |
| `renderInitialHistory()` | Hiển thị câu chào mặc định hoặc khôi phục lịch sử khi tải lại / chuyển trang. |
| `openPanel()` / `closePanel()` | Đóng/mở `#luxu-panel` và lưu trạng thái vào `STORAGE_OPEN`. |
| `speakText(text)` | Đọc câu trả lời bằng `window.speechSynthesis` (`lang = 'vi-VN'`, `rate = 1.05`). Trước khi đọc sẽ tạm `recognition.stop()` để mic không tự nghe lại giọng bot; đọc xong (`onend` / `onerror`) sẽ tự bật lại mic nếu `micEnabled === true`. |
| `sendCommand(rawText)` | **Hàm gửi chung** cho cả gõ chữ và giọng nói. Gửi `POST /agent/command` kèm `X-CSRF-TOKEN`. Nhận JSON phản hồi, cập nhật `#cart-count`. Nếu có `redirect_url` thì lưu `STORAGE_OPEN = '0'` (đóng khung chat ở trang mới) rồi chuyển trang. |
| `extractAfterWakeWord(transcript)` | Dò transcript qua `WAKE_PATTERNS`, tách riêng phần câu lệnh nằm **sau** từ đánh thức. |
| `initRecognition()` | Khởi tạo `SpeechRecognition` / `webkitSpeechRecognition` (`vi-VN`, `continuous = true`, `interimResults = true`). Xử lý `onstart`, `onresult` (ghép buffer + reset timer 2.2s), `onend` (tự restart nếu `micEnabled`), `onerror` (hiển thị lỗi quyền mic/mạng/phần cứng). |
| `startRecognition()` / `stopRecognition()` | Bật/tắt nhận diện an toàn với cờ `isRecognizing`. |

---

### C. Tạo Embedding & Tính độ tương đồng — `app/Services/EmbeddingService.php`
| Hàm | Tham số / Trả về | Chi tiết |
|---|---|---|
| `embedText(string $text)` | `array` (mảng float) | Đọc `services.gemini.api_key` và `services.gemini.embedding_model` (mặc định `text-embedding-004`). Gọi `POST .../models/{model}:embedContent`, timeout 15s, trả về `embedding.values`. Nếu lỗi sẽ ghi log warning và trả `[]`. |
| `cosineSimilarity(array $vecA, array $vecB)` | `float` (`0.0` – `1.0`) | Tính tích vô hướng chia cho tích độ dài hai vector bằng PHP thuần: `(A · B) / (||A|| * ||B||)`. |

---

### D. Tìm kiếm & Đồng bộ RAG — `app/Services/RagService.php`
| Hàm | Nhiệm vụ |
|---|---|
| `search(string $query, int $limit = 4, float $minScore = 0.65, ?string $sourceType = null)` | 1. Gọi `EmbeddingService::embedText($query)` để tạo vector câu hỏi.<br>2. Lấy các dòng `knowledge_chunks` có `embedding` khác null (lọc `source_type` nếu truyền).<br>3. Tính `cosineSimilarity` cho từng dòng.<br>4. Lọc `score >= $minScore`, sắp xếp giảm dần, lấy Top `$limit`. |
| `indexProduct(Product $product)` | Nếu `!$product->is_active` → gọi `removeProductIndex()`. Ngược lại, ghép chuỗi chuẩn: `Tên | Danh mục | Chất liệu | Phom dáng | Phong cách/Dịp mặc | Tóm tắt | Mô tả | Bảo quản | Giá tham khảo`, gọi `embedText()`, rồi `KnowledgeChunk::updateOrCreate(['source_type' => 'product', 'source_id' => $product->id], ...)`. |
| `removeProductIndex(int $productId)` | Xoá bản ghi `knowledge_chunks` có `source_type = 'product'` và `source_id = $productId`. |

---

### E. Kho dữ liệu Vector — `KnowledgeChunk` & Migration
- **Migration:** `database/migrations/2026_12_29_164500_create_knowledge_chunks_table.php`
  - Các cột: `id`, `source_type` (`product`, `policy`, `faq`, `about`), `source_id` (nullable, index), `title`, `content`, `embedding` (JSON), `timestamps`.
- **Model:** `app/Models/KnowledgeChunk.php`
  - `$fillable`: `source_type`, `source_id`, `title`, `content`, `embedding`.
  - `$casts`: `source_id => integer`, `embedding => array`.
- **Tài liệu tĩnh sạch HTML:** `storage/app/knowledge/about.md`, `policies.md`, `size_and_care.md` (chia đoạn bằng tiêu đề `## `).

---

### F. Lệnh đồng bộ thủ công — `app/Console/Commands/IndexLuxuKnowledge.php`
- **Lệnh:** `php artisan luxu:index-knowledge`
- **Hàm `handle(EmbeddingService $embeddingService)`:**
  1. Duyệt toàn bộ `Product` đang `is_active = true`, ghép thông tin + gọi `embedText()` + `updateOrCreate` vào `knowledge_chunks`.
  2. Quét `storage/app/knowledge/*.md`, tách theo `## ` thành từng chunk nhỏ (about → `about`, policies → `policy`, còn lại → `faq`), gọi `embedText()` + `updateOrCreate`.

---

### G. Tự động đồng bộ khi Admin thao tác — `app/Http/Controllers/ProductController.php`
- **`store()`**: sau khi tạo sản phẩm thành công → gọi `app(RagService::class)->indexProduct($product)`.
- **`update()`**: sau khi cập nhật sản phẩm thành công → gọi `app(RagService::class)->indexProduct($updatedProduct)`.
- **`destroy()`**: sau khi xoá sản phẩm → gọi `app(RagService::class)->removeProductIndex((int) $product->id)`.
- Lưu ý: `store()` và `update()` bọc `try/catch` (ghi log warning nếu lỗi API Embedding) để không làm hỏng thao tác lưu sản phẩm của admin.

---

### H. Điều phối AI (Hybrid Router) — `app/Http/Controllers/VoiceAgentController.php`
Route: `POST /agent/command` (middleware `throttle:30,1`, có CSRF).

| Hàm | Nhiệm vụ |
|---|---|
| `command(Request $request)` | Validate `message` (max 500). Xử lý nhanh nếu đang có `luxu_pending_order` và khách nói `"xác nhận"`/`"huỷ"`. Gửi prompt + `luxu_history` (8 turn gần nhất) + `functionDeclarations` tới Gemini `generateContent`. Nếu AI trả `functionCall` → chạy `executeFunction()`, rồi gửi `functionResponse` lại Gemini để diễn đạt tiếng Việt tự nhiên. Lưu lịch sử và trả JSON chuẩn. |
| `buildSystemInstruction(...)` | Tạo system prompt: danh tính Luxu, trạng thái đăng nhập, danh sách `luxu_last_products` (để hiểu *"cái đầu tiên"*), đơn chờ xác nhận, và ràng buộc chống ảo giác. |
| `functionDeclarations()` | Khai báo 6 hàm cho Gemini: `answer_knowledge`, `search_products`, `suggest_products`, `add_to_cart`, `fill_checkout`, `place_order`. |
| `executeFunction(...)` | Router gọi hàm xử lý tương ứng theo tên `functionCall.name`. |
| `handleAnswerKnowledge(array $args)` | **[RAG]** Gọi `RagService::search($question, 4, 0.55)` để lấy ngữ cảnh chính sách, size, bảo quản vải. |
| `handleSearchProducts(Request $request, array $args)` | **[HYBRID]** Validate tham số. Gọi `RagService::search($keyword, 6, 0.55, 'product')` lấy `source_id`, sau đó lọc lại bằng SQL thật (`is_active`, giá, màu, size, `stock > 0`). Fallback sang `ilike` trên `name`, `material`, `style`, `fit` nếu chưa có vector. Trả kèm `redirect_url` tới `/products?...`. |
| `handleSuggestProducts(Request $request, array $args)` | Gợi ý sản phẩm nổi bật/bán chạy theo ngân sách, trả kèm `redirect_url`. |
| `formatProductResults(...)` | Chuẩn hoá danh sách sản phẩm và lưu vào session `luxu_last_products`. |
| `handleAddToCart(...)` | **[ACTION]** Yêu cầu đăng nhập. Hiểu `product_index` từ `luxu_last_products`, kiểm tra tồn kho & giá thật (`$variant->effective_price`), ghi vào session `cart`. |
| `handleFillCheckout(...)` | **[ACTION]** Gọi `preparePendingOrder()` để chuẩn bị thông tin COD từ địa chỉ mặc định của user. |
| `handlePlaceOrder(...)` | **[ACTION]** Chỉ tạo đơn thật khi `confirmed === true` sau khi khách đã xem tóm tắt và xác nhận. |
| `preparePendingOrder(...)` | Lưu tóm tắt đơn hàng vào session `luxu_pending_order` và yêu cầu khách xác nhận. |
| `confirmPendingOrder(...)` | Chạy `DB::transaction` khoá tồn kho (`lockForUpdate()`), trừ `stock`, tạo `Order` + `OrderItem` (COD), xoá `cart` & `luxu_pending_order`, trả `redirect_url` tới `/orders/{order}`. |

---

## 3. Gợi ý các hướng tối ưu tiếp theo

1. **Giảm độ trễ & tránh chặn request khi lưu sản phẩm:** đưa `RagService::indexProduct()` vào **Laravel Queue Job** (`ShouldQueue`) để admin tạo/sửa sản phẩm trả về ngay, vector chạy nền.
2. **Giảm chi phí & tăng tốc `RagService::search()`:** khi số lượng `knowledge_chunks` lớn (> vài nghìn dòng), chuyển từ tính cosine bằng PHP thuần sang **pgvector** trên PostgreSQL (hoặc cache vector trong Redis).
3. **Giảm số lượt gọi Gemini API:** nếu `handleAnswerKnowledge` hoặc `handleSearchProducts` trả về câu đơn giản, có thể dùng thẳng `fallback_reply` thay vì gọi vòng 2 `generateContent` để tiết kiệm ~1–2 giây phản hồi.
4. **Cải thiện độ chính xác tìm kiếm:** tinh chỉnh ngưỡng `minScore` (hiện đang là `0.55` trong `VoiceAgentController`); nếu kết quả hay bị lệch chủ đề thì tăng lên `0.65`, nếu hay báo không tìm thấy thì giữ `0.50–0.55`.
5. **Tối ưu giọng nói:** thêm nút chọn tốc độ đọc hoặc tự tắt `continuous` khi người dùng chuyển tab (`document.visibilitychange`) để tiết kiệm pin hơn trên laptop/điện thoại.
