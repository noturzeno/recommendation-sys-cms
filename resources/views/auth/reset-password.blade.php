<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password - {{ config('app.name', 'Keystone') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <div class="min-h-screen flex">
        <!-- Left Column - Reset Password Form -->
        <div class="flex-1 flex flex-col justify-center px-8 lg:px-12 xl:px-16">
            <div class="max-w-md mx-auto w-full">
                <!-- Logo -->
                <div class="flex items-center mb-8">
                    <div class="flex items-center">
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-purple-500 to-green-500 rounded-lg flex items-center justify-center mr-3">
                            <div class="w-4 h-4 bg-white rounded-sm transform rotate-45"></div>
                        </div>
                        <span class="text-2xl font-bold text-gray-900">{{ config('app.name', 'Keystone') }}</span>
                    </div>
                </div>

                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Reset Password</h1>
                    <p class="text-gray-600">Enter your new password below.</p>
                </div>

                <!-- Success Message -->
                @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <div class="text-sm text-green-700">{{ session('success') }}</div>
                    </div>
                </div>
                @endif

                <!-- Error Messages -->
                @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <div class="text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Error Message (Dynamic) -->
                <div id="error-message" class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg hidden">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <div class="text-sm text-red-700" id="error-message-text"></div>
                    </div>
                </div>

                <!-- Reset Password Form -->
                <form method="POST" action="{{ route('password.update') }}" id="reset-password-form" class="space-y-6">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ $email }}">

                    <div class="space-y-4">
                        <!-- Email Display (Read-only) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" value="{{ $email }}" readonly
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed">
                        </div>

                        <!-- Password Input -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" required
                                    autocomplete="new-password" autofocus
                                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-gray-900 placeholder-gray-500 @error('password') border-red-500 @enderror"
                                    placeholder="Enter your new password">
                                <button type="button" onclick="togglePassword('password')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <svg id="eye-open-password" class="h-5 w-5 text-gray-400 hover:text-gray-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                    <svg id="eye-closed-password" class="h-5 w-5 text-gray-400 hover:text-gray-600 hidden" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                            
                            <!-- Password Requirements -->
                            <div id="password-requirements" class="mt-3 space-y-1.5">
                                <div class="flex items-center text-sm">
                                    <svg id="req-length" class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-gray-600">At least 8 characters</span>
                                </div>
                                <div class="flex items-center text-sm">
                                    <svg id="req-uppercase" class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-gray-600">One uppercase letter</span>
                                </div>
                                <div class="flex items-center text-sm">
                                    <svg id="req-lowercase" class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-gray-600">One lowercase letter</span>
                                </div>
                                <div class="flex items-center text-sm">
                                    <svg id="req-number" class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-gray-600">One number</span>
                                </div>
                                <div class="flex items-center text-sm">
                                    <svg id="req-special" class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-gray-600">One special character (@$!%*?&)</span>
                                </div>
                            </div>
                            
                            <div id="password-error" class="mt-2 text-sm text-red-600 hidden"></div>
                            @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Confirmation Input -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                            <div class="relative">
                                <input type="password" id="password_confirmation" name="password_confirmation" required
                                    autocomplete="new-password"
                                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-gray-900 placeholder-gray-500 @error('password_confirmation') border-red-500 @enderror"
                                    placeholder="Confirm your new password">
                                <button type="button" onclick="togglePassword('password_confirmation')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <svg id="eye-open-password_confirmation" class="h-5 w-5 text-gray-400 hover:text-gray-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                    <svg id="eye-closed-password_confirmation" class="h-5 w-5 text-gray-400 hover:text-gray-600 hidden" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                            <div id="password-confirmation-error" class="mt-2 text-sm text-red-600 hidden"></div>
                            <div id="password-match-success" class="mt-2 text-sm text-green-600 hidden">Passwords match</div>
                            @error('password_confirmation')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submit-btn"
                            class="w-full bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                            <span id="submit-text">Reset Password</span>
                            <span id="submit-loading" class="hidden">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Resetting...
                            </span>
                        </button>
                    </div>
                </form>

                <!-- Back to Login -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Remember your password?
                        <a href="{{ route('admin.login') }}"
                            class="text-orange-600 hover:text-blue-500 font-medium transition-colors duration-200">
                            Back to Login
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Column - Security Section -->
        <div class="hidden lg:flex lg:flex-1 bg-white items-center justify-center p-8">
            <div class="max-w-md text-center">
                <!-- Security Illustration -->
                <div class="mb-8">
                    <div class="relative" id="security-illustration">
                        <!-- Lock Icon -->
                        <div
                            class="w-32 h-32 bg-gradient-to-br from-orange-500 to-orange-600 rounded-3xl mx-auto mb-4 shadow-lg flex flex-col items-center justify-center">
                            <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Create a Strong Password</h2>
                <p class="text-gray-600 mb-8">
                    Choose a password that's at least 8 characters long and includes a mix of letters, numbers, and special characters.
                </p>

                <!-- Indicators -->
                <div class="flex justify-center space-x-2">
                    <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                    <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                    <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const eyeOpen = document.getElementById(`eye-open-${fieldId}`);
            const eyeClosed = document.getElementById(`eye-closed-${fieldId}`);

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('reset-password-form');
            const passwordInput = document.getElementById('password');
            const passwordConfirmationInput = document.getElementById('password_confirmation');
            const submitBtn = document.getElementById('submit-btn');
            const submitText = document.getElementById('submit-text');
            const submitLoading = document.getElementById('submit-loading');
            const errorMessage = document.getElementById('error-message');
            const errorMessageText = document.getElementById('error-message-text');
            const passwordError = document.getElementById('password-error');
            const passwordConfirmationError = document.getElementById('password-confirmation-error');
            const passwordMatchSuccess = document.getElementById('password-match-success');

            // Check password requirements
            function checkPasswordRequirements(password) {
                return {
                    length: password.length >= 8,
                    uppercase: /[A-Z]/.test(password),
                    lowercase: /[a-z]/.test(password),
                    number: /[0-9]/.test(password),
                    special: /[@$!%*?&]/.test(password)
                };
            }

            // Update password requirements UI
            function updatePasswordRequirementsUI(password) {
                const requirements = checkPasswordRequirements(password);
                
                // Update each requirement icon and text
                ['length', 'uppercase', 'lowercase', 'number', 'special'].forEach(req => {
                    const icon = document.getElementById(`req-${req}`);
                    const span = icon.nextElementSibling;
                    const isMet = requirements[req];
                    
                    if (isMet) {
                        // Show checkmark (green)
                        icon.innerHTML = '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>';
                        icon.classList.remove('text-gray-400');
                        icon.classList.add('text-green-500');
                        span.classList.remove('text-gray-600');
                        span.classList.add('text-green-600');
                    } else {
                        // Show X icon (gray)
                        icon.innerHTML = '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>';
                        icon.classList.remove('text-green-500');
                        icon.classList.add('text-gray-400');
                        span.classList.remove('text-green-600');
                        span.classList.add('text-gray-600');
                    }
                });
            }

            // Check if all password requirements are met
            function allPasswordRequirementsMet(password) {
                const requirements = checkPasswordRequirements(password);
                return Object.values(requirements).every(req => req === true);
            }

            function validatePassword() {
                const password = passwordInput.value;
                const passwordConfirmation = passwordConfirmationInput.value;

                // Update password requirements UI
                updatePasswordRequirementsUI(password);

                // Clear previous errors
                passwordError.classList.add('hidden');
                passwordConfirmationError.classList.add('hidden');
                passwordMatchSuccess.classList.add('hidden');

                // Update password input border based on requirements
                if (!password) {
                    passwordInput.classList.remove('border-red-500', 'border-green-500');
                    passwordInput.classList.add('border-gray-300');
                } else if (allPasswordRequirementsMet(password)) {
                    passwordInput.classList.remove('border-red-500', 'border-gray-300');
                    passwordInput.classList.add('border-green-500');
                } else {
                    passwordInput.classList.remove('border-green-500', 'border-gray-300');
                    passwordInput.classList.add('border-red-500');
                }

                // Validate password match
                if (passwordConfirmation) {
                    if (password !== passwordConfirmation) {
                        passwordConfirmationError.textContent = 'Passwords do not match';
                        passwordConfirmationError.classList.remove('hidden');
                        passwordConfirmationInput.classList.add('border-red-500');
                        passwordConfirmationInput.classList.remove('border-green-500');
                        return false;
                    } else if (password && allPasswordRequirementsMet(password)) {
                        passwordMatchSuccess.classList.remove('hidden');
                        passwordConfirmationInput.classList.remove('border-red-500');
                        passwordConfirmationInput.classList.add('border-green-500');
                    }
                }

                return allPasswordRequirementsMet(password);
            }

            function showError(message) {
                errorMessageText.textContent = message;
                errorMessage.classList.remove('hidden');
            }

            function hideError() {
                errorMessage.classList.add('hidden');
            }

            function setLoading(loading) {
                if (loading) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    submitText.classList.add('hidden');
                    submitLoading.classList.remove('hidden');
                } else {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    submitText.classList.remove('hidden');
                    submitLoading.classList.add('hidden');
                }
            }

            // Real-time validation
            passwordInput.addEventListener('input', function() {
                validatePassword();
                hideError();
            });

            passwordConfirmationInput.addEventListener('input', function() {
                validatePassword();
                hideError();
            });

            // Handle form submission
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const password = passwordInput.value;
                const passwordConfirmation = passwordConfirmationInput.value;

                // Validate password requirements
                if (!password || !allPasswordRequirementsMet(password)) {
                    const requirements = checkPasswordRequirements(password);
                    const missingRequirements = [];
                    
                    if (!requirements.length) missingRequirements.push('at least 8 characters');
                    if (!requirements.uppercase) missingRequirements.push('one uppercase letter');
                    if (!requirements.lowercase) missingRequirements.push('one lowercase letter');
                    if (!requirements.number) missingRequirements.push('one number');
                    if (!requirements.special) missingRequirements.push('one special character (@$!%*?&)');
                    
                    showError('Password must contain: ' + missingRequirements.join(', '));
                    validatePassword();
                    return;
                }

                // Validate password match
                if (password !== passwordConfirmation) {
                    showError('Passwords do not match');
                    validatePassword();
                    return;
                }

                // Hide previous errors
                hideError();

                // Set loading state
                setLoading(true);

                // Get form data
                const formData = new FormData(form);

                // Make AJAX request
                fetch('{{ route("password.update") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                })
                .then(response => {
                    return response.json().then(data => {
                        return { status: response.status, data: data };
                    });
                })
                .then(({ status, data }) => {
                    setLoading(false);

                    if (data.success) {
                        // Redirect to login with success message
                        window.location.href = '{{ route("admin.login") }}?success=' + encodeURIComponent(data.message || 'Password reset successfully! You can now login with your new password.');
                    } else {
                        if (data.errors) {
                            let errorMessages = [];
                            Object.keys(data.errors).forEach(key => {
                                errorMessages.push(data.errors[key][0]);
                            });
                            showError(errorMessages.join(', '));
                        } else {
                            showError(data.message || 'Password reset failed. Please try again.');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    setLoading(false);
                    showError('An error occurred. Please try again.');
                });
            });
        });
    </script>
</body>

</html>

