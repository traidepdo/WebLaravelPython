<?php

namespace App\Services;

use App\Models\KnowledgeChunk;
use App\Models\Product;
use Illuminate\Support\Collection;

class RagService
{
    public function __construct(
        private readonly EmbeddingService $embeddingService
    ) {}

    public function search(
        string $query,
        int $limit = 4,
        float $minScore = 0.65,
        ?string $sourceType = null
    ): Collection {
        $queryVector = $this->embeddingService->embedText($query);
        if (empty($queryVector)) {
            return collect();
        }

        $chunks = KnowledgeChunk::query()
            ->when($sourceType !== null, fn ($q) => $q->where('source_type', $sourceType))
            ->whereNotNull('embedding')
            ->get();

        return $chunks
            ->map(function (KnowledgeChunk $chunk) use ($queryVector) {
                $vec = is_array($chunk->embedding) ? $chunk->embedding : [];
                $chunk->score = $this->embeddingService->cosineSimilarity($queryVector, $vec);
                return $chunk;
            })
            ->filter(fn (KnowledgeChunk $chunk) => $chunk->score >= $minScore)
            ->sortByDesc('score')
            ->take($limit)
            ->values();
    }

    public function indexProduct(Product $product): bool
    {
        if (!$product->is_active) {
            $this->removeProductIndex($product->id);
            return false;
        }

        $product->loadMissing('category:id,name');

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
        $vector = $this->embeddingService->embedText($content);

        if (empty($vector)) {
            return false;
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

        return true;
    }

    public function removeProductIndex(int $productId): void
    {
        KnowledgeChunk::where('source_type', 'product')
            ->where('source_id', $productId)
            ->delete();
    }
}
