// Customer Live Filtering
(function() {
    'use strict';

    let filterTimeout;
    let currentRequest = null;
    const DEBOUNCE_DELAY = 500; // milliseconds

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        initLiveFilters();
        initCustomerRowNavigation();
    });

    function initCustomerRowNavigation() {
        document.addEventListener('click', function(e) {
            const row = e.target.closest('.customer-row');
            if (!row) {
                return;
            }
            if (e.target.closest('.custom-checkbox') || e.target.closest('input[type="checkbox"]')) {
                return;
            }
            const detailUrl = row.dataset.customerUrl;
            if (detailUrl) {
                window.location.href = detailUrl;
                return;
            }
            const onclickAttr = row.getAttribute('onclick');
            if (onclickAttr && typeof goToCustomerDetail === 'function') {
                const match = onclickAttr.match(/goToCustomerDetail\(['"]([^'"]+)['"]\)/);
                if (match && match[1]) {
                    goToCustomerDetail(match[1]);
                }
            }
        });
    }

    function initLiveFilters() {
        const filterForm = document.getElementById('filterForm');
        if (!filterForm) return;

        // Get filter inputs
        const searchInput = document.getElementById('search');
        const statusSelect = document.getElementById('status');
        const dateFromInput = document.getElementById('date_from');
        const dateToInput = document.getElementById('date_to');
        const searchClearBtn = document.getElementById('searchClearBtn');

        // Add event listeners for live filtering
        if (searchInput) {
            searchInput.addEventListener('input', handleFilterChange);
            searchInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    if (searchClearBtn) searchClearBtn.classList.remove('hidden');
                } else {
                    if (searchClearBtn) searchClearBtn.classList.add('hidden');
                }
            });
        }

        if (statusSelect) {
            statusSelect.addEventListener('change', handleFilterChange);
        }

        if (dateFromInput) {
            dateFromInput.addEventListener('change', handleFilterChange);
        }

        if (dateToInput) {
            dateToInput.addEventListener('change', handleFilterChange);
        }

        // Clear search button
        if (searchClearBtn) {
            searchClearBtn.addEventListener('click', function() {
                if (searchInput) {
                    searchInput.value = '';
                    this.classList.add('hidden');
                    handleFilterChange();
                }
            });
        }

        // Prevent form submission
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleFilterChange();
        });
    }

    function handleFilterChange() {
        // Clear existing timeout
        clearTimeout(filterTimeout);

        // Set new timeout for debouncing
        filterTimeout = setTimeout(() => {
            applyFilters();
        }, DEBOUNCE_DELAY);
    }

    async function applyFilters(page = 1) {
        // Cancel previous request if still pending
        if (currentRequest) {
            currentRequest.abort();
        }

        const filterForm = document.getElementById('filterForm');
        if (!filterForm) return;

        // Show loading state
        showLoadingState();

        // Get form data
        const formData = new FormData(filterForm);
        const params = new URLSearchParams();

        // Build query parameters
        for (const [key, value] of formData.entries()) {
            if (value && value.trim() !== '') {
                params.append(key, value);
            }
        }

        // Add page parameter
        params.append('page', page);

        // Get the route URL
        const routeUrl = filterForm.getAttribute('action') || window.location.pathname;

        // Create AbortController for request cancellation
        const controller = new AbortController();
        currentRequest = controller;

        try {
            const response = await fetch(`${routeUrl}?${params.toString()}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                // If not JSON, might be HTML - reload the page
                window.location.href = `${routeUrl}?${params.toString()}`;
                return;
            }

            const data = await response.json();

            if (data.success) {
                // Update table body
                const tbody = document.getElementById('customers-table-body');
                if (tbody && data.html) {
                    // Parse the HTML to extract tbody content
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = data.html.trim();
                    const newTbody = tempDiv.querySelector('tbody');
                    
                    if (newTbody) {
                        tbody.innerHTML = newTbody.innerHTML;
                    } else {
                        // Fallback: try to extract content between tbody tags
                        const match = data.html.match(/<tbody[^>]*>([\s\S]*)<\/tbody>/i);
                        if (match && match[1]) {
                            tbody.innerHTML = match[1];
                        } else {
                            tbody.innerHTML = data.html;
                        }
                    }
                }

                // Update pagination
                const paginationContainer = document.querySelector('#pagination-container') || 
                    document.querySelector('.bg-white.px-4.py-3.border-t.border-gray-200');
                if (data.pagination) {
                    if (paginationContainer) {
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = data.pagination.trim();
                        const newPagination = tempDiv.querySelector('#pagination-container') || 
                            tempDiv.querySelector('.bg-white.px-4.py-3.border-t');
                        if (newPagination) {
                            paginationContainer.innerHTML = newPagination.innerHTML;
                        } else {
                            paginationContainer.innerHTML = data.pagination;
                        }
                    } else {
                        // Create pagination container if it doesn't exist
                        const tableContainer = document.querySelector('.bg-white.rounded-xl.shadow-sm.border');
                        if (tableContainer && data.pagination.trim() !== '') {
                            const tempDiv = document.createElement('div');
                            tempDiv.innerHTML = data.pagination.trim();
                            const newPagination = tempDiv.querySelector('#pagination-container') || 
                                tempDiv.querySelector('.bg-white.px-4.py-3.border-t');
                            if (newPagination) {
                                tableContainer.appendChild(newPagination);
                            }
                        }
                    }
                } else if (paginationContainer) {
                    // Remove pagination if no pages
                    paginationContainer.remove();
                }

                // Update URL without reloading
                const newUrl = `${routeUrl}?${params.toString()}`;
                window.history.pushState({}, '', newUrl);

                // Re-initialize event listeners for checkboxes
                reinitializeCheckboxes();
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                // Request was cancelled, ignore
                return;
            }
            console.error('Error applying filters:', error);
        } finally {
            hideLoadingState();
            currentRequest = null;
        }
    }

    function showLoadingState() {
        const tbody = document.getElementById('customers-table-body');
        if (tbody) {
            tbody.style.opacity = '0.5';
            tbody.style.pointerEvents = 'none';
        }
    }

    function hideLoadingState() {
        const tbody = document.getElementById('customers-table-body');
        if (tbody) {
            tbody.style.opacity = '1';
            tbody.style.pointerEvents = 'auto';
        }
    }

    function reinitializeCheckboxes() {
        // Re-attach event listeners to checkboxes after table update
        const checkboxes = document.querySelectorAll('.customer-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (typeof updateSelectedCustomers === 'function') {
                    updateSelectedCustomers();
                }
            });
        });

        // Re-attach select all checkbox
        const selectAll = document.getElementById('select-all');
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                if (typeof toggleSelectAll === 'function') {
                    toggleSelectAll();
                }
            });
        }

    }

    // Handle pagination clicks (delegated event listener)
    document.addEventListener('click', function(e) {
        const paginationLink = e.target.closest('a[href*="page="], .pagination a, .pagination button');
        if (paginationLink && paginationLink.href) {
            e.preventDefault();
            const url = new URL(paginationLink.href);
            const page = url.searchParams.get('page') || 1;
            applyFilters(parseInt(page));
        }
    });

    // Clear all filters function
    function clearAllFilters() {
        const filterForm = document.getElementById('filterForm');
        if (!filterForm) return;

        // Clear all filter inputs
        const searchInput = document.getElementById('search');
        const statusSelect = document.getElementById('status');
        const dateFromInput = document.getElementById('date_from');
        const dateToInput = document.getElementById('date_to');
        const searchClearBtn = document.getElementById('searchClearBtn');

        if (searchInput) {
            searchInput.value = '';
            if (searchClearBtn) searchClearBtn.classList.add('hidden');
        }
        if (statusSelect) {
            statusSelect.value = '';
        }
        if (dateFromInput) {
            dateFromInput.value = '';
        }
        if (dateToInput) {
            dateToInput.value = '';
        }

        // Apply filters immediately (no debounce)
        clearTimeout(filterTimeout);
        applyFilters(1);
    }

    // Export functions for global access
    window.applyCustomerFilters = applyFilters;
    window.clearAllFilters = clearAllFilters;
})();

