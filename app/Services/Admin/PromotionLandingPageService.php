<?php

namespace App\Services\Admin;

use App\Models\PromotionLandingPage;
use App\Services\Admin\Concerns\NormalizesPromotionLandingExtendedBlocks;
use Illuminate\Support\Facades\Storage;

class PromotionLandingPageService
{
    use NormalizesPromotionLandingExtendedBlocks;

    public function __construct(
        private NotificationSlideHtmlSanitizer $htmlSanitizer
    ) {}

    /**
     * @param  array<string, mixed>  $data  Validated request data
     */
    public function syncFromValidated(PromotionLandingPage $page, array $data): PromotionLandingPage
    {
        $previousBlocks = $page->blocks;
        if (! is_array($previousBlocks)) {
            $previousBlocks = [];
        }
        $oldPathSet = $this->collectImagePathsFromBlocks($previousBlocks);

        $page->slug = $data['slug'];
        $page->title = $data['title'];
        $page->status = $data['status'];
        $page->published_at = $data['published_at'] ?? null;
        $page->meta_title = $this->nullableTrimString($data['meta_title'] ?? null);
        $page->meta_description = $this->nullableTrimString($data['meta_description'] ?? null);
        $page->card_image_url = $this->nullableTrimString($data['card_image_url'] ?? null);
        $page->card_alt_text = $this->nullableTrimString($data['card_alt_text'] ?? null);

        $blocksInput = $data['blocks'] ?? [];
        if (! is_array($blocksInput)) {
            $blocksInput = [];
        }
        $normalized = [];
        foreach (array_values($blocksInput) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $block = $this->normalizeBlock($row);
            if ($block !== null) {
                $normalized[] = $block;
            }
        }

        $newPathSet = $this->collectImagePathsFromBlocks($normalized);
        foreach (array_keys($oldPathSet) as $path) {
            if ($path !== '' && ! isset($newPathSet[$path])) {
                $this->deleteStoredBannerIfLocal($path);
            }
        }

        $page->blocks = $normalized;
        $page->save();

        return $page;
    }

    /**
     * @param  array<int, array<string, mixed>>|null  $blocks
     */
    public function purgeImagesForBlocks(?array $blocks): void
    {
        if (! is_array($blocks)) {
            return;
        }
        foreach (array_keys($this->collectImagePathsFromBlocks($blocks)) as $path) {
            $this->deleteStoredBannerIfLocal($path);
        }
    }

