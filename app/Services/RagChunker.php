<?php

namespace App\Services;

class RagChunker
{
    public function chunk(string $sourceText): array
    {
        $pages = $this->parsePages($sourceText);
        $maxWords = max(50, (int) config('rag.chunk_words', 450));
        $overlap = min(
            max(0, (int) config('rag.chunk_overlap_words', 60)),
            intdiv($maxWords, 4)
        );
        $step = max(1, $maxWords - $overlap);
        $chunks = [];

        foreach ($pages as $page => $text) {
            $section = $this->findSection($text);
            $normalized = preg_replace('/\s+/u', ' ', trim($text));
            if ($normalized === null || $normalized === '') {
                continue;
            }

            $words = preg_split('/\s+/u', $normalized);
            if ($words === false) {
                continue;
            }

            for ($offset = 0, $wordCount = count($words); $offset < $wordCount; $offset += $step) {
                $content = trim(implode(' ', array_slice($words, $offset, $maxWords)));
                if ($content === '') {
                    continue;
                }

                $chunks[] = [
                    'page' => $page,
                    'section' => $section,
                    'content' => $content,
                ];

                if ($offset + $maxWords >= $wordCount) {
                    break;
                }
            }
        }

        return $chunks;
    }

    private function parsePages(string $sourceText): array
    {
        $matches = [];
        if (! preg_match_all('/^=== PAGE (\d+) ===\h*$/m', $sourceText, $matches, PREG_OFFSET_CAPTURE)) {
            if (preg_match('/^#{1,6}\s+/m', $sourceText)) {
                return $this->parseMarkdownSections($sourceText);
            }

            return [1 => $sourceText];
        }

        $pages = [];
        $markers = $matches[0];
        foreach ($markers as $index => $marker) {
            $page = (int) $matches[1][$index][0];
            $contentStart = $marker[1] + strlen($marker[0]);
            $contentEnd = $markers[$index + 1][1] ?? strlen($sourceText);
            $pages[$page] = substr($sourceText, $contentStart, $contentEnd - $contentStart);
        }

        return $pages;
    }

    private function parseMarkdownSections(string $sourceText): array
    {
        $parts = preg_split('/(?=^#{1,6}\s+)/m', $sourceText, -1, PREG_SPLIT_NO_EMPTY);
        $sections = [];

        foreach ($parts ?: [] as $part) {
            $lines = preg_split('/\R/u', trim($part), 2);
            $heading = trim($lines[0] ?? '');
            $body = $lines[1] ?? '';
            $heading = preg_replace('/^#{1,6}\s+/', '', $heading) ?? $heading;
            $sectionText = trim(($lines[0] ?? '')."\n".$body);
            if ($sectionText !== '') {
                $sections[] = $sectionText;
            }
        }

        return $sections === [] ? [1 => $sourceText] : $sections;
    }

    private function findSection(string $pageText): ?string
    {
        foreach (preg_split('/\R/u', $pageText) ?: [] as $line) {
            $line = trim($line);
            if (preg_match('/^#{1,6}\s+(.{2,120})$/u', $line, $match)) {
                return trim($match[1]);
            }
            if (preg_match('/^\d{1,2}(?:\.\d+)+\s+.{2,100}$/u', $line)) {
                return $line;
            }
        }

        return null;
    }
}
