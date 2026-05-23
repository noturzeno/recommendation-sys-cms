@php
    $section = is_array($section ?? null) ? $section : [];
    $items = $section['items'] ?? [];
    if (! is_array($items)) {
        $items = [];
    }
    while (count($items) < 3) {
        $items[] = ['image' => null, 'label' => null];
    }
    $items = array_slice(array_values($items), 0, 3);
@endphp

<div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
    <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">xBirds 特色</h2>
    <p class="text-sm text-[#615d59] mb-6">Three fixed feature cards with image and label (Figma: xBirds 特色).</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#31302e] mb-1">Section title</label>
            <input type="text" name="features_section[title]" maxlength="512"
                value="{{ old('features_section.title', $section['title'] ?? '') }}"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#31302e] mb-1">Subtitle</label>
            <textarea name="features_section[subtitle]" rows="2" maxlength="512"
                class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">{{ old('features_section.subtitle', $section['subtitle'] ?? '') }}</textarea>
        </div>
    </div>

    <div class="space-y-4">
        @foreach($items as $idx => $item)
            @php
                $item = is_array($item) ? $item : [];
                $image = is_string($item['image'] ?? null) ? $item['image'] : '';
                $publicUrl = $image !== '' ? (str_starts_with($image, 'http') ? $image : \Illuminate\Support\Facades\Storage::disk('public')->url($image)) : null;
            @endphp
            <div class="border border-black/10 rounded-lg p-4 bg-[#f6f5f4]">
                <p class="text-sm font-medium text-[#31302e] mb-3">Feature card {{ $idx + 1 }}</p>
                <div class="banner-breakpoint rounded-lg space-y-3 mb-4" data-original-path="{{ $image }}" data-original-public-url="{{ $publicUrl ?? '' }}">
                    <label class="block text-sm font-medium text-[#31302e] mb-1">Image</label>
                    <div class="flex flex-wrap gap-2 items-center lfm-url-field">
                        <input type="text" name="features_section[items][{{ $idx }}][image]" data-feature-field="image"
                            value="{{ old('features_section.items.'.$idx.'.image', $image) }}"
                            class="banner-url-input flex-1 min-w-[12rem] px-3 py-2 border border-black/10 rounded-md text-sm bg-white"
                            placeholder="https://… or choose from library" autocomplete="off">
                        <button type="button" class="js-lfm-pick-image shrink-0 text-sm font-semibold text-[#0075de] px-3 py-2 border border-[#0075de]/30 rounded-md bg-white">Library</button>
                        <button type="button" class="banner-delete-btn shrink-0 text-sm font-semibold text-red-700 px-3 py-2 border border-red-200 rounded-md bg-white hover:bg-red-50">Delete</button>
                    </div>
                    <img src="{{ $publicUrl ?: '' }}" alt="" class="banner-lfm-preview image-src-preview max-w-full h-auto rounded-md border border-black/10 object-cover bg-white" style="max-height: 80px; {{ $publicUrl ? '' : 'display: none;' }}">
                </div>
                <label class="block text-sm font-medium text-[#31302e] mb-1">Label</label>
                <input type="text" name="features_section[items][{{ $idx }}][label]" data-feature-field="label" maxlength="512"
                    value="{{ old('features_section.items.'.$idx.'.label', $item['label'] ?? '') }}"
                    class="w-full px-3 py-2 border border-black/10 rounded-md text-sm bg-white">
            </div>
        @endforeach
    </div>
</div>
