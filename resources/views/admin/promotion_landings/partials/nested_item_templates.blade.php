{{-- Cloned by JS: replace __B__ (block index) and __I__ (item index). --}}
<template id="promoNestedTpl_deal_strip">
    <div class="border border-black/10 rounded-lg p-3 bg-[#f6f5f4]" data-promo-item-row>
        <div class="flex justify-between items-center gap-2 mb-2">
            <p class="text-xs font-semibold text-[#615d59]" data-promo-item-label>Item</p>
            <button type="button" data-promo-remove-item
                class="text-xs px-2 py-1 rounded border border-red-200 text-red-700 bg-white hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400">
                Remove item
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <div class="md:col-span-2">
                @include('admin.promotion_landings.partials.lfm_image_field', [
                    'name' => 'blocks[__B__][items][__I__][image]',
                    'label' => 'Image',
                    'value' => '',
                ])
            </div>
            <div>
                <label class="block text-xs text-[#615d59] mb-1">Title</label>
                <input type="text" name="blocks[__B__][items][__I__][title]" value=""
                    class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
            </div>
            <div>
                <label class="block text-xs text-[#615d59] mb-1">Discount text</label>
                <input type="text" name="blocks[__B__][items][__I__][discount_text]" value=""
                    class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]" placeholder="50% OFF">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs text-[#615d59] mb-1">Description (optional)</label>
                <textarea name="blocks[__B__][items][__I__][body]" rows="2"
                    class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]"></textarea>
            </div>
            <div>
                <label class="block text-xs text-[#615d59] mb-1">Button label</label>
                <input type="text" name="blocks[__B__][items][__I__][button_label]" value=""
                    class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
            </div>
            <div>
                <label class="block text-xs text-[#615d59] mb-1">Button URL</label>
                <input type="text" name="blocks[__B__][items][__I__][button_url]" value=""
                    class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
            </div>
        </div>
    </div>
</template>

<template id="promoNestedTpl_category_grid">
    <div class="border border-black/10 rounded-lg p-3 bg-[#f6f5f4]" data-promo-item-row>
        <div class="flex justify-between items-center gap-2 mb-2">
            <p class="text-xs font-semibold text-[#615d59]" data-promo-item-label>Card</p>
            <button type="button" data-promo-remove-item
                class="text-xs px-2 py-1 rounded border border-red-200 text-red-700 bg-white hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400">
                Remove card
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <div class="md:col-span-2">
                @include('admin.promotion_landings.partials.lfm_image_field', [
                    'name' => 'blocks[__B__][items][__I__][image]',
                    'label' => 'Image',
                    'value' => '',
                ])
            </div>
            <div>
                <label class="block text-xs text-[#615d59] mb-1">Title</label>
                <input type="text" name="blocks[__B__][items][__I__][title]" value=""
                    class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
            </div>
            <div>
                <label class="block text-xs text-[#615d59] mb-1">Link URL</label>
                <input type="text" name="blocks[__B__][items][__I__][link_url]" value=""
                    class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs text-[#615d59] mb-1">Body</label>
                <textarea name="blocks[__B__][items][__I__][body]" rows="2"
                    class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]"></textarea>
            </div>
        </div>
    </div>
</template>

<template id="promoNestedTpl_media_grid">
    <div class="border border-black/10 rounded-lg p-3 bg-[#f6f5f4] space-y-3" data-promo-item-row>
        <div class="flex justify-between items-center gap-2">
            <p class="text-xs font-semibold text-[#615d59]" data-promo-item-label>Image row</p>
            <button type="button" data-promo-remove-item
                class="text-xs px-2 py-1 rounded border border-red-200 text-red-700 bg-white hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400">
                Remove
            </button>
        </div>
        @include('admin.promotion_landings.partials.lfm_image_field', [
            'name' => 'blocks[__B__][items][__I__][image]',
            'label' => 'Image',
            'value' => '',
        ])
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <div>
                <label class="block text-xs text-[#615d59] mb-1">Caption</label>
                <input type="text" name="blocks[__B__][items][__I__][caption]" value=""
                    class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
            </div>
            <div>
                <label class="block text-xs text-[#615d59] mb-1">Link URL</label>
                <input type="text" name="blocks[__B__][items][__I__][link_url]" value=""
                    class="w-full rounded border border-black/10 px-2 py-1.5 text-sm text-[rgba(0,0,0,0.95)]">
            </div>
        </div>
    </div>
</template>

