@extends('admin.layouts.app')

@section('title', 'Page Builder: ' . $page->title)
@section('page-title', 'Page Builder')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.cms.pages.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-900 transition-colors">
            <i class="fas fa-arrow-left"></i>
            Back to Listing
        </a>
    </div>

    <!-- Help Section -->
    <div class="mb-6 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg shadow-sm overflow-hidden">
        <button type="button" 
                onclick="toggleHelpSection()"
                class="w-full flex items-center justify-between gap-4 p-4 sm:p-5 hover:bg-blue-100/50 transition-colors text-left">
            <div class="flex items-center gap-3 flex-1">
                <div class="flex-shrink-0">
                    <i class="fas fa-question-circle text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-base font-semibold text-gray-900">Need Help?</h3>
            </div>
            <div class="flex items-center gap-2">
                <i id="help-toggle-icon" class="fas fa-chevron-down text-gray-500 transition-transform duration-200"></i>
            </div>
        </button>
        <div id="help-content" class="hidden px-4 sm:px-5 pb-4 sm:pb-5">
            <div class="pl-11">
                <p class="text-sm text-gray-700 mb-3">Download our comprehensive Page Builder User Guide to learn how to create and customize pages effectively.</p>
                <a href="{{ asset('guides/PAGE_BUILDER_USER_GUIDE.pdf') }}" 
                   download="PAGE_BUILDER_USER_GUIDE.pdf"
                   class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors shadow-sm hover:shadow-md">
                    <i class="fas fa-download"></i>
                    Download User Guide (PDF)
                </a>
            </div>
        </div>
    </div>

    <script>
        function toggleHelpSection() {
            const content = document.getElementById('help-content');
            const icon = document.getElementById('help-toggle-icon');
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            } else {
                content.classList.add('hidden');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        }
    </script>

    <div class="space-y-6">
        <div class="bg-white rounded-lg shadow border border-gray-200 p-4 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Customize Your Page</h2>
                    <!-- Save & Action Buttons Group -->
                    <div class="flex items-center gap-2 ml-auto">
                        <!-- Auto-Save Status Indicator -->
                        <div id="auto-save-status" class="flex items-center gap-2 text-sm px-3 py-2 rounded-lg transition-all duration-300">
                            <span id="auto-save-status-icon" class="text-gray-400">
                                <i class="fas fa-circle text-xs"></i>
                            </span>
                            <span id="auto-save-status-text" class="text-gray-600">All changes saved</span>
                            <span id="auto-save-status-time" class="text-xs text-gray-400 ml-1"></span>
                        </div>
                        
                        <button id="preview-btn"
                            class="px-4 py-2.5 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition-colors font-medium shadow-sm">
                            <i class="fas fa-eye mr-2"></i>Preview
                        </button>
                    
                        <div class="relative inline-flex">
                            <button id="save-btn"
                                class="px-5 py-2.5 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-l-lg hover:from-orange-600 hover:to-orange-700 transition-all shadow-md hover:shadow-lg">
                                <i class="fas fa-save mr-2"></i>Save
                            </button>
                            <button id="save-dropdown-btn"
                                class="px-3 py-2.5 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-r-lg hover:from-orange-600 hover:to-orange-700 border-l border-orange-400 transition-all shadow-md hover:shadow-lg"
                                type="button" title="More options">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div id="save-dropdown-menu"
                                class="hidden absolute right-0 mt-10 w-56 bg-white rounded-lg shadow-xl border border-gray-200 z-20 overflow-hidden">
                                @if($page->status !== 'published')
                                <button id="save-publish-btn"
                                    class="w-full text-left px-4 py-3 text-sm text-white font-medium hover:bg-green-600 bg-gradient-to-r from-green-500 to-green-600 transition-colors">
                                    <i class="fas fa-check-circle mr-2"></i>Save & Publish
                                </button>
                                @else
                                <form action="{{ route('admin.cms.pages.unpublish', $page) }}" method="POST" class="w-full">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="w-full text-left px-4 py-3 text-sm text-white font-medium hover:bg-gray-600 bg-gradient-to-r from-gray-500 to-gray-600 transition-colors">
                                        <i class="fas fa-times-circle mr-2"></i>Unpublish
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap">
                        
                        <!-- Undo/Redo Buttons -->
                        <div class="flex items-center gap-1 border rounded-lg overflow-hidden">
                            <button id="undo-btn" class="px-3 py-2 bg-white text-gray-700 hover:bg-gray-50 text-sm border-r" title="Undo (Ctrl+Z)">
                                <i class="fas fa-undo text-xs"></i>
                            </button>
                            <button id="redo-btn" class="px-3 py-2 bg-white text-gray-700 hover:bg-gray-50 text-sm" title="Redo (Ctrl+Y)">
                                <i class="fas fa-redo text-xs"></i>
                            </button>
                        </div>
                        
                        <!-- Search/Filter -->
                        <div class="relative">
                            <input type="text" id="block-search-input" placeholder="Search blocks..." 
                                class="px-3 py-2 border rounded-lg text-sm w-48 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="button" id="clear-search-btn" class="hidden absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>
                        
                        <!-- Bulk Actions -->
                        <div class="flex items-center gap-1 border rounded-lg overflow-hidden">
                            <button id="select-all-blocks-btn" class="px-3 py-2 bg-white text-gray-700 hover:bg-gray-50 text-sm border-r" title="Select All">
                                <i class="fas fa-check-square text-xs"></i>
                            </button>
                            <button id="bulk-delete-btn" class="px-3 py-2 bg-white text-red-600 hover:bg-red-50 text-sm border-r disabled:opacity-50 disabled:cursor-not-allowed" title="Delete Selected" disabled>
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                            <button id="bulk-duplicate-btn" class="px-3 py-2 bg-white text-blue-600 hover:bg-blue-50 text-sm disabled:opacity-50 disabled:cursor-not-allowed" title="Duplicate Selected" disabled>
                                <i class="fas fa-copy text-xs"></i>
                            </button>
                        </div>
                        
                        <!-- Visibility Toggle -->
                        <div class="flex items-center gap-1 border rounded-lg overflow-hidden">
                            <button id="expand-all-blocks-btn" class="px-3 py-2 bg-white text-gray-700 hover:bg-gray-50 text-sm border-r" title="Expand All Blocks">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <button id="collapse-all-blocks-btn" class="px-3 py-2 bg-white text-gray-700 hover:bg-gray-50 text-sm" title="Collapse All Blocks">
                                <i class="fas fa-chevron-up text-xs"></i>
                            </button>
                        </div>
                        
                        <!-- Copy/Paste -->
                        <div class="flex items-center gap-1 border rounded-lg overflow-hidden">
                            <button id="copy-block-btn" class="px-3 py-2 bg-white text-gray-700 hover:bg-gray-50 text-sm border-r" title="Copy Block (Ctrl+C)" disabled>
                                <i class="fas fa-copy text-xs"></i>
                            </button>
                            <button id="paste-block-btn" class="px-3 py-2 bg-white text-gray-700 hover:bg-gray-50 text-sm" title="Paste Block (Ctrl+V)">
                                <i class="fas fa-paste text-xs"></i>
                            </button>
                        </div>
                        
                        <!-- Lock Controls -->
                        <div class="flex items-center gap-1 border rounded-lg overflow-hidden">
                            <button id="bulk-lock-btn" class="px-3 py-2 bg-white text-gray-700 hover:bg-gray-50 text-sm border-r disabled:opacity-50 disabled:cursor-not-allowed" title="Lock/Unlock Selected Blocks" disabled>
                                <i class="fas fa-lock text-xs"></i>
                            </button>
                            <button id="unlock-all-blocks-btn" class="px-3 py-2 bg-white text-gray-700 hover:bg-gray-50 text-sm" title="Unlock All Blocks">
                                <i class="fas fa-unlock text-xs"></i>
                            </button>
                        </div>
                        
                        <button type="button" class="px-4 py-2 border rounded-lg hover:bg-gray-50 text-sm open-add-block" data-default-width="full">
                            <i class="fas fa-plus mr-2"></i>Add block
                        </button>
                        
                      
                    </div>
                </div>
                <div>
                        <h3 class="text-sm font-semibold text-gray-700 mb-2">Blocks (Drag to Reorder)</h3>
                        <ul class="grid grid-cols-1 lg:grid-cols-12 gap-3" id="blocks-list">
                            @forelse($page->blocks as $block)
                                @php
                                    $visibilityRules = is_array($block->visibility_rules) ? $block->visibility_rules : json_decode($block->visibility_rules ?? '{}', true);
                                    $blockWidth = $block->width ?? 'full';
                                    // Always use full width in builder - blocks should stack vertically
                                    // Layout blocks (two_column, three_column) handle side-by-side placement
                                    $colSpanClass = 'lg:col-span-12';
                                @endphp
                                <li class="border rounded-lg p-3 {{ $colSpanClass }}"
                                    data-block-id="{{ $block->id }}" data-width="{{ $blockWidth }}" data-note="{{ $block->note ?? '' }}" data-visibility-rules='@json($visibilityRules ?? [])'>
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2 flex-wrap flex-1 min-w-0">
                                            <!-- Bulk Selection Checkbox -->
                                            <input type="checkbox" class="block-select-checkbox w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 flex-shrink-0" title="Select block">
                                            <span class="cursor-move text-gray-400 flex-shrink-0" title="Drag to reorder"><i class="fas fa-grip-vertical"></i></span>
                                            <span class="text-sm font-medium text-gray-700 truncate">{{ ucfirst(str_replace('_',' ', $block->block_type)) }}</span>
                                            <!-- Block Note Indicator -->
                                            <button type="button" class="block-note-btn text-gray-400 hover:text-yellow-600 text-xs flex-shrink-0 {{ $block->note ? 'text-yellow-600' : '' }}" title="{{ $block->note ? 'Edit note: ' . Str::limit($block->note, 50) : 'Add note' }}" data-block-id="{{ $block->id }}">
                                                <i class="fas fa-sticky-note"></i>
                                            </button>
                                            <!-- Visibility Rules Indicator -->
                                            @php
                                                $visibilityRules = is_array($block->visibility_rules) ? $block->visibility_rules : json_decode($block->visibility_rules ?? '{}', true);
                                                $hasVisibilityRules = !empty($visibilityRules) && (!empty($visibilityRules['enabled']) || !empty($visibilityRules['start_date']) || !empty($visibilityRules['end_date']));
                                            @endphp
                                            <button type="button" class="block-visibility-rules-btn text-gray-400 hover:text-blue-600 text-xs flex-shrink-0 {{ $hasVisibilityRules ? 'text-blue-600' : '' }}" title="{{ $hasVisibilityRules ? 'Edit visibility rules' : 'Set visibility rules' }}" data-block-id="{{ $block->id }}">
                                                <i class="fas fa-eye-slash"></i>
                                            </button>
                                            <div class="flex items-center gap-1 text-xs flex-shrink-0">
                                                <label class="text-gray-600 whitespace-nowrap">Width</label>
                                                <select class="border rounded px-1 py-0.5 header-width">
                                                    <option value="full" @selected(($block->width ?? 'full')==='full')>Full width</option>
                                                    <option value="two-thirds" @selected(($block->width ?? 'full')==='two-thirds')>Two-thirds</option>
                                                    <option value="half" @selected(($block->width ?? 'full')==='half')>Half width</option>
                                                    <option value="third" @selected(($block->width ?? 'full')==='third')>One third</option>
                                                    <option value="quarter" @selected(($block->width ?? 'full')==='quarter')>One quarter</option>
                                                </select>
                                            </div>
                                            <!-- Visibility Toggle -->
                                            <button type="button" class="block-toggle-visibility-btn text-gray-400 hover:text-gray-600 text-xs flex-shrink-0" title="Collapse/Expand block">
                                                <i class="fas fa-chevron-up"></i>
                                            </button>
                                        </div>
                                        <div class="flex items-center gap-1 flex-shrink-0 block-toolbar-buttons">
                                            <form action="{{ route('admin.cms.pages.blocks.update', [$page, $block]) }}" method="POST" class="toggle-width-form hidden">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="block_type" value="{{ $block->block_type }}">
                                                <input type="hidden" name="content" value='@json($block->content)'>
                                                <input type="hidden" name="width" value="{{ $block->width ?? 'full' }}" class="hidden-width-input">
                                            </form>
                                            <!-- Lock/Unlock Button -->
                                            <button type="button" class="block-lock-btn inline-flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-md bg-gray-50 text-gray-600 hover:bg-yellow-50 hover:text-yellow-600 border border-gray-200 hover:border-yellow-300 transition-all duration-200 text-sm font-medium shadow-sm hover:shadow flex-shrink-0" title="Lock/Unlock Block" data-block-id="{{ $block->id }}">
                                                <i class="fas fa-lock text-xs"></i>
                                                <i class="fas fa-lock-open text-xs"></i>
                                            </button>
                                            <button type="button" class="block-duplicate-btn inline-flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-md bg-gray-50 text-gray-600 hover:bg-blue-50 hover:text-blue-600 border border-gray-200 hover:border-blue-300 transition-all duration-200 text-sm font-medium shadow-sm hover:shadow flex-shrink-0" title="Duplicate Block">
                                                <i class="fas fa-copy text-xs"></i>
                                            </button>
                                            <button type="button" class="block-edit-toggle-btn inline-flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-md bg-gray-50 text-gray-600 hover:bg-blue-50 hover:text-blue-600 border border-gray-200 hover:border-blue-300 transition-all duration-200 text-sm font-medium shadow-sm hover:shadow flex-shrink-0" data-block-type="{{ $block->block_type }}" title="Edit Block">
                                                <i class="fas fa-edit text-xs"></i>
                                            </button>
                                            <button type="button" class="block-delete-btn inline-flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-md bg-gray-50 text-gray-600 hover:bg-red-50 hover:text-red-600 border border-gray-200 hover:border-red-300 transition-all duration-200 text-sm font-medium shadow-sm hover:shadow flex-shrink-0" title="Remove Block" data-block-id="{{ $block->id }}">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <form action="{{ route('admin.cms.pages.blocks.update', [$page, $block]) }}" method="POST" class="space-y-2 block-edit-form hidden">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="block_type" value="{{ $block->block_type }}">
                                            <input type="hidden" name="width" value="{{ $block->width ?? 'full' }}" class="hidden-width-input">
                                            @if($block->block_type === 'divider')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Line Style</label>
                                                        <select name="divider-style" class="w-full border rounded px-2 py-1 text-sm divider-style-select">
                                                            <option value="solid" @selected(($content['style'] ?? 'solid') === 'solid')>Solid</option>
                                                            <option value="dashed" @selected(($content['style'] ?? 'solid') === 'dashed')>Dashed</option>
                                                            <option value="dotted" @selected(($content['style'] ?? 'solid') === 'dotted')>Dotted</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Color</label>
                                                        <div class="flex items-center gap-2">
                                                            <input type="color" name="divider-color" value="{{ $content['color'] ?? '#ccc' }}" class="h-8 w-16 border rounded divider-color-input">
                                                            <input type="text" value="{{ $content['color'] ?? '#ccc' }}" class="flex-1 border rounded px-2 py-1 text-sm divider-color-text" placeholder="#ccc">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Width</label>
                                                        <select name="divider-width" class="w-full border rounded px-2 py-1 text-sm divider-width-select">
                                                            <option value="full" @selected(($content['width'] ?? 'full') === 'full')>Full Width</option>
                                                            <option value="half" @selected(($content['width'] ?? 'full') === 'half')>Half Width</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="divider-content-input" value='@json($block->content)'>
                                            @elseif($block->block_type === 'spacer')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                    $currentHeight = $content['height'] ?? '40px';
                                                    $currentSize = $content['size'] ?? null;
                                                    if(!$currentSize && $currentHeight){
                                                        $sizeMap = ['20px' => 'small', '40px' => 'medium', '60px' => 'large', '80px' => 'xlarge'];
                                                        $currentSize = $sizeMap[$currentHeight] ?? null;
                                                    }
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Size (Quick Select)</label>
                                                        <select name="spacer-size" class="w-full border rounded px-2 py-1 text-sm spacer-size-select">
                                                            <option value="">Custom</option>
                                                            <option value="small" @selected($currentSize === 'small')>Small (20px)</option>
                                                            <option value="medium" @selected($currentSize === 'medium' || (!$currentSize && !$currentHeight))>Medium (40px)</option>
                                                            <option value="large" @selected($currentSize === 'large')>Large (60px)</option>
                                                            <option value="xlarge" @selected($currentSize === 'xlarge')>Extra Large (80px)</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                                            Height: <span class="spacer-height-display">{{ $currentHeight }}</span>
                                                        </label>
                                                        <input type="range" name="spacer-height" min="10" max="200" step="5" 
                                                            value="{{ preg_replace('/px/', '', $currentHeight) }}" 
                                                            class="w-full spacer-height-slider">
                                                        <div class="flex items-center justify-between text-xs text-gray-500 mt-1">
                                                            <span>10px</span>
                                                            <span>200px</span>
                                                        </div>
                                                        <input type="text" name="spacer-height-text" value="{{ $currentHeight }}" 
                                                            class="w-full mt-2 border rounded px-2 py-1 text-sm spacer-height-text" 
                                                            placeholder="40px">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="spacer-content-input" value='@json($block->content)'>
                                            @elseif($block->block_type === 'button')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Button Text</label>
                                                        <input type="text" name="button-text" value="{{ $content['text'] ?? 'Click Me' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm button-text-input" 
                                                            placeholder="Click Me">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">URL</label>
                                                        <input type="text" name="button-url" value="{{ $content['url'] ?? '/contact' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm button-url-input" 
                                                            placeholder="/contact">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Link Target</label>
                                                        <select name="button-target" class="w-full border rounded px-2 py-1 text-sm button-target-select">
                                                            <option value="_self" @selected(($content['target'] ?? '_self') === '_self')>Same Window (_self)</option>
                                                            <option value="_blank" @selected(($content['target'] ?? '_self') === '_blank')>New Window (_blank)</option>
                                                            <option value="_parent" @selected(($content['target'] ?? '_self') === '_parent')>Parent Frame (_parent)</option>
                                                            <option value="_top" @selected(($content['target'] ?? '_self') === '_top')>Top Frame (_top)</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Button Style</label>
                                                        <select name="button-style" class="w-full border rounded px-2 py-1 text-sm button-style-select">
                                                            <option value="primary" @selected(($content['style'] ?? 'primary') === 'primary')>Primary</option>
                                                            <option value="secondary" @selected(($content['style'] ?? 'primary') === 'secondary')>Secondary</option>
                                                            <option value="danger" @selected(($content['style'] ?? 'primary') === 'danger')>Danger</option>
                                                            <option value="success" @selected(($content['style'] ?? 'primary') === 'success')>Success</option>
                                                            <option value="warning" @selected(($content['style'] ?? 'primary') === 'warning')>Warning</option>
                                                            <option value="outline" @selected(($content['style'] ?? 'primary') === 'outline')>Outline</option>
                                                            <option value="link" @selected(($content['style'] ?? 'primary') === 'link')>Link</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Button Position</label>
                                                        <select name="button-position" class="w-full border rounded px-2 py-1 text-sm button-position-select">
                                                            <option value="left" @selected(($content['position'] ?? 'left') === 'left')>Left</option>
                                                            <option value="center" @selected(($content['position'] ?? 'left') === 'center')>Center</option>
                                                            <option value="right" @selected(($content['position'] ?? 'left') === 'right')>Right</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="button-content-input" value='@json($block->content)'>
                                            @elseif($block->block_type === 'video')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Video Type</label>
                                                        <select name="video-type" class="w-full border rounded px-2 py-1 text-sm video-type-select">
                                                            <option value="youtube" @selected(($content['type'] ?? 'youtube') === 'youtube')>YouTube</option>
                                                            <option value="vimeo" @selected(($content['type'] ?? 'youtube') === 'vimeo')>Vimeo</option>
                                                            <option value="self_hosted" @selected(($content['type'] ?? 'youtube') === 'self_hosted')>Self-Hosted</option>
                                                        </select>
                                                    </div>
                                                    <div class="video-url-field" style="display: {{ ($content['type'] ?? 'youtube') === 'self_hosted' ? 'none' : 'block' }};">
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Video URL</label>
                                                        <input type="text" name="video-url" value="{{ ($content['type'] ?? 'youtube') === 'vimeo' && isset($content['id']) ? 'https://vimeo.com/' . $content['id'] : (($content['type'] ?? 'youtube') === 'youtube' && isset($content['id']) ? 'https://youtube.com/watch?v=' . $content['id'] : '') }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm video-url-input" 
                                                            placeholder="https://youtube.com/watch?v=... or https://vimeo.com/...">
                                                        <p class="text-xs text-gray-500 mt-1">Paste YouTube or Vimeo URL</p>
                                                    </div>
                                                    <div class="video-src-field" style="display: {{ ($content['type'] ?? 'youtube') === 'self_hosted' ? 'block' : 'none' }};">
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Video File Path</label>
                                                        <input type="text" name="video-src" value="{{ $content['src'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm video-src-input" 
                                                            placeholder="/path/to/video.mp4">
                                                        <p class="text-xs text-gray-500 mt-1">Path to self-hosted video file</p>
                                                    </div>
                                                    <div>
                                                        <label class="flex items-center gap-2 text-xs">
                                                            <input type="checkbox" name="video-autoplay" class="video-autoplay-checkbox" @checked($content['autoplay'] ?? false)>
                                                            <span>Autoplay</span>
                                                        </label>
                                                    </div>
                                                    <div>
                                                        <label class="flex items-center gap-2 text-xs">
                                                            <input type="checkbox" name="video-loop" class="video-loop-checkbox" @checked($content['loop'] ?? false)>
                                                            <span>Loop</span>
                                                        </label>
                                                    </div>
                                                    <div>
                                                        <label class="flex items-center gap-2 text-xs">
                                                            <input type="checkbox" name="video-mute" class="video-mute-checkbox" @checked($content['mute'] ?? false)>
                                                            <span>Muted</span>
                                                        </label>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="video-content-input" value='@json($block->content)'>
                                            @elseif($block->block_type === 'richtext')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                    $htmlContent = $content['html'] ?? '<p>Write something...</p>';
                                                    $style = $content['style'] ?? 'normal';
                                                    $backgroundType = $content['backgroundType'] ?? 'none';
                                                    $backgroundColor = $content['backgroundColor'] ?? '';
                                                    $backgroundImage = $content['backgroundImage'] ?? '';
                                                    $height = $content['height'] ?? 'auto';
                                                    $padding = $content['padding'] ?? '';
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Text Style</label>
                                                        <select name="richtext-style" class="w-full border rounded px-2 py-1 text-sm richtext-style-select">
                                                            <option value="normal" @selected($style === 'normal')>Normal</option>
                                                            <option value="large" @selected($style === 'large')>Large</option>
                                                            <option value="small" @selected($style === 'small')>Small</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Content</label>
                                                        <!-- WYSIWYG Toolbar -->
                                                        <div class="border border-gray-300 rounded-t-lg bg-gray-50 p-2 flex items-center gap-1 flex-wrap">
                                                            <button type="button" class="p-1.5 text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded text-xs richtext-toolbar-btn" data-command="bold" title="Bold">
                                                                <i class="fas fa-bold"></i>
                                                            </button>
                                                            <button type="button" class="p-1.5 text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded text-xs richtext-toolbar-btn" data-command="italic" title="Italic">
                                                                <i class="fas fa-italic"></i>
                                                            </button>
                                                            <button type="button" class="p-1.5 text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded text-xs richtext-toolbar-btn" data-command="underline" title="Underline">
                                                                <i class="fas fa-underline"></i>
                                                            </button>
                                                            <div class="w-px h-4 bg-gray-300"></div>
                                                            <button type="button" class="p-1.5 text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded text-xs richtext-toolbar-btn" data-command="formatBlock" data-arg="h1" title="Heading 1">H1</button>
                                                            <button type="button" class="p-1.5 text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded text-xs richtext-toolbar-btn" data-command="formatBlock" data-arg="h2" title="Heading 2">H2</button>
                                                            <button type="button" class="p-1.5 text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded text-xs richtext-toolbar-btn" data-command="formatBlock" data-arg="p" title="Paragraph">P</button>
                                                            <div class="w-px h-4 bg-gray-300"></div>
                                                            <button type="button" class="p-1.5 text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded text-xs richtext-toolbar-btn" data-command="insertUnorderedList" title="Bullet List">
                                                                <i class="fas fa-list-ul"></i>
                                                            </button>
                                                            <button type="button" class="p-1.5 text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded text-xs richtext-toolbar-btn" data-command="insertOrderedList" title="Numbered List">
                                                                <i class="fas fa-list-ol"></i>
                                                            </button>
                                                            <div class="w-px h-4 bg-gray-300"></div>
                                                            <button type="button" class="p-1.5 text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded text-xs richtext-toolbar-btn richtext-link-btn" title="Insert Link">
                                                                <i class="fas fa-link"></i>
                                                            </button>
                                                            <button type="button" class="p-1.5 text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded text-xs richtext-toolbar-btn richtext-table-btn" title="Insert Table">
                                                                <i class="fas fa-table"></i>
                                                            </button>
                                                            <button type="button" class="p-1.5 text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded text-xs richtext-toolbar-btn" data-command="removeFormat" title="Remove Formatting">
                                                                <i class="fas fa-remove-format"></i>
                                                            </button>
                                                        </div>
                                                        <!-- WYSIWYG Editor -->
                                                        <div class="richtext-editor border border-t-0 border-gray-300 rounded-b-lg p-3 min-h-[200px] focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                                             contenteditable="true" 
                                                             data-placeholder="Write something...">{{ $htmlContent }}</div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Background Type</label>
                                                        <select name="richtext-background-type" class="w-full border rounded px-2 py-1 text-sm richtext-background-type-select">
                                                            <option value="none" @selected($backgroundType === 'none' || !$backgroundType)>None</option>
                                                            <option value="color" @selected($backgroundType === 'color')>Color</option>
                                                            <option value="image" @selected($backgroundType === 'image')>Image</option>
                                                        </select>
                                                    </div>
                                                    <div class="richtext-background-color-container" style="display: {{ $backgroundType === 'color' ? 'block' : 'none' }};">
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Background Color</label>
                                                        <div class="flex items-center gap-2">
                                                            <input type="color" value="{{ $backgroundColor ?: '#ffffff' }}" class="h-8 w-16 border rounded richtext-background-color-input">
                                                            <input type="text" value="{{ $backgroundColor }}" class="flex-1 border rounded px-2 py-1 text-sm richtext-background-color-text" placeholder="#ffffff">
                                                        </div>
                                                    </div>
                                                    <div class="richtext-background-image-container" style="display: {{ $backgroundType === 'image' ? 'block' : 'none' }};">
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Background Image</label>
                                                        <div class="border-2 border-dashed border-gray-300 rounded p-3 text-center richtext-upload-area bg-gray-50">
                                                            @if($backgroundImage)
                                                                <img src="{{ $backgroundImage }}" alt="Background preview" class="max-h-32 mx-auto mb-2 richtext-image-preview">
                                                            @else
                                                                <i class="fas fa-folder-open text-3xl text-gray-400 mb-2"></i>
                                                            @endif
                                                            <p class="text-xs text-gray-500">Choose an image with Library below</p>
                                                        </div>
                                                        <div class="mt-2 flex gap-2 items-center lfm-url-field">
                                                            <input type="text" value="{{ $backgroundImage }}" class="flex-1 border rounded px-2 py-1 text-sm richtext-background-image-input" placeholder="Image URL from file manager">
                                                            <button type="button" class="js-lfm-pick-image shrink-0 text-xs font-semibold text-[#0075de] whitespace-nowrap px-2 py-1 border border-[#0075de]/30 rounded">Library</button>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Height</label>
                                                        <input type="text" value="{{ $height }}" name="richtext-height" class="w-full border rounded px-2 py-1 text-sm richtext-height-input" placeholder="auto, 100px, 50vh, etc.">
                                                        <p class="text-xs text-gray-500 mt-1">e.g., auto, 100px, 50vh, 10rem</p>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Padding</label>
                                                        <input type="text" value="{{ $padding }}" name="richtext-padding" class="w-full border rounded px-2 py-1 text-sm richtext-padding-input" placeholder="20px, 1rem 2rem, etc.">
                                                        <p class="text-xs text-gray-500 mt-1">e.g., 20px, 1rem 2rem, 10px 20px 10px 20px</p>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="richtext-content-input" value='@json($block->content)'>
                                            @elseif($block->block_type === 'image')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Image URL or Path</label>
                                                        <div class="flex gap-2 items-center lfm-url-field">
                                                            <input type="text" name="image-src" value="{{ $content['src'] ?? '' }}"
                                                                class="flex-1 border rounded px-2 py-1 text-sm image-src-input"
                                                                placeholder="/path/to/image.jpg">
                                                            <button type="button" class="js-lfm-pick-image shrink-0 text-xs font-semibold text-[#0075de] whitespace-nowrap px-2 py-1 border border-[#0075de]/30 rounded">Library</button>
                                                        </div>
                                                        <p class="text-xs text-gray-500 mt-1">Enter a URL or use Library</p>
                                                        @if(!empty($content['src']))
                                                            <div class="mt-2">
                                                                @php
                                                                    $imgSrc = $content['src'];
                                                                    // If path doesn't start with http:// or https://, use asset helper
                                                                    if(!str_starts_with($imgSrc, 'http://') && !str_starts_with($imgSrc, 'https://') && !str_starts_with($imgSrc, '//')){
                                                                        $imgSrc = str_starts_with($imgSrc, '/') ? asset($imgSrc) : asset('/storage/' . $imgSrc);
                                                                    }
                                                                @endphp
                                                                <img src="{{ $imgSrc }}" alt="Preview" class="max-w-full h-32 object-contain border rounded image-preview" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                                                <div class="hidden text-xs text-red-500 mt-1">Image not found</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Alt Text</label>
                                                        <input type="text" name="image-alt" value="{{ $content['alt'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm image-alt-input" 
                                                            placeholder="Description of image">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Caption (Optional)</label>
                                                        <input type="text" name="image-caption" value="{{ $content['caption'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm image-caption-input" 
                                                            placeholder="Optional caption">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Width</label>
                                                        <select name="image-width" class="w-full border rounded px-2 py-1 text-sm image-width-select">
                                                            <option value="full" @selected(($content['width'] ?? 'full') === 'full')>Full Width</option>
                                                            <option value="half" @selected(($content['width'] ?? 'full') === 'half')>Half Width</option>
                                                            <option value="third" @selected(($content['width'] ?? 'full') === 'third')>One Third</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="image-content-input" value='@json($block->content)'>
                                            @elseif($block->block_type === 'heading')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                    // Handle legacy numeric level format
                                                    $level = $content['level'] ?? 'h2';
                                                    if(is_numeric($level)){
                                                        $level = 'h' . $level;
                                                    } elseif(is_string($level) && !str_starts_with($level, 'h')){
                                                        $level = 'h' . (intval($level) ?: 2);
                                                    }
                                                    if(!str_starts_with($level, 'h')) $level = 'h2';
                                                    $text = $content['text'] ?? 'Your Heading Text';
                                                    $alignment = $content['alignment'] ?? 'left';
                                                    $fontColor = $content['fontColor'] ?? '#000000';
                                                    $backgroundColor = $content['backgroundColor'] ?? '';
                                                    $backgroundImage = $content['backgroundImage'] ?? '';
                                                    $backgroundType = $content['backgroundType'] ?? 'color';
                                                    $height = $content['height'] ?? 'auto';
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Heading Text</label>
                                                        <input type="text" name="heading-text" value="{{ $text }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm heading-text-input" 
                                                            placeholder="Your Heading Text">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Level</label>
                                                        <select name="heading-level" class="w-full border rounded px-2 py-1 text-sm heading-level-select">
                                                            <option value="h1" @selected($level === 'h1')>H1 - Largest</option>
                                                            <option value="h2" @selected($level === 'h2' || (!$content || empty($content['level'])))>H2 - Large</option>
                                                            <option value="h3" @selected($level === 'h3')>H3 - Medium</option>
                                                            <option value="h4" @selected($level === 'h4')>H4 - Normal</option>
                                                            <option value="h5" @selected($level === 'h5')>H5 - Small</option>
                                                            <option value="h6" @selected($level === 'h6')>H6 - Smallest</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Alignment</label>
                                                        <select name="heading-alignment" class="w-full border rounded px-2 py-1 text-sm heading-alignment-select">
                                                            <option value="left" @selected($alignment === 'left' || (!$content || empty($content['alignment'])))>Left</option>
                                                            <option value="center" @selected($alignment === 'center')>Center</option>
                                                            <option value="right" @selected($alignment === 'right')>Right</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Font Color</label>
                                                        <div class="flex items-center gap-2">
                                                            <input type="color" name="heading-font-color" value="{{ $fontColor }}" class="h-8 w-16 border rounded heading-font-color-input">
                                                            <input type="text" value="{{ $fontColor }}" class="flex-1 border rounded px-2 py-1 text-sm heading-font-color-text" placeholder="#000000">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Background Type</label>
                                                        <select name="heading-background-type" class="w-full border rounded px-2 py-1 text-sm heading-background-type-select">
                                                            <option value="none" @selected($backgroundType === 'none' || (!$backgroundType && !$backgroundColor && !$backgroundImage))>None</option>
                                                            <option value="color" @selected($backgroundType === 'color')>Color</option>
                                                            <option value="image" @selected($backgroundType === 'image')>Image</option>
                                                        </select>
                                                    </div>
                                                    <div id="heading-background-color-container" style="display: {{ ($backgroundType === 'color') ? 'block' : 'none' }};">
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Background Color</label>
                                                        <div class="flex items-center gap-2">
                                                            <input type="color" name="heading-background-color" value="{{ $backgroundColor ?: '#ffffff' }}" class="h-8 w-16 border rounded heading-background-color-input">
                                                            <input type="text" value="{{ $backgroundColor ?: '#ffffff' }}" class="flex-1 border rounded px-2 py-1 text-sm heading-background-color-text" placeholder="#ffffff">
                                                        </div>
                                                    </div>
                                                    <div id="heading-background-image-container" style="display: {{ ($backgroundType === 'image') ? 'block' : 'none' }};">
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Background Image</label>
                                                        <div class="border-2 border-dashed border-gray-300 rounded p-3 text-center heading-upload-area bg-gray-50">
                                                            @if($backgroundImage)
                                                                <img src="{{ $backgroundImage }}" alt="Background preview" class="max-h-32 mx-auto mb-2 heading-image-preview">
                                                            @else
                                                                <i class="fas fa-folder-open text-3xl text-gray-400 mb-2"></i>
                                                            @endif
                                                            <p class="text-xs text-gray-500">Choose an image with Library below</p>
                                                        </div>
                                                        <div class="mt-2 flex gap-2 items-center lfm-url-field">
                                                            <input type="text" name="heading-background-image" value="{{ $backgroundImage }}" class="flex-1 border rounded px-2 py-1 text-sm heading-background-image-input" placeholder="Image URL from file manager">
                                                            <button type="button" class="js-lfm-pick-image shrink-0 text-xs font-semibold text-[#0075de] whitespace-nowrap px-2 py-1 border border-[#0075de]/30 rounded">Library</button>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Height</label>
                                                        <input type="text" name="heading-height" value="{{ $height }}" class="w-full border rounded px-2 py-1 text-sm heading-height-input" placeholder="auto, 100px, 50vh, etc.">
                                                        <p class="text-xs text-gray-500 mt-1">e.g., auto, 100px, 50vh, 10rem</p>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="heading-content-input" value='@json($block->content)'>
                                            @elseif($block->block_type === 'gallery')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                    $images = $content['images'] ?? [];
                                                    $display = $content['display'] ?? 'grid';
                                                    $autoplay = $content['autoplay'] ?? false;
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Display Type</label>
                                                        <select name="gallery-display" class="w-full border rounded px-2 py-1 text-sm gallery-display-select">
                                                            <option value="grid" @selected($display === 'grid' || (!$content || empty($content['display'])))>Grid</option>
                                                            <option value="slider" @selected($display === 'slider')>Slider</option>
                                                        </select>
                                                    </div>
                                                    <div id="gallery-autoplay-container" style="display: {{ $display === 'slider' ? 'block' : 'none' }};">
                                                        <label class="flex items-center gap-2 text-xs">
                                                            <input type="checkbox" name="gallery-autoplay" class="gallery-autoplay-checkbox" @checked($autoplay)>
                                                            <span>Autoplay (slider only)</span>
                                                        </label>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-2">Images</label>
                                                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 text-center gallery-upload-area bg-gray-50">
                                                            <i class="fas fa-folder-open text-2xl text-gray-400 mb-2"></i>
                                                            <p class="text-xs text-gray-600">Use <strong>Add Image</strong>, then <strong>Lib</strong> on each row to open the file manager</p>
                                                        </div>
                                                        <div class="mt-3 space-y-2 gallery-images-list">
                                                            @if(!empty($images))
                                                                @foreach($images as $imgIdx => $img)
                                                                    <div class="flex items-center gap-2 p-2 bg-gray-50 border rounded gallery-image-item" data-image-index="{{ $imgIdx }}">
                                                                        <div class="flex-1 grid grid-cols-2 gap-2">
                                                                            <div>
                                                                                <label class="block text-xs text-gray-600 mb-1">Image URL</label>
                                                                                <div class="flex gap-1 items-center lfm-url-field">
                                                                                    <input type="text" value="{{ $img['src'] ?? '' }}" class="flex-1 border rounded px-2 py-1 text-xs gallery-image-src" placeholder="/path/to/image.jpg">
                                                                                    <button type="button" class="js-lfm-pick-image shrink-0 text-[10px] font-semibold text-[#0075de] px-1.5 py-0.5 border border-[#0075de]/30 rounded">Lib</button>
                                                                                </div>
                                                                            </div>
                                                                            <div>
                                                                                <label class="block text-xs text-gray-600 mb-1">Alt Text</label>
                                                                                <input type="text" value="{{ $img['alt'] ?? '' }}" class="w-full border rounded px-2 py-1 text-xs gallery-image-alt" placeholder="Alt text">
                                                                            </div>
                                                                        </div>
                                                                        @if(!empty($img['src']))
                                                                            <div class="w-16 h-16 border rounded overflow-hidden">
                                                                                <img src="{{ $img['src'] }}" alt="Preview" class="w-full h-full object-cover gallery-image-preview">
                                                                            </div>
                                                                        @endif
                                                                        <button type="button" class="text-red-600 hover:text-red-800 gallery-remove-image-btn" data-image-index="{{ $imgIdx }}">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    </div>
                                                                @endforeach
                                                            @else
                                                                <div class="text-xs text-gray-400 text-center py-4">No images yet</div>
                                                            @endif
                                                        </div>
                                                        <button type="button" class="mt-2 text-blue-600 hover:text-blue-800 text-xs gallery-add-image-btn">
                                                            <i class="fas fa-plus mr-1"></i>Add Image
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="gallery-content-input" value='@json($block->content)'>
                                            @elseif($block->block_type === 'code')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                    $code = $content['code'] ?? '';
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Code / HTML</label>
                                                        <p class="text-xs text-gray-500 mb-2">⚠️ Warning: Use with caution. This allows direct HTML/JavaScript input.</p>
                                                        <textarea name="code-content" rows="10" class="w-full border rounded px-2 py-1 text-sm font-mono code-content-input" placeholder="Enter your HTML, CSS, or JavaScript code here..." style="font-family: 'Courier New', monospace;">{{ $code }}</textarea>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="code-content-input" value='@json($block->content)'>
                                            @elseif($block->block_type === 'map')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                    $latitude = $content['latitude'] ?? 34.0522;
                                                    $longitude = $content['longitude'] ?? -118.2437;
                                                    $zoom = $content['zoom'] ?? 12;
                                                    $address = $content['address'] ?? '';
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Address</label>
                                                        <input type="text" name="map-address" value="{{ $address }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm map-address-input" 
                                                            placeholder="Enter address (e.g., 123 Main St, City)">
                                                        <p class="text-xs text-gray-500 mt-1">Enter an address to geocode, or use coordinates below</p>
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <div>
                                                            <label class="block text-xs font-medium text-gray-700 mb-1">Latitude</label>
                                                            <input type="number" step="any" name="map-latitude" value="{{ $latitude }}" 
                                                                class="w-full border rounded px-2 py-1 text-sm map-latitude-input" 
                                                                placeholder="34.0522">
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-medium text-gray-700 mb-1">Longitude</label>
                                                            <input type="number" step="any" name="map-longitude" value="{{ $longitude }}" 
                                                                class="w-full border rounded px-2 py-1 text-sm map-longitude-input" 
                                                                placeholder="-118.2437">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                                            Zoom Level: <span class="map-zoom-display">{{ $zoom }}</span>
                                                        </label>
                                                        <input type="range" min="1" max="20" step="1" value="{{ $zoom }}" 
                                                            class="w-full map-zoom-slider">
                                                        <div class="flex items-center justify-between text-xs text-gray-500 mt-1">
                                                            <span>1 (World)</span>
                                                            <span>20 (Street)</span>
                                                        </div>
                                                    </div>
                                                    <div class="text-xs text-gray-500 p-2 bg-yellow-50 border border-yellow-200 rounded">
                                                        <i class="fas fa-info-circle mr-1">                                                        </i>
                                                        Note: To use Google Maps, you'll need to set up a Google Maps API key in your application settings.
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="map-content-input" value='@json($block->content)'>
                                            @elseif($block->block_type === 'testimonial')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                    $quote = $content['quote'] ?? 'Great service!';
                                                    $author = $content['author'] ?? 'Jane Doe';
                                                    $source = $content['source'] ?? 'Company X';
                                                    $image = $content['image'] ?? '';
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Quote</label>
                                                        <textarea name="testimonial-quote" rows="4" 
                                                            class="w-full border rounded px-2 py-1 text-sm testimonial-quote-input" 
                                                            placeholder="Enter the testimonial quote...">{{ $quote }}</textarea>
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <div>
                                                            <label class="block text-xs font-medium text-gray-700 mb-1">Author Name</label>
                                                            <input type="text" name="testimonial-author" value="{{ $author }}" 
                                                                class="w-full border rounded px-2 py-1 text-sm testimonial-author-input" 
                                                                placeholder="Jane Doe">
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-medium text-gray-700 mb-1">Company/Source</label>
                                                            <input type="text" name="testimonial-source" value="{{ $source }}" 
                                                                class="w-full border rounded px-2 py-1 text-sm testimonial-source-input" 
                                                                placeholder="Company X">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Author Photo</label>
                                                        <div class="flex gap-2 items-center lfm-url-field">
                                                            <input type="text" name="testimonial-image" value="{{ $image }}"
                                                                class="flex-1 border rounded px-2 py-1 text-sm testimonial-image-input"
                                                                placeholder="Image URL from file manager">
                                                            <button type="button" class="js-lfm-pick-image shrink-0 text-xs font-semibold text-[#0075de] whitespace-nowrap px-2 py-1 border border-[#0075de]/30 rounded">Library</button>
                                                        </div>
                                                        @if($image)
                                                            <div class="mt-2">
                                                                <img src="{{ str_starts_with($image, 'http') || str_starts_with($image, '/') ? $image : '/storage/' . $image }}"
                                                                    alt="Author" class="max-w-full h-24 object-contain border rounded testimonial-image-preview"
                                                                    onerror="this.style.display='none';">
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="testimonial-content-input" value='@json($block->content)'>
                                            @elseif($block->block_type === 'hero_section')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Heading *</label>
                                                        <input type="text" name="hero-heading" value="{{ $content['heading'] ?? 'Welcome' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm hero-heading-input" 
                                                            placeholder="Welcome">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Subheading</label>
                                                        <input type="text" name="hero-subheading" value="{{ $content['subheading'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm hero-subheading-input" 
                                                            placeholder="Secondary text/slogan">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Background Type *</label>
                                                        <select name="hero-background-type" class="w-full border rounded px-2 py-1 text-sm hero-background-type-select">
                                                            <option value="image" @selected(($content['background_type'] ?? 'image') === 'image')>Image</option>
                                                            <option value="video" @selected(($content['background_type'] ?? 'image') === 'video')>Video</option>
                                                            <option value="color" @selected(($content['background_type'] ?? 'image') === 'color')>Color</option>
                                                        </select>
                                                    </div>
                                                    <div class="hero-background-image-container" style="display: {{ ($content['background_type'] ?? 'image') === 'image' ? 'block' : 'none' }};">
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Background Image URL</label>
                                                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 text-center hero-upload-area bg-gray-50">
                                                            @if(!empty($content['background_image_url']))
                                                                <img src="{{ $content['background_image_url'] }}" alt="Background preview" class="max-h-32 mx-auto mb-2 hero-image-preview rounded">
                                                            @else
                                                                <i class="fas fa-folder-open text-2xl text-gray-400 mb-2"></i>
                                                            @endif
                                                            <p class="text-xs text-gray-500">Use Library below to choose a background image</p>
                                                        </div>
                                                        <div class="mt-2 flex gap-2 items-center lfm-url-field">
                                                            <input type="text" name="hero-background-image-url" value="{{ $content['background_image_url'] ?? '' }}"
                                                                class="flex-1 border rounded px-2 py-1 text-sm hero-background-image-url-input"
                                                                placeholder="URL from file manager">
                                                            <button type="button" class="js-lfm-pick-image shrink-0 text-xs font-semibold text-[#0075de] whitespace-nowrap px-2 py-1 border border-[#0075de]/30 rounded">Library</button>
                                                        </div>
                                                    </div>
                                                    <div class="hero-background-video-container" style="display: {{ ($content['background_type'] ?? 'image') === 'video' ? 'block' : 'none' }};">
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Background Video URL</label>
                                                        <input type="text" name="hero-background-video-url" value="{{ $content['background_video_url'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm hero-background-video-url-input" 
                                                            placeholder="https://example.com/video.mp4">
                                                    </div>
                                                    <div class="hero-background-color-container" style="display: {{ ($content['background_type'] ?? 'image') === 'color' ? 'block' : 'none' }};">
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Background Color</label>
                                                        <div class="flex items-center gap-2">
                                                            <input type="color" name="hero-background-color" value="{{ $content['background_color'] ?? '#000000' }}" class="h-8 w-16 border rounded hero-background-color-input">
                                                            <input type="text" value="{{ $content['background_color'] ?? '#000000' }}" class="flex-1 border rounded px-2 py-1 text-sm hero-background-color-text" placeholder="#000000">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Overlay Color</label>
                                                        <div class="flex items-center gap-2">
                                                            <input type="color" name="hero-overlay-color" value="{{ $content['overlay_color'] ?? '#000000' }}" class="h-8 w-16 border rounded hero-overlay-color-input">
                                                            <input type="text" value="{{ $content['overlay_color'] ?? '#000000' }}" class="flex-1 border rounded px-2 py-1 text-sm hero-overlay-color-text" placeholder="#000000">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Overlay Opacity (0.0-1.0)</label>
                                                        <input type="number" step="0.1" min="0" max="1" name="hero-overlay-opacity" value="{{ $content['overlay_opacity'] ?? '0.5' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm hero-overlay-opacity-input">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Button Text</label>
                                                        <input type="text" name="hero-button-text" value="{{ $content['button_text'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm hero-button-text-input" 
                                                            placeholder="Get Started">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Button URL</label>
                                                        <input type="text" name="hero-button-url" value="{{ $content['button_url'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm hero-button-url-input" 
                                                            placeholder="/contact">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Button Style</label>
                                                        <input type="text" name="hero-button-style" value="{{ $content['button_style'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm hero-button-style-input" 
                                                            placeholder="CSS class or identifier">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Button Target</label>
                                                        <select name="hero-button-target" class="w-full border rounded px-2 py-1 text-sm hero-button-target-select">
                                                            <option value="_self" @selected(($content['button_target'] ?? '_self') === '_self')>Same Window (_self)</option>
                                                            <option value="_blank" @selected(($content['button_target'] ?? '_self') === '_blank')>New Window (_blank)</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Alignment *</label>
                                                        <select name="hero-alignment" class="w-full border rounded px-2 py-1 text-sm hero-alignment-select">
                                                            <option value="left" @selected(($content['alignment'] ?? 'center') === 'left')>Left</option>
                                                            <option value="center" @selected(($content['alignment'] ?? 'center') === 'center')>Center</option>
                                                            <option value="right" @selected(($content['alignment'] ?? 'center') === 'right')>Right</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Height</label>
                                                        <select name="hero-height" class="w-full border rounded px-2 py-1 text-sm hero-height-select">
                                                            <option value="small" @selected(($content['height'] ?? 'medium') === 'small')>Small</option>
                                                            <option value="medium" @selected(($content['height'] ?? 'medium') === 'medium')>Medium</option>
                                                            <option value="large" @selected(($content['height'] ?? 'medium') === 'large')>Large</option>
                                                            <option value="full_screen" @selected(($content['height'] ?? 'medium') === 'full_screen')>Full Screen</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Text Color</label>
                                                        <div class="flex items-center gap-2">
                                                            <input type="color" name="hero-text-color" value="{{ $content['text_color'] ?? '#ffffff' }}" class="h-8 w-16 border rounded hero-text-color-input">
                                                            <input type="text" value="{{ $content['text_color'] ?? '#ffffff' }}" class="flex-1 border rounded px-2 py-1 text-sm hero-text-color-text" placeholder="#ffffff">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="hero-content-input" value='@json($block->content)'>
                                            @elseif($block->block_type === 'two_column' || $block->block_type === 'three_column')
                                                @php
                                                    $content = is_array($block->content) ? $block->content : json_decode($block->content ?? '{}', true);
                                                    $columns = $content['columns'] ?? [];
                                                    $numColumns = $block->block_type === 'two_column' ? 2 : 3;
                                                    // Ensure we have the right number of columns
                                                    while(count($columns) < $numColumns){
                                                        $columns[] = ['blocks' => []];
                                                    }
                                                @endphp
                                                <div class="space-y-3 p-3 bg-white border rounded">
                                                    <div class="text-xs font-medium text-gray-700 mb-2">
                                                        {{ $block->block_type === 'two_column' ? 'Two' : 'Three' }} Column Layout Editor
                                                    </div>
                                                    <div class="grid {{ $block->block_type === 'two_column' ? 'grid-cols-2' : 'grid-cols-3' }} gap-3">
                                                        @foreach($columns as $colIdx => $column)
                                                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 min-h-[200px] column-editor" data-column-index="{{ $colIdx }}">
                                                                <div class="text-xs font-medium text-gray-700 mb-2 flex items-center justify-between">
                                                                    <span>Column {{ $colIdx + 1 }}</span>
                                                                    <button type="button" class="text-blue-600 hover:text-blue-800 text-xs column-add-block-btn" data-column-index="{{ $colIdx }}">
                                                                        <i class="fas fa-plus mr-1"></i>Add Block
                                                                    </button>
                                                                </div>
                                                                <div class="column-blocks-list space-y-2" data-column-index="{{ $colIdx }}">
                                                                    @if(!empty($column['blocks']))
                                                                        @foreach($column['blocks'] as $nestedBlockIdx => $nestedBlock)
                                                                            <div class="p-2 bg-gray-50 border rounded text-xs nested-block-item cursor-pointer hover:bg-gray-100 transition-colors" data-block-index="{{ $nestedBlockIdx }}" data-block-type="{{ $nestedBlock['type'] ?? 'unknown' }}" data-block-content='@json($nestedBlock['content'] ?? [])'>
                                                                                <div class="flex items-center justify-between">
                                                                                    <span class="font-medium cursor-pointer hover:text-blue-600 nested-block-title" onclick="event.stopPropagation(); const btn = this.closest('.nested-block-item').querySelector('.nested-block-edit-btn'); if(btn) btn.click();">{{ ucfirst(str_replace('_', ' ', $nestedBlock['type'] ?? 'unknown')) }}</span>
                                                                                    <div class="flex items-center gap-2">
                                                                                        <button type="button" class="text-blue-600 hover:text-blue-800 nested-block-edit-btn p-1" data-column-index="{{ $colIdx }}" data-block-index="{{ $nestedBlockIdx }}" onclick="event.stopPropagation();">
                                                                                            <i class="fas fa-edit"></i>
                                                                                        </button>
                                                                                        <button type="button" class="text-red-600 hover:text-red-800 nested-block-remove-btn p-1" data-column-index="{{ $colIdx }}" data-block-index="{{ $nestedBlockIdx }}" onclick="event.stopPropagation();">
                                                                                            <i class="fas fa-trash"></i>
                                                                                        </button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    @else
                                                                        <div class="text-xs text-gray-400 text-center py-4">No blocks yet</div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <p class="text-xs text-gray-500 mt-2">
                                                        Note: Nested block editing is simplified. Full nested editing requires advanced UI implementation.
                                                    </p>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS Classes</label>
                                                        <input type="text" name="custom-classes" value="{{ $content['custom_classes'] ?? '' }}" 
                                                            class="w-full border rounded px-2 py-1 text-sm custom-classes-input" 
                                                            placeholder="e.g., my-class another-class">
                                                        <p class="text-xs text-gray-500 mt-1">Add custom CSS classes separated by spaces</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="content" class="column-content-input" value='@json($block->content)'>
                                            @endif
                                        </form>
                                        <div class="p-3 border rounded bg-gray-50 text-sm block-preview cursor-pointer hover:bg-gray-100 transition-colors" data-type="{{ $block->block_type }}" data-content='@json($block->content)'></div>
                                        <div class="mt-3 pt-3 border-t border-gray-200">
                                            <button type="button" class="w-full px-3 py-2 border border-blue-300 rounded-lg hover:bg-blue-50 text-sm text-blue-600 font-medium open-add-block" data-default-width="full">
                                                <i class="fas fa-plus mr-2"></i>Add Block Below
                                            </button>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="text-gray-500" style="width: 350px;">No blocks yet. Use the palette to add blocks.</li>
                            @endforelse
                        </ul>
                        <form id="reorder-form" action="{{ route('admin.cms.pages.blocks.reorder', $page) }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="orders" id="orders-input">
                        </form>
                    </div>
                </div>
            </div>

            <!-- Page Settings Card - New Row -->
            <div class="bg-white rounded-lg mt-10 shadow border border-gray-200 p-4 sm:p-6 page-settings-card">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Page Settings</h3>
                <div class="page-settings-content">
                    <!-- Tabs Navigation -->
                    <div class="border-b border-gray-200 mb-3">
                        <nav class="flex space-x-3" role="tablist">
                            <button type="button"
                                class="page-settings-tab px-3 py-1.5 text-xs font-medium border-b-2 border-blue-600 text-blue-600 active"
                                data-tab="custom-css" role="tab">
                                Custom CSS
                            </button>
                            <button type="button"
                                class="page-settings-tab px-3 py-1.5 text-xs font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300"
                                data-tab="background-colors" role="tab">
                                Background Colors
                            </button>
                            <button type="button"
                                class="page-settings-tab px-3 py-1.5 text-xs font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300"
                                data-tab="performance" role="tab">
                                Performance
                            </button>
                        </nav>
                    </div>
            
                    <!-- Tab Content -->
                    <div class="tab-content page-settings-tab-content-wrapper">
                        <!-- Custom CSS Tab -->
                        <div id="tab-custom-css" class="page-settings-tab-content active space-y-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Custom CSS</label>
                                <textarea name="custom_css" class="w-full border rounded-lg px-2 py-1.5 font-mono text-xs" rows="10"
                                    placeholder="/* Add your custom CSS here */">{{ old('custom_css', $page->custom_css ?? '') }}</textarea>
                                <p class="text-xs text-gray-500 mt-0.5">Add custom CSS styles for this page. This will be injected
                                    into the page's &lt;style&gt; tag.</p>
                            </div>
                        </div>
            
                        <!-- Background Colors Tab -->
                        <div id="tab-background-colors" class="page-settings-tab-content hidden space-y-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Body Background Color</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" name="body_bg_color" class="w-12 h-8 border rounded-lg cursor-pointer"
                                        value="{{ old('body_bg_color', $page->body_bg_color ?? '#f9fafb') }}">
                                    <input type="text" name="body_bg_color_hex"
                                        class="flex-1 border rounded-lg px-2 py-1 font-mono text-xs body-bg-hex"
                                        value="{{ old('body_bg_color', $page->body_bg_color ?? '#f9fafb') }}" placeholder="#ffffff">
                                </div>
                                <p class="text-xs text-gray-500 mt-0.5">Choose the background color for the page body.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Card/Blocks Background Color</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" name="card_bg_color" class="w-12 h-8 border rounded-lg cursor-pointer"
                                        value="{{ old('card_bg_color', $page->card_bg_color ?? '#ffffff') }}">
                                    <input type="text" name="card_bg_color_hex"
                                        class="flex-1 border rounded-lg px-2 py-1 font-mono text-xs card-bg-hex"
                                        value="{{ old('card_bg_color', $page->card_bg_color ?? '#ffffff') }}" placeholder="#ffffff">
                                </div>
                                <p class="text-xs text-gray-500 mt-0.5">Choose the background color for blocks container.</p>
                            </div>
                        </div>
            
                        <!-- Performance Metrics Tab -->
                        <div id="tab-performance" class="page-settings-tab-content hidden space-y-3">
                            <div class="performance-metrics-container">
                                <!-- Overall Score -->
                                <div class="mb-4 p-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg border border-blue-200">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="text-xs font-semibold text-gray-900">Performance Score</h4>
                                        <span id="performance-score" class="text-lg font-bold text-blue-600">--</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div id="performance-score-bar"
                                            class="bg-gradient-to-r from-blue-500 to-indigo-500 h-2 rounded-full transition-all duration-300"
                                            style="width: 0%"></div>
                                    </div>
                                    <p id="performance-score-text" class="text-xs text-gray-600 mt-1">Calculating...</p>
                                </div>
            
                                <!-- Block Count & Complexity -->
                                <div class="space-y-2">
                                    <h4 class="text-xs font-semibold text-gray-900 flex items-center gap-1">
                                        <i class="fas fa-cubes text-xs"></i>
                                        Block Metrics
                                    </h4>
                                    <div class="grid grid-cols-2 gap-2 text-xs">
                                        <div class="p-2 bg-gray-50 rounded border">
                                            <div class="text-gray-600">Total Blocks</div>
                                            <div id="metric-total-blocks" class="text-lg font-semibold text-gray-900">0</div>
                                        </div>
                                        <div class="p-2 bg-gray-50 rounded border">
                                            <div class="text-gray-600">Complexity</div>
                                            <div id="metric-complexity" class="text-lg font-semibold text-gray-900">Low</div>
                                        </div>
                                    </div>
                                </div>
            
                                <!-- Image Metrics -->
                                <div class="space-y-2">
                                    <h4 class="text-xs font-semibold mt-3 text-gray-900 flex items-center gap-1">
                                        <i class="fas fa-image text-xs"></i>
                                        Image Metrics
                                    </h4>
                                    <div class="space-y-2">
                                        <div class="p-2 bg-gray-50 rounded border">
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-xs text-gray-600">Total Images</span>
                                                <span id="metric-total-images" class="text-sm font-semibold text-gray-900">0</span>
                                            </div>
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-xs text-gray-600">Est. Total Size</span>
                                                <span id="metric-total-image-size" class="text-sm font-semibold text-gray-900">0
                                                    KB</span>
                                            </div>
                                            <div id="image-warnings" class="mt-2 space-y-1"></div>
                                        </div>
                                    </div>
                                </div>
            
                                <!-- Load Time Estimate -->
                                <div class="space-y-2">
                                    <h4 class="text-xs font-semibold mt-3 text-gray-900 flex items-center gap-1">
                                        <i class="fas fa-clock text-xs"></i>
                                        Load Time Estimate
                                    </h4>
                                    <div class="p-2 bg-gray-50 rounded border">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-xs text-gray-600">Estimated Load Time</span>
                                            <span id="metric-load-time" class="text-lg font-bold text-gray-900">--</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-xs text-gray-500">
                                            <span>Fast 3G:</span>
                                            <span id="metric-load-time-3g" class="font-medium">--</span>
                                            <span class="ml-2">4G:</span>
                                            <span id="metric-load-time-4g" class="font-medium">--</span>
                                        </div>
                                    </div>
                                </div>
            
                                <!-- Performance Warnings -->
                                <div id="performance-warnings" class="space-y-2">
                                    <h4 class="text-xs font-semibold mt-3 text-gray-900 flex items-center gap-1">
                                        <i class="fas fa-exclamation-triangle text-xs"></i>
                                        Warnings
                                    </h4>
                                    <div id="performance-warnings-list" class="space-y-1"></div>
                                </div>
            
                                <!-- Optimization Suggestions -->
                                <div id="optimization-suggestions" class="space-y-2">
                                    <h4 class="text-xs font-semibold mt-3 text-gray-900 flex items-center gap-1">
                                        <i class="fas fa-lightbulb text-xs"></i>
                                        Suggestions
                                    </h4>
                                    <div id="optimization-suggestions-list" class="space-y-1"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        
        
    </div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/zenobuilder/zenobuilder.css') }}">
