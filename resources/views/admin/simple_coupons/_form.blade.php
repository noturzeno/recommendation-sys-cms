@if(session('success'))
    <div class="mb-4 p-4 text-sm rounded-lg border border-black/10 bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-4 p-4 text-sm bg-red-50 border-l-4 border-red-500 rounded-r-lg">
        <p class="font-semibold text-red-800 mb-2">Please fix the following errors:</p>
        <ul class="list-disc list-inside text-red-700">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $formAction }}" method="post" class="space-y-6 max-w-4xl">
    @csrf
    @if(strtoupper($formMethod) === 'PUT')
        @method('PUT')
    @endif

    <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-4">Coupon details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Title (optional)</label>
                <input type="text" name="title" value="{{ old('title', $coupon->title) }}"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Short detail (optional)</label>
                <textarea name="short_description" rows="2" maxlength="160"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]"
                    placeholder="Short summary shown in coupon cards (max 160 chars)">{{ old('short_description', $coupon->short_description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Brand / 機種 label (optional)</label>
                <input type="text" name="brand_name" value="{{ old('brand_name', $coupon->brand_name) }}" maxlength="120"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]"
                    placeholder="e.g. 元氣彈珠">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Listing sort order</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', (int) ($coupon->sort_order ?? 0)) }}"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">HIT score (至HIT排序)</label>
                <input type="number" name="hit_score" min="0" value="{{ old('hit_score', (int) ($coupon->hit_score ?? 0)) }}"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            </div>
            <div class="flex items-end">
                <label class="inline-flex items-center gap-2 text-sm text-[rgba(0,0,0,0.95)] pb-2">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" @checked((bool) old('is_featured', $coupon->is_featured))
                        class="rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]">
                    Featured on listing
                </label>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Card CTA type</label>
                <select name="cta_type" class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                    @foreach($ctaTypes ?? \App\Models\SimpleCoupon::ctaTypes() as $ctaType)
                        <option value="{{ $ctaType }}" @selected(old('cta_type', $coupon->cta_type ?? \App\Models\SimpleCoupon::CTA_CLAIM) === $ctaType)>
                            @if($ctaType === \App\Models\SimpleCoupon::CTA_CLAIM) 領取 (claim)
                            @elseif($ctaType === \App\Models\SimpleCoupon::CTA_DISABLED) 已領取 (disabled style)
                            @else External link
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">CTA label override (optional)</label>
                <input type="text" name="cta_label" value="{{ old('cta_label', $coupon->cta_label) }}" maxlength="64"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]"
                    placeholder="Leave blank for default (領取 / 已領取)">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Slug (optional)</label>
                <input type="text" name="slug" value="{{ old('slug', $coupon->slug) }}" pattern="[a-z0-9]+(?:-[a-z0-9]+)*"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 font-mono text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]"
                    placeholder="spring-sale-2026">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Detail URL override (optional)</label>
                <input type="text" name="detail_url" value="{{ old('detail_url', $coupon->detail_url) }}" maxlength="500"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm font-mono focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]"
                    placeholder="/coupons/my-slug or https://…">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Thumbnail image (optional)</label>
                @php
                    $thumbnailValue = old('thumbnail_image', $coupon->thumbnail_image);
                    if (is_string($thumbnailValue)
                        && preg_match('#^https?://(?:127\.0\.0\.1|localhost)(?::\d+)?(/storage/.+)$#i', trim($thumbnailValue), $matches)) {
                        $thumbnailValue = $matches[1];
                    }
                @endphp
                <div class="flex flex-wrap gap-2 items-stretch sm:items-center" data-lfm-field data-simple-thumb-field>
                    <input type="text" name="thumbnail_image" value="{{ $thumbnailValue }}"
                        class="flex-1 min-w-[12rem] rounded-lg border border-black/10 px-3 py-2 text-sm font-mono text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]"
                        placeholder="Path or full image URL" autocomplete="off">
                    <button type="button"
                        class="js-lfm-pick-image inline-flex items-center justify-center px-3 py-2 rounded-lg border border-black/10 bg-white text-xs font-semibold text-[#0075de] hover:bg-[#f2f9ff] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] whitespace-nowrap">
                        File manager
                    </button>
                    <button type="button"
                        class="js-simple-thumb-clear inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border border-red-200 bg-white text-xs font-semibold text-red-700 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400 whitespace-nowrap {{ $thumbnailValue ? '' : 'hidden' }}"
                        title="Delete selected image"
                        aria-label="Delete selected image">
                        <i class="fas fa-trash-alt text-[11px]" aria-hidden="true"></i>
                        <span>Delete</span>
                    </button>
                </div>
                <img src="{{ $thumbnailValue }}"
                    alt=""
                    class="image-src-preview max-h-20 rounded-lg border border-black/10 object-cover mt-2 bg-[#f6f5f4]"
                    style="{{ $thumbnailValue ? '' : 'display: none;' }}"
                    onerror="this.style.display='none'">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Status</label>
                <select name="status"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                    <option value="{{ \App\Models\SimpleCoupon::STATUS_DRAFT }}" @selected(old('status', $coupon->status) === \App\Models\SimpleCoupon::STATUS_DRAFT)>Draft</option>
                    <option value="{{ \App\Models\SimpleCoupon::STATUS_PUBLISHED }}" @selected(old('status', $coupon->status) === \App\Models\SimpleCoupon::STATUS_PUBLISHED)>Published</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Expires at (optional)</label>
                <input type="datetime-local" name="expires_at"
                    value="{{ old('expires_at', $coupon->expires_at ? $coupon->expires_at->format('Y-m-d\TH:i') : '') }}"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Categories</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 rounded-lg border border-black/10 p-3 bg-[#f6f5f4]">
                    @php
                        $selectedCategoryIds = old('category_ids', $coupon->categories->pluck('id')->toArray());
                        if (! is_array($selectedCategoryIds)) {
                            $selectedCategoryIds = [];
                        }
                    @endphp
                    @forelse($categories as $category)
                        <label class="inline-flex items-center gap-2 text-sm text-[rgba(0,0,0,0.95)]">
                            <input type="checkbox" name="category_ids[]" value="{{ $category->id }}"
                                @checked(in_array($category->id, $selectedCategoryIds))
                                class="rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]">
                            <span>{{ $category->label }}</span>
                        </label>
                    @empty
                        <p class="text-sm text-[#a39e98]">No active categories available.</p>
                    @endforelse
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Content HTML</label>
                <textarea id="simpleCouponContentEditor" name="content_html" rows="12" required
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">{{ old('content_html', $coupon->content_html) }}</textarea>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit"
            class="inline-flex items-center px-5 py-2.5 rounded-lg bg-[#0075de] text-white text-sm font-semibold hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
            Save
        </button>
        <a href="{{ route('admin.simple_coupons.index') }}"
            class="inline-flex items-center px-5 py-2.5 rounded-lg border border-black/10 text-sm font-semibold text-[#615d59] hover:bg-[#f6f5f4]">Cancel</a>
    </div>
</form>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
(function () {
    if (typeof tinymce === 'undefined') return;
    var target = document.getElementById('simpleCouponContentEditor');
    if (!target) return;

    tinymce.init({
        target: target,
        height: 360,
        menubar: false,
        toolbar_mode: 'sliding',
        plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen table wordcount help',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright | bullist numlist outdent indent | link image table | removeformat code fullscreen',
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:1.6; }',
        branding: false,
        promotion: false,
        convert_urls: false,
        image_title: true,
        image_description: false,
        image_dimensions: false,
        file_picker_types: 'image',
        file_picker_callback: (typeof window.getTinyMceLfmFilePickerCallback === 'function')
            ? window.getTinyMceLfmFilePickerCallback()
            : undefined
    });
})();

