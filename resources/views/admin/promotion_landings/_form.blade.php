@php
    $blocks = old('blocks', $page->blocks ?? []);
    if (! is_array($blocks)) {
        $blocks = [];
    }
    $blocks = array_values($blocks);
    $blockTypes = config('promotion_landing_blocks.types', []);
    $blockLabels = config('promotion_landing_blocks.labels', []);
@endphp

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

<form action="{{ $formAction }}" method="post" class="space-y-6 max-w-5xl" id="promotionLandingForm">
    @csrf
    @if(strtoupper($formMethod) === 'PUT')
        @method('PUT')
    @endif

    <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-4">Page details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title', $page->title) }}" required
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Slug (URL segment)</label>
                <input type="text" name="slug" value="{{ old('slug', $page->slug) }}" required pattern="[a-z0-9]+(?:-[a-z0-9]+)*"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 font-mono text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]"
                    placeholder="spring-sale-2026">
                <p class="mt-1 text-xs text-[#a39e98]">Lowercase letters, numbers, and hyphens only.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Status</label>
                <select name="status"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                    <option value="{{ \App\Models\PromotionLandingPage::STATUS_DRAFT }}" @selected(old('status', $page->status) === \App\Models\PromotionLandingPage::STATUS_DRAFT)>Draft</option>
                    <option value="{{ \App\Models\PromotionLandingPage::STATUS_PUBLISHED }}" @selected(old('status', $page->status) === \App\Models\PromotionLandingPage::STATUS_PUBLISHED)>Published</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Published at (optional)</label>
                <input type="datetime-local" name="published_at"
                    value="{{ old('published_at', $page->published_at ? $page->published_at->format('Y-m-d\TH:i') : '') }}"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Meta title (optional)</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Meta description (optional)</label>
                <textarea name="meta_description" rows="2"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">{{ old('meta_description', $page->meta_description) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Homepage card image (optional)</label>
                <div class="flex flex-wrap gap-2 items-center lfm-url-field">
                    <input type="text" name="card_image_url" value="{{ old('card_image_url', $page->card_image_url) }}"
                        class="banner-url-input flex-1 min-w-[12rem] px-3 py-2 border border-black/10 rounded-md text-sm bg-white"
                        placeholder="https://… or choose from library" autocomplete="off">
                    <button type="button" class="js-lfm-pick-image shrink-0 text-sm font-semibold text-[#0075de] px-3 py-2 border border-[#0075de]/30 rounded-md bg-white">Library</button>
                </div>
                <p class="text-xs text-[#615d59] mt-1">Used on homepage promotion carousels. Falls back to the first hero/banner block if empty.</p>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Homepage card alt text (optional)</label>
                <input type="text" name="card_alt_text" value="{{ old('card_alt_text', $page->card_alt_text) }}" maxlength="512"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        <div class="flex flex-wrap items-end gap-3 mb-4">
            <div class="flex-1 min-w-[200px]">
                <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)]">Content blocks</h2>
                <p class="text-sm text-[#615d59] mt-1">Order matches the storefront page top to bottom. Use <strong>Show section on site</strong> to hide blocks without deleting them. For each image field, use <strong>File manager</strong> or paste a path / full image URL.</p>
            </div>
            <div class="flex flex-wrap gap-2 items-center">
                <select id="promoAddBlockType" class="rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)]">
                    @foreach($blockTypes as $bt)
                        <option value="{{ $bt }}">{{ $blockLabels[$bt] ?? $bt }}</option>
                    @endforeach
                </select>
                <button type="button" id="promoAddBlockBtn"
                    class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-sm font-semibold text-[rgba(0,0,0,0.95)] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                    <i class="fas fa-plus mr-2"></i> Add block
                </button>
            </div>
        </div>

        <div id="promoBlocksRoot" class="space-y-4">
            @foreach($blocks as $index => $block)
                @include('admin.promotion_landings.partials.block_row', ['index' => $index, 'block' => is_array($block) ? $block : []])
            @endforeach
        </div>
        <p id="promoBlocksEmpty" class="text-sm text-[#a39e98] py-6 text-center {{ count($blocks) ? 'hidden' : '' }}">No blocks yet. Add a block to get started.</p>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit"
            class="inline-flex items-center px-5 py-2.5 rounded-lg bg-[#0075de] text-white text-sm font-semibold hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
            Save
        </button>
        <a href="{{ route('admin.promotion_landings.index') }}"
            class="inline-flex items-center px-5 py-2.5 rounded-lg border border-black/10 text-sm font-semibold text-[#615d59] hover:bg-[#f6f5f4]">Cancel</a>
    </div>
</form>

@foreach($blockTypes as $bt)
    <template id="promoTpl{{ str_replace('_', '', ucwords($bt, '_')) }}">
        @include('admin.promotion_landings.partials.block_row', ['index' => '__INDEX__', 'block' => ['type' => $bt]])
    </template>
