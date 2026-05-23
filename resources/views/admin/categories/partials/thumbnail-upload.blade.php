@props(['name' => 'thumbnail', 'existingUrl' => null, 'label' => 'Thumbnail (optional)'])

@php
    $inputId = 'thumbnail-upload-' . preg_replace('/[^a-z0-9]/', '-', $name);
    $zoneId = $inputId . '-zone';
@endphp

<div class="thumbnail-upload" data-input-id="{{ $inputId }}" data-existing-url="{{ $existingUrl ?? '' }}">
    <label class="block text-xs font-medium text-gray-500 mb-2">{{ $label }}</label>
    <input type="file" id="{{ $inputId }}" name="{{ $name }}" accept="image/jpeg,image/png,image/webp,image/jpg" class="hidden" data-upload-input>
    <input type="hidden" name="thumbnail_library_url" value="" data-library-url>
    <input type="hidden" name="thumbnail_remove" value="0" data-remove-flag>
    <div class="mb-2">
        <button type="button" class="thumbnail-lfm-open text-xs font-semibold text-[#0075de] hover:underline">
            Choose from file manager
        </button>
    </div>

    <div id="{{ $zoneId }}" class="relative border-2 border-dashed border-gray-200 rounded-xl p-8 text-center transition-all duration-200 bg-gray-50/50 hover:bg-gray-50 hover:border-gray-300 cursor-pointer" data-drop-zone tabindex="0">
        <div class="upload-placeholder flex flex-col items-center justify-center gap-2 min-h-[140px]" data-placeholder>
            <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-400">
                <i class="fas fa-cloud-upload-alt text-xl"></i>
            </div>
            <p class="text-sm font-medium text-gray-600">Drag & drop an image here</p>
            <p class="text-xs text-gray-400">or click to browse</p>
            <span class="text-xs text-gray-400">JPEG, PNG, WebP · max 2MB</span>
        </div>
        <div class="upload-preview flex flex-col items-center justify-center gap-3 min-h-[140px] hidden" data-preview>
            <img src="" alt="" class="max-h-32 w-auto rounded-lg object-contain shadow-sm" data-preview-img>
            <div class="flex items-center gap-2">
                <button type="button" class="text-sm px-3 py-1.5 text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-100" data-change-btn>Change</button>
                <button type="button" class="text-sm px-3 py-1.5 text-red-600 border border-red-200 rounded-lg hover:bg-red-50" data-remove-btn>Remove</button>
            </div>
        </div>
    </div>
</div>

@once
@push('styles')
<style>
.thumbnail-upload[data-has-file] .upload-placeholder { display: none !important; }
.thumbnail-upload[data-has-file] .upload-preview { display: flex !important; }
.thumbnail-upload .upload-preview.hidden { display: none !important; }
.thumbnail-upload[data-has-file] .upload-preview.hidden { display: none !important; }
.thumbnail-upload[data-has-file] .upload-preview:not(.hidden) { display: flex !important; }
.thumbnail-upload[data-drag-over] [data-drop-zone] { border-color: #6366f1; background-color: #eef2ff; }
</style>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.thumbnail-upload').forEach(function(wrap) {
        var input = wrap.querySelector('[data-upload-input]');
        var zone = wrap.querySelector('[data-drop-zone]');
        var placeholder = wrap.querySelector('[data-placeholder]');
        var preview = wrap.querySelector('[data-preview]');
        var previewImg = wrap.querySelector('[data-preview-img]');
        var removeFlag = wrap.querySelector('[data-remove-flag]');
        var libraryUrlInput = wrap.querySelector('[data-library-url]');
        var changeBtn = wrap.querySelector('[data-change-btn]');
        var removeBtn = wrap.querySelector('[data-remove-btn]');
        var existingUrl = wrap.getAttribute('data-existing-url') || '';

        function showPreview(src) {
            previewImg.src = src;
            placeholder.classList.add('hidden');
            preview.classList.remove('hidden');
            wrap.setAttribute('data-has-file', '1');
        }
        function hidePreview() {
            previewImg.src = '';
            placeholder.classList.remove('hidden');
            preview.classList.add('hidden');
            wrap.removeAttribute('data-has-file');
            input.value = '';
            removeFlag.value = '1';
            if (libraryUrlInput) libraryUrlInput.value = '';
        }
        function setFile(file) {
            if (!file || !file.type.match(/^image\/(jpeg|png|webp|jpg)$/)) return;
            removeFlag.value = '0';
            if (libraryUrlInput) libraryUrlInput.value = '';
            var url = URL.createObjectURL(file);
            showPreview(url);
            var dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
        }
        var lfmBtn = wrap.querySelector('.thumbnail-lfm-open');
        if (lfmBtn && libraryUrlInput && typeof window.openAdminLfmImagePicker === 'function') {
            lfmBtn.addEventListener('click', function (e) {
                e.preventDefault();
                window.openAdminLfmImagePicker(function (url) {
                    removeFlag.value = '0';
                    libraryUrlInput.value = url;
                    var dt = new DataTransfer();
                    input.files = dt.files;
                    showPreview(url);
                });
            });
        }

        if (existingUrl) showPreview(existingUrl);

        zone.addEventListener('click', function(e) {
            if (e.target.closest('[data-change-btn]') || e.target.closest('[data-remove-btn]')) return;
            input.click();
        });
        zone.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.stopPropagation();
            wrap.setAttribute('data-drag-over', '1');
        });
        zone.addEventListener('dragleave', function(e) {
            e.preventDefault();
            wrap.removeAttribute('data-drag-over');
        });
        zone.addEventListener('drop', function(e) {
            e.preventDefault();
            wrap.removeAttribute('data-drag-over');
            var file = e.dataTransfer.files[0];
            if (file) setFile(file);
        });
        input.addEventListener('change', function() {
            if (input.files.length) setFile(input.files[0]);
        });
        if (changeBtn) changeBtn.addEventListener('click', function(e) { e.preventDefault(); e.stopPropagation(); input.click(); });
        if (removeBtn) removeBtn.addEventListener('click', function(e) { e.preventDefault(); e.stopPropagation(); hidePreview(); });
    });
});
</script>
@endpush
@endonce
