{{-- UniSharp LFM: .js-lfm-pick-image + data-lfm-field (see admin.partials.lfm-picker-script). --}}
@php
    $placeholder = $placeholder ?? 'Path or URL from library';
    $value = $value ?? '';
    $required = ! empty($required);
@endphp
<div class="space-y-1" data-lfm-field>
    <label class="block text-xs font-medium text-[#615d59] mb-1">{{ $label }}</label>
    <div class="flex flex-wrap gap-2 items-stretch sm:items-center">
        <input type="text" name="{{ $name }}" value="{{ $value }}"
            class="flex-1 min-w-[12rem] rounded-lg border border-black/10 px-3 py-2 text-sm font-mono text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]"
            placeholder="{{ $placeholder }}"
            autocomplete="off"
            @if($required) required @endif>
        <button type="button"
            class="js-lfm-pick-image inline-flex items-center justify-center px-3 py-2 rounded-lg border border-black/10 bg-white text-xs font-semibold text-[#0075de] hover:bg-[#f2f9ff] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] whitespace-nowrap">
            File manager
        </button>
        <button type="button"
            class="js-promo-lfm-clear-image inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border border-red-200 bg-white text-xs font-semibold text-red-700 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400 whitespace-nowrap"
            title="Clear image"
            aria-label="Clear image">
            <i class="fas fa-trash-alt text-[11px]" aria-hidden="true"></i>
            <span>Clear</span>
        </button>
    </div>
    <img src="{{ $value }}"
        alt=""
        class="image-src-preview max-h-20 rounded-lg border border-black/10 object-cover mt-1 bg-[#f6f5f4]"
        style="{{ $value !== '' ? '' : 'display: none;' }}"
        onerror="this.style.display='none'">
</div>

@once
@push('scripts')
<script>
document.addEventListener('click', function (e) {
    var btn = e.target.closest('.js-promo-lfm-clear-image');
    if (!btn) return;
    e.preventDefault();
    var wrap = btn.closest('[data-lfm-field]');
    if (!wrap) return;
    var input = wrap.querySelector('input[type="text"]');
    var img = wrap.querySelector('img.image-src-preview');
    if (input) {
        input.value = '';
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }
    if (img) {
        img.removeAttribute('src');
        img.style.display = 'none';
    }
});
</script>
@endpush
@endonce
