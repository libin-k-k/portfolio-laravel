<?php

namespace App\Helpers\Public;

class ReadingTimeHelper
{
    /**
     * @param  list<array<string, mixed>>  $blocks
     */
    public function minutes(array $blocks): int
    {
        $words = 0;

        foreach ($blocks as $block) {
            $words += $this->countWords($this->plainText($block));
        }

        return max(1, (int) ceil($words / 200));
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function plainText(array $block): string
    {
        $chunks = [];

        if (isset($block['text']) && is_string($block['text'])) {
            $chunks[] = $block['text'];
        }

        if (isset($block['parts']) && is_array($block['parts'])) {
            foreach ($block['parts'] as $part) {
                if (is_array($part) && isset($part['text']) && is_string($part['text'])) {
                    $chunks[] = $part['text'];
                }
            }
        }

        if (isset($block['items']) && is_array($block['items'])) {
            foreach ($block['items'] as $item) {
                if (is_string($item)) {
                    $chunks[] = $item;
                }
            }
        }

        return implode(' ', $chunks);
    }

    private function countWords(string $text): int
    {
        $normalized = trim(preg_replace('/\s+/u', ' ', $text) ?? '');

        if ($normalized === '') {
            return 0;
        }

        return count(preg_split('/\s+/u', $normalized) ?: []);
    }
}
