@php
    $blogPost = $blogPost ?? null;
    $selectedCategoryIds = collect(old('category_ids', $blogPost ? $blogPost->categories->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)->all();
    $selectedTagIds = collect(old('tag_ids', $blogPost ? $blogPost->tags->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)->all();
    $selectedShopIds = collect(old('shop_ids', $blogPost ? $blogPost->shops->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)->all();
    $promoHighlights = old('promo_highlights', $blogPost ? ($blogPost->promo_highlights ?? []) : []);
    if (is_string($promoHighlights)) {
        $promoHighlights = preg_split('/\r\n|\r|\n/', $promoHighlights) ?: [];
    }
@endphp

<div class="bg-white rounded-xl border border-black/10 p-6 space-y-4 blog-soft-shadow">
    <h3 class="text-lg font-semibold text-[rgba(0,0,0,0.95)]">Frontend display</h3>
    <p class="text-xs text-[#615d59]">Fields used by the public blog listing and article pages (Figma xBird Guide).</p>

    <div>
        <label for="primary_category_id" class="block text-sm font-medium text-gray-700 mb-1">Primary category (card headline)</label>
        <select id="primary_category_id" name="primary_category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            <option value="">— None —</option>
            @foreach($marketplaceCategories as $cat)
                <option value="{{ $cat->id }}" @selected((int) old('primary_category_id', $blogPost?->primary_category_id ?? 0) === $cat->id)>{{ $cat->label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Marketplace categories (機種 filter)</label>
        <div class="rounded-lg border border-gray-300 max-h-40 overflow-y-auto p-2 grid grid-cols-1 gap-1">
            @foreach($marketplaceCategories as $cat)
                <label class="flex items-center gap-2 px-2 py-1 rounded hover:bg-gray-50 cursor-pointer text-sm">
                    <input type="checkbox" name="category_ids[]" value="{{ $cat->id }}"
                        @checked(in_array($cat->id, $selectedCategoryIds, true))
                        class="rounded border-gray-300 text-[#0075de]">
                    <span>{{ $cat->label }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tags (detail shows all; cards show max 2)</label>
        <div class="rounded-lg border border-gray-300 max-h-40 overflow-y-auto p-2 grid grid-cols-1 gap-1">
            @forelse($tags as $tag)
                <label class="flex items-center gap-2 px-2 py-1 rounded hover:bg-gray-50 cursor-pointer text-sm">
                    <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}"
                        @checked(in_array($tag->id, $selectedTagIds, true))
                        class="rounded border-gray-300 text-[#0075de]">
                    <span>{{ $tag->name }}</span>
                </label>
            @empty
                <p class="px-2 py-2 text-xs text-gray-500">No tags yet. Add tags via database seeder or tinker.</p>
            @endforelse
        </div>
    </div>

    <div class="grid grid-cols-1 gap-3">
        <label class="block text-sm font-medium text-gray-700">Promo highlights (max 2, red chips)</label>
        <input type="text" name="promo_highlights[]" value="{{ $promoHighlights[0] ?? '' }}" placeholder="e.g. 9 折起優惠"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
        <input type="text" name="promo_highlights[]" value="{{ $promoHighlights[1] ?? '' }}" placeholder="e.g. 免費送優惠券 (價值$100)"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
    </div>

    <div class="flex flex-col gap-2">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="show_promotion" value="1" @checked(old('show_promotion', $blogPost?->show_promotion ?? true))
                class="rounded border-gray-300 text-[#0075de]">
            <span class="text-sm text-gray-700">Show promotion header &amp; sidebar promo (uncheck for “without promotion” layout)</span>
        </label>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_sponsored" value="1" @checked(old('is_sponsored', $blogPost?->is_sponsored ?? false))
                class="rounded border-gray-300 text-[#0075de]">
            <span class="text-sm text-gray-700">Sponsored (贊助 on listing card)</span>
        </label>
    </div>

    <div>
        <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Ranking sort order</label>
        <input type="number" id="sort_order" name="sort_order" min="0" step="1"
            value="{{ old('sort_order', $blogPost?->sort_order ?? 0) }}"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
        <p class="mt-1 text-xs text-gray-500">Higher values rank first when sort=ranking on the API.</p>
    </div>

    <div>
        <label for="primary_simple_coupon_id" class="block text-sm font-medium text-gray-700 mb-1">Sidebar promo coupon</label>
        <select id="primary_simple_coupon_id" name="primary_simple_coupon_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            <option value="">— First linked coupon —</option>
            @foreach($coupons as $coupon)
                <option value="{{ $coupon->id }}" @selected((int) old('primary_simple_coupon_id', $blogPost?->primary_simple_coupon_id ?? 0) === $coupon->id)>
                    {{ $coupon->title ?: 'Coupon #'.$coupon->id }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="primary_shop_id" class="block text-sm font-medium text-gray-700 mb-1">Primary shop (fallback for sidebar)</label>
        <select id="primary_shop_id" name="primary_shop_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            <option value="">— None —</option>
            @foreach($shops as $shop)
                <option value="{{ $shop->id }}" @selected((int) old('primary_shop_id', $blogPost?->primary_shop_id ?? 0) === $shop->id)>
                    {{ $shop->label }}@if($shop->address) — {{ \Illuminate\Support\Str::limit($shop->address, 40) }}@endif
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Branch locations (分店網絡)</label>
        <div class="rounded-lg border border-gray-300 max-h-44 overflow-y-auto p-2 grid grid-cols-1 gap-1">
            @forelse($shops as $shop)
                <label class="flex items-start gap-2 px-2 py-1 rounded hover:bg-gray-50 cursor-pointer text-sm">
                    <input type="checkbox" name="shop_ids[]" value="{{ $shop->id }}"
                        @checked(in_array($shop->id, $selectedShopIds, true))
                        class="mt-0.5 rounded border-gray-300 text-[#0075de]">
                    <span>
                        <span class="block text-gray-800">{{ $shop->label }}</span>
                        @if($shop->address)
                            <span class="block text-xs text-gray-500">{{ $shop->address }}</span>
                        @endif
                    </span>
                </label>
            @empty
                <p class="px-2 py-2 text-xs text-gray-500">No active shops.</p>
            @endforelse
        </div>
    </div>
</div>
