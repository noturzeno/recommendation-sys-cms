{{-- UniSharp LFM standalone picker: opens popup; selection calls window.opener.SetUrl(items). --}}
<script>
(function () {
    window.ADMIN_LFM_URL = @json(route('unisharp.lfm.show'));

    window.openAdminLfmImagePicker = function (onSelectUrl) {
        if (typeof onSelectUrl !== 'function') return;
        var prevSetUrl = window.SetUrl;
        window.__adminLfmOnSelect = function (items) {
            window.SetUrl = prevSetUrl;
            window.__adminLfmOnSelect = null;
            if (!items || !items.length || !items[0].url) return;
            onSelectUrl(items[0].url, items);
        };
        window.SetUrl = function (items) {
            if (typeof window.__adminLfmOnSelect === 'function') {
                window.__adminLfmOnSelect(items);
            }
        };
        var u = window.ADMIN_LFM_URL + (window.ADMIN_LFM_URL.indexOf('?') >= 0 ? '&' : '?') + 'type=image';
        window.open(u, 'lfm', 'width=920,height=700,menubar=no,toolbar=no,location=no,status=yes,scrollbars=yes,resizable=yes');
    };

    function findLfmUrlInput(btn) {
        var sel = btn.getAttribute('data-lfm-input');
        if (sel) {
            try { return document.querySelector(sel); } catch (e) { return null; }
        }
        var wrap = btn.closest('[data-lfm-field]');
        if (wrap) {
            var inp = wrap.querySelector('input[type="text"], input[type="url"]:not([readonly])');
            if (inp) return inp;
        }
        var par = btn.parentElement;
        if (par) {
            var q = par.querySelector('input[type="text"], input[type="url"]');
            if (q) return q;
        }
        var prev = btn.previousElementSibling;
        if (prev && prev.matches && prev.matches('input')) return prev;
        return null;
    }

    /** TinyMCE 6: file_picker_callback(cb, value, meta) */
    window.getTinyMceLfmFilePickerCallback = function () {
        return function (cb, value, meta) {
            window.openAdminLfmImagePicker(function (url) {
                if (meta.filetype === 'image') {
                    cb(url, { alt: '' });
                } else {
                    cb(url, { text: url });
                }
            });
        };
    };

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.js-lfm-pick-image');
        if (!btn) return;
        e.preventDefault();
        var input = findLfmUrlInput(btn);
        if (!input) return;
        window.openAdminLfmImagePicker(function (url) {
            input.value = url;
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
            var scope = input.closest('[data-lfm-field]') || input.closest('.space-y-3') || input.closest('.p-3') || input.closest('form');
            if (scope) {
                var img = scope.querySelector('img.image-preview, img.richtext-image-preview, img.hero-image-preview, img.image-src-preview, img.testimonial-image-preview, img.gallery-image-preview, img.heading-image-preview, img.banner-lfm-preview');
                if (img) {
                    img.src = url;
                    img.style.display = '';
                }
            }
        });
    });
})();
</script>
