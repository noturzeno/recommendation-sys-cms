// Series module UI helpers (multi-selects, filters, table interactions)

// SingleSelectDropdown class (copied from course.js for vendor selection)
class SingleSelectDropdown {
    constructor(container) {
        this.container = container;
        this.trigger = container.querySelector(".single-select-trigger");
        this.dropdown = container.querySelector(".single-select-dropdown");
        this.searchInput = container.querySelector(".single-select-search input");
        this.optionsContainer = container.querySelector(".single-select-options");
        this.options = container.querySelectorAll(".single-select-option");
        this.placeholder = container.querySelector(".single-select-placeholder");
        this.valueContainer = container.querySelector(".single-select-value");
        this.arrow = container.querySelector(".single-select-arrow");
        this.clearButton = container.querySelector(".single-select-clear");

        this.selectedValue = null;
        this.isOpen = false;
        this.fieldName = container.dataset.name;
        this.placeholderText = container.dataset.placeholder;

        this.init();
    }

    init() {
        this.bindEvents();
        this.loadInitialValue();
        this.updateDisplay();
    }

    bindEvents() {
        // Toggle dropdown
        this.trigger.addEventListener("click", (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.toggle();
        });

        // Close dropdown when clicking outside
        document.addEventListener("click", (e) => {
            if (!this.container.contains(e.target)) {
                this.close();
            }
        });

        // Handle option clicks
        this.options.forEach((option) => {
            option.addEventListener("click", (e) => {
                e.preventDefault();
                e.stopPropagation();
                this.selectOption(option);
            });
        });

        // Handle search
        if (this.searchInput) {
            this.searchInput.addEventListener("input", (e) => {
                this.filterOptions(e.target.value);
            });
        }

        // Handle clear button
        if (this.clearButton) {
            this.clearButton.addEventListener("click", (e) => {
                e.preventDefault();
                e.stopPropagation();
                this.clearSelection();
            });
        }

        // Handle keyboard navigation
        this.trigger.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                this.toggle();
            } else if (e.key === "Escape") {
                this.close();
            }
        });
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
        this.trigger.classList.add("active");
        this.dropdown.classList.add("show");
        this.trigger.setAttribute("aria-expanded", "true");

        // Focus search input if available
        if (this.searchInput) {
            setTimeout(() => this.searchInput.focus(), 0);
        }
    }

    close() {
        this.isOpen = false;
        this.trigger.classList.remove("active");
        this.dropdown.classList.remove("show");
        this.trigger.setAttribute("aria-expanded", "false");

        // Clear search
        if (this.searchInput) {
            this.searchInput.value = "";
            this.filterOptions("");
        }
    }

    selectOption(option) {
        const value = option.dataset.value;
        const text = option.dataset.text;

        // Remove previous selection
        this.options.forEach((opt) => opt.classList.remove("selected"));

        // Add selection to clicked option
        option.classList.add("selected");
        option.setAttribute("aria-selected", "true");

        this.selectedValue = value;
        this.updateDisplay();
        this.updateHiddenInput();
        this.close();

        // Dispatch change event
        this.container.dispatchEvent(
            new CustomEvent("singleSelectChange", {
                detail: { value, text },
            })
        );
    }

    clearSelection() {
        this.selectedValue = null;
        this.options.forEach((option) => {
            option.classList.remove("selected");
            option.setAttribute("aria-selected", "false");
        });
        this.updateDisplay();
        this.updateHiddenInput();
        this.close();
    }

    updateDisplay() {
        if (this.selectedValue) {
            const selectedOption = Array.from(this.options).find(
                (opt) => opt.dataset.value === this.selectedValue
            );
            if (selectedOption) {
                this.placeholder.style.display = "none";
                this.valueContainer.style.display = "block";
                this.valueContainer.textContent = selectedOption.dataset.text;
            }
        } else {
            this.placeholder.style.display = "block";
            this.valueContainer.style.display = "none";
        }
    }

    updateHiddenInput() {
        // Remove existing hidden input
        const existingInput = this.container.querySelector('input[type="hidden"]');
        if (existingInput) {
            existingInput.remove();
        }

        // Add new hidden input if value is selected
        if (this.selectedValue) {
            const hiddenInput = document.createElement("input");
            hiddenInput.type = "hidden";
            hiddenInput.name = this.fieldName;
            hiddenInput.value = this.selectedValue;
            this.container.appendChild(hiddenInput);
        }
    }

    loadInitialValue() {
        // Check for pre-selected option
        const selectedOption = Array.from(this.options).find((option) =>
            option.classList.contains("selected")
        );

        if (selectedOption) {
            this.selectedValue = selectedOption.dataset.value;
        }
    }

    filterOptions(searchTerm) {
        const term = searchTerm.toLowerCase();
        this.options.forEach((option) => {
            const text = option.dataset.text.toLowerCase();
            if (text.includes(term)) {
                option.style.display = "flex";
            } else {
                option.style.display = "none";
            }
        });
    }

    setValue(value) {
        const option = Array.from(this.options).find(
            (opt) => opt.dataset.value === String(value)
        );
        if (option) {
            this.selectOption(option);
        } else {
            this.clearSelection();
        }
    }

    getValue() {
        return this.selectedValue;
    }
}

