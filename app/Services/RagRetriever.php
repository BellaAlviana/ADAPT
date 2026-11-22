<?php

namespace App\Services;

use App\Models\RagChunk;

class RagRetriever
{
    public function __construct(private readonly GeminiEmbeddingService $embeddingService) {}

    public function retrieve(string $query): array
    {
        $chunks = RagChunk::with('document')->get();
        if ($chunks->isEmpty()) {
            return [];
        }

        $queryVector = $this->embeddingService->embedQuery($query);
        $minimumScore = (float) config('rag.minimum_score', 0.42);

        return $chunks
            ->map(function (RagChunk $chunk) use ($queryVector): array {
                $document = $chunk->document;
                $citation = $document->title;
                if ($chunk->section) {
                    $citation .= ', bagian '.$chunk->section;
                }
                if ($document->source_type !== 'course_module_markdown' || ! $chunk->section) {
                    $citation .= ', hlm. '.$chunk->page;
                }

                return [
                    'id' => $chunk->id,
                    'content' => $chunk->content,
                    'source_title' => $document->title,
                    'source_type' => $document->source_type,
                    'section' => $chunk->section,
                    'page' => $chunk->page,
                    'citation' => $citation,
                    'score' => $this->cosineSimilarity($queryVector, $chunk->embedding),
                ];
            })
            ->filter(fn (array $match) => $match['score'] >= $minimumScore)
            ->sortByDesc('score')
            ->take(max(1, (int) config('rag.top_k', 5)))
            ->values()
            ->all();
    }

    private function cosineSimilarity(array $left, array $right): float
    {
        if (count($left) !== count($right) || $left === []) {
            return 0.0;
        }

        $dotProduct = 0.0;
        $leftMagnitude = 0.0;
        $rightMagnitude = 0.0;

        foreach ($left as $index => $value) {
            $dotProduct += $value * $right[$index];
            $leftMagnitude += $value * $value;
            $rightMagnitude += $right[$index] * $right[$index];
        }

        if ($leftMagnitude === 0.0 || $rightMagnitude === 0.0) {
            return 0.0;
        }

        return $dotProduct / (sqrt($leftMagnitude) * sqrt($rightMagnitude));
    }
}
