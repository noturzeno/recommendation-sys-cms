@php
    $promotion = $promotion ?? null;
    $banner = old('banner_url', $promotion?->banner_url);
    $bannerPreview = $banner
        ? (str_starts_with($banner, 'http') ? $banner : asset('storage/'.$banner))
        : null;
@endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-xs font-medium text-gray-500 mb-1">Title <span class="text-red-500">*</span></label>
        <input type="text" name="title" value="{{ old('title', $promotion?->title) }}" required
            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400"
            placeholder="e.g. PayMe Discount">
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-medium text-gray-500 mb-1">Description</label>
        <textarea name="description" rows="3"
            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400"
            placeholder="Optional promo details shown on shop detail tab">{{ old('description', $promotion?->description) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-medium text-gray-500 mb-1">Purchase / CTA URL</label>
        <input type="url" name="cta_url" value="{{ old('cta_url', $promotion?->cta_url) }}"
            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400"
            placeholder="https://example.com/offer">
        <p class="mt-1 text-xs text-gray-500">Used for sidebar featured offer and promotion cards when no product is featured.</p>
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-medium text-gray-500 mb-1">Banner image</label>
        <input type="file" name="banner_image" accept="image/jpeg,image/png,image/jpg,image/webp"
            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
        <input type="text" name="banner_url" value="{{ old('banner_url', $promotion?->banner_url && str_starts_with($promotion->banner_url, 'http') ? $promotion->banner_url : '') }}"
            class="mt-2 w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400"
            placeholder="Or paste banner URL (https://...)">
        @if($bannerPreview)
            <div class="mt-3 flex items-start gap-3">
                <img src="{{ $bannerPreview }}" alt="" class="w-32 h-20 object-cover rounded-lg border border-gray-200">
                @if($promotion)
                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="hidden" name="banner_remove" value="0">
                        <input type="checkbox" name="banner_remove" value="1" class="form-checkbox-admin">
                        Remove banner
                    </label>
                @endif
            </div>
        @endif
        <p class="mt-1 text-xs text-gray-500">Recommended for Figma 精選優惠 cards. JPEG, PNG, WebP · max 2MB.</p>
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-500 mb-1">Expiry date</label>
        <input type="datetime-local" name="expiry_date"
            value="{{ old('expiry_date', $promotion?->expiry_date?->format('Y-m-d\TH:i')) }}"
            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400">
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-500 mb-1">Sort order</label>
        <input type="number" name="sort_order" min="0" step="1"
            value="{{ old('sort_order', $promotion?->sort_order ?? 0) }}"
            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md focus:ring-1 focus:ring-gray-400">
        <p class="mt-1 text-xs text-gray-500">Higher values appear first in featured promo carousels.</p>
    </div>
    <div class="flex items-center gap-2 pt-6">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1"
            {{ old('is_active', $promotion?->is_active ?? true) ? 'checked' : '' }}
            class="form-checkbox-admin">
        <label class="text-sm text-gray-600">Active</label>
    </div>
</div>
