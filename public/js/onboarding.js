/**
 * In-App Guidance System
 * Interactive walkthroughs, coachmarks, and contextual tooltips
 */

class OnboardingSystem {
    constructor(options = {}) {
        this.options = {
            apiUrl: '/api/onboarding',
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
            theme: 'default',
            animation: true,
            ...options
        };
        
        this.currentFlow = null;
        this.currentStep = null;
        this.stepIndex = 0;
        this.isActive = false;
        this.overlay = null;
        this.tooltip = null;
        this.modal = null;
        
        this.init();
    }

    init() {
        this.createStyles();
        this.bindEvents();
    }

    /**
     * Start an onboarding flow
     */
    async startFlow(flowName = 'default', startStep = 0) {
        try {
            // Use hardcoded flow configuration for now
            const flowConfig = this.getFlowConfig(flowName);
            
            if (!flowConfig) {
                console.warn('Onboarding flow not available:', flowName);
                return false;
            }

            this.currentFlow = flowConfig;
            this.stepIndex = Math.max(0, startStep); // Ensure startStep is not negative
            this.isActive = true;

            console.log(`Starting onboarding flow '${flowName}' from step ${this.stepIndex}`);

            // Clear any stale tour chrome from a previous session / interrupted flow
            this.clearSidebarTourArtifacts();
            document.querySelectorAll('#admin-sidebar .onboarding-highlight').forEach((el) => {
                el.classList.remove('onboarding-highlight', 'onboarding-pulse');
            });

            // Show the step to start from
            await this.showStep(this.stepIndex);
            
            return true;
        } catch (error) {
            console.error('Error starting onboarding flow:', error);
            return false;
        }
    }

