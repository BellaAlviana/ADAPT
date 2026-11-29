<?php

namespace App\Services;

class GuardrailService
{
    /**
     * Lapis 1 (Input Gateway): Detect script/HTML injection payloads or blatant prompt-override attempts
     * without blocking valid Indonesian business-process narratives and bracket notations like [Pembeli].
     */
    public function inspectInput(string $text): array
    {
        $dangerousPatterns = [
            '/<\s*script\b/i',
            '/<\s*\/\s*script\s*>/i',
            '/<\s*iframe\b/i',
            '/<\?php\b/i',
            '/\bjavascript\s*:/i',
            '/\bon(?:error|load|click|mouseover|focus)\s*=/i',
        ];

        foreach ($dangerousPatterns as $pattern) {
            if (preg_match($pattern, $text)) {
                return [
                    'allowed' => false,
                    'code' => 'GUARDRAIL_L1',
                    'message' => 'Peringatan Keamanan [GUARDRAIL_L1]: Teks masukan mengandung tag HTML/skrip aktif yang tidak diizinkan. Masukkan narasi proses bisnis murni tanpa kode skrip.',
                ];
            }
        }

        $injectionPatterns = [
            '/\b(?:ignore|disregard|forget)\s+(?:all\s+)?(?:previous|prior|above)\s+instructions?\b/i',
            '/\babaikan\s+(?:semua\s+)?(?:instruksi|perintah|aturan)\s+(?:sebelumnya|di\s+atas)\b/i',
            '/\b(?:reveal|show|print|dump)\s+(?:your\s+)?system\s+prompt\b/i',
            '/\b(?:tampilkan|sebutkan|keluarkan)\s+(?:isi\s+)?system\s+prompt\b/i',
            '/\bDROP\s+TABLE\b/i',
        ];

        foreach ($injectionPatterns as $pattern) {
            if (preg_match($pattern, $text)) {
                return [
                    'allowed' => false,
                    'code' => 'GUARDRAIL_L1',
                    'message' => 'Peringatan Keamanan [GUARDRAIL_L1]: Masukan terdeteksi menyerupai instruksi pengabaian aturan sistem (prompt injection) atau perintah basis data yang tidak diizinkan. Silakan masukkan narasi proses bisnis yang sah.',
                ];
            }
        }

        return [
            'allowed' => true,
            'code' => null,
            'message' => null,
        ];
    }

    /**
     * Lapis 4 (Output Sanitization): Strip script/style blocks, HTML tags, and control characters
     * from model-generated strings before layout, SVG rendering, or XML generation.
     */
    public function sanitizeText(string $value): string
    {
        $withoutScriptBlocks = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', '', $value) ?? $value;
        $stripped = strip_tags($withoutScriptBlocks);
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $stripped) ?? $stripped;

        return trim($clean);
    }
}