<style>
    /* Ensure desktop sidebar toggle is visible on builder page */
    #desktop-sidebar-toggle {
        display: block !important;
        z-index: 999 !important;
        position: fixed !important;
        visibility: visible !important;
        opacity: 1 !important;
    }
    
    @media (max-width: 1024px) {
        #desktop-sidebar-toggle {
            display: none !important;
        }
    }
    
    /* Block Selection Styles */
    li.block-selected {
        border-color: #3b82f6 !important;
        background-color: #eff6ff !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
    }
    
    li.block-focused {
        outline: 2px solid #3b82f6;
        outline-offset: 2px;
    }
    
    /* Collapsed Block Styles */
    li.block-collapsed .block-edit-form,
    li.block-collapsed .block-preview {
        display: none !important;
    }
    
    li.block-collapsed {
        max-height: none;
    }
    
    /* Template Dropdown */
    #template-dropdown {
        max-height: 400px;
        overflow-y: auto;
    }
    
    .template-item:hover {
        background-color: #f9fafb;
    }
    
    /* Search Result Count */
    .search-result-count {
        white-space: nowrap;
    }
    
    /* Note Button with Note */
    .block-note-btn.text-yellow-600 {
        color: #d97706 !important;
    }
    
    /* Block Locking Styles */
    li.block-locked {
        position: relative;
        opacity: 0.85;
        background-color: #fef9e7 !important;
        border-color: #fcd34d !important;
    }
    
    li.block-locked::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: repeating-linear-gradient(
            45deg,
            transparent,
            transparent 10px,
            rgba(252, 211, 77, 0.1) 10px,
            rgba(252, 211, 77, 0.1) 20px
        );
        pointer-events: none;
        z-index: 1;
        border-radius: 8px;
    }
    
    li.block-locked .block-lock-btn {
        background-color: #fef3c7 !important;
        color: #d97706 !important;
        border-color: #fcd34d !important;
    }
    
    li.block-locked .block-lock-btn i.fa-lock {
        display: inline-block;
    }
    
    li.block-locked .block-lock-btn i.fa-lock-open {
        display: none;
    }
    
    li:not(.block-locked) .block-lock-btn i.fa-lock {
        display: none;
    }
    
    li:not(.block-locked) .block-lock-btn i.fa-lock-open {
        display: inline-block;
    }
    
    li.block-locked .block-edit-toggle-btn,
    li.block-locked .block-delete-btn,
    li.block-locked .block-duplicate-btn,
    li.block-locked .header-width,
    li.block-locked .block-toggle-visibility-btn,
    li.block-locked .block-note-btn,
    li.block-locked .block-select-checkbox {
        opacity: 0.5;
        cursor: not-allowed !important;
        pointer-events: none;
    }
    
    li.block-locked .block-select-checkbox {
        cursor: not-allowed !important;
        pointer-events: none;
        opacity: 0.6;
    }
    
    li.block-locked .cursor-move {
        opacity: 0.5;
        cursor: not-allowed !important;
    }
    
    /* Block Hidden by Visibility Rules */
    li.block-hidden-by-rules {
        opacity: 0.6;
        background-color: #f3f4f6 !important;
        border-color: #d1d5db !important;
    }
    
    li.block-hidden-by-rules::after {
        content: 'Hidden by visibility rules';
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        background-color: #6366f1;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.625rem;
        font-weight: 600;
        z-index: 10;
        pointer-events: none;
    }
    
    /* Disabled Button Styles */
    button:disabled {
        cursor: not-allowed;
    }
    
    /* Save Button Styles */
    #save-btn {
        position: relative;
        overflow: hidden;
    }
    
    #save-btn:hover {
        transform: translateY(-1px);
    }
    
    #save-btn:active {
        transform: translateY(0);
    }
    
    #save-dropdown-btn {
        position: relative;
        overflow: hidden;
    }
    
    #save-dropdown-btn:hover {
        transform: translateY(-1px);
    }
    
    #save-dropdown-btn:active {
        transform: translateY(0);
    }
    
    #preview-btn {
        position: relative;
        overflow: hidden;
    }
    
    #preview-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    
    #preview-btn:active {
        transform: translateY(0);
    }
    
    /* Save dropdown menu animations */
    #save-dropdown-menu {
        animation: slideDown 0.2s ease-out;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Better visual separation for action buttons */
    .flex.items-center.gap-2.ml-auto {
        margin-left: auto;
    }
    
    /* Block Toolbar Buttons - Prevent Overflow */
    .block-toolbar-buttons {
        overflow: visible;
        flex-wrap: nowrap;
    }
    
    /* Ensure block header doesn't overflow */
    #blocks-list > li > div:first-child {
        overflow: visible;
        min-width: 0;
    }
    
    /* Responsive adjustments for block toolbar on small cards */
    @media (max-width: 1024px) {
        .block-toolbar-buttons button {
            padding: 0.25rem;
        }
        
        .block-toolbar-buttons {
            gap: 0.25rem;
        }
    }
    
    /* For widths smaller than full, make toolbar more compact */
    #blocks-list > li[data-width="two-thirds"] .block-toolbar-buttons,
    #blocks-list > li[data-width="half"] .block-toolbar-buttons,
    #blocks-list > li[data-width="third"] .block-toolbar-buttons,
    #blocks-list > li[data-width="quarter"] .block-toolbar-buttons {
        gap: 0.125rem;
    }
    
    #blocks-list > li[data-width="two-thirds"] .block-toolbar-buttons button,
    #blocks-list > li[data-width="half"] .block-toolbar-buttons button,
    #blocks-list > li[data-width="third"] .block-toolbar-buttons button,
    #blocks-list > li[data-width="quarter"] .block-toolbar-buttons button {
        width: 2rem;
        height: 2rem;
        padding: 0.25rem;
    }
    
    @media (min-width: 640px) {
        #blocks-list > li[data-width="two-thirds"] .block-toolbar-buttons button,
        #blocks-list > li[data-width="half"] .block-toolbar-buttons button,
        #blocks-list > li[data-width="third"] .block-toolbar-buttons button,
        #blocks-list > li[data-width="quarter"] .block-toolbar-buttons button {
            width: 2.25rem;
            height: 2.25rem;
        }
    }
    
    /* Responsive adjustments for save buttons */
    @media (max-width: 768px) {
        .flex.items-center.gap-2.ml-auto {
            margin-left: 0;
            margin-top: 0.5rem;
            width: 100%;
            justify-content: flex-end;
        }
        
        #save-btn,
        #save-dropdown-btn,
        #preview-btn {
            flex: 1;
            max-width: 150px;
        }
    }
    
    /* Page Settings Tabs Styles */
    .page-settings-tab {
        transition: all 0.2s ease;
        position: relative;
        top: 1px;
    }
    
    .page-settings-tab.active {
        color: #2563eb;
        border-bottom-color: #2563eb;
    }
    
    .page-settings-tab:not(.active) {
        color: #6b7280;
        border-bottom-color: transparent;
    }
    
    .page-settings-tab:hover:not(.active) {
        color: #374151;
        border-bottom-color: #d1d5db;
    }
    
    .page-settings-tab-content {
        display: none;
    }
    
    .page-settings-tab-content.active {
        display: block;
    }
    
    /* Page Settings Card */
    .page-settings-card {
        display: flex;
        flex-direction: column;
    }
    
    .page-settings-content {
        display: flex;
        flex-direction: column;
    }
    
    .page-settings-tab-content-wrapper {
        min-height: 400px;
        max-height: 600px;
        overflow-y: auto;
        overflow-x: hidden;
    }
    
    .page-settings-tab-content-wrapper::-webkit-scrollbar {
        width: 6px;
    }
    
    .page-settings-tab-content-wrapper::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    
    .page-settings-tab-content-wrapper::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
    
    .page-settings-tab-content-wrapper::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    
    /* Auto-Save Status Indicator Styles */
    #auto-save-status {
        min-width: 140px;
    }
    
    #auto-save-status.saving {
        background-color: #fef3c7;
    }
    
    #auto-save-status.saving #auto-save-status-icon {
        color: #f59e0b;
        animation: pulse 1.5s ease-in-out infinite;
    }
    
    #auto-save-status.saving #auto-save-status-text {
        color: #92400e;
    }
    
    #auto-save-status.saved {
        background-color: #d1fae5;
    }
    
    #auto-save-status.saved #auto-save-status-icon {
        color: #10b981;
    }
    
    #auto-save-status.saved #auto-save-status-text {
        color: #065f46;
    }
    
    #auto-save-status.unsaved {
        background-color: #fee2e2;
    }
    
    #auto-save-status.unsaved #auto-save-status-icon {
        color: #ef4444;
    }
    
    #auto-save-status.unsaved #auto-save-status-text {
        color: #991b1b;
    }
    
    #auto-save-status.error {
        background-color: #fee2e2;
    }
    
    #auto-save-status.error #auto-save-status-icon {
        color: #dc2626;
    }
    
    #auto-save-status.error #auto-save-status-text {
        color: #991b1b;
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    @media (max-width: 768px) {
        #auto-save-status {
            display: none;
        }
    }
    
    /* Performance Metrics Styles */
    .performance-warning-item,
    .performance-suggestion-item {
        padding: 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        line-height: 1.4;
    }
    
    .performance-warning-item {
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }
    
    .performance-warning-item i {
        color: #dc2626;
    }
    
    .performance-suggestion-item {
        background-color: #fffbeb;
        border: 1px solid #fde68a;
        color: #78350f;
    }
    
    .performance-suggestion-item i {
        color: #d97706;
    }
    
    #performance-score {
        transition: color 0.3s ease;
    }
    
    #performance-score.excellent {
        color: #10b981;
    }
    
    #performance-score.good {
        color: #3b82f6;
    }
    
    #performance-score.fair {
        color: #f59e0b;
    }
    
    #performance-score.poor {
        color: #ef4444;
    }
    
    #performance-score-bar.excellent {
        background: linear-gradient(to right, #10b981, #34d399);
    }
    
    #performance-score-bar.good {
        background: linear-gradient(to right, #3b82f6, #60a5fa);
    }
    
    #performance-score-bar.fair {
        background: linear-gradient(to right, #f59e0b, #fbbf24);
    }
    
    #performance-score-bar.poor {
        background: linear-gradient(to right, #ef4444, #f87171);
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('assets/zenobuilder/zenobuilder.js') }}"></script>
@endpush

