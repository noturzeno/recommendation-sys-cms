@extends('admin.layouts.app')

@section('title', 'Email Marketing')
@section('page-title', 'Email Marketing')

@push('styles')
<style>
/* Modern Color Palette */
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
    --warning-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    --info-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* Email Composition Styles */
.email-composer {
    background: white;
    border-radius: 0.75rem;
    box-shadow: rgba(0, 0, 0, 0.04) 0px 4px 18px,
                rgba(0, 0, 0, 0.027) 0px 2.025px 7.84688px,
                rgba(0, 0, 0, 0.02) 0px 0.8px 2.925px,
                rgba(0, 0, 0, 0.01) 0px 0.175px 1.04062px;
    border: 1px solid rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: all 0.3s ease;
}

.email-composer:hover {
    box-shadow: var(--shadow-lg);
}

/* Section Headers */
.section-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

.section-header i {
    font-size: 1.25rem;
    color: #0075de;
}

.section-header h3 {
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
    margin: 0;
}

/* Recipient Tags */
.recipient-tag {
    background: #0075de;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0.25rem;
    box-shadow: var(--shadow-sm);
    transition: all 0.2s ease;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.recipient-tag:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.recipient-tag .remove-tag {
    cursor: pointer;
    opacity: 0.9;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 1.25rem;
    height: 1.25rem;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
}

.recipient-tag .remove-tag:hover {
    opacity: 1;
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
}

/* Filter Badges */
.filter-badge {
    background: #f6f5f4;
    color: #615d59;
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0.25rem;
    border: 1px solid rgba(0, 0, 0, 0.1);
    transition: all 0.2s ease;
}

.filter-badge:hover {
    background: #efedeb;
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}

.filter-badge .remove-filter {
    cursor: pointer;
    color: #6b7280;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 1.25rem;
    height: 1.25rem;
    border-radius: 50%;
    background: rgba(239, 68, 68, 0.1);
}

.filter-badge .remove-filter:hover {
    color: #ef4444;
    background: rgba(239, 68, 68, 0.2);
    transform: rotate(90deg);
}

/* Recipient Count */
.recipient-count {
    background: #f2f9ff;
    color: #0075de;
    padding: 0.75rem 1.5rem;
    border-radius: 0.75rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: var(--shadow-sm);
    border: 1px solid rgba(0, 117, 222, 0.25);
    transition: all 0.2s ease;
}

.recipient-count:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

/* Template Preview */
.template-preview {
    border: 1px dashed #dddddd;
    border-radius: 0.75rem;
    padding: 2rem;
    text-align: center;
    background: #fafafa;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.template-preview::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s;
}

.template-preview:hover::before {
    left: 100%;
}

.template-preview:hover {
    border-color: #097fe8;
    background: #f2f9ff;
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.template-preview.selected {
    border-color: #097fe8;
    background: #f2f9ff;
    box-shadow: 0 0 0 3px rgba(9, 127, 232, 0.12), var(--shadow-md);
    transform: translateY(-2px);
}

.template-preview i {
    transition: all 0.3s ease;
}

.template-preview:hover i,
.template-preview.selected i {
    transform: scale(1.1);
}

/* Email Preview */
.email-preview {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    padding: 2rem;
    max-height: 500px;
    overflow-y: auto;
    box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);
}

/* Rich Editor */
.rich-editor {
    min-height: 350px;
    border: 1px solid #d1d5db;
    border-radius: 0.75rem;
    padding: 1.5rem;
    background: white;
    transition: all 0.2s ease;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    line-height: 1.75;
}

.rich-editor:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.rich-editor[data-placeholder]:empty::before {
    content: attr(data-placeholder);
    color: #9ca3af;
    font-style: italic;
}

/* Editor Toolbar */
.editor-toolbar {
    border-bottom: 1px solid #e5e7eb;
    padding: 0.75rem;
    background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    border-radius: 0.75rem 0.75rem 0 0;
    display: flex;
    align-items: center;
    gap: 0.25rem;
    flex-wrap: wrap;
}

.editor-toolbar button {
    padding: 0.5rem 0.75rem;
    color: #4b5563;
    border-radius: 0.5rem;
    transition: all 0.2s ease;
    border: 1px solid transparent;
}

.editor-toolbar button:hover {
    background: white;
    color: #111827;
    border-color: #d1d5db;
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}

.editor-toolbar button:active {
    transform: translateY(0);
}

.editor-toolbar .divider {
    width: 1px;
    height: 1.5rem;
    background: #d1d5db;
    margin: 0 0.25rem;
}

/* User Suggestions Dropdown */
.user-suggestions {
    position: absolute;
    top: calc(100% + 0.5rem);
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    box-shadow: var(--shadow-xl);
    max-height: 300px;
    overflow-y: auto;
    z-index: 50;
    animation: slideDown 0.2s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.user-suggestion {
    padding: 1rem;
    cursor: pointer;
    border-bottom: 1px solid #f3f4f6;
    transition: all 0.2s ease;
}

.user-suggestion:last-child {
    border-bottom: none;
}

.user-suggestion:hover {
    background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    transform: translateX(4px);
}

.user-suggestion.selected {
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    border-left: 3px solid #667eea;
}

/* Input Fields */
.modern-input {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid #dddddd;
    border-radius: 0.75rem;
    font-size: 0.875rem;
    transition: all 0.2s ease;
    background: white;
}

.modern-input:focus {
    outline: none;
    border-color: #097fe8;
    box-shadow: 0 0 0 3px rgba(9, 127, 232, 0.12);
}

.modern-input::placeholder {
    color: #9ca3af;
}

/* Select Fields */
.modern-select {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid #dddddd;
    border-radius: 0.75rem;
    font-size: 0.875rem;
    transition: all 0.2s ease;
    background: white;
    cursor: pointer;
}

.modern-select:focus {
    outline: none;
    border-color: #097fe8;
    box-shadow: 0 0 0 3px rgba(9, 127, 232, 0.12);
}

/* Buttons */
.btn-modern {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    font-size: 0.875rem;
    font-weight: 600;
    border-radius: 0.375rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid transparent;
    cursor: pointer;
    position: relative;
}

.btn-modern:hover {
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-modern:active {
    transform: translateY(0);
}

.btn-primary {
    background: #0075de;
    color: white;
}

.btn-success {
    background: #0075de;
    color: white;
}

.btn-warning {
    background: #dd5b00;
    color: white;
}

.btn-info {
    background: #31302e;
    color: white;
}

.btn-secondary {
    background: #ffffff;
    color: #615d59;
    border-color: rgba(0, 0, 0, 0.1);
}

/* Loading Spinner */
.loading-spinner {
    display: inline-block;
    width: 1.25rem;
    height: 1.25rem;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: white;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Modal Enhancements — aligned with DESIGN.md / .admin-modal-overlay */
.modal-backdrop {
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    background: rgba(49, 48, 46, 0.4);
    animation: fadeIn 0.3s ease;
}

.modal-content {
    animation: slideUp 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Email Template Styles */
.email-template {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    line-height: 1.75;
    color: #374151;
}

.email-header {
    background: var(--primary-gradient);
    color: white;
    padding: 3rem 2rem;
    text-align: center;
    border-radius: 0.75rem 0.75rem 0 0;
}

.email-content {
    padding: 2.5rem;
    background: white;
}

.email-footer {
    background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    padding: 2rem;
    text-align: center;
    border-radius: 0 0 0.75rem 0.75rem;
    border-top: 1px solid #e5e7eb;
}

/* Empty States */
.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    color: #6b7280;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

/* Section Dividers */
.section-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, #e5e7eb, transparent);
    margin: 2rem 0;
}

/* Checkbox and Radio Modern Styles */
.modern-checkbox,
.modern-radio {
    width: 1.25rem;
    height: 1.25rem;
    border: 2px solid #d1d5db;
    border-radius: 0.375rem;
    transition: all 0.2s ease;
    cursor: pointer;
}

.modern-radio {
    border-radius: 50%;
}

.modern-checkbox:checked,
.modern-radio:checked {
    background: var(--primary-gradient);
    border-color: #667eea;
}

/* Custom Scrollbar */
.custom-scrollbar::-webkit-scrollbar {
    width: 8px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #cbd5e1 0%, #94a3b8 100%);
    border-radius: 4px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
}

/* Responsive Design */
@media (max-width: 768px) {
    .email-composer {
        margin: 0 -1rem;
        border-radius: 0.5rem;
    }
    
    .template-preview {
        padding: 1.5rem;
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* Smooth Transitions */
.fade-in {
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Success/Error Notifications */
.notification {
    position: fixed;
    top: 2rem;
    right: 2rem;
    padding: 1rem 1.5rem;
    border-radius: 0.75rem;
    box-shadow: var(--shadow-xl);
    z-index: 9999;
    animation: slideInRight 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    max-width: 400px;
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(100%);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.notification-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
}

.notification-error {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
}

.mailing-admin-page {
    color: rgba(0, 0, 0, 0.95);
}

.mailing-soft-shadow {
    box-shadow: rgba(0, 0, 0, 0.04) 0px 4px 18px,
                rgba(0, 0, 0, 0.027) 0px 2.025px 7.84688px,
                rgba(0, 0, 0, 0.02) 0px 0.8px 2.925px,
                rgba(0, 0, 0, 0.01) 0px 0.175px 1.04062px;
}
</style>
@endpush

@section('content')
<div class="p-6 mailing-admin-page">
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header Section -->
    <div class="bg-white rounded-xl border border-black/10 overflow-hidden mailing-soft-shadow">
        <div class="px-6 py-5 bg-white border-b border-black/10">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-[#0075de] rounded-xl flex items-center justify-center shadow-sm">
                        <i class="fas fa-envelope-open-text text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px]">Email Marketing</h2>
                        <p class="mt-1 text-sm text-[#615d59]">Create and send targeted emails to your users</p>
                    </div>
                </div>
                <div class="mt-4 sm:mt-0 flex items-center gap-3 flex-wrap">
                    <!-- Save Draft Button -->
                    <button id="save-draft-btn" class="btn-modern btn-secondary">
                        <i class="fas fa-save"></i>
                        <span>Save Draft</span>
                    </button>
                    
                    <!-- Preview Button -->
                    <button id="preview-btn" class="btn-modern btn-info">
                        <i class="fas fa-eye"></i>
                        <span>Preview</span>
                    </button>
                    
                    <!-- Send Test Button -->
                    <button id="send-test-btn" class="btn-modern btn-warning">
                        <i class="fas fa-paper-plane"></i>
                        <span>Send Test</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Email Composer -->
    <div class="email-composer">
        <form id="email-form">
            @csrf
            <div class="p-8 space-y-8">
                <!-- Recipients Section -->
                <div class="bg-white rounded-xl p-6 border border-black/10">
                    <div class="section-header">
                        <i class="fas fa-user s"></i>
                        <h3>Recipients</h3>
                    </div>
                    
                    <!-- Recipient Input with Suggestions -->
                    <div class="relative mb-4">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" id="recipient-input" placeholder="Type email addresses or names to search users..." 
                               class="modern-input pl-12 pr-4">
                        <div id="user-suggestions" class="user-suggestions hidden custom-scrollbar"></div>
                    </div>
                    
                    <!-- Selected Recipients -->
                    <div id="recipient-tags" class="mt-4 flex flex-wrap gap-2 min-h-[3rem]">
                        <!-- Recipient tags will be added here -->
                    </div>
                    
                    <!-- Recipient Count -->
                    <div class="mt-4">
                        <span id="recipient-count" class="recipient-count">
                            <i class="fas fa-user s"></i>
                            <span id="recipient-count-text">0 recipients selected</span>
                        </span>
                    </div>
                </div>

                <!-- User Filtering Section -->
                <div class="bg-white rounded-xl p-6 border border-black/10">
                    <div class="section-header">
                        <i class="fas fa-filter"></i>
                        <h3>Filter Recipients</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <!-- Role Filter -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                <i class="fas fa-user -tag text-indigo-500"></i>
                                <span>User Role</span>
                            </label>
                            <select id="role-filter" class="modern-select">
                                <option value="">All Roles</option>
                                <option value="admin">Admin</option>
                                <option value="vendor">Vendor</option>
                                <option value="customer">Customer</option>
                            </select>
                        </div>
                        
                        <!-- Status Filter -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                <i class="fas fa-circle text-green-500"></i>
                                <span>Account Status</span>
                            </label>
                            <select id="status-filter" class="modern-select">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                        
                    </div>
                    
                    <!-- Additional Filters -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <!-- Email Notifications Filter -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                <i class="fas fa-bell text-blue-500"></i>
                                <span>Email Notifications</span>
                            </label>
                            <select id="email-notifications-filter" class="modern-select">
                                <option value="">All Users</option>
                                <option value="enabled">Enabled</option>
                                <option value="disabled">Disabled</option>
                            </select>
                        </div>
                        
                        <!-- Date Range Filter -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                <i class="fas fa-calendar-alt text-purple-500"></i>
                                <span>Registration Date</span>
                            </label>
                            <select id="date-range-filter" class="modern-select">
                                <option value="">All Time</option>
                                <option value="last_7_days">Last 7 Days</option>
                                <option value="last_30_days">Last 30 Days</option>
                                <option value="last_90_days">Last 90 Days</option>
                                <option value="last_year">Last Year</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Active Filters Display -->
                    <div id="active-filters" class="mt-4 flex flex-wrap gap-2 min-h-[2.5rem]">
                        <!-- Active filter badges will be added here -->
                    </div>
                    
                    <!-- Apply Filters Button -->
                    <div class="mt-6 flex gap-3">
                        <button type="button" id="apply-filters-btn" class="btn-modern btn-primary">
                            <i class="fas fa-filter"></i>
                            <span>Apply Filters</span>
                        </button>
                        <button type="button" id="clear-filters-btn" class="btn-modern btn-secondary">
                            <i class="fas fa-times"></i>
                            <span>Clear All</span>
                        </button>
                    </div>
                </div>

                <!-- Email Content Section -->
                <div class="space-y-6 bg-white rounded-xl p-6 border border-black/10">
                    <!-- Subject Line -->
                    <div>
                        <div class="section-header">
                            <i class="fas fa-tag"></i>
                            <h3>Subject Line</h3>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="text" id="email-subject" name="subject" placeholder="Enter email subject..." 
                                   class="modern-input pl-12">
                        </div>
                    </div>
                    
                    <!-- Email Templates -->
                    <div>
                        <div class="section-header">
                            <i class="fas fa-palette"></i>
                            <h3>Email Template</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="template-preview" data-template="blank">
                                <i class="fas fa-file-alt text-4xl text-gray-400 mb-3"></i>
                                <h3 class="font-semibold text-gray-900 mb-1">Blank Template</h3>
                                <p class="text-sm text-gray-500">Start from scratch</p>
                            </div>
                            <div class="template-preview" data-template="newsletter">
                                <i class="fas fa-newspaper text-4xl text-blue-500 mb-3"></i>
                                <h3 class="font-semibold text-gray-900 mb-1">Newsletter</h3>
                                <p class="text-sm text-gray-500">Professional newsletter layout</p>
                            </div>
                            <div class="template-preview" data-template="promotion">
                                <i class="fas fa-bullhorn text-4xl text-green-500 mb-3"></i>
                                <h3 class="font-semibold text-gray-900 mb-1">Promotion</h3>
                                <p class="text-sm text-gray-500">Marketing promotion template</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Email Content Editor -->
                    <div>
                        <div class="section-header">
                            <i class="fas fa-edit"></i>
                            <h3>Email Content</h3>
                        </div>
                        <textarea id="email-content" name="content" class="modern-input" rows="14"><p>Write your email content here...</p></textarea>
                    </div>
                    
                    <!-- Email Preview -->
                    <div id="email-preview-section" class="hidden">
                        <div class="section-header">
                            <i class="fas fa-eye"></i>
                            <h3>Preview</h3>
                        </div>
                        <div id="email-preview" class="email-preview custom-scrollbar">
                            <!-- Email preview will be rendered here -->
                        </div>
                    </div>
                </div>

                <!-- Send Options -->
                <div class="bg-white rounded-xl p-6 border border-black/10">
                    <div class="section-header">
                        <i class="fas fa-paper-plane"></i>
                        <h3>Send Options</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Send Schedule -->
                        <div class="bg-white rounded-lg p-5 shadow-sm border border-gray-200">
                            <label class="block text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                                <i class="fas fa-clock text-green-500"></i>
                                <span>Send Schedule</span>
                            </label>
                            <div class="space-y-4">
                                <label class="flex items-center p-3 rounded-lg border-2 border-gray-200 hover:border-indigo-300 hover:bg-indigo-50 cursor-pointer transition-all">
                                    <input type="radio" name="send_schedule" value="now" checked class="mr-3 w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-sm font-medium text-gray-700">Send Now</span>
                                </label>
                                <label class="flex items-center p-3 rounded-lg border-2 border-gray-200 hover:border-indigo-300 hover:bg-indigo-50 cursor-pointer transition-all">
                                    <input type="radio" name="send_schedule" value="scheduled" class="mr-3 w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-sm font-medium text-gray-700">Schedule for later</span>
                                </label>
                            </div>
                            
                            <!-- Schedule Date/Time -->
                            <div id="schedule-datetime" class="mt-4 hidden space-y-3">
                                <input type="date" id="schedule-date" class="modern-input w-full">
                                <input type="time" id="schedule-time" class="modern-input w-full">
                            </div>
                        </div>
                        
                        <!-- Additional Options -->
                        <div class="bg-white rounded-lg p-5 shadow-sm border border-gray-200">
                            <label class="block text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                                <i class="fas fa-cog text-blue-500"></i>
                                <span>Additional Options</span>
                            </label>
                            <div class="space-y-4">
                                <label class="flex items-center p-3 rounded-lg border-2 border-gray-200 hover:border-indigo-300 hover:bg-indigo-50 cursor-pointer transition-all">
                                    <input type="checkbox" name="track_opens" checked class="mr-3 w-4 h-4 text-indigo-600 focus:ring-indigo-500 rounded">
                                    <span class="text-sm font-medium text-gray-700">Track email opens</span>
                                </label>
                                <label class="flex items-center p-3 rounded-lg border-2 border-gray-200 hover:border-indigo-300 hover:bg-indigo-50 cursor-pointer transition-all">
                                    <input type="checkbox" name="track_clicks" checked class="mr-3 w-4 h-4 text-indigo-600 focus:ring-indigo-500 rounded">
                                    <span class="text-sm font-medium text-gray-700">Track link clicks</span>
                                </label>
                                <label class="flex items-center p-3 rounded-lg border-2 border-gray-200 hover:border-indigo-300 hover:bg-indigo-50 cursor-pointer transition-all">
                                    <input type="checkbox" name="send_copy_to_admin" class="mr-3 w-4 h-4 text-indigo-600 focus:ring-indigo-500 rounded">
                                    <span class="text-sm font-medium text-gray-700">Send copy to admin</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="px-8 py-6 bg-[#fafafa] border-t border-black/10">
                <div class="flex flex-col sm:flex-row justify-between gap-4">
                    <div class="flex flex-wrap gap-3">
                        <button type="button" id="save-draft-btn-bottom" class="btn-modern btn-secondary">
                            <i class="fas fa-save"></i>
                            <span>Save Draft</span>
                        </button>
                        <button type="button" id="preview-btn-bottom" class="btn-modern btn-info">
                            <i class="fas fa-eye"></i>
                            <span>Preview</span>
                        </button>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" id="send-test-btn-bottom" class="btn-modern btn-warning">
                            <i class="fas fa-paper-plane"></i>
                            <span>Send Test</span>
                        </button>
                        <button type="submit" id="send-email-btn" class="btn-modern btn-success">
                            <i class="fas fa-paper-plane"></i>
                            <span>Send Email</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
</div>

<!-- Test Email Modal -->
<div id="test-email-modal" class="admin-modal-overlay z-50 hidden">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="admin-system-card max-w-md w-full overflow-hidden modal-content">
            <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa] flex justify-between items-center gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 shrink-0 rounded-lg border border-black/10 bg-white flex items-center justify-center">
                        <i class="fas fa-paper-plane text-[#0075de]"></i>
                    </div>
                    <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight truncate">Send Test Email</h3>
                </div>
                <button type="button" onclick="closeTestEmailModal()" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 shrink-0">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6 bg-white space-y-4">
                <div>
                    <label for="test-email-address" class="block text-sm font-semibold text-[rgba(0,0,0,0.95)] mb-2">Test Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" id="test-email-address" placeholder="Enter test email address..." 
                               class="modern-input pl-12">
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-2 border-t border-black/10 -mx-6 px-6 pb-0">
                    <button type="button" onclick="closeTestEmailModal()" class="px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                        <span>Cancel</span>
                    </button>
                    <button type="button" id="send-test-confirm" class="px-4 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 inline-flex items-center gap-2">
                        <i class="fas fa-paper-plane"></i>
                        <span>Send Test</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div id="preview-modal" class="admin-modal-overlay z-50 hidden">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="admin-system-card max-w-4xl w-full max-h-[calc(100vh-2rem)] overflow-hidden flex flex-col modal-content">
            <div class="px-6 py-4 border-b border-black/10 bg-[#fafafa] flex justify-between items-center gap-3 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 shrink-0 rounded-lg border border-black/10 bg-white flex items-center justify-center">
                        <i class="fas fa-eye text-[#0075de]"></i>
                    </div>
                    <h3 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight truncate">Email Preview</h3>
                </div>
                <button type="button" onclick="closePreviewModal()" class="text-[#a39e98] hover:text-[#615d59] p-2 rounded-[8px] hover:bg-black/[0.04] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 shrink-0">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto custom-scrollbar p-6 bg-white min-h-0">
                <div id="preview-content" class="email-template">
                    <!-- Preview content will be rendered here -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Global variables
    let selectedRecipients = [];
    let activeFilters = {};
    let userSuggestions = [];
    let selectedTemplate = 'blank';
    let isDraftSaved = false;

    // Initialize the page
    init();

    function init() {
        setupEventListeners();
        loadUserSuggestions();
        setupTinyMceEditor();
        setupTemplateSelection();
        setupScheduleToggle();
    }

    // Event Listeners
    function setupEventListeners() {
        // Recipient input
        const recipientInput = document.getElementById('recipient-input');
        recipientInput.addEventListener('input', debounce(handleRecipientInput, 300));
        recipientInput.addEventListener('keydown', handleRecipientKeydown);
        recipientInput.addEventListener('blur', hideSuggestions);

        // Filter buttons
        document.getElementById('apply-filters-btn').addEventListener('click', applyFilters);
        document.getElementById('clear-filters-btn').addEventListener('click', clearFilters);

        // Action buttons
        document.getElementById('save-draft-btn').addEventListener('click', saveDraft);
        document.getElementById('save-draft-btn-bottom').addEventListener('click', saveDraft);
        document.getElementById('preview-btn').addEventListener('click', previewEmail);
        document.getElementById('preview-btn-bottom').addEventListener('click', previewEmail);
        document.getElementById('send-test-btn').addEventListener('click', openTestEmailModal);
        document.getElementById('send-test-btn-bottom').addEventListener('click', openTestEmailModal);
        document.getElementById('send-email-btn').addEventListener('click', sendEmail);

        // Test email modal
        document.getElementById('send-test-confirm').addEventListener('click', sendTestEmail);

        // Form submission
        document.getElementById('email-form').addEventListener('submit', handleFormSubmit);
    }

    // Recipient Management
    async function handleRecipientInput(e) {
        const query = e.target.value.trim();
        if (query.length < 2) {
            hideSuggestions();
            return;
        }

        try {
            const response = await fetch(`{{ route('admin.api.users.search') }}?q=${encodeURIComponent(query)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (response.ok) {
                const data = await response.json();
                userSuggestions = data.data || [];
                showSuggestions();
            }
        } catch (error) {
            console.error('Error fetching user suggestions:', error);
        }
    }

    function handleRecipientKeydown(e) {
        const suggestions = document.getElementById('user-suggestions');
        const visibleSuggestions = suggestions.querySelectorAll('.user-suggestion:not(.hidden)');
        let selectedIndex = -1;

        // Find currently selected suggestion
        visibleSuggestions.forEach((suggestion, index) => {
            if (suggestion.classList.contains('selected')) {
                selectedIndex = index;
            }
        });

        switch (e.key) {
            case 'ArrowDown':
                e.preventDefault();
                if (selectedIndex < visibleSuggestions.length - 1) {
                    if (selectedIndex >= 0) {
                        visibleSuggestions[selectedIndex].classList.remove('selected');
                    }
                    visibleSuggestions[selectedIndex + 1].classList.add('selected');
                }
                break;
            case 'ArrowUp':
                e.preventDefault();
                if (selectedIndex > 0) {
                    visibleSuggestions[selectedIndex].classList.remove('selected');
                    visibleSuggestions[selectedIndex - 1].classList.add('selected');
                }
                break;
            case 'Enter':
                e.preventDefault();
                if (selectedIndex >= 0) {
                    selectUser(userSuggestions[selectedIndex]);
                }
                break;
            case 'Escape':
                hideSuggestions();
                break;
        }
    }

    function showSuggestions() {
        const suggestions = document.getElementById('user-suggestions');
        const suggestionsList = suggestions.querySelector('.user-suggestions-list') || createSuggestionsList();
        
        suggestionsList.innerHTML = userSuggestions.map(user => `
            <div class="user-suggestion" data-user-id="${user.id}">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user  text-primary text-sm"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <div class="text-sm font-medium text-gray-900">${user.name}</div>
                        <div class="text-sm text-gray-500">${user.email}</div>
                    </div>
                    <div class="ml-auto">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            ${user.role}
                        </span>
                    </div>
                </div>
            </div>
        `).join('');

        // Add click listeners
        suggestionsList.querySelectorAll('.user-suggestion').forEach(suggestion => {
            suggestion.addEventListener('click', () => {
                const userId = suggestion.dataset.userId;
                const user = userSuggestions.find(u => u.id == userId);
                selectUser(user);
            });
        });

        suggestions.classList.remove('hidden');
    }

    function createSuggestionsList() {
        const suggestions = document.getElementById('user-suggestions');
        const list = document.createElement('div');
        list.className = 'user-suggestions-list';
        suggestions.appendChild(list);
        return list;
    }

    function hideSuggestions() {
        setTimeout(() => {
            document.getElementById('user-suggestions').classList.add('hidden');
        }, 200);
    }

    function selectUser(user) {
        if (selectedRecipients.find(r => r.id === user.id)) {
            return; // User already selected
        }

        selectedRecipients.push(user);
        addRecipientTag(user);
        updateRecipientCount();
        hideSuggestions();
        document.getElementById('recipient-input').value = '';
    }

    function addRecipientTag(user) {
        const tagsContainer = document.getElementById('recipient-tags');
        const tag = document.createElement('span');
        tag.className = 'recipient-tag';
        tag.innerHTML = `
            ${user.name} (${user.email})
            <span class="remove-tag" onclick="removeRecipient(${user.id})">
                <i class="fas fa-times"></i>
            </span>
        `;
        tagsContainer.appendChild(tag);
    }

    function removeRecipient(userId) {
        selectedRecipients = selectedRecipients.filter(r => r.id !== userId);
        updateRecipientTags();
        updateRecipientCount();
    }

    function updateRecipientTags() {
        const tagsContainer = document.getElementById('recipient-tags');
        tagsContainer.innerHTML = '';
        selectedRecipients.forEach(user => addRecipientTag(user));
    }

    function updateRecipientCount() {
        const count = selectedRecipients.length;
        document.getElementById('recipient-count-text').textContent = `${count} recipient${count !== 1 ? 's' : ''} selected`;
    }

    // Filter Management
    function applyFilters() {
        const filters = {
            role: document.getElementById('role-filter').value,
            status: document.getElementById('status-filter').value,
            email_notifications: document.getElementById('email-notifications-filter').value,
            date_range: document.getElementById('date-range-filter').value
        };

        // Remove empty filters
        Object.keys(filters).forEach(key => {
            if (!filters[key]) {
                delete filters[key];
            }
        });

        activeFilters = filters;
        updateActiveFiltersDisplay();
        loadFilteredUsers();
    }

    function clearFilters() {
        document.getElementById('role-filter').value = '';
        document.getElementById('status-filter').value = '';
        document.getElementById('email-notifications-filter').value = '';
        document.getElementById('date-range-filter').value = '';
        
        activeFilters = {};
        updateActiveFiltersDisplay();
    }

    function updateActiveFiltersDisplay() {
        const container = document.getElementById('active-filters');
        container.innerHTML = '';

        Object.entries(activeFilters).forEach(([key, value]) => {
            const badge = document.createElement('span');
            badge.className = 'filter-badge';
            badge.innerHTML = `
                ${getFilterLabel(key)}: ${getFilterValueLabel(key, value)}
                <span class="remove-filter" onclick="removeFilter('${key}')">
                    <i class="fas fa-times"></i>
                </span>
            `;
            container.appendChild(badge);
        });
    }

    function getFilterLabel(key) {
        const labels = {
            role: 'Role',
            status: 'Status',
            email_notifications: 'Email Notifications',
            date_range: 'Registration Date'
        };
        return labels[key] || key;
    }

    function getFilterValueLabel(key, value) {
        const valueLabels = {
            role: { admin: 'Admin', vendor: 'Vendor', customer: 'Customer' },
            status: { active: 'Active', inactive: 'Inactive', suspended: 'Suspended' },
            email_notifications: { enabled: 'Enabled', disabled: 'Disabled' },
            date_range: { last_7_days: 'Last 7 Days', last_30_days: 'Last 30 Days', last_90_days: 'Last 90 Days', last_year: 'Last Year' }
        };
        return valueLabels[key]?.[value] || value;
    }

    function removeFilter(key) {
        delete activeFilters[key];
        updateActiveFiltersDisplay();
        loadFilteredUsers();
    }

    async function loadFilteredUsers() {
        if (Object.keys(activeFilters).length === 0) {
            return;
        }

        try {
            const params = new URLSearchParams(activeFilters);
            const response = await fetch(`{{ route('admin.api.users.filter') }}?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (response.ok) {
                const data = await response.json();
                const users = data.data || [];
                
                // Add filtered users to recipients
                users.forEach(user => {
                    if (!selectedRecipients.find(r => r.id === user.id)) {
                        selectedRecipients.push(user);
                    }
                });
                
                updateRecipientTags();
                updateRecipientCount();
            }
        } catch (error) {
            console.error('Error loading filtered users:', error);
        }
    }

    // Template Management
    function setupTemplateSelection() {
        document.querySelectorAll('.template-preview').forEach(preview => {
            preview.addEventListener('click', () => {
                // Remove selected class from all previews
                document.querySelectorAll('.template-preview').forEach(p => p.classList.remove('selected'));
                
                // Add selected class to clicked preview
                preview.classList.add('selected');
                
                // Set selected template
                selectedTemplate = preview.dataset.template;
                
                // Apply template content
                applyTemplate(selectedTemplate);
            });
        });
    }

    function applyTemplate(template) {
        switch (template) {
            case 'blank':
                setEmailContent('<p>Write your email content here...</p>');
                break;
            case 'newsletter':
                setEmailContent(`
                    <h2>Newsletter Title</h2>
                    <p>Dear [Name],</p>
                    <p>We hope this email finds you well. Here are the latest updates from our platform:</p>
                    <ul>
                        <li>Update 1</li>
                        <li>Update 2</li>
                        <li>Update 3</li>
                    </ul>
                    <p>Thank you for being part of our community!</p>
                    <p>Best regards,<br>The Team</p>
                `);
                break;
            case 'promotion':
                setEmailContent(`
                    <h2>🎉 Special Promotion!</h2>
                    <p>Dear [Name],</p>
                    <p>Don't miss out on our exclusive offer!</p>
                    <div style="background: #f0f9ff; padding: 20px; border-radius: 8px; margin: 20px 0;">
                        <h3>Limited Time Offer</h3>
                        <p>Get <strong>50% OFF</strong> on all courses!</p>
                        <p>Use code: <code>SAVE50</code></p>
                    </div>
                    <p>Hurry, this offer expires soon!</p>
                    <p>Best regards,<br>The Team</p>
                `);
                break;
        }
    }

    function setupTinyMceEditor() {
        tinymce.init({
            selector: '#email-content',
            menubar: 'file edit view insert format tools table help',
            height: 420,
            toolbar_mode: 'sliding',
            plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table wordcount help',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media table | removeformat code fullscreen help',
            branding: false,
            content_style: 'body { font-family: Inter, Arial, sans-serif; font-size: 14px; line-height: 1.7; }',
            file_picker_types: 'image media file',
            file_picker_callback: typeof window.getTinyMceLfmFilePickerCallback === 'function' ? window.getTinyMceLfmFilePickerCallback() : undefined
        });
    }

    function getEmailContent() {
        const editor = tinymce.get('email-content');
        if (editor) {
            return editor.getContent();
        }

        return document.getElementById('email-content').value;
    }

    function setEmailContent(content) {
        const editor = tinymce.get('email-content');
        if (editor) {
            editor.setContent(content || '');
            return;
        }

        document.getElementById('email-content').value = content || '';
    }

    // Schedule Toggle
    function setupScheduleToggle() {
        document.querySelectorAll('input[name="send_schedule"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const scheduleDatetime = document.getElementById('schedule-datetime');
                if (this.value === 'scheduled') {
                    scheduleDatetime.classList.remove('hidden');
                } else {
                    scheduleDatetime.classList.add('hidden');
                }
            });
        });
    }

    // Email Actions
    async function saveDraft() {
        const formData = getFormData();
        
        try {
            const response = await fetch('{{ route("admin.promote.mailing.save-draft") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            if (response.ok) {
                showSuccess('Draft saved successfully!');
                isDraftSaved = true;
            } else {
                showError('Failed to save draft');
            }
        } catch (error) {
            console.error('Error saving draft:', error);
            showError('An error occurred while saving the draft');
        }
    }

    function previewEmail() {
        const formData = getFormData();
        const previewContent = document.getElementById('preview-content');
        
        // Generate email preview
        const emailHtml = generateEmailPreview(formData);
        previewContent.innerHTML = emailHtml;
        
        // Show preview modal
        document.getElementById('preview-modal').classList.remove('hidden');
    }

    function generateEmailPreview(data) {
        const template = getEmailTemplate(data.template || 'blank');
        return template
            .replace('[Subject]', data.subject || 'No Subject')
            .replace('[Content]', data.content || 'No content')
            .replace('[Name]', 'John Doe'); // Example name for preview
    }

    function getEmailTemplate(template) {
        const templates = {
            blank: `
                <div class="email-template">
                    <div class="email-header">
                        <h1>[Subject]</h1>
                    </div>
                    <div class="email-content">
                        [Content]
                    </div>
                    <div class="email-footer">
                        <p>This email was sent from our platform.</p>
                    </div>
                </div>
            `,
            newsletter: `
                <div class="email-template">
                    <div class="email-header">
                        <h1>Newsletter</h1>
                        <p>Stay updated with our latest news</p>
                    </div>
                    <div class="email-content">
                        <h2>[Subject]</h2>
                        [Content]
                    </div>
                    <div class="email-footer">
                        <p>Thank you for subscribing to our newsletter!</p>
                        <p><a href="#">Unsubscribe</a> | <a href="#">Update Preferences</a></p>
                    </div>
                </div>
            `,
            promotion: `
                <div class="email-template">
                    <div class="email-header" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                        <h1>🎉 Special Offer!</h1>
                    </div>
                    <div class="email-content">
                        <h2>[Subject]</h2>
                        [Content]
                    </div>
                    <div class="email-footer">
                        <p>Don't miss out on our amazing deals!</p>
                        <p><a href="#">Shop Now</a> | <a href="#">Unsubscribe</a></p>
                    </div>
                </div>
            `
        };
        return templates[template] || templates.blank;
    }

    function openTestEmailModal() {
        document.getElementById('test-email-modal').classList.remove('hidden');
    }

    function closeTestEmailModal() {
        document.getElementById('test-email-modal').classList.add('hidden');
    }

    function closePreviewModal() {
        document.getElementById('preview-modal').classList.add('hidden');
    }

    async function sendTestEmail() {
        const testEmail = document.getElementById('test-email-address').value.trim();
        if (!testEmail) {
            showError('Please enter a test email address');
            return;
        }

        const formData = getFormData();
        formData.test_email = testEmail;

        try {
            const response = await fetch('{{ route("admin.promote.mailing.send-test") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            if (response.ok) {
                showSuccess('Test email sent successfully!');
                closeTestEmailModal();
            } else {
                const data = await response.json();
                showError(data.message || 'Failed to send test email');
            }
        } catch (error) {
            console.error('Error sending test email:', error);
            showError('An error occurred while sending the test email');
        }
    }

    async function sendEmail() {
        if (selectedRecipients.length === 0) {
            showError('Please select at least one recipient');
            return;
        }

        const formData = getFormData();
        
        try {
            const response = await fetch('{{ route("admin.promote.mailing.send") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            if (response.ok) {
                const data = await response.json();
                showSuccess(`Email sent successfully to ${data.recipient_count} recipients!`);
                // Reset form
                resetForm();
            } else {
                const data = await response.json();
                showError(data.message || 'Failed to send email');
            }
        } catch (error) {
            console.error('Error sending email:', error);
            showError('An error occurred while sending the email');
        }
    }

    function handleFormSubmit(e) {
        e.preventDefault();
        sendEmail();
    }

    function getFormData() {
        tinymce.triggerSave();
        return {
            recipients: selectedRecipients,
            filters: activeFilters,
            subject: document.getElementById('email-subject').value,
            content: getEmailContent(),
            template: selectedTemplate,
            send_schedule: document.querySelector('input[name="send_schedule"]:checked').value,
            schedule_datetime: document.getElementById('schedule-datetime').classList.contains('hidden') ? null : {
                date: document.getElementById('schedule-date').value,
                time: document.getElementById('schedule-time').value
            },
            track_opens: document.querySelector('input[name="track_opens"]').checked,
            track_clicks: document.querySelector('input[name="track_clicks"]').checked,
            send_copy_to_admin: document.querySelector('input[name="send_copy_to_admin"]').checked
        };
    }

    function resetForm() {
        selectedRecipients = [];
        activeFilters = {};
        selectedTemplate = 'blank';
        isDraftSaved = false;
        
        document.getElementById('email-form').reset();
        setEmailContent('<p>Write your email content here...</p>');
        document.getElementById('recipient-tags').innerHTML = '';
        document.getElementById('active-filters').innerHTML = '';
        updateRecipientCount();
        
        // Reset template selection
        document.querySelectorAll('.template-preview').forEach(p => p.classList.remove('selected'));
        document.querySelector('.template-preview[data-template="blank"]').classList.add('selected');
    }

    // Utility Functions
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

    function showSuccess(message) {
        showNotification(message, 'success');
    }

    function showError(message) {
        showNotification(message, 'error');
    }

    function showNotification(message, type) {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification');
        existingNotifications.forEach(notif => notif.remove());

        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        notification.innerHTML = `
            <i class="fas ${icon} text-lg"></i>
            <span class="font-medium">${message}</span>
        `;
        
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.style.opacity = '1';
            notification.style.transform = 'translateX(0)';
        }, 10);
        
        // Remove after 5 seconds
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        }, 5000);
        
        // Click to dismiss
        notification.addEventListener('click', () => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        });
    }

    // Load user suggestions on page load
    async function loadUserSuggestions() {
        try {
            const response = await fetch('{{ route("admin.api.users.search") }}?q=', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (response.ok) {
                const data = await response.json();
                userSuggestions = data.data || [];
            }
        } catch (error) {
            console.error('Error loading user suggestions:', error);
        }
    }

    // Global functions for inline event handlers
    window.removeRecipient = removeRecipient;
    window.removeFilter = removeFilter;
    window.closeTestEmailModal = closeTestEmailModal;
    window.closePreviewModal = closePreviewModal;
});
</script>
@endpush