    /**
     * Get flow configuration (hardcoded for now)
     */
    getFlowConfig(flowName) {
        const flows = {
            default: {
                version: "1.0",
                name: "Default Onboarding",
                steps: [
                    {
                        id: "welcome",
                        title: "Welcome to Keystone!",
                        description:
                            "Let's take a quick tour to help you get started.",
                        type: "modal",
                        target: null,
                        position: "center",
                    },
                    {
                        id: "dashboard_overview",
                        title: "Dashboard Overview",
                        description:
                            "This is your main dashboard where you can see all important information.",
                        type: "tooltip",
                        target: ".dashboard-header",
                        position: "bottom",
                    },
                    {
                        id: "navigation_menu",
                        title: "Navigation Menu",
                        description:
                            "Use this menu to navigate between different sections of the platform.",
                        type: "tooltip",
                        target: ".sidebar-nav",
                        position: "right",
                    },
                    {
                        id: "user_profile",
                        title: "User Profile",
                        description:
                            "Click here to access your profile settings and account information.",
                        type: "tooltip",
                        target: ".user-menu",
                        position: "bottom-left",
                    },
                ],
            },
            admin: {
                version: "1.0",
                name: "Admin Onboarding",
                steps: [
                    {
                        id: "admin_welcome",
                        title: "Admin Dashboard",
                        description:
                            "Welcome to the admin panel. Let's explore the key features.",
                        type: "modal",
                        target: null,
                        position: "center",
                    },
                    {
                        id: "navigation_menu",
                        title: "Navigation Menu",
                        description:
                            "Use this menu to navigate between different sections of the platform.",
                        type: "tooltip",
                        target: ".sidebar-nav",
                        position: "right",
                    },
                    {
                        id: "course_management",
                        title: "Course Management",
                        description:
                            "Manage all courses from this section. Create, edit, and organize your course offerings.",
                        type: "tooltip",
                        target: '[data-onboarding="course-management"]',
                        position: "right",
                    },
                    // Courses submenu items
                    {
                        id: "courses_all",
                        title: "All Courses",
                        description: "Browse and manage all courses here.",
                        type: "tooltip",
                        target: '[data-onboarding="course-management"] .submenu a[href*="/admin/courses"]:not([href*="/categories"]):not([href*="/tags"])',
                        position: "right",
                    },
                    {
                        id: "courses_categories",
                        title: "Course Categories",
                        description: "Organize courses into categories.",
                        type: "tooltip",
                        target: '[data-onboarding="course-management"] .submenu a[href*="/courses/categories"]',
                        position: "right",
                    },
                    {
                        id: "courses_reviews",
                        title: "Course Reviews",
                        description:
                            "Moderate and view course reviews from users.",
                        type: "tooltip",
                        target: '[data-onboarding="course-management"] .submenu a[href*="/interactions/reviews"]',
                        position: "right",
                    },
                    {
                        id: "courses_series",
                        title: "Course Series",
                        description: "Group courses into learning series.",
                        type: "tooltip",
                        target: '[data-onboarding="course-management"] .submenu a[href*="/series"]',
                        position: "right",
                    },
                    {
                        id: "courses_tags",
                        title: "Course Tags",
                        description:
                            "Manage tags to help users discover courses.",
                        type: "tooltip",
                        target: '[data-onboarding="course-management"] .submenu a[href*="/courses/tags"]',
                        position: "right",
                    },
                    {
                        id: "user_management",
                        title: "User Management",
                        description:
                            "View and manage all users including customers, vendors, and admins.",
                        type: "tooltip",
                        target: '[data-onboarding="user-management"] .submenu-toggle',
                        position: "right",
                    },
                    // Users submenu items
                    {
                        id: "users_customers",
                        title: "All Customers",
                        description: "View and manage customer accounts.",
                        type: "tooltip",
                        target: '[data-onboarding="user-management"] .submenu a[href*="/users/customers"]',
                        position: "right",
                    },
                    {
                        id: "users_vendors",
                        title: "All Vendors",
                        description: "View and manage vendor accounts.",
                        type: "tooltip",
                        target: '[data-onboarding="user-management"] .submenu a[href*="/users/vendors"]',
                        position: "right",
                    },
                    {
                        id: "promote_management",
                        title: "Promote Management",
                        description:
                            "View and manage all promotions including mailing and popups.",
                        type: "tooltip",
                        target: '[data-onboarding="promote-management"] .submenu-toggle',
                        position: "right",
                    },
                    // Promote submenu items
                    {
                        id: "simple_coupons",
                        title: "Coupons",
                        description: "Create and manage simple coupon content.",
                        type: "tooltip",
                        target: '.sidebar-nav .submenu a[href*="/admin/simple-coupons"]',
                        position: "right",
                    },
                    {
                        id: "promote_mailing",
                        title: "Mailing",
                        description: "Send marketing emails and newsletters.",
                        type: "tooltip",
                        target: '.sidebar-nav .submenu a[href*="/admin/promote/mailing"]',
                        position: "right",
                    },
                    {
                        id: "promote_popups",
                        title: "Popups",
                        description: "Configure on-site promotional popups.",
                        type: "tooltip",
                        target: '.sidebar-nav .submenu a[href*="/admin/promote/popups"]',
                        position: "right",
                    },
                    {
                        id: "content_management",
                        title: "Content Management",
                        description:
                            "View and manage all content including blog posts, categories, and tags.",
                        type: "tooltip",
                        target: '[data-onboarding="content-management"] .submenu-toggle',
                        position: "right",
                    },
                    // Content submenu items (text matching since links may not have hrefs)
                    {
                        id: "content_privacy",
                        title: "Privacy Policy",
                        description: "Edit the Privacy Policy page content.",
                        type: "tooltip",
                        target: "text:Privacy Policy",
                        position: "right",
                    },
                    {
                        id: "content_terms",
                        title: "Terms of Use",
                        description: "Edit the Terms of Use page content.",
                        type: "tooltip",
                        target: "text:Terms of Use",
                        position: "right",
                    },
                    {
                        id: "cms_management",
                        title: "CMS Management",
                        description:
                            "Manage content management system including pages and templates.",
                        type: "tooltip",
                        target: '[data-onboarding="cms-management"] .submenu-toggle',
                        position: "right",
                    },
                    // CMS submenu items
                    {
                        id: "cms_pages",
                        title: "CMS Pages",
                        description: "Create and manage CMS pages.",
                        type: "tooltip",
                        target: '[data-onboarding="cms-management"] .submenu a[href*="/cms/pages"]',
                        position: "right",
                    },
                    {
                        id: "cms_templates",
                        title: "CMS Templates",
                        description: "Manage CMS templates for page creation.",
                        type: "tooltip",
                        target: '[data-onboarding="cms-management"] .submenu a[href*="/cms/templates"]',
                        position: "right",
                    },
                    {
                        id: "account_settings",
                        title: "Account Settings",
                        description:
                            "Manage your personal account settings and preferences.",
                        type: "tooltip",
                        target: '[data-onboarding="account-settings"] .submenu-toggle',
                        position: "right",
                    },
                    {
                        id: "my_profile",
                        title: "My Profile",
                        description:
                            "Update your personal information, profile picture, and contact details.",
                        type: "tooltip",
                        target: '[data-onboarding="my-profile"]',
                        position: "right",
                    },
                    {
                        id: "my_preferences",
                        title: "My Preferences",
                        description:
                            "Customize your dashboard settings, notifications, and display preferences.",
                        type: "tooltip",
                        target: '[data-onboarding="my-preferences"]',
                        position: "right",
                    },
                    {
                        id: "my_activity_log",
                        title: "My Activity Log",
                        description:
                            "View your personal activity history and track your actions in the system.",
                        type: "tooltip",
                        target: '[data-onboarding="my-activity-log"]',
                        position: "right",
                    },
                    {
                        id: "system_settings",
                        title: "System Settings",
                        description:
                            "Configure system-wide settings and manage platform administration.",
                        type: "tooltip",
                        target: '[data-onboarding="system-settings"] .submenu-toggle',
                        position: "right",
                    },
                    {
                        id: "admin_management",
                        title: "Admin Management",
                        description:
                            "Manage administrator accounts and their permissions.",
                        type: "tooltip",
                        target: '[data-onboarding="admin-management"]',
                        position: "right",
                    },
                    {
                        id: "login_sessions",
                        title: "Login Sessions",
                        description:
                            "Monitor and manage user login sessions across the platform.",
                        type: "tooltip",
                        target: '[data-onboarding="login-sessions"]',
                        position: "right",
                    },
                    {
                        id: "permissions_overview",
                        title: "Permissions Overview",
                        description:
                            "View and manage user permissions and access controls.",
                        type: "tooltip",
                        target: '[data-onboarding="permissions-overview"]',
                        position: "right",
                    },
                    {
                        id: "manage_roles",
                        title: "Manage Roles",
                        description:
                            "Create and configure user roles with specific permissions.",
                        type: "tooltip",
                        target: '[data-onboarding="manage-roles"]',
                        position: "right",
                    },
                    {
                        id: "system_activity_log",
                        title: "System Activity Log",
                        description:
                            "Monitor all system activities and track platform usage.",
                        type: "tooltip",
                        target: '[data-onboarding="system-activity-log"]',
                        position: "right",
                    },
                    {
                        id: "system_information",
                        title: "System Information",
                        description:
                            "View system health, version information, and technical details.",
                        type: "tooltip",
                        target: '[data-onboarding="system-information"]',
                        position: "right",
                    },
                ],
            },
        };

        return flows[flowName] || flows['default'];
    }

    /**
     * Show a specific step
     */
    async showStep(stepIndex) {
        if (!this.currentFlow || !this.currentFlow.steps[stepIndex]) {
            return false;
        }

        this.stepIndex = stepIndex;
        this.currentStep = this.currentFlow.steps[stepIndex];

        // Hide any existing tooltips/modals
        this.hideCurrentStep();

        // Show the step based on type
        switch (this.currentStep.type) {
            case 'modal':
                this.showModal();
                break;
            case 'tooltip':
            case 'coachmark':
                this.showTooltip();
                break;
            case 'walkthrough':
                this.showWalkthrough();
                break;
        }

        return true;
    }

