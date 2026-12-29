<?php

namespace App\Console\Commands;

use App\Models\KnowledgeChunk;
use App\Models\Product;
use App\Services\EmbeddingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class IndexLuxuKnowledge extends Command
{
    protected $signature = 'luxu:index-knowledge';

    protected $description = 'Đồng bộ sản phẩm và tài liệu chính sách vào kho vector knowledge_chunks cho trợ lý Luxu';

    public function handle(EmbeddingService $embeddingService): int
    {
        $this->info('Bắt đầu đồng bộ kiến thức cho Luxu...');

        $indexedProducts = 0;
        $products = Product::query()
            ->where('is_active', true)
            ->with('category:id,name')
            ->get();

        foreach ($products as $product) {
            $price = $product->sale_price && $product->sale_price > 0
                ? $product->sale_price
                : $product->base_price;

            $parts = array_filter([
                "Tên: {$product->name}",
                $product->category?->name ? "Danh mục: {$product->category->name}" : null,
                $product->material ? "Chất liệu: {$product->material}" : null,
                $product->fit ? "Phom dáng: {$product->fit}" : null,
                $product->style ? "Phong cách/Dịp mặc: {$product->style}" : null,
                $product->short_description ? "Tóm tắt: {$product->short_description}" : null,
                $product->description ? "Mô tả: " . strip_tags($product->description) : null,
                $product->care_instructions ? "Bảo quản: {$product->care_instructions}" : null,
                'Giá tham khảo: ' . number_format((float) $price, 0, ',', '.') . ' VND',
            ]);

            $content = implode(' | ', $parts);
            $vector = $embeddingService->embedText($content);

            if (empty($vector)) {
                $this->warn("Bỏ qua sản phẩm #{$product->id} ({$product->name}) do không tạo được vector.");
                continue;
            }

            KnowledgeChunk::updateOrCreate(
                [
                    'source_type' => 'product',
                    'source_id' => $product->id,
                ],
                [
                    'title' => $product->name,
                    'content' => $content,
                    'embedding' => $vector,
                ]
            );

            $indexedProducts++;
        }

        $this->info("Đã index {$indexedProducts} sản phẩm.");

        // Index các file markdown tĩnh trong storage/app/knowledge/*.md
        $knowledgeDir = storage_path('app/knowledge');
        $indexedDocs = 0;

        if (File::isDirectory($knowledgeDir)) {
            $files = File::glob($knowledgeDir . '/*.md');
            foreach ($files as $filePath) {
                $fileName = pathinfo($filePath, PATHINFO_FILENAME);
                $sourceType = match ($fileName) {
                    'about' => 'about',
                    'policies' => 'policy',
                    default => 'faq',
                };

                $raw = File::get($filePath);
                $sections = preg_split('/^##\s+/m', $raw, -1, PREG_SPLIT_NO_EMPTY);

                foreach ($sections as $section) {
                    $lines = preg_split('/\R/', trim($section), 2);
                    $title = trim($lines[0] ?? $fileName);
                    $body = trim($lines[1] ?? '');

                    if ($body === '') {
                        continue;
                    }

                    $content = "{$title}: {$body}";
                    $vector = $embeddingService->embedText($content);

                    if (empty($vector)) {
                        $this->warn("Bỏ qua mục '{$title}' ({$fileName}) do không tạo được vector.");
                        continue;
                    }

                    KnowledgeChunk::updateOrCreate(
                        [
                            'source_type' => $sourceType,
                            'title' => $title,
                        ],
                        [
                            'source_id' => null,
                            'content' => $content,
                            'embedding' => $vector,
                        ]
                    );

                    $indexedDocs++;
                }
            }
        }

        $this->info("Đã index {$indexedDocs} đoạn tài liệu tĩnh.");
        $this->info('Hoàn tất!');

        return self::SUCCESS;
    }
}
