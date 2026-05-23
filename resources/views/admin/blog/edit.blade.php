@extends('admin.layouts.app')

@section('title', 'Edit Blog Post')

@section('content')
<div class="p-6 blog-admin-page">
    <div class="max-w-7xl mx-auto space-y-6">
    <div class="z-40 bg-white rounded-xl border border-black/10 px-6 py-5 blog-soft-shadow">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px]">Edit Blog Post</h1>
                <p class="text-[#615d59] mt-1">{{ $blogPost->title_en ?: $blogPost->title_tc ?: '—' }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.content.blog-posts.show', $blogPost) }}" class="text-[#615d59] hover:text-[rgba(0,0,0,0.95)]">View</a>
                <a href="{{ route('admin.content.blog-posts.index') }}" class="text-[#615d59] hover:text-[rgba(0,0,0,0.95)]">← Back to list</a>
            </div>
        </div>
    </div>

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

    <form action="{{ route('admin.content.blog-posts.update', $blogPost) }}" method="post" id="blogPostForm" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('put')

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <div class="md:col-span-8 space-y-6">
                <div class="bg-white rounded-xl border border-black/10 p-6 blog-soft-shadow">
                    <label for="title" class="block text-sm font-medium text-[#31302e] mb-1">Title <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $blogPost->title_en ?: $blogPost->title_tc) }}" required
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                    <div class="mt-4">
                        <label for="slug" class="block text-sm font-medium text-[#31302e] mb-1">Slug (URL)</label>
                        <div class="relative">
                            <input type="text" id="slug" name="slug" value="{{ old('slug', $blogPost->slug) }}"
                                class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] pr-10">
                            <span id="slug-status" class="absolute right-3 top-1/2 -translate-y-1/2 text-sm hidden" aria-live="polite"></span>
                        </div>
                        <p id="slug-message" class="mt-1 text-xs text-[#615d59] hidden"></p>
                    </div>
                </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 blog-soft-shadow">
            <h3 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-4">Excerpt</h3>
            <div>
                <label for="excerpt" class="block text-sm font-medium text-[#31302e] mb-1">Excerpt</label>
                <textarea id="excerpt" name="excerpt" rows="3" class="w-full px-3 py-2 border border-[#dddddd] rounded-md">{{ old('excerpt', $blogPost->excerpt_en ?: $blogPost->excerpt_tc) }}</textarea>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-black/10 overflow-hidden blog-soft-shadow">
            <div class="border-b border-black/10 bg-[#f6f5f4] px-6 py-4">
                <h3 class="text-lg font-semibold text-[rgba(0,0,0,0.95)]">Content (HTML)</h3>
            </div>
            <div class="p-6">
                <label for="content" class="block text-sm font-medium text-[#31302e] mb-2">Content</label>
                <textarea id="content" name="content" rows="16" class="w-full px-3 py-2 border border-[#dddddd] rounded-md">{{ old('content', $blogPost->content_en ?: $blogPost->content_tc) }}</textarea>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.content.blog-posts.index') }}" class="px-6 py-2 bg-black/5 text-[rgba(0,0,0,0.95)] font-semibold rounded-md border border-black/10 hover:bg-black/10">Cancel</a>
            <button type="button" id="blog-preview-btn" class="px-6 py-2 bg-white border border-black/10 text-[#31302e] rounded-md hover:bg-[#f6f5f4]">
                <i class="fas fa-eye mr-2"></i>Preview
            </button>
            <button type="submit" id="blog-submit-btn" class="px-6 py-2 bg-[#0075de] text-white font-semibold rounded-md hover:bg-[#005bab] disabled:opacity-50 disabled:cursor-not-allowed" {{ $errors->any() ? 'disabled' : '' }}>
                <i class="fas fa-save mr-2"></i>Update Post
            </button>
        </div>
            </div>

            <div class="md:col-span-4">
                <div class="sticky top-6 max-h-[calc(100vh-6rem)] overflow-y-auto space-y-6">
                <div class="bg-white rounded-xl border border-black/10 p-6 space-y-4 blog-soft-shadow">
                    <h3 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-4">Basic info</h3>
                    <div>
                        <label for="blog_category_id" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select id="blog_category_id" name="blog_category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                            <option value="">— None —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('blog_category_id', $blogPost->blog_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name_en }}</option>
                            @endforeach
                        </select>
                    </div>
                    @php
                        $selectedCouponIds = collect(old('coupon_ids', $blogPost->simpleCoupons->pluck('id')->all()))
                            ->map(fn ($id) => (int) $id)
                            ->all();
                    @endphp
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Coupons</label>
                        <div class="rounded-lg border border-gray-300 bg-gray-50/60">
                            <div class="p-2 border-b border-gray-200">
                                <input type="text" data-coupon-search-input placeholder="Search coupons..."
                                    class="w-full px-2.5 py-1.5 text-xs border border-gray-300 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                            </div>
                            <div class="max-h-44 overflow-y-auto p-2 grid grid-cols-1 gap-1.5">
                                @forelse($coupons as $coupon)
                                    <label class="flex items-start gap-2 rounded-md px-2 py-1.5 hover:bg-white cursor-pointer transition-colors" data-coupon-option>
                                        <input type="checkbox" name="coupon_ids[]" value="{{ $coupon->id }}"
                                            @checked(in_array($coupon->id, $selectedCouponIds, true))
                                            class="mt-0.5 rounded border-gray-300 text-[#0075de] focus:ring-[#097fe8]">
                                        <span class="text-sm text-gray-700 leading-snug" data-coupon-option-label>{{ $coupon->title ?: 'Untitled coupon #'.$coupon->id }}</span>
                                    </label>
                                @empty
                                    <p class="px-2 py-2 text-xs text-gray-500">No coupons available.</p>
                                @endforelse
                                <p class="px-2 py-2 text-xs text-gray-500 hidden" data-coupon-no-result>No matching coupons.</p>
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">You can select multiple coupons.</p>
                    </div>
                    @include('admin.blog.partials.frontend_fields', ['blogPost' => $blogPost])
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="draft" {{ old('status', $blogPost->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $blogPost->status) === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="archived" {{ old('status', $blogPost->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $blogPost->is_featured) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                        <span class="text-sm text-gray-700">Featured (著數優惠 badge on listing)</span>
                    </label>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Card/thumbnail image</label>
                        <p class="text-xs text-gray-500 mb-1">JPEG, PNG, WebP · max 2MB · <button type="button" id="card_lfm_pick" class="text-[#0075de] font-semibold hover:underline">Choose from file manager</button></p>
                        <input type="hidden" name="image_url" id="image_url" value="{{ old('image_url', $blogPost->image_url) }}">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-orange-400 transition-colors {{ (old('image_url', $blogPost->image_url) && !$errors->has('image_url')) ? 'hidden' : '' }}" id="card_upload_area">
                            <div id="card_upload_default">
                                <p class="text-gray-600 text-sm mb-2">Drop or <span class="text-orange-500 cursor-pointer hover:underline font-medium" id="card_browse">browse</span></p>
                                <input type="file" id="card_image_file" name="card_image" accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden">
                            </div>
                            <div id="card_preview_wrap" class="hidden">
                                <div class="relative inline-block">
                                    <img id="card_preview_img" src="" alt="Preview" class="w-20 h-20 object-cover rounded-lg border border-gray-300">
                                    <button type="button" id="card_remove" class="absolute -top-1 -right-1 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600" title="Remove"><i class="fas fa-times"></i></button>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">Click × to remove</p>
                            </div>
                        </div>
                        @if(old('image_url', $blogPost->image_url))
                        <div id="card_existing_wrap" class="mt-2 relative inline-block">
                            <div class="relative">
                                <img src="{{ old('image_url', $blogPost->image_url) }}" alt="Current" class="w-20 h-20 object-cover rounded-lg border border-gray-300" onerror="this.parentElement.parentElement.parentElement.style.display='none'">
                                <button type="button" id="card_remove_existing" class="absolute -top-1 -right-1 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600" title="Remove"><i class="fas fa-times"></i></button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Current image</p>
                        </div>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hero/featured image</label>
                        <p class="text-xs text-gray-500 mb-1">JPEG, PNG, WebP · max 2MB · <button type="button" id="hero_lfm_pick" class="text-[#0075de] font-semibold hover:underline">Choose from file manager</button></p>
                        <input type="hidden" name="featured_image_url" id="featured_image_url" value="{{ old('featured_image_url', $blogPost->featured_image_url) }}">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-orange-400 transition-colors {{ (old('featured_image_url', $blogPost->featured_image_url) && !$errors->has('featured_image_url')) ? 'hidden' : '' }}" id="hero_upload_area">
                            <div id="hero_upload_default">
                                <p class="text-gray-600 text-sm mb-2">Drop or <span class="text-orange-500 cursor-pointer hover:underline font-medium" id="hero_browse">browse</span></p>
                                <input type="file" id="hero_image_file" name="featured_image" accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden">
                            </div>
                            <div id="hero_preview_wrap" class="hidden">
                                <div class="relative inline-block">
                                    <img id="hero_preview_img" src="" alt="Preview" class="w-20 h-20 object-cover rounded-lg border border-gray-300">
                                    <button type="button" id="hero_remove" class="absolute -top-1 -right-1 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600" title="Remove"><i class="fas fa-times"></i></button>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">Click × to remove</p>
                            </div>
                        </div>
                        @if(old('featured_image_url', $blogPost->featured_image_url))
                        <div id="hero_existing_wrap" class="mt-2 relative inline-block">
                            <div class="relative">
                                <img src="{{ old('featured_image_url', $blogPost->featured_image_url) }}" alt="Current" class="w-20 h-20 object-cover rounded-lg border border-gray-300" onerror="this.parentElement.parentElement.parentElement.style.display='none'">
                                <button type="button" id="hero_remove_existing" class="absolute -top-1 -right-1 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600" title="Remove"><i class="fas fa-times"></i></button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Current image</p>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-black/10 p-6 blog-soft-shadow">
                    <h3 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-4">SEO (optional)</h3>
                    <div class="space-y-4">
                        <div>
                            <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-1">Meta title</label>
                            <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $blogPost->meta_title_en ?: $blogPost->meta_title_tc) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-1">Meta description</label>
                            <textarea id="meta_description" name="meta_description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg">{{ old('meta_description', $blogPost->meta_description_en ?: $blogPost->meta_description_tc) }}</textarea>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </form>
</div>
</div>

@push('styles')
<style>
    .blog-admin-page {
        color: rgba(0, 0, 0, 0.95);
    }

    .blog-soft-shadow {
        box-shadow: rgba(0, 0, 0, 0.04) 0px 4px 18px,
                    rgba(0, 0, 0, 0.027) 0px 2.025px 7.84688px,
                    rgba(0, 0, 0, 0.02) 0px 0.8px 2.925px,
                    rgba(0, 0, 0, 0.01) 0px 0.175px 1.04062px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    tinymce.init({
        selector: '#content',
        height: 400,
        menubar: 'file edit view insert format tools table help',
        toolbar_mode: 'sliding',
        plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table wordcount help',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media table | hr blockquote | removeformat code fullscreen help',
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:1.6; }',
        branding: false,
        promotion: false,
        file_picker_types: 'image media file',
        file_picker_callback: typeof window.getTinyMceLfmFilePickerCallback === 'function' ? window.getTinyMceLfmFilePickerCallback() : undefined
    });
    document.getElementById('blogPostForm').addEventListener('submit', function() {
        if (typeof tinymce !== 'undefined') tinymce.triggerSave();
    });

    // Preview: submit form in new tab so session is set in same tab as redirect (no "no preview data")
    var previewEditUrl = '{{ route("admin.content.blog-posts.preview.edit", $blogPost) }}';
    document.getElementById('blog-preview-btn').addEventListener('click', function() {
        if (typeof tinymce !== 'undefined') tinymce.triggerSave();
        var form = document.getElementById('blogPostForm');
        var methodInput = form.querySelector('input[name="_method"]');
        if (methodInput) { methodInput.disabled = true; }
        var origAction = form.action;
        var origTarget = form.target || '';
        form.action = previewEditUrl;
        form.target = '_blank';
        form.submit();
        form.action = origAction;
        form.target = origTarget;
        if (methodInput) { methodInput.disabled = false; }
    });

    // Live slug uniqueness check (exclude current post)
    var slugCheckTimeout;
    var slugInput = document.getElementById('slug');
    var slugStatus = document.getElementById('slug-status');
    var slugMessage = document.getElementById('slug-message');
    var slugCheckUrl = '{{ route("admin.content.blog-posts.check-slug") }}';
    var slugExcludeId = '{{ $blogPost->id }}';

    function slugFromValue(val) {
        return val.trim().toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9\-_]/g, '');
    }

    function checkSlugLive() {
        var raw = slugInput.value;
        var slug = slugFromValue(raw);
        slugStatus.classList.add('hidden');
        slugMessage.classList.add('hidden');
        if (!slug) {
            slugMessage.textContent = 'Leave empty to auto-generate from title.';
            slugMessage.classList.remove('hidden');
            return;
        }
        slugStatus.textContent = '…';
        slugStatus.classList.remove('hidden');
        slugStatus.classList.remove('text-green-600', 'text-red-600');
        fetch(slugCheckUrl + '?slug=' + encodeURIComponent(raw) + '&exclude_id=' + slugExcludeId + '&_=' + Date.now(), {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            slugMessage.textContent = data.message || '';
            slugMessage.classList.remove('hidden', 'text-red-600');
            if (data.available) {
                slugStatus.innerHTML = '<i class="fas fa-check-circle text-green-600"></i>';
                slugStatus.classList.add('text-green-600');
                slugTaken = false;
            } else {
                slugStatus.innerHTML = '<i class="fas fa-times-circle text-red-600"></i>';
                slugStatus.classList.add('text-red-600');
                slugMessage.classList.add('text-red-600');
                slugTaken = true;
            }
            slugStatus.classList.remove('hidden');
            updateSubmitButton();
        })
        .catch(function() {
            slugStatus.classList.add('hidden');
            slugMessage.textContent = 'Could not check slug.';
            slugMessage.classList.remove('hidden');
        });
    }

    slugInput.addEventListener('input', function() {
        clearTimeout(slugCheckTimeout);
        slugCheckTimeout = setTimeout(checkSlugLive, 400);
    });
    slugInput.addEventListener('blur', function() {
        clearTimeout(slugCheckTimeout);
        if (slugFromValue(slugInput.value)) checkSlugLive();
    });
    if (slugFromValue(slugInput.value)) checkSlugLive();

    // Disable submit when validation failed or slug is taken; re-enable when user edits or slug becomes available
    var submitBtn = document.getElementById('blog-submit-btn');
    var slugTaken = false;
    var disableBecauseErrors = {{ $errors->any() ? 'true' : 'false' }};

    function updateSubmitButton() {
        submitBtn.disabled = disableBecauseErrors || slugTaken;
    }

    slugInput.addEventListener('input', function() {
        if (!slugFromValue(slugInput.value)) { slugTaken = false; updateSubmitButton(); }
    });

    document.getElementById('blogPostForm').addEventListener('input', function() { disableBecauseErrors = false; updateSubmitButton(); });
    document.getElementById('blogPostForm').addEventListener('change', function() { disableBecauseErrors = false; updateSubmitButton(); });

    // Card image: single-file upload with preview and remove
    var cardSelectedFile = null;
    var cardPreviewUrl = null;
    var cardInput = document.getElementById('card_image_file');
    var cardArea = document.getElementById('card_upload_area');
    var cardDefault = document.getElementById('card_upload_default');
    var cardPreviewWrap = document.getElementById('card_preview_wrap');
    var cardPreviewImg = document.getElementById('card_preview_img');
    var cardUrlHidden = document.getElementById('image_url');

    function cardRenderPreview() {
        if (cardPreviewUrl) URL.revokeObjectURL(cardPreviewUrl);
        cardPreviewUrl = null;
        if (cardSelectedFile) {
            cardPreviewUrl = URL.createObjectURL(cardSelectedFile);
            cardPreviewImg.src = cardPreviewUrl;
            cardDefault.classList.add('hidden');
            cardPreviewWrap.classList.remove('hidden');
        } else if (cardUrlHidden && cardUrlHidden.value) {
            cardPreviewImg.src = cardUrlHidden.value;
            cardDefault.classList.add('hidden');
            cardPreviewWrap.classList.remove('hidden');
            var dtc = new DataTransfer();
            cardInput.files = dtc.files;
        } else {
            cardDefault.classList.remove('hidden');
            cardPreviewWrap.classList.add('hidden');
            var dt = new DataTransfer();
            cardInput.files = dt.files;
        }
    }
    cardInput.addEventListener('change', function() {
        var f = this.files && this.files[0];
        cardSelectedFile = (f && /^image\/(jpeg|png|webp|jpg)$/i.test(f.type)) ? f : null;
        if (cardSelectedFile && cardUrlHidden) cardUrlHidden.value = '';
        cardRenderPreview();
    });
    document.getElementById('card_browse').addEventListener('click', function() { cardInput.click(); });
    document.getElementById('card_remove').addEventListener('click', function() {
        cardSelectedFile = null;
        if (cardUrlHidden) cardUrlHidden.value = '';
        cardRenderPreview();
    });
    var cardLfmBtn = document.getElementById('card_lfm_pick');
    if (cardLfmBtn && typeof window.openAdminLfmImagePicker === 'function') {
        cardLfmBtn.addEventListener('click', function () {
            window.openAdminLfmImagePicker(function (url) {
                cardSelectedFile = null;
                if (cardUrlHidden) cardUrlHidden.value = url;
                var dt0 = new DataTransfer();
                cardInput.files = dt0.files;
                if (cardExistingWrap) cardExistingWrap.style.display = 'none';
                cardArea.classList.remove('hidden');
                cardDefault.classList.add('hidden');
                cardPreviewWrap.classList.remove('hidden');
                cardPreviewImg.src = url;
            });
        });
    }
    var cardExistingWrap = document.getElementById('card_existing_wrap');
    if (cardExistingWrap) {
        document.getElementById('card_remove_existing').addEventListener('click', function() {
            if (cardUrlHidden) cardUrlHidden.value = '';
            cardExistingWrap.style.display = 'none';
            cardArea.classList.remove('hidden');
        });
    }
    cardArea.addEventListener('dragover', function(e) { e.preventDefault(); e.stopPropagation(); });
    cardArea.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var f = e.dataTransfer.files && e.dataTransfer.files[0];
        if (f && /^image\/(jpeg|png|webp|jpg)$/i.test(f.type)) {
            cardSelectedFile = f;
            var dt = new DataTransfer();
            dt.items.add(f);
            cardInput.files = dt.files;
            cardRenderPreview();
        }
    });

    // Hero image: same pattern
    var heroSelectedFile = null;
    var heroPreviewUrl = null;
    var heroInput = document.getElementById('hero_image_file');
    var heroArea = document.getElementById('hero_upload_area');
    var heroDefault = document.getElementById('hero_upload_default');
    var heroPreviewWrap = document.getElementById('hero_preview_wrap');
    var heroPreviewImg = document.getElementById('hero_preview_img');
    var heroUrlHidden = document.getElementById('featured_image_url');

    function heroRenderPreview() {
        if (heroPreviewUrl) URL.revokeObjectURL(heroPreviewUrl);
        heroPreviewUrl = null;
        if (heroSelectedFile) {
            heroPreviewUrl = URL.createObjectURL(heroSelectedFile);
            heroPreviewImg.src = heroPreviewUrl;
            heroDefault.classList.add('hidden');
            heroPreviewWrap.classList.remove('hidden');
        } else if (heroUrlHidden && heroUrlHidden.value) {
            heroPreviewImg.src = heroUrlHidden.value;
            heroDefault.classList.add('hidden');
            heroPreviewWrap.classList.remove('hidden');
            var dth = new DataTransfer();
            heroInput.files = dth.files;
        } else {
            heroDefault.classList.remove('hidden');
            heroPreviewWrap.classList.add('hidden');
            var dt = new DataTransfer();
            heroInput.files = dt.files;
        }
    }
    heroInput.addEventListener('change', function() {
        var f = this.files && this.files[0];
        heroSelectedFile = (f && /^image\/(jpeg|png|webp|jpg)$/i.test(f.type)) ? f : null;
        if (heroSelectedFile && heroUrlHidden) heroUrlHidden.value = '';
        heroRenderPreview();
    });
    document.getElementById('hero_browse').addEventListener('click', function() { heroInput.click(); });
    document.getElementById('hero_remove').addEventListener('click', function() {
        heroSelectedFile = null;
        if (heroUrlHidden) heroUrlHidden.value = '';
        heroRenderPreview();
    });
    var heroLfmBtn = document.getElementById('hero_lfm_pick');
    if (heroLfmBtn && typeof window.openAdminLfmImagePicker === 'function') {
        heroLfmBtn.addEventListener('click', function () {
            window.openAdminLfmImagePicker(function (url) {
                heroSelectedFile = null;
                if (heroUrlHidden) heroUrlHidden.value = url;
                var dt1 = new DataTransfer();
                heroInput.files = dt1.files;
                if (heroExistingWrap) heroExistingWrap.style.display = 'none';
                heroArea.classList.remove('hidden');
                heroDefault.classList.add('hidden');
                heroPreviewWrap.classList.remove('hidden');
                heroPreviewImg.src = url;
            });
        });
    }
    var heroExistingWrap = document.getElementById('hero_existing_wrap');
    if (heroExistingWrap) {
        document.getElementById('hero_remove_existing').addEventListener('click', function() {
            if (heroUrlHidden) heroUrlHidden.value = '';
            heroExistingWrap.style.display = 'none';
            heroArea.classList.remove('hidden');
        });
    }
    heroArea.addEventListener('dragover', function(e) { e.preventDefault(); e.stopPropagation(); });
    heroArea.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var f = e.dataTransfer.files && e.dataTransfer.files[0];
        if (f && /^image\/(jpeg|png|webp|jpg)$/i.test(f.type)) {
            heroSelectedFile = f;
            var dt = new DataTransfer();
            dt.items.add(f);
            heroInput.files = dt.files;
            heroRenderPreview();
        }
    });

    // Coupon list search
    document.querySelectorAll('[data-coupon-search-input]').forEach(function (input) {
        var container = input.closest('.rounded-lg');
        if (!container) return;
        var options = Array.prototype.slice.call(container.querySelectorAll('[data-coupon-option]'));
        var noResult = container.querySelector('[data-coupon-no-result]');
        input.addEventListener('input', function () {
            var q = (input.value || '').trim().toLowerCase();
            var visibleCount = 0;
            options.forEach(function (row) {
                var label = row.querySelector('[data-coupon-option-label]');
                var txt = ((label && label.textContent) || '').toLowerCase();
                var show = q === '' || txt.indexOf(q) !== -1;
                row.classList.toggle('hidden', !show);
                if (show) visibleCount++;
            });
            if (noResult) {
                noResult.classList.toggle('hidden', visibleCount !== 0);
            }
        });
    });

});
</script>
@endpush
@endsection
