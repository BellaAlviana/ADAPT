<?php

namespace App\Services;

use App\Models\RagDocument;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RagIndexer
{
    public function __construct(
        private readonly RagChunker $chunker,
        private readonly GeminiEmbeddingService $embeddingService
    ) {}

    public function indexFile(string $path, string $title, string $sourceKey, string $sourceType): array
    {
        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException("Berkas sumber RAG tidak dapat dibaca: {$path}");
        }

        $sourceText = file_get_contents($path);
        if ($sourceText === false) {
            throw new RuntimeException("Gagal membaca berkas sumber RAG: {$path}");
        }

        $contentHash = hash('sha256', $sourceText);
        $document = RagDocument::where('source_key', $sourceKey)->first();
        if ($document && hash_equals($document->content_hash, $contentHash)) {
            $document->fill([
                'title' => $title,
                'source_type' => $sourceType,
            ])->save();

            return ['indexed' => false, 'chunks' => $document->chunks()->count()];
        }

        $chunks = $this->chunker->chunk($sourceText);
        if ($chunks === []) {
            throw new RuntimeException("Berkas sumber RAG tidak memiliki teks yang dapat diindeks: {$path}");
        }

        $embeddings = $this->embeddingService->embedDocuments(array_column($chunks, 'content'));
        if (count($embeddings) !== count($chunks)) {
            throw new RuntimeException('Jumlah embedding tidak sesuai dengan jumlah chunk dokumen.');
        }

        DB::transaction(function () use ($document, $sourceKey, $title, $sourceType, $contentHash, $chunks, $embeddings): void {
            $document ??= new RagDocument;
            $document->fill([
                'source_key' => $sourceKey,
                'title' => $title,
                'source_type' => $sourceType,
                'content_hash' => $contentHash,
            ]);
            $document->save();
            $document->chunks()->delete();

            $now = now();
            $rows = [];
            foreach ($chunks as $index => $chunk) {
                $rows[] = [
                    'rag_document_id' => $document->id,
                    'chunk_index' => $index,
                    'page' => $chunk['page'],
                    'section' => $chunk['section'],
                    'content' => $chunk['content'],
                    'embedding' => json_encode($embeddings[$index], JSON_THROW_ON_ERROR),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($rows, 100) as $batch) {
                $document->chunks()->insert($batch);
            }
        });

        return ['indexed' => true, 'chunks' => count($chunks)];
    }
}
