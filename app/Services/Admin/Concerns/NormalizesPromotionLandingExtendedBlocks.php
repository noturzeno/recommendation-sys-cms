<?php

namespace App\Services\Admin\Concerns;

trait NormalizesPromotionLandingExtendedBlocks
{
    private function parsePromotionBool(mixed $val, bool $default = true): bool
    {
        if ($val === null) {
            return $default;
        }
        if (is_bool($val)) {
            return $val;
        }
        if (is_numeric($val)) {
            return (int) $val === 1;
        }
        if (is_string($val)) {
            return filter_var($val, FILTER_VALIDATE_BOOLEAN);
        }

        return (bool) $val;
    }

    /**
     * @param  array<string, mixed>  $block
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private function withBlockVisibility(array $block, array $row): array
    {
        $block['visible'] = $this->parsePromotionBool($row['visible'] ?? true, true);

        return $block;
    }

    /**
     * @param  array<string, mixed>  $block
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private function withCtaVisibility(array $block, array $row): array
    {
        $block['show_cta'] = $this->parsePromotionBool($row['show_cta'] ?? true, true);

        return $block;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizePageIntroBlock(array $row): ?array
    {
        $headline = $this->requireNonEmptyString($row['headline'] ?? null);
        if ($headline === null) {
            return null;
        }
        $rawHtml = $row['intro_html'] ?? '';
        if (! is_string($rawHtml)) {
            $rawHtml = '';
        }
        $introHtml = $this->htmlSanitizer->sanitizePromotionRich($rawHtml);
        if ($introHtml === '') {
            return null;
        }

        $block = [
            'type' => 'page_intro',
            'headline' => $headline,
            'intro_html' => $introHtml,
            'cta_label' => $this->nullableTrimString($row['cta_label'] ?? null),
            'cta_url' => $this->nullableTrimString($row['cta_url'] ?? null),
            'show_share' => $this->parsePromotionBool($row['show_share'] ?? true, true),
        ];

        return $this->withCtaVisibility($this->withBlockVisibility($block, $row), $row);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizeContentSliderBlock(array $row): ?array
    {
        $sectionTitle = $this->requireNonEmptyString($row['section_title'] ?? null);
        if ($sectionTitle === null) {
            return null;
        }
        $items = $this->normalizeSliderLikeItems($row, 'content_slider');
        if ($items === null) {
            return null;
        }

        return $this->withBlockVisibility([
            'type' => 'content_slider',
            'section_title' => $sectionTitle,
            'items' => $items,
        ], $row);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizeVoucherStripBlock(array $row): ?array
    {
        $sectionTitle = $this->requireNonEmptyString($row['section_title'] ?? null);
        if ($sectionTitle === null) {
            return null;
        }
        $layout = $row['layout'] ?? 'expand';
        if (! is_string($layout) || ! in_array($layout, ['expand', 'tabs'], true)) {
            $layout = 'expand';
        }
        $itemsIn = $row['items'] ?? [];
        if (! is_array($itemsIn)) {
            $itemsIn = [];
        }
        $max = (int) config('promotion_landing_blocks.max_items.voucher_strip', 48);
        $items = [];
        foreach (array_values($itemsIn) as $item) {
            if (count($items) >= $max) {
                break;
            }
            if (! is_array($item)) {
                continue;
            }
            $image = $this->normalizeImagePath($item['image'] ?? null);
            $title = $this->requireNonEmptyString($item['title'] ?? null);
            if ($image === null || $title === null) {
                continue;
            }
            $items[] = [
                'image' => $image,
                'tab_label' => $this->nullableTrimString($item['tab_label'] ?? null),
                'title' => $title,
                'subtitle' => $this->nullableTrimString($item['subtitle'] ?? null),
                'detail_url' => $this->nullableTrimString($item['detail_url'] ?? null),
                'button_label' => $this->nullableTrimString($item['button_label'] ?? null) ?? '領取',
            ];
        }
        if ($items === []) {
            return null;
        }
        $collapsedRows = (int) ($row['collapsed_rows'] ?? 1);
        if ($collapsedRows < 1) {
            $collapsedRows = 1;
        }
        if ($collapsedRows > 5) {
            $collapsedRows = 5;
        }

        return $this->withBlockVisibility([
            'type' => 'voucher_strip',
            'section_title' => $sectionTitle,
            'layout' => $layout,
            'collapsed_rows' => $collapsedRows,
            'expand_more_label' => $this->nullableTrimString($row['expand_more_label'] ?? null) ?? '查看更多',
            'expand_less_label' => $this->nullableTrimString($row['expand_less_label'] ?? null) ?? '隱藏部分',
            'items' => $items,
        ], $row);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizeSplitContentBlock(array $row): ?array
    {
        $itemsIn = $row['items'] ?? [];
        if (! is_array($itemsIn)) {
            $itemsIn = [];
        }
        $max = (int) config('promotion_landing_blocks.max_items.split_content', 12);
        $items = [];
        foreach (array_values($itemsIn) as $item) {
            if (count($items) >= $max) {
                break;
            }
            if (! is_array($item)) {
                continue;
            }
            $image = $this->normalizeImagePath($item['image'] ?? null);
            $title = $this->requireNonEmptyString($item['title'] ?? null);
            if ($image === null || $title === null) {
                continue;
            }
            $pos = $item['image_position'] ?? 'right';
            if (! is_string($pos) || ! in_array($pos, ['left', 'right'], true)) {
                $pos = 'right';
            }
            $items[] = [
                'image' => $image,
                'title' => $title,
                'body' => $this->nullableTrimString($item['body'] ?? null),
                'image_position' => $pos,
                'cta_label' => $this->nullableTrimString($item['cta_label'] ?? null),
                'cta_url' => $this->nullableTrimString($item['cta_url'] ?? null),
            ];
        }
        if ($items === []) {
            return null;
        }

        return $this->withBlockVisibility([
            'type' => 'split_content',
            'section_title' => $this->nullableTrimString($row['section_title'] ?? null),
            'items' => $items,
        ], $row);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizeVideoBlock(array $row): ?array
    {
        $sectionTitle = $this->requireNonEmptyString($row['section_title'] ?? null);
        $videoUrl = $this->requireNonEmptyString($row['video_url'] ?? null);
        if ($sectionTitle === null || $videoUrl === null) {
            return null;
        }

        return $this->withBlockVisibility([
            'type' => 'video',
            'section_title' => $sectionTitle,
            'video_url' => $videoUrl,
            'poster_image' => $this->normalizeImagePath($row['poster_image'] ?? null),
        ], $row);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizeStoreLocationsBlock(array $row): ?array
    {
        return $this->withBlockVisibility([
            'type' => 'store_locations',
            'section_title' => $this->nullableTrimString($row['section_title'] ?? null) ?? '分店網絡',
        ], $row);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<int, array<string, mixed>>|null
     */
    private function normalizeSliderLikeItems(array $row, string $configKey): ?array
    {
        $itemsIn = $row['items'] ?? [];
        if (! is_array($itemsIn)) {
            $itemsIn = [];
        }
        $max = (int) config("promotion_landing_blocks.max_items.{$configKey}", 24);
        $items = [];
        foreach (array_values($itemsIn) as $item) {
            if (count($items) >= $max) {
                break;
            }
            if (! is_array($item)) {
                continue;
            }
            $image = $this->normalizeImagePath($item['image'] ?? null);
            $title = $this->requireNonEmptyString($item['title'] ?? null);
            if ($image === null || $title === null) {
                continue;
            }
            $items[] = [
                'image' => $image,
                'title' => $title,
                'body' => $this->nullableTrimString($item['body'] ?? null),
                'link_url' => $this->nullableTrimString($item['link_url'] ?? null),
            ];
        }

        return $items === [] ? null : $items;
    }
}
