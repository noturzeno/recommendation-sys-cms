// Multi-Select Dropdown Class (same as course.js)
class MultiSelectDropdown {
    constructor(container) {
        this.container = container;
        this.trigger = container.querySelector(".multi-select-trigger");
        this.dropdown = container.querySelector(".multi-select-dropdown");
        this.searchInput = container.querySelector(
            ".multi-select-search input"
        );
        this.optionsContainer = container.querySelector(
            ".multi-select-options"
        );
        this.options = container.querySelectorAll(".multi-select-option");
        this.placeholder = container.querySelector(".multi-select-placeholder");
        this.valuesContainer = container.querySelector(".multi-select-values");
        this.arrow = container.querySelector(".multi-select-arrow");
        this.clearButton = container.querySelector(".multi-select-clear");
        this.countSpan = container.querySelector(".multi-select-count");

        this.selectedValues = new Set();
        this.isOpen = false;
        this.fieldName = container.dataset.name;
        this.placeholderText = container.dataset.placeholder;

        // Store reference on container for easy access
        container.multiSelectDropdown = this;

        this.init();
    }

    init() {
        this.bindEvents();
        this.loadInitialValues();
        this.updateDisplay();
    }

    bindEvents() {
        // Toggle dropdown
        this.trigger.addEventListener("click", (e) => {
            e.preventDefault();
            this.toggle();
        });

        // Keyboard navigation
        this.trigger.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                this.toggle();
            }
        });

        // Search functionality
        if (this.searchInput) {
            this.searchInput.addEventListener("input", (e) => {
                this.filterOptions(e.target.value);
            });
        }

        // Option selection
        this.options.forEach((option) => {
            option.addEventListener("click", (e) => {
                e.preventDefault();
                this.toggleOption(option);
            });

            option.addEventListener("keydown", (e) => {
                if (e.key === "Enter" || e.key === " ") {
                    e.preventDefault();
                    this.toggleOption(option);
                }
            });
        });

        // Clear all button
        if (this.clearButton) {
            this.clearButton.addEventListener("click", (e) => {
                e.preventDefault();
                this.clearAll();
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener("click", (e) => {
            if (!this.container.contains(e.target)) {
                this.close();
            }
        });

        // Prevent dropdown close when clicking inside
        if (this.dropdown) {
            this.dropdown.addEventListener("click", (e) => {
                e.stopPropagation();
            });
        }
    }

    loadInitialValues() {
        // Load values from URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const paramName = this.fieldName.replace("[]", "");
        const values = urlParams.getAll(paramName);

        values.forEach((value) => {
            if (value) {
                this.selectedValues.add(value);
                const option = this.findOptionByValue(value);
                if (option) {
                    option.classList.add("selected");
                }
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
        // Add open class to container for z-index management
        this.container.classList.add("open", "dropdown-open");
        if (this.dropdown) {
            this.dropdown.classList.add("show");
        }
        if (this.arrow) {
            this.arrow.classList.add("rotated");
        }
        if (this.trigger) {
            this.trigger.classList.add("active");
            this.trigger.setAttribute("aria-expanded", "true");
        }
        if (this.searchInput) {
            this.searchInput.focus();
        }
    }

    close() {
        this.isOpen = false;
        // Remove open class from container
        this.container.classList.remove("open", "dropdown-open");
        if (this.dropdown) {
            this.dropdown.classList.remove("show");
        }
        if (this.arrow) {
            this.arrow.classList.remove("rotated");
        }
        if (this.trigger) {
            this.trigger.classList.remove("active");
            this.trigger.setAttribute("aria-expanded", "false");
        }
        if (this.searchInput) {
            this.searchInput.value = "";
            this.filterOptions("");
        }
    }

    toggleOption(option) {
        const value = option.dataset.value;
        const text = option.dataset.text;

        if (value === "") {
            // "All" option - clear all selections
            this.clearAll();
            return;
        }

        if (this.selectedValues.has(value)) {
            this.selectedValues.delete(value);
            option.classList.remove("selected");
        } else {
            this.selectedValues.add(value);
            option.classList.add("selected");
        }

        this.updateDisplay();
        this.updateHiddenInputs();
        
        // Dispatch custom event for vendor filtering
        document.dispatchEvent(new CustomEvent("vendorMultiSelectChange", {
            detail: { fieldName: this.fieldName, selectedValues: Array.from(this.selectedValues) }
        }));
    }

    clearAll() {
        this.selectedValues.clear();
        this.options.forEach((option) => {
            option.classList.remove("selected");
        });
        this.updateDisplay();
        this.updateHiddenInputs();
        
        // Dispatch custom event for vendor filtering
        document.dispatchEvent(new CustomEvent("vendorMultiSelectChange", {
            detail: { fieldName: this.fieldName, selectedValues: [] }
        }));
    }

    updateDisplay() {
        const count = this.selectedValues.size;

        if (count === 0) {
            if (this.placeholder) {
                this.placeholder.style.display = "block";
            }
            if (this.valuesContainer) {
                this.valuesContainer.style.display = "none";
            }
            if (this.placeholder) {
                this.placeholder.textContent = this.placeholderText;
            }
        } else {
            if (this.placeholder) {
                this.placeholder.style.display = "none";
            }
            if (this.valuesContainer) {
                this.valuesContainer.style.display = "flex";
            }
            this.renderSelectedTags();
        }

        if (this.countSpan) {
            this.countSpan.textContent = `${count} selected`;
        }
    }

    renderSelectedTags() {
        if (!this.valuesContainer) return;
        
        this.valuesContainer.innerHTML = "";

        const maxVisible = 1;
        let visibleCount = 0;

        for (const value of this.selectedValues) {
            if (visibleCount >= maxVisible) {
                const remaining = this.selectedValues.size - visibleCount;
                const moreTag = this.createTag(
                    `+${remaining} more`,
                    null,
                    false
                );
                this.valuesContainer.appendChild(moreTag);
                break;
            }

            const option = this.findOptionByValue(value);
            if (option) {
                const text = option.dataset.text;
                const tag = this.createTag(text, value);
                this.valuesContainer.appendChild(tag);
                visibleCount++;
            }
        }
    }

    createTag(text, value, removable = true) {
        const tag = document.createElement("div");
        tag.className = "multi-select-tag";

        const textSpan = document.createElement("span");
        textSpan.className = "multi-select-tag-text";
        textSpan.textContent = text;
        tag.appendChild(textSpan);

        if (removable && value) {
            const removeBtn = document.createElement("span");
            removeBtn.className = "multi-select-tag-remove";
            removeBtn.innerHTML = "×";
            removeBtn.addEventListener("click", (e) => {
                e.stopPropagation();
                this.removeValue(value);
            });
            tag.appendChild(removeBtn);
        }

        return tag;
    }

    removeValue(value) {
        this.selectedValues.delete(value);
        const option = this.findOptionByValue(value);
        if (option) {
            option.classList.remove("selected");
        }
        this.updateDisplay();
        this.updateHiddenInputs();
        
        // Dispatch custom event for vendor filtering
        document.dispatchEvent(new CustomEvent("vendorMultiSelectChange", {
            detail: { fieldName: this.fieldName, selectedValues: Array.from(this.selectedValues) }
        }));
    }

    findOptionByValue(value) {
        return Array.from(this.options).find(
            (option) => option.dataset.value === value
        );
    }

    filterOptions(searchTerm) {
        if (!this.options) return;
        
        const term = searchTerm.toLowerCase();

        this.options.forEach((option) => {
            const text = option.dataset.text.toLowerCase();
            const matches = text.includes(term);
            option.style.display = matches ? "flex" : "none";
        });
    }

    updateHiddenInputs() {
        // Remove existing hidden inputs for this field
        const existingInputs = document.querySelectorAll(
            `input[name="${this.fieldName}"]`
        );
        existingInputs.forEach((input) => input.remove());

        // Add new hidden inputs
        this.selectedValues.forEach((value) => {
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = this.fieldName;
            input.value = value;
            this.container.appendChild(input);
        });
    }
}

// Initialize all multi-select dropdowns for vendors
document.addEventListener("DOMContentLoaded", function () {
    const containers = document.querySelectorAll(".multi-select-container");
    containers.forEach((container) => {
        new MultiSelectDropdown(container);
    });
});

// Auto-select multi-select options based on URL parameters
document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);

    // Configuration mapping for parameter handling
    const parameterConfigs = [
        {
            paramName: "status[]",
            selectorId: "status-select",
        },
        {
            paramName: "approval_status[]",
            selectorId: "approval-status-select",
        },
        {
            paramName: "region_id[]",
            selectorId: "region-select",
        },
        {
            paramName: "district_id[]",
            selectorId: "district-select",
        },
        {
            paramName: "area_id[]",
            selectorId: "area-select",
        },
    ];

    /**
     * Process URL parameters and trigger clicks on matching options
     * @param {string} paramName - URL parameter name
     * @param {string} selectorId - ID of the multi-select container
     */
    function processUrlParameter(paramName, selectorId) {
        const parameterValues = urlParams.getAll(paramName);

        if (parameterValues.length === 0) return;

        // Use more specific selector for better performance
        const containerSelector = `#${selectorId}`;

        parameterValues.forEach((value) => {
            if (!value) return; // Skip empty values

            const optionSelector = `${containerSelector} .multi-select-option[data-value="${value}"]`;
            const selectedOption = document.querySelector(optionSelector);

            if (selectedOption) {
                // Small delay to ensure multi-select is initialized
                setTimeout(() => {
                    selectedOption.click();
                }, 100);
            }
        });
    }

    // Process all configured parameters after a short delay to ensure multi-selects are initialized
    setTimeout(() => {
        parameterConfigs.forEach(({ paramName, selectorId }) => {
            processUrlParameter(paramName, selectorId);
        });
    }, 200);
});

// Enhanced Vendor Filtering with Real-time AJAX
document.addEventListener("DOMContentLoaded", function () {
    // Wait for multi-selects to be initialized
    setTimeout(() => {
        setupVendorFiltering();
    }, 300);
});

function setupVendorFiltering() {
    // Listen for multi-select changes
    document.addEventListener("vendorMultiSelectChange", function (e) {
        // Debounce filter updates
        clearTimeout(window.vendorFilterTimeout);
        window.vendorFilterTimeout = setTimeout(() => {
            if (window.loadVendors) {
                window.loadVendors(1);
            }
        }, 300);
    });

    // Also listen for direct option clicks (backup)
    document.addEventListener("click", function (e) {
        if (
            e.target.closest(".multi-select-option") &&
            !e.target.closest(".multi-select-search")
        ) {
            clearTimeout(window.vendorFilterTimeout);
            window.vendorFilterTimeout = setTimeout(() => {
                if (window.loadVendors) {
                    window.loadVendors(1);
                }
            }, 300);
        }
    });

    // Listen for clear button clicks
    document.querySelectorAll(".multi-select-clear").forEach((button) => {
        button.addEventListener("click", () => {
            clearTimeout(window.vendorFilterTimeout);
            window.vendorFilterTimeout = setTimeout(() => {
                if (window.loadVendors) {
                    window.loadVendors(1);
                }
            }, 300);
        });
    });
}

