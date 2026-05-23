<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'VO Keystone') }} - Setup Admin Password</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>

<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-2xl mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                    </path>
                </svg>
            </div>
            <h1 class="text-2xl font-semibold text-gray-900">{{ config('app.name', 'VO Keystone') }}</h1>
            <p class="text-gray-600 mt-2">Admin Account Setup</p>
        </div>

        <!-- Setup Password Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <h3 class="text-sm font-medium text-green-800">Success</h3>
                            <p class="mt-1 text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <h3 class="text-sm font-medium text-red-800">Error</h3>
                            <p class="mt-1 text-sm text-red-700">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <h3 class="text-sm font-medium text-red-800">Validation Error</h3>
                            <ul class="mt-1 text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-400 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-blue-800">Welcome, {{ $user->name }}!</h3>
                        <p class="mt-1 text-sm text-blue-700">
                            Please set a secure password for your admin account. Your password must be at least 8 characters long.
                        </p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.setup-password.submit') }}" class="space-y-6">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required autocomplete="new-password"
                            autofocus
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 @error('password') border-red-300 @enderror"
                            placeholder="Enter your new password">
                        <button type="button" onclick="togglePassword('password')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="eye-open-password" class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                </path>
                            </svg>
                            <svg id="eye-closed-password" class="h-5 w-5 text-gray-400 hidden" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21">
                                </path>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Password Strength Indicator -->
                    <div id="password-strength" class="mt-2 hidden">
                        <div class="flex items-center mb-1">
                            <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div id="password-strength-bar" class="h-full transition-all duration-300 rounded-full"></div>
                            </div>
                            <span id="password-strength-text" class="ml-2 text-xs font-medium"></span>
                        </div>
                    </div>
                    
                    <!-- Password Requirements -->
                    <div id="password-requirements" class="mt-2 space-y-1 hidden">
                        <div class="flex items-center text-xs">
                            <svg id="req-length" class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-600">At least 8 characters</span>
                        </div>
                        <div class="flex items-center text-xs">
                            <svg id="req-uppercase" class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-600">One uppercase letter</span>
                        </div>
                        <div class="flex items-center text-xs">
                            <svg id="req-lowercase" class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-600">One lowercase letter</span>
                        </div>
                        <div class="flex items-center text-xs">
                            <svg id="req-number" class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-600">One number</span>
                        </div>
                    </div>
                    
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p id="password-error" class="mt-1 text-sm text-red-600 hidden"></p>
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            autocomplete="new-password"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200 @error('password_confirmation') border-red-300 @enderror"
                            placeholder="Confirm your new password">
                        <button type="button" onclick="togglePassword('password_confirmation')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="eye-open-password_confirmation" class="h-5 w-5 text-gray-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                </path>
                            </svg>
                            <svg id="eye-closed-password_confirmation" class="h-5 w-5 text-gray-400 hidden" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21">
                                </path>
                            </svg>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p id="password-match-error" class="mt-1 text-sm text-red-600 hidden"></p>
                    <p id="password-match-success" class="mt-1 text-sm text-green-600 hidden"></p>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Set Password
                </button>
            </form>

            <!-- Back to Login -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Already have a password?
                    <a href="{{ route('admin.login') }}"
                        class="text-blue-600 hover:text-blue-500 font-medium transition-colors duration-200">Login here</a>
                </p>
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

        // Password validation functions
        function checkPasswordRequirements(password) {
            const requirements = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /[0-9]/.test(password),
            };
            return requirements;
        }

        function calculatePasswordStrength(password) {
            let strength = 0;
            const requirements = checkPasswordRequirements(password);
            
            if (requirements.length) strength += 25;
            if (requirements.uppercase) strength += 25;
            if (requirements.lowercase) strength += 25;
            if (requirements.number) strength += 25;
            
            return strength;
        }

        function updatePasswordStrength(password) {
            const strengthBar = document.getElementById('password-strength-bar');
            const strengthText = document.getElementById('password-strength-text');
            const strengthContainer = document.getElementById('password-strength');
            const passwordInput = document.getElementById('password');
            
            if (!password) {
                strengthContainer.classList.add('hidden');
                passwordInput.classList.remove('border-red-500', 'border-green-500', 'border-yellow-500');
                passwordInput.classList.add('border-gray-300');
                return;
            }

            strengthContainer.classList.remove('hidden');
            const passwordStrength = calculatePasswordStrength(password);
            const requirements = checkPasswordRequirements(password);

            // Update strength bar
            strengthBar.style.width = passwordStrength + '%';
            
            // Update colors and text
            if (passwordStrength === 100 && Object.values(requirements).every(req => req)) {
                strengthBar.className = 'h-full transition-all duration-300 rounded-full bg-green-500';
                strengthText.textContent = 'Strong';
                strengthText.className = 'ml-2 text-xs font-medium text-green-600';
                passwordInput.classList.remove('border-red-500', 'border-yellow-500', 'border-gray-300');
                passwordInput.classList.add('border-green-500');
            } else if (passwordStrength >= 50) {
                strengthBar.className = 'h-full transition-all duration-300 rounded-full bg-yellow-500';
                strengthText.textContent = 'Medium';
                strengthText.className = 'ml-2 text-xs font-medium text-yellow-600';
                passwordInput.classList.remove('border-red-500', 'border-green-500', 'border-gray-300');
                passwordInput.classList.add('border-yellow-500');
            } else {
                strengthBar.className = 'h-full transition-all duration-300 rounded-full bg-red-500';
                strengthText.textContent = 'Weak';
                strengthText.className = 'ml-2 text-xs font-medium text-red-600';
                passwordInput.classList.remove('border-green-500', 'border-yellow-500', 'border-gray-300');
                passwordInput.classList.add('border-red-500');
            }
        }

        function updatePasswordRequirements(password) {
            const requirements = checkPasswordRequirements(password);
            const requirementsContainer = document.getElementById('password-requirements');

            if (!password) {
                requirementsContainer.classList.add('hidden');
                return;
            }

            requirementsContainer.classList.remove('hidden');

            // Update each requirement icon
            ['length', 'uppercase', 'lowercase', 'number'].forEach(req => {
                const icon = document.getElementById(`req-${req}`);
                const span = icon.nextElementSibling;
                
                if (requirements[req]) {
                    // Check icon (green)
                    icon.innerHTML = '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>';
                    icon.classList.remove('text-gray-400');
                    icon.classList.add('text-green-500');
                    span.classList.remove('text-gray-600');
                    span.classList.add('text-green-600');
                } else {
                    // X icon (gray)
                    icon.innerHTML = '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>';
                    icon.classList.remove('text-green-500');
                    icon.classList.add('text-gray-400');
                    span.classList.remove('text-green-600');
                    span.classList.add('text-gray-600');
                }
            });
        }

        function validatePasswordMatch() {
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;
            const matchError = document.getElementById('password-match-error');
            const matchSuccess = document.getElementById('password-match-success');
            const confirmInput = document.getElementById('password_confirmation');

            if (!passwordConfirmation) {
                matchError.classList.add('hidden');
                matchSuccess.classList.add('hidden');
                confirmInput.classList.remove('border-red-500', 'border-green-500');
                confirmInput.classList.add('border-gray-300');
                return;
            }

            if (password !== passwordConfirmation) {
                matchError.textContent = 'Passwords do not match';
                matchError.classList.remove('hidden');
                matchSuccess.classList.add('hidden');
                confirmInput.classList.remove('border-green-500', 'border-gray-300');
                confirmInput.classList.add('border-red-500');
            } else {
                matchError.classList.add('hidden');
                matchSuccess.textContent = 'Passwords match';
                matchSuccess.classList.remove('hidden');
                confirmInput.classList.remove('border-red-500', 'border-gray-300');
                confirmInput.classList.add('border-green-500');
            }
        }

        function validatePasswordForm() {
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;
            const submitButton = document.querySelector('button[type="submit"]');
            const requirements = checkPasswordRequirements(password);
            const allRequirementsMet = Object.values(requirements).every(req => req);
            const passwordsMatch = password && passwordConfirmation && password === passwordConfirmation;

            // Enable/disable submit button
            if (allRequirementsMet && passwordsMatch) {
                submitButton.disabled = false;
                submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                submitButton.disabled = true;
                submitButton.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const passwordConfirmationInput = document.getElementById('password_confirmation');

            // Password validation on input
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                updatePasswordStrength(password);
                updatePasswordRequirements(password);
                validatePasswordMatch();
                validatePasswordForm();
            });

            // Password confirmation validation on input
            passwordConfirmationInput.addEventListener('input', function() {
                validatePasswordMatch();
                validatePasswordForm();
            });

            // Initial form validation
            validatePasswordForm();
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.bg-red-50, .bg-green-50');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>

</html>