    /**
     * Complete current step
     */
    async completeStep() {
        if (!this.currentStep) return false;

        try {
            // Try to save to database first
            try {
                await this.apiCall('POST', '/complete-step', {
                    flow: this.currentFlow.name,
                    stepId: this.currentStep.id
                });
                // Clear localStorage since we're using database
                this.clearLocalStorage();
            } catch (apiError) {
                console.warn('API call failed, using localStorage:', apiError);
                // Fallback to localStorage
                const progress = JSON.parse(localStorage.getItem('onboarding_progress') || '{}');
                if (!progress[this.currentFlow.name]) {
                    progress[this.currentFlow.name] = { completed_steps: [] };
                }
                if (!progress[this.currentFlow.name].completed_steps.includes(this.currentStep.id)) {
                    progress[this.currentFlow.name].completed_steps.push(this.currentStep.id);
                }
                localStorage.setItem('onboarding_progress', JSON.stringify(progress));
            }

            // Move to next step
            this.stepIndex++;
            
            if (this.stepIndex < this.currentFlow.steps.length) {
                await this.showStep(this.stepIndex);
            } else {
                await this.completeFlow();
            }

            return true;
        } catch (error) {
            console.error('Error completing step:', error);
            return false;
        }
    }

    /**
     * Complete entire flow
     */
    async completeFlow() {
        try {
            // Try to save to database first
            try {
                await this.apiCall('POST', '/complete-flow', {
                    flow: this.currentFlow.name
                });
                // Clear localStorage since we're using database
                this.clearLocalStorage();
            } catch (apiError) {
                console.warn('API call failed, using localStorage:', apiError);
                // Fallback to localStorage
                const progress = JSON.parse(localStorage.getItem('onboarding_progress') || '{}');
                if (!progress[this.currentFlow.name]) {
                    progress[this.currentFlow.name] = { completed_steps: [] };
                }
                progress[this.currentFlow.name].completed = true;
                progress[this.currentFlow.name].completed_at = new Date().toISOString();
                localStorage.setItem('onboarding_progress', JSON.stringify(progress));
            }

            const flowName = this.currentFlow?.name;
            
            this.hideCurrentStep();
            
            // Reset state before showing completion modal
            this.isActive = false;
            this.currentFlow = null;
            this.currentStep = null;
            this.stepIndex = 0;
            
            // Show completion modal with animation
            this.showCompletionModal();

            // Trigger completion event
            this.triggerEvent('flowCompleted', { flow: flowName });

            return true;
        } catch (error) {
            console.error('Error completing flow:', error);
            return false;
        }
    }

    /**
     * Skip current step
     */
    skipStep() {
        this.completeStep();
    }

    /**
     * Skip entire flow
     */
    async skipFlow() {
        try {
            // Try to save to database first
            try {
                await this.apiCall('POST', '/dismiss-flow', {
                    flow: this.currentFlow.name
                });
                // Clear localStorage since we're using database
                this.clearLocalStorage();
            } catch (apiError) {
                console.warn('API call failed, using localStorage:', apiError);
                // Fallback to localStorage
                const progress = JSON.parse(localStorage.getItem('onboarding_progress') || '{}');
                if (!progress[this.currentFlow.name]) {
                    progress[this.currentFlow.name] = { completed_steps: [] };
                }
                progress[this.currentFlow.name].dismissed = true;
                progress[this.currentFlow.name].dismissed_at = new Date().toISOString();
                localStorage.setItem('onboarding_progress', JSON.stringify(progress));
            }

            this.hideCurrentStep();
            this.isActive = false;
            this.currentFlow = null;
            this.currentStep = null;
            this.stepIndex = 0;

            return true;
        } catch (error) {
            console.error('Error skipping flow:', error);
            return false;
        }
    }

    /**
     * Show completion modal with animation
     */
    showCompletionModal() {
        this.hideCurrentStep();
        
        // Create completion modal
        this.modal = document.createElement('div');
        this.modal.className = 'onboarding-completion-modal';
        this.modal.innerHTML = `
            <div class="onboarding-completion-content">
                <div class="onboarding-completion-icon">
                    <svg viewBox="0 0 100 100" class="completion-checkmark">
                        <circle cx="50" cy="50" r="45" class="completion-circle"/>
                        <path d="M30 50 L45 65 L70 35" class="completion-path"/>
                    </svg>
                </div>
                <h2 class="onboarding-completion-title">Completed</h2>
                <button class="onboarding-btn onboarding-btn-primary onboarding-getting-started" onclick="window.onboardingSystem.redirectToDashboard()">
                    Getting Started
                </button>
            </div>
        `;

        document.body.appendChild(this.modal);
        this.showOverlay();
        
        // Create confetti particles
        this.createConfetti();
        
        // Animate the completion icon
        setTimeout(() => {
            this.modal.classList.add('show');
        }, 10);
    }

    /**
     * Create confetti particles animation
     */
    createConfetti() {
        const container = document.body;
        const particleCount = 30;
        
        for (let i = 0; i < particleCount; i++) {
            setTimeout(() => {
                const particle = document.createElement('div');
                particle.className = 'onboarding-confetti-particle';
                
                // Random size (10-20px)
                const size = Math.random() * 10 + 10;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                
                // Random position around center
                const centerX = window.innerWidth / 2;
                const centerY = window.innerHeight / 2;
                const angle = Math.random() * Math.PI * 2;
                const distance = Math.random() * 100 + 50;
                const startX = centerX + Math.cos(angle) * distance;
                const startY = centerY + Math.sin(angle) * distance;
                
                // Random rotation
                const rotation = Math.random() * 360;
                
                // Random green color variation
                const greenShades = [
                    '#10b981', // emerald-500
                    '#059669', // emerald-600
                    '#34d399', // emerald-400
                    '#6ee7b7', // emerald-300
                    '#047857', // emerald-700
                ];
                const color = greenShades[Math.floor(Math.random() * greenShades.length)];
                const opacity = Math.random() * 0.6 + 0.4;
                particle.style.backgroundColor = color;
                particle.style.opacity = opacity;
                
                // Initial position
                particle.style.left = `${startX}px`;
                particle.style.top = `${startY}px`;
                particle.style.transform = `rotate(${rotation}deg)`;
                
                // Random animation parameters
                const duration = Math.random() * 1 + 2; // 2-3 seconds
                const delay = Math.random() * 0.5;
                
                // Calculate random end position
                const endX = (Math.random() * 400 - 200);
                const endY = window.innerHeight + 200;
                const endRotation = rotation + (Math.random() * 720 - 360);
                
                // Create animation keyframes
                const keyframes = [
                    {
                        transform: `translate(0, 0) rotate(${rotation}deg) scale(1)`,
                        opacity: opacity
                    },
                    {
                        transform: `translate(${endX}px, ${endY}px) rotate(${endRotation}deg) scale(0.3)`,
                        opacity: 0
                    }
                ];
                
                const options = {
                    duration: duration * 1000,
                    delay: delay * 1000,
                    easing: 'cubic-bezier(0.5, 0, 0.5, 1)',
                    fill: 'forwards'
                };
                
                particle.animate(keyframes, options);
                
                container.appendChild(particle);
                
                // Remove particle after animation
                setTimeout(() => {
                    if (particle.parentNode) {
                        particle.remove();
                    }
                }, (duration + delay) * 1000);
            }, i * 50); // Stagger particle creation
        }
    }

