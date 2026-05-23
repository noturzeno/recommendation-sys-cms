/**
 * Course Search and Filter Functionality
 * This file contains all JavaScript functionality for the course search page
 */

// Global configuration object to be set by the Blade template
window.CourseSearchConfig = window.CourseSearchConfig || {};

// Custom Dropdown Functionality
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all custom dropdowns
    const dropdowns = document.querySelectorAll('.custom-dropdown');

    dropdowns.forEach(dropdown => {
        const button = dropdown.querySelector('.dropdown-button');
        const menu = dropdown.querySelector('.dropdown-menu');
        const options = dropdown.querySelectorAll('.dropdown-option');
        const hiddenInput = dropdown.querySelector('input[type="hidden"]');
        const searchInput = dropdown.querySelector('.search-input');
        const dropdownText = button.querySelector('.dropdown-text');
        const placeholder = button.getAttribute('data-placeholder');

        // Toggle dropdown
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            // Close other dropdowns
            dropdowns.forEach(otherDropdown => {
                if (otherDropdown !== dropdown) {
                    otherDropdown.querySelector('.dropdown-menu').classList.remove('show');
                    otherDropdown.querySelector('.dropdown-button').classList.remove('open');
                }
            });

            // Toggle current dropdown
            menu.classList.toggle('show');
            button.classList.toggle('open');

            // Focus search input if dropdown is opened
            if (menu.classList.contains('show') && searchInput) {
                setTimeout(() => searchInput.focus(), 100);
            }
        });

        // Handle option selection
        options.forEach(option => {
            option.addEventListener('click', function() {
                const value = this.getAttribute('data-value');
                const text = this.textContent.trim();

                // Update hidden input
                hiddenInput.value = value;

                // Update button text
                dropdownText.textContent = value ? text : placeholder;

                // Update selected state
                options.forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');

                // Close dropdown
                menu.classList.remove('show');
                button.classList.remove('open');

                // Clear search
                if (searchInput) {
                    searchInput.value = '';
                    options.forEach(opt => opt.classList.remove('hidden'));
                }
            });
        });

        // Handle search functionality
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();

                options.forEach(option => {
                    const text = option.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        option.classList.remove('hidden');
                    } else {
                        option.classList.add('hidden');
                    }
                });
            });

            // Prevent dropdown from closing when clicking search input
            searchInput.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }

        // Set initial selected state
        const currentValue = hiddenInput.value;
        if (currentValue) {
            const selectedOption = dropdown.querySelector(`[data-value="${currentValue}"]`);
            if (selectedOption) {
                selectedOption.classList.add('selected');
            }
        }
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function() {
        dropdowns.forEach(dropdown => {
            const menu = dropdown.querySelector('.dropdown-menu');
            const button = dropdown.querySelector('.dropdown-button');
            menu.classList.remove('show');
            button.classList.remove('open');
        });
    });
});

