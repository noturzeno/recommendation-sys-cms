@push('scripts')
<script>
(function () {
    function showBannerTab(bp) {
        document.querySelectorAll('.page-banner-tab, .home-banner-tab').forEach(function (btn) {
            var isActive = btn.getAttribute('data-banner-tab') === bp;
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
        document.querySelectorAll('.page-banner-panel, .home-banner-panel').forEach(function (panel) {
            panel.hidden = panel.getAttribute('data-bp-panel') !== bp;
        });
    }

    document.querySelectorAll('.page-banner-tab, .home-banner-tab').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var bp = btn.getAttribute('data-banner-tab');
            if (bp) showBannerTab(bp);
        });
    });

    function syncBannerDeleteButtonVisibility(section) {
        var urlInput = section.querySelector('.banner-url-input');
        var deleteBtn = section.querySelector('.banner-delete-btn');
        if (!urlInput || !deleteBtn) return;
        deleteBtn.hidden = urlInput.value.trim() === '';
    }

    function bindBannerBreakpointSection(section) {
        if (section.getAttribute('data-banner-bound') === '1') return;
        section.setAttribute('data-banner-bound', '1');
        var clearFlag = section.querySelector('.banner-clear-flag');
        var urlInput = section.querySelector('.banner-url-input');
        var deleteBtn = section.querySelector('.banner-delete-btn');
        var img = section.querySelector('.banner-lfm-preview');

        function syncClearFlagFromUrl() {
            if (clearFlag && urlInput.value.trim() !== '') clearFlag.value = '0';
            syncBannerDeleteButtonVisibility(section);
        }

        urlInput.addEventListener('input', syncClearFlagFromUrl);
        urlInput.addEventListener('change', syncClearFlagFromUrl);

        if (deleteBtn) {
            deleteBtn.addEventListener('click', function () {
                if (clearFlag) clearFlag.value = '1';
                urlInput.value = '';
                if (img) { img.style.display = 'none'; img.removeAttribute('src'); }
                deleteBtn.hidden = true;
            });
        }

        syncBannerDeleteButtonVisibility(section);
    }

    document.querySelectorAll('.banner-breakpoint').forEach(bindBannerBreakpointSection);
})();
</script>
@endpush
