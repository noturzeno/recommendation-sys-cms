<?php

namespace Tests\Unit;

use App\Services\Admin\NotificationSlideHtmlSanitizer;
use PHPUnit\Framework\TestCase;

class NotificationSlideHtmlSanitizerTest extends TestCase
{
    public function test_strips_script_and_disallowed_tags(): void
    {
        $s = new NotificationSlideHtmlSanitizer;
        $out = $s->sanitize('<script>alert(1)</script><strong>OK</strong> <a href="https://example.com" target="_blank" rel="noopener noreferrer">Link</a>');

        $this->assertStringNotContainsString('<script>', $out);
        $this->assertStringContainsString('<strong>OK</strong>', $out);
        $this->assertStringContainsString('href="https://example.com"', $out);
    }

    public function test_sanitize_slides_drops_empty(): void
    {
        $s = new NotificationSlideHtmlSanitizer;
        $out = $s->sanitizeSlides([
            ['html' => '   '],
            ['html' => '<u>Hi</u>'],
        ]);

        $this->assertCount(1, $out);
        $this->assertStringContainsString('<u>Hi</u>', $out[0]['html']);
    }
}