@endforeach

@include('admin.promotion_landings.partials.nested_item_templates')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
(function () {
    var root = document.getElementById('promoBlocksRoot');
    var emptyMsg = document.getElementById('promoBlocksEmpty');
    var form = document.getElementById('promotionLandingForm');
    var typeSelect = document.getElementById('promoAddBlockType');
    var addBtn = document.getElementById('promoAddBlockBtn');

    var tplMap = {
        @foreach($blockTypes as $bt)
        '{{ $bt }}': 'promoTpl{{ str_replace("_", "", ucwords($bt, "_")) }}',
        @endforeach
    };

    function nextIndex() {
        return root.querySelectorAll('[data-promo-block]').length;
    }

    function toggleEmpty() {
        var n = root.querySelectorAll('[data-promo-block]').length;
        if (n) emptyMsg.classList.add('hidden');
        else emptyMsg.classList.remove('hidden');
    }

    function blockIndexOf(wrap) {
        var blocks = root.querySelectorAll('[data-promo-block]');
        return Array.prototype.indexOf.call(blocks, wrap);
    }

    function initPromotionRichEditors(scope) {
        if (typeof tinymce === 'undefined') return;
        var base = scope || document;
        base.querySelectorAll('.js-promo-richtext-editor:not([data-promo-rich-init])').forEach(function (textarea) {
            if (!textarea.id) {
                textarea.id = 'promoRichtext_' + Math.random().toString(36).slice(2);
            }
            textarea.setAttribute('data-promo-rich-init', '1');
            tinymce.init({
                target: textarea,
                height: 280,
                menubar: false,
                toolbar_mode: 'sliding',
                plugins: 'advlist autolink lists link charmap preview anchor searchreplace visualblocks code fullscreen table wordcount help',
                toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright | bullist numlist outdent indent | link table | removeformat code fullscreen',
                content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:1.6; }',
                branding: false,
                promotion: false,
                convert_urls: false
            });
        });
    }

    function reindexAllPromotionFields() {
        var blocks = root.querySelectorAll('[data-promo-block]');
        blocks.forEach(function (blockWrap, bi) {
            blockWrap.querySelectorAll('[name]').forEach(function (el) {
                var n = el.name;
                if (!n || n.indexOf('blocks[') !== 0) return;
                el.name = n.replace(/^blocks\[\d+\]/, 'blocks[' + bi + ']');
            });

            blockWrap.querySelectorAll('[data-promo-items-list]').forEach(function (list) {
                var rows = list.querySelectorAll(':scope > [data-promo-item-row]');
                var kind = list.getAttribute('data-promo-item-kind') || '';
                rows.forEach(function (row, ii) {
                    row.querySelectorAll('[name]').forEach(function (el) {
                        var n = el.name;
                        if (n.indexOf('[items]') === -1) return;
                        el.name = n.replace(/(\[items\])\[\d+\]/, '$1[' + ii + ']');
                    });
                    var lbl = row.querySelector('[data-promo-item-label]');
                    if (lbl) {
                        var prefix = kind === 'deal_strip' ? 'Item'
                            : kind === 'content_slider' ? 'Slide'
                            : kind === 'voucher_strip' ? 'Voucher'
                            : kind === 'split_content' ? 'Row'
                            : kind === 'category_grid' ? 'Card'
                            : kind === 'media_grid' ? 'Image'
                            : 'Item';
                        lbl.textContent = prefix + ' ' + (ii + 1);
                    }
                });
                var hint = list.parentElement ? list.parentElement.querySelector('[data-promo-items-empty-hint]') : null;
                if (hint) {
                    if (rows.length) hint.classList.add('hidden');
                    else hint.classList.remove('hidden');
                }
            });

            var tbody = blockWrap.querySelector('[data-promo-table-body]');
            if (tbody) {
                var trows = tbody.querySelectorAll('[data-promo-table-row]');
                trows.forEach(function (tr, ri) {
                    tr.querySelectorAll('[name]').forEach(function (el) {
                        var n = el.name;
                        if (n.indexOf('[rows]') === -1) return;
                        el.name = n.replace(/(\[rows\])\[\d+\]/, '$1[' + ri + ']');
                    });
                });
                var thint = blockWrap.querySelector('[data-promo-table-empty-hint]');
                if (thint) {
                    if (trows.length) thint.classList.add('hidden');
                    else thint.classList.remove('hidden');
                }
            }
        });
    }

    function hydrateNestedRow(node, bi, ii) {
        node.querySelectorAll('[name]').forEach(function (el) {
            el.name = el.name.replace(/__B__/g, String(bi)).replace(/__I__/g, String(ii));
        });
    }

    function hydrateComparisonRow(tr, bi, ri) {
        tr.querySelectorAll('[name]').forEach(function (el) {
            el.name = el.name.replace(/__B__/g, String(bi)).replace(/__R__/g, String(ri));
        });
    }

    function bindBlock(wrap) {
        wrap.querySelectorAll('[data-move-up]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var prev = wrap.previousElementSibling;
                if (prev && prev.hasAttribute('data-promo-block')) {
                    root.insertBefore(wrap, prev);
                    reindexAllPromotionFields();
                }
            });
        });
        wrap.querySelectorAll('[data-move-down]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var next = wrap.nextElementSibling;
                if (next && next.hasAttribute('data-promo-block')) {
                    root.insertBefore(next, wrap);
                    reindexAllPromotionFields();
                }
            });
        });
        wrap.querySelectorAll('[data-remove-block]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                wrap.remove();
                reindexAllPromotionFields();
                toggleEmpty();
            });
        });
    }

    root.addEventListener('click', function (e) {
        var t = e.target;
        var addItemBtn = t.closest && t.closest('[data-promo-add-item]');
        if (addItemBtn && root.contains(addItemBtn)) {
            var blockWrap = addItemBtn.closest('[data-promo-block]');
            if (!blockWrap) return;
            var list = blockWrap.querySelector('[data-promo-items-list]');
            if (!list) return;
            var max = parseInt(list.getAttribute('data-item-max') || '50', 10);
            var rows = list.querySelectorAll(':scope > [data-promo-item-row]');
            if (rows.length >= max) return;
            var kind = addItemBtn.getAttribute('data-promo-item-kind') || list.getAttribute('data-promo-item-kind');
            if (!kind) return;
            var tpl = document.getElementById('promoNestedTpl_' + kind);
            if (!tpl || !tpl.content) return;
            var bi = blockIndexOf(blockWrap);
            var ii = rows.length;
            var node = document.importNode(tpl.content, true).firstElementChild;
            if (!node) return;
            hydrateNestedRow(node, bi, ii);
            list.appendChild(node);
            reindexAllPromotionFields();
            return;
        }

        var remItemBtn = t.closest && t.closest('[data-promo-remove-item]');
        if (remItemBtn && root.contains(remItemBtn)) {
            var row = remItemBtn.closest('[data-promo-item-row]');
            if (row && row.parentElement && row.parentElement.hasAttribute('data-promo-items-list')) {
                row.remove();
                reindexAllPromotionFields();
            }
            return;
        }

        var addRowBtn = t.closest && t.closest('[data-promo-add-table-row]');
        if (addRowBtn && root.contains(addRowBtn)) {
            var bw = addRowBtn.closest('[data-promo-block]');
            if (!bw) return;
            var proto = bw.querySelector('[data-promo-comparison-row-proto]');
            var tbody = bw.querySelector('[data-promo-table-body]');
            if (!proto || !proto.content || !tbody) return;
            var maxR = parseInt(addRowBtn.getAttribute('data-table-row-max') || '32', 10);
            var cur = tbody.querySelectorAll('[data-promo-table-row]').length;
            if (cur >= maxR) return;
            var bi2 = blockIndexOf(bw);
            var ri = cur;
            var tr = document.importNode(proto.content, true).firstElementChild;
            if (!tr) return;
            hydrateComparisonRow(tr, bi2, ri);
            tbody.appendChild(tr);
            reindexAllPromotionFields();
            return;
        }

        var remRowBtn = t.closest && t.closest('[data-promo-remove-table-row]');
        if (remRowBtn && root.contains(remRowBtn)) {
            var tr2 = remRowBtn.closest('[data-promo-table-row]');
            if (tr2 && tr2.parentElement && tr2.parentElement.hasAttribute('data-promo-table-body')) {
                tr2.remove();
                reindexAllPromotionFields();
            }
        }
    });

    root.querySelectorAll('[data-promo-block]').forEach(bindBlock);
    initPromotionRichEditors(document);

    addBtn.addEventListener('click', function () {
        var t = typeSelect.value;
        var tid = tplMap[t];
        if (!tid) return;
        var tpl = document.getElementById(tid);
        if (!tpl || !tpl.content) return;
        var idx = nextIndex();
        var html = tpl.innerHTML.replace(/__INDEX__/g, String(idx));
        var div = document.createElement('div');
        div.innerHTML = html.trim();
        var node = div.firstElementChild;
        if (!node) return;
        root.appendChild(node);
        bindBlock(node);
        initPromotionRichEditors(node);
        reindexAllPromotionFields();
        toggleEmpty();
    });

    if (form) {
        form.addEventListener('submit', function () {
            if (typeof tinymce !== 'undefined') tinymce.triggerSave();
            reindexAllPromotionFields();
        });
    }
})();
</script>
@endpush
