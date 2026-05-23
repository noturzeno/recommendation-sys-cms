@extends('admin.layouts.app')

@section('title', 'Admin Profile')
@section('page-title', 'My Profile')

@push('styles')
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
    .profile-image-container {
        position: relative;
        display: inline-block;
    }

    .profile-image-overlay {
        position: absolute;
        inset: 0;
        background: rgba(49, 48, 46, 0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.2s ease;
        border-radius: 50%;
        cursor: pointer;
    }

    .profile-image-container:hover .profile-image-overlay {
        opacity: 1;
    }
</style>
@endpush

@php
    $defaultAvatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&size=120&background=0075de&color=ffffff';
    $initialProfileSrc = $user->profile_image_url ?? $defaultAvatarUrl;
@endphp

@section('content')
<div class="space-y-8 max-w-[1200px]">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <h1 class="admin-account-page-title">My Profile</h1>
            <p class="admin-account-page-sub">Manage your account settings, security, and preferences in one place.</p>
        </div>
        <div class="flex shrink-0 gap-3">
            <button type="button" id="refreshProfile"
                class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                <i class="fas fa-sync-alt mr-2 text-[#a39e98]"></i>
                Refresh
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="admin-system-card overflow-hidden">
                <div class="admin-account-section-head">
                    <span class="admin-account-section-icon"><i class="fas fa-user"></i></span>
                    <span>Basic Information</span>
                </div>
                <div class="p-5">
                <form id="profileForm" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-[rgba(0,0,0,0.95)] mb-1.5">Full Name *</label>
                            <input type="text" id="name" name="name" value="{{ $user->name }}"
                                class="w-full px-3 py-2.5 text-sm border border-black/10 rounded-[8px] bg-white text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:border-[#097fe8]"
                                required>
                            <div class="text-red-600 text-sm mt-1" id="name-error"></div>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-semibold text-[rgba(0,0,0,0.95)] mb-1.5">Email Address *</label>
                            <input type="email" id="email" name="email" value="{{ $user->email }}"
                                class="w-full px-3 py-2.5 text-sm border border-black/10 rounded-[8px] bg-[#f6f5f4] text-[#615d59] cursor-not-allowed focus:outline-none"
                                readonly>
                            <div class="text-red-600 text-sm mt-1" id="email-error"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-[rgba(0,0,0,0.95)] mb-1.5">Phone Number</label>
                            <input type="text" id="phone" name="phone" value="{{ $user->phone ?? '' }}"
                                class="w-full px-3 py-2.5 text-sm border border-black/10 rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:border-[#097fe8]">
                            <div class="text-red-600 text-sm mt-1" id="phone-error"></div>
                        </div>
                        <div>
                            <label for="dob" class="block text-sm font-semibold text-[rgba(0,0,0,0.95)] mb-1.5">Date of Birth</label>
                            <input type="date" id="dob" name="dob"
                                value="{{ $user->dob ? $user->dob->format('Y-m-d') : '' }}"
                                class="w-full px-3 py-2.5 text-sm border border-black/10 rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:border-[#097fe8]">
                            <div class="text-red-600 text-sm mt-1" id="dob-error"></div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2 border-t border-black/10 -mx-5 px-5 mt-2">
                        <button type="submit" id="updateProfileBtn"
                            class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                            <i class="fas fa-save mr-2"></i>
                            Update Profile
                        </button>
                    </div>
                </form>
                </div>
            </div>

            <!-- Password Change -->
            <div class="admin-system-card overflow-hidden">
                <div class="admin-account-section-head">
                    <span class="admin-account-section-icon"><i class="fas fa-lock"></i></span>
                    <span>Change Password</span>
                </div>
                <div class="p-5">
                <form id="passwordForm" class="space-y-4">
                    @csrf
                    <div id="currentPasswordSection">
                        <label for="current_password" class="block text-sm font-semibold text-[rgba(0,0,0,0.95)] mb-1.5">Current Password *</label>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <input type="password" id="current_password" name="current_password"
                                class="flex-1 min-w-0 px-3 py-2.5 text-sm border border-black/10 rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                            <button type="button" id="verifyPasswordBtn"
                                class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-white bg-[#1aae39] border border-transparent rounded-[8px] hover:opacity-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 shrink-0">
                                <i class="fas fa-arrow-right mr-2"></i>
                                Verify
                            </button>
                        </div>
                        <div class="text-red-600 text-sm mt-1" id="current_password-error"></div>
                    </div>

                    <div id="newPasswordFields" class="grid grid-cols-1 md:grid-cols-2 gap-4" style="display: none;">
                        <div>
                            <label for="password" class="block text-sm font-semibold text-[rgba(0,0,0,0.95)] mb-1.5">New Password *</label>
                            <input type="password" id="password" name="password"
                                class="w-full px-3 py-2.5 text-sm border border-black/10 rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                            <div class="text-red-500 text-sm mt-1" id="password-error"></div>
                            <div class="text-green-600 text-sm mt-1" id="password-success" style="display: none;"></div>
                            <div id="password-requirements" class="mt-2 space-y-1 text-xs" style="display: none;">
                                <div class="flex items-center" id="req-length">
                                    <i class="fas fa-circle text-gray-400 mr-2" style="font-size: 6px;"></i>
                                    <span class="text-gray-600">At least 8 characters</span>
                                </div>
                                <div class="flex items-center" id="req-uppercase">
                                    <i class="fas fa-circle text-gray-400 mr-2" style="font-size: 6px;"></i>
                                    <span class="text-gray-600">One uppercase letter</span>
                                </div>
                                <div class="flex items-center" id="req-lowercase">
                                    <i class="fas fa-circle text-gray-400 mr-2" style="font-size: 6px;"></i>
                                    <span class="text-gray-600">One lowercase letter</span>
                                </div>
                                <div class="flex items-center" id="req-number">
                                    <i class="fas fa-circle text-gray-400 mr-2" style="font-size: 6px;"></i>
                                    <span class="text-gray-600">One number</span>
                                </div>
                                <div class="flex items-center" id="req-special">
                                    <i class="fas fa-circle text-gray-400 mr-2" style="font-size: 6px;"></i>
                                    <span class="text-gray-600">One special character (@$!%*?&)</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label for="password_confirmation"
                                class="block text-sm font-semibold text-[rgba(0,0,0,0.95)] mb-1.5">Confirm New Password *</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="w-full px-3 py-2.5 text-sm border border-black/10 rounded-[8px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
                            <div class="text-red-500 text-sm mt-1" id="password_confirmation-error"></div>
                            <div class="text-green-600 text-sm mt-1" id="password_confirmation-success" style="display: none;"></div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2 border-t border-black/10 -mx-5 px-5" id="changePasswordBtnContainer" style="display: none;">
                        <button type="submit" id="changePasswordBtn"
                            class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                            <i class="fas fa-key mr-2"></i>
                            Change Password
                        </button>
                    </div>
                </form>
                </div>
            </div>

            <!-- Recent Login Activity -->
            <div class="admin-system-card overflow-hidden">
                <div class="admin-account-section-head">
                    <span class="admin-account-section-icon"><i class="fas fa-history"></i></span>
                    <span>Recent Login Activity</span>
                </div>
                <div id="activityLog" class="divide-y divide-black/[0.06]">
                    @forelse($recentSessions as $session)
                    <div class="admin-account-activity-row">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">
                                    {{ $session->is_active ? 'Active Session' : 'Session Ended' }}
                                </div>
                                <div class="text-sm text-[#615d59] mt-0.5 line-clamp-2">
                                    {{ $session->ip_address }} • {{ $session->user_agent }}
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-xs font-medium text-[#615d59]">
                                    {{ $session->login_at->format('M d, Y H:i') }}
                                </div>
                                <span class="inline-flex items-center mt-1 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $session->is_active ? 'bg-[#e8f7eb] text-[#1aae39]' : 'bg-[#fee2e2] text-[#991b1b]' }}">
                                    {{ $session->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-10 px-4 text-[#615d59]">
                        <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-[#fafafa] border border-black/10 flex items-center justify-center">
                            <i class="fas fa-history text-xl text-[#a39e98]"></i>
                        </div>
                        <p class="text-sm font-medium">No recent activity found</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Profile Sidebar -->
        <div class="space-y-6">
            <!-- Profile Image -->
            <div class="admin-system-card overflow-hidden">
                <div class="admin-account-section-head justify-between">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="admin-account-section-icon shrink-0"><i class="fas fa-image"></i></span>
                        <span>Profile Picture</span>
                    </div>
                    <button type="button" id="deleteImageBtn"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-[8px] text-sm font-semibold text-white bg-red-600 border border-transparent hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 shrink-0"
                        style="display: {{ $user->profile_image ? 'inline-flex' : 'none' }};"
                        aria-label="Remove profile picture">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-5 text-center">
                    <div class="profile-image-container mx-auto mb-4">
                        <img id="profileImage"
                            src="{{ $initialProfileSrc }}"
                            alt="Profile Image" class="w-28 h-28 rounded-full object-cover border-[3px] border-black/10 shadow-sm">
                        <div class="profile-image-overlay" id="profileImageOverlay" role="button" tabindex="0" aria-label="Choose image from file manager">
                            <i class="fas fa-folder-open text-white text-lg"></i>
                        </div>
                    </div>
                    <button type="button" id="profileImageLfmBtn"
                        class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 w-full max-w-[220px]">
                        <i class="fas fa-folder-open mr-2"></i>
                        Choose from file manager
                    </button>
                </div>
            </div>

            <!-- Account Information -->
            <div class="admin-system-card overflow-hidden">
                <div class="admin-account-section-head">
                    <span class="admin-account-section-icon"><i class="fas fa-info-circle"></i></span>
                    <span>Account Information</span>
                </div>
                <div class="p-5 divide-y divide-black/[0.08]">
                    <div class="flex justify-between items-center gap-3 py-3 first:pt-0">
                        <span class="text-sm font-medium text-[#615d59]">Account type</span>
                        <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)] capitalize text-right">{{ $user->role }}</span>
                    </div>
                    <div class="flex justify-between items-center gap-3 py-3">
                        <span class="text-sm font-medium text-[#615d59]">Status</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $user->account_status === 'active' ? 'bg-[#e8f7eb] text-[#1aae39]' : 'bg-[#fee2e2] text-[#991b1b]' }}">
                            {{ ucfirst($user->account_status) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center gap-3 py-3">
                        <span class="text-sm font-medium text-[#615d59]">Roles</span>
                        <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)] capitalize text-right">{{ $user->roles->pluck('name')->implode(', ') ?: '—' }}</span>
                    </div>
                    <div class="flex justify-between items-center gap-3 py-3">
                        <span class="text-sm font-medium text-[#615d59]">Joined</span>
                        <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center gap-3 py-3 last:pb-0">
                        <span class="text-sm font-medium text-[#615d59]">Last updated</span>
                        <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">{{ $user->updated_at->format('M d, Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Onboarding Progress -->
            <div class="admin-system-card overflow-hidden">
                <div class="admin-account-section-head">
                    <span class="admin-account-section-icon"><i class="fas fa-route"></i></span>
                    <span>Onboarding</span>
                </div>
                <div class="p-5 space-y-4">
                    <div id="onboardingStatus" class="rounded-[8px] bg-[#fafafa] border border-black/10 p-3 space-y-2">
                        <div class="text-sm text-[#615d59]">
                            <span class="font-semibold text-[rgba(0,0,0,0.95)]">Status</span>
                            <span id="onboardingStatusText" class="ml-1">Loading...</span>
                        </div>
                        <div class="text-sm text-[#615d59]">
                            <span class="font-semibold text-[rgba(0,0,0,0.95)]">Progress</span>
                            <span id="onboardingProgressText" class="ml-1">Loading...</span>
                        </div>
                        <div class="text-sm text-[#615d59]">
                            <span class="font-semibold text-[rgba(0,0,0,0.95)]">Last updated</span>
                            <span id="onboardingLastUpdated" class="ml-1">Loading...</span>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <button type="button" id="startOnboardingBtn"
                            class="w-full inline-flex items-center justify-center px-3 py-2.5 text-sm font-semibold text-white bg-[#0075de] border border-transparent rounded-[8px] hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                            <i class="fas fa-play mr-2"></i>
                            Start Onboarding Tour
                        </button>
                        <button type="button" id="continueOnboardingBtn"
                            class="w-full inline-flex items-center justify-center px-3 py-2.5 text-sm font-semibold text-white bg-[#1aae39] border border-transparent rounded-[8px] hover:opacity-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2"
                            style="display: none;">
                            <i class="fas fa-forward mr-2"></i>
                            Continue Tour
                        </button>
                        <button type="button" id="restartOnboardingBtn"
                            class="w-full inline-flex items-center justify-center px-3 py-2.5 text-sm font-semibold text-[#615d59] bg-white border border-black/10 rounded-[8px] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2"
                            style="display: none;">
                            <i class="fas fa-redo mr-2"></i>
                            Restart Tour
                        </button>
                    </div>
                </div>
            </div>

            <!-- Session Management -->
            <div class="admin-system-card overflow-hidden">
                <div class="admin-account-section-head">
                    <span class="admin-account-section-icon"><i class="fas fa-shield-alt"></i></span>
                    <span>Security</span>
                </div>
                <div class="p-5 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-[#615d59]">Active sessions</span>
                        <span class="font-semibold text-[rgba(0,0,0,0.95)]">{{ $sessionStats['active_sessions'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-[#615d59]">Total sessions</span>
                        <span class="font-semibold text-[rgba(0,0,0,0.95)]">{{ $sessionStats['total_sessions'] ?? 0 }}</span>
                    </div>
                    <button type="button" id="forceLogoutOthersBtn"
                        class="w-full inline-flex items-center justify-center px-3 py-2.5 text-sm font-semibold text-white bg-red-600 border border-transparent rounded-[8px] hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout Other Sessions
                    </button>
                </div>
            </div>
        </div>
    </div>

    
</div>
@endsection

@push('scripts')
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Profile form submission
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = document.getElementById('updateProfileBtn');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
        submitBtn.disabled = true;
        
        // Clear previous errors
        clearErrors();
        
        fetch('{{ route("admin.account.profile.update") }}', {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(Object.fromEntries(formData))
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
                if (data.errors) {
                    displayErrors(data.errors);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'Failed to update profile'
                    });
                }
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
    }
    
    // Password verification
    const verifyPasswordBtn = document.getElementById('verifyPasswordBtn');
    const currentPasswordInput = document.getElementById('current_password');
    const newPasswordFields = document.getElementById('newPasswordFields');
    const changePasswordBtnContainer = document.getElementById('changePasswordBtnContainer');
    let isPasswordVerified = false;
    
    if (verifyPasswordBtn) {
        verifyPasswordBtn.addEventListener('click', function() {
            const currentPassword = currentPasswordInput.value.trim();
            
            if (!currentPassword) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning!',
                    text: 'Please enter your current password first'
                });
                return;
            }
            
            // Clear previous errors
            document.getElementById('current_password-error').textContent = '';
            
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Verifying...';
            this.disabled = true;
            
            fetch('{{ route("admin.account.verify-password") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    current_password: currentPassword
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    isPasswordVerified = true;
                    newPasswordFields.style.display = 'grid';
                    changePasswordBtnContainer.style.display = 'flex';
                    
                    // Hide current password section (field and verify button)
                    document.getElementById('currentPasswordSection').style.display = 'none';
                    
                    // Add required attribute to password fields
                    document.getElementById('password').required = true;
                    document.getElementById('password_confirmation').required = true;
                    
                    // Initialize real-time validation for password fields
                    initializePasswordValidation();
                    
                    // Swal.fire({
                    //     icon: 'success',
                    //     title: 'Verified!',
                    //     text: 'Password verified successfully. You can now set your new password.',
                    //     timer: 2000,
                    //     showConfirmButton: false
                    // });
                } else {
                    document.getElementById('current_password-error').textContent = data.message || 'Current password is incorrect';
                    Swal.fire({
                        icon: 'error',
                        title: 'Verification Failed!',
                        text: data.message || 'Current password is incorrect'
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
                this.innerHTML = originalText;
                this.disabled = false;
            });
        });
    }
    
    // Password validation functions
    function checkPasswordRequirements(password) {
        return {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /[0-9]/.test(password),
            special: /[@$!%*?&]/.test(password)
        };
    }
    
    function updatePasswordRequirements(password) {
        const requirements = checkPasswordRequirements(password);
        const requirementsContainer = document.getElementById('password-requirements');
        const passwordInput = document.getElementById('password');
        const passwordError = document.getElementById('password-error');
        const passwordSuccess = document.getElementById('password-success');
        
        if (!password) {
            requirementsContainer.style.display = 'none';
            passwordInput.classList.remove('border-red-500', 'border-green-500');
            passwordInput.classList.add('border-gray-300');
            passwordError.textContent = '';
            passwordSuccess.style.display = 'none';
            return false;
        }
        
        requirementsContainer.style.display = 'block';
        const allRequirementsMet = Object.values(requirements).every(req => req);
        
        // Update each requirement display
        ['length', 'uppercase', 'lowercase', 'number', 'special'].forEach(req => {
            const reqElement = document.getElementById(`req-${req}`);
            if (reqElement) {
                const icon = reqElement.querySelector('i');
                const span = reqElement.querySelector('span');
                
                if (requirements[req]) {
                    icon.classList.remove('fa-circle', 'text-gray-400', 'text-red-500');
                    icon.classList.add('fa-check-circle', 'text-green-500');
                    span.classList.remove('text-gray-600', 'text-red-600');
                    span.classList.add('text-green-600');
                } else {
                    icon.classList.remove('fa-check-circle', 'text-green-500');
                    icon.classList.add('fa-circle', 'text-gray-400');
                    span.classList.remove('text-green-600');
                    span.classList.add('text-gray-600');
                }
            }
        });
        
        // Update input border color
        if (allRequirementsMet) {
            passwordInput.classList.remove('border-red-500', 'border-gray-300');
            passwordInput.classList.add('border-green-500');
            passwordError.textContent = '';
            passwordSuccess.textContent = 'Password meets all requirements';
            passwordSuccess.style.display = 'block';
        } else {
            passwordInput.classList.remove('border-green-500', 'border-gray-300');
            passwordInput.classList.add('border-red-500');
            passwordSuccess.style.display = 'none';
        }
        
        return allRequirementsMet;
    }
    
    function validatePasswordMatch() {
        const password = document.getElementById('password').value;
        const passwordConfirmation = document.getElementById('password_confirmation').value;
        const confirmInput = document.getElementById('password_confirmation');
        const confirmError = document.getElementById('password_confirmation-error');
        const confirmSuccess = document.getElementById('password_confirmation-success');
        
        if (!passwordConfirmation) {
            confirmError.textContent = '';
            confirmSuccess.style.display = 'none';
            confirmInput.classList.remove('border-red-500', 'border-green-500');
            confirmInput.classList.add('border-gray-300');
            return false;
        }
        
        if (password !== passwordConfirmation) {
            confirmError.textContent = 'Passwords do not match';
            confirmSuccess.style.display = 'none';
            confirmInput.classList.remove('border-green-500', 'border-gray-300');
            confirmInput.classList.add('border-red-500');
            return false;
        } else {
            confirmError.textContent = '';
            confirmSuccess.textContent = 'Passwords match';
            confirmSuccess.style.display = 'block';
            confirmInput.classList.remove('border-red-500', 'border-gray-300');
            confirmInput.classList.add('border-green-500');
            return true;
        }
    }
    
    function validatePasswordForm() {
        const password = document.getElementById('password').value;
        const passwordConfirmation = document.getElementById('password_confirmation').value;
        const submitBtn = document.getElementById('changePasswordBtn');
        const requirements = checkPasswordRequirements(password);
        const allRequirementsMet = Object.values(requirements).every(req => req);
        const passwordsMatch = password && passwordConfirmation && password === passwordConfirmation;
        
        // Enable/disable submit button
        if (allRequirementsMet && passwordsMatch) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        } else {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
    }
    
    // Store validation handlers to prevent duplicate listeners
    let passwordValidationInitialized = false;
    let passwordInputHandler = null;
    let passwordConfirmationInputHandler = null;
    
    function initializePasswordValidation() {
        const passwordInput = document.getElementById('password');
        const passwordConfirmationInput = document.getElementById('password_confirmation');
        
        if (passwordInput && passwordConfirmationInput && !passwordValidationInitialized) {
            // Password validation on input
            passwordInputHandler = function() {
                updatePasswordRequirements(passwordInput.value);
                validatePasswordMatch();
                validatePasswordForm();
            };
            passwordInput.addEventListener('input', passwordInputHandler);
            
            // Password confirmation validation on input
            passwordConfirmationInputHandler = function() {
                validatePasswordMatch();
                validatePasswordForm();
            };
            passwordConfirmationInput.addEventListener('input', passwordConfirmationInputHandler);
            
            passwordValidationInitialized = true;
        }
    }
    
    function removePasswordValidation() {
        const passwordInput = document.getElementById('password');
        const passwordConfirmationInput = document.getElementById('password_confirmation');
        
        if (passwordInput && passwordConfirmationInput && passwordValidationInitialized) {
            if (passwordInputHandler) {
                passwordInput.removeEventListener('input', passwordInputHandler);
            }
            if (passwordConfirmationInputHandler) {
                passwordConfirmationInput.removeEventListener('input', passwordConfirmationInputHandler);
            }
            passwordValidationInitialized = false;
            passwordInputHandler = null;
            passwordConfirmationInputHandler = null;
        }
    }
    
    // Password form submission
    const passwordForm = document.getElementById('passwordForm');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Check if password is verified
        if (!isPasswordVerified) {
            Swal.fire({
                icon: 'warning',
                title: 'Verification Required!',
                text: 'Please verify your current password first'
            });
            return;
        }
        
        // Validate password fields
        const password = document.getElementById('password').value;
        const passwordConfirmation = document.getElementById('password_confirmation').value;
        const requirements = checkPasswordRequirements(password);
        const allRequirementsMet = Object.values(requirements).every(req => req);
        const passwordsMatch = password === passwordConfirmation;
        
        if (!password || !passwordConfirmation) {
            Swal.fire({
                icon: 'warning',
                title: 'Validation Error!',
                text: 'Please fill in both password fields'
            });
            return;
        }
        
        if (!allRequirementsMet) {
            Swal.fire({
                icon: 'warning',
                title: 'Password Requirements Not Met!',
                text: 'Please ensure your password meets all requirements'
            });
            return;
        }
        
        if (!passwordsMatch) {
            Swal.fire({
                icon: 'warning',
                title: 'Passwords Do Not Match!',
                text: 'Please ensure both passwords match'
            });
            return;
        }
        
        const formData = new FormData(this);
        const submitBtn = document.getElementById('changePasswordBtn');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Changing...';
        submitBtn.disabled = true;
        
        // Clear previous errors
        clearErrors();
        
        fetch('{{ route("admin.account.change-password") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(Object.fromEntries(formData))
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
                this.reset();
                // Reset form state
                isPasswordVerified = false;
                newPasswordFields.style.display = 'none';
                changePasswordBtnContainer.style.display = 'none';
                // Show current password section again
                document.getElementById('currentPasswordSection').style.display = 'block';
                currentPasswordInput.disabled = false;
                // Remove required attribute from password fields
                document.getElementById('password').required = false;
                document.getElementById('password_confirmation').required = false;
                // Reset password validation UI
                document.getElementById('password-requirements').style.display = 'none';
                document.getElementById('password').classList.remove('border-red-500', 'border-green-500');
                document.getElementById('password').classList.add('border-gray-300');
                document.getElementById('password_confirmation').classList.remove('border-red-500', 'border-green-500');
                document.getElementById('password_confirmation').classList.add('border-gray-300');
                document.getElementById('password-success').style.display = 'none';
                document.getElementById('password_confirmation-success').style.display = 'none';
                // Remove validation event listeners
                removePasswordValidation();
                if (verifyPasswordBtn) {
                    verifyPasswordBtn.style.display = 'inline-flex';
                }
            } else {
                if (data.errors) {
                    displayErrors(data.errors);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'Failed to change password'
                    });
                }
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
    }
    
    // Profile image via file manager (library URL)
    const profileImageLfmBtn = document.getElementById('profileImageLfmBtn');
    const profileImageOverlay = document.getElementById('profileImageOverlay');
    const profileImage = document.getElementById('profileImage');
    const deleteImageBtn = document.getElementById('deleteImageBtn');
    const initialProfileSrc = @json($initialProfileSrc);

    function applyProfileImageResponse(data) {
        if (!data.success) return;
        const imageUrl = data.image_url + (data.image_url.includes('?') ? '&' : '?') + 't=' + Date.now();
        const newImage = new Image();
        newImage.onload = function() {
            profileImage.src = imageUrl;
            if (deleteImageBtn) deleteImageBtn.style.display = 'inline-flex';
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message || 'Profile image updated successfully',
                timer: 3000,
                showConfirmButton: false
            });
        };
        newImage.onerror = function() {
            const fallbackUrl = data.image_url;
            const fallbackImage = new Image();
            fallbackImage.onload = function() {
                profileImage.src = fallbackUrl;
                if (deleteImageBtn) deleteImageBtn.style.display = 'inline-flex';
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message || 'Profile image updated successfully',
                    timer: 3000,
                    showConfirmButton: false
                });
            };
            fallbackImage.onerror = function() {
                Swal.fire({
                    icon: 'warning',
                    title: 'Saved but preview failed',
                    text: 'Please refresh the page if the image does not appear.',
                    timer: 5000,
                    showConfirmButton: true
                });
                if (deleteImageBtn) deleteImageBtn.style.display = 'inline-flex';
            };
            fallbackImage.src = fallbackUrl;
        };
        newImage.src = imageUrl;
    }

    function submitProfileImageFromLibraryUrl(imageUrl) {
        if (!imageUrl) return;
        profileImage.src = imageUrl;
        const formData = new FormData();
        formData.append('profile_image_url', imageUrl);
        const originalText = profileImageLfmBtn ? profileImageLfmBtn.innerHTML : '';
        if (profileImageLfmBtn) {
            profileImageLfmBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
            profileImageLfmBtn.disabled = true;
        }
        fetch('{{ route("admin.account.profile-image.update") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                applyProfileImageResponse(data);
            } else {
                profileImage.src = initialProfileSrc;
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: data.message || 'Failed to update profile image'
                });
            }
        })
        .catch(function(err) {
            console.error(err);
            profileImage.src = initialProfileSrc;
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'An unexpected error occurred while saving the image'
            });
        })
        .finally(function() {
            if (profileImageLfmBtn) {
                profileImageLfmBtn.innerHTML = originalText;
                profileImageLfmBtn.disabled = false;
            }
        });
    }

    function openProfileImagePicker() {
        if (typeof window.openAdminLfmImagePicker !== 'function') {
            Swal.fire({
                icon: 'error',
                title: 'File manager unavailable',
                text: 'The media library could not be opened. Refresh the page and try again.'
            });
            return;
        }
        window.openAdminLfmImagePicker(submitProfileImageFromLibraryUrl);
    }

    if (profileImageLfmBtn) {
        profileImageLfmBtn.addEventListener('click', openProfileImagePicker);
    }
    if (profileImageOverlay) {
        profileImageOverlay.addEventListener('click', openProfileImagePicker);
        profileImageOverlay.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openProfileImagePicker();
            }
        });
    }
    
    // Delete profile image
    if (deleteImageBtn) {
        deleteImageBtn.addEventListener('click', function() {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This will remove your profile image.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Removing...';
                    this.disabled = true;
                    
                    fetch('{{ route("admin.account.profile-image.delete") }}', {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update image to default avatar
                            const defaultAvatarUrl = 'https://ui-avatars.com/api/?name=' + encodeURIComponent('{{ $user->name }}') + '&size=120&background=0075de&color=ffffff';
                            profileImage.src = defaultAvatarUrl;
                            
                            // Hide delete button
                            this.style.display = 'none';
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: data.message || 'Profile image removed successfully',
                                timer: 3000,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: data.message || 'Failed to delete profile image'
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
                        this.innerHTML = originalText;
                        this.disabled = false;
                    });
                }
            });
        });
    }
    
    // Force logout other sessions
    const forceLogoutOthersBtn = document.getElementById('forceLogoutOthersBtn');
    if (forceLogoutOthersBtn) {
        forceLogoutOthersBtn.addEventListener('click', function() {
        Swal.fire({
            title: 'Are you sure?',
            text: 'This will log out all other active sessions. You will remain logged in on this device.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, logout others!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("admin.account.force-logout-others") }}', {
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
                        // Refresh the page to update session info
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: data.message || 'Failed to logout other sessions'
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
    }
    
    // Refresh profile data (hard reload)
    const refreshProfile = document.getElementById('refreshProfile');
    if (refreshProfile) {
        refreshProfile.addEventListener('click', function() {
        location.reload(true);
        });
    }
    
    // Load onboarding progress from server-side data
    const onboardingData = @json($onboardingProgress);
    console.log('Server-side onboarding data:', onboardingData);
    updateOnboardingUI(onboardingData);
    
    // Refresh onboarding progress
    const refreshOnboardingBtn = document.getElementById('refreshOnboardingBtn');
    if (refreshOnboardingBtn) {
        refreshOnboardingBtn.addEventListener('click', function() {
            location.reload();
        });
    }
    
    // Onboarding buttons
    const startOnboardingBtn = document.getElementById('startOnboardingBtn');
    if (startOnboardingBtn) {
        startOnboardingBtn.addEventListener('click', function() {
        if (window.onboardingSystem) {
            window.onboardingSystem.startFlow('admin');
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Onboarding system not available'
            });
        }
    });
    }
    
    const continueOnboardingBtn = document.getElementById('continueOnboardingBtn');
    if (continueOnboardingBtn) {
        continueOnboardingBtn.addEventListener('click', function() {
        if (window.onboardingSystem) {
            // Continue from where user left off
            const currentStep = window.currentOnboardingStep || 0;
            console.log('Continuing onboarding from step:', currentStep);
            console.log('Onboarding flow data:', window.onboardingFlowData);
            
            // Start the flow and skip to current step
            window.onboardingSystem.startFlow('admin', currentStep);
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Onboarding system not available'
            });
        }
    });
    }
    
    const restartOnboardingBtn = document.getElementById('restartOnboardingBtn');
    if (restartOnboardingBtn) {
        restartOnboardingBtn.addEventListener('click', function() {
        Swal.fire({
            title: 'Restart Onboarding?',
            text: 'This will reset your onboarding progress and start the tour from the beginning.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f59e0b',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, restart!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Reset all onboarding progress via API
                fetch('/api/onboarding/reset-all', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Swal.fire({
                        //     icon: 'success',
                        //     title: 'Onboarding Reset!',
                        //     text: 'Your onboarding progress has been reset. Starting the tour...',
                        //     timer: 2000,
                        //     showConfirmButton: false
                        // });
                        
                        // Clear localStorage as well
                        if (window.onboardingSystem) {
                            window.onboardingSystem.clearLocalStorage();
                        }
                        
                        // redirect to dashboard
                        setTimeout(() => {
                            window.location.href = '{{ route("admin.dashboard") }}?t=' + Date.now();
                        }, 2000);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: data.message || 'Failed to reset onboarding'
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
    }
    
    // Helper functions
    function clearErrors() {
        const errorElements = document.querySelectorAll('[id$="-error"]');
        errorElements.forEach(element => {
            element.textContent = '';
        });
    }
    
    function displayErrors(errors) {
        Object.keys(errors).forEach(key => {
            const errorElement = document.getElementById(key + '-error');
            if (errorElement) {
                errorElement.textContent = errors[key][0];
            }
        });
    }
    
    
    function updateOnboardingUI(progressData) {
        console.log('updateOnboardingUI called with:', progressData);
        
        const statusText = document.getElementById('onboardingStatusText');
        const progressText = document.getElementById('onboardingProgressText');
        const lastUpdatedText = document.getElementById('onboardingLastUpdated');
        const startBtn = document.getElementById('startOnboardingBtn');
        const continueBtn = document.getElementById('continueOnboardingBtn');
        const restartBtn = document.getElementById('restartOnboardingBtn');
        
        if (!progressData || !progressData.flows || Object.keys(progressData.flows).length === 0) {
            // No onboarding progress
            statusText.textContent = 'Not Started';
            statusText.className = 'text-yellow-600 font-medium';
            progressText.textContent = '0% (0/15 steps)';
            lastUpdatedText.textContent = 'Never';
            
            startBtn.style.display = 'block';
            continueBtn.style.display = 'none';
            restartBtn.style.display = 'none';
        } else {
            // Find the admin flow or any flow
            console.log('Available flows:', Object.keys(progressData.flows));
            const adminFlow = progressData.flows['Admin Onboarding'] || progressData.flows['admin'] || Object.values(progressData.flows)[0];
            console.log('Selected admin flow:', adminFlow);
            
            if (adminFlow) {
                const isCompleted = adminFlow.completed || false;
                const isDismissed = adminFlow.dismissed || false;
                const completedSteps = adminFlow.completed_steps || [];
                const totalSteps = 15; // Total steps in admin flow
                const progressPercentage = Math.round((completedSteps.length / totalSteps) * 100);
                const lastUpdated = adminFlow.last_completed_at || adminFlow.completed_at || adminFlow.dismissed_at;
                
                console.log('Onboarding flow data:', {
                    isCompleted,
                    isDismissed,
                    completedSteps,
                    progressPercentage,
                    lastUpdated
                });
                
                if (isCompleted) {
                    statusText.textContent = 'Completed';
                    statusText.className = 'text-green-600 font-medium';
                    progressText.textContent = `100% (${totalSteps}/${totalSteps} steps)`;
                    startBtn.style.display = 'none';
                    continueBtn.style.display = 'none';
                    restartBtn.style.display = 'block';
                } else if (isDismissed) {
                    statusText.textContent = 'Dismissed';
                    statusText.className = 'text-orange-600 font-medium';
                    progressText.textContent = `${progressPercentage}% (${completedSteps.length}/${totalSteps} steps)`;
                    startBtn.style.display = 'none';
                    continueBtn.style.display = 'block';
                    restartBtn.style.display = 'block';
                    
                    // Store next step for continuation (completed steps + 1)
                    window.currentOnboardingStep = completedSteps.length;
                    window.onboardingFlowData = adminFlow;
                } else if (completedSteps.length > 0) {
                    statusText.textContent = 'In Progress';
                    statusText.className = 'text-blue-600 font-medium';
                    progressText.textContent = `${progressPercentage}% (${completedSteps.length}/${totalSteps} steps)`;
                    startBtn.style.display = 'none';
                    continueBtn.style.display = 'block';
                    restartBtn.style.display = 'block';
                    
                    // Store next step for continuation (completed steps + 1)
                    window.currentOnboardingStep = completedSteps.length;
                    window.onboardingFlowData = adminFlow;
                } else {
                    statusText.textContent = 'Not Started';
                    statusText.className = 'text-yellow-600 font-medium';
                    progressText.textContent = '0% (0/15 steps)';
                    startBtn.style.display = 'block';
                    continueBtn.style.display = 'none';
                    restartBtn.style.display = 'none';
                }
                
                if (lastUpdated) {
                    const date = new Date(lastUpdated);
                    lastUpdatedText.textContent = date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
                } else {
                    lastUpdatedText.textContent = 'Unknown';
                }
            } else {
                statusText.textContent = 'Not Started';
                statusText.className = 'text-yellow-600 font-medium';
                progressText.textContent = '0% (0/15 steps)';
                lastUpdatedText.textContent = 'Never';
                startBtn.style.display = 'block';
                continueBtn.style.display = 'none';
                restartBtn.style.display = 'none';
            }
        }
    }
});
</script>
@endpush