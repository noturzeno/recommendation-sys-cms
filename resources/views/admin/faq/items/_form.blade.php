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

<form action="{{ $formAction }}" method="post" class="space-y-6 max-w-5xl">
    @csrf
    @if(strtoupper($formMethod) === 'PUT')
        @method('PUT')
    @endif

    <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-4">FAQ item</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Category</label>
                <select name="faq_category_id" required
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((int) old('faq_category_id', $faqItem->faq_category_id) === $cat->id)>{{ $cat->label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Question</label>
                <input type="text" name="question" value="{{ old('question', $faqItem->question) }}" required
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Layout mode</label>
                <select name="layout_mode"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                    @foreach($layoutModes as $layoutMode)
                        <option value="{{ $layoutMode }}" @selected(old('layout_mode', $faqItem->layout_mode) === $layoutMode)>
                            {{ ucwords(str_replace('_', ' ', $layoutMode)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-[#615d59] mb-1">Sort order</label>
                    <input type="number" min="0" name="sort_order" value="{{ old('sort_order', (int) $faqItem->sort_order) }}"
                        class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#615d59] mb-1">Status</label>
                    <label class="inline-flex items-center gap-2 mt-2 text-sm text-[rgba(0,0,0,0.95)]">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $faqItem->is_active))
                            class="rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]">
                        Active
                    </label>
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-[#615d59] mb-1">Answer HTML</label>
                <textarea id="faqItemAnswerEditor" name="answer_html" rows="10" required
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">{{ old('answer_html', $faqItem->answer_html) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">CTA label (optional)</label>
                <input type="text" name="cta_label" value="{{ old('cta_label', $faqItem->cta_label) }}"
                    placeholder="立即註冊"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">CTA URL (optional)</label>
                <input type="text" name="cta_url" value="{{ old('cta_url', $faqItem->cta_url) }}"
                    placeholder="/register"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
            </div>
        </div>
    </div>

    @php
        $images = old('images', is_array($faqItem->expanded_images) ? $faqItem->expanded_images : (is_array($faqItem->preview_images) ? $faqItem->preview_images : []));
        if (! is_array($images)) {
            $images = [];
        }
    @endphp
    <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-4">Images</h2>
        <p class="text-xs text-[#615d59] mb-4">Expanded single: first image. Carousel: up to 4 images.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @for($i = 0; $i < 4; $i++)
                @include('admin.promotion_landings.partials.lfm_image_field', [
                    'name' => 'images[]',
                    'label' => 'Image '.($i + 1),
                    'value' => $images[$i] ?? '',
                    'placeholder' => 'Image URL or storage path',
                ])
            @endfor
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit"
            class="inline-flex items-center px-5 py-2.5 rounded-lg bg-[#0075de] text-white text-sm font-semibold hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
            Save
        </button>
        <a href="{{ route('admin.faq.items.index') }}"
            class="inline-flex items-center px-5 py-2.5 rounded-lg border border-black/10 text-sm font-semibold text-[#615d59] hover:bg-[#f6f5f4]">Cancel</a>
    </div>
</form>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
(function () {
    if (typeof tinymce === 'undefined') return;
    var target = document.getElementById('faqItemAnswerEditor');
    if (!target) return;

    tinymce.init({
        target: target,
        height: 320,
        menubar: false,
        toolbar_mode: 'sliding',
        plugins: 'advlist autolink lists link charmap preview anchor searchreplace visualblocks code fullscreen table wordcount help',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright | bullist numlist outdent indent | link table | removeformat code fullscreen',
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:1.6; }',
        branding: false,
        promotion: false,
        convert_urls: false
    });
})();
</script>
@endpush
