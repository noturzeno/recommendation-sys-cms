<?php

namespace App\Http\Requests\Admin\Concerns;

use Illuminate\Validation\Validator;

trait ValidatesPromotionLandingExtendedBlocks
{
    /**
     * @param  array<string, mixed>  $block
     */
    protected function validateBlockVisibility(Validator $validator, string $prefix, array $block): void
    {
        if (array_key_exists('visible', $block) && ! is_bool($block['visible']) && ! in_array($block['visible'], [0, 1, '0', '1', true, false, 'true', 'false'], true)) {
            $validator->errors()->add("{$prefix}.visible", 'Invalid visibility flag.');
        }
    }

    /**
     * @param  array<string, mixed>  $block
     */
    protected function validateShowCta(Validator $validator, string $prefix, array $block): void
    {
        if (array_key_exists('show_cta', $block) && ! is_bool($block['show_cta']) && ! in_array($block['show_cta'], [0, 1, '0', '1', true, false, 'true', 'false'], true)) {
            $validator->errors()->add("{$prefix}.show_cta", 'Invalid CTA visibility flag.');
        }
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validatePageIntro(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
        $this->validateShowCta($validator, $prefix, $block);
        if (! isset($block['headline']) || ! is_string($block['headline']) || trim($block['headline']) === '') {
            $validator->errors()->add("{$prefix}.headline", 'Headline is required.');
        }
        if (! isset($block['intro_html']) || ! is_string($block['intro_html']) || trim($block['intro_html']) === '') {
            $validator->errors()->add("{$prefix}.intro_html", 'Intro content is required.');
        }
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateContentSlider(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
        if (! isset($block['section_title']) || ! is_string($block['section_title']) || trim($block['section_title']) === '') {
            $validator->errors()->add("{$prefix}.section_title", 'Section title is required.');
        }
        $this->validateSliderItems($validator, $prefix, $block, 'content_slider');
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateVoucherStrip(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
        if (! isset($block['section_title']) || ! is_string($block['section_title']) || trim($block['section_title']) === '') {
            $validator->errors()->add("{$prefix}.section_title", 'Section title is required.');
        }
        if (isset($block['layout']) && is_string($block['layout']) && ! in_array($block['layout'], ['expand', 'tabs'], true)) {
            $validator->errors()->add("{$prefix}.layout", 'Layout must be expand or tabs.');
        }
        $max = (int) config('promotion_landing_blocks.max_items.voucher_strip', 48);
        $items = $block['items'] ?? [];
        if (! is_array($items) || $items === []) {
            $validator->errors()->add("{$prefix}.items", 'Add at least one voucher.');

            return;
        }
        if (count($items) > $max) {
            $validator->errors()->add("{$prefix}.items", "Maximum {$max} vouchers.");
        }
        foreach (array_values($items) as $j => $item) {
            if (! is_array($item)) {
                $validator->errors()->add("{$prefix}.items.{$j}", 'Invalid voucher.');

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
    private function validateSplitContent(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
        $max = (int) config('promotion_landing_blocks.max_items.split_content', 12);
        $items = $block['items'] ?? [];
        if (! is_array($items) || $items === []) {
            $validator->errors()->add("{$prefix}.items", 'Add at least one row.');

            return;
        }
        if (count($items) > $max) {
            $validator->errors()->add("{$prefix}.items", "Maximum {$max} rows.");
        }
        foreach (array_values($items) as $j => $item) {
            if (! is_array($item)) {
                $validator->errors()->add("{$prefix}.items.{$j}", 'Invalid row.');

                continue;
            }
            if (! isset($item['image']) || ! is_string($item['image']) || trim($item['image']) === '') {
                $validator->errors()->add("{$prefix}.items.{$j}.image", 'Image is required.');
            }
            if (! isset($item['title']) || ! is_string($item['title']) || trim($item['title']) === '') {
                $validator->errors()->add("{$prefix}.items.{$j}.title", 'Title is required.');
            }
            if (isset($item['image_position']) && is_string($item['image_position']) && ! in_array($item['image_position'], ['left', 'right'], true)) {
                $validator->errors()->add("{$prefix}.items.{$j}.image_position", 'Image position must be left or right.');
            }
        }
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateVideo(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
        if (! isset($block['section_title']) || ! is_string($block['section_title']) || trim($block['section_title']) === '') {
            $validator->errors()->add("{$prefix}.section_title", 'Section title is required.');
        }
        if (! isset($block['video_url']) || ! is_string($block['video_url']) || trim($block['video_url']) === '') {
            $validator->errors()->add("{$prefix}.video_url", 'Video URL is required.');
        }
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateStoreLocations(Validator $validator, string $prefix, array $block): void
    {
        $this->validateBlockVisibility($validator, $prefix, $block);
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function validateSliderItems(Validator $validator, string $prefix, array $block, string $configKey): void
    {
        $max = (int) config("promotion_landing_blocks.max_items.{$configKey}", 24);
        $items = $block['items'] ?? [];
        if (! is_array($items) || $items === []) {
            $validator->errors()->add("{$prefix}.items", 'Add at least one slide.');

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
}
