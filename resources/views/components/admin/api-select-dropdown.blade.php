@props([
    'name' => '',
    'placeholder' => 'Select options...',
    'apiUrl' => '',
    'multiple' => true,
    'searchable' => true,
    'clearable' => true,
    'selectedValues' => [],
    'class' => '',
    'id' => null
])

@php
    $componentId = $id ?? 'api-select-' . uniqid();
    $selectedValues = is_array($selectedValues) ? $selectedValues : [];
@endphp

<div class="api-select-container {{ $class }}" data-component-id="{{ $componentId }}">
    <!-- Hidden input for form submission -->
    @if($multiple)
        @foreach($selectedValues as $value)
            <input type="hidden" name="{{ $name }}[]" value="{{ $value }}" class="selected-value-input">
        @endforeach
    @else
        <input type="hidden" name="{{ $name }}" value="{{ implode(',', $selectedValues) }}" class="selected-value-input">
    @endif

    <!-- Dropdown container -->
    <div class="relative">
        <!-- Main dropdown button -->
        <button type="button" class="api-select-trigger w-full px-3 py-2 text-left bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-gray-400 transition-colors duration-200">
            <div class="flex items-center justify-between">
                <div class="flex-1 min-w-0">
                    <div class="selected-display text-gray-500">{{ $placeholder }}</div>
                </div>
                <div class="flex items-center space-x-2">
                    @if($clearable)
                        <button type="button" class="clear-btn hidden text-gray-400 hover:text-gray-600 transition-colors duration-200" title="Clear selection">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    @endif
                    <svg class="dropdown-arrow w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </button>

        <!-- Dropdown menu -->
        <div class="api-select-dropdown absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg hidden">
            @if($searchable)
                <!-- Search input -->
                <div class="p-2 border-b border-gray-200">
                    <input type="text" class="search-input w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Search...">
                </div>
            @endif

            <!-- Loading indicator -->
            <div class="loading-indicator p-4 text-center text-gray-500 hidden">
                <div class="inline-flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Loading...
                </div>
            </div>

            <!-- Options container -->
            <div class="options-container max-h-60 overflow-y-auto">
                <!-- Options will be populated dynamically -->
            </div>

            <!-- No results message -->
            <div class="no-results p-4 text-center text-gray-500 hidden">
                No results found
            </div>
        </div>
    </div>
</div>

<style>
.api-select-container {
    position: relative;
}

.api-select-trigger:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.api-select-dropdown {
    max-height: 300px;
    overflow: hidden;
}

.dropdown-arrow.rotated {
    transform: rotate(180deg);
}

.option-item {
    @apply px-3 py-2 text-sm cursor-pointer hover:bg-blue-50 transition-colors duration-150;
}

.option-item.selected {
    @apply bg-blue-100 text-blue-900;
}

.option-item.selected::after {
    content: '✓';
    @apply float-right text-primary font-semibold;
}

.selected-tag {
    @apply inline-flex items-center px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-md mr-1 mb-1;
}

.selected-tag .remove-tag {
    @apply ml-1 text-primary hover:text-blue-800 cursor-pointer;
}

.selected-display.has-selection {
    @apply text-gray-900;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector('[data-component-id="{{ $componentId }}"]');
    if (!container) return;

    new ApiSelectDropdown(container, {
        apiUrl: '{{ $apiUrl }}',
        multiple: {{ $multiple ? 'true' : 'false' }},
        searchable: {{ $searchable ? 'true' : 'false' }},
        clearable: {{ $clearable ? 'true' : 'false' }},
        selectedValues: @json($selectedValues),
        placeholder: '{{ $placeholder }}',
        name: '{{ $name }}'
    });
});

class ApiSelectDropdown {
    constructor(container, options) {
        this.container = container;
        this.options = options;
        this.selectedValues = new Set(options.selectedValues || []);
        this.allOptions = [];
        this.filteredOptions = [];
        this.isOpen = false;
        this.searchTimeout = null;

        this.initElements();
        this.bindEvents();
        this.loadInitialData();
        this.updateDisplay();
    }

    initElements() {
        this.trigger = this.container.querySelector('.api-select-trigger');
        this.dropdown = this.container.querySelector('.api-select-dropdown');
        this.searchInput = this.container.querySelector('.search-input');
        this.optionsContainer = this.container.querySelector('.options-container');
        this.selectedDisplay = this.container.querySelector('.selected-display');
        this.clearBtn = this.container.querySelector('.clear-btn');
        this.loadingIndicator = this.container.querySelector('.loading-indicator');
        this.noResults = this.container.querySelector('.no-results');
        this.dropdownArrow = this.container.querySelector('.dropdown-arrow');
    }

