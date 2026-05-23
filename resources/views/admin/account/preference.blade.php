@extends('admin.layouts.app')

@section('title', 'Admin Preferences')
@section('page-title', 'My Preferences')

@push('styles')
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
    .preference-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.06);
    }

    .preference-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .preference-item:first-child {
        padding-top: 0;
    }

    .preference-label {
        flex: 1;
        min-width: 0;
    }

    .preference-label h4 {
        font-size: 0.875rem;
        font-weight: 600;
        color: rgba(0, 0, 0, 0.95);
        margin-bottom: 0.25rem;
    }

    .preference-label p {
        font-size: 0.8125rem;
        color: #615d59;
        line-height: 1.4;
    }

    .preference-control {
        flex: 0 0 auto;
    }

    .admin-pref-toggle {
        position: relative;
        display: inline-block;
        width: 2.75rem;
        height: 1.375rem;
    }

    .admin-pref-toggle input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .admin-pref-toggle .admin-pref-slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background: rgba(163, 158, 152, 0.45);
        transition: background 0.2s ease;
        border-radius: 999px;
    }

    .admin-pref-toggle .admin-pref-slider::before {
        position: absolute;
        content: "";
        height: 1.0625rem;
        width: 1.0625rem;
        left: 0.15625rem;
        bottom: 0.15625rem;
        background: #fff;
        transition: transform 0.2s ease;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
    }

    .admin-pref-toggle input:checked + .admin-pref-slider {
        background: #0075de;
    }

    .admin-pref-toggle input:checked + .admin-pref-slider::before {
        transform: translateX(1.25rem);
    }

    .admin-pref-toggle input:focus-visible + .admin-pref-slider {
        box-shadow: 0 0 0 3px rgba(9, 127, 232, 0.35);
    }

    .theme-preview {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 8px;
        border: 2px solid rgba(0, 0, 0, 0.1);
        cursor: pointer;
        transition: border-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    }

    .theme-preview:hover {
        border-color: #0075de;
        transform: scale(1.06);
    }

    .theme-preview.selected {
        border-color: #0075de;
        box-shadow: 0 0 0 3px rgba(0, 117, 222, 0.25);
    }

    .theme-light {
        background: linear-gradient(135deg, #ffffff 0%, #f6f5f4 100%);
    }

    .theme-dark {
        background: linear-gradient(135deg, #31302e 0%, #1a1918 100%);
    }

    .theme-auto {
        background: linear-gradient(135deg, #ffffff 0%, #31302e 100%);
    }

    .admin-pref-select {
        min-width: 12rem;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        background: #fff;
        color: rgba(0, 0, 0, 0.95);
    }

    .admin-pref-select:focus {
        outline: none;
        border-color: #097fe8;
        box-shadow: 0 0 0 3px rgba(9, 127, 232, 0.2);
    }
</style>
@endpush

@section('content')
<div class="space-y-8 max-w-[1200px]">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <h1 class="admin-account-page-title">My Preferences</h1>
            <p class="admin-account-page-sub">Customize timezone, appearance, notifications, and advanced defaults for the admin workspace.</p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <button type="button" id="resetPreferencesBtn"
                class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                <i class="fas fa-undo mr-2 text-[#a39e98]"></i>
                Reset to Default
            </button>
            <button type="button" id="refreshPreferences"
                class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                <i class="fas fa-sync-alt mr-2 text-[#a39e98]"></i>
                Refresh
            </button>
        </div>
    </div>

    <form id="preferencesForm" class="space-y-6">
        @csrf
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- General Preferences -->
        <div class="admin-system-card overflow-hidden">
            <div class="admin-account-section-head">
                <span class="admin-account-section-icon"><i class="fas fa-cog"></i></span>
                <span>General Settings</span>
            </div>
            <div class="p-5 space-y-0">
                <!-- Timezone -->
                <div class="preference-item">
                    <div class="preference-label">
                        <h4>Timezone</h4>
                        <p>Set your local timezone for accurate time display</p>
                    </div>
                    <div class="preference-control">
                        <select name="timezone" id="timezone" class="admin-pref-select w-full max-w-[14rem]">
                            @foreach($timezones as $tz)
                                <option value="{{ $tz }}" {{ $user->timezone === $tz ? 'selected' : '' }}>
                                    {{ $tz }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Language -->
                <div class="preference-item">
                    <div class="preference-label">
                        <h4>Language</h4>
                        <p>Choose your preferred interface language</p>
                    </div>
                    <div class="preference-control">
                        <select name="language" id="language" class="admin-pref-select w-full max-w-[14rem]">
                            @foreach($languages as $code => $name)
                                <option value="{{ $code }}" {{ $user->language === $code ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Date Format -->
                <div class="preference-item">
                    <div class="preference-label">
                        <h4>Date Format</h4>
                        <p>How dates should be displayed throughout the system</p>
                    </div>
                    <div class="preference-control">
                        <select name="date_format" id="date_format" class="admin-pref-select w-full max-w-[14rem]">
                            @foreach($dateFormats as $format => $example)
                                <option value="{{ $format }}" {{ $user->date_format === $format ? 'selected' : '' }}>
                                    {{ $example }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Time Format -->
                <div class="preference-item">
                    <div class="preference-label">
                        <h4>Time Format</h4>
                        <p>Choose between 12-hour or 24-hour time format</p>
                    </div>
                    <div class="preference-control">
                        <select name="time_format" id="time_format" class="admin-pref-select w-full max-w-[14rem]">
                            <option value="12h" {{ $user->time_format === '12h' ? 'selected' : '' }}>12-hour (AM/PM)</option>
                            <option value="24h" {{ $user->time_format === '24h' ? 'selected' : '' }}>24-hour</option>
                        </select>
                    </div>
                </div>

                <!-- Items Per Page -->
                <div class="preference-item">
                    <div class="preference-label">
                        <h4>Items Per Page</h4>
                        <p>Number of items to display in lists and tables</p>
                    </div>
                    <div class="preference-control">
                        <select name="items_per_page" id="items_per_page" class="admin-pref-select w-full max-w-[14rem]">
                            @for($i = 5; $i <= 100; $i += 5)
                                <option value="{{ $i }}" {{ $user->items_per_page == $i ? 'selected' : '' }}>
                                    {{ $i }} items
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appearance -->
        <div class="admin-system-card overflow-hidden">
            <div class="admin-account-section-head">
                <span class="admin-account-section-icon"><i class="fas fa-palette"></i></span>
                <span>Appearance</span>
            </div>
            <div class="p-5 space-y-0">
            <!-- Theme Selection -->
            <div class="preference-item">
                <div class="preference-label">
                    <h4>Theme</h4>
                    <p>Choose your preferred color scheme</p>
                </div>
                <div class="preference-control">
                    <div class="flex space-x-2">
                        <div class="theme-preview theme-light {{ $user->theme === 'light' ? 'selected' : '' }}" 
                             data-theme="light" title="Light Theme"></div>
                        <div class="theme-preview theme-dark {{ $user->theme === 'dark' ? 'selected' : '' }}" 
                             data-theme="dark" title="Dark Theme"></div>
                        <div class="theme-preview theme-auto {{ $user->theme === 'auto' ? 'selected' : '' }}" 
                             data-theme="auto" title="Auto (System)"></div>
                    </div>
                    <input type="hidden" name="theme" id="theme" value="{{ $user->theme }}">
                </div>
            </div>

            <!-- Compact Mode -->
            <div class="preference-item">
                <div class="preference-label">
                    <h4>Compact Mode</h4>
                    <p>Use smaller spacing and condensed layouts</p>
                </div>
                <div class="preference-control">
                    <label class="admin-pref-toggle">
                        <input type="checkbox" name="compact_mode" id="compact_mode" 
                               {{ $user->compact_mode ? 'checked' : '' }}>
                        <span class="admin-pref-slider"></span>
                    </label>
                </div>
            </div>

            <!-- Show Tooltips -->
            <div class="preference-item">
                <div class="preference-label">
                    <h4>Show Tooltips</h4>
                    <p>Display helpful tooltips on hover</p>
                </div>
                <div class="preference-control">
                    <label class="admin-pref-toggle">
                        <input type="checkbox" name="show_tooltips" id="show_tooltips" 
                               {{ $user->show_tooltips ? 'checked' : '' }}>
                        <span class="admin-pref-slider"></span>
                    </label>
                </div>
            </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="admin-system-card overflow-hidden">
            <div class="admin-account-section-head">
                <span class="admin-account-section-icon"><i class="fas fa-bell"></i></span>
                <span>Notifications</span>
            </div>
            <div class="p-5 space-y-0">
            <!-- Email Notifications -->
            <div class="preference-item">
                <div class="preference-label">
                    <h4>Email Notifications</h4>
                    <p>Receive important updates via email</p>
                </div>
                <div class="preference-control">
                    <label class="admin-pref-toggle">
                        <input type="checkbox" name="email_notifications" id="email_notifications" 
                               {{ $user->email_notifications ? 'checked' : '' }}>
                        <span class="admin-pref-slider"></span>
                    </label>
                </div>
            </div>

            <!-- Push Notifications -->
            <div class="preference-item">
                <div class="preference-label">
                    <h4>Push Notifications</h4>
                    <p>Receive browser push notifications</p>
                </div>
                <div class="preference-control">
                    <label class="admin-pref-toggle">
                        <input type="checkbox" name="push_notifications" id="push_notifications" 
                               {{ $user->push_notifications ? 'checked' : '' }}>
                        <span class="admin-pref-slider"></span>
                    </label>
                </div>
            </div>

            <!-- SMS Notifications -->
            <div class="preference-item">
                <div class="preference-label">
                    <h4>SMS Notifications</h4>
                    <p>Receive critical alerts via SMS</p>
                </div>
                <div class="preference-control">
                    <label class="admin-pref-toggle">
                        <input type="checkbox" name="sms_notifications" id="sms_notifications" 
                               {{ $user->sms_notifications ? 'checked' : '' }}>
                        <span class="admin-pref-slider"></span>
                    </label>
                </div>
            </div>
            </div>
        </div>

        <!-- Advanced Settings -->
        <div class="admin-system-card overflow-hidden">
            <div class="admin-account-section-head">
                <span class="admin-account-section-icon"><i class="fas fa-sliders-h"></i></span>
                <span>Advanced</span>
            </div>
            <div class="p-5 space-y-0">
            <!-- Auto Save -->
            <div class="preference-item">
                <div class="preference-label">
                    <h4>Auto Save</h4>
                    <p>Automatically save changes as you work</p>
                </div>
                <div class="preference-control">
                    <label class="admin-pref-toggle">
                        <input type="checkbox" name="auto_save" id="auto_save" 
                               {{ $user->auto_save ? 'checked' : '' }}>
                        <span class="admin-pref-slider"></span>
                    </label>
                </div>
            </div>

            <!-- Custom Preferences -->
            <div class="preference-item items-start">
                <div class="preference-label">
                    <h4>Custom Preferences</h4>
                    <p>Additional settings stored as JSON</p>
                </div>
                <div class="preference-control w-full max-w-md">
                    <textarea name="preferences_json" id="preferences_json" rows="4" 
                        class="w-full px-3 py-2.5 text-sm border border-black/10 rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] font-mono text-[rgba(0,0,0,0.95)]"
                        placeholder="{ }">{{ $user->preferences ? json_encode($user->preferences, JSON_PRETTY_PRINT) : '' }}</textarea>
                </div>
            </div>
            </div>
        </div>
    </div>

    <!-- Save Button -->
    <div class="flex justify-end pt-2 border-t border-black/10">
        <button type="submit" id="savePreferencesBtn"
            class="inline-flex items-center px-5 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
            <i class="fas fa-save mr-2"></i>
            Save Preferences
        </button>
    </div>
    </form>
</div>
@endsection

@push('scripts')
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Theme selection
    document.querySelectorAll('.theme-preview').forEach(preview => {
        preview.addEventListener('click', function() {
            // Remove selected class from all themes
            document.querySelectorAll('.theme-preview').forEach(p => p.classList.remove('selected'));
            // Add selected class to clicked theme
            this.classList.add('selected');
            // Update hidden input
            document.getElementById('theme').value = this.dataset.theme;
        });
    });
    
    // Preferences form submission
    document.getElementById('preferencesForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = document.getElementById('savePreferencesBtn');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
        submitBtn.disabled = true;
        
        const payload = Object.fromEntries(formData);
        delete payload.preferences_json;
        delete payload._token;

        const booleanFieldIds = ['compact_mode', 'show_tooltips', 'email_notifications', 'push_notifications', 'sms_notifications', 'auto_save'];
        booleanFieldIds.forEach(function(id) {
            const el = document.getElementById(id);
            payload[id] = !!(el && el.checked);
        });

        if (payload.items_per_page !== undefined && payload.items_per_page !== '') {
            payload.items_per_page = parseInt(payload.items_per_page, 10);
        }

        const preferencesRaw = document.getElementById('preferences_json').value.trim();
        if (preferencesRaw) {
            try {
                payload.preferences = JSON.parse(preferencesRaw);
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid JSON',
                    text: 'Please check your custom preferences JSON format'
                });
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                return;
            }
        } else {
            payload.preferences = null;
        }
        
        fetch('{{ route("admin.account.preferences.update") }}', {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message,
                    timer: 3000,
                    showConfirmButton: false
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: data.message || 'Failed to update preferences'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'An unexpected error occurred'
            });
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });
    
    // Reset preferences
    document.getElementById('resetPreferencesBtn').addEventListener('click', function() {
        Swal.fire({
            title: 'Reset Preferences?',
            text: 'This will reset all your preferences to default values. This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0075de',
            cancelButtonColor: '#a39e98',
            confirmButtonText: 'Yes, reset them!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("admin.account.preferences.reset") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: data.message,
                            timer: 3000,
                            showConfirmButton: false
                        });
                        // Reload page to show reset values
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: data.message || 'Failed to reset preferences'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An unexpected error occurred'
                    });
                });
            }
        });
    });
    
    // Refresh preferences
    document.getElementById('refreshPreferences').addEventListener('click', function() {
        location.reload();
    });
});
</script>
@endpush
