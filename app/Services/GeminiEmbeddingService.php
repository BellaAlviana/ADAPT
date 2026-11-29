<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiEmbeddingService
{
    public function embedDocuments(array $texts): array
    {
        $embeddings = [];
        $batchSize = max(1, min(100, (int) config('rag.embed_batch_size', 15)));
        $batchDelay = max(0, (int) config('rag.embed_batch_delay_seconds', 4));
        $batches = array_chunk($texts, $batchSize);

        foreach ($batches as $batchIndex => $batch) {
            if ($batchIndex > 0 && $batchDelay > 0 && ! app()->environment('testing')) {
                sleep($batchDelay);
            }

            $requests = array_map(fn (string $text) => [
                'model' => 'models/'.$this->model(),
                'content' => ['parts' => [['text' => $text]]],
                'taskType' => 'RETRIEVAL_DOCUMENT',
            ], $batch);

            $response = $this->postWithRateLimitRetry('batchEmbedContents', [
                'requests' => $requests,
            ]);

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

    private function postWithRateLimitRetry(string $method, array $payload): \Illuminate\Http\Client\Response
    {
        $maxRetries = 4;

        for ($attempt = 0; $attempt <= $maxRetries; $attempt++) {
            $response = Http::timeout(60)->post($this->endpoint($method), $payload);

            if ($response->status() !== 429 || $attempt === $maxRetries) {
                return $response->throw();
            }

            if (! app()->environment('testing')) {
                $waitSeconds = $this->extractRetryDelaySeconds($response, ($attempt + 1) * 15);
                sleep($waitSeconds);
            }
        }

        throw new RuntimeException('Gagal menghubungi layanan embedding Gemini.');
    }

    private function extractRetryDelaySeconds(\Illuminate\Http\Client\Response $response, int $fallback): int
    {
        $retryAfter = $response->header('Retry-After');
        if (is_numeric($retryAfter) && (int) $retryAfter > 0) {
            return min(65, (int) $retryAfter + 1);
        }

        $body = $response->body();
        if (preg_match('/"retryDelay"\s*:\s*"(\d+)s"/i', $body, $match)) {
            return min(65, max(5, (int) $match[1] + 2));
        }
        if (preg_match('/retry in\s+([\d.]+)s/i', $body, $match)) {
            return min(65, max(5, (int) ceil((float) $match[1]) + 2));
        }

        return min(65, $fallback);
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
            urlencode(trim($apiKey))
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
