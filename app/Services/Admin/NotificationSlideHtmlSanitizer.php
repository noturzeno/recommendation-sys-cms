<?php

namespace App\Services\Admin;

use HTMLPurifier;
use HTMLPurifier_Config;

class NotificationSlideHtmlSanitizer
{
    private ?HTMLPurifier $purifier = null;

    public function sanitize(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        return $this->getPurifier()->purify($html);
    }

    /**
     * @param  array<int, array{html?: string}>  $slides
     * @return array<int, array{html: string}>
     */
    public function sanitizeSlides(array $slides): array
    {
        $out = [];
        foreach ($slides as $slide) {
            if (! is_array($slide)) {
                continue;
            }
            $raw = $slide['html'] ?? '';
            if (! is_string($raw)) {
                continue;
            }
            $clean = $this->sanitize($raw);
            if ($clean !== '') {
                $out[] = ['html' => $clean];
            }
        }

        return $out;
    }

    /**
     * Richer subset for promotion landing body copy (lists, paragraphs).
     */
    public function sanitizePromotionRich(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $config = HTMLPurifier_Config::createDefault();
        $config->set('HTML.Allowed', 'a[href|target|rel|style],b[style],strong[style],i[style],em[style],u[style],br,p[style],span[style],ul[style],ol[style],li[style],h1[style],h2[style],h3[style],h4[style],blockquote[style],table[style],thead[style],tbody[style],tr[style],th[style|colspan|rowspan],td[style|colspan|rowspan]');
        $config->set('Attr.AllowedFrameTargets', ['_blank']);
        $config->set('CSS.AllowedProperties', ['color', 'background-color', 'text-align', 'font-size', 'font-weight', 'font-style', 'text-decoration', 'margin-left', 'padding-left']);
        $config->set('HTML.TargetBlank', true);
        $config->set('AutoFormat.RemoveEmpty', true);
        $purifier = new HTMLPurifier($config);

        return $purifier->purify($html);
    }

    private function getPurifier(): HTMLPurifier
    {
        if ($this->purifier === null) {
            $config = HTMLPurifier_Config::createDefault();
            $config->set('HTML.Allowed', 'a[href|target|rel],b,strong,u,br');
            $config->set('Attr.AllowedFrameTargets', ['_blank']);
            $config->set('HTML.TargetBlank', true);
            $config->set('AutoFormat.RemoveEmpty', true);
            $this->purifier = new HTMLPurifier($config);
        }

        return $this->purifier;
    }
}
