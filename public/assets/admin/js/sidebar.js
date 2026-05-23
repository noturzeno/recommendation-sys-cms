class SidebarToggle {
    constructor() {
        this.sidebar = document.getElementById("admin-sidebar");
        this.contentArea = document.querySelector(".content-shift");
        this.mobileToggleBtn = document.getElementById("sidebar-toggle");
        this.desktopToggleBtn = document.getElementById(
            "desktop-sidebar-toggle"
        );
        this.mobileMenuBtn = document.getElementById("mobile-menu-button");
        this.sidebarCloseBtn = document.getElementById("sidebar-close");
        this.overlay = document.getElementById("sidebar-overlay");

        this.isCollapsed = this.getSavedState();
        this.isMobile = window.innerWidth < 1024;

        this.init();
    }

    init() {
        this.bindEvents();
        this.applyInitialState();
        this.addTooltips();
        this.scrollToActiveItem();
        // updateActiveStates() removed - server-side handles active states

        // Handle window resize
        window.addEventListener("resize", () => {
            const wasMobile = this.isMobile;
            this.isMobile = window.innerWidth < 1024;

            if (wasMobile !== this.isMobile) {
                this.handleResponsiveChange();
            }
        });
    }

    bindEvents() {
        // Desktop toggle
        if (this.desktopToggleBtn) {
            this.desktopToggleBtn.addEventListener("click", () => {
                this.toggleSidebar();
            });
        }

        // Mobile toggle
        if (this.mobileToggleBtn) {
            this.mobileToggleBtn.addEventListener("click", () => {
                this.toggleMobileSidebar();
            });
        }

        // Mobile menu button (existing)
        if (this.mobileMenuBtn) {
            this.mobileMenuBtn.addEventListener("click", () => {
                this.showMobileSidebar();
            });
        }

        // Close button
        if (this.sidebarCloseBtn) {
            this.sidebarCloseBtn.addEventListener("click", () => {
                this.hideMobileSidebar();
            });
        }

        // Overlay click
        if (this.overlay) {
            this.overlay.addEventListener("click", () => {
                this.hideMobileSidebar();
            });
        }

        // Submenu toggles
        this.bindSubmenuToggles();

        // Keyboard shortcuts
        this.bindKeyboardShortcuts();
    }

    bindKeyboardShortcuts() {
        document.addEventListener("keydown", (e) => {
            // Check if Ctrl+B (Windows/Linux) or Cmd+B (Mac) is pressed
            const isCtrlB = (e.ctrlKey || e.metaKey) && e.key === "b";
            
            // Don't trigger if user is typing in an input field, textarea, or contenteditable element
            const isInputFocused = 
                document.activeElement?.tagName === "INPUT" ||
                document.activeElement?.tagName === "TEXTAREA" ||
                document.activeElement?.contentEditable === "true";
            
            if (isCtrlB && !isInputFocused) {
                e.preventDefault();
                this.toggleSidebar();
            }
        });
    }

    bindSubmenuToggles() {
        const submenuToggles = document.querySelectorAll(".submenu-toggle");
        submenuToggles.forEach((toggle) => {
            toggle.addEventListener("click", (e) => {
                e.preventDefault();

                const submenu = toggle.nextElementSibling;
                const icon = toggle.querySelector(".submenu-icon");

                if (submenu) {
                    // Check if the submenu is currently hidden
                    const isCurrentlyHidden = submenu.classList.contains("hidden");
                    
                    // If opening a submenu, close all other submenus first
                    if (isCurrentlyHidden) {
                        this.closeAllSubmenus();
                    }

                    // Add smooth transition classes
                    submenu.style.transition = "all 0.4s cubic-bezier(0.4, 0, 0.2, 1)";
                    
                    // Toggle submenu visibility with smooth animation
                    if (isCurrentlyHidden) {
                        submenu.classList.remove("hidden");
                        // Force reflow to ensure the transition starts from the hidden state
                        submenu.offsetHeight;
                        submenu.style.maxHeight = "500px";
                        submenu.style.opacity = "1";
                        submenu.style.transform = "scaleY(1)";
                        
                        // Scroll to active item in the opened submenu
                        setTimeout(() => {
                            this.scrollToActiveItemInSubmenu(submenu);
                        }, 100);
                    } else {
                        submenu.style.maxHeight = "0";
                        submenu.style.opacity = "0";
                        submenu.style.transform = "scaleY(0)";
                        // Add hidden class after transition completes
                        setTimeout(() => {
                            submenu.classList.add("hidden");
                        }, 400);
                    }

                    // Update icon rotation with smooth transition
                    if (icon) {
                        icon.style.transition = "transform 0.4s cubic-bezier(0.4, 0, 0.2, 1)";
                        icon.style.transform = isCurrentlyHidden
                            ? "rotate(180deg)"
                            : "rotate(0deg)";
                    }

                    // For collapsed sidebar, show submenu as a dropdown/popup
                    if (!this.isMobile && this.isCollapsed) {
                        this.showCollapsedSubmenu(toggle, submenu);
                    }
                }
            });
        });
    }

    toggleSidebar() {
        if (this.isMobile) {
            this.toggleMobileSidebar();
            return;
        }

        this.isCollapsed = !this.isCollapsed;
        this.applySidebarState();
        this.saveState();
    }

    toggleMobileSidebar() {
        const isVisible = !this.sidebar.classList.contains("-translate-x-full");

        if (isVisible) {
            this.hideMobileSidebar();
        } else {
            this.showMobileSidebar();
        }
    }

    showMobileSidebar() {
        this.sidebar.classList.remove("-translate-x-full");
        this.overlay.classList.remove("hidden");
        document.body.style.overflow = "hidden";
    }

    hideMobileSidebar() {
        this.sidebar.classList.add("-translate-x-full");
        this.overlay.classList.add("hidden");
        document.body.style.overflow = "";
    }

    applySidebarState() {
        if (this.isMobile) {
            // Mobile behavior - don't apply collapsed state
            this.sidebar.classList.remove("sidebar-collapsed");
            this.contentArea.classList.remove("sidebar-collapsed");
            return;
        }

        // Desktop behavior
        if (this.isCollapsed) {
            this.sidebar.classList.add("sidebar-collapsed");
            this.contentArea.classList.add("sidebar-collapsed");

            if (this.desktopToggleBtn) {
                this.desktopToggleBtn.classList.add("collapsed");
                const icon = this.desktopToggleBtn.querySelector(
                    ".sidebar-toggle-icon"
                );
                if (icon) {
                    icon.classList.add("rotated");
                }
            }

            // Don't close submenus when collapsing - they should be accessible via popup
        } else {
            this.sidebar.classList.remove("sidebar-collapsed");
            this.contentArea.classList.remove("sidebar-collapsed");

            if (this.desktopToggleBtn) {
                this.desktopToggleBtn.classList.remove("collapsed");
                const icon = this.desktopToggleBtn.querySelector(
                    ".sidebar-toggle-icon"
                );
                if (icon) {
                    icon.classList.remove("rotated");
                }
            }
        }

        // Refresh tooltips after state change
        setTimeout(() => {
            this.refreshTooltips();
            // Scroll to active item after state change
            this.scrollToActiveItem();
        }, 100);
    }

    refreshTooltips() {
        const sidebarLinks = document.querySelectorAll(".sidebar-link");
        sidebarLinks.forEach((link) => {
            this.enhanceTooltipBehavior(link);
        });
    }

    showCollapsedSubmenu(toggle, submenu) {
        // Remove any existing collapsed submenu
        const existingCollapsed = document.querySelector(".collapsed-submenu");
        if (existingCollapsed) {
            existingCollapsed.remove();
        }

        // Create a popup version of the submenu
        const popup = document.createElement("div");
        popup.className = "collapsed-submenu";
        popup.style.cssText = `
            position: fixed;
            left: 80px;
            top: ${toggle.getBoundingClientRect().top}px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            z-index: 1000;
            min-width: 200px;
            padding: 8px 0;
        `;

        // Copy submenu content
        const submenuLinks = submenu.querySelectorAll(".sidebar-link");
        submenuLinks.forEach((link) => {
            const clonedLink = link.cloneNode(true);
            clonedLink.style.cssText = `
                display: block;
                padding: 8px 16px;
                color: #374151;
                text-decoration: none;
                border-radius: 4px;
                margin: 2px 8px;
                transition: background-color 0.2s;
            `;

            // Add hover effect
            clonedLink.addEventListener("mouseenter", () => {
                clonedLink.style.backgroundColor = "#f3f4f6";
            });
            clonedLink.addEventListener("mouseleave", () => {
                clonedLink.style.backgroundColor = "transparent";
            });

            popup.appendChild(clonedLink);
        });

        document.body.appendChild(popup);

        // Close popup when clicking outside
        const closePopup = (e) => {
            if (!popup.contains(e.target) && !toggle.contains(e.target)) {
                popup.remove();
                document.removeEventListener("click", closePopup);
            }
        };

        setTimeout(() => {
            document.addEventListener("click", closePopup);
        }, 100);
    }

    closeAllSubmenus() {
        const submenus = document.querySelectorAll(".submenu");
        const submenuIcons = document.querySelectorAll(".submenu-icon");

        submenus.forEach((submenu) => {
            if (!submenu.classList.contains("hidden")) {
                // Add smooth transition
                submenu.style.transition = "all 0.4s cubic-bezier(0.4, 0, 0.2, 1)";
                submenu.style.maxHeight = "0";
                submenu.style.opacity = "0";
                submenu.style.transform = "scaleY(0)";
                
                // Add hidden class after transition completes
                setTimeout(() => {
                    submenu.classList.add("hidden");
                }, 400);
            }
        });

        submenuIcons.forEach((icon) => {
            icon.style.transition = "transform 0.4s cubic-bezier(0.4, 0, 0.2, 1)";
            icon.style.transform = "rotate(0deg)";
        });

        // Also close any collapsed submenu popups
        const collapsedSubmenus =
            document.querySelectorAll(".collapsed-submenu");
        collapsedSubmenus.forEach((popup) => popup.remove());
    }

    applyInitialState() {
        if (this.isMobile) {
            // Mobile: sidebar hidden by default
            this.sidebar.classList.add("-translate-x-full");
            this.overlay.classList.add("hidden");
        } else {
            // Desktop: apply saved state
            this.applySidebarState();
        }
    }

    handleResponsiveChange() {
        if (this.isMobile) {
            // Switching to mobile
            this.sidebar.classList.remove("sidebar-collapsed");
            this.contentArea.classList.remove("sidebar-collapsed");
            this.sidebar.classList.add("-translate-x-full");
            this.overlay.classList.add("hidden");
        } else {
            // Switching to desktop
            this.sidebar.classList.remove("-translate-x-full");
            this.overlay.classList.add("hidden");
            document.body.style.overflow = "";
            this.applySidebarState();
        }
    }

    addTooltips() {
        const sidebarLinks = document.querySelectorAll(".sidebar-link");

        sidebarLinks.forEach((link) => {
            const textElement = link.querySelector(".sidebar-text");
            const existingTooltip = link.querySelector(".sidebar-tooltip");

            if (textElement && !existingTooltip) {
                const tooltip = document.createElement("div");
                tooltip.className = "sidebar-tooltip";
                tooltip.textContent = textElement.textContent.trim();
                link.style.position = "relative";
                link.appendChild(tooltip);
            }

            // Enhanced tooltip functionality for collapsed state
            this.enhanceTooltipBehavior(link);
        });

        // Add tooltip functionality to contact support button
        const contactSupportBtn = document.querySelector('.sidebar-collapsed-content .sidebar-link');
        if (contactSupportBtn) {
            this.enhanceTooltipBehavior(contactSupportBtn);
        }
    }

    enhanceTooltipBehavior(link) {
        let tooltipTimeout;

        link.addEventListener("mouseenter", () => {
            if (this.isCollapsed && !this.isMobile) {
                tooltipTimeout = setTimeout(() => {
                    const tooltip = link.querySelector(".sidebar-tooltip");
                    if (tooltip) {
                        tooltip.style.opacity = "1";
                        tooltip.style.visibility = "visible";
                        tooltip.style.transform =
                            "translateY(-50%) translateX(5px)";
                    }
                }, 300); // Delay for better UX
            }
        });

        link.addEventListener("mouseleave", () => {
            clearTimeout(tooltipTimeout);
            const tooltip = link.querySelector(".sidebar-tooltip");
            if (tooltip) {
                tooltip.style.opacity = "0";
                tooltip.style.visibility = "hidden";
                tooltip.style.transform = "translateY(-50%) translateX(10px)";
            }
        });
    }

    updateActiveStates() {
        // Don't override server-side active states
        // The server-side Blade template already handles active states correctly
        // This method is kept for potential future enhancements but doesn't interfere
        return;
    }

    getSavedState() {
        const saved = localStorage.getItem("admin-sidebar-collapsed");
        return saved === "true";
    }

    saveState() {
        localStorage.setItem(
            "admin-sidebar-collapsed",
            this.isCollapsed.toString()
        );
    }

    scrollToActiveItem() {
        // Find the active menu item or submenu
        const activeItem = document.querySelector('.sidebar-link.active, .submenu-toggle.active');
        
        if (activeItem) {
            this.scrollToElement(activeItem);
        } else {
            // If no direct active item, look for active submenu items
            const activeSubmenuItem = document.querySelector('.submenu .sidebar-link.active');
            if (activeSubmenuItem) {
                // First scroll to the parent submenu toggle
                const parentSubmenu = activeSubmenuItem.closest('.submenu');
                const parentToggle = parentSubmenu ? parentSubmenu.previousElementSibling : null;
                
                if (parentToggle) {
                    this.scrollToElement(parentToggle);
                }
            }
        }
    }

    scrollToActiveItemInSubmenu(submenu) {
        const activeItem = submenu.querySelector('.sidebar-link.active');
        if (activeItem) {
            this.scrollToElement(activeItem);
        }
    }

    scrollToElement(element) {
        if (!element || !this.sidebar) return;

        const sidebar = this.sidebar;
        const nav = sidebar.querySelector('.sidebar-scroll');
        
        if (!nav) return;

        const elementRect = element.getBoundingClientRect();
        const navRect = nav.getBoundingClientRect();
        const sidebarRect = sidebar.getBoundingClientRect();

        // Check if element is visible within the sidebar
        const isVisible = elementRect.top >= sidebarRect.top && 
                         elementRect.bottom <= sidebarRect.bottom;

        if (!isVisible) {
            // Calculate the scroll position needed to center the element
            const elementTop = element.offsetTop;
            const elementHeight = element.offsetHeight;
            const navHeight = nav.clientHeight;
            
            // Center the element in the visible area
            const scrollTop = elementTop - (navHeight / 2) + (elementHeight / 2);
            
            // Smooth scroll to the calculated position
            nav.scrollTo({
                top: Math.max(0, scrollTop),
                behavior: 'smooth'
            });
        }
    }
}

// Initialize sidebar toggle when DOM is loaded
document.addEventListener("DOMContentLoaded", () => {
    window.sidebarToggle = new SidebarToggle();
});

// Handle page navigation (for SPAs or dynamic content)
window.addEventListener("popstate", () => {
    // Reinitialize if needed
    setTimeout(() => {
        if (!window.sidebarToggle) {
            window.sidebarToggle = new SidebarToggle();
        } else {
            // Scroll to active item on page navigation
            window.sidebarToggle.scrollToActiveItem();
        }
    }, 100);
});

// Handle page load to ensure active item is visible
window.addEventListener("load", () => {
    setTimeout(() => {
        if (window.sidebarToggle) {
            window.sidebarToggle.scrollToActiveItem();
        }
    }, 200);
});