<!-- Global Add Block Modal -->
<div id="add-block-modal" class="admin-modal-overlay z-40 hidden items-center justify-center p-4" style="display: none;">
    <div class="admin-system-card w-full max-w-md flex flex-col max-h-[90vh]" role="dialog" aria-modal="true">
        <div class="px-4 py-3 border-b border-black/10 bg-[#fafafa] flex items-center justify-between gap-3 shrink-0">
            <div class="font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Add Block</div>
            <button type="button" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2" id="close-add-block">&times;</button>
        </div>
        <div class="space-y-4 max-h-[70vh] overflow-y-auto p-4">
            <!-- Basic Content Blocks -->
            <div>
                <h3 class="text-xs font-semibold text-gray-500 uppercase mb-2">Basic Content Blocks</h3>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="heading" data-content='{"text":"Your Heading Text","level":"h1","alignment":"left","fontColor":"#000000","backgroundType":"none","backgroundColor":"","backgroundImage":"","height":"auto"}'>Heading</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="richtext" data-content='{"html":"<p>This is <strong>rich</strong> text content.</p>","style":"normal","backgroundType":"none","backgroundColor":"","backgroundImage":"","height":"auto","padding":""}'>Rich Text</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="image" data-content='{"src":"","alt":"Description of image","width":"full","caption":""}'>Image</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="button" data-content='{"text":"Click Me","url":"/contact","target":"_self","style":"primary","position":"left"}'>Button</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="video" data-content='{"type":"youtube","id":"dQw4w9WgXcQ","autoplay":false,"loop":false,"mute":true}'>Video</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="code" data-content='{"code":""}'>Code / HTML</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="testimonial" data-content='{"quote":"Great service!","author":"Jane Doe","source":"Company X","image":""}'>Testimonial</button>
                </div>
            </div>

            <!-- Structural / Layout Blocks -->
            <div>
                <h3 class="text-xs font-semibold text-gray-500 uppercase mb-2">Structural / Layout Blocks</h3>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="two_column" data-content='{"columns":[{"blocks":[]},{"blocks":[]}]}'>2 Column</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="three_column" data-content='{"columns":[{"blocks":[]},{"blocks":[]},{"blocks":[]}]}'>3 Column</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="divider" data-content='{"style":"solid","color":"#ccc","width":"full"}'>Divider</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="spacer" data-content='{"height":"40px"}'>Spacer</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="hero_section" data-content='{"heading":"Welcome","subheading":"","background_type":"color","background_image_url":"","background_video_url":"","background_color":"#000000","overlay_color":"#000000","overlay_opacity":0.5,"button_text":"","button_url":"","button_style":"","button_target":"_self","alignment":"center","height":"medium","text_color":"#ffffff"}'>Hero Section</button>
                </div>
            </div>

            <!-- Specialized / Dynamic Blocks -->
            <div>
                <h3 class="text-xs font-semibold text-gray-500 uppercase mb-2">Specialized / Dynamic Blocks</h3>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="gallery" data-content='{"images":[],"display":"grid","autoplay":false}'>Gallery</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="blog_list" data-content='{"layout":"cards","limit":6,"category":null,"tag":null}'>Blog List</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="blog_featured" data-content='{"post_id":null,"show_excerpt":true}'>Featured Blog</button>
                    <button type="button" class="px-3 py-2 border rounded hover:bg-gray-50 add-block-type" data-type="map" data-content='{"latitude":34.0522,"longitude":-118.2437,"zoom":12,"address":"123 Main St"}'>Map</button>
                </div>
            </div>
        </div>
        <form id="modal-add-block-form" action="{{ route('admin.cms.pages.blocks.store', $page) }}" method="POST" class="hidden">
            @csrf
            <input type="hidden" name="block_type" id="modal-block-type">
            <input type="hidden" name="content" id="modal-block-content">
            <input type="hidden" name="width" id="modal-block-width" value="full">
        </form>
    </div>
 </div>

