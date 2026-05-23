document.addEventListener('DOMContentLoaded', function () {
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const sidebarClose = document.getElementById('sidebar-close');

    if (mobileMenuButton && sidebar && overlay) {
        mobileMenuButton.addEventListener('click', function () {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });
    }

    // Close sidebar when clicking overlay
    if (overlay && sidebar) {
        overlay.addEventListener('click', function () {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    }

    // Close sidebar on mobile when close button is clicked
    if (sidebarClose && sidebar && overlay) {
        sidebarClose.addEventListener('click', function () {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    }

    // Submenu toggles are handled by sidebar.js to avoid conflicts
});

// Bug Report functionality is now handled by bug-report.js