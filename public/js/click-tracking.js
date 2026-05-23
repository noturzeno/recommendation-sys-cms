/**
 * Click Tracking JavaScript
 * Tracks user interactions for marketing analytics
 */

class ClickTracker {
    constructor() {
        this.apiBaseUrl = '/api/click-tracking';
        this.sessionId = this.generateSessionId();
        this.init();
    }

    /**
     * Initialize click tracking
     */
    init() {
        this.trackCourseClicks();
        this.trackTimeslotClicks();
        this.trackVendorClicks();
        this.trackFilterClicks();
        this.trackPageViews();
    }

    /**
     * Generate a unique session ID
     */
    generateSessionId() {
        return 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    }

    /**
     * Track course-related clicks
     */
    trackCourseClicks() {
        // Track course card clicks
        document.addEventListener('click', (e) => {
            const courseCard = e.target.closest('.course-card, [data-course-id]');
            if (courseCard) {
                const courseId = courseCard.dataset.courseId || courseCard.querySelector('[data-course-id]')?.dataset.courseId;
                const courseName = courseCard.querySelector('h3, .course-title')?.textContent?.trim();
                
                if (courseId) {
                    this.recordCourseClick({
                        course_id: courseId,
                        element_type: 'course_card',
                        element_name: courseName,
                        metadata: {
                            position: this.getElementPosition(courseCard),
                            viewport: this.getViewportInfo()
                        }
                    });
                }
            }

            // Track course title clicks
            const courseTitle = e.target.closest('a[href*="/courses/"]');
            if (courseTitle && courseTitle.href.includes('/courses/')) {
                const courseId = this.extractCourseIdFromUrl(courseTitle.href);
                if (courseId) {
                    this.recordCourseClick({
                        course_id: courseId,
                        element_type: 'course_title',
                        element_name: courseTitle.textContent?.trim(),
                        metadata: {
                            url: courseTitle.href,
                            viewport: this.getViewportInfo()
                        }
                    });
                }
            }

            // Track course image clicks
            const courseImage = e.target.closest('img[src*="course"], .course-image img');
            if (courseImage) {
                const courseCard = courseImage.closest('.course-card, [data-course-id]');
                const courseId = courseCard?.dataset.courseId;
                if (courseId) {
                    this.recordCourseClick({
                        course_id: courseId,
                        element_type: 'course_image',
                        element_name: courseImage.alt || 'Course Image',
                        metadata: {
                            image_src: courseImage.src,
                            viewport: this.getViewportInfo()
                        }
                    });
                }
            }

            // Track course price clicks
            const coursePrice = e.target.closest('.course-price, .price, [data-price]');
            if (coursePrice) {
                const courseCard = coursePrice.closest('.course-card, [data-course-id]');
                const courseId = courseCard?.dataset.courseId;
                if (courseId) {
                    this.recordCourseClick({
                        course_id: courseId,
                        element_type: 'course_price',
                        element_name: coursePrice.textContent?.trim(),
                        metadata: {
                            price_value: coursePrice.dataset.price || coursePrice.textContent?.trim(),
                            viewport: this.getViewportInfo()
                        }
                    });
                }
            }
        });
    }

    /**
     * Track timeslot clicks
     */
    trackTimeslotClicks() {
        document.addEventListener('click', (e) => {
            const timeslotElement = e.target.closest('[data-timeslot-id], .timeslot, .course-timeslot');
            if (timeslotElement) {
                const timeslotId = timeslotElement.dataset.timeslotId;
                const courseId = timeslotElement.dataset.courseId || timeslotElement.closest('[data-course-id]')?.dataset.courseId;
                
                if (timeslotId) {
                    this.recordTimeslotClick({
                        timeslot_id: timeslotId,
                        course_id: courseId,
                        metadata: {
                            timeslot_text: timeslotElement.textContent?.trim(),
                            day_of_week: timeslotElement.dataset.dayOfWeek,
                            age_group: timeslotElement.dataset.ageGroup,
                            viewport: this.getViewportInfo()
                        }
                    });
                }
            }
        });
    }

    /**
     * Track vendor clicks
     */
    trackVendorClicks() {
        document.addEventListener('click', (e) => {
            const vendorElement = e.target.closest('[data-vendor-id], .vendor-name, .vendor-info');
            if (vendorElement) {
                const vendorId = vendorElement.dataset.vendorId;
                const elementType = vendorElement.classList.contains('vendor-name') ? 'vendor_name' : 'vendor_info';
                
                if (vendorId) {
                    this.recordVendorClick({
                        vendor_id: vendorId,
                        element_type: elementType,
                        metadata: {
                            vendor_name: vendorElement.textContent?.trim(),
                            viewport: this.getViewportInfo()
                        }
                    });
                }
            }
        });
    }