(function () {
    function normalizeThumbnailValue(value) {
        if (typeof value !== 'string') return '';
        var v = value.trim();
        var m = v.match(/^https?:\/\/(?:127\.0\.0\.1|localhost)(?::\d+)?(\/storage\/.+)$/i);
        return m ? m[1] : v;
    }

    function updateThumbUi(fieldWrap) {
        if (!fieldWrap) return;
        var input = fieldWrap.querySelector('input[name="thumbnail_image"]');
        var clearBtn = fieldWrap.querySelector('.js-simple-thumb-clear');
        var img = fieldWrap.querySelector('img.image-src-preview');
        if (input) {
            input.value = normalizeThumbnailValue(input.value);
        }
        var hasValue = !!(input && input.value && input.value.trim() !== '');

        if (clearBtn) clearBtn.classList.toggle('hidden', !hasValue);
        if (img) {
            if (hasValue) {
                img.src = input.value.trim();
                img.style.display = '';
            } else {
                img.removeAttribute('src');
                img.style.display = 'none';
            }
        }
    }

    document.querySelectorAll('[data-simple-thumb-field]').forEach(function (fieldWrap) {
        var input = fieldWrap.querySelector('input[name="thumbnail_image"]');
        var clearBtn = fieldWrap.querySelector('.js-simple-thumb-clear');
        if (!input) return;

        input.addEventListener('input', function () { updateThumbUi(fieldWrap); });
        input.addEventListener('change', function () { updateThumbUi(fieldWrap); });

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                input.value = '';
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
                updateThumbUi(fieldWrap);
            });
        }

        updateThumbUi(fieldWrap);
    });
})();
</script>
@endpush
