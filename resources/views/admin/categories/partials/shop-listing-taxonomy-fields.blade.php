@php
    $category = $category ?? null;
    $isRoot = $category ? $category->parent_id === null : empty(old('parent_id', $preselectedParentId ?? null));
@endphp
<div>
    <label for="label_tc" class="block text-xs font-medium text-gray-500 mb-1">Traditional Chinese label (tab / 機種)</label>
    <input type="text" id="label_tc" name="label_tc"
        value="{{ old('label_tc', $category?->label_tc) }}"
        class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400"
        placeholder="e.g. 展覽活動">
    <p class="mt-1 text-xs text-gray-500">Storefront tabs and 機種 filters use this when set; otherwise the English name is shown.</p>
</div>
<div class="{{ $isRoot ? '' : 'hidden' }}" id="shop-listing-tab-field">
    <div class="flex items-start gap-2">
        <input type="hidden" name="show_in_shop_listing_tab" value="0">
        <input type="checkbox" id="show_in_shop_listing_tab" name="show_in_shop_listing_tab" value="1"
            {{ old('show_in_shop_listing_tab', $category?->show_in_shop_listing_tab ?? false) ? 'checked' : '' }}
            class="form-checkbox-admin mt-0.5">
        <div>
            <label for="show_in_shop_listing_tab" class="text-sm text-gray-700 font-medium">Shop listing tab</label>
            <p class="text-xs text-gray-500 mt-0.5">Root categories only. Max {{ \App\Services\Admin\CategoryService::MAX_SHOP_LISTING_TABS }} active tabs on the storefront grid. Drag order on the categories list sets tab order.</p>
        </div>
    </div>
</div>