    /**
     * @param  array<string, mixed>  $row  Single block from request
     * @return array<string, mixed>|null
     */
    private function normalizeBlock(array $row): ?array
    {
        $type = isset($row['type']) && is_string($row['type']) ? trim($row['type']) : '';
        $allowed = config('promotion_landing_blocks.types', []);
        if (! in_array($type, $allowed, true)) {
            return null;
        }

        return match ($type) {
            'hero' => $this->normalizeHeroBlock($row),
            'banner' => $this->normalizeBannerBlock($row),
            'page_intro' => $this->normalizePageIntroBlock($row),
            'deal_strip' => $this->normalizeDealStripBlock($row),
            'content_slider' => $this->normalizeContentSliderBlock($row),
            'voucher_strip' => $this->normalizeVoucherStripBlock($row),
            'category_grid' => $this->normalizeCategoryGridBlock($row),
            'split_content' => $this->normalizeSplitContentBlock($row),
            'media_grid' => $this->normalizeMediaGridBlock($row),
            'richtext_cta' => $this->normalizeRichtextCtaBlock($row),
            'comparison_table' => $this->normalizeComparisonTableBlock($row),
            'video' => $this->normalizeVideoBlock($row),
            'store_locations' => $this->normalizeStoreLocationsBlock($row),
            default => null,
        };
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizeHeroBlock(array $row): ?array
    {
        $title = $this->requireNonEmptyString($row['title'] ?? null);
        if ($title === null) {
            return null;
        }

        $out = $this->withCtaVisibility($this->withBlockVisibility([
            'type' => 'hero',
            'title' => $title,
            'subtitle' => $this->nullableTrimString($row['subtitle'] ?? null),
            'cta_label' => $this->nullableTrimString($row['cta_label'] ?? null),
            'cta_url' => $this->nullableTrimString($row['cta_url'] ?? null),
            'image_desktop' => $this->normalizeImagePath($row['image_desktop'] ?? null),
            'image_tablet' => $this->normalizeImagePath($row['image_tablet'] ?? null),
            'image_mobile' => $this->normalizeImagePath($row['image_mobile'] ?? null),
            'alt_text' => $this->nullableTrimString($row['alt_text'] ?? null),
        ], $row), $row);

        return $out;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizeBannerBlock(array $row): ?array
    {
        $image = $this->normalizeImagePath($row['image'] ?? null);
        if ($image === null) {
            return null;
        }

        return $this->withBlockVisibility([
            'type' => 'banner',
            'image' => $image,
            'link_url' => $this->nullableTrimString($row['link_url'] ?? null),
            'alt_text' => $this->nullableTrimString($row['alt_text'] ?? null),
        ], $row);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizeDealStripBlock(array $row): ?array
    {
        $sectionTitle = $this->requireNonEmptyString($row['section_title'] ?? null);
        if ($sectionTitle === null) {
            return null;
        }
        $itemsIn = $row['items'] ?? [];
        if (! is_array($itemsIn)) {
            $itemsIn = [];
        }
        $max = (int) config('promotion_landing_blocks.max_items.deal_strip', 6);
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
                'discount_text' => $this->nullableTrimString($item['discount_text'] ?? null),
                'body' => $this->nullableTrimString($item['body'] ?? null),
                'button_label' => $this->nullableTrimString($item['button_label'] ?? null),
                'button_url' => $this->nullableTrimString($item['button_url'] ?? null),
            ];
        }
        if ($items === []) {
            return null;
        }

        return $this->withBlockVisibility([
            'type' => 'deal_strip',
            'section_title' => $sectionTitle,
            'badge_label' => $this->nullableTrimString($row['badge_label'] ?? null),
            'items' => $items,
        ], $row);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizeCategoryGridBlock(array $row): ?array
    {
        $sectionTitle = $this->requireNonEmptyString($row['section_title'] ?? null);
        if ($sectionTitle === null) {
            return null;
        }
        $theme = $row['theme'] ?? 'light';
        if (! is_string($theme) || ! in_array($theme, ['light', 'lilac', 'dark'], true)) {
            $theme = 'light';
        }
        $itemsIn = $row['items'] ?? [];
        if (! is_array($itemsIn)) {
            $itemsIn = [];
        }
        $max = (int) config('promotion_landing_blocks.max_items.category_grid', 8);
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
        if ($items === []) {
            return null;
        }

        return [
            'type' => 'category_grid',
            'section_title' => $sectionTitle,
            'theme' => $theme,
            'items' => $items,
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizeMediaGridBlock(array $row): ?array
    {
        $sectionTitle = $this->requireNonEmptyString($row['section_title'] ?? null);
        if ($sectionTitle === null) {
            return null;
        }
        $itemsIn = $row['items'] ?? [];
        if (! is_array($itemsIn)) {
            $itemsIn = [];
        }
        $max = (int) config('promotion_landing_blocks.max_items.media_grid', 12);
        $items = [];
        foreach (array_values($itemsIn) as $item) {
            if (count($items) >= $max) {
                break;
            }
            if (! is_array($item)) {
                continue;
            }
            $image = $this->normalizeImagePath($item['image'] ?? null);
            if ($image === null) {
                continue;
            }
            $items[] = [
                'image' => $image,
                'caption' => $this->nullableTrimString($item['caption'] ?? null),
                'link_url' => $this->nullableTrimString($item['link_url'] ?? null),
            ];
        }
        if ($items === []) {
            return null;
        }
        $layout = $row['layout'] ?? 'grid';
        if (! is_string($layout) || ! in_array($layout, ['grid', 'carousel'], true)) {
            $layout = 'grid';
        }

        return $this->withBlockVisibility([
            'type' => 'media_grid',
            'section_title' => $sectionTitle,
            'layout' => $layout,
            'items' => $items,
        ], $row);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizeRichtextCtaBlock(array $row): ?array
    {
        $rawHtml = $row['body_html'] ?? '';
        if (! is_string($rawHtml)) {
            $rawHtml = '';
        }
        $bodyHtml = $this->htmlSanitizer->sanitizePromotionRich($rawHtml);
        if ($bodyHtml === '') {
            return null;
        }

        return $this->withCtaVisibility($this->withBlockVisibility([
            'type' => 'richtext_cta',
            'section_title' => $this->nullableTrimString($row['section_title'] ?? null),
            'body_html' => $bodyHtml,
            'cta_label' => $this->nullableTrimString($row['cta_label'] ?? null),
            'cta_url' => $this->nullableTrimString($row['cta_url'] ?? null),
        ], $row), $row);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>|null
     */
    private function normalizeComparisonTableBlock(array $row): ?array
    {
        $headersIn = $row['column_headers'] ?? [];
        if (! is_array($headersIn)) {
            $headersIn = [];
        }
        $maxCols = (int) config('promotion_landing_blocks.max_items.comparison_table_columns', 8);
        $columnHeaders = [];
        foreach (array_values($headersIn) as $h) {
            if (count($columnHeaders) >= $maxCols) {
                break;
            }
            if (! is_string($h)) {
                continue;
            }
            $t = trim($h);
            if ($t !== '') {
                $columnHeaders[] = $t;
            }
        }
        if ($columnHeaders === []) {
            return null;
        }

        $rowsIn = $row['rows'] ?? [];
        if (! is_array($rowsIn)) {
            $rowsIn = [];
        }
        $maxRows = (int) config('promotion_landing_blocks.max_items.comparison_table_rows', 32);
        $colCount = count($columnHeaders);
        $rows = [];
        foreach (array_values($rowsIn) as $r) {
            if (count($rows) >= $maxRows) {
                break;
            }
            if (! is_array($r)) {
                continue;
            }
            $featureLabel = $this->requireNonEmptyString($r['feature_label'] ?? null);
            if ($featureLabel === null) {
                continue;
            }
            $cellsIn = $r['cells'] ?? [];
            if (! is_array($cellsIn)) {
                $cellsIn = [];
            }
            $cells = [];
            for ($i = 0; $i < $colCount; $i++) {
                $cell = $cellsIn[$i] ?? [];
                if (! is_array($cell)) {
                    $cells[] = ['kind' => 'text', 'text' => null, 'checked' => false];

                    continue;
                }
                $kind = ($cell['kind'] ?? 'text') === 'check' ? 'check' : 'text';
                if ($kind === 'check') {
                    $cells[] = [
                        'kind' => 'check',
                        'checked' => (bool) ($cell['checked'] ?? false),
                    ];
                } else {
                    $text = $cell['text'] ?? null;
                    $text = is_string($text) ? trim($text) : '';
                    $cells[] = [
                        'kind' => 'text',
                        'text' => $text === '' ? null : $text,
                    ];
                }
            }
            $rows[] = [
                'feature_label' => $featureLabel,
                'cells' => $cells,
            ];
        }
        if ($rows === []) {
            return null;
        }

        return $this->withBlockVisibility([
            'type' => 'comparison_table',
            'section_title' => $this->nullableTrimString($row['section_title'] ?? null),
            'column_headers' => $columnHeaders,
            'rows' => $rows,
        ], $row);
    }

    /**
     * @param  array<int, array<string, mixed>>  $blocks
     * @return array<string, true>
     */
    private function collectImagePathsFromBlocks(array $blocks): array
    {
        $set = [];
        foreach ($blocks as $block) {
            if (! is_array($block)) {
                continue;
            }
            $type = $block['type'] ?? '';
            switch ($type) {
                case 'hero':
                    $this->addPath($set, $block['image_desktop'] ?? null);
                    $this->addPath($set, $block['image_tablet'] ?? null);
                    $this->addPath($set, $block['image_mobile'] ?? null);
                    break;
                case 'banner':
                    $this->addPath($set, $block['image'] ?? null);
                    break;
                case 'deal_strip':
                case 'content_slider':
                case 'voucher_strip':
                case 'category_grid':
                case 'split_content':
                case 'media_grid':
                    $this->addPathsFromItems($set, $block['items'] ?? [], ['image']);
                    break;
                case 'video':
                    $this->addPath($set, $block['poster_image'] ?? null);
                    break;
            }
        }

        return $set;
    }

    /**
     * @param  array<string, true>  $set
     */
    private function addPath(array &$set, mixed $path): void
    {
        if (is_string($path) && $path !== '') {
            $set[$path] = true;
        }
    }

    /**
     * @param  array<string, true>  $set
     * @param  array<int, mixed>  $items
     * @param  array<int, string>  $keys
     */
    private function addPathsFromItems(array &$set, array $items, array $keys): void
    {
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            foreach ($keys as $key) {
                $p = $item[$key] ?? null;
                if (is_string($p) && $p !== '') {
                    $set[$p] = true;
                }
            }
        }
    }

    private function normalizeImagePath(mixed $val): ?string
    {
        if (! is_string($val)) {
            return null;
        }
        $t = trim($val);

        return $t === '' ? null : $t;
    }

    private function nullableTrimString(mixed $val): ?string
    {
        if (! is_string($val)) {
            return null;
        }
        $t = trim($val);

        return $t === '' ? null : $t;
    }

    private function requireNonEmptyString(mixed $val): ?string
    {
        if (! is_string($val)) {
            return null;
        }
        $t = trim($val);

        return $t === '' ? null : $t;
    }

    private function deleteStoredBannerIfLocal(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
