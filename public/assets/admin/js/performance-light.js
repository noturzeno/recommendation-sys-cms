/**
 * Lightweight Performance Optimization Script
 * Essential performance improvements only
 */

// Optimize font loading
function optimizeFontLoading() {
    // Preload critical fonts only
    const fontLink = document.createElement('link');
    fontLink.rel = 'preload';
    fontLink.as = 'style';
    fontLink.href = 'https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700';
    fontLink.onload = function() {
        this.onload = null;
        this.rel = 'stylesheet';
    };
    document.head.appendChild(fontLink);
}

// Debounce function for performance
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Optimize scroll events
function optimizeScrollEvents() {
    const scrollHandler = debounce(() => {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        const header = document.querySelector('header');
        if (header) {
            header.classList.toggle('scrolled', scrollTop > 100);
        }
    }, 16);

    window.addEventListener('scroll', scrollHandler, { passive: true });
}

// Initialize essential optimizations
document.addEventListener('DOMContentLoaded', function() {
    optimizeFontLoading();
    optimizeScrollEvents();
});

// Service Worker registration for caching
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(registration => {
                // Service worker registered successfully
            })
            .catch(registrationError => {
                // Service worker registration failed
            });
    });
}
