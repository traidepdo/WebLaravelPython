Nguyên lý hoạt động của mô hình Hybrid RAG + Agent cho trợ lý Luxu gồm 2 chu trình chạy tách biệt nhau: chu trình chuẩn bị dữ liệu (chạy nền) và chu trình xử lý khi khách hỏi (chạy thời gian thực).

1. Chu trình chuẩn bị dữ liệu (Indexing — chạy trước)

Mục tiêu là biến kiến thức dạng chữ của shop thành dạng số (vector) để máy có thể so sánh theo ý nghĩa:

Thu thập & Làm sạch: Gom thông tin chữ từ 2 nguồn chính là bảng products (tên, mô tả, chất liệu, phom dáng, dịp mặc, cách bảo quản) và các trang nội dung tĩnh (about, cẩm nang chọn size, chính sách đổi trả, vận chuyển).
Chia nhỏ (Chunking): Cắt các bài chính sách/cẩm nang dài thành từng đoạn ngắn (mỗi đoạn khoảng 1 ý rõ ràng); mỗi sản phẩm gom thành 1 đoạn văn mô tả súc tích.
Mã hóa thành Vector (Embedding): Đưa từng đoạn text qua model Embedding (như của Gemini) để đổi thành một mảng số thực. Những câu cùng ý nghĩa sẽ có vector nằm gần nhau.
Lưu kho: Cất cặp (source_type, source_id, content, embedding) vào bảng knowledge_chunks trong MySQL.
2. Chu trình xử lý khi khách nhắn / nói (Runtime — chạy theo từng request)
Khách nói/nhắn (voice-agent.js)
        │
        ▼
[1. Intent Router] (Phân loại ý định)
   ├── ACTION  ──► Chạy SQL / Function Calling (giỏ hàng, đơn hàng, chuyển trang)
   ├── RAG     ──► Tạo vector câu hỏi ──► Cosine Similarity ──► Top 3–5 chunks
   └── HYBRID  ──► RAG lấy product_id gợi ý + SQL lọc giá/size/tồn kho thực tế
        │
        ▼
[2. Gemini Tổng hợp câu trả lời]
   (Ghép: System Prompt + Câu hỏi + Dữ liệu thật từ bước 1)
        │
        ▼
[3. Trả JSON chuẩn về Frontend]
   (reply, products, actions, pending_order, redirect_url, cart_count)

Chi tiết từng bước khi chạy:

Tiếp nhận đầu vào: voice-agent.js gửi câu hỏi (message) kèm ngữ cảnh trang hiện tại (context: đường dẫn, sản phẩm đang xem) lên endpoint agent.command.
Điều phối (Intent Router): Server dùng Gemini (bản Flash) hoặc rule nhẹ để xác định khách đang muốn:
Thao tác (ACTION): Ví dụ "thêm áo này size M vào giỏ" → gọi thẳng hàm Eloquent/Session để cập nhật chính xác, không qua RAG.
Hỏi đáp (RAG): Ví dụ "vải lụa giặt máy được không?" → chuyển câu hỏi thành vector, tính Cosine Similarity với các dòng trong knowledge_chunks để lôi ra Top 3–5 đoạn text giống nghĩa nhất (vượt ngưỡng, ví dụ >= 0.65).
Kết hợp (HYBRID): Ví dụ "tìm áo dài mặc Tết cổ điển dưới 1 triệu" → dùng RAG lấy danh sách source_id (sản phẩm) khớp phong cách, sau đó dùng SQL lọc lại đúng điều kiện price < 1.000.000 và kiểm tra tồn kho stock > 0.
Tổng hợp (Generation): Gom câu hỏi của khách + các đoạn text/dữ liệu sản phẩm vừa truy xuất đưa vào prompt yêu cầu Gemini viết câu trả lời tự nhiên (chỉ dựa trên dữ liệu đã cung cấp, không tự bịa chính sách hay giá bán).
Phản hồi & Hiển thị: Backend validate rồi trả về đúng cấu trúc JSON cũ. voice-agent.js tự hiển thị tin nhắn, vẽ card sản phẩm, đọc thành tiếng (nếu đang bật mic), hoặc hiện nút xác nhận nếu là hành động nhạy cảm như đặt hàng COD.
Điểm mấu chốt giúp mô hình này không bị "ảo giác"
Cái gì cần ngữ nghĩa (chính sách, chất liệu, dịp mặc, cách phối đồ) → để RAG tìm.
Cái gì cần chính xác tuyệt đối (giá hiện tại, tồn kho từng size, giỏ hàng, đơn hàng) → để SQL/Code xử lý.
Khi RAG tìm được sản phẩm, nó chỉ dùng source_id để trỏ về bảng products lấy giá và tồn kho mới nhất, đảm bảo bot không báo giá cũ hay bán hàng đã hết kho.