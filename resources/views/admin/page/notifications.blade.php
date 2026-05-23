@extends('admin.layouts.app')

@section('title', 'Site pages — Notification bar')
@section('page-title', 'Site pages')

@php
    $slides = old('notification_slides', $layout->notification_slides ?? []);
    if (! is_array($slides)) {
        $slides = [];
    }
    if (count($slides) === 0) {
        $slides = [['html' => '']];
    }
@endphp

@section('content')
<div class="p-6 page-notifications-admin">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Page', 'url' => null],
            ['label' => 'Site pages', 'url' => null],
            ['label' => $currentPageLabel, 'url' => null],
        ],
    ])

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

    <div class="max-w-5xl space-y-6">
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Site page</h2>
            <p class="text-sm text-[#615d59] mb-4">Choose which storefront page this notification bar applies to. Each page has its own enable switch and carousel content.</p>
            <label for="notification_page_key" class="block text-sm font-medium text-[#31302e] mb-2">Page</label>
            <select id="notification_page_key" name="notification_page_key" class="w-full max-w-md px-3 py-2 border border-black/10 rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                @foreach($notificationPages as $p)
                    <option value="{{ $p['key'] }}" data-url="{{ route('admin.page.notifications.edit', ['pageKey' => $p['key']]) }}" @selected($p['key'] === $pageKey)>{{ $p['label'] }}</option>
                @endforeach
            </select>
        </div>

        <form action="{{ route('admin.page.notifications.update', ['pageKey' => $pageKey]) }}" method="post" id="sitePageNotificationForm" class="space-y-6">
            @csrf
            @method('put')

            <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
                <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-1">Notification bar</h2>
                <p class="text-sm text-[#615d59] mb-6">Text carousel for <strong>{{ $currentPageLabel }}</strong>. Bold, underline, and links. Shown only when enabled.</p>

                <label class="inline-flex items-center gap-2 text-sm font-medium text-[#31302e] cursor-pointer mb-6">
                    <input type="hidden" name="notification_bar_enabled" value="0">
                    <input type="checkbox" name="notification_bar_enabled" value="1" class="rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]" {{ old('notification_bar_enabled', $layout->notification_bar_enabled) ? 'checked' : '' }}>
                    Enable notification bar on this page
                </label>

                <div id="notification-slides-list" class="space-y-6">
                    @foreach($slides as $idx => $slide)
                        @php
                            $slideHtml = is_array($slide) ? ($slide['html'] ?? '') : '';
                            $slideId = 'slide_'.(int) $idx.'_'.substr(sha1((string) $idx.$slideHtml), 0, 8);
                        @endphp
                        <div class="notification-slide-row border border-black/10 rounded-lg p-4 bg-[#f6f5f4]" data-slide-id="{{ $slideId }}">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-sm font-medium text-[#31302e]">Slide <span class="slide-index-label">{{ $loop->iteration }}</span></span>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="slide-move-up px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5" title="Move up">Up</button>
                                    <button type="button" class="slide-move-down px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5" title="Move down">Down</button>
                                    <button type="button" class="slide-remove px-2 py-1 text-xs font-medium rounded border border-red-200 text-red-700 bg-white hover:bg-red-50">Remove</button>
                                </div>
                            </div>
                            <textarea id="notification_slide_{{ $slideId }}" name="notification_slides[{{ $idx }}][html]" class="notification-slide-editor w-full px-3 py-2 border border-black/10 rounded-md min-h-[120px]" rows="4">{{ old("notification_slides.$idx.html", $slideHtml) }}</textarea>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="add-notification-slide" class="mt-4 px-4 py-2 text-sm font-semibold rounded-md border border-black/10 bg-white text-[#0075de] hover:bg-[#f2f9ff]">
                    <i class="fas fa-plus mr-2"></i>Add slide
                </button>
            </div>

            <div class="flex justify-end gap-3">
                <button type="submit" class="px-6 py-2 bg-[#0075de] text-white font-semibold rounded-md hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                    <i class="fas fa-save mr-2"></i>Save
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
(function() {
    var pageSelect = document.getElementById('notification_page_key');
    if (pageSelect) {
        pageSelect.addEventListener('change', function() {
            var opt = pageSelect.options[pageSelect.selectedIndex];
            var url = opt.getAttribute('data-url');
            if (url) window.location.href = url;
        });
    }

    function notificationTinyConfig(selector) {
        return {
            selector: selector,
            height: 140,
            menubar: false,
            statusbar: false,
            branding: false,
            promotion: false,
            plugins: 'link',
            toolbar: 'bold underline link',
            paste_as_text: true,
            content_style: 'body { font-family: Inter, Helvetica, Arial, sans-serif; font-size: 14px; }',
            valid_elements: 'a[href|target|rel],b,strong,u,br',
            link_assume_external_targets: true,
            link_default_protocol: 'https',
            rel_list: [
                { title: 'noopener noreferrer', value: 'noopener noreferrer' }
            ],
            setup: function(editor) {
                editor.on('ExecCommand', function() {});
            }
        };
    }

    function initNotificationEditor(textareaEl) {
        if (!textareaEl || !textareaEl.id) return;
        if (textareaEl.getAttribute('data-tinymce-init') === '1') return;
        textareaEl.setAttribute('data-tinymce-init', '1');
        tinymce.init(notificationTinyConfig('#' + textareaEl.id));
    }

    function destroyEditorForTextarea(textareaEl) {
        if (!textareaEl || !textareaEl.id) return;
        var ed = tinymce.get(textareaEl.id);
        if (ed) ed.remove();
        textareaEl.removeAttribute('data-tinymce-init');
    }

    document.querySelectorAll('.notification-slide-editor').forEach(function(el) {
        initNotificationEditor(el);
    });

    function renumberSlides() {
        var rows = document.querySelectorAll('#notification-slides-list .notification-slide-row');
        rows.forEach(function(row, i) {
            var lbl = row.querySelector('.slide-index-label');
            if (lbl) lbl.textContent = String(i + 1);
        });
    }

    function reindexSlideNames() {
        var rows = document.querySelectorAll('#notification-slides-list .notification-slide-row');
        rows.forEach(function(row, i) {
            var ta = row.querySelector('textarea.notification-slide-editor');
            if (ta) ta.name = 'notification_slides[' + i + '][html]';
        });
    }

    document.getElementById('add-notification-slide').addEventListener('click', function() {
        var list = document.getElementById('notification-slides-list');
        var id = 'slide_new_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
        var wrap = document.createElement('div');
        wrap.className = 'notification-slide-row border border-black/10 rounded-lg p-4 bg-[#f6f5f4]';
        wrap.setAttribute('data-slide-id', id);
        wrap.innerHTML = '<div class="flex items-center justify-between mb-3">' +
            '<span class="text-sm font-medium text-[#31302e]">Slide <span class="slide-index-label">0</span></span>' +
            '<div class="flex items-center gap-2">' +
            '<button type="button" class="slide-move-up px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5">Up</button>' +
            '<button type="button" class="slide-move-down px-2 py-1 text-xs font-medium rounded border border-black/10 bg-white text-[#615d59] hover:bg-black/5">Down</button>' +
            '<button type="button" class="slide-remove px-2 py-1 text-xs font-medium rounded border border-red-200 text-red-700 bg-white hover:bg-red-50">Remove</button>' +
            '</div></div>' +
            '<textarea id="notification_slide_' + id + '" name="notification_slides[0][html]" class="notification-slide-editor w-full px-3 py-2 border border-black/10 rounded-md min-h-[120px]" rows="4"></textarea>';
        list.appendChild(wrap);
        reindexSlideNames();
        renumberSlides();
        var ta = wrap.querySelector('textarea');
        initNotificationEditor(ta);
        bindRowButtons(wrap);
    });

    function bindRowButtons(row) {
        row.querySelector('.slide-remove').addEventListener('click', function() {
            var ta = row.querySelector('textarea.notification-slide-editor');
            destroyEditorForTextarea(ta);
            row.remove();
            reindexSlideNames();
            renumberSlides();
            if (!document.querySelector('#notification-slides-list .notification-slide-row')) {
                document.getElementById('add-notification-slide').click();
            }
        });
        row.querySelector('.slide-move-up').addEventListener('click', function() {
            var prev = row.previousElementSibling;
            if (prev) {
                var ta = row.querySelector('textarea');
                destroyEditorForTextarea(ta);
                row.parentNode.insertBefore(row, prev);
                reindexSlideNames();
                renumberSlides();
                initNotificationEditor(row.querySelector('textarea'));
                if (prev.querySelector('textarea')) initNotificationEditor(prev.querySelector('textarea'));
            }
        });
        row.querySelector('.slide-move-down').addEventListener('click', function() {
            var next = row.nextElementSibling;
            if (next) {
                var ta = row.querySelector('textarea');
                var nta = next.querySelector('textarea');
                destroyEditorForTextarea(ta);
                destroyEditorForTextarea(nta);
                row.parentNode.insertBefore(next, row);
                reindexSlideNames();
                renumberSlides();
                initNotificationEditor(row.querySelector('textarea'));
                initNotificationEditor(next.querySelector('textarea'));
            }
        });
    }

    document.querySelectorAll('#notification-slides-list .notification-slide-row').forEach(bindRowButtons);

    document.getElementById('sitePageNotificationForm').addEventListener('submit', function() {
        if (typeof tinymce !== 'undefined') tinymce.triggerSave();
    });
})();
</script>
@endpush