    /**
     * Track filter option clicks
     */
    trackFilterClicks() {
        document.addEventListener('click', (e) => {
            const filterElement = e.target.closest('[data-filter-type], .filter-option, .search-filter');
            if (filterElement) {
                const filterType = filterElement.dataset.filterType || this.detectFilterType(filterElement);
                const filterValue = filterElement.dataset.filterValue || filterElement.value || filterElement.textContent?.trim();
                
                if (filterType && filterValue) {
                    this.recordFilterClick({
                        filter_type: filterType,
                        filter_value: filterValue,
                        metadata: {
                            filter_text: filterElement.textContent?.trim(),
                            filter_position: this.getElementPosition(filterElement),
                            all_filters: this.getAllActiveFilters(),
                            viewport: this.getViewportInfo()
                        }
                    });
                }
            }
        });

        // Track form submissions with filters
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (form.classList.contains('search-form') || form.querySelector('[data-filter-type]')) {
                const formData = new FormData(form);
                const filters = {};
                
                for (let [key, value] of formData.entries()) {
                    if (value && key !== '_token') {
                        filters[key] = value;
                    }
                }

                if (Object.keys(filters).length > 0) {
                    this.recordFilterClick({
                        filter_type: 'form_submission',
                        filter_value: 'search_submitted',
                        metadata: {
                            filters: filters,
                            form_action: form.action,
                            viewport: this.getViewportInfo()
                        }
                    });
                }
            }
        });
    }

    /**
     * Track page views
     */
    trackPageViews() {
        // Track initial page load
        this.recordPageView();
        
        // Track navigation (for SPA-like behavior)
        window.addEventListener('popstate', () => {
            this.recordPageView();
        });
    }

    /**
     * Record a course click
     */
    async recordCourseClick(data) {
        try {
            await this.sendRequest('/course', data);
        } catch (error) {
            console.warn('Failed to record course click:', error);
        }
    }

    /**
     * Record a timeslot click
     */
    async recordTimeslotClick(data) {
        try {
            await this.sendRequest('/timeslot', data);
        } catch (error) {
            console.warn('Failed to record timeslot click:', error);
        }
    }

    /**
     * Record a vendor click
     */
    async recordVendorClick(data) {
        try {
            await this.sendRequest('/vendor', data);
        } catch (error) {
            console.warn('Failed to record vendor click:', error);
        }
    }

    /**
     * Record a filter click
     */
    async recordFilterClick(data) {
        try {
            await this.sendRequest('/filter', data);
        } catch (error) {
            console.warn('Failed to record filter click:', error);
        }
    }

    /**
     * Record a page view
     */
    async recordPageView() {
        try {
            await this.sendRequest('/page-view', {
                page_url: window.location.href,
                page_title: document.title,
                referrer: document.referrer,
                metadata: {
                    viewport: this.getViewportInfo(),
                    user_agent: navigator.userAgent,
                    timestamp: new Date().toISOString()
                }
            });
        } catch (error) {
            console.warn('Failed to record page view:', error);
        }
    }

    /**
     * Send request to API
     */
    async sendRequest(endpoint, data) {
        const response = await fetch(`${this.apiBaseUrl}${endpoint}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({
                ...data,
                session_id: this.sessionId,
                page_url: window.location.href,
                referrer_url: document.referrer,
                user_agent: navigator.userAgent,
                clicked_at: new Date().toISOString()
            })
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        return await response.json();
    }

    /**
     * Extract course ID from URL
     */
    extractCourseIdFromUrl(url) {
        const match = url.match(/\/courses\/([^\/]+)/);
        return match ? match[1] : null;
    }

    /**
     * Detect filter type from element
     */
    detectFilterType(element) {
        if (element.name) {
            return element.name;
        }
        if (element.classList.contains('category-filter')) return 'category';
        if (element.classList.contains('price-filter')) return 'price_range';
        if (element.classList.contains('location-filter')) return 'location';
        if (element.classList.contains('age-filter')) return 'age_range';
        if (element.classList.contains('day-filter')) return 'days_of_week';
        return 'unknown';
    }

    /**
     * Get element position in viewport
     */
    getElementPosition(element) {
        const rect = element.getBoundingClientRect();
        return {
            top: rect.top,
            left: rect.left,
            width: rect.width,
            height: rect.height,
            visible: rect.top >= 0 && rect.left >= 0 && rect.bottom <= window.innerHeight && rect.right <= window.innerWidth
        };
    }

    /**
     * Get viewport information
     */
    getViewportInfo() {
        return {
            width: window.innerWidth,
            height: window.innerHeight,
            scroll_x: window.scrollX,
            scroll_y: window.scrollY
        };
    }

    /**
     * Get all active filters
     */
    getAllActiveFilters() {
        const filters = {};
        const form = document.querySelector('form[method="GET"]');
        
        if (form) {
            const formData = new FormData(form);
            for (let [key, value] of formData.entries()) {
                if (value && key !== '_token') {
                    filters[key] = value;
                }
            }
        }
        
        return filters;
    }
}

// Initialize click tracking when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.clickTracker = new ClickTracker();
});

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = ClickTracker;
}
