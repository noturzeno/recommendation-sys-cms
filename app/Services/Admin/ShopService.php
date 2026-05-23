<?php

namespace App\Services\Admin;

use App\Models\Shop;
use App\Repositories\Admin\CategoryRepository;
use App\Repositories\Admin\ShopRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class ShopService
{
    public function __construct(
        protected ShopRepository $shopRepository,
        protected CategoryRepository $categoryRepository
    ) {}

    /**
     * Get paginated shops with filters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getShops(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->shopRepository->getAll($filters, $perPage);
    }

    public function getShopById(int $id): ?Shop
    {
        return $this->shopRepository->findById($id);
    }

    /**
     * Get shops for DataTables server-side processing.
     *
     * @param  array<string, mixed>  $params
     * @return array{data: array, recordsTotal: int, recordsFiltered: int}
     */
    public function getForDataTables(array $params): array
    {
        return $this->shopRepository->getForDataTables($params);
    }

    /**
     * Summary stats for shops (for dashboard/sidebar).
     *
     * @return array<string, int>
     */
    public function getShopStats(): array
    {
        return [
            'total' => Shop::count(),
            'active' => Shop::where('is_active', true)->count(),
            'inactive' => Shop::where('is_active', false)->count(),
        ];
    }

    /**
     * Form data for create/edit (e.g. categories for dropdown).
     *
     * @return array<string, mixed>
     */
    public function getFormData(): array
    {
        return [
            'categories' => $this->categoryRepository->getRootCategories(),
            'filter_categories' => $this->categoryRepository->getRootCategories(),
            'category_details' => $this->categoryRepository->getCategoryDetailsForShops(),
        ];
    }

    /**
     * Create a shop.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Shop
    {
        $shop = Shop::create([
            'category_id' => $data['category_id'],
            'label' => $data['label'],
            'label_en' => $data['label_en'] ?? null,
            'slug' => $data['slug'] ?? null,
            'address' => $data['address'] ?? null,
            'description' => $data['description'] ?? null,
            'phone' => $data['phone'] ?? null,
            'business_hours' => $data['business_hours'] ?? null,
            'google_map_url' => $data['google_map_url'] ?? null,
            'rating_avg' => isset($data['rating_avg']) ? (float) $data['rating_avg'] : null,
            'price_range_display' => $data['price_range_display'] ?? null,
            'is_active' => $data['is_active'] ?? true,
            'is_recommended' => $data['is_recommended'] ?? false,
            'is_sponsored' => $data['is_sponsored'] ?? false,
            'sponsorship_sort_order' => (int) ($data['sponsorship_sort_order'] ?? 0),
            'card_badge' => $data['card_badge'] ?? null,
            'promo_highlight' => $data['promo_highlight'] ?? null,
            'promo_highlight_2' => $data['promo_highlight_2'] ?? null,
            'listing_sort_order' => (int) ($data['listing_sort_order'] ?? 0),
            'content_details' => $data['content_details'] ?? null,
            'content_important_info' => $data['content_important_info'] ?? null,
            'content_activities' => $data['content_activities'] ?? null,
        ]);

        $this->syncShopAmenitiesAndCategories($shop, $data);
        $this->syncShopProducts($shop, $data['products'] ?? []);
        $this->syncShopBranches($shop, $data['branches'] ?? []);

        return $shop->fresh(['category', 'filterOptions', 'categories']);
    }

    /**
     * Update a shop.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Shop $shop, array $data): Shop
    {
        $shop->update([
            'category_id' => $data['category_id'],
            'label' => $data['label'],
            'label_en' => array_key_exists('label_en', $data) ? $data['label_en'] : $shop->label_en,
            'slug' => $data['slug'] ?? $shop->slug,
            'address' => $data['address'] ?? null,
            'description' => array_key_exists('description', $data) ? $data['description'] : $shop->description,
            'phone' => array_key_exists('phone', $data) ? $data['phone'] : $shop->phone,
            'business_hours' => $data['business_hours'] ?? null,
            'google_map_url' => $data['google_map_url'] ?? null,
            'rating_avg' => array_key_exists('rating_avg', $data) ? (float) $data['rating_avg'] : $shop->rating_avg,
            'price_range_display' => array_key_exists('price_range_display', $data) ? $data['price_range_display'] : $shop->price_range_display,
            'is_active' => $data['is_active'] ?? true,
            'is_recommended' => $data['is_recommended'] ?? false,
            'is_sponsored' => $data['is_sponsored'] ?? false,
            'sponsorship_sort_order' => (int) ($data['sponsorship_sort_order'] ?? 0),
            'card_badge' => array_key_exists('card_badge', $data) ? $data['card_badge'] : $shop->card_badge,
            'promo_highlight' => array_key_exists('promo_highlight', $data) ? $data['promo_highlight'] : $shop->promo_highlight,
            'promo_highlight_2' => array_key_exists('promo_highlight_2', $data) ? $data['promo_highlight_2'] : $shop->promo_highlight_2,
            'listing_sort_order' => array_key_exists('listing_sort_order', $data)
                ? (int) $data['listing_sort_order']
                : $shop->listing_sort_order,
            'content_details' => array_key_exists('content_details', $data) ? $data['content_details'] : $shop->content_details,
            'content_important_info' => array_key_exists('content_important_info', $data) ? $data['content_important_info'] : $shop->content_important_info,
            'content_activities' => array_key_exists('content_activities', $data) ? $data['content_activities'] : $shop->content_activities,
        ]);

        $this->syncShopAmenitiesAndCategories($shop, $data);
        $this->syncShopProducts($shop, $data['products'] ?? []);
        $this->syncShopBranches($shop, $data['branches'] ?? []);

        return $shop->fresh(['category', 'filterOptions', 'categories']);
    }

    /**
     * Sync filter options (amenities) and additional categories (sub-categories) for a shop.
     *
     * @param  array<string, mixed>  $data
     */
    protected function syncShopAmenitiesAndCategories(Shop $shop, array $data): void
    {
        $optionIds = $data['option_ids'] ?? [];
        $subCategoryIds = $data['sub_category_ids'] ?? [];

        if (is_array($optionIds)) {
            $sync = collect($optionIds)->filter(fn ($id) => is_numeric($id))->mapWithKeys(fn ($id) => [(int) $id => ['is_active' => true]])->all();
            $shop->filterOptions()->sync($sync);
        }

        if (is_array($subCategoryIds)) {
            $ids = collect($subCategoryIds)->filter(fn ($id) => is_numeric($id))->map(fn ($id) => (int) $id)->unique()->values()->all();
            $shop->categories()->sync($ids);
        }
    }

    /**
     * Sync shop products (ticket types / pricing variants).
     *
     * @param  array<int, array{name: string, original_price?: mixed, promo_price?: mixed, stock?: mixed, sort_order?: int, is_active?: bool, image_url?: mixed, cta_url?: mixed}>  $products
     */
    protected function syncShopProducts(Shop $shop, array $products): void
    {
        $ids = [];
        foreach ($products as $index => $row) {
            $name = trim($row['name'] ?? '');
            if ($name === '') {
                continue;
            }
            $id = isset($row['id']) && is_numeric($row['id']) ? (int) $row['id'] : null;
            $originalPrice = isset($row['original_price']) && $row['original_price'] !== '' ? (float) $row['original_price'] : null;
            $promoPrice = isset($row['promo_price']) && $row['promo_price'] !== '' ? (float) $row['promo_price'] : null;
            $stock = isset($row['stock']) && $row['stock'] !== '' ? (int) $row['stock'] : null;
            $sortOrder = (int) ($row['sort_order'] ?? $index);
            $isActive = (bool) ($row['is_active'] ?? true);
            $imageUrl = isset($row['image_url']) && trim((string) $row['image_url']) !== '' ? trim((string) $row['image_url']) : null;
            $ctaUrl = isset($row['cta_url']) && trim((string) $row['cta_url']) !== '' ? trim((string) $row['cta_url']) : null;

            if ($id && $shop->products()->where('id', $id)->exists()) {
                $product = $shop->products()->find($id);
                $product->update([
                    'name' => $name,
                    'image_url' => $imageUrl,
                    'original_price' => $originalPrice,
                    'promo_price' => $promoPrice,
                    'cta_url' => $ctaUrl,
                    'stock' => $stock,
                    'sort_order' => $sortOrder,
                    'is_active' => $isActive,
                ]);
                $ids[] = $product->id;
            } else {
                $product = $shop->products()->create([
                    'name' => $name,
                    'image_url' => $imageUrl,
                    'original_price' => $originalPrice,
                    'promo_price' => $promoPrice,
                    'cta_url' => $ctaUrl,
                    'stock' => $stock,
                    'sort_order' => $sortOrder,
                    'is_active' => $isActive,
                ]);
                $ids[] = $product->id;
            }
        }
        $shop->products()->whereNotIn('id', $ids)->delete();
    }

    /**
     * Sync additional branch locations (primary location stays on shop record).
     *
     * @param  array<int, array{label: string, address?: mixed, google_map_url?: mixed, phone?: mixed, sort_order?: int, is_active?: bool}>  $branches
     */
    protected function syncShopBranches(Shop $shop, array $branches): void
    {
        $ids = [];
        foreach ($branches as $index => $row) {
            $label = trim($row['label'] ?? '');
            if ($label === '') {
                continue;
            }
            $id = isset($row['id']) && is_numeric($row['id']) ? (int) $row['id'] : null;
            $payload = [
                'label' => $label,
                'address' => isset($row['address']) && trim((string) $row['address']) !== '' ? trim((string) $row['address']) : null,
                'google_map_url' => isset($row['google_map_url']) && trim((string) $row['google_map_url']) !== '' ? trim((string) $row['google_map_url']) : null,
                'phone' => isset($row['phone']) && trim((string) $row['phone']) !== '' ? trim((string) $row['phone']) : null,
                'sort_order' => (int) ($row['sort_order'] ?? $index),
                'is_active' => (bool) ($row['is_active'] ?? true),
            ];

            if ($id && $shop->branches()->where('id', $id)->exists()) {
                $branch = $shop->branches()->find($id);
                $branch->update($payload);
                $ids[] = $branch->id;
            } else {
                $branch = $shop->branches()->create($payload);
                $ids[] = $branch->id;
            }
        }
        $shop->branches()->whereNotIn('id', $ids)->delete();
    }
}