<!-- Edit Nested Block Modal -->
<div id="edit-nested-block-modal" class="admin-modal-overlay z-50 hidden items-center justify-center p-4" style="display: none;">
    <div class="admin-system-card w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col" role="dialog" aria-modal="true">
        <div class="px-4 py-3 border-b border-black/10 bg-[#fafafa] flex items-center justify-between gap-3 shrink-0">
            <div class="font-bold text-lg text-[rgba(0,0,0,0.95)] tracking-tight">Edit Block</div>
            <button type="button" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 text-xl leading-none" id="close-edit-nested-block">&times;</button>
        </div>
        <div id="edit-nested-block-content" class="space-y-4 overflow-y-auto p-4 flex-1 min-h-0">
            <!-- Editor content will be dynamically inserted here -->
        </div>
        <div class="px-4 py-3 border-t border-black/10 bg-[#fafafa] flex items-center justify-end gap-3 shrink-0">
            <button type="button" class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2" id="cancel-edit-nested-block">Cancel</button>
            <button type="button" class="px-4 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2" id="save-edit-nested-block">Save Changes</button>
        </div>
    </div>
 </div>

<!-- Block Note Modal -->
<div id="block-note-modal" class="admin-modal-overlay z-50 hidden items-center justify-center p-4" style="display: none;">
    <div class="admin-system-card w-full max-w-md overflow-hidden flex flex-col" role="dialog" aria-modal="true">
        <div class="px-4 py-3 border-b border-black/10 bg-[#fafafa] flex items-center justify-between gap-3 shrink-0">
            <div class="font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Block Note</div>
            <button type="button" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 text-xl leading-none" id="close-note-modal">&times;</button>
        </div>
        <div class="space-y-3 p-4 bg-white">
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Note (optional)</label>
                <textarea id="block-note-textarea" rows="4" class="w-full border border-black/10 rounded-[8px] px-3 py-2 text-sm focus:ring-2 focus:ring-[#097fe8]/30 focus:border-[#097fe8]" placeholder="Add a note about this block..."></textarea>
            </div>
        </div>
        <div class="px-4 py-3 border-t border-black/10 bg-[#fafafa] flex items-center justify-end gap-3 shrink-0">
            <button type="button" class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2" id="cancel-note-modal">Cancel</button>
            <button type="button" class="px-4 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2" id="save-note-modal">Save Note</button>
        </div>
    </div>
 </div>

