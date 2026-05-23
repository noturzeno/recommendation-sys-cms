<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\ShopPromotion;
use App\Models\ShopReview;
use App\Services\Admin\ShopService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function __construct(
        protected ShopService $shopService
    ) {}

    /**
     * Display listing of shops with filters and stats.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() && $request->has('draw')) {
            $order = $request->input('order.0', []);
            $columns = $request->input('columns', []);

            return response()->json(array_merge(
                [
                    'draw' => (int) $request->input('draw'),
                ],
                $this->shopService->getForDataTables([
                    'start' => (int) $request->input('start', 0),
                    'length' => (int) $request->input('length', 10),
                    'search' => $request->input('search.value', ''),
                    'category_id' => $request->input('category_id'),
                    'is_active' => $request->input('is_active'),
                    'is_recommended' => $request->input('is_recommended'),
                    'is_sponsored' => $request->input('is_sponsored'),
                    'order_column' => (int) ($order['column'] ?? 0),
                    'order_dir' => $order['dir'] ?? 'desc',
                ])
            ));
        }

        $stats = $this->shopService->getShopStats();
        $formData = $this->shopService->getFormData();

        return view('admin.shops.index', [
            'stats' => $stats,
            'formData' => $formData,
        ]);
    }

    /**
     * Show form to create a shop.
     */
    public function create(): View
    {
        $formData = $this->shopService->getFormData();
        $formData['selected_option_ids'] = old('option_ids', []);
        $formData['selected_sub_category_ids'] = old('sub_category_ids', []);

        return view('admin.shops.create', [
            'formData' => $formData,
        ]);
    }

    /**
     * Store a new shop.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'label' => 'required|string|max:255',
            'label_en' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'business_hours' => 'nullable|string',
            'google_map_url' => 'nullable|url|max:500',
            'rating_avg' => 'nullable|numeric|min:0|max:5',
            'price_range_display' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
            'is_recommended' => 'nullable|boolean',
            'is_sponsored' => 'nullable|boolean',
            'sponsorship_sort_order' => 'nullable|integer|min:0',
            'card_badge' => 'nullable|string|max:100',
            'promo_highlight' => 'nullable|string|max:100',
            'promo_highlight_2' => 'nullable|string|max:100',
            'listing_sort_order' => 'nullable|integer|min:0',
            'content_details' => 'nullable|string',
            'content_important_info' => 'nullable|string',
            'content_activities' => 'nullable|string',
            'option_ids' => 'nullable|array',
            'option_ids.*' => 'integer|exists:category_filter_options,id',
            'sub_category_ids' => 'nullable|array',
            'sub_category_ids.*' => 'integer|exists:categories,id',
            'products' => 'nullable|array',
            'products.*.name' => 'nullable|string|max:255',
            'products.*.original_price' => 'nullable|numeric|min:0',
            'products.*.promo_price' => 'nullable|numeric|min:0',
            'products.*.stock' => 'nullable|integer|min:0',
            'products.*.image_url' => 'nullable|string|max:2048',
            'products.*.cta_url' => 'nullable|url|max:2048',
            'products.*.is_active' => 'nullable|boolean',
            'branches' => 'nullable|array',
            'branches.*.id' => 'nullable|integer',
            'branches.*.label' => 'nullable|string|max:255',
            'branches.*.address' => 'nullable|string|max:500',
            'branches.*.google_map_url' => 'nullable|url|max:2048',
            'branches.*.phone' => 'nullable|string|max:50',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'gallery_image_urls' => 'nullable|array',
            'gallery_image_urls.*' => 'nullable|url|max:2048',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_recommended'] = $request->boolean('is_recommended', false);
        $validated['is_sponsored'] = $request->boolean('is_sponsored', false);
        $validated['option_ids'] = $request->input('option_ids', []);
        $validated['sub_category_ids'] = $request->input('sub_category_ids', []);
        $validated['products'] = $this->normalizeProductsInput($request->input('products', []));
        $validated['branches'] = $this->normalizeBranchesInput($request->input('branches', []));
        $shop = $this->shopService->create($validated);

        $this->storeGalleryImages($shop, $request->file('gallery_images', []));
        $this->storeGalleryImageUrls($shop, array_filter($request->input('gallery_image_urls', []) ?: []));

        return redirect()
            ->route('admin.shops.index')
            ->with('success', 'Shop "'.$shop->label.'" created.');
    }

    /**
     * List reviews for a shop (moderation).
     */
    public function reviewsIndex(Shop $shop): View
    {
        $reviews = $shop->reviews()->with('customer:id,name,email')->latest()->paginate(20);

        return view('admin.shops.reviews-index', [
            'shop' => $shop,
            'reviews' => $reviews,
        ]);
    }

    /**
     * Update a review (status, admin reply).
     */
    public function reviewUpdate(Request $request, Shop $shop, ShopReview $review): RedirectResponse
    {
        if ($review->shop_id !== $shop->id) {
            abort(404);
        }
        $validated = $request->validate([
            'status' => 'nullable|in:'.ShopReview::STATUS_PENDING.','.ShopReview::STATUS_APPROVED.','.ShopReview::STATUS_HIDDEN,
            'admin_reply' => 'nullable|string|max:2000',
            'title' => 'nullable|string|max:255',
            'tags' => 'nullable|string|max:500',
            'visit_date' => 'nullable|date',
            'helpful_count' => 'nullable|integer|min:0',
        ]);
        if (isset($validated['status'])) {
            $review->status = $validated['status'];
        }
        if (array_key_exists('admin_reply', $validated)) {
            $review->admin_reply = $validated['admin_reply'];
        }
        if (array_key_exists('title', $validated)) {
            $review->title = $validated['title'];
        }
        if (array_key_exists('tags', $validated)) {
            $review->tags = $this->parseReviewTags($validated['tags']);
        }
        if (array_key_exists('visit_date', $validated)) {
            $review->visit_date = $validated['visit_date'];
        }
        if (array_key_exists('helpful_count', $validated)) {
            $review->helpful_count = (int) $validated['helpful_count'];
        }
        $review->save();

        $this->recalculateShopRatingAverage($shop);

        return redirect()
            ->route('admin.shops.reviews.index', $shop)
            ->with('success', 'Review updated.');
    }

    /**
     * List and manage promotions for a shop.
     */
    public function promotionsIndex(Shop $shop): View
    {
        $promotions = $shop->promotions()->orderByDesc('sort_order')->orderByDesc('id')->get();

        return view('admin.shops.promotions-index', [
            'shop' => $shop,
            'promotions' => $promotions,
        ]);
    }

    public function promotionStore(Request $request, Shop $shop): RedirectResponse
    {
        $validated = $this->validatePromotion($request);
        $shop->promotions()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'banner_url' => $this->resolvePromotionBanner($request, null),
            'expiry_date' => $validated['expiry_date'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.shops.promotions.index', $shop)
            ->with('success', 'Promotion created.');
    }

    public function promotionUpdate(Request $request, Shop $shop, ShopPromotion $promotion): RedirectResponse
    {
        if ($promotion->shop_id !== $shop->id) {
            abort(404);
        }

        $validated = $this->validatePromotion($request);
        $promotion->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'banner_url' => $this->resolvePromotionBanner($request, $promotion),
            'expiry_date' => $validated['expiry_date'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? $promotion->sort_order),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.shops.promotions.index', $shop)
            ->with('success', 'Promotion updated.');
    }

    public function promotionDestroy(Shop $shop, ShopPromotion $promotion): RedirectResponse
    {
        if ($promotion->shop_id !== $shop->id) {
            abort(404);
        }

        $this->deletePromotionBannerIfLocal($promotion->banner_url);
        $promotion->delete();

        return redirect()
            ->route('admin.shops.promotions.index', $shop)
            ->with('success', 'Promotion deleted.');
    }

    /**
     * Display shop detail page.
     */
    public function show(Shop $shop): View
    {
        $shop->load([
            'category.parent',
            'categories',
            'filterOptions',
            'gallery',
            'promotions',
            'products',
        ])->loadCount(['gallery', 'promotions', 'reviews']);

        return view('admin.shops.show', [
            'shop' => $shop,
        ]);
    }

    /**
     * Show form to edit a shop.
     */
    public function edit(Shop $shop): View
    {
        $shop->load(['category.parent', 'categories', 'filterOptions', 'gallery', 'promotions', 'products', 'branches'])->loadCount(['gallery', 'promotions', 'reviews']);
        $formData = $this->shopService->getFormData();
        $formData['selected_option_ids'] = old('option_ids', $shop->filterOptions->pluck('id')->all());
        $subCategoryIds = $shop->categories->pluck('id')->all();
        if ($shop->category && $shop->category->parent_id) {
            $subCategoryIds[] = $shop->category_id;
            $subCategoryIds = array_values(array_unique($subCategoryIds));
        }
        $formData['selected_sub_category_ids'] = old('sub_category_ids', $subCategoryIds);
        $formData['category_id_for_display'] = old('category_id', $shop->category && $shop->category->parent_id ? $shop->category->parent_id : $shop->category_id);

        return view('admin.shops.edit', [
            'shop' => $shop,
            'formData' => $formData,
        ]);
    }

    /**
     * Update a shop.
     */
    public function update(Request $request, Shop $shop): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'label' => 'required|string|max:255',
            'label_en' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'business_hours' => 'nullable|string',
            'google_map_url' => 'nullable|url|max:500',
            'rating_avg' => 'nullable|numeric|min:0|max:5',
            'price_range_display' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
            'is_recommended' => 'nullable|boolean',
            'is_sponsored' => 'nullable|boolean',
            'sponsorship_sort_order' => 'nullable|integer|min:0',
            'card_badge' => 'nullable|string|max:100',
            'promo_highlight' => 'nullable|string|max:100',
            'promo_highlight_2' => 'nullable|string|max:100',
            'listing_sort_order' => 'nullable|integer|min:0',
            'content_details' => 'nullable|string',
            'content_important_info' => 'nullable|string',
            'content_activities' => 'nullable|string',
            'option_ids' => 'nullable|array',
            'option_ids.*' => 'integer|exists:category_filter_options,id',
            'sub_category_ids' => 'nullable|array',
            'sub_category_ids.*' => 'integer|exists:categories,id',
            'products' => 'nullable|array',
            'products.*.id' => 'nullable|integer',
            'products.*.name' => 'nullable|string|max:255',
            'products.*.original_price' => 'nullable|numeric|min:0',
            'products.*.promo_price' => 'nullable|numeric|min:0',
            'products.*.stock' => 'nullable|integer|min:0',
            'products.*.image_url' => 'nullable|string|max:2048',
            'products.*.cta_url' => 'nullable|url|max:2048',
            'products.*.is_active' => 'nullable|boolean',
            'branches' => 'nullable|array',
            'branches.*.id' => 'nullable|integer',
            'branches.*.label' => 'nullable|string|max:255',
            'branches.*.address' => 'nullable|string|max:500',
            'branches.*.google_map_url' => 'nullable|url|max:2048',
            'branches.*.phone' => 'nullable|string|max:50',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'gallery_image_urls' => 'nullable|array',
            'gallery_image_urls.*' => 'nullable|url|max:2048',
            'gallery_remove' => 'nullable|array',
            'gallery_remove.*' => 'integer|exists:shop_galleries,id',
            'gallery_order' => 'nullable|array',
            'gallery_order.*' => 'integer|exists:shop_galleries,id',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_recommended'] = $request->boolean('is_recommended', false);
        $validated['is_sponsored'] = $request->boolean('is_sponsored', false);
        $validated['option_ids'] = $request->input('option_ids', []);
        $validated['sub_category_ids'] = $request->input('sub_category_ids', []);
        $validated['products'] = $this->normalizeProductsInput($request->input('products', []), $shop);
        $validated['branches'] = $this->normalizeBranchesInput($request->input('branches', []), $shop);
        $this->shopService->update($shop, $validated);

        $this->removeGalleryImages($shop, $request->input('gallery_remove', []));
        $this->syncGalleryOrder($shop, $request->input('gallery_order', []));
        $this->storeGalleryImages($shop, $request->file('gallery_images', []));
        $this->storeGalleryImageUrls($shop, array_filter($request->input('gallery_image_urls', []) ?: []));

        return redirect()
            ->route('admin.shops.show', $shop)
            ->with('success', 'Shop updated.');
    }

    /**
     * Delete a shop.
     */
    public function destroy(Shop $shop): RedirectResponse
    {
        $label = $shop->label;
        foreach ($shop->gallery as $gallery) {
            $path = $gallery->image_url;
            if ($path && ! str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
        foreach ($shop->promotions as $promotion) {
            $this->deletePromotionBannerIfLocal($promotion->banner_url);
        }
        $shop->delete();

        return redirect()
            ->route('admin.shops.index')
            ->with('success', 'Shop "'.$label.'" deleted.');
    }

    /**
     * Normalize products array from request (strip empty names, add sort_order).
     *
     * @param  array<int, array<string, mixed>>  $input
     * @return array<int, array<string, mixed>>
     */
    protected function normalizeProductsInput(array $input, ?Shop $shop = null): array
    {
        $products = [];
        foreach ($input as $index => $row) {
            if (! is_array($row)) {
                continue;
            }
            $name = trim($row['name'] ?? '');
            if ($name === '') {
                continue;
            }
            $item = [
                'name' => $name,
                'original_price' => $row['original_price'] ?? null,
                'promo_price' => $row['promo_price'] ?? null,
                'stock' => $row['stock'] ?? null,
                'image_url' => $row['image_url'] ?? null,
                'cta_url' => $row['cta_url'] ?? null,
                'sort_order' => $index,
                'is_active' => array_key_exists('is_active', $row)
                    ? filter_var($row['is_active'], FILTER_VALIDATE_BOOLEAN)
                    : true,
            ];
            if (isset($row['id']) && is_numeric($row['id']) && $shop && $shop->products()->where('id', $row['id'])->exists()) {
                $item['id'] = (int) $row['id'];
            }
            $products[] = $item;
        }

        return $products;
    }

    /**
     * @param  array<int, array<string, mixed>>  $input
     * @return array<int, array<string, mixed>>
     */
    protected function normalizeBranchesInput(array $input, ?Shop $shop = null): array
    {
        $branches = [];
        foreach ($input as $index => $row) {
            if (! is_array($row)) {
                continue;
            }
            $label = trim($row['label'] ?? '');
            if ($label === '') {
                continue;
            }
            $item = [
                'label' => $label,
                'address' => $row['address'] ?? null,
                'google_map_url' => $row['google_map_url'] ?? null,
                'phone' => $row['phone'] ?? null,
                'sort_order' => $index,
                'is_active' => true,
            ];
            if (isset($row['id']) && is_numeric($row['id']) && $shop && $shop->branches()->where('id', $row['id'])->exists()) {
                $item['id'] = (int) $row['id'];
            }
            $branches[] = $item;
        }

        return $branches;
    }

    /**
     * @return array<int, string>
     */
    protected function parseReviewTags(?string $raw): array
    {
        if ($raw === null || trim($raw) === '') {
            return [];
        }

        return collect(preg_split('/[,，]/', $raw) ?: [])
            ->map(fn ($tag) => trim((string) $tag))
            ->filter()
            ->unique()
            ->take(5)
            ->values()
            ->all();
    }

    /**
     * Store uploaded gallery images for a shop (path relative to storage disk).
     *
     * @param  array<int, UploadedFile>  $files
     */
    protected function storeGalleryImages(Shop $shop, array $files): void
    {
        $maxSortOrder = (int) $shop->gallery()->max('sort_order');
        foreach ($files as $index => $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }
            $path = $file->store('shops/gallery', 'public');
            $shop->gallery()->create([
                'image_url' => $path,
                'sort_order' => $maxSortOrder + 1 + $index,
            ]);
        }
    }

    /**
     * @param  array<int, string>  $urls
     */
    protected function storeGalleryImageUrls(Shop $shop, array $urls): void
    {
        if ($urls === []) {
            return;
        }
        $maxSortOrder = (int) $shop->gallery()->max('sort_order');
        foreach (array_values($urls) as $index => $url) {
            if (! is_string($url) || $url === '') {
                continue;
            }
            $shop->gallery()->create([
                'image_url' => $url,
                'sort_order' => $maxSortOrder + 1 + $index,
            ]);
        }
    }

    /**
     * Remove gallery images by id (and delete file from storage).
     *
     * @param  array<int, int>  $ids
     */
    protected function removeGalleryImages(Shop $shop, array $ids): void
    {
        $galleries = $shop->gallery()->whereIn('id', $ids)->get();
        foreach ($galleries as $gallery) {
            $path = $gallery->image_url;
            if ($path && ! str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            $gallery->delete();
        }
    }

    /**
     * @param  array<int, int|string>  $orderedIds
     */
    protected function syncGalleryOrder(Shop $shop, array $orderedIds): void
    {
        $orderedIds = collect($orderedIds)
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($orderedIds->isEmpty()) {
            return;
        }

        $validIds = $shop->gallery()->whereIn('id', $orderedIds)->pluck('id')->all();

        foreach ($orderedIds as $index => $id) {
            if (! in_array($id, $validIds, true)) {
                continue;
            }
            $shop->gallery()->where('id', $id)->update(['sort_order' => $index]);
        }

        $nextIndex = $orderedIds->count();
        $remaining = $shop->gallery()
            ->whereNotIn('id', $orderedIds)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($remaining as $gallery) {
            $gallery->update(['sort_order' => $nextIndex]);
            $nextIndex++;
        }
    }

    protected function recalculateShopRatingAverage(Shop $shop): void
    {
        $average = $shop->approvedReviews()->avg('rating');
        $shop->update([
            'rating_avg' => $average !== null ? round((float) $average, 2) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatePromotion(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'cta_url' => 'nullable|url|max:2048',
            'banner_url' => 'nullable|string|max:2048',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'banner_remove' => 'nullable|boolean',
            'expiry_date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);
    }

    protected function resolvePromotionBanner(Request $request, ?ShopPromotion $existing): ?string
    {
        if ($request->boolean('banner_remove')) {
            if ($existing?->banner_url) {
                $this->deletePromotionBannerIfLocal($existing->banner_url);
            }

            return null;
        }

        if ($request->hasFile('banner_image') && $request->file('banner_image')->isValid()) {
            if ($existing?->banner_url) {
                $this->deletePromotionBannerIfLocal($existing->banner_url);
            }

            return $request->file('banner_image')->store('shops/promotions', 'public');
        }

        $url = trim((string) $request->input('banner_url', ''));
        if ($url !== '') {
            if ($existing?->banner_url && $existing->banner_url !== $url) {
                $this->deletePromotionBannerIfLocal($existing->banner_url);
            }

            return $url;
        }

        return $existing?->banner_url;
    }

    protected function deletePromotionBannerIfLocal(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
