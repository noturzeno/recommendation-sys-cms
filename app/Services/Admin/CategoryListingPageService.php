<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Models\CategoryFilterOption;
use App\Models\CategoryTopRanking;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CategoryListingPageService
{
    public const MAX_CAROUSEL_FEATURED = 15;

    public const MAX_TOP_RANKINGS = 3;

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateListingHero(Category $category, array $data): Category
    {
        $this->assertRootCategory($category);

        $category->listing_hero_alt_text = $data['listing_hero_alt_text'] ?? null;

        $this->syncResponsiveBannerVariant(
            $category,
            $data,
            'clear_listing_hero_desktop',
            'current_listing_hero_image_desktop',
            'listing_hero_image_path'
        );
        $this->syncResponsiveBannerVariant(
            $category,
            $data,
            'clear_listing_hero_tablet',
            'current_listing_hero_image_tablet',
            'listing_hero_tablet_image_path'
        );
        $this->syncResponsiveBannerVariant(
            $category,
            $data,
            'clear_listing_hero_mobile',
            'current_listing_hero_image_mobile',
            'listing_hero_mobile_image_path'
        );

        $category->save();

        return $category;
    }

    /**
     * @param  array<int, array<string, mixed>>  $carouselItems
     */
    public function syncCarouselFeatured(Category $category, array $carouselItems): void
    {
        $this->assertRootCategory($category);

        $optionIds = $category->categoryGroups()
            ->with('filterOptions')
            ->get()
            ->flatMap(fn ($group) => $group->filterOptions)
            ->pluck('id')
            ->all();

        $featuredCount = 0;
        foreach ($carouselItems as $row) {
            if (! is_array($row)) {
                continue;
            }
            if (! empty($row['is_carousel_featured'])) {
                $featuredCount++;
            }
        }

        if ($featuredCount > self::MAX_CAROUSEL_FEATURED) {
            throw ValidationException::withMessages([
                'carousel' => 'Maximum '.self::MAX_CAROUSEL_FEATURED.' featured carousel icons allowed per category.',
            ]);
        }

        CategoryFilterOption::query()
            ->whereIn('group_id', $category->categoryGroups()->pluck('id'))
            ->update([
                'is_carousel_featured' => false,
                'carousel_sort_order' => null,
            ]);

        foreach ($carouselItems as $row) {
            if (! is_array($row)) {
                continue;
            }
            $optionId = isset($row['option_id']) ? (int) $row['option_id'] : 0;
            if ($optionId <= 0 || ! in_array($optionId, $optionIds, true)) {
                continue;
            }

            $isFeatured = ! empty($row['is_carousel_featured']);
            $thumbnail = isset($row['thumbnail_url']) ? trim((string) $row['thumbnail_url']) : '';
            $existingOption = CategoryFilterOption::query()->find($optionId);

            CategoryFilterOption::query()->where('id', $optionId)->update([
                'is_carousel_featured' => $isFeatured,
                'carousel_sort_order' => $isFeatured ? (int) ($row['carousel_sort_order'] ?? 0) : null,
                'thumbnail_url' => $thumbnail !== '' ? $thumbnail : $existingOption?->thumbnail_url,
            ]);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $rankings
     */
    public function syncTopRankings(Category $category, array $rankings): void
    {
        $this->assertRootCategory($category);

        $rankings = array_values(array_filter($rankings, fn ($row) => is_array($row) && ! empty($row['shop_id'])));

        if (count($rankings) > self::MAX_TOP_RANKINGS) {
            throw ValidationException::withMessages([
                'top_rankings' => 'Maximum '.self::MAX_TOP_RANKINGS.' top ranking shops allowed.',
            ]);
        }

        $shopIds = [];
        foreach ($rankings as $row) {
            $shopId = (int) ($row['shop_id'] ?? 0);
            if ($shopId <= 0) {
                continue;
            }
            if (in_array($shopId, $shopIds, true)) {
                throw ValidationException::withMessages([
                    'top_rankings' => 'Each shop can only appear once in top rankings.',
                ]);
            }
            $shopIds[] = $shopId;
        }

        $validShopIds = $category->shops()->whereIn('id', $shopIds)->pluck('id')->all();
        foreach ($shopIds as $shopId) {
            if (! in_array($shopId, $validShopIds, true)) {
                throw ValidationException::withMessages([
                    'top_rankings' => 'Selected shops must belong to this category.',
                ]);
            }
        }

        CategoryTopRanking::query()->where('category_id', $category->id)->delete();

        foreach ($rankings as $idx => $row) {
            CategoryTopRanking::query()->create([
                'category_id' => $category->id,
                'shop_id' => (int) $row['shop_id'],
                'sort_order' => (int) ($row['sort_order'] ?? ($idx + 1)),
            ]);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function carouselOptionsForCategory(Category $category): array
    {
        return $category->categoryGroups()
            ->orderBy('sort_order')
            ->with(['filterOptions' => fn ($q) => $q->orderBy('sort_order')])
            ->get()
            ->flatMap(function ($group) {
                return $group->filterOptions->map(fn (CategoryFilterOption $option) => [
                    'id' => $option->id,
                    'group_label' => $group->label,
                    'label' => $option->label,
                    'thumbnail_url' => $option->thumbnail_url,
                    'is_carousel_featured' => $option->is_carousel_featured,
                    'carousel_sort_order' => $option->carousel_sort_order,
                    'is_active' => $option->is_active,
                ]);
            })
            ->values()
            ->all();
    }

    private function assertRootCategory(Category $category): void
    {
        if (! $category->isRootCategory()) {
            abort(404);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function syncResponsiveBannerVariant(
        Category $category,
        array $data,
        string $clearKey,
        string $currentKey,
        string $modelAttribute
    ): void {
        $clear = (bool) ($data[$clearKey] ?? false);
        $existing = $category->getAttribute($modelAttribute);
        $newVal = isset($data[$currentKey]) ? trim((string) $data[$currentKey]) : '';

        if ($clear) {
            $this->deleteStoredBannerIfLocal($existing);
            $category->setAttribute($modelAttribute, null);

            return;
        }

        if ($newVal !== '') {
            if ($newVal !== $existing) {
                $this->deleteStoredBannerIfLocal($existing);
            }
            $category->setAttribute($modelAttribute, $newVal);
        }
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