// jQuery-based functionality
$(document).ready(function() {
    let currentPage = 1;
    let isLoading = false;

    // Get configuration from global object
    const config = window.CourseSearchConfig || {};
    const searchUrl = config.searchUrl || '/api/search';
    const indexUrl = config.indexUrl || '/';
    const locale = config.locale || 'en';
    const translations = config.translations || {};

    // Helper function to get translation
    function __(key, fallback = key) {
        return translations[key] || fallback;
    }

    // Handle form submission
    $('#searchForm').on('submit', function(e) {
        e.preventDefault();
        performSearch(1);
    });

    // Handle clear filters
    $('#clearFilters').on('click', function(e) {
        e.preventDefault();
        clearAllFilters();
    });

    function performSearch(page = 1) {
        // Collect other_filters checkboxes
        const otherFilters = [];
        $('input[name="other_filters[]"]:checked').each(function() {
            otherFilters.push($(this).val());
        });

        const formData = {
            query: $('#query').val(),
            type: $('#type').val(),
            location: $('#location').val(),
            age_range: $('#age_range').val(),
            price_range: $('#price_range').val(),
            days_of_week: $('#days_of_week').val(),
            rating: $('#rating').val(),
            other_filters: otherFilters,
            page: page
        };

        // Remove empty values to clean up the URL
        Object.keys(formData).forEach(key => {
            if (formData[key] === '' || formData[key] === null ||
                (Array.isArray(formData[key]) && formData[key].length === 0)) {
                delete formData[key];
            }
        });

        // Show loading state
        showLoadingState();

        // Make AJAX request
        $.ajax({
            url: searchUrl,
            method: 'GET',
            data: formData,
            success: function(response) {
                if (response.success) {
                    displayResults(response.data);
                    updateURL(formData);
                    currentPage = page;
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Search Error',
                    text: __('search_error', 'An error occurred while searching. Please try again.'),
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc2626'
                });
            },
            complete: function() {
                hideLoadingState();
            }
        });
    }

    function showLoadingState() {
        $('#searchIcon').addClass('hidden');
        $('#loadingSpinner').removeClass('hidden');
        $('#searchText').text(__('searching', 'Searching...'));
        $('#searchButton').prop('disabled', true);
        isLoading = true;
    }

    function hideLoadingState() {
        $('#searchIcon').removeClass('hidden');
        $('#loadingSpinner').addClass('hidden');
        $('#searchText').text(__('search_courses', 'Search Courses'));
        $('#searchButton').prop('disabled', false);
        isLoading = false;
    }

    function displayResults(data) {
        const { courses, pagination } = data;

        // Show search results section
        $('#searchResults').removeClass('hidden');
        $('#popularCoursesSection').addClass('hidden');

        // Update results count
        $('#resultsCount').text(`${__('found', 'Found')} ${pagination.total} ${__('courses', 'courses')}`);

        // Clear and populate courses grid
        const coursesGrid = $('#coursesGrid');
        coursesGrid.empty();

        if (courses.length === 0) {
            coursesGrid.html(`
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-search text-gray-400 text-4xl mb-4"></i>
                    <h3 class="text-xl font-medium text-gray-900 mb-2">${__('no_courses_found', 'No courses found')}</h3>
                    <p class="text-gray-600">${__('try_adjusting_criteria', 'Try adjusting your search criteria or browse our popular courses below.')}</p>
                </div>
            `);
        } else {
            courses.forEach(course => {
                coursesGrid.append(createCourseCard(course));
            });
        }

        // Update pagination
        updatePagination(pagination);
    }

    function createCourseCard(course) {
        const courseName = locale === 'tc' ?
            (course.course_name_tc || course.course_name_en) :
            (course.course_name_en || course.course_name_tc);
    
        // Generate course show URL using slug
        const courseShowUrl = window.CourseSearchConfig.courseShowUrl ? 
            window.CourseSearchConfig.courseShowUrl.replace(':slug', course.slug) : 
            `/courses/${course.slug}`;
    
        // Generate stars HTML
        const rating = course.average_rating || 0;
        let starsHTML = '';
        for (let i = 1; i <= 5; i++) {
            if (i <= Math.floor(rating)) {
                starsHTML += '<i class="fas fa-star"></i>';
            } else if (i - 0.5 <= rating) {
                starsHTML += '<i class="fas fa-star-half-alt"></i>';
            } else {
                starsHTML += '<i class="far fa-star"></i>';
            }
        }

        // Generate course details
        let courseDetails = '';
        if (course.language) {
            courseDetails += `
                <div class="flex items-center text-gray-600 text-sm">
                    <i class="fas fa-language w-4 mr-2"></i>
                    <span>${course.language}</span>
                </div>
            `;
        }
        if (course.location) {
            courseDetails += `
                <div class="flex items-center text-gray-600 text-sm">
                    <i class="fas fa-map-marker-alt w-4 mr-2"></i>
                    <span>${course.location}</span>
                </div>
            `;
        }
        if (course.duration) {
            courseDetails += `
                <div class="flex items-center text-gray-600 text-sm">
                    <i class="fas fa-clock w-4 mr-2"></i>
                    <span>${course.duration} ${__('hours', 'hours')}</span>
                </div>
            `;
        }
        if (course.age_group) {
            courseDetails += `
                <div class="flex items-center text-gray-600 text-sm">
                    <i class="fas fa-user s w-4 mr-2"></i>
                    <span>${course.age_group}</span>
                </div>
            `;
        }

        // Generate price HTML
        let priceHTML = '';
        if (course.original_price && course.original_price > course.price) {
            priceHTML += `
                <span class="text-gray-400 line-through text-sm mr-2">
                    $${Number(course.original_price).toLocaleString()}
                </span>
            `;
        }
        priceHTML += `
            <span class="text-2xl font-bold text-primary-orange">
                $${Number(course.price).toLocaleString()}
            </span>
        `;

        return `
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <!-- Course Image -->
            <div class="relative">
                <a href="${courseShowUrl}" class="block">
                    <img src="${course.thumbnail_image || '/images/default-course.jpg'}" 
                         alt="${courseName}" 
                         class="w-full h-48 object-cover hover:scale-105 transition-transform duration-300">
                </a>
                ${course.is_featured ? `
                            <div class="absolute top-3 left-3">
                                <span class="bg-yellow-400 text-yellow-900 px-2 py-1 rounded-full text-xs font-medium">
                                    <i class="fas fa-star mr-1"></i>${__('featured', 'Featured')}
                                </span>
                            </div>
                        ` : ''}
                ${course.discount_percentage ? `
                            <div class="absolute top-3 right-3">
                                <span class="bg-red-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                    -${course.discount_percentage}%
                                </span>
                            </div>
                        ` : ''}
            </div>
            
            <!-- Course Content -->
            <div class="p-6">
                <!-- Course Title -->
                <h3 class="font-bold text-lg text-gray-900 mb-2 line-clamp-2">
                    <a href="${courseShowUrl}" class="hover:text-primary-orange transition-colors duration-200">
                        ${courseName}
                    </a>
                </h3>
                
                <!-- Rating -->
                <div class="flex items-center mb-3">
                    <div class="flex text-yellow-400">
                        ${starsHTML}
                    </div>
                    <span class="text-gray-600 text-sm ml-2">
                        (${course.reviews_count || 0} ${__('reviews', 'reviews')})
                    </span>
                </div>
                
                <!-- Course Details -->
                <div class="space-y-2 mb-4">
                    ${courseDetails}
                </div>
                
                <!-- Price and Action -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        ${priceHTML}
                    </div>
                    <a href="${courseShowUrl}" class="bg-primary-orange text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200 text-sm font-medium">
                        ${__('view_details', 'View Details')}
                    </a>
                </div>
            </div>
        </div>
        `;
    }

    function updatePagination(pagination) {
        const paginationContainer = $('#pagination');
        paginationContainer.empty();

        if (pagination.last_page <= 1) return;

        let paginationHTML = '<div class="flex items-center space-x-2">';

        // Previous button
        if (pagination.current_page > 1) {
            paginationHTML += `
                <button class="pagination-btn px-3 py-2 rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50" 
                        data-page="${pagination.current_page - 1}">
                    <i class="fas fa-chevron-left"></i>
                </button>
            `;
        }

        // Page numbers
        const startPage = Math.max(1, pagination.current_page - 2);
        const endPage = Math.min(pagination.last_page, pagination.current_page + 2);

        for (let i = startPage; i <= endPage; i++) {
            const isActive = i === pagination.current_page;
            paginationHTML += `
                <button class="pagination-btn px-3 py-2 rounded-lg ${isActive ? 'bg-primary-orange text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50'}" 
                        data-page="${i}">
                    ${i}
                </button>
            `;
        }

        // Next button
        if (pagination.current_page < pagination.last_page) {
            paginationHTML += `
                <button class="pagination-btn px-3 py-2 rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50" 
                        data-page="${pagination.current_page + 1}">
                    <i class="fas fa-chevron-right"></i>
                </button>
            `;
        }

        paginationHTML += '</div>';
        paginationContainer.html(paginationHTML);

        // Add click handlers for pagination
        $('.pagination-btn').on('click', function() {
            const page = parseInt($(this).data('page'));
            performSearch(page);
        });
    }

    function updateURL(formData) {
        const url = new URL(window.location);

        // Clear existing search params
        ['query', 'type', 'location', 'age_range', 'price_range', 'days_of_week', 'rating', 'other_filters']
        .forEach(param => {
            url.searchParams.delete(param);
        });

        // Add new search params
        Object.keys(formData).forEach(key => {
            if (key === 'other_filters' && Array.isArray(formData[key])) {
                formData[key].forEach(value => {
                    url.searchParams.append('other_filters[]', value);
                });
            } else if (key !== 'page') {
                url.searchParams.set(key, formData[key]);
            }
        });

        window.history.pushState({}, '', url);

        // Show/hide clear filters link
        const hasFilters = Object.keys(formData).some(key =>
            key !== 'page' && formData[key] &&
            !(Array.isArray(formData[key]) && formData[key].length === 0)
        );
        $('#clearFiltersContainer').toggleClass('hidden', !hasFilters);
    }

    function clearAllFilters() {
        // Reset form
        $('#query').val('');
        $('input[name="other_filters[]"]').prop('checked', false);

        // Reset custom dropdowns
        $('.custom-dropdown').each(function() {
            const dropdown = $(this);
            const button = dropdown.find('.dropdown-button');
            const hiddenInput = dropdown.find('input[type="hidden"]');
            const dropdownText = button.find('.dropdown-text');
            const placeholder = button.attr('data-placeholder');

            hiddenInput.val('');
            dropdownText.text(placeholder);
            dropdown.find('.dropdown-option').removeClass('selected');
            dropdown.find('.dropdown-option[data-value=""]').addClass('selected');
        });

        // Hide search results and show popular courses
        $('#searchResults').addClass('hidden');
        $('#popularCoursesSection').removeClass('hidden');
        $('#clearFiltersContainer').addClass('hidden');

        // Update URL
        window.history.pushState({}, '', window.location.pathname);
    }

    // Load more functionality for popular courses
    $('#loadMoreBtn').on('click', function() {
        if (isLoading) return;

        const button = $(this);
        const originalText = button.text();

        isLoading = true;
        button.text(__('loading', 'Loading...')).prop('disabled', true);

        // Get current page from data attribute or start from page 2
        let currentPage = button.data('current-page') || 1;
        let nextPage = currentPage + 1;

        $.ajax({
            url: indexUrl,
            method: 'GET',
            data: {
                ajax: 1,
                page: nextPage
            },
            success: function(response) {
                if (response.success && response.courses.length > 0) {
                    // Append new courses to the grid
                    const coursesGrid = $('#popularCoursesSection .grid');

                    response.courses.forEach(function(course) {
                        const courseHtml = createPopularCourseCard(course);
                        coursesGrid.append(courseHtml);
                    });

                    // Update current page
                    button.data('current-page', nextPage);

                    // Hide button if no more pages
                    if (!response.hasMorePages) {
                        button.hide();
                    }
                } else {
                    button.hide();
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Load Error',
                    text: __('load_more_error', 'Error loading more courses. Please try again.'),
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc2626'
                });
            },
            complete: function() {
                isLoading = false;
                button.text(originalText).prop('disabled', false);
            }
        });
    });

    // Helper function to create popular course card HTML
    function createPopularCourseCard(course) {
        const rating = course.average_rating || 0;
        const reviewCount = course.reviews_count || 0;
        const price = course.discounted_price || course.price;
        const originalPrice = course.discounted_price ? course.price : null;

        // Create star rating HTML
        let starsHtml = '';
        for (let i = 1; i <= 5; i++) {
            if (i <= rating) {
                starsHtml += '<i class="fas fa-star text-yellow-400"></i>';
            } else {
                starsHtml += '<i class="far fa-star text-gray-300"></i>';
            }
        }

        // Format price
        let priceHtml = `<span class="text-2xl font-bold text-primary-orange">$${price}</span>`;
        if (originalPrice) {
            priceHtml += `<span class="text-lg text-gray-500 line-through ml-2">$${originalPrice}</span>`;
        }

        return `
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="relative">
                    <img src="${course.primary_image || '/images/default-course.jpg'}" 
                         alt="${course.course_name_en}" 
                         class="w-full h-48 object-cover">
                    ${course.discount ? `<div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                ${course.discount.discount_percentage}% OFF
                            </div>` : ''}
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2 line-clamp-2">
                        ${course.course_name_en}
                    </h3>
                    <div class="flex items-center mb-3">
                        <div class="flex items-center mr-2">
                            ${starsHtml}
                        </div>
                        <span class="text-sm text-gray-600">(${reviewCount})</span>
                    </div>
                    <div class="text-sm text-gray-600 mb-4 line-clamp-2">
                        ${course.description_en || ''}
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            ${priceHtml}
                            <span class="text-sm text-gray-500">
                                ${course.vendor ? course.vendor.vendor_name : ''}
                            </span>
                        </div>
                        <button class="bg-primary-orange text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200 text-sm font-medium">
                            ${__('view_details', 'View Details')}
                        </button>
                    </div>
                </div>
            </div>
        `;
    }
});