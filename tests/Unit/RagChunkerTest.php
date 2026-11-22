<?php

namespace Tests\Unit;

use App\Services\RagChunker;
use Tests\TestCase;

class RagChunkerTest extends TestCase
{
    public function test_it_splits_source_by_page_and_keeps_page_and_section_metadata(): void
    {
        config([
            'rag.chunk_words' => 50,
            'rag.chunk_overlap_words' => 0,
        ]);
        $source = "=== PAGE 12 ===\n15.2 Activities\n".str_repeat('aktivitas ', 51)
            ."\n\n=== PAGE 15 ===\nFork node menyinkronkan beberapa alur.";

        $chunks = app(RagChunker::class)->chunk($source);

        $this->assertCount(3, $chunks);
        $this->assertSame([12, 12, 15], array_column($chunks, 'page'));
        $this->assertSame('15.2 Activities', $chunks[0]['section']);
        $this->assertSame('15.2 Activities', $chunks[1]['section']);
        $this->assertSame('Fork node menyinkronkan beberapa alur.', $chunks[2]['content']);
    }

    public function test_it_splits_markdown_by_heading_for_section_level_citations(): void
    {
        config([
            'rag.chunk_words' => 50,
            'rag.chunk_overlap_words' => 0,
        ]);
        $source = "# Modul RAG\nPembuka singkat.\n\n## Chunking\nPilih batas chunk dari struktur dokumen.\n\n## Retrieval\nUji chunk yang terambil.";

        $chunks = app(RagChunker::class)->chunk($source);

        $this->assertCount(3, $chunks);
        $this->assertSame(['Modul RAG', 'Chunking', 'Retrieval'], array_column($chunks, 'section'));
        $this->assertStringContainsString('Pilih batas chunk', $chunks[1]['content']);
    }
}
