@extends('admin.layouts.app')

@section('title', 'Create Legal Document')

@php
    $missingFixedTypes = $formData['missing_fixed_types'] ?? [];
    $fixedTypeLabels = $formData['fixed_type_labels'] ?? [];
@endphp

@section('content')
<div class="p-6 legal-editor-page">
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="z-40 bg-white rounded-xl border border-black/10 px-6 py-5 legal-soft-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px]">Create legal document</h1>
                    <p class="text-[#615d59] mt-1">Add a new fixed or custom legal document in Traditional Chinese.</p>
                </div>
            </div>
        </div>

        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                <p class="text-sm font-semibold text-red-800 mb-1">Please fix the following errors:</p>
                <ul class="text-sm text-red-700 list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.content.legal-documents.store') }}" method="post" class="space-y-6">
            @csrf

            <div class="bg-white rounded-xl border border-black/10 p-6 legal-soft-shadow">
                <h3 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-4 flex items-center">
                    <i class="fas fa-info-circle text-[#0075de] mr-2"></i>
                    Document Information
                </h3>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="type" class="block text-sm font-medium text-[#31302e] mb-2">Document key</label>
                        <input type="text"
                            id="type"
                            name="type"
                            list="legal-document-type-suggestions"
                            value="{{ old('type') }}"
                            placeholder="e.g. privacy or refund_policy"
                            class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] legal-input"
                            required>
                        <datalist id="legal-document-type-suggestions">
                            @foreach(array_keys($fixedTypeLabels) as $fixedType)
                                <option value="{{ $fixedType }}"></option>
                            @endforeach
                        </datalist>
                        <p class="text-xs text-[#615d59] mt-2">Use lowercase letters, numbers, and underscores only.</p>
                    </div>

                    <div>
                        <label for="updated_date" class="block text-sm font-medium text-[#31302e] mb-2">Updated Date</label>
                        <input type="date" id="updated_date" name="updated_date"
                            value="{{ old('updated_date', now()->toDateString()) }}"
                            class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] legal-input">
                    </div>
                </div>

                <div class="mt-6 rounded-lg border border-black/10 bg-[#f6f5f4]/60 p-4 space-y-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-[0.125px] text-[#615d59] mb-2">Status</p>
                        <input type="hidden" name="is_active" value="0">
                        <label class="inline-flex items-center gap-2 text-sm text-[rgba(0,0,0,0.95)]">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}
                                class="rounded border-[#dddddd] text-[#0075de] focus:ring-[#097fe8]">
                            Active document
                        </label>
                    </div>

                    @if(!empty($missingFixedTypes))
                        <div>
                            <p class="text-xs font-medium uppercase tracking-[0.125px] text-[#615d59] mb-2">Missing fixed keys</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($missingFixedTypes as $fixedType)
                                    <button type="button"
                                        class="inline-flex items-center rounded-full bg-[#f2f9ff] px-3 py-1 text-xs font-semibold text-[#097fe8] js-type-pill"
                                        data-value="{{ $fixedType }}">
                                        {{ $fixedTypeLabels[$fixedType] ?? $fixedType }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl border border-black/10 overflow-hidden legal-soft-shadow">
                <div class="border-b border-black/10 bg-[#f6f5f4] px-6 py-4">
                    <h3 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] flex items-center">
                        <i class="fas fa-language text-[#0075de] mr-2"></i>
                        內容（繁體中文）
                    </h3>
                </div>
                <div class="p-6">
                    <label for="description_tc" class="block text-sm font-medium text-[#31302e] mb-2">內容描述</label>
                    <textarea id="description_tc" name="translations[tc][description]" rows="16"
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] legal-input"
                        placeholder="輸入內容（繁體中文）...">{{ old('translations.tc.description') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.content.legal-documents.index') }}"
                    class="inline-flex items-center px-6 py-2 bg-black/5 text-[rgba(0,0,0,0.95)] text-sm font-semibold rounded-md border border-black/10 hover:bg-black/10 transition-all duration-200">
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex items-center px-6 py-2 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab] transition-all duration-200">
                    <i class="fas fa-save mr-2"></i>Create Document
                </button>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    .legal-editor-page {
        color: rgba(0, 0, 0, 0.95);
    }

    .legal-soft-shadow {
        box-shadow: rgba(0, 0, 0, 0.04) 0px 4px 18px,
                    rgba(0, 0, 0, 0.027) 0px 2.025px 7.84688px,
                    rgba(0, 0, 0, 0.02) 0px 0.8px 2.925px,
                    rgba(0, 0, 0, 0.01) 0px 0.175px 1.04062px;
    }

    .legal-input {
        color: rgba(0, 0, 0, 0.9);
        background: #ffffff;
    }

    .legal-input::placeholder {
        color: #a39e98;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (document.getElementById('description_tc')) {
        tinymce.init({
            selector: '#description_tc',
            height: 500,
            menubar: 'file edit view insert format tools table help',
            toolbar_mode: 'sliding',
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media table | hr blockquote | code fullscreen | removeformat | help',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:1.6; }',
            placeholder: '輸入內容（繁體中文）...',
            branding: false,
            promotion: false
        });
    }

    document.querySelectorAll('.js-type-pill').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById('type');
            if (!input) {
                return;
            }
            input.value = button.getAttribute('data-value') || '';
            input.focus();
        });
    });
});
</script>
@endpush
@endsection
