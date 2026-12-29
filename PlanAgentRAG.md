ổng quan lộ trình triển khai Hybrid RAG + Agent (Luxu)
Giai đoạn	Mục tiêu chính	File / Thành phần cần tạo hoặc sửa
Giai đoạn 1	Tạo kho lưu trữ vector & chuẩn hóa nguồn kiến thức	Migration knowledge_chunks, Model KnowledgeChunk, file/bảng nội dung chính sách
Giai đoạn 2	Xây dựng tầng xử lý Embedding & tìm kiếm ngữ nghĩa	app/Services/EmbeddingService.php, app/Services/RagService.php
Giai đoạn 3	Nạp dữ liệu sản phẩm & cẩm nang vào kho vector	app/Console/Commands/IndexLuxuKnowledge.php
Giai đoạn 4	Ghép mô hình lai (Router) vào hệ thống Agent hiện tại	app/Http/Controllers/AgentController.php (hoặc AgentService)
Giai đoạn 5	Kiểm thử, tinh chỉnh ngưỡng điểm & chống ảo giác	Bộ câu hỏi test 3 luồng, kiểm tra JSON trả về voice-agent.js
Chi tiết từng giai đoạn (Làm cuốn chiếu từng file)
Giai đoạn 1: Cơ sở dữ liệu & Nguồn kiến thức
Tạo bảng knowledge_chunks:
Chạy php artisan make:model KnowledgeChunk -m.
Các cột cần có: id, source_type (product, policy, faq, about), source_id (nullable, index), title (nullable), content (text), embedding (json hoặc longText), timestamps.
Chạy php artisan migrate.
Chuẩn hóa nguồn text tĩnh (Chính sách, About, Cẩm nang):
Gom nội dung text sạch (không dính thẻ HTML) của trang About, bảng chọn size, hướng dẫn bảo quản vải, chính sách đổi trả/ship vào 1 nơi cố định (ví dụ: thư mục storage/app/knowledge/*.md hoặc bảng pages).
Kiểm tra dữ liệu bảng products:
Đảm bảo các sản phẩm mẫu đã có mô tả, chất liệu, phom dáng hoặc danh mục đầy đủ để khi nhúng có ngữ nghĩa tốt.
Giai đoạn 2: Xây dựng Core RAG Services
Tạo app/Services/EmbeddingService.php:
Hàm embedText(string $text): array: gọi API Embedding của Gemini (text-embedding-004 hoặc model mới tương đương) trả về mảng vector số thực.
Hàm cosineSimilarity(array $vecA, array $vecB): float: tính độ tương đồng giữa 2 vector bằng PHP thuần.
Tạo app/Services/RagService.php:
Hàm search(string $query, int $limit = 4, float $minScore = 0.65, ?string $sourceType = null): Collection:
Gọi EmbeddingService::embedText($query).
Lấy các bản ghi từ knowledge_chunks (lọc theo source_type nếu cần).
Tính điểm Cosine Similarity, lọc các đoạn đạt >= $minScore, sắp xếp giảm dần và trả về Top $limit.
Giai đoạn 3: Đồng bộ dữ liệu vào Vector (Indexing)
Tạo Artisan Command app/Console/Commands/IndexLuxuKnowledge.php:
Lệnh chạy: php artisan luxu:index-knowledge.
Luồng sản phẩm: Duyệt bảng products (kèm category), ghép thành 1 chuỗi sạch (Tên | Danh mục | Mô tả | Giá), gọi embedText() rồi dùng updateOrCreate theo ['source_type' => 'product', 'source_id' => $product->id].
Luồng chính sách / cẩm nang: Đọc từng file/bài viết, cắt nhỏ theo đoạn (mỗi đoạn ~300–500 ký tự hoặc tách theo từng mục ##), gọi embedText() và lưu vào knowledge_chunks.
Chạy thử lệnh & kiểm tra DB:
Chạy php artisan luxu:index-knowledge và kiểm tra trong MySQL xem cột embedding đã lưu đủ mảng số chưa.
Giai đoạn 4: Tích hợp Hybrid Router vào AgentController
Phân loại ý định (Intent Router):
Khi nhận request từ voice-agent.js (message + context), phân loại nhanh thành 3 nhánh:
ACTION: Thêm giỏ hàng, xóa giỏ, xem đơn hàng, đặt hàng COD, chuyển trang → chạy thẳng logic SQL/Controller hiện tại.
RAG: Hỏi chính sách, đổi trả, địa chỉ shop, cách giặt ủi, bảng size → gọi RagService::search($message) → nhét các đoạn tìm được vào System Prompt của Gemini.
HYBRID: Tìm/tư vấn sản phẩm theo ngữ cảnh + điều kiện (ví dụ: "áo dài mặc Tết dưới 1 triệu") → gọi RagService::search($message, 6, 0.6, 'product') để lấy mảng source_id → dùng Eloquent Product::whereIn('id', $ids) lọc thêm theo giá, size và stock > 0.
Giữ nguyên chuẩn JSON đầu ra:
Đảm bảo response trả về vẫn giữ đúng các key reply, products, actions, pending_order, redirect_url, cart_count để không phải sửa lại voice-agent.js.
Chống ảo giác trong System Prompt:
Ràng buộc rõ: "Chỉ trả lời dựa trên thông tin được cung cấp trong Context. Không tự bịa giá, chính sách hoặc sản phẩm không có trong danh sách."
Giai đoạn 5: Kiểm thử & Tinh chỉnh
Test 3 kịch bản chuẩn:
Thuần ACTION: "Thêm sản phẩm này size M vào giỏ" → kiểm tra giỏ hàng và cart_count.
Thuần RAG: "Shop mở cửa mấy giờ, có cho đổi size không?" → kiểm tra bot trả lời đúng nội dung trang About/Chính sách.
HYBRID: "Gợi ý đồ tối giản đi tiệc dưới 1 triệu" → kiểm tra card sản phẩm trả về đúng giá và còn hàng.
Tinh chỉnh ngưỡng minScore: Nếu bot hay trả về "không tìm thấy" dù có thông tin thì hạ minScore xuống 0.55; nếu trả về nội dung hơi lạc đề thì tăng lên 0.70.