<!-- Block Visibility Rules Modal -->
<div id="block-visibility-rules-modal" class="admin-modal-overlay z-50 hidden items-center justify-center p-4" style="display: none;">
    <div class="admin-system-card w-full max-w-md overflow-hidden flex flex-col" role="dialog" aria-modal="true">
        <div class="px-4 py-3 border-b border-black/10 bg-[#fafafa] flex items-center justify-between gap-3 shrink-0">
            <div class="font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Conditional Visibility Rules</div>
            <button type="button" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 text-xl leading-none" id="close-visibility-rules-modal">&times;</button>
        </div>
        <div class="space-y-4 p-4 bg-white">
            <div>
                <label class="flex items-center gap-2 text-sm font-medium text-[#615d59] mb-2">
                    <input type="checkbox" id="visibility-rules-enabled" class="w-4 h-4 text-[#0075de] border-black/20 rounded focus:ring-[#097fe8]">
                    <span class="text-[rgba(0,0,0,0.95)]">Enable conditional visibility</span>
                </label>
                <p class="text-xs text-[#615d59] ml-6">When enabled, this block will be shown/hidden based on date conditions.</p>
            </div>
            <div id="visibility-rules-options" class="space-y-3" style="display: none;">
                <div>
                    <label class="block text-sm font-medium text-[#615d59] mb-1">Show After Date (Start Date)</label>
                    <input type="datetime-local" id="visibility-rules-start-date" class="w-full border border-black/10 rounded-[8px] px-3 py-2 text-sm focus:ring-2 focus:ring-[#097fe8]/30 focus:border-[#097fe8]">
                    <p class="text-xs text-[#615d59] mt-1">Block will be visible after this date. Leave empty to show from the beginning.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#615d59] mb-1">Show Until Date (End Date)</label>
                    <input type="datetime-local" id="visibility-rules-end-date" class="w-full border border-black/10 rounded-[8px] px-3 py-2 text-sm focus:ring-2 focus:ring-[#097fe8]/30 focus:border-[#097fe8]">
                    <p class="text-xs text-[#615d59] mt-1">Block will be visible until this date. Leave empty to show indefinitely.</p>
                </div>
                <div class="p-3 bg-[#fafafa] border border-black/10 rounded-[8px]">
                    <p class="text-xs text-[#615d59]">
                        <i class="fas fa-info-circle mr-1 text-[#0075de]"></i>
                        <strong class="text-[rgba(0,0,0,0.95)]">Note:</strong> If both dates are set, the block will only be visible between the start and end dates.
                    </p>
                </div>
            </div>
        </div>
        <div class="px-4 py-3 border-t border-black/10 bg-[#fafafa] flex items-center justify-end gap-3 shrink-0">
            <button type="button" class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2" id="cancel-visibility-rules-modal">Cancel</button>
            <button type="button" class="px-4 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2" id="save-visibility-rules-modal">Save Rules</button>
        </div>
    </div>
 </div>