    bindEvents() {
        // Toggle dropdown
        this.trigger.addEventListener('click', (e) => {
            e.preventDefault();
            this.toggle();
        });

        // Search functionality
        if (this.searchInput && this.options.searchable) {
            this.searchInput.addEventListener('input', (e) => {
                clearTimeout(this.searchTimeout);
                this.searchTimeout = setTimeout(() => {
                    this.handleSearch(e.target.value);
                }, 300);
            });
        }

        // Clear button
        if (this.clearBtn && this.options.clearable) {
            this.clearBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.clearSelection();
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!this.container.contains(e.target)) {
                this.close();
            }
        });

        // Prevent dropdown from closing when clicking inside
        this.dropdown.addEventListener('click', (e) => {
            e.stopPropagation();
        });
    }

    async loadInitialData() {
        await this.fetchOptions();
    }

    async fetchOptions(searchQuery = '') {
        if (!this.options.apiUrl) return;

        this.showLoading();

        try {
            const url = new URL(this.options.apiUrl, window.location.origin);
            if (searchQuery) {
                url.searchParams.set('search', searchQuery);
            }

            const response = await fetch(url);
            const data = await response.json();

            if (data.success) {
                this.allOptions = data.data || [];
                this.filteredOptions = [...this.allOptions];
                this.renderOptions();
            } else {
                console.error('API Error:', data.message);
                this.showNoResults();
            }
        } catch (error) {
            console.error('Fetch Error:', error);
            this.showNoResults();
        } finally {
            this.hideLoading();
        }
    }

    async handleSearch(query) {
        if (query.length >= 2) {
            await this.fetchOptions(query);
        } else if (query.length === 0) {
            await this.fetchOptions();
        }
    }

    renderOptions() {
        this.optionsContainer.innerHTML = '';
        this.hideNoResults();

        if (this.filteredOptions.length === 0) {
            this.showNoResults();
            return;
        }

        this.filteredOptions.forEach(option => {
            const optionElement = document.createElement('div');
            optionElement.className = 'option-item';
            optionElement.textContent = option.text;
            optionElement.dataset.value = option.id;

            if (this.selectedValues.has(String(option.id))) {
                optionElement.classList.add('selected');
            }

            optionElement.addEventListener('click', () => {
                this.selectOption(option);
            });

            this.optionsContainer.appendChild(optionElement);
        });
    }

    selectOption(option) {
        const valueStr = String(option.id);

        if (this.options.multiple) {
            if (this.selectedValues.has(valueStr)) {
                this.selectedValues.delete(valueStr);
            } else {
                this.selectedValues.add(valueStr);
            }
        } else {
            this.selectedValues.clear();
            this.selectedValues.add(valueStr);
            this.close();
        }

        this.updateDisplay();
        this.updateHiddenInputs();
        this.renderOptions(); // Re-render to update selected states
    }

    updateDisplay() {
        const selectedCount = this.selectedValues.size;

        if (selectedCount === 0) {
            this.selectedDisplay.textContent = this.options.placeholder;
            this.selectedDisplay.classList.remove('has-selection');
            this.hideClearButton();
        } else {
            this.selectedDisplay.classList.add('has-selection');
            this.showClearButton();

            if (this.options.multiple) {
                if (selectedCount === 1) {
                    const selectedOption = this.allOptions.find(opt => this.selectedValues.has(String(opt.id)));
                    this.selectedDisplay.textContent = selectedOption ? selectedOption.text : `${selectedCount} selected`;
                } else {
                    this.selectedDisplay.textContent = `${selectedCount} items selected`;
                }
            } else {
                const selectedOption = this.allOptions.find(opt => this.selectedValues.has(String(opt.id)));
                this.selectedDisplay.textContent = selectedOption ? selectedOption.text : '';
            }
        }
    }

    updateHiddenInputs() {
        // Remove existing hidden inputs
        this.container.querySelectorAll('.selected-value-input').forEach(input => input.remove());

        // Add new hidden inputs
        if (this.options.multiple) {
            this.selectedValues.forEach(value => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `${this.options.name}[]`;
                input.value = value;
                input.className = 'selected-value-input';
                this.container.appendChild(input);
            });
        } else {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = this.options.name;
            input.value = Array.from(this.selectedValues).join(',');
            input.className = 'selected-value-input';
            this.container.appendChild(input);
        }
    }

    clearSelection() {
        this.selectedValues.clear();
        this.updateDisplay();
        this.updateHiddenInputs();
        this.renderOptions();
    }

    toggle() {
        if (this.isOpen) {
            this.close();
        } else {
            this.open();
        }
    }

    open() {
        this.isOpen = true;
        this.dropdown.classList.remove('hidden');
        this.dropdownArrow.classList.add('rotated');
        
        if (this.searchInput) {
            setTimeout(() => this.searchInput.focus(), 100);
        }
    }

    close() {
        this.isOpen = false;
        this.dropdown.classList.add('hidden');
        this.dropdownArrow.classList.remove('rotated');
        
        if (this.searchInput) {
            this.searchInput.value = '';
        }
    }

    showLoading() {
        this.loadingIndicator.classList.remove('hidden');
        this.optionsContainer.classList.add('hidden');
        this.hideNoResults();
    }

    hideLoading() {
        this.loadingIndicator.classList.add('hidden');
        this.optionsContainer.classList.remove('hidden');
    }

    showNoResults() {
        this.noResults.classList.remove('hidden');
        this.optionsContainer.classList.add('hidden');
    }

    hideNoResults() {
        this.noResults.classList.add('hidden');
    }

    showClearButton() {
        if (this.clearBtn && this.options.clearable) {
            this.clearBtn.classList.remove('hidden');
        }
    }

    hideClearButton() {
        if (this.clearBtn) {
            this.clearBtn.classList.add('hidden');
        }
    }
}
</script>