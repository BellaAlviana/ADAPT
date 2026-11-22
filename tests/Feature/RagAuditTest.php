<?php

namespace Tests\Feature;

use App\Models\DiagramGeneration;
use App\Models\RagChunk;
use App\Models\RagDocument;
use App\Services\AiService;
use App\Services\RagIndexer;
use App\Services\RagRetriever;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RagAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_retrieval_returns_the_best_matching_chunk_with_its_source_page(): void
    {
        config([
            'services.gemini.key' => 'test-key',
            'rag.minimum_score' => 0.4,
            'rag.top_k' => 2,
        ]);
        $document = $this->createDocument();
        $relevant = RagChunk::create([
            'rag_document_id' => $document->id,
            'chunk_index' => 0,
            'page' => 415,
            'section' => '15.2 Activities',
            'content' => 'Activity terdiri dari node dan edge.',
            'embedding' => [1, 0],
        ]);
        RagChunk::create([
            'rag_document_id' => $document->id,
            'chunk_index' => 1,
            'page' => 416,
            'content' => 'Teks yang tidak relevan.',
            'embedding' => [0, 1],
        ]);

        Http::fake([
            '*:embedContent*' => Http::response(['embedding' => ['values' => [1, 0]]]),
        ]);

        $matches = app(RagRetriever::class)->retrieve('Bagaimana struktur Activity?');

        $this->assertCount(1, $matches);
        $this->assertSame($relevant->id, $matches[0]['id']);
        $this->assertSame('Modul UML, bagian 15.2 Activities, hlm. 415', $matches[0]['citation']);
    }

    public function test_audit_uses_retrieved_sources_and_builds_citations_on_the_server(): void
    {
        config([
            'services.gemini.key' => 'test-key',
            'rag.minimum_score' => 0.4,
        ]);
        $document = $this->createDocument();
        $chunk = RagChunk::create([
            'rag_document_id' => $document->id,
            'chunk_index' => 0,
            'page' => 415,
            'section' => '15.2 Activities',
            'content' => 'Activity terdiri dari node dan edge.',
            'embedding' => [1, 0],
        ]);

        $visionResult = [
            'status' => 'success',
            'message' => 'Audit selesai.',
            'findings' => [[
                'category' => 'uml_notation',
                'location' => 'Decision node',
                'evidence' => 'Bukti dari sumber terambil.',
                'source_chunk_ids' => [$chunk->id],
                'rule_citation' => 'Sitasi palsu dari model',
                'recommendation' => 'Periksa kembali.',
            ]],
            'revised_data' => ['partitions' => [], 'nodes' => [], 'edges' => []],
        ];

        Http::fake(function (Request $request) use ($visionResult) {
            if (str_contains($request->url(), ':embedContent')) {
                return Http::response(['embedding' => ['values' => [1, 0]]]);
            }

            if (str_contains($request->url(), ':generateContent')) {
                return Http::response([
                    'candidates' => [[
                        'content' => [
                            'parts' => [['text' => json_encode($visionResult)]],
                        ],
                    ]],
                ]);
            }

            return Http::response([], 404);
        });

        $imagePath = $this->createPng();
        try {
            $result = app(AiService::class)->auditDiagram(
                $imagePath,
                'Sistem memeriksa status pembayaran sebelum meneruskan pesanan.'
            );
        } finally {
            unlink($imagePath);
        }

        $this->assertSame('success', $result['status']);
        $this->assertSame(
            'Modul UML, bagian 15.2 Activities, hlm. 415',
            $result['findings'][0]['rule_citation']
        );
        $this->assertArrayNotHasKey('source_chunk_ids', $result['findings'][0]);
        Http::assertSent(fn (Request $request) => str_contains($request->url(), ':generateContent')
            && str_contains($request->body(), (string) $chunk->id)
            && str_contains($request->body(), 'Activity terdiri dari node dan edge.'));
    }

    public function test_audit_requires_a_verifiable_source_chunk_id_for_each_finding(): void
    {
        config([
            'services.gemini.key' => 'test-key',
            'rag.minimum_score' => 0.4,
        ]);
        $document = $this->createDocument();
        RagChunk::create([
            'rag_document_id' => $document->id,
            'chunk_index' => 0,
            'page' => 415,
            'content' => 'Activity terdiri dari node dan edge.',
            'embedding' => [1, 0],
        ]);

        Http::fake(function (Request $request) {
            if (str_contains($request->url(), ':embedContent')) {
                return Http::response(['embedding' => ['values' => [1, 0]]]);
            }

            return Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [['text' => json_encode([
                            'status' => 'success',
                            'findings' => [[
                                'source_chunk_ids' => [999999],
                                'category' => 'uml_notation',
                            ]],
                        ])]],
                    ],
                ]],
            ]);
        });

        $imagePath = $this->createPng();
        try {
            $result = app(AiService::class)->auditDiagram(
                $imagePath,
                'Sistem memeriksa status pembayaran sebelum meneruskan pesanan.'
            );
        } finally {
            unlink($imagePath);
        }

        $this->assertSame('needs_clarification', $result['status']);
        $this->assertSame([], $result['findings']);
    }

    public function test_indexer_stores_embeddings_and_skips_an_unchanged_source(): void
    {
        config([
            'services.gemini.key' => 'test-key',
            'rag.chunk_words' => 50,
            'rag.chunk_overlap_words' => 0,
        ]);
        Http::fake(function (Request $request) {
            $count = count($request->data()['requests'] ?? []);

            return Http::response([
                'embeddings' => array_fill(0, $count, ['values' => [1, 0]]),
            ]);
        });

        $path = tempnam(sys_get_temp_dir(), 'adapt-rag-source-');
        if ($path === false) {
            $this->fail('Tidak dapat membuat berkas sumber sementara untuk pengujian.');
        }

        try {
            file_put_contents(
                $path,
                "=== PAGE 9 ===\n15.2 Activities\n".str_repeat('Activity node controls flow. ', 13)
            );
            $indexer = app(RagIndexer::class);
            $firstRun = $indexer->indexFile($path, 'Test UML', 'test-uml', 'course_material');
            $secondRun = $indexer->indexFile($path, 'Test UML', 'test-uml', 'course_material');

            $this->assertSame(['indexed' => true, 'chunks' => 2], $firstRun);
            $this->assertSame(['indexed' => false, 'chunks' => 2], $secondRun);
            $this->assertDatabaseCount('rag_chunks', 2);
            Http::assertSentCount(1);
        } finally {
            unlink($path);
        }
    }

    public function test_audit_requests_clarification_when_no_documents_are_indexed(): void
    {
        config(['services.gemini.key' => 'test-key']);
        Http::fake();
        $imagePath = $this->createPng();

        try {
            $result = app(AiService::class)->auditDiagram(
                $imagePath,
                'Sistem memeriksa status pembayaran sebelum meneruskan pesanan.'
            );
        } finally {
            unlink($imagePath);
        }

        $this->assertSame('needs_clarification', $result['status']);
        Http::assertNothingSent();
    }

    public function test_audit_keeps_the_deterministic_fallback_when_gemini_is_not_configured(): void
    {
        config(['services.gemini.key' => null]);
        $imagePath = $this->createPng();

        try {
            $result = app(AiService::class)->auditDiagram(
                $imagePath,
                'Sistem memeriksa status pembayaran sebelum meneruskan pesanan.'
            );
        } finally {
            unlink($imagePath);
        }

        $this->assertSame('success', $result['status']);
        $this->assertNotEmpty($result['findings']);
    }

    public function test_audit_requests_clarification_when_embedding_service_fails(): void
    {
        config([
            'services.gemini.key' => 'test-key',
            'rag.minimum_score' => 0.4,
        ]);
        $document = $this->createDocument();
        RagChunk::create([
            'rag_document_id' => $document->id,
            'chunk_index' => 0,
            'page' => 415,
            'content' => 'Activity terdiri dari node dan edge.',
            'embedding' => [1, 0],
        ]);
        Http::fake([
            '*:embedContent*' => Http::response(['error' => ['message' => 'unavailable']], 503),
        ]);
        $imagePath = $this->createPng();

        try {
            $result = app(AiService::class)->auditDiagram(
                $imagePath,
                'Sistem memeriksa status pembayaran sebelum meneruskan pesanan.'
            );
        } finally {
            unlink($imagePath);
        }

        $this->assertSame('needs_clarification', $result['status']);
        $this->assertSame([], $result['findings']);
        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), ':generateContent'));
    }

    public function test_generator_uses_the_shared_rag_context_to_distinguish_control_nodes(): void
    {
        config([
            'services.gemini.key' => 'test-key',
            'rag.minimum_score' => 0.4,
        ]);
        $document = $this->createDocument();
        $document->update(['source_type' => 'course_module_markdown']);
        RagChunk::create([
            'rag_document_id' => $document->id,
            'chunk_index' => 0,
            'page' => 1,
            'section' => 'Control node rules',
            'content' => 'Decision memilih satu cabang dengan guard. Merge menyatukan cabang alternatif tanpa menunggu semua alur. Fork memulai semua alur paralel. Join menunggu semua alur paralel masuk sebelum melanjutkan.',
            'embedding' => [1, 0],
        ]);

        $diagram = [
            'partitions' => ['Pelanggan', 'Sistem'],
            'nodes' => [
                ['id' => 'start', 'type' => 'initial', 'label' => 'Mulai', 'partition' => 'Pelanggan'],
                ['id' => 'choose', 'type' => 'activity', 'label' => 'Memilih Menu', 'partition' => 'Pelanggan'],
                ['id' => 'decision', 'type' => 'decision', 'label' => '', 'partition' => 'Sistem'],
                ['id' => 'accepted', 'type' => 'activity', 'label' => 'Memproses Pembayaran', 'partition' => 'Sistem'],
                ['id' => 'rejected', 'type' => 'activity', 'label' => 'Membatalkan Pesanan', 'partition' => 'Sistem'],
                ['id' => 'merge', 'type' => 'merge', 'label' => '', 'partition' => 'Sistem'],
                ['id' => 'fork', 'type' => 'fork', 'label' => '', 'partition' => 'Sistem'],
                ['id' => 'parallel_a', 'type' => 'activity', 'label' => 'Mengirim Notifikasi', 'partition' => 'Sistem'],
                ['id' => 'parallel_b', 'type' => 'activity', 'label' => 'Memperbarui Pesanan', 'partition' => 'Sistem'],
                ['id' => 'join', 'type' => 'join', 'label' => '', 'partition' => 'Sistem'],
                ['id' => 'end', 'type' => 'final', 'label' => 'Selesai', 'partition' => 'Sistem'],
            ],
            'edges' => [
                ['source' => 'start', 'target' => 'choose', 'guard' => ''],
                ['source' => 'choose', 'target' => 'decision', 'guard' => ''],
                ['source' => 'decision', 'target' => 'accepted', 'guard' => 'berhasil'],
                ['source' => 'decision', 'target' => 'rejected', 'guard' => 'gagal'],
                ['source' => 'accepted', 'target' => 'merge', 'guard' => ''],
                ['source' => 'rejected', 'target' => 'merge', 'guard' => ''],
                ['source' => 'merge', 'target' => 'fork', 'guard' => ''],
                ['source' => 'fork', 'target' => 'parallel_a', 'guard' => ''],
                ['source' => 'fork', 'target' => 'parallel_b', 'guard' => ''],
                ['source' => 'parallel_a', 'target' => 'join', 'guard' => ''],
                ['source' => 'parallel_b', 'target' => 'join', 'guard' => ''],
                ['source' => 'join', 'target' => 'end', 'guard' => ''],
            ],
        ];

        Http::fake(function (Request $request) use ($diagram) {
            if (str_contains($request->url(), ':embedContent')) {
                return Http::response(['embedding' => ['values' => [1, 0]]]);
            }

            if (str_contains($request->url(), ':generateContent')) {
                return Http::response([
                    'candidates' => [[
                        'content' => [
                            'parts' => [['text' => json_encode($diagram)]],
                        ],
                    ]],
                ]);
            }

            return Http::response([], 404);
        });

        $response = $this->post('/generator', [
            'narrative' => 'Pelanggan memilih menu. Jika pembayaran berhasil, sistem memprosesnya. Jika gagal, sistem membatalkan pesanan. Sistem mengirim notifikasi dan memperbarui pesanan secara bersamaan.',
        ]);
        $response->assertOk()
            ->assertSee('Rujukan yang digunakan')
            ->assertSee('Modul UML, bagian Control node rules');

        $generation = DiagramGeneration::latest('id')->first();
        $this->assertNotNull($generation);
        $this->assertContains('decision', array_column($generation->diagram_data['nodes'], 'type'));
        $this->assertContains('merge', array_column($generation->diagram_data['nodes'], 'type'));
        $this->assertContains('fork', array_column($generation->diagram_data['nodes'], 'type'));
        $this->assertContains('join', array_column($generation->diagram_data['nodes'], 'type'));
        $this->assertSame(
            'Modul UML, bagian Control node rules',
            $generation->validation_notes['rag_references'][0]['citation']
        );
        Http::assertSent(fn (Request $request) => str_contains($request->url(), ':generateContent'));
        $generationRequest = Http::recorded(
            fn (Request $request) => str_contains($request->url(), ':generateContent')
        )->first()[0];
        $prompt = $generationRequest->data()['contents'][0]['parts'][0]['text'];
        $this->assertStringContainsString('Decision memilih satu cabang dengan guard.', $prompt);
        $this->assertStringContainsString('jangan menyimpulkan paralel dari kata "dan" saja.', strtolower($prompt));
        $this->assertStringContainsString('Merge menyatukan cabang alternatif', $prompt);
        $this->assertStringContainsString('FORK NODE', $prompt);
        $this->assertStringContainsString('JOIN NODE', $prompt);
    }

    public function test_index_directory_indexes_all_markdown_files_recursively(): void
    {
        config(['services.gemini.key' => 'test-key']);
        Http::fake(function (Request $request) {
            $count = count($request->data()['requests'] ?? []);

            return Http::response([
                'embeddings' => array_fill(0, $count, ['values' => [1, 0]]),
            ]);
        });

        $directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'adapt-rag-'.uniqid('', true);
        mkdir($directory.DIRECTORY_SEPARATOR.'lampiran', 0777, true);

        try {
            file_put_contents($directory.DIRECTORY_SEPARATOR.'modul.md', "# Modul\nMateri RAG.");
            file_put_contents($directory.DIRECTORY_SEPARATOR.'lampiran'.DIRECTORY_SEPARATOR.'rubrik.md', "# Rubrik\nNilai berbasis bukti.");

            $exitCode = Artisan::call('rag:index-directory', [
                'path' => $directory,
                '--extensions' => 'md',
            ]);

            $this->assertSame(0, $exitCode);
            $this->assertDatabaseCount('rag_documents', 2);
            $this->assertDatabaseHas('rag_documents', ['title' => 'modul']);
            $this->assertDatabaseHas('rag_documents', ['title' => 'lampiran > rubrik']);
        } finally {
            unlink($directory.DIRECTORY_SEPARATOR.'modul.md');
            unlink($directory.DIRECTORY_SEPARATOR.'lampiran'.DIRECTORY_SEPARATOR.'rubrik.md');
            rmdir($directory.DIRECTORY_SEPARATOR.'lampiran');
            rmdir($directory);
        }
    }

    private function createDocument(): RagDocument
    {
        return RagDocument::create([
            'source_key' => 'test-uml',
            'title' => 'Modul UML',
            'source_type' => 'course_material',
            'content_hash' => str_repeat('a', 64),
        ]);
    }

    private function createPng(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'adapt-rag-');
        if ($path === false) {
            $this->fail('Tidak dapat membuat berkas gambar sementara untuk pengujian.');
        }

        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/r+QAAAAASUVORK5CYII=',
            true
        );
        if ($png === false || file_put_contents($path, $png) === false) {
            $this->fail('Tidak dapat menulis gambar sementara untuk pengujian.');
        }

        return $path;
    }
}
