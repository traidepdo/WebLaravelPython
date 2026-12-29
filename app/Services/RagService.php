<?php

namespace App\Services;

use App\Models\KnowledgeChunk;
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
}