    /**
     * Redirect to dashboard
     */
    redirectToDashboard() {
        // Hide modal and overlay
        this.hideCurrentStep();
        
        // Reset onboarding state
        this.isActive = false;
        this.currentFlow = null;
        this.currentStep = null;
        this.stepIndex = 0;
        
        // Redirect to dashboard
        // Adjust this path to match your application's dashboard route
        const dashboardUrl = '/admin/dashboard';
        window.location.href = dashboardUrl;
    }

    /**
     * Show modal step
     */
    showModal() {
        this.hideCurrentStep();
        
        this.modal = document.createElement('div');
        this.modal.className = 'onboarding-modal';
        this.modal.innerHTML = `
            <div class="onboarding-modal-content">
                <div class="onboarding-modal-header">
                    <h3 class="onboarding-modal-title">${this.currentStep.title}</h3>
                    <button class="onboarding-close-btn" onclick="window.onboardingSystem.skipFlow()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="onboarding-modal-body">
                    <p class="onboarding-modal-description">${this.currentStep.description}</p>
                </div>
                <div class="onboarding-modal-footer">
                    <button class="onboarding-btn onboarding-btn-secondary" onclick="window.onboardingSystem.skipFlow()">
                        Skip Tour
                    </button>
                    <button class="onboarding-btn onboarding-btn-primary" onclick="window.onboardingSystem.completeStep()">
                        ${this.stepIndex === this.currentFlow.steps.length - 1 ? 'Finish' : 'Next'}
                    </button>
                </div>
            </div>
        `;

        document.body.appendChild(this.modal);
        this.showOverlay();
    }

    /**
     * Show tooltip/coachmark step
     */
    showTooltip() {
        this.hideCurrentStep();
        
        // Attempt to open relevant submenu first for better targeting
        let needsSubmenuDelay = false;
        if (this.currentStep.id === 'user_management' || this.currentStep.id.startsWith('users_')) {
            this.openUserSubmenu();
            needsSubmenuDelay = true;
        } else if (this.currentStep.id === 'account_settings') {
            this.openAccountSubmenu();
            needsSubmenuDelay = true;
        } else if (this.currentStep.id === 'system_settings' || this.currentStep.id.startsWith('system_')) {
            this.openSystemSubmenu();
            needsSubmenuDelay = true;
        } else if (this.currentStep.id === 'course_management' || this.currentStep.id.startsWith('courses_')) {
            this.openCourseSubmenu();
            needsSubmenuDelay = true;
        } else if (this.currentStep.id.startsWith('promote_')) {
            this.openPromoteSubmenu();
            needsSubmenuDelay = true;
        } else if (this.currentStep.id.startsWith('content_')) {
            this.openContentSubmenu();
            needsSubmenuDelay = true;
        } else if (this.currentStep.id === 'cms_management' || this.currentStep.id.startsWith('cms_')) {
            this.openCmsSubmenu();
            needsSubmenuDelay = true;
        }

        const attemptShow = () => {
            const target = this.resolveTargetElement(this.currentStep.target);
            if (!target) {
                console.warn('Target element not found:', this.currentStep.target);
                this.completeStep();
                return;
            }
            this.positionAndShowTooltip(target);
        };

        // Keep existing special handling for specific system settings children
        if (this.currentStep.id === 'login_sessions' || 
            this.currentStep.id === 'admin_management' || 
            this.currentStep.id === 'permissions_overview' || 
            this.currentStep.id === 'manage_roles' || 
            this.currentStep.id === 'system_activity_log' || 
            this.currentStep.id === 'system_information') {
            this.openSystemSubmenu();
            needsSubmenuDelay = true;
        }

        // If we opened a submenu, wait a bit for it to render before positioning
        if (needsSubmenuDelay) {
            setTimeout(attemptShow, 300);
        } else {
            attemptShow();
        }
    }

    /**
     * Position and show the tooltip
     */
    positionAndShowTooltip(target) {
        console.log('Positioning tooltip for step:', this.currentStep.id);
        console.log('Target element:', target);
        console.log('Target selector:', this.currentStep.target);
        
        // Ensure target element is visible
        this.scrollToTarget(target);

        // Create tooltip
        this.tooltip = document.createElement('div');
        this.tooltip.className = `onboarding-tooltip onboarding-tooltip-${this.currentStep.position}`;
        this.tooltip.innerHTML = `
            <div class="onboarding-tooltip-content">
                <div class="onboarding-tooltip-header">
                    <h4 class="onboarding-tooltip-title">${this.currentStep.title}</h4>
                    <button class="onboarding-close-btn" onclick="window.onboardingSystem.skipFlow()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="onboarding-tooltip-body">
                    <p class="onboarding-tooltip-description">${this.currentStep.description}</p>
                </div>
                <div class="onboarding-tooltip-footer">
                    <button class="onboarding-btn onboarding-btn-secondary" onclick="window.onboardingSystem.skipFlow()">
                        Skip
                    </button>
                    <button class="onboarding-btn onboarding-btn-primary" onclick="window.onboardingSystem.completeStep()">
                        ${this.stepIndex === this.currentFlow.steps.length - 1 ? 'Finish' : 'Next'}
                    </button>
                </div>
                <div class="onboarding-tooltip-arrow"></div>
            </div>
        `;

        // Add tooltip to DOM first
        document.body.appendChild(this.tooltip);
        
        // Position tooltip after it's rendered
        setTimeout(() => {
            this.positionTooltip(target);
            // Double-check positioning after a short delay
            setTimeout(() => {
                this.positionTooltip(target);
            }, 50);
        }, 10);
        
        // Highlight target element
        this.highlightElement(target);
        
        this.showOverlay();
    }