<template id="promoNestedTpl_content_slider">
    <div class="border border-black/10 rounded-lg p-3 bg-[#f6f5f4]" data-promo-item-row>
        <div class="flex justify-between items-center gap-2 mb-2">
            <p class="text-xs font-semibold text-[#615d59]" data-promo-item-label>Slide</p>
            <button type="button" data-promo-remove-item class="text-xs px-2 py-1 rounded border border-red-200 text-red-700 bg-white hover:bg-red-50">Remove</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <div class="md:col-span-2">
                @include('admin.promotion_landings.partials.lfm_image_field', ['name' => 'blocks[__B__][items][__I__][image]', 'label' => 'Image', 'value' => ''])
            </div>
            <div><label class="block text-xs text-[#615d59] mb-1">Title</label><input type="text" name="blocks[__B__][items][__I__][title]" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"></div>
            <div><label class="block text-xs text-[#615d59] mb-1">Link URL</label><input type="text" name="blocks[__B__][items][__I__][link_url]" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"></div>
            <div class="md:col-span-2"><label class="block text-xs text-[#615d59] mb-1">Description</label><textarea name="blocks[__B__][items][__I__][body]" rows="2" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"></textarea></div>
        </div>
    </div>
</template>

<template id="promoNestedTpl_voucher_strip">
    <div class="border border-black/10 rounded-lg p-3 bg-[#f6f5f4]" data-promo-item-row>
        <div class="flex justify-between items-center gap-2 mb-2">
            <p class="text-xs font-semibold text-[#615d59]" data-promo-item-label>Voucher</p>
            <button type="button" data-promo-remove-item class="text-xs px-2 py-1 rounded border border-red-200 text-red-700 bg-white hover:bg-red-50">Remove</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <div class="md:col-span-2">@include('admin.promotion_landings.partials.lfm_image_field', ['name' => 'blocks[__B__][items][__I__][image]', 'label' => 'Image', 'value' => ''])</div>
            <div><label class="block text-xs text-[#615d59] mb-1">Tab label</label><input type="text" name="blocks[__B__][items][__I__][tab_label]" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"></div>
            <div><label class="block text-xs text-[#615d59] mb-1">Title</label><input type="text" name="blocks[__B__][items][__I__][title]" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"></div>
            <div class="md:col-span-2"><label class="block text-xs text-[#615d59] mb-1">Subtitle</label><input type="text" name="blocks[__B__][items][__I__][subtitle]" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"></div>
            <div><label class="block text-xs text-[#615d59] mb-1">Detail URL</label><input type="text" name="blocks[__B__][items][__I__][detail_url]" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"></div>
            <div><label class="block text-xs text-[#615d59] mb-1">Collect label</label><input type="text" name="blocks[__B__][items][__I__][button_label]" value="領取" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"></div>
        </div>
    </div>
</template>

<template id="promoNestedTpl_split_content">
    <div class="border border-black/10 rounded-lg p-3 bg-[#f6f5f4]" data-promo-item-row>
        <div class="flex justify-between items-center gap-2 mb-2">
            <p class="text-xs font-semibold text-[#615d59]" data-promo-item-label>Row</p>
            <button type="button" data-promo-remove-item class="text-xs px-2 py-1 rounded border border-red-200 text-red-700 bg-white hover:bg-red-50">Remove</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <div><label class="block text-xs text-[#615d59] mb-1">Title</label><input type="text" name="blocks[__B__][items][__I__][title]" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"></div>
            <div><label class="block text-xs text-[#615d59] mb-1">Image position</label><select name="blocks[__B__][items][__I__][image_position]" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"><option value="left">Image left</option><option value="right" selected>Image right</option></select></div>
            <div class="md:col-span-2">@include('admin.promotion_landings.partials.lfm_image_field', ['name' => 'blocks[__B__][items][__I__][image]', 'label' => 'Image', 'value' => ''])</div>
            <div class="md:col-span-2"><label class="block text-xs text-[#615d59] mb-1">Body</label><textarea name="blocks[__B__][items][__I__][body]" rows="3" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"></textarea></div>
            <div><label class="block text-xs text-[#615d59] mb-1">CTA label</label><input type="text" name="blocks[__B__][items][__I__][cta_label]" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"></div>
            <div><label class="block text-xs text-[#615d59] mb-1">CTA URL</label><input type="text" name="blocks[__B__][items][__I__][cta_url]" class="w-full rounded border border-black/10 px-2 py-1.5 text-sm"></div>
        </div>
    </div>
</template>
