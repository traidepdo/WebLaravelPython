<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\RagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class VoiceAgentController extends Controller
{
    public function __construct(
        private readonly RagService $ragService
    ) {}

    public function command(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
            'context' => ['nullable', 'array'],
            'context.path' => ['nullable', 'string', 'max:255'],
            'context.query' => ['nullable', 'string', 'max:255'],
            'context.title' => ['nullable', 'string', 'max:255'],
            'context.search_keyword' => ['nullable', 'string', 'max:150'],
            'context.product_id' => ['nullable', 'integer'],
            'context.product_name' => ['nullable', 'string', 'max:255'],
        ]);

        $userMessage = trim($validated['message']);
        $pageContext = $validated['context'] ?? [];
        $currentProduct = $this->resolveCurrentProduct($pageContext);

        $apiKey = (string) config('services.gemini.api_key', '');
        $model = (string) config('services.gemini.model', 'gemini-3.5-flash-lite');

        if ($apiKey === '') {
            return response()->json([
                'reply' => 'Luxu chưa được cấu hình GEMINI_API_KEY trong file .env trên server.',
            ], 500);
        }

        // Xử lý nhanh nếu người dùng đang có đơn chờ xác nhận và bấm/nói "xác nhận" hoặc "huỷ"
        $pendingOrder = $request->session()->get('luxu_pending_order');
        if ($pendingOrder) {
            $lower = mb_strtolower($userMessage);
            if (str_contains($lower, 'xác nhận') || str_contains($lower, 'đồng ý đặt') || $lower === 'ok' || $lower === 'confirm') {
                return $this->confirmPendingOrder($request, $pendingOrder);
            }
            if (str_contains($lower, 'huỷ') || str_contains($lower, 'hủy') || str_contains($lower, 'không đặt')) {
                $request->session()->forget('luxu_pending_order');
                return response()->json([
                    'reply' => 'Đã huỷ yêu cầu đặt hàng. Bạn cần Luxu hỗ trợ gì thêm không?',
                ]);
            }
        }

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $history = $request->session()->get('luxu_history', []);
        $lastProducts = $request->session()->get('luxu_last_products', []);

        $systemInstruction = $this->buildSystemInstruction(
            $request,
            $lastProducts,
            $pendingOrder,
            $pageContext,
            $currentProduct
        );

        $contents = [];
        foreach (array_slice($history, -8) as $turn) {
            $contents[] = $turn;
        }
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $userMessage]],
        ];

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $systemInstruction]],
            ],
            'contents' => $contents,
            'tools' => [
                [
                    'functionDeclarations' => $this->functionDeclarations(),
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.4,
                'maxOutputTokens' => 512,
            ],
        ];

        try {
            $response = Http::timeout(20)->post($endpoint, $payload);
        } catch (\Throwable $e) {
            return response()->json([
                'reply' => 'Luxu không thể kết nối tới dịch vụ AI lúc này. Bạn thử lại sau nhé.',
            ], 502);
        }

        if (!$response->successful()) {
            $errMsg = (string) ($response->json('error.message') ?? $response->body());
            logger()->warning('Luxu Gemini API error', [
                'status' => $response->status(),
                'model' => $model,
                'message' => $errMsg,
            ]);

            $reply = config('app.debug')
                ? "Lỗi Gemini ({$response->status()} / {$model}): {$errMsg}"
                : 'Dịch vụ AI đang bận hoặc cấu hình model chưa đúng. Bạn kiểm tra GEMINI_API_KEY / GEMINI_MODEL nhé.';

            return response()->json([
                'reply' => $reply,
            ], 502);
        }

        $data = $response->json();
        $candidateParts = $data['candidates'][0]['content']['parts'] ?? [];

        $functionCall = null;
        $textReply = '';
        foreach ($candidateParts as $part) {
            if (isset($part['functionCall'])) {
                $functionCall = $part['functionCall'];
                break;
            }
            if (isset($part['text'])) {
                $textReply .= $part['text'];
            }
        }

        $responseProducts = [];
        $actions = [];
        $pendingSummary = null;
        $redirectUrl = null;

        if ($functionCall) {
            $fnName = (string) ($functionCall['name'] ?? '');
            $fnArgs = is_array($functionCall['args'] ?? null) ? $functionCall['args'] : [];

            $toolResult = $this->executeFunction($request, $fnName, $fnArgs, $currentProduct);
            $responseProducts = $toolResult['products'] ?? [];
            $actions = $toolResult['actions'] ?? [];
            $pendingSummary = $toolResult['pending_order'] ?? null;
            $redirectUrl = $toolResult['redirect_url'] ?? null;

            // Gọi lại Gemini để diễn đạt tự nhiên từ kết quả thật của DB
            $followUpContents = $contents;
            $followUpContents[] = [
                'role' => 'model',
                'parts' => [['functionCall' => $functionCall]],
            ];
            $followUpContents[] = [
                'role' => 'user',
                'parts' => [[
                    'functionResponse' => [
                        'name' => $fnName,
                        'response' => ['result' => $toolResult['summary'] ?? $toolResult],
                    ],
                ]],
            ];

            try {
                $followUpRes = Http::timeout(20)->post($endpoint, [
                    'systemInstruction' => [
                        'parts' => [['text' => $systemInstruction]],
                    ],
                    'contents' => $followUpContents,
                    'generationConfig' => [
                        'temperature' => 0.4,
                        'maxOutputTokens' => 512,
                    ],
                ]);

                if ($followUpRes->successful()) {
                    $followParts = $followUpRes->json('candidates.0.content.parts', []);
                    $textReply = '';
                    foreach ($followParts as $fp) {
                        if (isset($fp['text'])) {
                            $textReply .= $fp['text'];
                        }
                    }
                }
            } catch (\Throwable $e) {
                // fallback to deterministic message below
            }

            if (trim($textReply) === '') {
                $textReply = (string) ($toolResult['fallback_reply'] ?? 'Đã xử lý xong yêu cầu của bạn.');
            }
        }

        if (trim($textReply) === '') {
            $textReply = 'Mình chưa nghe rõ ý bạn. Bạn có thể nói lại hoặc gõ cụ thể hơn được không?';
        }

        // Lưu lịch sử ngắn hạn
        $history[] = ['role' => 'user', 'parts' => [['text' => $userMessage]]];
        $history[] = ['role' => 'model', 'parts' => [['text' => $textReply]]];
        $request->session()->put('luxu_history', array_slice($history, -10));

        return response()->json([
            'reply' => trim($textReply),
            'products' => $responseProducts,
            'actions' => $actions,
            'pending_order' => $pendingSummary,
            'redirect_url' => $redirectUrl,
            'cart_count' => (int) collect($request->session()->get('cart', []))->sum('quantity'),
        ]);
    }

    private function resolveCurrentProduct(array $context): ?Product
    {
        $with = ['variants' => fn ($q) => $q->where('is_active', true)->where('stock', '>', 0)];

        if (!empty($context['product_id'])) {
            return Product::query()
                ->where('is_active', true)
                ->with($with)
                ->find((int) $context['product_id']);
        }

        // Tự bắt slug từ URL dạng /products/{slug} hoặc /product/{slug}
        $path = trim((string) ($context['path'] ?? ''), '/');
        if (preg_match('#^products?/([^/]+)$#', $path, $matches)) {
            return Product::query()
                ->where('is_active', true)
                ->where('slug', $matches[1])
                ->with($with)
                ->first();
        }

        return null;
    }

    private function buildSystemInstruction(
        Request $request,
        array $lastProducts,
        ?array $pendingOrder,
        array $pageContext = [],
        ?Product $currentProduct = null
    ): string {
        $user = $request->user();
        $userInfo = $user
            ? "Khách hàng đã đăng nhập: {$user->name}."
            : 'Khách hàng chưa đăng nhập (không thể thêm giỏ hàng hoặc đặt hàng, hãy nhắc đăng nhập).';

        $contextLines = [];
        if (!empty($pageContext['path'])) {
            $contextLines[] = "URL hiện tại: {$pageContext['path']}" . ($pageContext['query'] ?? '');
        }
        if (!empty($pageContext['search_keyword'])) {
            $contextLines[] = "Khách đang lọc/tìm theo từ khoá: {$pageContext['search_keyword']}";
        }
        if ($currentProduct) {
            $variantsInfo = $currentProduct->variants->map(function ($v) use ($currentProduct) {
                $price = number_format((float) ($v->price ?? $currentProduct->sale_price ?? $currentProduct->base_price), 0, ',', '.');
                return "màu {$v->color} / size {$v->size} (còn {$v->stock}, giá {$price} VND)";
            })->implode('; ');

            $contextLines[] = "Khách ĐANG XEM chi tiết sản phẩm: {$currentProduct->name} (product_id={$currentProduct->id}). Phân loại còn hàng: " . ($variantsInfo ?: 'hết hàng');
        }

        $contextText = !empty($contextLines)
            ? "\nNgữ cảnh trang khách đang xem:\n- " . implode("\n- ", $contextLines)
            : '';

        $lastListText = '';
        if (!empty($lastProducts)) {
            $lines = [];
            foreach ($lastProducts as $idx => $p) {
                $num = $idx + 1;
                $price = number_format((float) $p['price'], 0, ',', '.');
                $lines[] = "#{$num}: {$p['name']} (product_id={$p['id']}, variant_id={$p['variant_id']}, giá={$price} VND)";
            }
            $lastListText = "\nDanh sách sản phẩm vừa hiển thị:\n" . implode("\n", $lines);
        }

        $pendingText = $pendingOrder
            ? "\nĐang có đơn hàng chờ khách xác nhận: tổng " . number_format((float) $pendingOrder['total_amount'], 0, ',', '.') . ' VND.'
            : '';

        return <<<PROMPT
Bạn là "Luxu" — trợ lý mua sắm AI thân thiện, ngắn gọn của cửa hàng thời trang LUXE.
Luôn trả lời bằng tiếng Việt tự nhiên, lịch sự, không dùng HTML hoặc markdown phức tạp.
Quy tắc:
- {$userInfo}
- Chỉ sử dụng dữ liệu thật từ kết quả các hàm (functionResponse) hoặc từ ngữ cảnh trang hiện tại. Tuyệt đối không tự bịa giá hoặc tên sản phẩm.
- Khi khách nói "cái này", "mẫu này", "áo này", "sản phẩm này" và có sản phẩm đang xem trong ngữ cảnh trang, hãy dùng trực tiếp product_id của sản phẩm đó.
- Khi khách nói "cái đầu tiên", "số 1", "cái thứ 2"... hãy dùng product_index tương ứng (1, 2, ...).
- KHÔNG bao giờ tự tạo đơn hàng nếu khách chưa nói hoặc bấm "xác nhận". Luôn gọi place_order với confirmed=false trước để hiện tóm tắt.
- Phương thức thanh toán hiện tại là COD (thanh toán khi nhận hàng).
{$contextText}
{$lastListText}
{$pendingText}
PROMPT;
    }

    private function functionDeclarations(): array
    {
        return [
            [
                'name' => 'answer_knowledge',
                'description' => 'Tra cứu kiến thức cửa hàng (RAG): chính sách giao hàng, đổi trả, đổi size, thanh toán COD, giờ mở cửa, hướng dẫn giặt ủi bảo quản vải, bảng chọn size.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'question' => ['type' => 'STRING', 'description' => 'Câu hỏi của khách hàng cần tra cứu trong kho kiến thức'],
                    ],
                    'required' => ['question'],
                ],
            ],
            [
                'name' => 'search_products',
                'description' => 'Tìm kiếm sản phẩm trong cửa hàng theo từ khoá, danh mục, màu sắc, size hoặc khoảng giá.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'keyword' => ['type' => 'STRING', 'description' => 'Từ khoá tên sản phẩm'],
                        'category' => ['type' => 'STRING', 'description' => 'Tên hoặc slug danh mục'],
                        'color' => ['type' => 'STRING', 'description' => 'Màu sắc'],
                        'size' => ['type' => 'STRING', 'description' => 'Kích thước / size'],
                        'min_price' => ['type' => 'NUMBER', 'description' => 'Giá tối thiểu (VND)'],
                        'max_price' => ['type' => 'NUMBER', 'description' => 'Giá tối đa (VND)'],
                        'limit' => ['type' => 'INTEGER', 'description' => 'Số lượng tối đa (1-6)'],
                    ],
                ],
            ],
            [
                'name' => 'suggest_products',
                'description' => 'Gợi ý sản phẩm nổi bật hoặc bán chạy cho khách hàng.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'max_price' => ['type' => 'NUMBER', 'description' => 'Ngân sách tối đa (VND)'],
                        'limit' => ['type' => 'INTEGER', 'description' => 'Số lượng gợi ý (1-6)'],
                    ],
                ],
            ],
            [
                'name' => 'add_to_cart',
                'description' => 'Thêm một sản phẩm vào giỏ hàng (cần đăng nhập).',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'product_index' => ['type' => 'INTEGER', 'description' => 'Vị trí sản phẩm trong danh sách vừa hiển thị (bắt đầu từ 1)'],
                        'product_id' => ['type' => 'INTEGER', 'description' => 'ID sản phẩm nếu biết'],
                        'quantity' => ['type' => 'INTEGER', 'description' => 'Số lượng (mặc định 1)'],
                        'color' => ['type' => 'STRING', 'description' => 'Màu mong muốn (tuỳ chọn)'],
                        'size' => ['type' => 'STRING', 'description' => 'Size mong muốn (tuỳ chọn)'],
                    ],
                ],
            ],
            [
                'name' => 'fill_checkout',
                'description' => 'Chuẩn bị thông tin thanh toán từ giỏ hàng và địa chỉ mặc định của khách (COD).',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'customer_note' => ['type' => 'STRING', 'description' => 'Ghi chú giao hàng nếu khách có nói'],
                    ],
                ],
            ],
            [
                'name' => 'place_order',
                'description' => 'Tạo yêu cầu đặt hàng COD. Chỉ đặt thật khi confirmed=true sau khi khách đã xác nhận.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'confirmed' => ['type' => 'BOOLEAN', 'description' => 'true chỉ khi khách đã rõ ràng xác nhận đặt hàng'],
                        'customer_note' => ['type' => 'STRING', 'description' => 'Ghi chú giao hàng'],
                    ],
                    'required' => ['confirmed'],
                ],
            ],
        ];
    }

    private function executeFunction(
        Request $request,
        string $name,
        array $args,
        ?Product $currentProduct = null
    ): array {
        return match ($name) {
            'answer_knowledge' => $this->handleAnswerKnowledge($args),
            'search_products' => $this->handleSearchProducts($request, $args),
            'suggest_products' => $this->handleSuggestProducts($request, $args),
            'add_to_cart' => $this->handleAddToCart($request, $args, $currentProduct),
            'fill_checkout' => $this->handleFillCheckout($request, $args),
            'place_order' => $this->handlePlaceOrder($request, $args),
            default => [
                'summary' => ['error' => 'Hàm không được hỗ trợ.'],
                'fallback_reply' => 'Xin lỗi, Luxu chưa hỗ trợ thao tác đó.',
            ],
        };
    }

    private function handleAnswerKnowledge(array $args): array
    {
        $question = trim((string) ($args['question'] ?? ''));
        if ($question === '') {
            return [
                'summary' => ['found' => 0, 'chunks' => []],
                'fallback_reply' => 'Bạn có thể nói rõ câu hỏi về chính sách, size hoặc bảo quản vải được không?',
            ];
        }

        $chunks = $this->ragService->search($question, 4, 0.55);

        if ($chunks->isEmpty()) {
            return [
                'summary' => ['found' => 0, 'chunks' => []],
                'fallback_reply' => 'Hiện Luxu chưa tìm thấy thông tin chính xác về câu hỏi này trong tài liệu cửa hàng.',
            ];
        }

        $contextList = $chunks->map(fn ($c) => [
            'type' => $c->source_type,
            'title' => $c->title,
            'content' => $c->content,
            'score' => round((float) $c->score, 3),
        ])->values()->all();

        return [
            'summary' => [
                'found' => count($contextList),
                'context' => $contextList,
            ],
            'fallback_reply' => $contextList[0]['content'],
        ];
    }

    private function handleSearchProducts(Request $request, array $args): array
    {
        $v = Validator::make($args, [
            'keyword' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
            'size' => ['nullable', 'string', 'max:50'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:6'],
        ]);

        if ($v->fails()) {
            return [
                'summary' => ['error' => 'Tham số tìm kiếm không hợp lệ.'],
                'fallback_reply' => 'Thông tin tìm kiếm chưa hợp lệ, bạn thử nói lại nhé.',
            ];
        }

        $data = $v->validated();
        $limit = (int) ($data['limit'] ?? 4);

        // HYBRID: ưu tiên kết hợp RAG semantic search cho product_id rồi lọc lại bằng SQL thật
        $semanticIds = [];
        if (!empty($data['keyword'])) {
            $ragMatches = $this->ragService->search($data['keyword'], 6, 0.55, 'product');
            $semanticIds = $ragMatches->pluck('source_id')->filter()->values()->all();
        }

        $query = Product::query()
            ->where('is_active', true)
            ->with(['primaryImage', 'variants' => fn ($q) => $q->where('is_active', true)->where('stock', '>', 0)]);

        if (!empty($semanticIds)) {
            $query->whereIn('id', $semanticIds);
        } elseif (!empty($data['keyword'])) {
            $kw = $data['keyword'];
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'ilike', '%' . $kw . '%')
                    ->orWhere('material', 'ilike', '%' . $kw . '%')
                    ->orWhere('style', 'ilike', '%' . $kw . '%')
                    ->orWhere('fit', 'ilike', '%' . $kw . '%');
            });
        }
        if (!empty($data['category'])) {
            $cat = $data['category'];
            $query->whereHas('category', fn ($q) => $q->where('name', 'ilike', '%' . $cat . '%')->orWhere('slug', $cat));
        }
        if (!empty($data['color'])) {
            $color = $data['color'];
            $query->whereHas('variants', fn ($q) => $q->where('color', 'ilike', '%' . $color . '%'));
        }
        if (!empty($data['size'])) {
            $size = $data['size'];
            $query->whereHas('variants', fn ($q) => $q->where('size', 'ilike', '%' . $size . '%'));
        }
        if (isset($data['min_price'])) {
            $query->where('base_price', '>=', $data['min_price']);
        }
        if (isset($data['max_price'])) {
            $query->where('base_price', '<=', $data['max_price']);
        }

        $products = $query->orderByDesc('id')->limit($limit)->get();

        $queryParams = array_filter([
            'name' => $data['keyword'] ?? null,
            'category' => $data['category'] ?? null,
            'color' => $data['color'] ?? null,
            'size' => $data['size'] ?? null,
            'min_price' => $data['min_price'] ?? null,
            'max_price' => $data['max_price'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        $result = $this->formatProductResults($request, $products, 'search');
        $result['redirect_url'] = route('view-products', $queryParams);

        return $result;
    }

    private function handleSuggestProducts(Request $request, array $args): array
    {
        $v = Validator::make($args, [
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:6'],
        ]);

        $data = $v->fails() ? [] : $v->validated();
        $limit = (int) ($data['limit'] ?? 4);

        $query = Product::query()
            ->where('is_active', true)
            ->with(['primaryImage', 'variants' => fn ($q) => $q->where('is_active', true)->where('stock', '>', 0)]);

        if (isset($data['max_price'])) {
            $query->where('base_price', '<=', $data['max_price']);
        }

        $products = $query->orderByDesc('is_featured')->orderByDesc('sold_count')->orderByDesc('id')->limit($limit)->get();

        $queryParams = array_filter([
            'sort' => 'popular',
            'max_price' => $data['max_price'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        $result = $this->formatProductResults($request, $products, 'suggest');
        $result['redirect_url'] = route('view-products', $queryParams);

        return $result;
    }

    private function formatProductResults(Request $request, $products, string $mode): array
    {
        $list = [];
        foreach ($products as $p) {
            $firstVariant = $p->variants->first();
            $imgPath = $p->primaryImage?->image_path;
            $imgUrl = $imgPath ? (str_starts_with($imgPath, 'http') ? $imgPath : asset('storage/' . $imgPath)) : null;
            $price = (float) ($firstVariant?->price ?? $p->sale_price ?? $p->base_price);

            $list[] = [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'url' => route('get-product-by-slug', ['slug' => $p->slug]),
                'price' => $price,
                'image' => $imgUrl,
                'variant_id' => $firstVariant?->id,
                'stock' => (int) ($firstVariant?->stock ?? 0),
                'color' => $firstVariant?->color,
                'size' => $firstVariant?->size,
            ];
        }

        $request->session()->put('luxu_last_products', $list);

        if (empty($list)) {
            return [
                'products' => [],
                'summary' => ['found' => 0, 'products' => []],
                'fallback_reply' => 'Luxu chưa tìm thấy sản phẩm phù hợp. Bạn thử đổi từ khoá hoặc mức giá khác nhé.',
            ];
        }

        $fallback = $mode === 'suggest'
            ? 'Đây là một số gợi ý nổi bật dành cho bạn:'
            : 'Luxu tìm thấy ' . count($list) . ' sản phẩm phù hợp:';

        return [
            'products' => $list,
            'summary' => ['found' => count($list), 'products' => $list],
            'fallback_reply' => $fallback,
        ];
    }

    private function handleAddToCart(Request $request, array $args, ?Product $currentProduct = null): array
    {
        if (!$request->user()) {
            return [
                'actions' => [['type' => 'link', 'label' => 'Đăng nhập', 'url' => route('login')]],
                'summary' => ['error' => 'Chưa đăng nhập'],
                'fallback_reply' => 'Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng nhé.',
            ];
        }

        $v = Validator::make($args, [
            'product_index' => ['nullable', 'integer', 'min:1', 'max:20'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'color' => ['nullable', 'string', 'max:50'],
            'size' => ['nullable', 'string', 'max:50'],
        ]);

        if ($v->fails()) {
            return [
                'summary' => ['error' => 'Tham số thêm giỏ hàng không hợp lệ.'],
                'fallback_reply' => 'Mình chưa rõ sản phẩm bạn muốn thêm. Bạn thử chọn từ danh sách trước nhé.',
            ];
        }

        $data = $v->validated();
        $qty = (int) ($data['quantity'] ?? 1);
        $productId = $data['product_id'] ?? null;

        if (!$productId && !empty($data['product_index'])) {
            $lastProducts = $request->session()->get('luxu_last_products', []);
            $idx = (int) $data['product_index'] - 1;
            $productId = $lastProducts[$idx]['id'] ?? null;
        }

        if (!$productId && $currentProduct) {
            $productId = $currentProduct->id;
        }

        if (!$productId) {
            return [
                'summary' => ['error' => 'Không tìm thấy sản phẩm trong danh sách vừa hiển thị.'],
                'fallback_reply' => 'Bạn muốn thêm sản phẩm nào vào giỏ hàng? Hãy bảo Luxu tìm sản phẩm trước nhé.',
            ];
        }

        $variantQuery = ProductVariant::with(['product', 'imagevaraiant'])
            ->where('product_id', $productId)
            ->where('is_active', true)
            ->where('stock', '>', 0);

        if (!empty($data['color'])) {
            $variantQuery->where('color', 'ilike', '%' . $data['color'] . '%');
        }
        if (!empty($data['size'])) {
            $variantQuery->where('size', 'ilike', '%' . $data['size'] . '%');
        }

        $variant = $variantQuery->first();
        if (!$variant || !$variant->product || !$variant->product->is_active) {
            return [
                'summary' => ['error' => 'Biến thể sản phẩm hiện hết hàng hoặc không tồn tại.'],
                'fallback_reply' => 'Phân loại sản phẩm này hiện đã hết hàng hoặc không còn bán.',
            ];
        }

        $cart = $request->session()->get('cart', []);
        $key = (string) $variant->id;
        $newQty = isset($cart[$key]) ? $cart[$key]['quantity'] + $qty : $qty;

        if ($newQty > $variant->stock) {
            return [
                'summary' => ['error' => "Chỉ còn {$variant->stock} sản phẩm trong kho."],
                'fallback_reply' => "Sản phẩm này chỉ còn {$variant->stock} trong kho thôi ạ.",
            ];
        }

        $unitPrice = $variant->effective_price;

        $cart[$key] = [
            'variant_id' => $variant->id,
            'product_id' => $variant->product_id,
            'name' => $variant->product->name,
            'color' => $variant->color,
            'size' => $variant->size,
            'price' => $unitPrice,
            'image' => $variant->imagevaraiant?->image_path,
            'quantity' => $newQty,
        ];

        $request->session()->put('cart', $cart);

        return [
            'actions' => [['type' => 'link', 'label' => 'Xem giỏ hàng', 'url' => route('user.view.cart')]],
            'summary' => [
                'added' => true,
                'product' => $variant->product->name,
                'quantity' => $qty,
                'price' => $unitPrice,
            ],
            'fallback_reply' => "Đã thêm {$qty} \"{$variant->product->name}\" vào giỏ hàng của bạn.",
        ];
    }

    private function handleFillCheckout(Request $request, array $args): array
    {
        return $this->preparePendingOrder($request, $args['customer_note'] ?? null);
    }

    private function handlePlaceOrder(Request $request, array $args): array
    {
        $confirmed = (bool) ($args['confirmed'] ?? false);
        $note = isset($args['customer_note']) ? mb_substr((string) $args['customer_note'], 0, 1000) : null;

        if (!$confirmed) {
            return $this->preparePendingOrder($request, $note);
        }

        $pending = $request->session()->get('luxu_pending_order');
        if (!$pending) {
            return $this->preparePendingOrder($request, $note);
        }

        $res = $this->confirmPendingOrder($request, $pending)->getData(true);

        return [
            'actions' => $res['actions'] ?? [],
            'summary' => $res,
            'fallback_reply' => $res['reply'] ?? 'Đã xử lý đơn hàng.',
        ];
    }

    private function preparePendingOrder(Request $request, ?string $note): array
    {
        $user = $request->user();
        if (!$user) {
            return [
                'actions' => [['type' => 'link', 'label' => 'Đăng nhập', 'url' => route('login')]],
                'summary' => ['error' => 'Chưa đăng nhập'],
                'fallback_reply' => 'Bạn vui lòng đăng nhập trước khi đặt hàng nhé.',
            ];
        }

        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return [
                'summary' => ['error' => 'Giỏ hàng trống'],
                'fallback_reply' => 'Giỏ hàng của bạn đang trống. Hãy chọn sản phẩm trước nhé.',
            ];
        }

        $address = $user->addresses()->first();
        if (!$address) {
            return [
                'actions' => [['type' => 'link', 'label' => 'Thêm địa chỉ giao hàng', 'url' => route('user.addresses.index')]],
                'summary' => ['error' => 'Chưa có địa chỉ giao hàng'],
                'fallback_reply' => 'Bạn chưa có địa chỉ giao hàng. Vui lòng thêm địa chỉ trước khi đặt hàng nhé.',
            ];
        }

        $subtotal = 0;
        $totalItems = 0;
        foreach ($cart as $item) {
            $subtotal += ((float) $item['price']) * ((int) $item['quantity']);
            $totalItems += (int) $item['quantity'];
        }

        $pending = [
            'address_id' => $address->id,
            'recipient_name' => $address->recipient_name,
            'recipient_phone' => $address->recipient_phone,
            'shipping_address' => $address->full_address,
            'payment_method' => 'cod',
            'customer_note' => $note,
            'total_items' => $totalItems,
            'total_amount' => $subtotal,
        ];

        $request->session()->put('luxu_pending_order', $pending);

        $priceText = number_format($subtotal, 0, ',', '.');

        return [
            'pending_order' => $pending,
            'summary' => ['status' => 'awaiting_confirmation', 'order' => $pending],
            'fallback_reply' => "Mình đã chuẩn bị đơn hàng COD gồm {$totalItems} sản phẩm, tổng {$priceText} VND, giao đến {$address->recipient_name} ({$address->full_address}). Bạn hãy nói hoặc bấm \"Xác nhận\" để hoàn tất đặt hàng nhé.",
        ];
    }

    private function confirmPendingOrder(Request $request, array $pending): JsonResponse
    {
        $user = $request->user();
        $cart = $request->session()->get('cart', []);

        if (!$user || empty($cart)) {
            $request->session()->forget('luxu_pending_order');
            return response()->json([
                'reply' => 'Giỏ hàng trống hoặc phiên đăng nhập đã hết hạn. Vui lòng thử lại.',
            ], 422);
        }

        $address = $user->addresses()->find($pending['address_id'] ?? null);
        if (!$address) {
            $request->session()->forget('luxu_pending_order');
            return response()->json([
                'reply' => 'Không tìm thấy địa chỉ giao hàng đã chọn. Vui lòng thêm lại địa chỉ.',
            ], 422);
        }

        try {
            $order = DB::transaction(function () use ($user, $cart, $address, $pending) {
                $variantIds = array_values(array_unique(array_filter(array_map('intval', array_keys($cart)))));
                $variants = ProductVariant::query()
                    ->with('product')
                    ->whereIn('id', $variantIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $subtotal = 0;
                $itemsData = [];

                foreach ($cart as $variantId => $cartItem) {
                    $id = (int) $variantId;
                    $quantity = (int) ($cartItem['quantity'] ?? 0);
                    $variant = $variants->get($id);

                    if ($quantity < 1 || !$variant || !$variant->product || !$variant->is_active || !$variant->product->is_active) {
                        throw new \RuntimeException('Có sản phẩm không còn hợp lệ trong giỏ hàng.');
                    }

                    if ($quantity > $variant->stock) {
                        throw new \RuntimeException("Sản phẩm \"{$variant->product->name}\" chỉ còn {$variant->stock} trong kho.");
                    }

                    $unitPrice = $variant->effective_price;
                    $lineTotal = $unitPrice * $quantity;
                    $subtotal += $lineTotal;

                    $variantParts = array_filter([
                        $variant->color ? "Màu: {$variant->color}" : null,
                        $variant->size ? "Size: {$variant->size}" : null,
                    ]);

                    $itemsData[] = [
                        'product_variant_id' => $variant->id,
                        'sku' => $variant->product->sku,
                        'product_name' => $variant->product->name,
                        'variant_info' => $variantParts ? implode(' | ', $variantParts) : null,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => $lineTotal,
                    ];

                    $variant->decrement('stock', $quantity);
                }

                do {
                    $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
                } while (Order::where('order_number', $orderNumber)->exists());

                $order = Order::create([
                    'user_id' => $user->id,
                    'coupon_id' => null,
                    'order_number' => $orderNumber,
                    'customer_name' => $address->recipient_name,
                    'customer_email' => $user->email,
                    'customer_phone' => $address->recipient_phone,
                    'shipping_address' => $address->full_address,
                    'subtotal' => $subtotal,
                    'shipping_fee' => 0,
                    'discount_amount' => 0,
                    'total_amount' => $subtotal,
                    'status' => 'pending',
                    'payment_method' => 'cod',
                    'payment_status' => 'unpaid',
                    'customer_note' => $pending['customer_note'] ?? null,
                ]);

                foreach ($itemsData as $itemData) {
                    $itemData['order_id'] = $order->id;
                    OrderItem::create($itemData);
                }

                return $order;
            });
        } catch (\RuntimeException $e) {
            return response()->json([
                'reply' => $e->getMessage(),
            ], 422);
        }

        $request->session()->forget(['cart', 'luxu_pending_order']);

        return response()->json([
            'reply' => "Đặt hàng thành công! Mã đơn hàng của bạn là {$order->order_number}. Phương thức thanh toán: COD.",
            'actions' => [
                ['type' => 'link', 'label' => 'Xem đơn hàng', 'url' => route('user.orders.show', $order)],
            ],
            'redirect_url' => route('user.orders.show', $order),
            'cart_count' => 0,
        ]);
    }
}
