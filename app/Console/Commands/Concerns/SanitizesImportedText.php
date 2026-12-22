<?php

namespace App\Console\Commands\Concerns;

trait SanitizesImportedText
{
    private const ALLOWED_TAGS = '<p><br><ul><ol><li><strong><em><b><i><span><h2><h3><h4><table><thead><tbody><tr><td><th>';

    private function sanitizeHtml(string $html): string
    {
        return trim(strip_tags($html, self::ALLOWED_TAGS));
    }

    private function decodeText(string $text): string
    {
        return html_entity_decode($text, ENT_QUOTES | ENT_HTML5);
    }
}
