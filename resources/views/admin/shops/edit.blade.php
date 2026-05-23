@extends('admin.layouts.app')

@section('title', 'Edit Shop')
@section('page-title', 'Edit Shop')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', ['items' => [['label' => 'Shops', 'url' => route('admin.shops.index')], ['label' => 'Edit: ' . $shop->label]]])
    <div class="flex gap-6 mt-4">
    <div class="flex-1 min-w-0 w-full">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Edit Shop</h1>
                <p class="text-sm text-gray-500 mt-0.5">{{ $shop->label }}</p>
            </div>
            <a href="{{ route('admin.shops.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Back to list</a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-md">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div id="validation-errors" class="mb-4 p-4 text-sm bg-red-50 border-l-4 border-red-500 rounded-r-md shadow-sm" role="alert">
                <p class="font-semibold text-red-800 mb-2">Please fix the following errors:</p>
                <ul class="list-disc list-inside space-y-1 text-red-700">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.shops.update', $shop) }}" method="POST" class="space-y-6" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="border border-gray-200 rounded-lg p-4 bg-white">
                <h2 class="text-sm font-medium text-gray-700 mb-4">Gallery images</h2>
                <p class="text-xs text-gray-500 mb-3">Drag to reorder. First image is the main image. JPEG, PNG, WebP · max 2MB each.</p>
                @if($shop->gallery->isNotEmpty())
                    <div id="existing-gallery-sortable" class="flex flex-wrap gap-4 mb-4">
                        @foreach($shop->gallery->sortBy('sort_order') as $gallery)
                            @php
                                $galleryPreview = str_starts_with($gallery->image_url, 'http') ? $gallery->image_url : asset('storage/'.$gallery->image_url);
                            @endphp
                            <div class="gallery-sort-item flex flex-col items-center border border-gray-100 rounded-lg p-2 bg-gray-50/50 cursor-grab active:cursor-grabbing" draggable="true" data-gallery-id="{{ $gallery->id }}">
                                <input type="hidden" name="gallery_order[]" value="{{ $gallery->id }}">
                                <img src="{{ $galleryPreview }}" alt="" class="w-24 h-24 object-cover rounded-lg border border-gray-200 pointer-events-none">
                                <span class="mt-1 text-[10px] text-gray-400 uppercase tracking-wide">Drag</span>
                                @if($loop->first)
                                    <span class="text-[10px] font-medium text-gray-700">Main</span>
                                @endif
                                <label class="mt-1.5 flex items-center gap-1.5 text-xs text-gray-600 cursor-pointer">
                                    <input type="checkbox" name="gallery_remove[]" value="{{ $gallery->id }}" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                    Remove
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif
                <input type="file" name="gallery_images[]" id="gallery_images" multiple accept="image/jpeg,image/png,image/jpg,image/webp"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                <div id="gallery-library-hiddens"></div>
                <button type="button" id="shop-gallery-lfm-add" class="mt-2 text-sm font-semibold text-[#0075de] hover:underline">Add image from file manager</button>
                @if($errors->has('gallery_images') || $errors->has('gallery_images.*'))
                    <p class="mt-1 text-xs text-red-600">{{ $errors->first('gallery_images') ?: $errors->first('gallery_images.*') }}</p>
                @endif
                <p class="text-xs text-gray-500 mt-3 mb-1 hidden" id="gallery-preview-label">New images (preview)</p>
                <div id="gallery-preview" class="flex flex-wrap gap-3 mt-2 hidden"></div>
            </div>
            <div class="border border-gray-200 rounded-lg p-4 bg-white">
                <h2 class="text-sm font-medium text-gray-700 mb-4">Shop details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <div class="md:col-span-2">
                        <label for="category_id" class="block text-xs font-medium text-gray-500 mb-1">Category <span class="text-red-500">*</span></label>
                        <select id="category_id" name="category_id" required
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('category_id') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror">
                            @foreach($formData['categories'] ?? [] as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $formData['category_id_for_display'] ?? $shop->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->label }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        <div class="border border-gray-200 rounded-lg bg-white overflow-hidden w-full mt-4 {{ old('category_id', $formData['category_id_for_display'] ?? $shop->category_id) ? '' : 'hidden' }}" id="category-details-panel-wrap">
                            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                                <h2 class="text-sm font-semibold text-gray-800">Category details</h2>
                            </div>
                            <div id="category-details-panel" class="p-4 min-h-[120px]">
                                <p class="text-sm text-gray-500">Select a category to see sub-categories and filter options.</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="label" class="block text-xs font-medium text-gray-500 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" id="label" name="label" value="{{ old('label', $shop->label) }}" required
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('label') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="e.g. Kiztopia HK">
                        @error('label')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="label_en" class="block text-xs font-medium text-gray-500 mb-1">English subtitle</label>
                        <input type="text" id="label_en" name="label_en" value="{{ old('label_en', $shop->label_en) }}"
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('label_en') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="e.g. Kiztopia">
                        @error('label_en')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="slug" class="block text-xs font-medium text-gray-500 mb-1">Slug (URL)</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $shop->slug) }}"
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('slug') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="e.g. downtown-cafe">
                        @error('slug')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="description" class="block text-xs font-medium text-gray-500 mb-1">Description</label>
                        <textarea id="description" name="description" rows="4"
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('description') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="Product/venue description">{{ old('description', $shop->description) }}</textarea>
                        @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="address" class="block text-xs font-medium text-gray-500 mb-1">Address</label>
                        <input type="text" id="address" name="address" value="{{ old('address', $shop->address) }}"
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('address') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="Street, city">
                        @error('address')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="business_hours" class="block text-xs font-medium text-gray-500 mb-1">Business hours</label>
                        <textarea id="business_hours" name="business_hours" rows="2"
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('business_hours') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="e.g. Mon–Fri 9am–6pm">{{ old('business_hours', $shop->business_hours) }}</textarea>
                        @error('business_hours')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="google_map_url" class="block text-xs font-medium text-gray-500 mb-1">Google Map URL</label>
                        <input type="url" id="google_map_url" name="google_map_url" value="{{ old('google_map_url', $shop->google_map_url) }}"
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('google_map_url') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="https://maps.google.com/...">
                        @error('google_map_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-xs font-medium text-gray-500 mb-1">Phone</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $shop->phone) }}"
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('phone') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="+1234567890">
                        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="rating_avg" class="block text-xs font-medium text-gray-500 mb-1">Rating (0–5)</label>
                        <input type="number" id="rating_avg" name="rating_avg" value="{{ old('rating_avg', $shop->rating_avg) }}" step="0.01" min="0" max="5"
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('rating_avg') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="0–5">
                        <p class="mt-1 text-xs text-gray-500">Auto-updated from approved reviews when moderating reviews; manual edits here are overwritten on the next review save.</p>
                        @error('rating_avg')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="price_range_display" class="block text-xs font-medium text-gray-500 mb-1">Price range (display)</label>
                        <input type="text" id="price_range_display" name="price_range_display" value="{{ old('price_range_display', $shop->price_range_display) }}"
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('price_range_display') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="e.g. RM 12.00 - RM 150.00">
                        @error('price_range_display')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex items-center gap-6 pt-7">
                        <div class="flex items-center gap-2">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $shop->is_active) ? 'checked' : '' }}
                                class="form-checkbox-admin">
                            <label for="is_active" class="text-sm text-gray-600">Active</label>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="hidden" name="is_recommended" value="0">
                            <input type="checkbox" id="is_recommended" name="is_recommended" value="1" {{ old('is_recommended', $shop->is_recommended) ? 'checked' : '' }}
                                class="form-checkbox-admin">
                            <label for="is_recommended" class="text-sm text-gray-600">Recommended</label>
                        </div>
                    </div>
                </div>
            </div>

            @include('admin.shops.partials.listing-card-fields', ['shop' => $shop])

            {{-- Tab content: Details, Important info, Activities --}}
            <div class="border border-gray-200 rounded-lg p-4 bg-white">
                <h2 class="text-sm font-medium text-gray-700 mb-4">Content tabs (frontend)</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <div class="md:col-span-2">
                        <label for="content_details" class="block text-xs font-medium text-gray-500 mb-1">Details (详情)</label>
                        <textarea id="content_details" name="content_details" rows="4"
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('content_details') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="Main description / activity content">{{ old('content_details', $shop->content_details) }}</textarea>
                        @error('content_details')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="content_important_info" class="block text-xs font-medium text-gray-500 mb-1">Important info (须知)</label>
                        <textarea id="content_important_info" name="content_important_info" rows="3"
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('content_important_info') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="Terms, redemption time, notes">{{ old('content_important_info', $shop->content_important_info) }}</textarea>
                        @error('content_important_info')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="content_activities" class="block text-xs font-medium text-gray-500 mb-1">Activities (活动)</label>
                        <textarea id="content_activities" name="content_activities" rows="3"
                            class="w-full px-3 py-2 text-sm border rounded-md focus:ring-1 @error('content_activities') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-gray-400 @enderror"
                            placeholder="Events / activities">{{ old('content_activities', $shop->content_activities) }}</textarea>
                        @error('content_activities')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Products / ticket types (pricing) --}}
            @php
                $productRows = old('products');
                if ($productRows === null) {
                    $productRows = $shop->products->isEmpty()
                        ? [['id' => '', 'name' => '', 'original_price' => '', 'promo_price' => '', 'stock' => '', 'image_url' => '', 'cta_url' => '']]
                        : $shop->products->map(fn ($p) => [
                            'id' => $p->id,
                            'name' => $p->name,
                            'original_price' => $p->original_price,
                            'promo_price' => $p->promo_price,
                            'stock' => $p->stock,
                            'image_url' => $p->image_url,
                            'cta_url' => $p->cta_url,
                            'is_active' => $p->is_active,
                        ])->values()->all();
                }
                $branchRows = old('branches');
                if ($branchRows === null) {
                    $branchRows = $shop->branches->isEmpty()
                        ? [['id' => '', 'label' => '', 'address' => '', 'google_map_url' => '', 'phone' => '']]
                        : $shop->branches->map(fn ($b) => [
                            'id' => $b->id,
                            'label' => $b->label,
                            'address' => $b->address,
                            'google_map_url' => $b->google_map_url,
                            'phone' => $b->phone,
                        ])->values()->all();
                }
            @endphp
            <div class="border border-gray-200 rounded-lg p-4 bg-white">
                <h2 class="text-sm font-medium text-gray-700 mb-4">Products / ticket types (价格)</h2>
                <p class="text-xs text-gray-500 mb-3">Add ticket types or product variants with original price, promo price and stock.</p>
                <div id="products-container" class="space-y-3">
                    @foreach($productRows as $index => $product)
                        <div class="product-row border-b border-gray-100 pb-3 space-y-2">
                            <input type="hidden" name="products[{{ $index }}][id]" value="{{ $product['id'] ?? '' }}">
                            <div class="flex flex-wrap items-end gap-2">
                                <input type="text" name="products[{{ $index }}][name]" value="{{ $product['name'] ?? '' }}" placeholder="Ticket / product name"
                                    class="flex-1 min-w-[120px] px-3 py-2 text-sm border border-gray-200 rounded-md">
                                <input type="number" name="products[{{ $index }}][original_price]" value="{{ $product['original_price'] ?? '' }}" step="0.01" min="0" placeholder="Original"
                                    class="w-24 px-3 py-2 text-sm border border-gray-200 rounded-md">
                                <input type="number" name="products[{{ $index }}][promo_price]" value="{{ $product['promo_price'] ?? '' }}" step="0.01" min="0" placeholder="Promo"
                                    class="w-24 px-3 py-2 text-sm border border-gray-200 rounded-md">
                                <input type="number" name="products[{{ $index }}][stock]" value="{{ $product['stock'] ?? '' }}" min="0" placeholder="Stock"
                                    class="w-20 px-3 py-2 text-sm border border-gray-200 rounded-md">
                            </div>
                            <div class="flex flex-wrap items-end gap-2">
                                <input type="text" name="products[{{ $index }}][image_url]" value="{{ $product['image_url'] ?? '' }}" placeholder="Image URL"
                                    class="product-image-url flex-1 min-w-[160px] px-3 py-2 text-sm border border-gray-200 rounded-md">
                                <button type="button" class="product-image-lfm shrink-0 px-3 py-2 text-xs font-semibold text-[#0075de] border border-[#0075de]/20 rounded-md hover:bg-[#0075de]/5">File manager</button>
                                <input type="url" name="products[{{ $index }}][cta_url]" value="{{ $product['cta_url'] ?? '' }}" placeholder="Purchase URL"
                                    class="flex-1 min-w-[160px] px-3 py-2 text-sm border border-gray-200 rounded-md">
                                <label class="flex items-center gap-2 text-sm text-gray-600 pb-2">
                                    <input type="hidden" name="products[{{ $index }}][is_active]" value="0">
                                    <input type="checkbox" name="products[{{ $index }}][is_active]" value="1"
                                        {{ old('products.'.$index.'.is_active', $product['is_active'] ?? true) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-gray-800 focus:ring-gray-400">
                                    Active
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" id="add-product-row" class="mt-2 text-sm text-gray-600 hover:text-gray-900 border border-gray-200 rounded-md px-3 py-1.5">+ Add row</button>
            </div>

            <div class="border border-gray-200 rounded-lg p-4 bg-white">
                <h2 class="text-sm font-medium text-gray-700 mb-1">Branch network (additional outlets)</h2>
                <p class="text-xs text-gray-500 mb-3">Primary location uses the shop address above. Add extra branches for 分店網絡.</p>
                <div id="branches-container" class="space-y-3">
                    @foreach($branchRows as $index => $branch)
                        <div class="branch-row border-b border-gray-100 pb-3 space-y-2">
                            <input type="hidden" name="branches[{{ $index }}][id]" value="{{ $branch['id'] ?? '' }}">
                            <div class="flex flex-wrap items-end gap-2">
                                <input type="text" name="branches[{{ $index }}][label]" value="{{ $branch['label'] ?? '' }}" placeholder="Branch name"
                                    class="flex-1 min-w-[120px] px-3 py-2 text-sm border border-gray-200 rounded-md">
                                <input type="text" name="branches[{{ $index }}][address]" value="{{ $branch['address'] ?? '' }}" placeholder="Address"
                                    class="flex-1 min-w-[160px] px-3 py-2 text-sm border border-gray-200 rounded-md">
                            </div>
                            <div class="flex flex-wrap items-end gap-2">
                                <input type="url" name="branches[{{ $index }}][google_map_url]" value="{{ $branch['google_map_url'] ?? '' }}" placeholder="Google Map URL"
                                    class="flex-1 min-w-[160px] px-3 py-2 text-sm border border-gray-200 rounded-md">
                                <input type="text" name="branches[{{ $index }}][phone]" value="{{ $branch['phone'] ?? '' }}" placeholder="Phone"
                                    class="w-40 px-3 py-2 text-sm border border-gray-200 rounded-md">
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" id="add-branch-row" class="mt-2 text-sm text-gray-600 hover:text-gray-900 border border-gray-200 rounded-md px-3 py-1.5">+ Add branch</button>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.shops.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-gray-800 rounded-md hover:bg-gray-700">Update shop</button>
            </div>
        </form>
        <div class="mt-4 border-t border-black/10 pt-4">
            <form action="{{ route('admin.shops.destroy', $shop) }}" method="POST" onsubmit="return confirm('Delete this shop?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-semibold text-[#dd5b00] bg-[#fff8f0] border border-[#dd5b00]/25 rounded-md hover:bg-[#dd5b00]/10 focus:outline-none focus:ring-2 focus:ring-[#dd5b00]/30">
                    <i class="fas fa-trash mr-2"></i>Delete Shop
                </button>
            </form>
        </div>
    </div>

    <aside class="w-80 shrink-0">
        <div class="border border-gray-200 rounded-lg bg-white overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                <h2 class="text-sm font-semibold text-gray-800">Summary</h2>
            </div>
            <ul class="divide-y divide-gray-100">
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Gallery images</span>
                    <span class="text-sm font-medium text-gray-900">{{ $shop->gallery_count ?? 0 }}</span>
                </li>
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Promotions</span>
                    <span class="text-sm font-medium text-gray-900">{{ $shop->promotions_count ?? 0 }}</span>
                </li>
                <li class="flex items-center justify-between px-4 py-3">
                    <span class="text-sm text-gray-600">Reviews</span>
                    <span class="text-sm font-medium text-gray-900">{{ $shop->reviews_count ?? 0 }}</span>
                </li>
            </ul>
        </div>
    </aside>
    </div>
</div>

@push('scripts')
<script>
(function() {
    var errEl = document.getElementById('validation-errors');
    if (errEl) {
        errEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
})();
</script>
<script>
(function() {
    var categoryDetails = @json($formData['category_details'] ?? []);
    var selectedOptionIds = @json($formData['selected_option_ids'] ?? []);
    var selectedSubCategoryIds = @json($formData['selected_sub_category_ids'] ?? []);
    var select = document.getElementById('category_id');
    var panel = document.getElementById('category-details-panel');
    var wrapper = document.getElementById('category-details-panel-wrap');

    function getCheckedIds(name) {
        var inputs = panel.querySelectorAll('input[name="' + name + '[]"]:checked');
        return Array.prototype.map.call(inputs, function(inp) { return inp.value; });
    }
    function renderDetails(catId) {
        var hasInputs = panel.querySelectorAll('input[name="option_ids[]"], input[name="sub_category_ids[]"]').length > 0;
        if (hasInputs) {
            selectedOptionIds = getCheckedIds('option_ids');
            selectedSubCategoryIds = getCheckedIds('sub_category_ids');
        }
        var id = String(catId);
        if (!catId || !categoryDetails[id]) {
            panel.innerHTML = '<p class="text-sm text-gray-500">Select a category to see sub-categories and filter options.</p>';
            if (wrapper) wrapper.classList.add('hidden');
            return;
        }
        if (wrapper) wrapper.classList.remove('hidden');
        var d = categoryDetails[id];
        var html = '';
        if (d.sub_categories && d.sub_categories.length) {
            html += '<p class="text-xs font-medium text-gray-500 mb-2">Sub-categories</p>';
            html += '<ul class="mb-4 space-y-2">';
            d.sub_categories.forEach(function(c) {
                var checked = (selectedSubCategoryIds.indexOf(c.id) !== -1 || selectedSubCategoryIds.indexOf(String(c.id)) !== -1) ? ' checked' : '';
                html += '<li class="flex items-center gap-2"><input type="checkbox" name="sub_category_ids[]" value="' + c.id + '" class="form-checkbox-admin rounded border-gray-300"' + checked + '><label class="text-sm text-gray-700">' + escapeHtml(c.label) + '</label></li>';
            });
            html += '</ul>';
        } else {
            html += '<p class="text-xs font-medium text-gray-500 mb-2">Sub-categories</p><p class="text-sm text-gray-400 mb-4">None</p>';
        }
        if (d.groups && d.groups.length) {
            html += '<p class="text-xs font-medium text-gray-500 mb-2">Groups & options</p>';
            html += '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">';
            d.groups.forEach(function(g) {
                html += '<div class="mb-3">';
                html += '<p class="text-sm font-medium text-gray-700 mb-1">' + escapeHtml(g.label) + '</p>';
                if (g.options && g.options.length) {
                    html += '<ul class="pl-3 space-y-2">';
                    g.options.forEach(function(o) {
                        var checked = (selectedOptionIds.indexOf(o.id) !== -1 || selectedOptionIds.indexOf(String(o.id)) !== -1) ? ' checked' : '';
                        html += '<li class="flex items-center gap-2"><input type="checkbox" name="option_ids[]" value="' + o.id + '" class="form-checkbox-admin rounded border-gray-300"' + checked + '><label class="text-xs text-gray-600">' + escapeHtml(o.label) + '</label></li>';
                    });
                    html += '</ul>';
                } else {
                    html += '<p class="text-xs text-gray-400">No options</p>';
                }
                html += '</div>';
            });
            html += '</div>';
        } else {
            html += '<p class="text-xs font-medium text-gray-500 mb-2">Groups & options</p><p class="text-sm text-gray-400">None</p>';
        }
        panel.innerHTML = html;
    }
    function escapeHtml(s) {
        var div = document.createElement('div');
        div.textContent = s;
        return div.innerHTML;
    }
    select.addEventListener('change', function() { renderDetails(this.value); });
    if (select.value) renderDetails(select.value);

    var galleryInput = document.getElementById('gallery_images');
    var galleryPreview = document.getElementById('gallery-preview');
    var galleryPreviewLabel = document.getElementById('gallery-preview-label');
    var galleryLibraryHiddens = document.getElementById('gallery-library-hiddens');
    var galleryPreviewUrls = [];
    var selectedGalleryFiles = [];
    var galleryLibraryUrls = [];
    function rebuildGalleryInputFiles() {
        var dt = new DataTransfer();
        selectedGalleryFiles.forEach(function(f) { dt.items.add(f); });
        galleryInput.files = dt.files;
    }
    function syncGalleryLibraryHiddens() {
        if (!galleryLibraryHiddens) return;
        galleryLibraryHiddens.innerHTML = '';
        galleryLibraryUrls.forEach(function(u) {
            var h = document.createElement('input');
            h.type = 'hidden';
            h.name = 'gallery_image_urls[]';
            h.value = u;
            galleryLibraryHiddens.appendChild(h);
        });
    }
    function renderGalleryPreview() {
        galleryPreviewUrls.forEach(function(url) { URL.revokeObjectURL(url); });
        galleryPreviewUrls = [];
        galleryPreview.innerHTML = '';
        var totalSlots = selectedGalleryFiles.length + galleryLibraryUrls.length;
        if (totalSlots > 0) {
            selectedGalleryFiles.forEach(function(file, i) {
                if (!file.type.match(/^image\/(jpeg|png|webp|jpg)$/)) return;
                var url = URL.createObjectURL(file);
                galleryPreviewUrls.push(url);
                var wrap = document.createElement('div');
                wrap.className = 'relative group';
                var mainBadge = i === 0 && galleryLibraryUrls.length === 0 ? '<span class="absolute bottom-0 left-0 right-0 text-center text-[10px] bg-gray-800 text-white rounded-b-lg py-0.5">Main</span>' : '';
                wrap.innerHTML = '<img src="' + url + '" alt="" class="w-20 h-20 object-cover rounded-lg border border-gray-200">' + mainBadge +
                    '<button type="button" class="gallery-remove-file absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-red-500 text-white text-xs flex items-center justify-center hover:bg-red-600 shadow border border-white" data-index="' + i + '" aria-label="Remove">&times;</button>';
                galleryPreview.appendChild(wrap);
            });
            galleryLibraryUrls.forEach(function(libUrl, li) {
                var wrap = document.createElement('div');
                wrap.className = 'relative group';
                var gidx = selectedGalleryFiles.length + li;
                var mainBadge = gidx === 0 ? '<span class="absolute bottom-0 left-0 right-0 text-center text-[10px] bg-gray-800 text-white rounded-b-lg py-0.5">Main</span>' : '';
                wrap.innerHTML = '<img src="' + libUrl + '" alt="" class="w-20 h-20 object-cover rounded-lg border border-gray-200">' + mainBadge +
                    '<button type="button" class="gallery-remove-lib absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-red-500 text-white text-xs flex items-center justify-center hover:bg-red-600 shadow border border-white" data-lib-index="' + li + '" aria-label="Remove">&times;</button>';
                galleryPreview.appendChild(wrap);
            });
            galleryPreview.querySelectorAll('.gallery-remove-file').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var idx = parseInt(this.getAttribute('data-index'), 10);
                    selectedGalleryFiles.splice(idx, 1);
                    rebuildGalleryInputFiles();
                    renderGalleryPreview();
                });
            });
            galleryPreview.querySelectorAll('.gallery-remove-lib').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var idx = parseInt(this.getAttribute('data-lib-index'), 10);
                    galleryLibraryUrls.splice(idx, 1);
                    syncGalleryLibraryHiddens();
                    renderGalleryPreview();
                });
            });
            syncGalleryLibraryHiddens();
            galleryPreview.classList.remove('hidden');
            if (galleryPreviewLabel) galleryPreviewLabel.classList.remove('hidden');
        } else {
            syncGalleryLibraryHiddens();
            galleryPreview.classList.add('hidden');
            if (galleryPreviewLabel) galleryPreviewLabel.classList.add('hidden');
        }
    }
    var shopGalLfm = document.getElementById('shop-gallery-lfm-add');
    if (shopGalLfm && typeof window.openAdminLfmImagePicker === 'function') {
        shopGalLfm.addEventListener('click', function() {
            window.openAdminLfmImagePicker(function(url) {
                galleryLibraryUrls.push(url);
                renderGalleryPreview();
            });
        });
    }
    if (galleryInput && galleryPreview) {
        galleryInput.addEventListener('change', function() {
            selectedGalleryFiles = [];
            var files = this.files;
            for (var i = 0; i < (files ? files.length : 0); i++) {
                if (files[i].type.match(/^image\/(jpeg|png|webp|jpg)$/)) selectedGalleryFiles.push(files[i]);
            }
            rebuildGalleryInputFiles();
            renderGalleryPreview();
        });
    }

    var gallerySortable = document.getElementById('existing-gallery-sortable');
    if (gallerySortable) {
        var dragItem = null;
        gallerySortable.addEventListener('dragstart', function(e) {
            var item = e.target.closest('.gallery-sort-item');
            if (!item) return;
            dragItem = item;
            item.classList.add('opacity-60');
            e.dataTransfer.effectAllowed = 'move';
        });
        gallerySortable.addEventListener('dragend', function() {
            if (dragItem) dragItem.classList.remove('opacity-60');
            dragItem = null;
        });
        gallerySortable.addEventListener('dragover', function(e) {
            e.preventDefault();
            var target = e.target.closest('.gallery-sort-item');
            if (!target || !dragItem || target === dragItem) return;
            var rect = target.getBoundingClientRect();
            var after = e.clientX > rect.left + rect.width / 2;
            if (after) {
                target.after(dragItem);
            } else {
                target.before(dragItem);
            }
        });
    }

    var productsContainer = document.getElementById('products-container');
    if (productsContainer && typeof window.openAdminLfmImagePicker === 'function') {
        productsContainer.addEventListener('click', function(e) {
            var btn = e.target.closest('.product-image-lfm');
            if (!btn) return;
            e.preventDefault();
            var row = btn.closest('.product-row');
            var input = row ? row.querySelector('.product-image-url') : null;
            if (!input) return;
            window.openAdminLfmImagePicker(function(url) {
                input.value = url;
            });
        });
    }
    var addProductBtn = document.getElementById('add-product-row');
    if (productsContainer && addProductBtn) {
        var nextIndex = productsContainer.querySelectorAll('.product-row').length;
        addProductBtn.addEventListener('click', function() {
            var div = document.createElement('div');
            div.className = 'product-row border-b border-gray-100 pb-3 space-y-2';
            div.innerHTML =
                '<input type="hidden" name="products[' + nextIndex + '][id]" value="">' +
                '<div class="flex flex-wrap items-end gap-2">' +
                '<input type="text" name="products[' + nextIndex + '][name]" placeholder="Ticket / product name" class="flex-1 min-w-[120px] px-3 py-2 text-sm border border-gray-200 rounded-md">' +
                '<input type="number" name="products[' + nextIndex + '][original_price]" step="0.01" min="0" placeholder="Original" class="w-24 px-3 py-2 text-sm border border-gray-200 rounded-md">' +
                '<input type="number" name="products[' + nextIndex + '][promo_price]" step="0.01" min="0" placeholder="Promo" class="w-24 px-3 py-2 text-sm border border-gray-200 rounded-md">' +
                '<input type="number" name="products[' + nextIndex + '][stock]" min="0" placeholder="Stock" class="w-20 px-3 py-2 text-sm border border-gray-200 rounded-md">' +
                '</div>' +
                '<div class="flex flex-wrap items-end gap-2">' +
                '<input type="text" name="products[' + nextIndex + '][image_url]" placeholder="Image URL" class="product-image-url flex-1 min-w-[160px] px-3 py-2 text-sm border border-gray-200 rounded-md">' +
                '<button type="button" class="product-image-lfm shrink-0 px-3 py-2 text-xs font-semibold text-[#0075de] border border-[#0075de]/20 rounded-md hover:bg-[#0075de]/5">File manager</button>' +
                '<input type="url" name="products[' + nextIndex + '][cta_url]" placeholder="Purchase URL" class="flex-1 min-w-[160px] px-3 py-2 text-sm border border-gray-200 rounded-md">' +
                '<label class="flex items-center gap-2 text-sm text-gray-600 pb-2"><input type="hidden" name="products[' + nextIndex + '][is_active]" value="0"><input type="checkbox" name="products[' + nextIndex + '][is_active]" value="1" checked class="rounded border-gray-300 text-gray-800 focus:ring-gray-400"> Active</label>' +
                '</div>';
            productsContainer.appendChild(div);
            nextIndex++;
        });
    }

    var branchesContainer = document.getElementById('branches-container');
    var addBranchBtn = document.getElementById('add-branch-row');
    if (branchesContainer && addBranchBtn) {
        var nextBranchIndex = branchesContainer.querySelectorAll('.branch-row').length;
        addBranchBtn.addEventListener('click', function() {
            var div = document.createElement('div');
            div.className = 'branch-row border-b border-gray-100 pb-3 space-y-2';
            div.innerHTML =
                '<input type="hidden" name="branches[' + nextBranchIndex + '][id]" value="">' +
                '<div class="flex flex-wrap items-end gap-2">' +
                '<input type="text" name="branches[' + nextBranchIndex + '][label]" placeholder="Branch name" class="flex-1 min-w-[120px] px-3 py-2 text-sm border border-gray-200 rounded-md">' +
                '<input type="text" name="branches[' + nextBranchIndex + '][address]" placeholder="Address" class="flex-1 min-w-[160px] px-3 py-2 text-sm border border-gray-200 rounded-md">' +
                '</div>' +
                '<div class="flex flex-wrap items-end gap-2">' +
                '<input type="url" name="branches[' + nextBranchIndex + '][google_map_url]" placeholder="Google Map URL" class="flex-1 min-w-[160px] px-3 py-2 text-sm border border-gray-200 rounded-md">' +
                '<input type="text" name="branches[' + nextBranchIndex + '][phone]" placeholder="Phone" class="w-40 px-3 py-2 text-sm border border-gray-200 rounded-md">' +
                '</div>';
            branchesContainer.appendChild(div);
            nextBranchIndex++;
        });
    }
})();
</script>
@endpush
@endsection