<script>
// Expose save route URL for auto-save
window.PAGE_SAVE_ROUTE = '{{ route("admin.cms.pages.save", $page) }}';

// Helper function to sync all block content inputs from form fields before collecting
function syncAllBlockContentInputs() {
    const blocksList = document.getElementById('blocks-list');
    if(!blocksList) return;
    
    const allBlocks = blocksList.querySelectorAll('li[data-block-id], li[data-temp-id]');
    
    allBlocks.forEach(li => {
        const editForm = li.querySelector('.block-edit-form');
        if(!editForm || editForm.classList.contains('hidden')) return;
        
        const preview = li.querySelector('.block-preview');
        if(!preview) return;
        
        const blockType = preview.getAttribute('data-type');
        if(!blockType) return;
        
        // This will be handled by zenobuilder.js's update functions
        // But we can trigger the update manually for open forms
        // For now, we rely on zenobuilder.js to keep content inputs updated
        // This is a fallback - we'll read directly from form inputs if needed
    });
}

// Helper function to collect all blocks data from the builder
function collectAllBlocksData() {
    // Sync content inputs first (this ensures all changes are captured)
    // Note: Most updates are already handled by zenobuilder.js event listeners
    const blocksData = [];
    
    // Get all blocks - both saved (with data-block-id) and temp (with data-temp-id)
    const blocksList = document.getElementById('blocks-list');
    if(!blocksList) return blocksData;
    
    const orderedBlocks = Array.from(blocksList.querySelectorAll('li[data-block-id], li[data-temp-id]'));
    
    orderedBlocks.forEach((li, index) => {
        const blockId = li.getAttribute('data-block-id');
        const tempId = li.getAttribute('data-temp-id');
        const preview = li.querySelector('.block-preview');
        
        if(preview) {
            const blockType = preview.getAttribute('data-type');
            const width = li.getAttribute('data-width') || 'full';
            
            // Get content from preview data attribute or from hidden inputs in edit forms
            let content = preview.getAttribute('data-content');
            
            // Try to get updated content from edit forms
            const editForm = li.querySelector('.block-edit-form');
            if(editForm) {
                const contentInput = editForm.querySelector('input[name="content"], textarea.block-content-input');
                if(contentInput && contentInput.value) {
                    content = contentInput.value;
                }
                
                // Handle special block types with custom content inputs
                const blockTypeInputs = {
                    'divider': '.divider-content-input',
                    'spacer': '.spacer-content-input',
                    'button': '.button-content-input',
                    'video': '.video-content-input',
                    'richtext': '.richtext-content-input',
                    'image': '.image-content-input',
                    'heading': '.heading-content-input',
                    'gallery': '.gallery-content-input',
                    'code': '.code-content-input',
                    'map': '.map-content-input',
                    'testimonial': '.testimonial-content-input',
                    'hero_section': '.hero-content-input',
                    'two_column': '.column-content-input',
                    'three_column': '.column-content-input'
                };
                
                const contentInputSelector = blockTypeInputs[blockType];
                if(contentInputSelector) {
                    const blockContentInput = editForm.querySelector(contentInputSelector);
                    if(blockContentInput && blockContentInput.value) {
                        content = blockContentInput.value;
                    }
                }
            }
            
            // Parse content
            let parsedContent = {};
            try {
                if(content) {
                    if(typeof content === 'string') {
                        parsedContent = JSON.parse(content);
                    } else {
                        parsedContent = content;
                    }
                }
            } catch(e) {
                console.warn('Failed to parse content for block:', blockId || tempId, e);
                parsedContent = {};
            }
            
            // Ensure custom_classes is included from the input field (if not already in content)
            const customClassesInput = li.querySelector('.custom-classes-input');
            if(customClassesInput && customClassesInput.value) {
                parsedContent.custom_classes = customClassesInput.value.trim();
            } else if(parsedContent.custom_classes === undefined) {
                // Remove custom_classes if input is empty and it's not in content
                delete parsedContent.custom_classes;
            }
            
            // Get width from hidden input if available
            const widthInput = li.querySelector('.hidden-width-input');
            const finalWidth = widthInput ? widthInput.value : width;
            
            // Get visibility rules from data attribute
            let visibilityRules = null;
            const visibilityRulesAttr = li.getAttribute('data-visibility-rules');
            if(visibilityRulesAttr && visibilityRulesAttr !== '{}') {
                try {
                    visibilityRules = JSON.parse(visibilityRulesAttr);
                } catch(e) {
                    console.warn('Failed to parse visibility rules:', e);
                }
            }
            
            // Only include blocks with valid IDs (existing blocks) or temp blocks that need to be created
            if(blockId) {
                blocksData.push({
                    id: parseInt(blockId),
                    block_type: blockType,
                    type: blockType,
                    content: parsedContent,
                    width: finalWidth,
                    order: index,
                    visibility_rules: visibilityRules
                });
            } else if(tempId) {
                // For temp blocks, we'll create them without ID
                blocksData.push({
                    block_type: blockType,
                    type: blockType,
                    content: parsedContent,
                    width: finalWidth,
                    order: index,
                    visibility_rules: visibilityRules
                });
            }
        }
    });
    
    return blocksData;
}

