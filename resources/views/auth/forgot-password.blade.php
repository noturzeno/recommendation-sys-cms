<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Forgot Password - {{ config('app.name', 'Keystone') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <div class="min-h-screen flex">
        <!-- Left Column - Forgot Password Form -->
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
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Forgot Password?</h1>
                    <p class="text-gray-600">No worries! Enter your email address and we'll send you a link to reset your password.</p>
                </div>

                <!-- Success Message -->
                <div id="success-message" class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg hidden">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <div class="text-sm text-green-700" id="success-message-text"></div>
                    </div>
                </div>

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

                <!-- Forgot Password Form -->
                <form method="POST" action="{{ route('password.email') }}" id="forgot-password-form" class="space-y-6">
                    @csrf

                    <div class="space-y-4">
                        <!-- Email Input -->
                        <div>
                            <div class="relative">
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                    autocomplete="email" autofocus
                                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-gray-900 placeholder-gray-500 @error('email') border-red-500 @enderror"
                                    placeholder="Enter Your Email">
                                <div id="email-validation-icon" class="absolute inset-y-0 right-0 pr-3 flex items-center hidden">
                                    <svg id="email-valid-icon" class="h-5 w-5 text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <svg id="email-error-icon" class="h-5 w-5 text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div id="email-error" class="mt-2 text-sm text-red-600 hidden"></div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submit-btn"
                            class="w-full bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                            <span id="submit-text">Send Reset Link</span>
                            <span id="submit-loading" class="hidden">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Sending...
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
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Secure Password Reset</h2>
                <p class="text-gray-600 mb-8">
                    We'll send you a secure link to reset your password. The link will expire in 60 minutes for your security.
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
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('forgot-password-form');
            const emailInput = document.getElementById('email');
            const submitBtn = document.getElementById('submit-btn');
            const submitText = document.getElementById('submit-text');
            const submitLoading = document.getElementById('submit-loading');
            const successMessage = document.getElementById('success-message');
            const successMessageText = document.getElementById('success-message-text');
            const errorMessage = document.getElementById('error-message');
            const errorMessageText = document.getElementById('error-message-text');

            // Email format validation
            function isValidEmailFormat(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

            function validateEmailFormat(email) {
                const validationIcon = document.getElementById('email-validation-icon');
                const validIcon = document.getElementById('email-valid-icon');
                const errorIcon = document.getElementById('email-error-icon');
                const emailError = document.getElementById('email-error');

                if (!email || email.length === 0) {
                    validationIcon.classList.add('hidden');
                    emailInput.classList.remove('border-red-500', 'border-green-500');
                    emailInput.classList.add('border-gray-300');
                    emailError.classList.add('hidden');
                    return false;
                }

                if (isValidEmailFormat(email)) {
                    validationIcon.classList.remove('hidden');
                    validIcon.classList.remove('hidden');
                    errorIcon.classList.add('hidden');
                    emailInput.classList.remove('border-red-500', 'border-gray-300');
                    emailInput.classList.add('border-green-500');
                    emailError.classList.add('hidden');
                    return true;
                } else {
                    validationIcon.classList.remove('hidden');
                    validIcon.classList.add('hidden');
                    errorIcon.classList.remove('hidden');
                    emailInput.classList.remove('border-green-500', 'border-gray-300');
                    emailInput.classList.add('border-red-500');
                    emailError.textContent = 'Invalid email format';
                    emailError.classList.remove('hidden');
                    return false;
                }
            }

            // Real-time email validation
            emailInput.addEventListener('input', function() {
                validateEmailFormat(this.value.trim());
                hideMessages();
            });

            emailInput.addEventListener('blur', function() {
                validateEmailFormat(this.value.trim());
            });

            function showSuccess(message) {
                successMessageText.textContent = message;
                successMessage.classList.remove('hidden');
                errorMessage.classList.add('hidden');
            }

            function showError(message) {
                errorMessageText.textContent = message;
                errorMessage.classList.remove('hidden');
                successMessage.classList.add('hidden');
            }

            function hideMessages() {
                successMessage.classList.add('hidden');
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

            // Handle form submission
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const email = emailInput.value.trim();

                // Validate email format
                if (!email || !isValidEmailFormat(email)) {
                    showError('Please enter a valid email address');
                    validateEmailFormat(email);
                    return;
                }

                // Hide previous messages
                hideMessages();

                // Set loading state
                setLoading(true);

                // Make AJAX request
                fetch('{{ route("password.email") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ email: email })
                })
                .then(response => {
                    return response.json().then(data => {
                        return { status: response.status, data: data };
                    });
                })
                .then(({ status, data }) => {
                    setLoading(false);

                    if (data.success) {
                        showSuccess(data.message || 'Password reset link has been sent to your email address. Please check your inbox.');
                        form.reset();
                        emailInput.classList.remove('border-green-500', 'border-red-500');
                        emailInput.classList.add('border-gray-300');
                        document.getElementById('email-validation-icon').classList.add('hidden');
                    } else {
                        if (data.errors && data.errors.email) {
                            showError(data.errors.email[0]);
                        } else {
                            showError(data.message || 'Unable to send password reset link. Please try again.');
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