    /**
     * Show walkthrough step (interactive)
     */
    showWalkthrough() {
        // Similar to tooltip but with interactive elements
        this.showTooltip();
        
        // Add click handlers for interactive elements
        if (this.currentStep.interactive) {
            this.addInteractiveHandlers();
        }
    }

    /**
     * Position tooltip relative to target element
     */
    positionTooltip(target) {
        const targetRect = target.getBoundingClientRect();
        const tooltipRect = this.tooltip.getBoundingClientRect();
        const position = this.currentStep.position || 'bottom';
        
        let top, left;
        
        // Debug logging
        console.log('Positioning tooltip for:', this.currentStep.id);
        console.log('Target element:', target);
        console.log('Target rect:', targetRect);
        console.log('Tooltip rect:', tooltipRect);
        console.log('Position:', position);
        
        switch (position) {
            case 'top':
                top = targetRect.top - tooltipRect.height - 10;
                left = targetRect.left + (targetRect.width / 2) - (tooltipRect.width / 2);
                break;
            case 'bottom':
                top = targetRect.bottom + 10;
                left = targetRect.left + (targetRect.width / 2) - (tooltipRect.width / 2);
                break;
            case 'left':
                top = targetRect.top + (targetRect.height / 2) - (tooltipRect.height / 2);
                left = targetRect.left - tooltipRect.width - 10;
                break;
            case 'right':
                top = targetRect.top + (targetRect.height / 2) - (tooltipRect.height / 2);
                left = targetRect.right + 10;
                
                // Special handling for sidebar elements
                if (target.closest('.sidebar-nav') || target.closest('[data-onboarding]')) {
                    left = targetRect.right + 20;
                    top = targetRect.top + (targetRect.height / 2) - (tooltipRect.height / 2);
                    console.log('Sidebar element detected, adjusting position');
                }
                
                // Special handling for submenu toggle buttons
                if (target.classList.contains('submenu-toggle')) {
                    left = targetRect.right + 20;
                    top = targetRect.top + (targetRect.height / 2) - (tooltipRect.height / 2);
                    console.log('Submenu toggle detected, adjusting position');
                }
                break;
            case 'bottom-left':
                top = targetRect.bottom + 10;
                left = targetRect.left;
                break;
            case 'bottom-right':
                top = targetRect.bottom + 10;
                left = targetRect.right - tooltipRect.width;
                break;
            default:
                top = targetRect.bottom + 10;
                left = targetRect.left + (targetRect.width / 2) - (tooltipRect.width / 2);
        }
        
        console.log('Calculated position:', { top, left });

        // Ensure tooltip stays within viewport
        const viewport = {
            width: window.innerWidth,
            height: window.innerHeight
        };

        // Add padding from edges
        const padding = 20;

        // Horizontal positioning
        if (left < padding) {
            left = padding;
        }
        if (left + tooltipRect.width > viewport.width - padding) {
            left = viewport.width - tooltipRect.width - padding;
        }

        // Vertical positioning - ensure tooltip is always visible
        if (top < padding) {
            top = padding;
        }
        if (top + tooltipRect.height > viewport.height - padding) {
            // If tooltip would go below viewport, position it above the target
            if (position === 'right' || position === 'left') {
                top = targetRect.top - tooltipRect.height - 10;
                if (top < padding) {
                    // If still not enough space, center it vertically
                    top = Math.max(padding, (viewport.height - tooltipRect.height) / 2);
                }
            } else {
                top = viewport.height - tooltipRect.height - padding;
            }
        }

        // Final safety check - ensure tooltip is within bounds
        if (top < padding) top = padding;
        if (left < padding) left = padding;
        if (top + tooltipRect.height > viewport.height - padding) {
            top = viewport.height - tooltipRect.height - padding;
        }
        if (left + tooltipRect.width > viewport.width - padding) {
            left = viewport.width - tooltipRect.width - padding;
        }

        this.tooltip.style.position = 'fixed';
        this.tooltip.style.top = `${top}px`;
        this.tooltip.style.left = `${left}px`;
        this.tooltip.style.zIndex = '10001';
        
        // Final check - if tooltip is still in wrong position, force correct positioning
        setTimeout(() => {
            const currentRect = this.tooltip.getBoundingClientRect();
            const targetRect = target.getBoundingClientRect();
            
            // Check if tooltip is too far from target (more than 200px)
            const distance = Math.sqrt(
                Math.pow(currentRect.left - targetRect.right, 2) + 
                Math.pow(currentRect.top - targetRect.top, 2)
            );
            
            if (distance > 200) {
                console.log('Tooltip too far from target, repositioning...');
                // Force correct positioning
                const newLeft = targetRect.right + 20;
                const newTop = targetRect.top + (targetRect.height / 2) - (currentRect.height / 2);
                
                this.tooltip.style.left = `${newLeft}px`;
                this.tooltip.style.top = `${newTop}px`;
            }
        }, 100);
    }

    /**
     * Highlight target element
     */
    highlightElement(target) {
        target.classList.add('onboarding-highlight');
        
        // Add pulsing animation
        if (this.options.animation) {
            target.classList.add('onboarding-pulse');
        }
    }

    /**
     * Show overlay
     */
    showOverlay() {
        this.overlay = document.createElement('div');
        this.overlay.className = 'onboarding-overlay';
        document.body.appendChild(this.overlay);
    }

    /**
     * Remove tour-only Tailwind accents left on sidebar toggles (open*Submenu helpers).
     */
    clearSidebarTourArtifacts() {
        const root = document.getElementById('admin-sidebar');
        if (!root) {
            return;
        }
        root.querySelectorAll('.submenu-toggle').forEach((el) => {
            el.classList.remove('bg-blue-50', 'text-blue-700', 'border-r-2', 'border-blue-700', 'active');
        });
    }

    /**
     * Hide current step
     */
    hideCurrentStep() {
        // Remove existing elements
        if (this.modal) {
            this.modal.remove();
            this.modal = null;
        }
        
        if (this.tooltip) {
            this.tooltip.remove();
            this.tooltip = null;
        }
        
        if (this.overlay) {
            this.overlay.remove();
            this.overlay = null;
        }

        // Remove highlights
        document.querySelectorAll('.onboarding-highlight').forEach(el => {
            el.classList.remove('onboarding-highlight', 'onboarding-pulse');
        });

        this.clearSidebarTourArtifacts();
    }

