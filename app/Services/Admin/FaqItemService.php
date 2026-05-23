<?php

namespace App\Services\Admin;

use App\Services\Admin\NotificationSlideHtmlSanitizer;

class FaqItemService
{
    public function __construct(
        protected NotificationSlideHtmlSanitizer $htmlSanitizer
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function normalizePayload(array $payload): array
    {
        $images = $this->normalizeImageArray(
            $payload['images']
                ?? $payload['expanded_images']
                ?? $payload['preview_images']
                ?? []
        );

        $payload['preview_images'] = $images;
        $payload['expanded_images'] = $images;
        $payload['question'] = trim((string) ($payload['question'] ?? ''));
        $payload['answer_html'] = $this->htmlSanitizer->sanitizePromotionRich($payload['answer_html'] ?? '');
        $payload['cta_label'] = $this->nullableTrim($payload['cta_label'] ?? null);
        $payload['cta_url'] = $this->nullableTrim($payload['cta_url'] ?? null);
        $payload['sort_order'] = isset($payload['sort_order']) ? max(0, (int) $payload['sort_order']) : 0;
        $payload['is_active'] = (bool) ($payload['is_active'] ?? false);
        $payload['faq_category_id'] = (int) ($payload['faq_category_id'] ?? 0);
        unset($payload['images']);

        return $payload;
    }

    /**
     * @return array<int, string>
     */
    private function normalizeImageArray(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $images = array_values(array_filter(array_map(function ($item): string {
            return is_string($item) ? trim($item) : '';
        }, $value), static function (string $item): bool {
            return $item !== '';
        }));

        return array_slice(array_values(array_unique($images)), 0, 8);
    }

    private function nullableTrim(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }
        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
