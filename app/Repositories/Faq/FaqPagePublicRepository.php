<?php

namespace App\Repositories\Faq;

use App\Models\FaqCategory;
use App\Models\SitePageLayout;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class FaqPagePublicRepository
{
    /**
     * @return array<string, mixed>
     */
    public function pagePayload(): array
    {
        $layout = SitePageLayout::forPageKey('faq');

        $categories = FaqCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with(['activeItems' => fn ($query) => $query->orderBy('sort_order')])
            ->get();

        return [
            'hero' => [
                'title' => $layout->top_banner_alt_text ?: '常見問題',
                'banner' => [
                    'desktop' => $this->resolveAssetUrl($layout->top_banner_image_path),
                    'tablet' => $this->resolveAssetUrl($layout->top_banner_tablet_image_path),
                    'mobile' => $this->resolveAssetUrl($layout->top_banner_mobile_image_path),
                    'alt' => $layout->top_banner_alt_text,
                    'link_url' => $layout->top_banner_link_url,
                    'link_new_tab' => (bool) $layout->top_banner_link_new_tab,
                ],
            ],
            'categories' => $this->transformCategories($categories),
        ];
    }

    /**
     * @param  Collection<int, FaqCategory>  $categories
     * @return array<int, array<string, mixed>>
     */
    private function transformCategories(Collection $categories): array
    {
        return $categories->map(function (FaqCategory $category): array {
            return [
                'id' => $category->id,
                'slug' => $category->slug,
                'label' => $category->label,
                'icon_key' => $category->icon_key,
                'sort_order' => (int) $category->sort_order,
                'items' => $category->activeItems->map(fn ($item) => $this->transformItem($item))->values()->all(),
            ];
        })->values()->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function transformItem($item): array
    {
        $images = is_array($item->expanded_images) && $item->expanded_images !== []
            ? $item->expanded_images
            : (is_array($item->preview_images) ? $item->preview_images : []);

        $images = array_values(array_filter(array_map(
            fn ($path) => $this->resolveAssetUrl(is_string($path) ? $path : null),
            $images
        )));

        return [
            'id' => $item->id,
            'question' => $item->question,
            'answer_html' => $item->answer_html,
            'layout_mode' => $item->layout_mode,
            'images' => $images,
            'cta' => ($item->cta_label && $item->cta_url) ? [
                'label' => $item->cta_label,
                'url' => $item->cta_url,
            ] : null,
            'sort_order' => (int) $item->sort_order,
        ];
    }

    private function resolveAssetUrl(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