    /**
     * Add interactive handlers for walkthrough steps
     */
    addInteractiveHandlers() {
        if (!this.currentStep.interactive) return;

        const target = document.querySelector(this.currentStep.target);
        if (!target) return;

        // Add click handler to target element
        const clickHandler = (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.completeStep();
        };

        target.addEventListener('click', clickHandler, { once: true });
        
        // Add visual indicator
        target.style.cursor = 'pointer';
        target.classList.add('onboarding-interactive');
    }

    /**
     * Create CSS styles
     */
    createStyles() {
        if (document.getElementById('onboarding-styles')) return;

        const style = document.createElement('style');
        style.id = 'onboarding-styles';
        style.textContent = `
            /* Overlay */
            .onboarding-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 9998;
                backdrop-filter: blur(2px);
            }

            /* Modal */
            .onboarding-modal {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                z-index: 9999;
                max-width: 500px;
                width: 90%;
            }

            .onboarding-modal-content {
                background: white;
                border-radius: 12px;
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
                overflow: hidden;
            }

            .onboarding-modal-header {
                padding: 20px 24px 16px;
                border-bottom: 1px solid #e5e7eb;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .onboarding-modal-title {
                font-size: 1.25rem;
                font-weight: 600;
                color: #111827;
                margin: 0;
            }

            .onboarding-modal-body {
                padding: 20px 24px;
            }

            .onboarding-modal-description {
                color: #6b7280;
                line-height: 1.6;
                margin: 0;
            }

            .onboarding-modal-footer {
                padding: 16px 24px 20px;
                display: flex;
                justify-content: flex-end;
                gap: 12px;
            }

            /* Tooltip */
            .onboarding-tooltip {
                position: fixed;
                z-index: 9999;
                max-width: 320px;
            }

            .onboarding-tooltip-content {
                background: white;
                border-radius: 8px;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                position: relative;
            }

            .onboarding-tooltip-header {
                padding: 16px 20px 12px;
                border-bottom: 1px solid #e5e7eb;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .onboarding-tooltip-title {
                font-size: 1rem;
                font-weight: 600;
                color: #111827;
                margin: 0;
            }

            .onboarding-tooltip-body {
                padding: 16px 20px;
            }

            .onboarding-tooltip-description {
                color: #6b7280;
                line-height: 1.5;
                margin: 0;
                font-size: 0.875rem;
            }

            .onboarding-tooltip-footer {
                padding: 12px 20px 16px;
                display: flex;
                justify-content: flex-end;
                gap: 8px;
            }

            .onboarding-tooltip-arrow {
                position: absolute;
                width: 0;
                height: 0;
                border: 8px solid transparent;
            }

            .onboarding-tooltip-top .onboarding-tooltip-arrow {
                bottom: -16px;
                left: 50%;
                transform: translateX(-50%);
                border-top-color: white;
            }

            .onboarding-tooltip-bottom .onboarding-tooltip-arrow {
                top: -16px;
                left: 50%;
                transform: translateX(-50%);
                border-bottom-color: white;
            }

            .onboarding-tooltip-left .onboarding-tooltip-arrow {
                right: -16px;
                top: 50%;
                transform: translateY(-50%);
                border-left-color: white;
            }

            .onboarding-tooltip-right .onboarding-tooltip-arrow {
                left: -16px;
                top: 50%;
                transform: translateY(-50%);
                border-right-color: white;
            }

            /* Buttons */
            .onboarding-btn {
                padding: 8px 16px;
                border-radius: 6px;
                font-size: 0.875rem;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.2s;
                border: none;
            }

            .onboarding-btn-primary {
                background: #3b82f6;
                color: white;
            }

            .onboarding-btn-primary:hover {
                background: #2563eb;
            }

            .onboarding-btn-secondary {
                background: #f3f4f6;
                color: #374151;
            }

            .onboarding-btn-secondary:hover {
                background: #e5e7eb;
            }

            .onboarding-close-btn {
                background: none;
                border: none;
                color: #9ca3af;
                cursor: pointer;
                padding: 4px;
                border-radius: 4px;
                transition: all 0.2s;
            }

            .onboarding-close-btn:hover {
                color: #6b7280;
                background: #f3f4f6;
            }

            /* Highlighting */
            .onboarding-highlight {
                position: relative;
                z-index: 10000;
                border: 2px solid #3b82f6 !important;
                border-radius: 4px !important;
                box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
            }

            .onboarding-pulse {
                animation: onboarding-pulse 2s infinite;
            }

            .onboarding-interactive {
                cursor: pointer !important;
            }

            @keyframes onboarding-pulse {
                0%, 100% {
                    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
                }
                50% {
                    box-shadow: 0 0 0 8px rgba(59, 130, 246, 0.2);
                }
            }

            /* Progress indicator */
            .onboarding-progress {
                position: fixed;
                top: 20px;
                right: 20px;
                background: white;
                padding: 12px 16px;
                border-radius: 8px;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                z-index: 10001;
                font-size: 0.875rem;
                color: #6b7280;
            }

            /* Completion Modal */
            .onboarding-completion-modal {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%) scale(0.8);
                z-index: 10002;
                opacity: 0;
                transition: all 0.3s ease-out;
            }

            .onboarding-completion-modal.show {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }

            .onboarding-completion-content {
                background: white;
                border-radius: 20px;
                padding: 60px 40px;
                text-align: center;
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
                min-width: 300px;
            }

            .onboarding-completion-icon {
                width: 120px;
                height: 120px;
                margin: 0 auto 24px;
                position: relative;
            }

            .completion-checkmark {
                width: 100%;
                height: 100%;
                animation: completion-scale-in 0.5s ease-out;
            }

            .completion-circle {
                fill: #d1fae5;
                stroke: none;
                animation: completion-circle-grow 0.6s ease-out;
            }

            .completion-path {
                fill: none;
                stroke: #059669;
                stroke-width: 6;
                stroke-linecap: round;
                stroke-linejoin: round;
                stroke-dasharray: 100;
                stroke-dashoffset: 100;
                animation: completion-checkmark-draw 0.6s ease-out 0.3s forwards;
            }

            .onboarding-completion-title {
                font-size: 1.75rem;
                font-weight: 600;
                color: #059669;
                margin: 0 0 32px;
                animation: completion-fade-in 0.5s ease-out 0.5s both;
            }

            .onboarding-getting-started {
                padding: 12px 32px;
                font-size: 1rem;
                font-weight: 600;
                border-radius: 8px;
                animation: completion-fade-in 0.5s ease-out 0.7s both;
                transition: all 0.2s;
            }

            .onboarding-getting-started:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
            }

            /* Confetti Particles */
            .onboarding-confetti-particle {
                position: fixed;
                width: 15px;
                height: 15px;
                background-color: #10b981;
                clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
                z-index: 10001;
                pointer-events: none;
            }

            @keyframes completion-scale-in {
                0% {
                    transform: scale(0);
                }
                50% {
                    transform: scale(1.1);
                }
                100% {
                    transform: scale(1);
                }
            }

            @keyframes completion-circle-grow {
                0% {
                    transform: scale(0);
                    opacity: 0;
                }
                100% {
                    transform: scale(1);
                    opacity: 1;
                }
            }

            @keyframes completion-checkmark-draw {
                to {
                    stroke-dashoffset: 0;
                }
            }

            @keyframes completion-fade-in {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Responsive */
            @media (max-width: 640px) {
                .onboarding-modal {
                    width: 95%;
                    margin: 20px;
                }
                
                .onboarding-tooltip {
                    max-width: 280px;
                }

                .onboarding-completion-content {
                    padding: 40px 24px;
                    min-width: 280px;
                }

                .onboarding-completion-icon {
                    width: 100px;
                    height: 100px;
                }

                .onboarding-completion-title {
                    font-size: 1.5rem;
                }

                .onboarding-getting-started {
                    padding: 10px 24px;
                    font-size: 0.9375rem;
                }
            }
        `;

        document.head.appendChild(style);
    }

