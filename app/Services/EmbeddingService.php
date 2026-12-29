<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EmbeddingService
{
    public function embedText(string $text): array
    {
        $text = trim($text);
        if ($text === '') {
            return [];
        }

        $apiKey = (string) config('services.gemini.api_key', '');
        $model = (string) config('services.gemini.embedding_model', 'text-embedding-004');

        if ($apiKey === '') {
            return [];
        }

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:embedContent?key={$apiKey}";

        try {
            $response = Http::timeout(15)->post($endpoint, [
                'model' => "models/{$model}",
                'content' => [
                    'parts' => [['text' => $text]],
                ],
            ]);

            if (!$response->successful()) {
                logger()->warning('Luxu embedding API error', [
                    'status' => $response->status(),
                    'model' => $model,
                    'message' => (string) ($response->json('error.message') ?? $response->body()),
                ]);
                return [];
            }

            $values = $response->json('embedding.values', []);
            return is_array($values) ? array_map('floatval', $values) : [];
        } catch (\Throwable $e) {
            logger()->warning('Luxu embedding exception', ['message' => $e->getMessage()]);
            return [];
        }
    }

    public function cosineSimilarity(array $vecA, array $vecB): float
    {
        $len = min(count($vecA), count($vecB));
        if ($len === 0) {
            return 0.0;
        }

        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        for ($i = 0; $i < $len; $i++) {
            $a = (float) $vecA[$i];
            $b = (float) $vecB[$i];
            $dot += $a * $b;
            $normA += $a * $a;
            $normB += $b * $b;
        }

        if ($normA == 0.0 || $normB == 0.0) {
            return 0.0;
        }

        return $dot / (sqrt($normA) * sqrt($normB));
    }
}
