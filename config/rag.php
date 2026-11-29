<?php

return [
    'embedding_model' => env('GEMINI_EMBEDDING_MODEL', 'gemini-embedding-001'),
    'chunk_words' => (int) env('RAG_CHUNK_WORDS', 450),
    'chunk_overlap_words' => (int) env('RAG_CHUNK_OVERLAP_WORDS', 60),
    'top_k' => (int) env('RAG_TOP_K', 5),
    'minimum_score' => (float) env('RAG_MINIMUM_SCORE', 0.42),
    'embed_batch_size' => (int) env('RAG_EMBED_BATCH_SIZE', 15),
    'embed_batch_delay_seconds' => (int) env('RAG_EMBED_BATCH_DELAY_SECONDS', 4),
];
