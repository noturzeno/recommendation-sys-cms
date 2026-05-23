<?php

namespace App\Http\Requests\Admin\Concerns;

use Illuminate\Validation\Validator;

trait ValidatesPromotionLandingPageBlocks
{
    use ValidatesPromotionLandingExtendedBlocks;

    protected function validatePromotionBlocksAfter(Validator $validator): void
    {
        $blocks = $this->input('blocks', []);
        if (! is_array($blocks)) {
            return;
        }
        foreach (array_values($blocks) as $index => $block) {
            if (! is_array($block)) {
                $validator->errors()->add('blocks', 'Each block must be an object.');

                return;
            }
            $prefix = "blocks.{$index}";
            $this->validateBlockPayload($validator, $prefix, $block);
        }
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateBlockPayload(Validator $validator, string $prefix, array $block): void
    {
        $type = $block['type'] ?? '';
        if (! is_string($type)) {
            $validator->errors()->add($prefix.'.type', 'Invalid block type.');

            return;
        }

        match ($type) {
            'hero' => $this->validateHero($validator, $prefix, $block),
            'banner' => $this->validateBanner($validator, $prefix, $block),
            'page_intro' => $this->validatePageIntro($validator, $prefix, $block),
            'deal_strip' => $this->validateDealStrip($validator, $prefix, $block),
            'content_slider' => $this->validateContentSlider($validator, $prefix, $block),
            'voucher_strip' => $this->validateVoucherStrip($validator, $prefix, $block),
            'category_grid' => $this->validateCategoryGrid($validator, $prefix, $block),
            'split_content' => $this->validateSplitContent($validator, $prefix, $block),
            'media_grid' => $this->validateMediaGrid($validator, $prefix, $block),
            'richtext_cta' => $this->validateRichtextCta($validator, $prefix, $block),
            'comparison_table' => $this->validateComparisonTable($validator, $prefix, $block),
            'video' => $this->validateVideo($validator, $prefix, $block),
            'store_locations' => $this->validateStoreLocations($validator, $prefix, $block),
            default => null,
        };
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateHero(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
        $this->validateShowCta($validator, $prefix, $block);
        if (! isset($block['title']) || ! is_string($block['title']) || trim($block['title']) === '') {
            $validator->errors()->add("{$prefix}.title", 'Hero title is required.');
        }
        foreach (['image_desktop', 'image_tablet', 'image_mobile', 'cta_url', 'subtitle', 'cta_label', 'alt_text'] as $k) {
            if (array_key_exists($k, $block) && $block[$k] !== null && $block[$k] !== '' && ! is_string($block[$k])) {
                $validator->errors()->add("{$prefix}.{$k}", 'Must be a string.');
            }
        }
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateBanner(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
        if (! isset($block['image']) || ! is_string($block['image']) || trim($block['image']) === '') {
            $validator->errors()->add("{$prefix}.image", 'Banner image is required.');
        }
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateDealStrip(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
        if (! isset($block['section_title']) || ! is_string($block['section_title']) || trim($block['section_title']) === '') {
            $validator->errors()->add("{$prefix}.section_title", 'Section title is required.');
        }
        $max = (int) config('promotion_landing_blocks.max_items.deal_strip', 6);
        $items = $block['items'] ?? [];
        if (! is_array($items) || $items === []) {
            $validator->errors()->add("{$prefix}.items", 'Add at least one deal item.');

            return;
        }
        if (count($items) > $max) {
            $validator->errors()->add("{$prefix}.items", "Maximum {$max} items.");
        }
        foreach (array_values($items) as $j => $item) {
            if (! is_array($item)) {
                $validator->errors()->add("{$prefix}.items.{$j}", 'Invalid item.');

                continue;
            }
            if (! isset($item['image']) || ! is_string($item['image']) || trim($item['image']) === '') {
                $validator->errors()->add("{$prefix}.items.{$j}.image", 'Image is required.');
            }
            if (! isset($item['title']) || ! is_string($item['title']) || trim($item['title']) === '') {
                $validator->errors()->add("{$prefix}.items.{$j}.title", 'Title is required.');
            }
        }
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateCategoryGrid(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
        if (! isset($block['section_title']) || ! is_string($block['section_title']) || trim($block['section_title']) === '') {
            $validator->errors()->add("{$prefix}.section_title", 'Section title is required.');
        }
        if (isset($block['theme']) && is_string($block['theme']) && ! in_array($block['theme'], ['light', 'lilac', 'dark'], true)) {
            $validator->errors()->add("{$prefix}.theme", 'Theme must be light, lilac, or dark.');
        }
        $max = (int) config('promotion_landing_blocks.max_items.category_grid', 8);
        $items = $block['items'] ?? [];
        if (! is_array($items) || $items === []) {
            $validator->errors()->add("{$prefix}.items", 'Add at least one card.');

            return;
        }
        if (count($items) > $max) {
            $validator->errors()->add("{$prefix}.items", "Maximum {$max} items.");
        }
        foreach (array_values($items) as $j => $item) {
            if (! is_array($item)) {
                $validator->errors()->add("{$prefix}.items.{$j}", 'Invalid item.');

                continue;
            }
            if (! isset($item['image']) || ! is_string($item['image']) || trim($item['image']) === '') {
                $validator->errors()->add("{$prefix}.items.{$j}.image", 'Image is required.');
            }
            if (! isset($item['title']) || ! is_string($item['title']) || trim($item['title']) === '') {
                $validator->errors()->add("{$prefix}.items.{$j}.title", 'Title is required.');
            }
        }
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateMediaGrid(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
        if (! isset($block['section_title']) || ! is_string($block['section_title']) || trim($block['section_title']) === '') {
            $validator->errors()->add("{$prefix}.section_title", 'Section title is required.');
        }
        if (isset($block['layout']) && is_string($block['layout']) && ! in_array($block['layout'], ['grid', 'carousel'], true)) {
            $validator->errors()->add("{$prefix}.layout", 'Layout must be grid or carousel.');
        }
        $max = (int) config('promotion_landing_blocks.max_items.media_grid', 12);
        $items = $block['items'] ?? [];
        if (! is_array($items) || $items === []) {
            $validator->errors()->add("{$prefix}.items", 'Add at least one image.');

            return;
        }
        if (count($items) > $max) {
            $validator->errors()->add("{$prefix}.items", "Maximum {$max} items.");
        }
        foreach (array_values($items) as $j => $item) {
            if (! is_array($item)) {
                $validator->errors()->add("{$prefix}.items.{$j}", 'Invalid item.');

                continue;
            }
            if (! isset($item['image']) || ! is_string($item['image']) || trim($item['image']) === '') {
                $validator->errors()->add("{$prefix}.items.{$j}.image", 'Image is required.');
            }
        }
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateRichtextCta(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
        $this->validateShowCta($validator, $prefix, $block);
        if (! isset($block['body_html']) || ! is_string($block['body_html']) || trim($block['body_html']) === '') {
            $validator->errors()->add("{$prefix}.body_html", 'Body content is required.');
        }
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateComparisonTable(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
        if (array_key_exists('section_title', $block) && $block['section_title'] !== null && $block['section_title'] !== '' && ! is_string($block['section_title'])) {
            $validator->errors()->add("{$prefix}.section_title", 'Section title must be a string.');
        }

        $headers = $block['column_headers'] ?? [];
        if (! is_array($headers) || $headers === []) {
            $validator->errors()->add("{$prefix}.column_headers", 'Add at least one column header.');

            return;
        }
        $maxCols = (int) config('promotion_landing_blocks.max_items.comparison_table_columns', 8);
        $nonEmpty = 0;
        foreach (array_values($headers) as $h) {
            if (is_string($h) && trim($h) !== '') {
                $nonEmpty++;
            }
        }
        if ($nonEmpty === 0) {
            $validator->errors()->add("{$prefix}.column_headers", 'Column headers cannot all be empty.');
        }
        if ($nonEmpty > $maxCols) {
            $validator->errors()->add("{$prefix}.column_headers", "Maximum {$maxCols} columns.");
        }

        $rows = $block['rows'] ?? [];
        if (! is_array($rows) || $rows === []) {
            $validator->errors()->add("{$prefix}.rows", 'Add at least one row.');

            return;
        }
        $maxRows = (int) config('promotion_landing_blocks.max_items.comparison_table_rows', 32);
        if (count($rows) > $maxRows) {
            $validator->errors()->add("{$prefix}.rows", "Maximum {$maxRows} rows.");
        }
        foreach (array_values($rows) as $rIndex => $row) {
            if (! is_array($row)) {
                $validator->errors()->add("{$prefix}.rows.{$rIndex}", 'Invalid row.');

                continue;
            }
            if (! isset($row['feature_label']) || ! is_string($row['feature_label']) || trim($row['feature_label']) === '') {
                $validator->errors()->add("{$prefix}.rows.{$rIndex}.feature_label", 'Feature label is required.');
            }
        }
    }
}