    /**
     * Bind global events
     */
    bindEvents() {
        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            if (!this.isActive) return;

            switch (e.key) {
                case 'Escape':
                    this.skipFlow();
                    break;
                case 'Enter':
                case ' ':
                    e.preventDefault();
                    this.completeStep();
                    break;
            }
        });

        // Click outside to close
        document.addEventListener('click', (e) => {
            if (!this.isActive || !this.overlay) return;
            
            if (e.target === this.overlay) {
                this.skipFlow();
            }
        });

        // Reposition tooltip on window resize
        window.addEventListener('resize', () => {
            if (this.isActive && this.tooltip && this.currentStep) {
                const target = document.querySelector(this.currentStep.target);
                if (target) {
                    this.positionTooltip(target);
                }
            }
        });

        // Reposition tooltip on scroll
        window.addEventListener('scroll', () => {
            if (this.isActive && this.tooltip && this.currentStep) {
                const target = document.querySelector(this.currentStep.target);
                if (target) {
                    this.positionTooltip(target);
                }
            }
        });
    }

    /**
     * Make API call
     */
    async apiCall(method, endpoint, data = null) {
        const options = {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': this.options.csrfToken,
                'Accept': 'application/json'
            }
        };

        if (data) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(`${this.options.apiUrl}${endpoint}`, options);
        return await response.json();
    }

    /**
     * Clear localStorage for onboarding
     */
    clearLocalStorage() {
        localStorage.removeItem('onboarding_progress');
    }

    /**
     * Open the Users submenu for the user management step
     */
    openUserSubmenu() {
        const userManagementContainer = document.querySelector('[data-onboarding="user-management"]');
        if (userManagementContainer) {
            const submenu = userManagementContainer.querySelector('.submenu');
            const toggleButton = userManagementContainer.querySelector('.submenu-toggle');
            
            if (submenu && toggleButton) {
                // Remove hidden class to show submenu
                submenu.classList.remove('hidden');
                
                // Update the chevron icon to point up
                const chevronIcon = toggleButton.querySelector('.submenu-icon');
                if (chevronIcon) {
                    chevronIcon.classList.remove('fa-chevron-down');
                    chevronIcon.classList.add('fa-chevron-up');
                }
                
                // Add active state to the button
                toggleButton.classList.add('bg-blue-50', 'text-blue-700', 'border-r-2', 'border-blue-700', 'active');
            }
        }
    }

    /**
     * Open the Account Settings submenu
     */
    openAccountSubmenu() {
        const accountContainer = document.querySelector('[data-onboarding="account-settings"]');
        if (accountContainer) {
            const submenu = accountContainer.querySelector('.submenu');
            const toggleButton = accountContainer.querySelector('.submenu-toggle');
            
            if (submenu && toggleButton) {
                // Remove hidden class to show submenu
                submenu.classList.remove('hidden');
                
                // Update the chevron icon to point up
                const chevronIcon = toggleButton.querySelector('.submenu-icon');
                if (chevronIcon) {
                    chevronIcon.classList.remove('fa-chevron-down');
                    chevronIcon.classList.add('fa-chevron-up');
                }
                
                // Add active state to the button
                toggleButton.classList.add('bg-blue-50', 'text-blue-700', 'border-r-2', 'border-blue-700', 'active');
            }
        }
    }

    /**
     * Open the System Settings submenu
     */
    openSystemSubmenu() {
        console.log('Opening System Settings submenu...');
        const systemContainer = document.querySelector('[data-onboarding="system-settings"]');
        console.log('System container found:', systemContainer);
        
        if (systemContainer) {
            const submenu = systemContainer.querySelector('.submenu');
            const toggleButton = systemContainer.querySelector('.submenu-toggle');
            
            console.log('Submenu found:', submenu);
            console.log('Toggle button found:', toggleButton);
            
            if (submenu && toggleButton) {
                // Remove hidden class to show submenu
                submenu.classList.remove('hidden');
                console.log('Submenu opened');
                
                // Update the chevron icon to point up
                const chevronIcon = toggleButton.querySelector('.submenu-icon');
                if (chevronIcon) {
                    chevronIcon.classList.remove('fa-chevron-down');
                    chevronIcon.classList.add('fa-chevron-up');
                }
                
                // Add active state to the button
                toggleButton.classList.add('bg-blue-50', 'text-blue-700', 'border-r-2', 'border-blue-700', 'active');
            }
        }
    }

    /**
     * Open the Courses submenu
     */
    openCourseSubmenu() {
        const container = document.querySelector('[data-onboarding="course-management"]');
        if (container) {
            const submenu = container.querySelector('.submenu');
            const toggleButton = container.querySelector('.submenu-toggle');
            if (submenu && toggleButton) {
                submenu.classList.remove('hidden');
                const chevronIcon = toggleButton.querySelector('.submenu-icon');
                if (chevronIcon) {
                    chevronIcon.classList.remove('fa-chevron-down');
                    chevronIcon.classList.add('fa-chevron-up');
                }
                toggleButton.classList.add('bg-blue-50', 'text-blue-700', 'border-r-2', 'border-blue-700', 'active');
            }
        }
    }

    /**
     * Open the Promote submenu (by matching button text)
     */
    openPromoteSubmenu() {
        const buttons = document.querySelectorAll('.sidebar-nav .submenu-toggle');
        buttons.forEach((btn) => {
            const label = btn.querySelector('.sidebar-text')?.textContent?.trim();
            if (label === 'Promote') {
                const container = btn.closest('.space-y-1');
                const submenu = container?.querySelector('.submenu');
                if (submenu) {
                    submenu.classList.remove('hidden');
                    const chevronIcon = btn.querySelector('.submenu-icon');
                    if (chevronIcon) {
                        chevronIcon.classList.remove('fa-chevron-down');
                        chevronIcon.classList.add('fa-chevron-up');
                    }
                    btn.classList.add('bg-blue-50', 'text-blue-700', 'border-r-2', 'border-blue-700', 'active');
                }
            }
        });
    }

    /**
     * Open the Content submenu (by matching button text)
     */
    openContentSubmenu() {
        const buttons = document.querySelectorAll('.sidebar-nav .submenu-toggle');
        buttons.forEach((btn) => {
            const label = btn.querySelector('.sidebar-text')?.textContent?.trim();
            if (label === 'Contents') {
                const container = btn.closest('.space-y-1');
                const submenu = container?.querySelector('.submenu');
                if (submenu) {
                    submenu.classList.remove('hidden');
                    const chevronIcon = btn.querySelector('.submenu-icon');
                    if (chevronIcon) {
                        chevronIcon.classList.remove('fa-chevron-down');
                        chevronIcon.classList.add('fa-chevron-up');
                    }
                    btn.classList.add('bg-blue-50', 'text-blue-700', 'border-r-2', 'border-blue-700', 'active');
                }
            }
        });
    }

    /**
     * Open the CMS submenu
     */
    openCmsSubmenu() {
        const cmsContainer = document.querySelector('[data-onboarding="cms-management"]');
        if (cmsContainer) {
            const submenu = cmsContainer.querySelector('.submenu');
            const toggleButton = cmsContainer.querySelector('.submenu-toggle');
            if (submenu && toggleButton) {
                submenu.classList.remove('hidden');
                const chevronIcon = toggleButton.querySelector('.submenu-icon');
                if (chevronIcon) {
                    chevronIcon.classList.remove('fa-chevron-down');
                    chevronIcon.classList.add('fa-chevron-up');
                }
                toggleButton.classList.add('bg-blue-50', 'text-blue-700', 'border-r-2', 'border-blue-700', 'active');
            }
        }
    }

    /**
     * Resolve target element from selector or text-based token
     */
    resolveTargetElement(selector) {
        if (!selector) return null;
        // Text-based targeting, e.g., 'text:Privacy Policy'
        if (typeof selector === 'string' && selector.startsWith('text:')) {
            const text = selector.replace('text:', '').trim();
            const links = document.querySelectorAll('.sidebar-nav .submenu a');
            for (const link of links) {
                const label = link.querySelector('.sidebar-text')?.textContent?.trim();
                if (label === text) {
                    return link;
                }
            }
            return null;
        }
        // Default CSS selector
        return document.querySelector(selector);
    }

    /**
     * Scroll target element into view
     */
    scrollToTarget(target) {
        if (target) {
            // Use smooth scrolling to bring the element into view
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'center',
                inline: 'nearest'
            });
            
            // Add a small delay to ensure scrolling completes
            setTimeout(() => {
                // Check if element is still visible after scrolling
                const rect = target.getBoundingClientRect();
                const isVisible = rect.top >= 0 && 
                                rect.left >= 0 && 
                                rect.bottom <= window.innerHeight && 
                                rect.right <= window.innerWidth;
                
                if (!isVisible) {
                    // If still not visible, try scrolling to center it
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center',
                        inline: 'center'
                    });
                }
            }, 300);
        }
    }

    /**
     * Reset onboarding (for testing)
     */
    async resetOnboarding(flowName = 'admin') {
        try {
            // Try to reset in database
            try {
                await this.apiCall('POST', '/reset-flow', {
                    flow: flowName
                });
            } catch (apiError) {
                console.warn('API reset failed, clearing localStorage:', apiError);
            }
            
            // Always clear localStorage
            this.clearLocalStorage();
            
            console.log('Onboarding reset successfully');
            return true;
        } catch (error) {
            console.error('Error resetting onboarding:', error);
            return false;
        }
    }

    /**
     * Reset all onboarding data (for testing)
     */
    async resetAllOnboarding() {
        try {
            // Try to reset all flows in database
            try {
                await this.apiCall('POST', '/reset-all');
            } catch (apiError) {
                console.warn('API reset failed, clearing localStorage:', apiError);
            }
            
            // Always clear localStorage
            this.clearLocalStorage();
            
            console.log('All onboarding data reset successfully');
            return true;
        } catch (error) {
            console.error('Error resetting all onboarding:', error);
            return false;
        }
    }

    /**
     * Trigger custom event
     */
    triggerEvent(eventName, detail = {}) {
        const event = new CustomEvent(`onboarding:${eventName}`, {
            detail: { ...detail, system: this }
        });
        document.dispatchEvent(event);
    }
}

// Initialize global instance
window.onboardingSystem = new OnboardingSystem();

// Auto-start logic is now handled by the Blade component
// This prevents duplicate initialization

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = OnboardingSystem;
}