(function () {
  function debounce(fn, delay) {
    let t;
    return function () {
      clearTimeout(t);
      const args = arguments;
      const ctx = this;
      t = setTimeout(function () {
        fn.apply(ctx, args);
      }, delay);
    };
  }

  function initMultiSelect(container, form, submitFn) {
    const name = container.getAttribute('data-name');
    const trigger = container.querySelector('.multi-select-trigger');
    const dropdown = container.querySelector('.multi-select-dropdown');
    const optionsWrap = container.querySelector('.multi-select-options');
    const clearBtn = container.querySelector('.multi-select-clear');
    const valuesEl = container.querySelector('.multi-select-values');
    const placeholderEl = container.querySelector('.multi-select-placeholder');
    const countEl = container.querySelector('.multi-select-count');
    const searchInput = dropdown ? dropdown.querySelector('.multi-select-search input') : null;

    if (!trigger || !dropdown || !optionsWrap) {
      return;
    }

    if (dropdown) dropdown.style.display = 'none';
    
    // Search filter function
    function filterOptions(searchTerm) {
      if (!optionsWrap) return;
      const term = (searchTerm || '').toLowerCase().trim();
      const options = optionsWrap.querySelectorAll('.multi-select-option');
      
      options.forEach(function(option) {
        const text = (option.getAttribute('data-text') || option.textContent || '').toLowerCase();
        if (text.includes(term)) {
          option.style.display = 'flex';
        } else {
          option.style.display = 'none';
        }
      });
    }

    function updateHiddenInputs() {
      // Remove old hidden inputs for this name
      form.querySelectorAll('input[type="hidden"][name="' + name + '"]').forEach(function (inp) {
        inp.remove();
      });

      var selected = optionsWrap ? optionsWrap.querySelectorAll('.multi-select-option.selected') : [];
      Array.prototype.forEach.call(selected, function (opt) {
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = opt.getAttribute('data-value');
        form.appendChild(input);
      });

      if (valuesEl) {
        var labels = Array.prototype.map.call(selected, function (o) {
          return o.getAttribute('data-text');
        });
        valuesEl.textContent = labels.join(', ');
        valuesEl.style.display = labels.length ? '' : 'none';
      }
      if (placeholderEl) {
        placeholderEl.style.display = selected.length ? 'none' : '';
      }
      if (countEl) {
        countEl.textContent = (selected.length || 0) + ' selected';
      }
    }

    function toggleDropdown(force) {
      if (!dropdown) return;
      var isOpen = dropdown.style.display === 'block' || container.classList.contains('open');
      var willOpen = typeof force === 'boolean' ? force : !isOpen;
      
      if (willOpen) {
        dropdown.style.display = 'block';
        container.classList.add('open');
        // Ensure all options are visible when opening
        if (optionsWrap) {
          var options = optionsWrap.querySelectorAll('.multi-select-option');
          options.forEach(function(option) {
            option.style.display = 'flex';
            option.style.visibility = 'visible';
            option.style.opacity = '1';
          });
        }
        // Clear search input and reset filter
        if (searchInput) {
          searchInput.value = '';
          filterOptions('');
        }
      } else {
        dropdown.style.display = 'none';
        container.classList.remove('open');
        // Clear search when closing
        if (searchInput) {
          searchInput.value = '';
          filterOptions('');
        }
      }
    }

    if (trigger) {
      trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        e.preventDefault();
        toggleDropdown();
      });
      
      // Also handle keyboard events
      trigger.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          e.stopPropagation();
          toggleDropdown();
        }
      });
    }

    if (optionsWrap) {
      optionsWrap.addEventListener('click', function (e) {
        var opt = e.target.closest('.multi-select-option');
        if (!opt) return;
        opt.classList.toggle('selected');
        updateHiddenInputs();
        if (typeof submitFn === 'function') submitFn();
      });
    }

    if (clearBtn) {
      clearBtn.addEventListener('click', function (e) {
        e.preventDefault();
        optionsWrap && optionsWrap.querySelectorAll('.multi-select-option.selected').forEach(function (o) {
          o.classList.remove('selected');
        });
        updateHiddenInputs();
        if (typeof submitFn === 'function') submitFn();
      });
    }

    // Search input handler
    if (searchInput) {
      searchInput.addEventListener('input', function (e) {
        e.stopPropagation();
        filterOptions(e.target.value);
      });
    }

    document.addEventListener('click', function (e) {
      if (!container.contains(e.target)) toggleDropdown(false);
    });

    // Initialize: Ensure all options are visible on page load
    if (optionsWrap) {
      var initialOptions = optionsWrap.querySelectorAll('.multi-select-option');
      initialOptions.forEach(function(option) {
        option.style.display = 'flex';
      });
    }

    updateHiddenInputs();
  }

  // Show Success Toast Notification (defined outside DOMContentLoaded for immediate availability)
  function showSuccess(message) {
    var toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
      console.error('Toast container not found!');
      return;
    }
    
    var toast = document.createElement('div');
    toast.className = 'toast success';
    toast.innerHTML = 
      '<div class="toast-icon">' +
        '<i class="fas fa-check"></i>' +
      '</div>' +
      '<div class="toast-content">' +
        '<div class="toast-title">Success</div>' +
        '<div class="toast-message">' + (message || 'Operation completed successfully') + '</div>' +
      '</div>' +
      '<button class="toast-close" onclick="this.parentElement.remove()">' +
        '<i class="fas fa-times"></i>' +
      '</button>';
    
    toastContainer.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(function() {
      toast.classList.add('hiding');
      setTimeout(function() {
        if (toast.parentElement) {
          toast.remove();
        }
      }, 300);
    }, 3000);
  }

  // Show Error Toast Notification (defined outside DOMContentLoaded for immediate availability)
  function showError(message) {
    var toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
      console.error('Toast container not found!');
      return;
    }
    
    var toast = document.createElement('div');
    toast.className = 'toast error';
    toast.innerHTML = 
      '<div class="toast-icon">' +
        '<i class="fas fa-exclamation-circle"></i>' +
      '</div>' +
      '<div class="toast-content">' +
        '<div class="toast-title">Error</div>' +
        '<div class="toast-message">' + (message || 'An error occurred') + '</div>' +
      '</div>' +
      '<button class="toast-close" onclick="this.parentElement.remove()">' +
        '<i class="fas fa-times"></i>' +
      '</button>';
    
    toastContainer.appendChild(toast);
    
    // Auto remove after 5 seconds (longer for errors)
    setTimeout(function() {
      toast.classList.add('hiding');
      setTimeout(function() {
        if (toast.parentElement) {
          toast.remove();
        }
      }, 300);
    }, 5000);
  }

  // Toggle Series Status Function (defined outside DOMContentLoaded for immediate availability)
  async function toggleSeriesStatus(id) {
    var toggleInput = document.querySelector('input[data-series-id="' + id + '"]');
    if (!toggleInput) return;
    
    var originalState = toggleInput.checked;
    
    // Disable toggle during request
    toggleInput.disabled = true;
    
    try {
      var response = await fetch('/admin/series/' + id + '/toggle-status', {
        method: 'PATCH',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json'
        }
      });
      
      var data = await response.json();
      
      if (response.ok) {
        // Update status value span
        var statusValueSpan = toggleInput.closest('td').querySelector('.status-value');
        if (statusValueSpan) {
          statusValueSpan.textContent = toggleInput.checked ? 'active' : 'inactive';
        }
        
        // Update toggle title
        var label = toggleInput.closest('label');
        if (label) {
          label.setAttribute('title', toggleInput.checked ? 'Hide Series' : 'Show Series');
          toggleInput.setAttribute('aria-label', toggleInput.checked ? 'Hide Series' : 'Show Series');
        }
        
        // Show success message
        showSuccess(data.message || 'Series status updated successfully');
      } else {
        // Revert toggle state on error
        toggleInput.checked = originalState;
        showError(data.message || 'Failed to toggle series status');
      }
    } catch (error) {
      console.error('Error toggling series status:', error);
      // Revert toggle state on error
      toggleInput.checked = originalState;
      showError('An error occurred while toggling series status');
    } finally {
      // Re-enable toggle
      toggleInput.disabled = false;
    }
  }

  // Export/Import functions exposed globally for inline handlers
  window.exportSeries = exportSeries;
  window.openImportModal = openImportModal;
  window.closeImportModal = closeImportModal;
  window.toggleSeriesNeedHelp = toggleSeriesNeedHelp;

  // Export series (respects current filters)
  function exportSeries() {
    const exportBtn = document.getElementById('exportBtn');
    const originalText = exportBtn.innerHTML;

    try {
      // Get current filter values
      const form = document.getElementById('filterForm');
      const formData = new FormData(form);
      const params = new URLSearchParams();

      // Add filter parameters
      if (formData.get('search')) params.append('search', formData.get('search'));
      const statusValues = formData.getAll('status[]');
      statusValues.forEach(function(val) {
        if (val) params.append('status[]', val);
      });
      const vendorValues = formData.getAll('vendor_id[]');
      vendorValues.forEach(function(val) {
        if (val) params.append('vendor_id[]', val);
      });

      // Build export URL
      const url = `/admin/series/export?${params.toString()}`;

      // Show loading state
      exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Exporting...';
      exportBtn.disabled = true;

      // Trigger download
      window.location.href = url;

      // Reset button after a delay
      setTimeout(function() {
        exportBtn.innerHTML = originalText;
        exportBtn.disabled = false;
      }, 2000);
    } catch (error) {
      console.error('Export failed:', error);
      showError('Export failed. Please try again.');
      exportBtn.innerHTML = originalText;
      exportBtn.disabled = false;
    }
  }

  // Import flow
  function openImportModal() {
    const importExportMenu = document.getElementById('importExportMenu');
    if (importExportMenu) importExportMenu.classList.add('hidden');
    
    // Reset form
    const importForm = document.getElementById('import-form');
    if (importForm) importForm.reset();
    
    // Hide all alerts
    const successAlert = document.getElementById('importSuccessAlert');
    const errorAlert = document.getElementById('importErrorAlert');
    const progressAlert = document.getElementById('importProgress');
    if (successAlert) successAlert.classList.add('hidden');
    if (errorAlert) errorAlert.classList.add('hidden');
    if (progressAlert) progressAlert.classList.add('hidden');
    
    // Reset button state
    const btn = document.getElementById('import-submit-btn');
    const txt = document.getElementById('import-submit-text');
    const spn = document.getElementById('import-submit-spinner');
    if (btn && txt && spn) {
      btn.disabled = false;
      txt.textContent = 'Import Series';
      spn.classList.add('hidden');
    }
    
    // Show modal with animation
    const modal = document.getElementById('import-modal');
    const modalContent = document.getElementById('importModalContent');
    if (modal && modalContent) {
      modal.classList.remove('hidden');
      setTimeout(function() {
        modalContent.style.transform = 'scale(1)';
        modalContent.style.opacity = '1';
      }, 10);
    }
  }

  function closeImportModal() {
    const modal = document.getElementById('import-modal');
    const modalContent = document.getElementById('importModalContent');
    if (modal && modalContent) {
      modalContent.style.transform = 'scale(0.95)';
      modalContent.style.opacity = '0';
      setTimeout(function() {
        modal.classList.add('hidden');
      }, 300);
    }
  }

  function toggleSeriesNeedHelp() {
    const content = document.getElementById('seriesNeedHelpContent');
    const icon = document.getElementById('seriesNeedHelpIcon');
    if (content && icon) {
      const isHidden = content.classList.contains('hidden');
      if (isHidden) {
        content.classList.remove('hidden');
        content.style.maxHeight = '1000px';
        content.style.opacity = '1';
        icon.classList.add('rotate-180');
      } else {
        content.style.maxHeight = '0';
        content.style.opacity = '0';
        icon.classList.remove('rotate-180');
        setTimeout(function() {
          content.classList.add('hidden');
        }, 300);
      }
    }
  }

  // Make functions available globally immediately
  window.toggleSeriesStatus = toggleSeriesStatus;
  window.showSuccess = showSuccess;
  window.showError = showError;

  document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('filterForm');
    if (!form) return;

    // Wrapper that will be updated without full reload
    var wrapper = document.getElementById('seriesTableWrapper');

    function rebindRowInteractions(scope) {
      var root = scope || document;
      root.querySelectorAll('tbody tr[data-href]').forEach(function (row) {
        row.addEventListener('click', function (e) {
          var interactive = e.target.closest('a, button, input, label, select, textarea, form');
          if (!interactive) window.location.href = row.getAttribute('data-href');
        });
        row.addEventListener('keydown', function (e) {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            window.location.href = row.getAttribute('data-href');
          }
        });
      });
    }

    // AJAX Pagination - Use event delegation for dynamic content (like course table)
    function bindAjaxPagination(scope) {
      // Event delegation is handled globally, so this function is kept for compatibility
      // but actual pagination handling is done via document-level event listener
    }

    // Handle edit button clicks - defined early so it can be used in fetchAndRender
    function bindEditButtons(scope) {
      var root = scope || document;
      root.querySelectorAll('.edit-series-btn:not([data-bound])').forEach(function(btn) {
        // Mark as bound to prevent duplicate listeners
        btn.setAttribute('data-bound', 'true');
        
        btn.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          var seriesId = this.getAttribute('data-series-id');
          if (seriesId && typeof openEditModal === 'function') {
            openEditModal(seriesId);
          }
        });
      });
    }

    function fetchTableContent(urlWithParam, originalUrl) {
      if (!wrapper) return window.location.assign(originalUrl);
      wrapper.classList.add('opacity-60');
      
      fetch(urlWithParam, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        }
      })
        .then(function (res) {
          if (!res.ok) {
            throw new Error('HTTP error! status: ' + res.status);
          }
          return res.json();
        })
        .then(function (data) {
          if (data.html && wrapper) {
            // Parse the HTML content using DOMParser (like course table)
            var parser = new DOMParser();
            var doc = parser.parseFromString(data.html, 'text/html');
            var nextWrapper = doc.querySelector('#seriesTableWrapper');
            
            if (nextWrapper) {
              wrapper.innerHTML = nextWrapper.innerHTML;
              // Rebind interactions inside the replaced content
              rebindRowInteractions(wrapper);
              bindEditButtons(wrapper);
              bindSorting(wrapper);
              bindCheckboxes(wrapper);
              
              // Update results info
              var resultsInfo = document.getElementById('resultsInfo');
              if (resultsInfo && data.pagination) {
                var firstItem = data.pagination.firstItem || 0;
                var lastItem = data.pagination.lastItem || 0;
                var total = data.pagination.total || 0;
                if (total > 0) {
                  resultsInfo.innerHTML = '<i class="fas fa-chart-bar text-gray-400 mr-2"></i>Showing ' + firstItem + ' to ' + lastItem + ' of ' + total + ' results';
                } else {
                  resultsInfo.innerHTML = '<i class="fas fa-chart-bar text-gray-400 mr-2"></i>No results found';
                }
              }
            } else {
              console.error('Could not find seriesTableWrapper in response');
              // Fallback to full page reload
              window.location.href = originalUrl;
            }
          }
          // Update URL to reflect current page without reload
          if (window.history && typeof window.history.pushState === 'function') {
            window.history.pushState({}, '', originalUrl);
          }
        })
        .catch(function (error) {
          console.error('Error fetching table content:', error);
          // Fallback to full page reload
          window.location.href = originalUrl;
        })
        .finally(function () {
          wrapper.classList.remove('opacity-60');
        });
    }

    function fetchAndRender(url) {
      if (!wrapper) return window.location.assign(url);
      // For filter changes, use the same approach but with table_update parameter
      var urlWithParam = url + (url.includes('?') ? '&' : '?') + 'table_update=1';
      fetchTableContent(urlWithParam, url);
    }

    // Debounced submit performs AJAX fetch & render
    var submitDebounced = debounce(function () {
      var url = form.getAttribute('action') || window.location.pathname;
      var params = new URLSearchParams(new FormData(form)).toString();
      if (params) url += (url.indexOf('?') === -1 ? '?' : '&') + params;
      fetchAndRender(url);
    }, 350);

    // Intercept normal submits to run via AJAX
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      submitDebounced();
    });

    // Search input auto submit with clear button
    var search = document.getElementById('search');
    var searchClearBtn = document.getElementById('searchClearBtn');
    
    function updateSearchClearButton() {
      if (searchClearBtn && search) {
        if (search.value.length > 0) {
          searchClearBtn.classList.remove('hidden');
        } else {
          searchClearBtn.classList.add('hidden');
        }
      }
    }

    if (search) {
      search.addEventListener('input', function() {
        updateSearchClearButton();
        submitDebounced();
      });
      
      // Initialize clear button visibility
      updateSearchClearButton();
    }

    // Search clear button click handler
    if (searchClearBtn) {
      searchClearBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (search) {
          search.value = '';
          this.classList.add('hidden');
          submitDebounced();
        }
      });
    }

    // Function to check if any filters are active
    function hasActiveFilters() {
      // Check search input
      if (search && search.value.trim().length > 0) {
        return true;
      }
      
      // Check multi-select containers for selected options
      var hasSelected = false;
      document.querySelectorAll('.multi-select-container').forEach(function(container) {
        var selected = container.querySelectorAll('.multi-select-option.selected');
        if (selected.length > 0) {
          hasSelected = true;
        }
      });
      
      return hasSelected;
    }

    // Function to update Clear All button visibility
    function updateClearAllButton() {
      var clearFiltersBtn = document.getElementById('clearFilters');
      if (clearFiltersBtn) {
        if (hasActiveFilters()) {
          clearFiltersBtn.classList.remove('hidden');
          clearFiltersBtn.style.display = 'inline-flex';
        } else {
          clearFiltersBtn.classList.add('hidden');
          clearFiltersBtn.style.display = 'none';
        }
      }
    }

    // Init multi-selects
    document.querySelectorAll('.multi-select-container').forEach(function (el) {
      initMultiSelect(el, form, function() {
        submitDebounced();
        // Update clear button visibility after multi-select changes
        setTimeout(updateClearAllButton, 100);
      });
    });

    // Clear filters button
    var clearFiltersBtn = document.getElementById('clearFilters');
    if (clearFiltersBtn) {
      clearFiltersBtn.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Clear search input
        if (search) {
          search.value = '';
          updateSearchClearButton();
        }
        
        // Clear all multi-selects
        document.querySelectorAll('.multi-select-actions .multi-select-clear').forEach(function (btn) { 
          btn.click(); 
        });
        
        // Update visibility
        setTimeout(function() {
          updateClearAllButton();
          submitDebounced();
        }, 100);
      });
    }

    // Reset button (legacy support)
    var resetBtn = document.getElementById('resetFilters');
    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        if (search) {
          search.value = '';
          updateSearchClearButton();
        }
        document.querySelectorAll('.multi-select-actions .multi-select-clear').forEach(function (btn) { 
          btn.click(); 
        });
        setTimeout(function() {
          updateClearAllButton();
          submitDebounced();
        }, 100);
      });
    }

    // Update clear button visibility on filter changes
    form.addEventListener('change', function() {
      setTimeout(updateClearAllButton, 100);
    });

    // Initial update of clear button visibility
    setTimeout(updateClearAllButton, 200);

    // Initial binds
    rebindRowInteractions(document);
    bindAjaxPagination(document);

    // AJAX Pagination - Use event delegation for dynamic content (like course table)
    document.addEventListener('click', function(e) {
      // Check if the clicked element is a pagination link
      var link = e.target.closest('a[href*="page="]');
      if (!link) return;

      // Check if the link is within the seriesTableWrapper
      var seriesTableWrapper = document.getElementById('seriesTableWrapper');
      if (!seriesTableWrapper || !seriesTableWrapper.contains(link)) {
        return;
      }

      // Only intercept left click without modifiers
      if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

      e.preventDefault();
      e.stopPropagation();

      var url = link.getAttribute('href');
      if (!url || url === '#' || url.startsWith('javascript:')) return;

      console.log('Pagination link clicked:', url);

      // Show loading state
      if (wrapper) {
        wrapper.classList.add('opacity-60');
      }

      // Fetch new page content
      var urlWithParam = url + (url.includes('?') ? '&' : '?') + 'table_update=1';
      fetch(urlWithParam, {
        method: 'GET',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
      })
        .then(function(response) {
          if (!response.ok) {
            throw new Error('HTTP error! status: ' + response.status);
          }
          return response.json();
        })
        .then(function(data) {
          console.log('Pagination response received:', data);
          
          // Check if we have HTML content in the response
          if (data.html && wrapper) {
            // Parse the HTML content and extract the table wrapper
            var parser = new DOMParser();
            var doc = parser.parseFromString(data.html, 'text/html');
            var newTableContent = doc.querySelector('#seriesTableWrapper');

            if (newTableContent) {
              console.log('Successfully found seriesTableWrapper in response');
              // Replace the current table content
              wrapper.innerHTML = newTableContent.innerHTML;

              // Re-initialize the table functionality
              rebindRowInteractions(wrapper);
              bindEditButtons(wrapper);
              bindSorting(wrapper);
              bindCheckboxes(wrapper);
              
              // Update results info
              var resultsInfo = document.getElementById('resultsInfo');
              if (resultsInfo && data.pagination) {
                var firstItem = data.pagination.firstItem || 0;
                var lastItem = data.pagination.lastItem || 0;
                var total = data.pagination.total || 0;
                if (total > 0) {
                  resultsInfo.innerHTML = '<i class="fas fa-chart-bar text-gray-400 mr-2"></i>Showing ' + firstItem + ' to ' + lastItem + ' of ' + total + ' results';
                } else {
                  resultsInfo.innerHTML = '<i class="fas fa-chart-bar text-gray-400 mr-2"></i>No results found';
                }
              }

              // Update URL without page reload
              if (window.history && typeof window.history.pushState === 'function') {
                window.history.pushState({}, '', url);
              }
              console.log('Pagination completed successfully');
            } else {
              console.error('Could not find seriesTableWrapper in response');
              // Fallback: reload the page
              window.location.href = url;
            }
          } else {
            console.error('No HTML content in response');
            // Fallback: reload the page
            window.location.href = url;
          }
        })
        .catch(function(error) {
          console.error('Error loading page:', error);
          // Fallback: reload the page
          window.location.href = url;
        })
        .finally(function() {
          // Hide loading state
          if (wrapper) {
            wrapper.classList.remove('opacity-60');
          }
        });
    });

    // Table sorting functionality
    let currentSort = { column: null, direction: 'asc' };

    function bindSorting(scope) {
      var root = scope || document;
      var sortableHeaders = root.querySelectorAll('.sortable');
      
      sortableHeaders.forEach(function(header) {
        // Remove existing listeners by cloning
        var newHeader = header.cloneNode(true);
        header.parentNode.replaceChild(newHeader, header);
        
        newHeader.addEventListener('click', function(e) {
          e.stopPropagation();
          var sortColumn = this.getAttribute('data-sort');
          var sortIcon = this.querySelector('.sort-icon');
          
          // Reset all other sort icons
          document.querySelectorAll('.sort-icon').forEach(function(icon) {
            icon.className = 'fas fa-sort text-gray-400 text-xs sort-icon';
          });
          
          // Determine sort direction
          if (currentSort.column === sortColumn) {
            currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
          } else {
            currentSort.direction = 'asc';
          }
          
          currentSort.column = sortColumn;
          
          // Update sort icon
          if (sortIcon) {
            if (currentSort.direction === 'asc') {
              sortIcon.className = 'fas fa-sort-up text-blue-500 text-xs sort-icon';
            } else {
              sortIcon.className = 'fas fa-sort-down text-blue-500 text-xs sort-icon';
            }
          }
          
          // Perform sort
          sortTable(sortColumn, currentSort.direction);
        });
      });
    }
    
    function sortTable(column, direction) {
      var table = document.querySelector('#seriesTableWrapper table');
      if (!table) return;
      
      var tbody = table.querySelector('tbody');
      if (!tbody) return;
      
      var rows = Array.from(tbody.querySelectorAll('tr'));
      
      rows.sort(function(a, b) {
        var aValue, bValue;
        
        switch (column) {
          case 'series_name':
            var aEl = a.querySelector('td:nth-child(2) .text-sm.font-medium');
            var bEl = b.querySelector('td:nth-child(2) .text-sm.font-medium');
            aValue = aEl ? aEl.textContent.trim() : '';
            bValue = bEl ? bEl.textContent.trim() : '';
            break;
          case 'vendor':
            var aEl = a.querySelector('td:nth-child(3)');
            var bEl = b.querySelector('td:nth-child(3)');
            aValue = aEl ? aEl.textContent.trim() : '—';
            bValue = bEl ? bEl.textContent.trim() : '—';
            break;
          case 'status':
            var aEl = a.querySelector('td:nth-child(4) .status-value');
            var bEl = b.querySelector('td:nth-child(4) .status-value');
            aValue = aEl ? aEl.textContent.trim() : '';
            bValue = bEl ? bEl.textContent.trim() : '';
            // Sort: active first, then inactive
            var statusOrder = { 'active': 1, 'inactive': 2 };
            aValue = statusOrder[aValue] || 4;
            bValue = statusOrder[bValue] || 4;
            break;
          case 'courses_count':
            var aEl = a.querySelector('td:nth-child(5)');
            var bEl = b.querySelector('td:nth-child(5)');
            aValue = parseInt(aEl ? aEl.textContent.trim() : '0') || 0;
            bValue = parseInt(bEl ? bEl.textContent.trim() : '0') || 0;
            break;
          default:
            return 0;
        }
        
        if (typeof aValue === 'string' && typeof bValue === 'string') {
          return direction === 'asc' ? aValue.localeCompare(bValue) : bValue.localeCompare(aValue);
        } else if (typeof aValue === 'number' && typeof bValue === 'number') {
          return direction === 'asc' ? aValue - bValue : bValue - aValue;
        }
        
        return 0;
      });
      
      // Clear tbody and re-append sorted rows
      tbody.innerHTML = '';
      rows.forEach(function(row) {
        tbody.appendChild(row);
      });
      
      // Rebind interactions after sorting
      rebindRowInteractions(tbody);
      bindEditButtons(tbody);
      bindCheckboxes(tbody);
    }

    // Initialize sorting on page load
    bindSorting(document);

    // Bulk Delete Functionality
    var selectedSeries = [];

    function bindCheckboxes(scope) {
      var root = scope || document;
      var selectAllCheckbox = root.querySelector('#select-all');
      var checkboxes = root.querySelectorAll('.series-checkbox');
      
      // Bind select all checkbox
      if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('click', function(e) {
          e.stopPropagation();
        });
        
        selectAllCheckbox.addEventListener('change', function(e) {
          e.stopPropagation();
          checkboxes.forEach(function(checkbox) {
            checkbox.checked = this.checked;
            updateSelectedSeries(checkbox);
          }.bind(this));
          updateBulkDeleteButton();
        });
      }
      
      // Bind individual checkboxes
      checkboxes.forEach(function(checkbox) {
        // Prevent row click when clicking checkbox
        checkbox.addEventListener('click', function(e) {
          e.stopPropagation();
        });
        
        checkbox.addEventListener('change', function(e) {
          e.stopPropagation();
          updateSelectedSeries(this);
          updateBulkDeleteButton();
          
          // Update select all checkbox state
          if (selectAllCheckbox) {
            var allChecked = Array.from(checkboxes).every(function(cb) { return cb.checked; });
            var someChecked = Array.from(checkboxes).some(function(cb) { return cb.checked; });
            selectAllCheckbox.checked = allChecked;
            selectAllCheckbox.indeterminate = someChecked && !allChecked;
          }
        });
      });
    }

    function updateSelectedSeries(checkbox) {
      var seriesId = checkbox.value;
      var seriesName = checkbox.getAttribute('data-series-name') || 'Unknown';
      
      if (checkbox.checked) {
        if (selectedSeries.indexOf(seriesId) === -1) {
          selectedSeries.push(seriesId);
        }
      } else {
        selectedSeries = selectedSeries.filter(function(id) {
          return id !== seriesId;
        });
      }
    }

    function updateBulkDeleteButton() {
      var bulkActionsContainer = document.getElementById('bulk-actions');
      var bulkDeleteText = document.getElementById('bulk-delete-text');
      
      if (bulkActionsContainer && bulkDeleteText) {
        if (selectedSeries.length > 0) {
          bulkActionsContainer.classList.remove('hidden');
          bulkDeleteText.textContent = 'Delete Selected (' + selectedSeries.length + ')';
        } else {
          bulkActionsContainer.classList.add('hidden');
        }
      }
    }

    function openBulkDeleteModal() {
      if (selectedSeries.length === 0) return;
      
      var modal = document.getElementById('bulk-delete-modal');
      var countSpan = document.getElementById('bulk-delete-count');
      var namesList = document.getElementById('bulk-delete-series-names');
      
      if (modal && countSpan && namesList) {
        countSpan.textContent = selectedSeries.length;
        
        // Get series names
        namesList.innerHTML = '';
        selectedSeries.forEach(function(seriesId) {
          var checkbox = document.querySelector('.series-checkbox[value="' + seriesId + '"]');
          if (checkbox) {
            var seriesName = checkbox.getAttribute('data-series-name') || 'Unknown';
            var li = document.createElement('li');
            li.textContent = seriesName;
            namesList.appendChild(li);
          }
        });
        
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
      }
    }

    function closeBulkDeleteModal() {
      var modal = document.getElementById('bulk-delete-modal');
      if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
      }
    }

    function confirmBulkDelete() {
      if (selectedSeries.length === 0) return;
      
      var confirmBtn = document.getElementById('confirm-bulk-delete');
      var btnText = document.getElementById('bulk-delete-btn-text');
      var btnSpinner = document.getElementById('bulk-delete-btn-spinner');
      
      if (confirmBtn) {
        confirmBtn.disabled = true;
        if (btnText) btnText.textContent = 'Deleting...';
        if (btnSpinner) btnSpinner.classList.remove('hidden');
      }
      
      // Delete series one by one
      var deletePromises = selectedSeries.map(function(seriesId) {
        return fetch('/admin/series/' + seriesId, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
          }
        });
      });
      
      Promise.all(deletePromises)
        .then(function(responses) {
          var successCount = 0;
          var failCount = 0;
          
          responses.forEach(function(response) {
            if (response.ok) {
              successCount++;
            } else {
              failCount++;
            }
          });
          
          // Show success/error message
          if (successCount > 0 && failCount > 0) {
            // Both success and failure
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'warning',
                title: 'Partial Success',
                html: '<p>Successfully deleted <strong>' + successCount + '</strong> series.</p><p>Failed to delete <strong>' + failCount + '</strong> series. They may have associated courses.</p>',
                confirmButtonColor: '#FDA203',
                confirmButtonText: 'OK'
              });
            } else {
              alert('Successfully deleted ' + successCount + ' series. Failed to delete ' + failCount + ' series.');
            }
          } else if (successCount > 0) {
            // Only success
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'success',
                title: 'Success',
                text: 'Successfully deleted ' + successCount + ' series.',
                confirmButtonColor: '#10b981',
                confirmButtonText: 'OK'
              });
            } else {
              alert('Successfully deleted ' + successCount + ' series.');
            }
          } else if (failCount > 0) {
            // Only failure
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to delete ' + failCount + ' series. They may have associated courses.',
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'OK'
              });
            } else {
              alert('Failed to delete ' + failCount + ' series. They may have associated courses.');
            }
          }
          
          // Clear selections
          selectedSeries = [];
          document.querySelectorAll('.series-checkbox').forEach(function(cb) {
            cb.checked = false;
          });
          var selectAll = document.getElementById('select-all');
          if (selectAll) {
            selectAll.checked = false;
            selectAll.indeterminate = false;
          }
          
          // Close modal and refresh table
          closeBulkDeleteModal();
          updateBulkDeleteButton();
          
          // Refresh table
          if (form) {
            submitDebounced();
          } else {
            window.location.reload();
          }
        })
        .catch(function(error) {
          console.error('Error deleting series:', error);
          if (typeof Swal !== 'undefined') {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'An error occurred while deleting series.',
              confirmButtonColor: '#ef4444',
              confirmButtonText: 'OK'
            });
          } else {
            alert('An error occurred while deleting series.');
          }
        })
        .finally(function() {
          if (confirmBtn) {
            confirmBtn.disabled = false;
            if (btnText) btnText.textContent = 'Delete Selected';
            if (btnSpinner) btnSpinner.classList.add('hidden');
          }
        });
    }

    // Bind bulk delete button
    var bulkDeleteBtn = document.getElementById('bulk-delete-btn');
    if (bulkDeleteBtn) {
      bulkDeleteBtn.addEventListener('click', openBulkDeleteModal);
    }

    // Bind bulk delete modal buttons
    var cancelBulkDelete = document.getElementById('cancel-bulk-delete');
    if (cancelBulkDelete) {
      cancelBulkDelete.addEventListener('click', closeBulkDeleteModal);
    }

    var confirmBulkDeleteBtn = document.getElementById('confirm-bulk-delete');
    if (confirmBulkDeleteBtn) {
      confirmBulkDeleteBtn.addEventListener('click', confirmBulkDelete);
    }

    // Close bulk delete modal on outside click
    var bulkDeleteModal = document.getElementById('bulk-delete-modal');
    if (bulkDeleteModal) {
      bulkDeleteModal.addEventListener('click', function(e) {
        if (e.target === bulkDeleteModal) {
          closeBulkDeleteModal();
        }
      });
    }

    // Initialize checkboxes on page load
    bindCheckboxes(document);
    
    // Rebind checkboxes and sorting after AJAX updates
    var originalFetchAndRender = fetchAndRender;
    fetchAndRender = function(url) {
      originalFetchAndRender(url);
      setTimeout(function() {
        bindSorting(wrapper);
        bindCheckboxes(wrapper);
        // Clear selections after AJAX update
        selectedSeries = [];
        updateBulkDeleteButton();
      }, 100);
    };

    // Edit Series Modal Functionality
    const editSeriesModal = document.getElementById('edit-series-modal');
    const editSeriesModalContent = document.getElementById('edit-series-modal-content');
    const editSeriesForm = document.getElementById('edit-series-form');
    const closeEditSeriesModal = document.getElementById('close-edit-series-modal');
    const cancelEditSeriesModal = document.getElementById('cancel-edit-series-modal');
    const saveSeriesBtn = document.getElementById('save-series-btn');
    const saveSeriesBtnText = document.getElementById('save-series-btn-text');
    const saveSeriesBtnSpinner = document.getElementById('save-series-btn-spinner');
    const deleteSeriesBtn = document.getElementById('delete-series-btn');
    
    // Delete Series Modal
    const deleteSeriesModal = document.getElementById('delete-series-modal');
    const cancelDeleteSeries = document.getElementById('cancel-delete-series');
    const confirmDeleteSeries = document.getElementById('confirm-delete-series');
    const deleteSeriesBtnText = document.getElementById('delete-series-btn-text');
    const deleteSeriesBtnSpinner = document.getElementById('delete-series-btn-spinner');
    var deleteSeriesId = null;
    var deleteSeriesName = null;

    function clearFormErrors() {
      // Clear all error messages
      document.querySelectorAll('.error-message').forEach(function(el) {
        el.classList.add('hidden');
        el.textContent = '';
      });
      document.getElementById('edit-series-form-error').classList.add('hidden');
      document.getElementById('edit-series-form-success').classList.add('hidden');
    }

    function displayFormErrors(errors) {
      clearFormErrors();
      
      if (typeof errors === 'object') {
        Object.keys(errors).forEach(function(field) {
          const errorElement = document.getElementById('edit-' + field.replace(/\./g, '-') + '-error');
          if (errorElement) {
            errorElement.textContent = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
            errorElement.classList.remove('hidden');
          }
        });
      }
    }

    function showError(message) {
      const errorDiv = document.getElementById('edit-series-form-error');
      const errorText = document.getElementById('edit-series-form-error-text');
      if (errorDiv && errorText) {
        errorText.textContent = message;
        errorDiv.classList.remove('hidden');
        document.getElementById('edit-series-form-success').classList.add('hidden');
      }
    }

    function showSuccess(message) {
      const successDiv = document.getElementById('edit-series-form-success');
      const successText = document.getElementById('edit-series-form-success-text');
      if (successDiv && successText) {
        successText.textContent = message;
        successDiv.classList.remove('hidden');
        document.getElementById('edit-series-form-error').classList.add('hidden');
      }
    }

    // Tab switching functionality for Series Name tabs
    function initSeriesNameTabs() {
      var seriesNameTabButtons = document.querySelectorAll('.series-name-tab-btn');
      var seriesNameTabContents = document.querySelectorAll('.series-name-tab-content');
      
      seriesNameTabButtons.forEach(function(button) {
        // Remove existing listeners by cloning
        var newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);
        
        newButton.addEventListener('click', function() {
          var targetTab = this.getAttribute('data-tab');
          
          // Remove active class from all buttons
          document.querySelectorAll('.series-name-tab-btn').forEach(function(btn) {
            btn.classList.remove('active');
          });
          
          // Add active class to clicked button
          this.classList.add('active');
          
          // Hide all tab contents
          document.querySelectorAll('.series-name-tab-content').forEach(function(content) {
            content.classList.add('hidden');
          });
          
          // Show target tab content
          var targetContent = document.getElementById('tab-' + targetTab);
          if (targetContent) {
            targetContent.classList.remove('hidden');
          }
        });
      });
    }

    // Tab switching functionality for Description tabs
    function initDescriptionTabs() {
      var descriptionTabButtons = document.querySelectorAll('.description-tab-btn');
      var descriptionTabContents = document.querySelectorAll('.description-tab-content');
      
      descriptionTabButtons.forEach(function(button) {
        // Remove existing listeners by cloning
        var newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);
        
        newButton.addEventListener('click', function() {
          var targetTab = this.getAttribute('data-tab');
          
          // Remove active class from all buttons
          document.querySelectorAll('.description-tab-btn').forEach(function(btn) {
            btn.classList.remove('active');
          });
          
          // Add active class to clicked button
          this.classList.add('active');
          
          // Hide all tab contents
          document.querySelectorAll('.description-tab-content').forEach(function(content) {
            content.classList.add('hidden');
          });
          
          // Show target tab content
          var targetContent = document.getElementById('tab-' + targetTab);
          if (targetContent) {
            targetContent.classList.remove('hidden');
          }
        });
      });
    }

    function openEditModal(seriesId) {
      if (!editSeriesModal || !editSeriesModalContent) return;

      // Show loading state
      if (saveSeriesBtn) {
        saveSeriesBtn.disabled = true;
        saveSeriesBtnText.textContent = 'Loading...';
        saveSeriesBtnSpinner.classList.remove('hidden');
      }

      // Fetch series data
      fetch('/admin/series/' + seriesId + '/edit', {
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
      })
        .then(function(response) {
          if (!response.ok) {
            throw new Error('Failed to load series data');
          }
          return response.json();
        })
        .then(function(data) {
          const series = data.series || data;
          
          // Populate form fields
          if (series.id) document.getElementById('series-id').value = series.id;
          if (series.series_name_en) document.getElementById('edit-series_name_en').value = series.series_name_en;
          if (series.series_name_tc) document.getElementById('edit-series_name_tc').value = series.series_name_tc;
          if (series.slug) document.getElementById('edit-slug').value = series.slug;
          if (series.description_en) document.getElementById('edit-description_en').value = series.description_en || '';
          if (series.description_tc) document.getElementById('edit-description_tc').value = series.description_tc || '';
          if (series.status) document.getElementById('edit-status').value = series.status;
          
          // Set vendor value in single-select dropdown
          const editVendorSelect = document.getElementById('edit-vendor-select');
          if (editVendorSelect) {
            // Initialize single-select if not already initialized
            if (!editVendorSelect.singleSelectInstance) {
              editVendorSelect.singleSelectInstance = new SingleSelectDropdown(editVendorSelect);
            }
            if (series.vendor_id) {
              editVendorSelect.singleSelectInstance.setValue(series.vendor_id);
            } else {
              editVendorSelect.singleSelectInstance.clearSelection();
            }
          }

          // Show delete button in edit modal
          if (deleteSeriesBtn) {
            deleteSeriesBtn.classList.remove('hidden');
            deleteSeriesBtn.setAttribute('data-series-id', series.id);
            // Store series name for delete modal
            deleteSeriesName = series.series_name_en || series.series_name_tc || 'Unknown Series';
          }

          clearFormErrors();

          // Show modal with animation
          editSeriesModal.classList.remove('hidden');
          setTimeout(function() {
            if (editSeriesModalContent) {
              editSeriesModalContent.classList.remove('scale-95', 'opacity-0');
              editSeriesModalContent.classList.add('scale-100', 'opacity-100');
            }
            // Reinitialize tabs after modal is shown
            if (typeof initSeriesNameTabs === 'function') {
              initSeriesNameTabs();
            }
            if (typeof initDescriptionTabs === 'function') {
              initDescriptionTabs();
            }
            
            // Initialize vendor single-select dropdown
            const editVendorSelect = document.getElementById('edit-vendor-select');
            if (editVendorSelect && !editVendorSelect.singleSelectInstance) {
              editVendorSelect.singleSelectInstance = new SingleSelectDropdown(editVendorSelect);
            }
          }, 10);

          // Prevent body scroll
          document.body.style.overflow = 'hidden';
        })
        .catch(function(error) {
          console.error('Error loading series:', error);
          showError('Failed to load series data. Please try again.');
        })
        .finally(function() {
          // Restore button state
          if (saveSeriesBtn) {
            saveSeriesBtn.disabled = false;
            saveSeriesBtnText.textContent = 'Update Series';
            saveSeriesBtnSpinner.classList.add('hidden');
          }
        });
    }

    function closeEditModal() {
      if (!editSeriesModal || !editSeriesModalContent) return;

      editSeriesModalContent.classList.remove('scale-100', 'opacity-100');
      editSeriesModalContent.classList.add('scale-95', 'opacity-0');

      setTimeout(function() {
        editSeriesModal.classList.add('hidden');
        editSeriesForm.reset();
        clearFormErrors();
        
        // Hide delete button when closing modal
        if (deleteSeriesBtn) {
          deleteSeriesBtn.classList.add('hidden');
          deleteSeriesBtn.removeAttribute('data-series-id');
        }
        
        document.body.style.overflow = '';
      }, 300);
    }

    function handleDeleteFromModal() {
      if (!deleteSeriesBtn) return;
      
      var seriesId = deleteSeriesBtn.getAttribute('data-series-id');
      if (seriesId) {
        // Close the edit modal first
        closeEditModal();
        // Then open the delete confirmation modal
        setTimeout(function() {
          openDeleteModal(seriesId);
        }, 350);
      }
    }

    function openDeleteModal(seriesId) {
      if (!deleteSeriesModal) return;
      
      deleteSeriesId = seriesId;
      
      // Use stored series name, or try to get from checkbox/table
      var seriesName = deleteSeriesName || 'Unknown Series';
      
      if (seriesName === 'Unknown Series') {
        var checkbox = document.querySelector('.series-checkbox[value="' + seriesId + '"]');
        if (checkbox) {
          seriesName = checkbox.getAttribute('data-series-name') || 'Unknown Series';
        }
      }
      
      // Try to get from table row if still unknown
      if (seriesName === 'Unknown Series') {
        var row = document.querySelector('tr[data-href*="/' + seriesId + '"]');
        if (row) {
          var nameEl = row.querySelector('.text-sm.font-medium');
          if (nameEl) {
            seriesName = nameEl.textContent.trim();
          }
        }
      }
      
      var deleteSeriesNameEl = document.getElementById('delete-series-name');
      if (deleteSeriesNameEl) {
        deleteSeriesNameEl.textContent = seriesName;
      }
      
      deleteSeriesModal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
      if (!deleteSeriesModal) return;
      
      deleteSeriesModal.classList.add('hidden');
      deleteSeriesId = null;
      deleteSeriesName = null;
      document.body.style.overflow = '';
    }

    function confirmDelete() {
      if (!deleteSeriesId) return;
      
      var confirmBtn = confirmDeleteSeries;
      var btnText = deleteSeriesBtnText;
      var btnSpinner = deleteSeriesBtnSpinner;
      
      if (confirmBtn) {
        confirmBtn.disabled = true;
        if (btnText) btnText.textContent = 'Deleting...';
        if (btnSpinner) btnSpinner.classList.remove('hidden');
      }
      
      fetch('/admin/series/' + deleteSeriesId, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json'
        }
      })
        .then(function(response) {
          return response.json().then(function(data) {
            return { status: response.status, data: data };
          });
        })
        .then(function(result) {
          if (result.status === 200) {
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'success',
                title: 'Success',
                text: result.data.message || 'Series deleted successfully',
                confirmButtonColor: '#10b981',
                confirmButtonText: 'OK'
              }).then(function() {
                closeDeleteModal();
                
                // Refresh table
                if (form) {
                  submitDebounced();
                } else {
                  window.location.reload();
                }
              });
            } else {
              alert(result.data.message || 'Series deleted successfully');
              closeDeleteModal();
              
              // Refresh table
              if (form) {
                submitDebounced();
              } else {
                window.location.reload();
              }
            }
          } else {
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: result.data.message || 'Failed to delete series. It may have associated courses.',
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'OK'
              });
            } else {
              alert(result.data.message || 'Failed to delete series. It may have associated courses.');
            }
            if (confirmBtn) {
              confirmBtn.disabled = false;
              if (btnText) btnText.textContent = 'Delete';
              if (btnSpinner) btnSpinner.classList.add('hidden');
            }
          }
        })
        .catch(function(error) {
          console.error('Error deleting series:', error);
          if (typeof Swal !== 'undefined') {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'An error occurred while deleting the series',
              confirmButtonColor: '#ef4444',
              confirmButtonText: 'OK'
            });
          } else {
            alert('An error occurred while deleting the series');
          }
          if (confirmBtn) {
            confirmBtn.disabled = false;
            if (btnText) btnText.textContent = 'Delete';
            if (btnSpinner) btnSpinner.classList.add('hidden');
          }
        });
    }

    // Bind edit buttons on page load (bindEditButtons is defined earlier)
    bindEditButtons(document);

    // Initialize tabs on page load (functions are defined earlier)
    initSeriesNameTabs();
    initDescriptionTabs();

    // Create Series Modal Functionality
    const createSeriesModal = document.getElementById('create-series-modal');
    const createSeriesModalContent = document.getElementById('create-series-modal-content');
    const createSeriesForm = document.getElementById('create-series-form');
    const closeCreateSeriesModal = document.getElementById('close-create-series-modal');
    const cancelCreateSeriesModal = document.getElementById('cancel-create-series-modal');
    const createSeriesBtn = document.getElementById('create-series-btn');
    const createSeriesBtnText = document.getElementById('create-series-btn-text');
    const createSeriesBtnSpinner = document.getElementById('create-series-btn-spinner');
    const addSeriesBtn = document.getElementById('add-series-btn');

    function clearCreateFormErrors() {
      // Clear all error messages in create form
      document.querySelectorAll('#create-series-form .error-message').forEach(function(el) {
        el.classList.add('hidden');
        el.textContent = '';
      });
      document.getElementById('create-series-form-error').classList.add('hidden');
      document.getElementById('create-series-form-success').classList.add('hidden');
    }

    function displayCreateFormErrors(errors) {
      clearCreateFormErrors();
      
      if (typeof errors === 'object') {
        Object.keys(errors).forEach(function(field) {
          const errorElement = document.getElementById('create-' + field.replace(/\./g, '-') + '-error');
          if (errorElement) {
            errorElement.textContent = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
            errorElement.classList.remove('hidden');
          }
        });
      }
    }

    function showCreateError(message) {
      const errorDiv = document.getElementById('create-series-form-error');
      const errorText = document.getElementById('create-series-form-error-text');
      if (errorDiv && errorText) {
        errorText.textContent = message;
        errorDiv.classList.remove('hidden');
        document.getElementById('create-series-form-success').classList.add('hidden');
      }
    }

    function showCreateSuccess(message) {
      const successDiv = document.getElementById('create-series-form-success');
      const successText = document.getElementById('create-series-form-success-text');
      if (successDiv && successText) {
        successText.textContent = message;
        successDiv.classList.remove('hidden');
        document.getElementById('create-series-form-error').classList.add('hidden');
      }
    }

    // Tab switching functionality for Create Series Name tabs
    function initCreateSeriesNameTabs() {
      var createSeriesNameTabButtons = document.querySelectorAll('.create-series-name-tab-btn');
      var createSeriesNameTabContents = document.querySelectorAll('.create-series-name-tab-content');
      
      createSeriesNameTabButtons.forEach(function(button) {
        // Remove existing listeners by cloning
        var newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);
        
        newButton.addEventListener('click', function() {
          var targetTab = this.getAttribute('data-tab');
          
          // Remove active class from all buttons
          document.querySelectorAll('.create-series-name-tab-btn').forEach(function(btn) {
            btn.classList.remove('active');
          });
          
          // Add active class to clicked button
          this.classList.add('active');
          
          // Hide all tab contents
          document.querySelectorAll('.create-series-name-tab-content').forEach(function(content) {
            content.classList.add('hidden');
          });
          
          // Show target tab content
          var targetContent = document.getElementById('tab-' + targetTab);
          if (targetContent) {
            targetContent.classList.remove('hidden');
          }
        });
      });
    }

    // Tab switching functionality for Create Description tabs
    function initCreateDescriptionTabs() {
      var createDescriptionTabButtons = document.querySelectorAll('.create-description-tab-btn');
      var createDescriptionTabContents = document.querySelectorAll('.create-description-tab-content');
      
      createDescriptionTabButtons.forEach(function(button) {
        // Remove existing listeners by cloning
        var newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);
        
        newButton.addEventListener('click', function() {
          var targetTab = this.getAttribute('data-tab');
          
          // Remove active class from all buttons
          document.querySelectorAll('.create-description-tab-btn').forEach(function(btn) {
            btn.classList.remove('active');
          });
          
          // Add active class to clicked button
          this.classList.add('active');
          
          // Hide all tab contents
          document.querySelectorAll('.create-description-tab-content').forEach(function(content) {
            content.classList.add('hidden');
          });
          
          // Show target tab content
          var targetContent = document.getElementById('tab-' + targetTab);
          if (targetContent) {
            targetContent.classList.remove('hidden');
          }
        });
      });
    }

    function openCreateModal() {
      if (!createSeriesModal || !createSeriesModalContent) return;

      // Reset form
      if (createSeriesForm) {
        createSeriesForm.reset();
      }
      clearCreateFormErrors();

      // Show modal with animation
      createSeriesModal.classList.remove('hidden');
      setTimeout(function() {
        if (createSeriesModalContent) {
          createSeriesModalContent.classList.remove('scale-95', 'opacity-0');
          createSeriesModalContent.classList.add('scale-100', 'opacity-100');
        }
        // Initialize tabs after modal is shown
        if (typeof initCreateSeriesNameTabs === 'function') {
          initCreateSeriesNameTabs();
        }
        if (typeof initCreateDescriptionTabs === 'function') {
          initCreateDescriptionTabs();
        }
        
        // Initialize vendor single-select dropdown
        const createVendorSelect = document.getElementById('create-vendor-select');
        if (createVendorSelect && !createVendorSelect.singleSelectInstance) {
          createVendorSelect.singleSelectInstance = new SingleSelectDropdown(createVendorSelect);
          
          // Clear vendor error when vendor is selected
          createVendorSelect.addEventListener('singleSelectChange', function() {
            const vendorErrorElement = document.getElementById('create-vendor_id-error');
            if (vendorErrorElement) {
              vendorErrorElement.classList.add('hidden');
              vendorErrorElement.textContent = '';
            }
            // Clear visual feedback
            const vendorContainer = createVendorSelect.querySelector('.single-select-trigger');
            if (vendorContainer) {
              vendorContainer.style.borderColor = '';
              vendorContainer.style.borderWidth = '';
            }
          });
        }
      }, 10);

      // Prevent body scroll
      document.body.style.overflow = 'hidden';
    }

    function closeCreateModal() {
      if (!createSeriesModal || !createSeriesModalContent) return;

      createSeriesModalContent.classList.remove('scale-100', 'opacity-100');
      createSeriesModalContent.classList.add('scale-95', 'opacity-0');

      setTimeout(function() {
        createSeriesModal.classList.add('hidden');
        if (createSeriesForm) {
          createSeriesForm.reset();
        }
        clearCreateFormErrors();
        document.body.style.overflow = '';
      }, 300);
    }

    // Bind add series button
    if (addSeriesBtn) {
      addSeriesBtn.addEventListener('click', function(e) {
        e.preventDefault();
        openCreateModal();
      });
    }

    // Initialize create tabs on page load
    initCreateSeriesNameTabs();
    initCreateDescriptionTabs();

    // Close modal handlers for create modal
    if (closeCreateSeriesModal) {
      closeCreateSeriesModal.addEventListener('click', closeCreateModal);
    }
    if (cancelCreateSeriesModal) {
      cancelCreateSeriesModal.addEventListener('click', closeCreateModal);
    }

    // Close create modal on outside click
    if (createSeriesModal) {
      createSeriesModal.addEventListener('click', function(e) {
        if (e.target === createSeriesModal) {
          closeCreateModal();
        }
      });
    }


    // Handle create form submission
    if (createSeriesForm) {
      createSeriesForm.addEventListener('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        clearCreateFormErrors();

        // Validate vendor selection
        const createVendorSelect = document.getElementById('create-vendor-select');
        const vendorErrorElement = document.getElementById('create-vendor_id-error');
        let hasError = false;

        if (createVendorSelect && createVendorSelect.singleSelectInstance) {
          const selectedVendor = createVendorSelect.singleSelectInstance.selectedValue;
          if (!selectedVendor) {
            hasError = true;
            if (vendorErrorElement) {
              vendorErrorElement.textContent = 'Please select a vendor.';
              vendorErrorElement.classList.remove('hidden');
            }
            // Add visual feedback to the select container
            const vendorContainer = createVendorSelect.querySelector('.single-select-trigger');
            if (vendorContainer) {
              vendorContainer.style.borderColor = '#ef4444';
              vendorContainer.style.borderWidth = '2px';
              setTimeout(function() {
                vendorContainer.style.borderColor = '';
                vendorContainer.style.borderWidth = '';
              }, 3000);
            }
          }
        }

        // If validation fails, restore button state and return
        if (hasError) {
          if (createSeriesBtn) {
            createSeriesBtn.disabled = false;
            createSeriesBtnText.textContent = 'Create Series';
            createSeriesBtnSpinner.classList.add('hidden');
          }
          return;
        }

        // Show loading state
        if (createSeriesBtn) {
          createSeriesBtn.disabled = true;
          createSeriesBtnText.textContent = 'Creating...';
          createSeriesBtnSpinner.classList.remove('hidden');
        }

        const formData = new FormData(createSeriesForm);
        const data = {};
        formData.forEach(function(value, key) {
          data[key] = value;
        });

        fetch('/admin/series', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify(data)
        })
          .then(function(response) {
            return response.json().then(function(data) {
              return { status: response.status, data: data };
            });
          })
          .then(function(result) {
            if (result.status === 201 || result.status === 200) {
              showCreateSuccess(result.data.message || 'Series created successfully');
              
              // Reload the table after a short delay
              setTimeout(function() {
                closeCreateModal();
                // Trigger filter form submit to refresh table
                if (form) {
                  submitDebounced();
                } else {
                  window.location.reload();
                }
              }, 1500);
            } else {
              if (result.data.errors) {
                displayCreateFormErrors(result.data.errors);
              } else {
                showCreateError(result.data.message || 'Failed to create series');
              }
            }
          })
          .catch(function(error) {
            console.error('Error creating series:', error);
            showCreateError('An error occurred while creating the series');
          })
          .finally(function() {
            // Restore button state
            if (createSeriesBtn) {
              createSeriesBtn.disabled = false;
              createSeriesBtnText.textContent = 'Create Series';
              createSeriesBtnSpinner.classList.add('hidden');
            }
          });
      });
    }

    // Close modal handlers
    if (closeEditSeriesModal) {
      closeEditSeriesModal.addEventListener('click', closeEditModal);
    }
    if (cancelEditSeriesModal) {
      cancelEditSeriesModal.addEventListener('click', closeEditModal);
    }
    
    // Delete button in edit modal
    if (deleteSeriesBtn) {
      deleteSeriesBtn.addEventListener('click', handleDeleteFromModal);
    }
    
    // Delete modal handlers
    if (cancelDeleteSeries) {
      cancelDeleteSeries.addEventListener('click', closeDeleteModal);
    }
    if (confirmDeleteSeries) {
      confirmDeleteSeries.addEventListener('click', confirmDelete);
    }
    
    // Close delete modal on outside click
    if (deleteSeriesModal) {
      deleteSeriesModal.addEventListener('click', function(e) {
        if (e.target === deleteSeriesModal) {
          closeDeleteModal();
        }
      });
    }

    // Close on outside click
    if (editSeriesModal) {
      editSeriesModal.addEventListener('click', function(e) {
        if (e.target === editSeriesModal) {
          closeEditModal();
        }
      });
    }

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        if (editSeriesModal && !editSeriesModal.classList.contains('hidden')) {
          closeEditModal();
        } else if (createSeriesModal && !createSeriesModal.classList.contains('hidden')) {
          closeCreateModal();
        } else if (bulkDeleteModal && !bulkDeleteModal.classList.contains('hidden')) {
          closeBulkDeleteModal();
        } else if (deleteSeriesModal && !deleteSeriesModal.classList.contains('hidden')) {
          closeDeleteModal();
        }
      }
    });

    // Handle form submission
    if (editSeriesForm) {
      editSeriesForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const seriesId = document.getElementById('series-id').value;
        if (!seriesId) {
          showError('Series ID is missing');
          return;
        }

        // Show loading state
        if (saveSeriesBtn) {
          saveSeriesBtn.disabled = true;
          saveSeriesBtnText.textContent = 'Updating...';
          saveSeriesBtnSpinner.classList.remove('hidden');
        }

        const formData = new FormData(editSeriesForm);
        const data = {};
        formData.forEach(function(value, key) {
          data[key] = value;
        });

        fetch('/admin/series/' + seriesId, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify(data)
        })
          .then(function(response) {
            return response.json().then(function(data) {
              return { status: response.status, data: data };
            });
          })
          .then(function(result) {
            if (result.status === 200 || result.status === 201) {
              showSuccess(result.data.message || 'Series updated successfully');
              
              // Reload the table after a short delay
              setTimeout(function() {
                closeEditModal();
                // Trigger filter form submit to refresh table
                if (form) {
                  submitDebounced();
                } else {
                  window.location.reload();
                }
              }, 1500);
            } else {
              if (result.data.errors) {
                displayFormErrors(result.data.errors);
              } else {
                showError(result.data.message || 'Failed to update series');
              }
            }
          })
          .catch(function(error) {
            console.error('Error updating series:', error);
            showError('An error occurred while updating the series');
          })
          .finally(function() {
            // Restore button state
            if (saveSeriesBtn) {
              saveSeriesBtn.disabled = false;
              saveSeriesBtnText.textContent = 'Update Series';
              saveSeriesBtnSpinner.classList.add('hidden');
            }
          });
      });
    }

    // Import/Export dropdown
    const importExportDropdown = document.getElementById('importExportDropdown');
    const importExportMenu = document.getElementById('importExportMenu');
    if (importExportDropdown && importExportMenu) {
      importExportDropdown.addEventListener('click', function(e) {
        e.stopPropagation();
        importExportMenu.classList.toggle('hidden');
      });

      // Close dropdown when clicking outside
      document.addEventListener('click', function(e) {
        if (!importExportMenu.classList.contains('hidden')) {
          importExportMenu.classList.add('hidden');
        }
      });
    }

    // Import form submission
    const importForm = document.getElementById('import-form');
    if (importForm) {
      importForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const fileInput = document.getElementById('import-file');
        const successAlert = document.getElementById('importSuccessAlert');
        const errorAlert = document.getElementById('importErrorAlert');
        const progressAlert = document.getElementById('importProgress');
        const successMessage = document.getElementById('importSuccessMessage');
        const errorMessage = document.getElementById('importErrorMessage');
        const errorDetails = document.getElementById('importErrorDetails');
        const importedCount = document.getElementById('importedCount');
        const updatedCount = document.getElementById('updatedCount');
        const skippedCount = document.getElementById('skippedCount');
        const btn = document.getElementById('import-submit-btn');
        const txt = document.getElementById('import-submit-text');
        const spn = document.getElementById('import-submit-spinner');

        // Hide previous alerts
        if (successAlert) successAlert.classList.add('hidden');
        if (errorAlert) errorAlert.classList.add('hidden');
        if (progressAlert) progressAlert.classList.remove('hidden');

        if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
          if (progressAlert) progressAlert.classList.add('hidden');
          if (errorAlert && errorMessage) {
            errorMessage.textContent = 'Please select a file to import';
            errorAlert.classList.remove('hidden');
          }
          return;
        }

        // Disable button and show loading
        if (btn && txt && spn) {
          btn.disabled = true;
          txt.textContent = 'Importing...';
          spn.classList.remove('hidden');
        }

        try {
          const formData = new FormData();
          formData.append('file', fileInput.files[0]);

          const response = await fetch('/admin/series/import', {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
          });

          const data = await response.json().catch(function() { return {}; });

          // Hide progress
          if (progressAlert) progressAlert.classList.add('hidden');

          if (response.ok && data.success) {
            // Show success alert
            if (successAlert && successMessage) {
              successMessage.textContent = data.message || 'Import completed successfully';
              if (importedCount) importedCount.textContent = data.imported || data.imported_count || 0;
              if (updatedCount) updatedCount.textContent = data.updated || data.updated_count || 0;
              if (skippedCount) skippedCount.textContent = data.skipped || data.skipped_count || 0;
              successAlert.classList.remove('hidden');
            }
            
            // Show toast notification
            if (typeof showSuccess === 'function') {
              showSuccess(data.message || 'Import completed successfully');
            }
            
            // Reload series after a short delay
            setTimeout(function() {
              if (form) {
                submitDebounced();
              } else {
                window.location.reload();
              }
            }, 1500);
            
            // Close modal after showing success
            setTimeout(function() {
              closeImportModal();
            }, 3000);
          } else {
            // Show error alert
            if (errorAlert && errorMessage) {
              errorMessage.textContent = data.message || 'Import failed';
              if (errorDetails && data.errors && data.errors.length > 0) {
                errorDetails.innerHTML = '<ul class="list-disc list-inside">' + 
                  data.errors.map(function(err) { return '<li>' + err + '</li>'; }).join('') + 
                  '</ul>';
              }
              errorAlert.classList.remove('hidden');
            }
            
            // Show toast notification
            if (typeof showError === 'function') {
              showError(data.message || 'Import failed');
            }
          }
        } catch (error) {
          console.error('Import error:', error);
          if (progressAlert) progressAlert.classList.add('hidden');
          if (errorAlert && errorMessage) {
            errorMessage.textContent = 'An error occurred while importing. Please try again.';
            errorAlert.classList.remove('hidden');
          }
          if (typeof showError === 'function') {
            showError('An error occurred while importing. Please try again.');
          }
        } finally {
          // Restore button state
          if (btn && txt && spn) {
            btn.disabled = false;
            txt.textContent = 'Import Series';
            spn.classList.add('hidden');
          }
        }
      });
    }

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        if (editSeriesModal && !editSeriesModal.classList.contains('hidden')) {
          closeEditModal();
        } else if (createSeriesModal && !createSeriesModal.classList.contains('hidden')) {
          closeCreateModal();
        } else if (bulkDeleteModal && !bulkDeleteModal.classList.contains('hidden')) {
          closeBulkDeleteModal();
        } else if (document.getElementById('import-modal') && !document.getElementById('import-modal').classList.contains('hidden')) {
          closeImportModal();
        }
      }
    });
  });
})();


