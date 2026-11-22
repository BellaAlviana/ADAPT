<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiEmbeddingService
{
    public function embedDocuments(array $texts): array
    {
        $embeddings = [];

        foreach (array_chunk($texts, 100) as $batch) {
            $requests = array_map(fn (string $text) => [
                'model' => 'models/'.$this->model(),
                'content' => ['parts' => [['text' => $text]]],
                'taskType' => 'RETRIEVAL_DOCUMENT',
            ], $batch);

            $response = Http::timeout(60)->post($this->endpoint('batchEmbedContents'), [
                'requests' => $requests,
            ])->throw();

            $batchEmbeddings = $response->json('embeddings');
            if (! is_array($batchEmbeddings) || count($batchEmbeddings) !== count($batch)) {
                throw new RuntimeException('Respons embedding dokumen Gemini tidak lengkap.');
            }

            foreach ($batchEmbeddings as $embedding) {
                $embeddings[] = $this->validatedVector($embedding['values'] ?? null);
            }
        }

        return $embeddings;
    }

    public function embedQuery(string $text): array
    {
        $response = Http::timeout(60)->post($this->endpoint('embedContent'), [
            'model' => 'models/'.$this->model(),
            'content' => ['parts' => [['text' => $text]]],
            'taskType' => 'RETRIEVAL_QUERY',
        ])->throw();

        return $this->validatedVector($response->json('embedding.values'));
    }

    private function endpoint(string $method): string
    {
        $apiKey = config('services.gemini.key');
        if (! is_string($apiKey) || trim($apiKey) === '') {
            throw new RuntimeException('GEMINI_API_KEY diperlukan untuk membuat embedding RAG.');
        }

        return sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:%s?key=%s',
            $this->model(),
            $method,
            urlencode($apiKey)
        );
    }

    private function model(): string
    {
        return (string) config('rag.embedding_model', 'gemini-embedding-001');
    }

    private function validatedVector(mixed $values): array
    {
        if (! is_array($values) || $values === []) {
            throw new RuntimeException('Respons Gemini tidak berisi vektor embedding yang valid.');
        }

        foreach ($values as $value) {
            if (! is_numeric($value)) {
                throw new RuntimeException('Vektor embedding Gemini berisi nilai yang tidak valid.');
            }
        }

        return array_map('floatval', $values);
    }
}