// Preview button functionality
document.addEventListener('DOMContentLoaded', function() {
    const previewBtn = document.getElementById('preview-btn');
    
    // Keyboard shortcut: Ctrl+P / Cmd+P for preview
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
            e.preventDefault();
            e.stopPropagation();
            if (previewBtn && !previewBtn.disabled) {
                previewBtn.click();
            }
            return false;
        }
    });
    
    if(previewBtn) {
        previewBtn.addEventListener('click', function() {
            const blocksData = collectAllBlocksData();
            
            // Create a form to submit blocks data
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.cms.pages.preview.post", $page) }}';
            form.target = '_blank'; // Open in new tab
            
            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            // Add blocks data as JSON
            const blocksInput = document.createElement('input');
            blocksInput.type = 'hidden';
            blocksInput.name = 'blocks';
            blocksInput.value = JSON.stringify(blocksData);
            form.appendChild(blocksInput);
            
            // Add custom CSS from Page Settings form (if available)
            const customCssTextarea = document.querySelector('textarea[name="custom_css"]');
            if(customCssTextarea && customCssTextarea.value) {
                const customCssInput = document.createElement('input');
                customCssInput.type = 'hidden';
                customCssInput.name = 'custom_css';
                customCssInput.value = customCssTextarea.value;
                form.appendChild(customCssInput);
            }
            
            // Add body background color from Page Settings form
            const bodyBgColorInput = document.querySelector('input[name="body_bg_color"]');
            if(bodyBgColorInput) {
                const bodyBgInput = document.createElement('input');
                bodyBgInput.type = 'hidden';
                bodyBgInput.name = 'body_bg_color';
                bodyBgInput.value = bodyBgColorInput.value;
                form.appendChild(bodyBgInput);
            }
            
            // Add card background color from Page Settings form
            const cardBgColorInput = document.querySelector('input[name="card_bg_color"]');
            if(cardBgColorInput) {
                const cardBgInput = document.createElement('input');
                cardBgInput.type = 'hidden';
                cardBgInput.name = 'card_bg_color';
                cardBgInput.value = cardBgColorInput.value;
                form.appendChild(cardBgInput);
            }
            
            // Append form to body and submit
            document.body.appendChild(form);
            form.submit();
            
            // Remove form after submission
            setTimeout(() => {
                if(document.body.contains(form)) {
                    document.body.removeChild(form);
                }
            }, 100);
        });
    }
    
    // Save button functionality
    const saveBtn = document.getElementById('save-btn');
    if(saveBtn) {
        saveBtn.addEventListener('click', function() {
            savePage(false);
        });
    }
    
    // Dropdown menu toggle
    const saveDropdownBtn = document.getElementById('save-dropdown-btn');
    const saveDropdownMenu = document.getElementById('save-dropdown-menu');
    if(saveDropdownBtn && saveDropdownMenu) {
        saveDropdownBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            saveDropdownMenu.classList.toggle('hidden');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if(!saveDropdownBtn.contains(e.target) && !saveDropdownMenu.contains(e.target)) {
                saveDropdownMenu.classList.add('hidden');
            }
        });
    }
    
    // Save & Publish button functionality
    const savePublishBtn = document.getElementById('save-publish-btn');
    if(savePublishBtn) {
        savePublishBtn.addEventListener('click', function() {
            saveDropdownMenu.classList.add('hidden');
            savePage(true);
        });
    }
    
    // Function to save the page
    function savePage(shouldPublish) {
        const blocksData = collectAllBlocksData();
        
        // Collect page settings from Page Settings form
        const customCssTextarea = document.querySelector('textarea[name="custom_css"]');
        const bodyBgColorInput = document.querySelector('input[name="body_bg_color"]');
        const cardBgColorInput = document.querySelector('input[name="card_bg_color"]');
        
        // Create form data
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('blocks', JSON.stringify(blocksData));
        
        // Add deleted block IDs if any blocks were deleted
        if (typeof window.deletedBlockIds !== 'undefined' && window.deletedBlockIds.size > 0) {
            formData.append('deleted_block_ids', JSON.stringify(Array.from(window.deletedBlockIds)));
        }
        
        if(customCssTextarea) formData.append('custom_css', customCssTextarea.value);
        if(bodyBgColorInput) formData.append('body_bg_color', bodyBgColorInput.value);
        if(cardBgColorInput) formData.append('card_bg_color', cardBgColorInput.value);
        if(shouldPublish) formData.append('publish', '1');
        
        // Disable buttons during save
        if(saveBtn) saveBtn.disabled = true;
        if(saveDropdownBtn) saveDropdownBtn.disabled = true;
        if(savePublishBtn) savePublishBtn.disabled = true;
        const originalSaveText = saveBtn ? saveBtn.textContent : '';
        if(saveBtn) saveBtn.textContent = 'Saving...';
        
        // Submit via fetch
        fetch('{{ route("admin.cms.pages.save", $page) }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(async response => {
            const data = await response.json();
            if(!response.ok) {
                // Handle validation errors
                if(data.errors && typeof data.errors === 'object') {
                    const errorMessages = [];
                    for(const field in data.errors) {
                        errorMessages.push(...data.errors[field]);
                    }
                    throw new Error(errorMessages.join('\n') || data.message || 'Validation failed.');
                }
                throw new Error(data.message || 'Server error occurred.');
            }
            return data;
        })
        .then(data => {
            if(data.success) {
                // Update auto-save status if AutoSaveManager exists
                if (typeof window.AutoSaveManager !== 'undefined') {
                    window.AutoSaveManager.hasUnsavedChanges = false;
                    window.AutoSaveManager.lastSaved = new Date();
                    window.AutoSaveManager.updateStatus('saved', 'All changes saved', window.AutoSaveManager.lastSaved);
                }
                
                // Show success message with SweetAlert
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message || 'Page saved successfully.',
                    timer: 1500,
                    showConfirmButton: false,
                    timerProgressBar: true
                }).then(() => {
                    // Clear deleted block IDs after successful save
                    if (typeof window.deletedBlockIds !== 'undefined') {
                        window.deletedBlockIds.clear();
                    }
                    // Reload page to reflect changes in UI (status dropdown, etc.)
                    window.location.reload();
                });
            } else {
                throw new Error(data.message || 'Failed to save page.');
            }
        })
        .catch(error => {
            console.error('Error saving page:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error saving page: ' + (error.message || 'An unexpected error occurred.')
            });
            
            // Re-enable buttons
            if(saveBtn) {
                saveBtn.disabled = false;
                saveBtn.textContent = originalSaveText;
            }
            if(saveDropdownBtn) {
                saveDropdownBtn.disabled = false;
            }
            if(savePublishBtn) {
                savePublishBtn.disabled = false;
            }
        });
    }
    
    // Sync color pickers with hex text inputs
    function syncColorInputs() {
        // Body background color sync
        const bodyColorPicker = document.querySelector('input[name="body_bg_color"]');
        const bodyHexInput = document.querySelector('input[name="body_bg_color_hex"]');
        if(bodyColorPicker && bodyHexInput) {
            // Color picker to hex input
            bodyColorPicker.addEventListener('input', function() {
                bodyHexInput.value = this.value;
            });
            // Hex input to color picker
            bodyHexInput.addEventListener('input', function() {
                const hexValue = this.value.trim();
                if(/^#[0-9A-F]{6}$/i.test(hexValue)) {
                    bodyColorPicker.value = hexValue;
                }
            });
            // Initial sync
            bodyHexInput.value = bodyColorPicker.value;
        }
        
        // Card background color sync
        const cardColorPicker = document.querySelector('input[name="card_bg_color"]');
        const cardHexInput = document.querySelector('input[name="card_bg_color_hex"]');
        if(cardColorPicker && cardHexInput) {
            // Color picker to hex input
            cardColorPicker.addEventListener('input', function() {
                cardHexInput.value = this.value;
            });
            // Hex input to color picker
            cardHexInput.addEventListener('input', function() {
                const hexValue = this.value.trim();
                if(/^#[0-9A-F]{6}$/i.test(hexValue)) {
                    cardColorPicker.value = hexValue;
                }
            });
            // Initial sync
            cardHexInput.value = cardColorPicker.value;
        }
    }
    
    // Initialize color input sync
    syncColorInputs();
    
    // Page Settings Tab Switching
    const pageSettingsTabs = document.querySelectorAll('.page-settings-tab');
    pageSettingsTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active class from all tabs
            pageSettingsTabs.forEach(t => {
                t.classList.remove('active', 'border-blue-600', 'text-blue-600');
                t.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Add active class to clicked tab
            this.classList.add('active', 'border-blue-600', 'text-blue-600');
            this.classList.remove('border-transparent', 'text-gray-500');
            
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.page-settings-tab-content');
            tabContents.forEach(content => {
                content.classList.add('hidden');
                content.classList.remove('active');
            });
            
            // Show target tab content
            const targetContent = document.getElementById(`tab-${targetTab}`);
            if(targetContent) {
                targetContent.classList.remove('hidden');
                targetContent.classList.add('active');
                
                // If switching to performance tab, refresh metrics
                if (targetTab === 'performance' && typeof window.PerformanceMetrics !== 'undefined') {
                    window.PerformanceMetrics.updateMetrics();
                }
            }
        });
    });
});
</script>
