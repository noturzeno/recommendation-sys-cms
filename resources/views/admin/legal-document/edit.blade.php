@extends('admin.layouts.app')

@php
    $documentTitleMap = [
        'privacy' => 'Privacy Policy',
        'terms_and_conditions' => 'Terms and Conditions',
        'merchant_terms_of_service' => 'Merchant Terms of Service',
        'copyright_policy' => 'Copyright Policy',
    ];
    $documentTitle = $documentTitleMap[$document->type] ?? ucfirst(str_replace('_', ' ', $document->type));
@endphp

@section('title', 'Edit '.$documentTitle)

@section('content')
<div class="p-6 legal-editor-page">
    <div class="max-w-6xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="z-40 bg-white rounded-xl border border-black/10 px-6 py-5 legal-soft-shadow">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px]">
                    Edit {{ $documentTitle }}
                </h1>
                <p class="text-[#615d59] mt-1">Manage legal document content in Traditional Chinese</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-black/10 bg-[#f2f9ff] p-4 text-sm text-[rgba(0,0,0,0.95)]">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form Section -->
    <form id="legalDocumentForm" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Document Info -->
        <div class="bg-white rounded-xl border border-black/10 p-6 legal-soft-shadow">
            <h3 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-4 flex items-center">
                <i class="fas fa-info-circle text-[#0075de] mr-2"></i>
                Document Information
            </h3>
            
            <!-- Hidden field to preserve document type -->
            <input type="hidden" name="type" value="{{ $document->type }}">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="space-y-4">
                    <!-- Updated Date -->
                    <div>
                        <label for="updated_date" class="block text-sm font-medium text-[#31302e] mb-2">Updated Date</label>
                        <input type="date" id="updated_date" name="updated_date"
                               value="{{ optional($document->updated_date)->format('Y-m-d') }}"
                               class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] legal-input">
                    </div>

                    <div>
                        <p class="block text-sm font-medium text-[#31302e] mb-2">Status</p>
                        <input type="hidden" name="is_active" value="0">
                        <label class="inline-flex items-center gap-2 text-sm text-[rgba(0,0,0,0.95)]">
                            <input id="is_active" type="checkbox" name="is_active" value="1" {{ $document->is_active ? 'checked' : '' }}
                                class="rounded border-[#dddddd] text-[#0075de] focus:ring-[#097fe8]">
                            Active document
                        </label>
                    </div>

                    <!-- Metadata -->
                    <div class="rounded-lg border border-black/10 bg-[#f6f5f4]/60 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs font-medium uppercase tracking-[0.125px] text-[#615d59]">Document Type</span>
                            <span class="inline-flex items-center rounded-full bg-[#f2f9ff] px-2 py-1 text-xs font-semibold text-[#097fe8]">
                                {{ $documentTitle }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs font-medium uppercase tracking-[0.125px] text-[#615d59]">Languages</span>
                            <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">TC</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs font-medium uppercase tracking-[0.125px] text-[#615d59]">Current Status</span>
                            <span id="document_status_badge" class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $document->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                {{ $document->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Banner Image -->
                <div class="lg:col-span-2 hidden">
                    <label class="block text-sm font-medium text-[#31302e] mb-2">Banner Image</label>
                    
                    <!-- Modern Upload Interface -->
                    <div class="border-2 border-dashed border-black/10 rounded-xl p-8 text-center hover:border-[#0075de] transition-colors duration-200 bg-[#f6f5f4]/40 {{ $document->banner_image ? 'hidden' : '' }}"
                        id="banner_upload_area">
                        <!-- Default Upload Content (shown when no image) -->
                        <div id="banner_upload_default_content">
                            <!-- Upload Icon and Text -->
                            <div class="flex flex-col items-center">
                                <div class="relative mb-4">
                                    <div class="w-16 h-16 bg-[#f2f9ff] rounded-full flex items-center justify-center">
                                        <i class="fas fa-images text-2xl text-[#0075de]"></i>
                                    </div>
                                    <div class="absolute -top-1 -right-1 w-6 h-6 bg-[#f2f9ff] rounded-full flex items-center justify-center border border-[#097fe8]/20">
                                        <i class="fas fa-plus text-xs text-[#097fe8]"></i>
                                    </div>
                                </div>

                                <p class="text-lg font-medium text-[#31302e] mb-1">
                                    Drop your image here, or <span
                                        class="text-[#0075de] cursor-pointer hover:text-[#005bab] font-medium"
                                        id="banner_browse_text">browse</span>
                                </p>
                                <p class="text-sm text-[#a39e98] mb-4">Supports: PNG, JPG, JPEG, WEBP</p>

                                <!-- Hidden File Input -->
                                <input type="file" id="banner_image_file" name="banner_image_file" accept="image/*"
                                    class="hidden">
                                <!-- Hidden URL Input (for storing URL after upload or URL import) -->
                                <input type="hidden" id="banner_image" name="banner_image" 
                                       value="{{ $document->banner_image }}">
                            </div>

                            <!-- Separator -->
                            <div class="relative my-6">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-gray-300"></div>
                                </div>
                                <div class="relative flex justify-center text-sm">
                                    <span class="px-2 bg-white text-gray-500">or</span>
                                </div>
                            </div>

                            <!-- URL Import Section -->
                            <div class="text-left">
                                <label class="block text-sm font-medium text-[#31302e] mb-2">Import from URL</label>
                                <div class="flex gap-2">
                                    <input type="url" id="banner_image_url" placeholder="Add file URL"
                                        class="flex-1 px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] legal-input">
                                    <button type="button" id="banner_import_from_url"
                                        class="px-4 py-2 border border-black/10 rounded-md text-[#31302e] hover:bg-[#f6f5f4] focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] transition-colors duration-200">
                                        Import
                                    </button>
                                </div>
                                <p class="text-sm mt-2">
                                    <button type="button" id="banner_lfm_pick" class="text-[#0075de] font-semibold hover:underline">Choose from file manager</button>
                                </p>
                            </div>
                        </div>

                        <!-- Image Preview Content (shown when image is selected) -->
                        <div id="banner_upload_preview_content" class="hidden">
                            <div class="flex flex-col items-center">
                                <div class="relative mb-4">
                                    <img id="banner_preview_image" src="" alt="Banner preview"
                                        class="max-w-full max-h-64 object-contain rounded-lg border border-gray-300 shadow-sm">
                                    <button type="button" id="banner_remove_image"
                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 transition-colors duration-200"
                                        title="Remove selected image">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <p class="text-sm text-[#615d59] font-medium">Image selected</p>
                                <p class="text-xs text-[#a39e98] mt-1">Click the × to remove or select a different image</p>
                            </div>
                        </div>
                    </div>

                    <!-- Existing Image (if URL is already set) -->
                    @if($document->banner_image)
                    <div id="banner_existing_image_container" class="mt-4 relative inline-block">
                        <div class="relative">
                            <img src="{{ $document->banner_image }}" alt="Current banner"
                                class="max-w-full max-h-64 object-contain rounded-lg border border-gray-300 shadow-sm"
                                onerror="this.style.display='none'; document.getElementById('banner_existing_image_container').style.display='none';">
                            <button type="button" id="banner_remove_existing_image"
                                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 transition-colors duration-200"
                                title="Remove current image">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <p class="text-xs text-[#a39e98] mt-1">Current banner image</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="bg-white rounded-xl border border-black/10 overflow-hidden legal-soft-shadow">
            <div class="border-b border-black/10 bg-[#f6f5f4]">
                <div class="flex items-center justify-between px-6 py-4">
                    <h3 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] flex items-center">
                        <i class="fas fa-language text-[#0075de] mr-2"></i>
                        內容（繁體中文）
                    </h3>
                </div>
            </div>

            <div class="p-6">
                <label for="description_tc" class="block text-sm font-medium text-[#31302e] mb-2">
                    內容描述
                </label>
                <textarea id="description_tc" name="translations[tc][description]" rows="20"
                          class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] legal-input"
                          placeholder="輸入內容（繁體中文）...">@php
                    $tcTranslation = $document->translations->firstWhere('locale', 'tc');
                    echo $tcTranslation ? $tcTranslation->description : '';
                @endphp</textarea>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.content.legal-documents.index') }}" 
               class="inline-flex items-center px-6 py-2 bg-black/5 text-[rgba(0,0,0,0.95)] text-sm font-semibold rounded-md border border-black/10 hover:bg-black/10 transition-all duration-200">
                Cancel
            </a>
            <button type="submit" 
                    class="inline-flex items-center px-6 py-2 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab] transition-all duration-200">
                <i class="fas fa-save mr-2"></i>Save Changes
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
<!-- TinyMCE HTML Editor -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
// Document type for messages
const documentType = @json($documentTitle);
const documentId = {{ $document->id }};
let hasUnsavedLocalChanges = false;

// Function to load fresh document content
async function loadFreshDocumentContent() {
    try {
        const response = await fetch(`{{ route("admin.content.legal-documents.show", $document->id) }}?_=${Date.now()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Cache-Control': 'no-cache'
            },
            cache: 'no-store'
        });
        
        if (response.ok) {
            const data = await response.json();
            if (data && data.translations) {
                const tcTextarea = document.getElementById('description_tc');

                if (tcTextarea && data.translations.tc && data.translations.tc.description !== undefined) {
                    tcTextarea.value = data.translations.tc.description || '';
                }

                const activeCheckbox = document.getElementById('is_active');
                const statusBadge = document.getElementById('document_status_badge');
                if (activeCheckbox && data.is_active !== undefined) {
                    activeCheckbox.checked = !!data.is_active;
                }
                if (statusBadge && data.is_active !== undefined) {
                    statusBadge.textContent = data.is_active ? 'Active' : 'Inactive';
                    statusBadge.className = data.is_active
                        ? 'inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold bg-green-100 text-green-800'
                        : 'inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold bg-gray-200 text-gray-700';
                }
                
                return data;
            }
        }
    } catch (error) {
        console.warn('Failed to load fresh document content:', error);
        // Continue even if fetch fails
    }
    return null;
}

document.addEventListener('DOMContentLoaded', async function() {
    // Load fresh content first to ensure we have the latest data
    await loadFreshDocumentContent();
    
    // Initialize TinyMCE after a short delay to ensure DOM is ready
    setTimeout(function() {
        // Initialize TinyMCE for Traditional Chinese content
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
                toolbar: 'undo redo | blocks fontfamily fontsize | ' +
                    'bold italic underline strikethrough | forecolor backcolor | ' +
                    'alignleft aligncenter alignright alignjustify | ' +
                    'bullist numlist outdent indent | ' +
                    'link image media table | hr blockquote | ' +
                    'code fullscreen | removeformat | help',
                content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:1.6; }',
                placeholder: '輸入內容（繁體中文）...',
                branding: false,
                promotion: false,
                file_picker_types: 'image media file',
                file_picker_callback: typeof window.getTinyMceLfmFilePickerCallback === 'function' ? window.getTinyMceLfmFilePickerCallback() : undefined,
                setup: function(editor) {
                    editor.on('init', function() {
                        console.log('TinyMCE Traditional Chinese editor initialized');
                        // Ensure content is set after initialization
                        const tcTextarea = document.getElementById('description_tc');
                        if (tcTextarea && tcTextarea.value) {
                            editor.setContent(tcTextarea.value);
                        }
                    });
                    editor.on('input change undo redo', function() {
                        hasUnsavedLocalChanges = true;
                    });
                }
            });
        }
    }, 100);
    
    // Helper function to update TinyMCE editors with textarea content
    function updateTinyMCEEditors() {
        if (typeof tinymce !== 'undefined') {
            const tcEditor = tinymce.get('description_tc');

            if (tcEditor) {
                const tcTextarea = document.getElementById('description_tc');
                if (tcTextarea) {
                    tcEditor.setContent(tcTextarea.value || '');
                }
            }
        }
    }
    
    // Refresh content when page becomes visible (handles browser back/forward cache)
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden && !hasUnsavedLocalChanges) {
            // Page became visible, refresh content
            setTimeout(async function() {
                await loadFreshDocumentContent();
                updateTinyMCEEditors();
            }, 100);
        }
    });
    
    // Also refresh on window focus (handles tab switching)
    window.addEventListener('focus', async function() {
        if (hasUnsavedLocalChanges) return;
        await loadFreshDocumentContent();
        updateTinyMCEEditors();
    });
    
    // Handle browser back/forward navigation (pageshow event)
    window.addEventListener('pageshow', function(event) {
        // If page was loaded from cache (back/forward button)
        if (event.persisted && !hasUnsavedLocalChanges) {
            setTimeout(async function() {
                await loadFreshDocumentContent();
                updateTinyMCEEditors();
            }, 100);
        }
    });

    // Banner Image Upload Functionality
    const bannerUploadArea = document.getElementById('banner_upload_area');
    const bannerFileInput = document.getElementById('banner_image_file');
    const bannerUrlInput = document.getElementById('banner_image_url');
    const bannerImageInput = document.getElementById('banner_image');
    const bannerBrowseText = document.getElementById('banner_browse_text');
    const bannerImportBtn = document.getElementById('banner_import_from_url');
    const bannerDefaultContent = document.getElementById('banner_upload_default_content');
    const bannerPreviewContent = document.getElementById('banner_upload_preview_content');
    const bannerPreviewImage = document.getElementById('banner_preview_image');
    const bannerRemoveBtn = document.getElementById('banner_remove_image');
    const bannerRemoveExistingBtn = document.getElementById('banner_remove_existing_image');
    const bannerExistingContainer = document.getElementById('banner_existing_image_container');

    // Show existing image preview if URL exists
    if (bannerImageInput && bannerImageInput.value) {
        const existingUrl = bannerImageInput.value;
        if (existingUrl && !existingUrl.startsWith('data:')) {
            // If it's a URL (not a data URL), show existing container and hide upload area
            if (bannerExistingContainer) {
                bannerExistingContainer.style.display = 'block';
            }
            if (bannerUploadArea) {
                bannerUploadArea.classList.add('hidden');
            }
        } else if (existingUrl && existingUrl.startsWith('data:')) {
            // If it's a data URL (preview), show preview but keep upload area visible
            if (bannerPreviewContent && bannerPreviewImage) {
                bannerPreviewImage.src = existingUrl;
                bannerDefaultContent.classList.add('hidden');
                bannerPreviewContent.classList.remove('hidden');
            }
            // Keep upload area visible when showing preview
            if (bannerUploadArea) {
                bannerUploadArea.classList.remove('hidden');
            }
        }
    }

    // Browse button click
    if (bannerBrowseText && bannerFileInput) {
        bannerBrowseText.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation(); // Prevent event from bubbling to upload area
            bannerFileInput.click();
        });
    }

    // Upload area click
    if (bannerUploadArea && bannerFileInput) {
        bannerUploadArea.addEventListener('click', function(e) {
            // Don't trigger if clicking on browse text (it has its own handler)
            if (e.target === bannerBrowseText || e.target.closest('#banner_browse_text')) {
                return;
            }
            
            if (e.target === bannerUploadArea || e.target.closest('#banner_upload_default_content')) {
                if (!bannerPreviewContent || !bannerPreviewContent.classList.contains('hidden')) {
                    return; // Don't trigger if preview is showing
                }
                bannerFileInput.click();
            }
        });
    }

    // File input change
    if (bannerFileInput) {
        bannerFileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                processBannerFile(file);
            }
        });
    }

    // Drag and drop functionality
    if (bannerUploadArea) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            bannerUploadArea.addEventListener(eventName, preventDefaults, false);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            bannerUploadArea.addEventListener(eventName, function() {
                bannerUploadArea.classList.add('border-orange-500', 'bg-blue-50');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            bannerUploadArea.addEventListener(eventName, function() {
                bannerUploadArea.classList.remove('border-orange-500', 'bg-blue-50');
            }, false);
        });

        bannerUploadArea.addEventListener('drop', function(e) {
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                processBannerFile(files[0]);
            }
        });
    }

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    function processBannerFile(file) {
        // Validate file type
        if (!file.type.match('image.*')) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid File Type',
                    text: 'Please select an image file (PNG, JPG, JPEG, WEBP)',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#f59e0b'
                });
            } else {
                alert('Please select an image file (PNG, JPG, JPEG, WEBP)');
            }
            return;
        }

        // Validate file size (5MB limit)
        if (file.size > 5 * 1024 * 1024) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'File Too Large',
                    text: 'Image size must be less than 5MB',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#f59e0b'
                });
            } else {
                alert('Image size must be less than 5MB');
            }
            return;
        }

        // Create preview
        const reader = new FileReader();
        reader.onload = function(e) {
            const dataUrl = e.target.result;
            
            // Show preview (keep upload area visible, just switch content)
            if (bannerPreviewImage) {
                bannerPreviewImage.src = dataUrl;
            }
            if (bannerDefaultContent) {
                bannerDefaultContent.classList.add('hidden');
            }
            if (bannerPreviewContent) {
                bannerPreviewContent.classList.remove('hidden');
            }
            
            // Keep upload area visible, just hide existing image container
            if (bannerUploadArea) {
                bannerUploadArea.classList.remove('hidden');
            }
            if (bannerExistingContainer) {
                bannerExistingContainer.style.display = 'none';
            }
            
            // Store file in file input for proper upload (not data URL)
            // The file will be uploaded with the form and converted to a URL on the server
            if (bannerFileInput) {
                // Create a new FileList with the file
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                bannerFileInput.files = dataTransfer.files;
            }
            
            // Clear the hidden URL input (file will be uploaded separately)
            if (bannerImageInput) {
                bannerImageInput.value = '';
            }
        };
        reader.readAsDataURL(file);
    }

    function applyBannerFromLibraryUrl(url) {
        if (!url || !bannerImageInput) return;
        if (bannerFileInput) bannerFileInput.value = '';
        if (bannerUrlInput) bannerUrlInput.value = '';
        bannerImageInput.value = url;
        if (bannerPreviewImage) bannerPreviewImage.src = url;
        if (bannerDefaultContent) bannerDefaultContent.classList.add('hidden');
        if (bannerPreviewContent) bannerPreviewContent.classList.remove('hidden');
        if (bannerUploadArea) bannerUploadArea.classList.remove('hidden');
        if (bannerExistingContainer) bannerExistingContainer.style.display = 'none';
        if (typeof hasUnsavedLocalChanges !== 'undefined') hasUnsavedLocalChanges = true;
    }

    const bannerLfmBtn = document.getElementById('banner_lfm_pick');
    if (bannerLfmBtn && typeof window.openAdminLfmImagePicker === 'function') {
        bannerLfmBtn.addEventListener('click', function () {
            window.openAdminLfmImagePicker(applyBannerFromLibraryUrl);
        });
    }

    // Remove image button
    if (bannerRemoveBtn) {
        bannerRemoveBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Clear file input
            if (bannerFileInput) {
                bannerFileInput.value = '';
            }
            
            // Clear hidden input
            if (bannerImageInput) {
                bannerImageInput.value = '';
            }
            
            // Show upload area and default content, hide preview
            if (bannerUploadArea) {
                bannerUploadArea.classList.remove('hidden');
            }
            if (bannerDefaultContent) {
                bannerDefaultContent.classList.remove('hidden');
            }
            if (bannerPreviewContent) {
                bannerPreviewContent.classList.add('hidden');
            }
            // Show existing container if it exists
            if (bannerExistingContainer && bannerImageInput && bannerImageInput.value && !bannerImageInput.value.startsWith('data:')) {
                bannerExistingContainer.style.display = 'block';
            }
        });
    }

    // Remove existing image button
    if (bannerRemoveExistingBtn) {
        bannerRemoveExistingBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Clear hidden input
            if (bannerImageInput) {
                bannerImageInput.value = '';
            }
            
            // Hide existing container and show upload area
            if (bannerExistingContainer) {
                bannerExistingContainer.style.display = 'none';
            }
            if (bannerUploadArea) {
                bannerUploadArea.classList.remove('hidden');
            }
        });
    }

    // Import from URL
    if (bannerImportBtn && bannerUrlInput) {
        bannerImportBtn.addEventListener('click', function() {
            const url = bannerUrlInput.value.trim();
            if (!url) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'URL Required',
                        text: 'Please enter a valid image URL',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#f59e0b'
                    });
                } else {
                    alert('Please enter a valid image URL');
                }
                return;
            }

            // Validate URL format
            try {
                new URL(url);
            } catch (error) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid URL',
                        text: 'Please enter a valid URL format (e.g., https://example.com/image.jpg)',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#dc2626'
                    });
                } else {
                    alert('Please enter a valid URL format');
                }
                bannerImportBtn.disabled = false;
                bannerImportBtn.textContent = originalText;
                return;
            }

            // Validate and truncate URL if it exceeds 255 characters
            let finalUrl = url;
            if (url.length > 255) {
                finalUrl = url.substring(0, 255);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'URL Truncated',
                        text: 'Image URL exceeded 255 characters and has been truncated. Consider uploading the image file instead for better results.',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#f59e0b',
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            }

            // Show loading state
            bannerImportBtn.disabled = true;
            const originalText = bannerImportBtn.textContent;
            bannerImportBtn.textContent = 'Importing...';

            // Fetch image from URL (use truncated URL if needed)
            fetch(finalUrl)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`Failed to fetch image: ${response.status} ${response.statusText}`);
                    }
                    if (!response.headers.get('content-type')?.startsWith('image/')) {
                        throw new Error('URL does not point to an image file');
                    }
                    return response.blob();
                })
                .then(blob => {
                    // Validate it's an image
                    if (!blob.type.startsWith('image/')) {
                        throw new Error('URL does not point to an image');
                    }

                    // Validate file size (5MB limit)
                    if (blob.size > 5 * 1024 * 1024) {
                        throw new Error('Image size must be less than 5MB');
                    }

                    // Create File object from blob
                    const fileName = finalUrl.split('/').pop().split('?')[0] || 'imported-image.jpg';
                    const file = new File([blob], fileName, { type: blob.type });
                    
                    // Store the truncated URL in hidden input (max 255 characters)
                    if (bannerImageInput) {
                        bannerImageInput.value = finalUrl.length > 255 ? finalUrl.substring(0, 255) : finalUrl;
                    }

                    // Process the file
                    processBannerFile(file);

                    // Clear URL input
                    bannerUrlInput.value = '';
                    
                    // Reset button
                    bannerImportBtn.disabled = false;
                    bannerImportBtn.textContent = originalText;
                })
                .catch(error => {
                    console.error('Image import error:', error);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Import Failed',
                            text: error.message || 'Failed to import image from URL',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#dc2626'
                        });
                    } else {
                        alert(error.message || 'Failed to import image from URL');
                    }
                    bannerImportBtn.disabled = false;
                    bannerImportBtn.textContent = originalText;
                });
        });
    }

});

const legalDocumentForm = document.getElementById('legalDocumentForm');
if (legalDocumentForm) {
    legalDocumentForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Save TinyMCE content to textareas before form submission
        if (typeof tinymce !== 'undefined') {
            try {
                tinymce.triggerSave();
            } catch (error) {
                console.warn('Error saving TinyMCE content:', error);
            }
        }
        
        // Validate and truncate banner_image URL if it exceeds 255 characters
        const bannerImageInput = document.getElementById('banner_image');
        if (bannerImageInput && bannerImageInput.value && bannerImageInput.value.length > 255) {
            // Truncate the URL to 255 characters
            const truncatedUrl = bannerImageInput.value.substring(0, 255);
            bannerImageInput.value = truncatedUrl;
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'URL Truncated',
                    text: 'Banner image URL exceeded 255 characters and has been truncated. Consider uploading the image file instead for better results.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#f59e0b',
                    timer: 3000,
                    timerProgressBar: true
                });
            }
        }
        
        const formData = new FormData(this);
        const submitButton = this.querySelector('button[type="submit"]');
        if (!submitButton) {
            console.error('Submit button not found');
            return;
        }
        
        const originalText = submitButton.innerHTML;
        
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
        
        try {
            const response = await fetch('{{ route("admin.content.legal-documents.update", $document->id) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                    'X-HTTP-Method-Override': 'PUT',
                    'Accept': 'application/json',
                },
                body: formData
            });
            
            let data;
            try {
                data = await response.json();
            } catch (jsonError) {
                console.error('Error parsing JSON response:', jsonError);
                throw new Error('Invalid response from server');
            }
            
            if (response.ok) {
                // Update form fields with response data
                if (data.document) {
                    updateFormWithResponseData(data.document);
                }
                hasUnsavedLocalChanges = false;
                
                // Show success message
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: documentType + ' updated successfully!',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#f59e0b',
                        timer: 2000,
                        timerProgressBar: true
                    });
                } else {
                    alert(documentType + ' updated successfully!');
                }
                
                // Reset submit button
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
            } else {
                // Handle validation errors
                if (data.errors && typeof data.errors === 'object') {
                    let errorMessage = 'Please fix the following errors:\n';
                    Object.keys(data.errors).forEach(key => {
                        if (Array.isArray(data.errors[key])) {
                            errorMessage += '- ' + data.errors[key][0] + '\n';
                        } else {
                            errorMessage += '- ' + data.errors[key] + '\n';
                        }
                    });
                    
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            html: errorMessage.replace(/\n/g, '<br>'),
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#dc2626'
                        });
                    } else {
                        alert(errorMessage);
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Update Failed',
                            text: data.message || 'Failed to update ' + documentType.toLowerCase(),
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#dc2626'
                        });
                    } else {
                        alert(data.message || 'Failed to update ' + documentType.toLowerCase());
                    }
                }
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
            }
        } catch (error) {
            console.error('Error:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while updating the ' + documentType.toLowerCase() + '. Please try again.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc2626'
                });
            } else {
                alert('An error occurred while updating the ' + documentType.toLowerCase() + '. Please try again.');
            }
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        }
    });
}

// Function to update form fields with response data
function updateFormWithResponseData(docData) {
    if (!docData) {
        console.warn('No document data provided to updateFormWithResponseData');
        return;
    }
    
    // Update updated_date field
    if (docData.updated_date) {
        const updatedDateInput = document.getElementById('updated_date');
        if (updatedDateInput) {
            try {
                const date = new Date(docData.updated_date);
                if (!isNaN(date.getTime())) {
                    const formattedDate = date.toISOString().split('T')[0];
                    updatedDateInput.value = formattedDate;
                }
            } catch (error) {
                console.warn('Error parsing updated_date:', error);
            }
        }
    }
    
    // Update banner image if changed
    if (docData.banner_image !== undefined) {
        const bannerImageInput = document.getElementById('banner_image');
        const bannerUploadArea = document.getElementById('banner_upload_area');
        const bannerPreviewImage = document.getElementById('banner_preview_image');
        const bannerDefaultContent = document.getElementById('banner_upload_default_content');
        const bannerPreviewContent = document.getElementById('banner_upload_preview_content');
        const bannerExistingContainer = document.getElementById('banner_existing_image_container');
        
        if (bannerImageInput) {
            bannerImageInput.value = docData.banner_image || '';
        }
        
        // If it's a URL (not data URL), show existing container
        if (docData.banner_image && !docData.banner_image.startsWith('data:')) {
            if (bannerExistingContainer) {
                const existingImg = bannerExistingContainer.querySelector('img');
                if (existingImg) {
                    existingImg.src = docData.banner_image;
                }
                bannerExistingContainer.style.display = 'block';
            }
            // Hide upload area and preview if showing
            if (bannerUploadArea) {
                bannerUploadArea.classList.add('hidden');
            }
            if (bannerPreviewContent) {
                bannerPreviewContent.classList.add('hidden');
            }
            if (bannerDefaultContent) {
                bannerDefaultContent.classList.remove('hidden');
            }
        } else if (docData.banner_image && docData.banner_image.startsWith('data:')) {
            // If it's a data URL (new upload), show preview but keep upload area visible
            if (bannerPreviewImage) {
                bannerPreviewImage.src = docData.banner_image;
            }
            // Keep upload area visible when showing preview (preview is inside upload area)
            if (bannerUploadArea) {
                bannerUploadArea.classList.remove('hidden');
            }
            if (bannerDefaultContent) {
                bannerDefaultContent.classList.add('hidden');
            }
            if (bannerPreviewContent) {
                bannerPreviewContent.classList.remove('hidden');
            }
            if (bannerExistingContainer) {
                bannerExistingContainer.style.display = 'none';
            }
        } else if (!docData.banner_image) {
            // Clear banner image - show upload area
            if (bannerUploadArea) {
                bannerUploadArea.classList.remove('hidden');
            }
            if (bannerDefaultContent) {
                bannerDefaultContent.classList.remove('hidden');
            }
            if (bannerPreviewContent) {
                bannerPreviewContent.classList.add('hidden');
            }
            if (bannerExistingContainer) {
                bannerExistingContainer.style.display = 'none';
            }
        }
    }
    
    // Update TinyMCE editor with TC translation
    if (docData.translations && typeof tinymce !== 'undefined') {
        if (docData.translations.tc && docData.translations.tc.description !== undefined) {
            try {
                const tcEditor = tinymce.get('description_tc');
                if (tcEditor) {
                    tcEditor.setContent(docData.translations.tc.description || '');
                } else {
                    // If editor not initialized yet, update textarea
                    const tcTextarea = document.getElementById('description_tc');
                    if (tcTextarea) {
                        tcTextarea.value = docData.translations.tc.description || '';
                    }
                }
            } catch (error) {
                console.warn('Error updating Traditional Chinese editor:', error);
            }
        }
    }

    if (docData.is_active !== undefined) {
        const activeCheckbox = document.getElementById('is_active');
        const statusBadge = document.getElementById('document_status_badge');
        if (activeCheckbox) {
            activeCheckbox.checked = !!docData.is_active;
        }
        if (statusBadge) {
            statusBadge.textContent = docData.is_active ? 'Active' : 'Inactive';
            statusBadge.className = docData.is_active
                ? 'inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold bg-green-100 text-green-800'
                : 'inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold bg-gray-200 text-gray-700';
        }
    }
}
</script>
@endpush
@endsection

