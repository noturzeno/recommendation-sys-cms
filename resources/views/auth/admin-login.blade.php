<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login - {{ config('app.name', 'Keystone') }}</title>
    
    <!-- CSRF Token Handler - Must load synchronously to intercept all fetch requests -->
    <script src="{{ asset('js/csrf-handler.js') }}"></script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        .admin-login-page {
            font-family: Inter, -apple-system, system-ui, 'Segoe UI', Helvetica, Arial, sans-serif;
        }
        .admin-login-input {
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            background: #fff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .admin-login-input:focus {
            outline: none;
            border-color: #097fe8;
            box-shadow: 0 0 0 3px rgba(9, 127, 232, 0.2);
        }
        .admin-login-card-shadow {
            box-shadow:
                rgba(0, 0, 0, 0.04) 0 4px 18px,
                rgba(0, 0, 0, 0.027) 0 2.025px 7.84688px,
                rgba(0, 0, 0, 0.02) 0 0.8px 2.925px,
                rgba(0, 0, 0, 0.01) 0 0.175px 1.04062px;
        }
        /* Lets us run JS when Chrome/Safari autofill applies (no reliable input event). */
        @keyframes admin-login-on-autofill {
            from { opacity: 0.999; }
            to { opacity: 1; }
        }
        #email:-webkit-autofill {
            animation-name: admin-login-on-autofill;
            animation-duration: 0.001s;
        }
        .admin-login-hero-panel {
            position: relative;
            border-left: 1px solid rgba(255, 255, 255, 0.1);
        }
        .admin-login-hero-gradient {
            background-color: #0f172a;
            background-image:
                radial-gradient(ellipse 120% 80% at 0% 0%, rgba(0, 117, 222, 0.28) 0%, transparent 55%),
                radial-gradient(ellipse 90% 70% at 100% 15%, rgba(129, 140, 248, 0.22) 0%, transparent 50%),
                radial-gradient(ellipse 80% 60% at 80% 100%, rgba(14, 165, 233, 0.18) 0%, transparent 45%),
                linear-gradient(165deg, #131c35 0%, #1e2a5a 32%, #1d3a8a 58%, #0c4a6e 100%);
        }
        .admin-login-hero-art-wrap {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow:
                0 0 0 1px rgba(255, 255, 255, 0.06) inset,
                0 20px 40px -14px rgba(15, 23, 42, 0.5);
            /* No backdrop-filter: blur makes vectors look soft on retina displays */
        }
        .admin-login-hero-svg {
            display: block;
            shape-rendering: geometricPrecision;
            text-rendering: geometricPrecision;
        }
        @media (prefers-reduced-motion: no-preference) {
            .admin-login-hero-float {
                animation: admin-login-hero-float 10s ease-in-out infinite;
            }
            .admin-login-hero-float-delayed {
                animation: admin-login-hero-float 11s ease-in-out infinite;
                animation-delay: -3s;
            }
        }
        @keyframes admin-login-hero-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }
        .admin-login-brand {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            padding: 11px 18px 11px 12px;
            border-radius: 14px;
            background: linear-gradient(180deg, #ffffff 0%, #fafafa 100%);
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.04),
                0 8px 28px -6px rgba(15, 23, 42, 0.08);
        }
        .admin-login-brand-mark {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            flex-shrink: 0;
            background: linear-gradient(145deg, #1a9bff 0%, #0075de 42%, #005bab 100%);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.28),
                0 4px 14px rgba(0, 117, 222, 0.38),
                0 1px 2px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 91, 171, 0.35);
        }
        .admin-login-brand-text {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
            min-width: 0;
        }
        .admin-login-brand-name {
            font-size: 1.375rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.15;
            color: rgba(0, 0, 0, 0.92);
        }
        .admin-login-brand-tag {
            font-size: 0.6875rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #615d59;
        }
    </style>
</head>

<body class="admin-login-page min-h-screen bg-white text-[rgba(0,0,0,0.95)] antialiased">
    <div class="min-h-screen flex">
        <!-- Left Column - Login Form -->
        <div class="flex-1 flex flex-col justify-center px-8 lg:px-12 xl:px-16 py-10 lg:py-12">
            <div class="max-w-md mx-auto w-full">

                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-[1.625rem] sm:text-[1.75rem] font-bold tracking-[-0.025em] text-[rgba(0,0,0,0.95)] mb-2 leading-tight"> {{ config('app.name', 'Laravel') }} Administrator Login</h1>
                    <p class="text-[0.9375rem] text-[#615d59] leading-relaxed">Please enter your credentials to continue.</p>
                </div>

                <!-- Success Message -->
                @if (session('success'))
                <div class="mb-6 p-4 rounded-[8px] border border-[#1aae39]/25 bg-[#1aae39]/[0.06]">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-[#1aae39] mr-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <div class="text-sm text-[#1aae39] font-medium">{{ session('success') }}</div>
                    </div>
                </div>
                @endif

                <!-- Error Messages -->
                @if ($errors->any())
                <div class="mb-6 p-4 rounded-[8px] border border-red-200/80 bg-red-50/80">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-600 mr-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <div class="text-sm text-red-800">
                            @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('auth.login', [], false) }}" id="login-form" class="space-y-6">
                    @csrf
                    <input type="hidden" name="role" value="admin">

                    <div class="space-y-4">
                        <!-- Email Input -->
                        <div>
                            <div class="relative">
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                    autocomplete="username" inputmode="email" autofocus
                                    class="admin-login-input w-full px-4 py-3 text-[0.9375rem] text-[rgba(0,0,0,0.95)] placeholder:text-[#a39e98]"
                                    placeholder="Enter your email">
                                <div id="email-validation-icon" class="absolute inset-y-0 right-0 pr-3 flex items-center hidden">
                                    <svg id="email-valid-icon" class="h-5 w-5 text-[#1aae39] hidden" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <svg id="email-error-icon" class="h-5 w-5 text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div id="email-error" class="mt-2 text-sm text-red-700 hidden"></div>
                            <div id="email-checking" class="mt-2 text-sm text-[#615d59] hidden">
                                <span class="inline-flex items-center">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-[#0075de]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Verifying email…
                                </span>
                            </div>
                            <p id="email-autofill-hint" class="mt-2 text-xs text-[#615d59] leading-relaxed hidden">
                                Using a saved password? Tap <span class="font-medium text-[rgba(0,0,0,0.85)]">Continue</span> after the email appears so we can verify it.
                            </p>
                            <button type="button" id="email-continue-btn" disabled
                                class="mt-3 w-full bg-[#0075de] hover:bg-[#005bab] disabled:opacity-45 disabled:cursor-not-allowed disabled:hover:bg-[#0075de] text-white font-semibold text-[0.9375rem] py-3 px-6 rounded-[8px] border border-transparent transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2">
                                Continue
                            </button>
                        </div>

                        <!-- Password Section - Initially Hidden -->
                        <div id="password-section" class="hidden space-y-4">
                            <!-- Password Input -->
                            <div class="relative">
                                <input type="password" id="password" name="password"
                                    autocomplete="current-password"
                                    class="admin-login-input w-full px-4 py-3 pr-11 text-[0.9375rem] text-[rgba(0,0,0,0.95)] placeholder:text-[#a39e98]"
                                    placeholder="Enter your password">
                                <button type="button" onclick="togglePassword('password')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <svg id="eye-open" class="h-5 w-5 text-[#a39e98] hover:text-[#615d59]" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Remember & Forgot -->
                            <div class="flex items-center justify-between">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="remember"
                                        class="h-4 w-4 rounded border-black/10 text-[#0075de] focus:ring-2 focus:ring-[#097fe8] focus:ring-offset-0">
                                    <span class="ml-2 text-sm text-[#615d59]">Remember me</span>
                                </label>
                                <a href="{{ route('password.request', [], false) }}"
                                    class="text-sm font-semibold text-[#0075de] hover:text-[#005bab] transition-colors duration-200">
                                    Forgot password
                                </a>
                            </div>

                            <!-- reCAPTCHA -->
                            <div>
                                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}" data-callback="onRecaptchaSuccess" data-expired-callback="onRecaptchaExpired"></div>
                                <div id="recaptcha-error" class="mt-2 text-sm text-red-600 hidden"></div>
                                @if ($errors->has('g-recaptcha-response'))
                                <p class="mt-2 text-sm text-red-600">{{ $errors->first('g-recaptcha-response') }}</p>
                                @endif
                            </div>

                            <!-- Login Error Message -->
                            <div id="login-error" class="p-4 rounded-[8px] border border-red-200/80 bg-red-50/80 hidden">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-red-600 mr-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <div class="text-sm text-red-800" id="login-error-message"></div>
                                </div>
                            </div>

                            <!-- Login Button -->
                            <button type="submit" id="login-btn" disabled
                                class="w-full bg-[#0075de] hover:bg-[#005bab] text-white font-semibold text-[0.9375rem] py-3 px-6 rounded-[8px] border border-transparent transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 opacity-50 cursor-not-allowed disabled:hover:bg-[#0075de]">
                                Log in
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Account Prompt -->
                {{-- <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">Don't have an account?</p>
                </div> --}}

                <!-- Divider -->
                {{-- <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-black/10"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-gray-50 text-gray-500">Or Continue With</span>
                    </div>
                </div> --}}

                <!-- Social Login -->
                {{-- <div class="flex justify-center space-x-4">
                    <button
                        class="w-12 h-12 bg-white border border-black/10 rounded-full flex items-center justify-center hover:bg-gray-50 transition-colors duration-200">
                        <svg class="w-6 h-6" viewBox="0 0 24 24">
                            <path fill="#4285F4"
                                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                            <path fill="#34A853"
                                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                            <path fill="#FBBC05"
                                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
                            <path fill="#EA4335"
                                d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                        </svg>
                    </button>
                    <button
                        class="w-12 h-12 bg-black border border-black/10 rounded-full flex items-center justify-center hover:bg-gray-800 transition-colors duration-200">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z" />
                        </svg>
                    </button>
                    <button
                        class="w-12 h-12 bg-blue-600 border border-black/10 rounded-full flex items-center justify-center hover:bg-blue-700 transition-colors duration-200">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg>
                    </button>
                </div> --}}
            </div>
        </div>

        <!-- Right Column - Hero illustration -->
        <div class="hidden lg:flex lg:flex-1 admin-login-hero-panel relative min-h-screen flex-col items-center justify-center p-10 xl:p-20 overflow-hidden">
            <div class="absolute inset-0 admin-login-hero-gradient" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-0 opacity-[0.14] mix-blend-soft-light" style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%220 0 256 256%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22n%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.9%22 numOctaves=%223%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23n)%22/%3E%3C/svg%3E');" aria-hidden="true"></div>

            <div class="relative z-10 w-full max-w-[28rem] xl:max-w-[30rem] flex flex-col items-center text-center">
                <p class="text-[0.6875rem] font-semibold uppercase tracking-[0.2em] text-white/45 mb-5 xl:mb-6">Secure administrator access</p>

                <div class="admin-login-hero-art-wrap w-full rounded-[1.75rem] xl:rounded-[2rem] p-6 xl:p-9 mb-9 xl:mb-11">
                    <svg class="admin-login-hero-svg w-full h-auto" viewBox="0 0 520 340" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-labelledby="adminLoginHeroTitle">
                        <title id="adminLoginHeroTitle">Secure workspace: team authenticating to a protected admin console</title>
                        <defs>
                            <linearGradient id="adminHeroBezel" x1="96" y1="64" x2="400" y2="280" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#94a3b8"/>
                                <stop offset="0.45" stop-color="#64748b"/>
                                <stop offset="1" stop-color="#475569"/>
                            </linearGradient>
                            <linearGradient id="adminHeroBezelRim" x1="244" y1="68" x2="244" y1="88" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#ffffff" stop-opacity="0.55"/>
                                <stop offset="1" stop-color="#ffffff" stop-opacity="0"/>
                            </linearGradient>
                            <linearGradient id="adminHeroDisplay" x1="120" y1="88" x2="376" y2="232" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#f8fafc"/>
                                <stop offset="0.35" stop-color="#e0f2fe"/>
                                <stop offset="1" stop-color="#7dd3fc"/>
                            </linearGradient>
                            <linearGradient id="adminHeroDisplayShine" x1="120" y1="88" x2="280" y2="200" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#ffffff" stop-opacity="0.65"/>
                                <stop offset="0.28" stop-color="#ffffff" stop-opacity="0.12"/>
                                <stop offset="1" stop-color="#ffffff" stop-opacity="0"/>
                            </linearGradient>
                            <linearGradient id="adminHeroLockBody" x1="260" y1="138" x2="260" y2="190" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#38bdf8"/>
                                <stop offset="0.55" stop-color="#0ea5e9"/>
                                <stop offset="1" stop-color="#0075de"/>
                            </linearGradient>
                            <linearGradient id="adminHeroLockTop" x1="260" y1="138" x2="260" y1="158" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#ffffff" stop-opacity="0.45"/>
                                <stop offset="1" stop-color="#ffffff" stop-opacity="0"/>
                            </linearGradient>
                            <linearGradient id="adminHeroKey" x1="360" y1="148" x2="448" y2="236" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#fdba74"/>
                                <stop offset="0.5" stop-color="#fb923c"/>
                                <stop offset="1" stop-color="#ea580c"/>
                            </linearGradient>
                            <linearGradient id="adminHeroKeyShine" x1="372" y1="160" x2="420" y2="200" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#ffffff" stop-opacity="0.55"/>
                                <stop offset="1" stop-color="#ffffff" stop-opacity="0"/>
                            </linearGradient>
                            <filter id="adminHeroShadow" x="-12%" y="-12%" width="124%" height="124%" color-interpolation-filters="sRGB">
                                <feDropShadow dx="0" dy="8" stdDeviation="5" flood-color="#0f172a" flood-opacity="0.28"/>
                            </filter>
                        </defs>

                        <!-- Ambient accents -->
                        <g opacity="0.5">
                            <path d="M36 268c18-42 44-62 72-74-12 34-10 62 4 84-28-4-52 2-76-10z" fill="#818cf8" fill-opacity="0.35"/>
                            <path d="M44 278c-8-28 2-52 18-68 12 24 10 46 2 66-8 0-14 2-20 2z" fill="#38bdf8" fill-opacity="0.25"/>
                        </g>
                        <g opacity="0.4" fill="#e2e8f0">
                            <rect x="412" y="40" width="12" height="12" rx="2" transform="rotate(22 418 46)"/>
                            <rect x="48" y="52" width="9" height="9" rx="2" transform="rotate(-15 52.5 56.5)"/>
                            <path d="M438 108l8 8-8 8-8-8 8-8z"/>
                        </g>

                        <!-- Trail & plane -->
                        <path d="M56 44c52 22 96 54 132 96" stroke="rgba(251,146,60,0.55)" stroke-width="1.75" stroke-dasharray="4 8" stroke-linecap="round" fill="none"/>
                        <path d="M48 38l20 7-8 5-12-12z" fill="#fb7185"/>
                        <path d="M52 40l6 2.5-2.5 1.5-3.5-4z" fill="#fda4af" opacity="0.9"/>

                        <!-- Ground -->
                        <ellipse cx="260" cy="298" rx="190" ry="12" fill="#0f172a" fill-opacity="0.25"/>

                        <!-- Monitor group -->
                        <g filter="url(#adminHeroShadow)">
                            <rect x="108" y="68" width="272" height="196" rx="20" fill="url(#adminHeroBezel)"/>
                            <rect x="112" y="72" width="264" height="24" rx="16" fill="url(#adminHeroBezelRim)"/>
                            <rect x="124" y="84" width="240" height="164" rx="12" fill="url(#adminHeroDisplay)"/>
                            <rect x="124" y="84" width="240" height="164" rx="12" fill="url(#adminHeroDisplayShine)" opacity="0.85"/>
                            <rect x="124" y="84" width="240" height="164" rx="12" fill="none" stroke="#0284c7" stroke-opacity="0.4" stroke-width="2" vector-effect="non-scaling-stroke"/>
                            <!-- Subtle UI chrome on screen -->
                            <rect x="140" y="98" width="72" height="6" rx="3" fill="#94a3b8" fill-opacity="0.5"/>
                            <rect x="140" y="112" width="208" height="4" rx="2" fill="#cbd5e1"/>
                            <rect x="140" y="122" width="160" height="4" rx="2" fill="#cbd5e1"/>
                        </g>

                        <!-- Padlock (centered on display) — crisp fills, no blur filters -->
                        <g>
                            <rect x="228" y="138" width="64" height="52" rx="12" fill="url(#adminHeroLockBody)"/>
                            <rect x="228" y="138" width="64" height="22" rx="12" fill="url(#adminHeroLockTop)"/>
                            <rect x="228" y="138" width="64" height="52" rx="12" fill="none" stroke="#005bab" stroke-width="2" stroke-opacity="0.45" vector-effect="non-scaling-stroke"/>
                            <path d="M244 138V118a16 16 0 0132 0v20" stroke="#0c4a6e" stroke-width="4" stroke-linecap="round" fill="none" vector-effect="non-scaling-stroke"/>
                            <circle cx="260" cy="166" r="9" fill="#f0f9ff" stroke="#bae6fd" stroke-width="1" vector-effect="non-scaling-stroke"/>
                            <circle cx="260" cy="166" r="4" fill="#0075de"/>
                            <rect x="257" y="166" width="6" height="11" rx="1.5" fill="#93c5fd"/>
                        </g>

                        <!-- Stand -->
                        <path d="M232 264h56v14c0 6.627-5.373 12-12 12h-32c-6.627 0-12-5.373-12-12v-14z" fill="#1e293b"/>
                        <rect x="208" y="282" width="104" height="10" rx="5" fill="#0f172a" fill-opacity="0.4"/>

                        <!-- Seated figure + laptop -->
                        <ellipse cx="168" cy="292" rx="36" ry="8" fill="#0f172a" fill-opacity="0.12"/>
                        <circle cx="168" cy="232" r="17" fill="#fcd9a4"/>
                        <path d="M152 250c-10 0-18 12-20 28h48c-2-16-10-28-20-28h-8z" fill="#1e293b"/>
                        <path d="M158 250h20v36c0 4-3 7-7 7h-6c-4 0-7-3-7-7v-36z" fill="#334155"/>
                        <rect x="128" y="242" width="52" height="32" rx="5" fill="#f8fafc" stroke="#94a3b8" stroke-width="1.5"/>
                        <rect x="134" y="248" width="40" height="20" rx="2" fill="#e2e8f0"/>
                        <line x1="140" y1="254" x2="168" y2="254" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round"/>

                        <!-- Standing figure -->
                        <circle cx="372" cy="196" r="15" fill="#e8c4a0"/>
                        <path d="M358 212c-8 0-14 10-16 24h44c-2-14-8-24-16-24h-12z" fill="#1e293b"/>
                        <path d="M366 212h12v40c0 3.314-2.686 6-6 6h0c-3.314 0-6-2.686-6-6v-40z" fill="#475569"/>
                        <rect x="352" y="220" width="32" height="14" rx="5" fill="#475569"/>

                        <!-- Key -->
                        <g class="admin-login-hero-float-delayed">
                            <circle cx="402" cy="168" r="24" fill="url(#adminHeroKey)"/>
                            <circle cx="402" cy="168" r="24" fill="url(#adminHeroKeyShine)"/>
                            <circle cx="402" cy="168" r="10" fill="#fff7ed" stroke="#ea580c" stroke-width="1.25"/>
                            <circle cx="402" cy="168" r="4.5" fill="#fdba74"/>
                            <rect x="420" y="161" width="62" height="14" rx="4" fill="url(#adminHeroKey)"/>
                            <rect x="468" y="152" width="11" height="11" rx="2.5" fill="url(#adminHeroKey)"/>
                            <rect x="468" y="173" width="11" height="11" rx="2.5" fill="url(#adminHeroKey)"/>
                            <rect x="424" y="164" width="36" height="8" rx="2" fill="#ffffff" fill-opacity="0.25"/>
                        </g>
                    </svg>
                </div>

                <h2 class="text-[1.625rem] xl:text-[1.75rem] font-bold tracking-[-0.03em] text-white mb-3 leading-[1.2] [text-wrap:balance]">
                    Admin Control Center
                </h2>
                <p class="text-[0.9375rem] xl:text-[1rem] text-white/80 leading-relaxed max-w-[24rem] font-medium [text-wrap:pretty]">
                    Unified access to users, content, moderation, and system operations—protected by enterprise-grade authentication.
                </p>
                <div class="mt-9 flex items-center justify-center gap-1.5" aria-hidden="true">
                    <span class="h-1 w-10 rounded-full bg-white/90"></span>
                    <span class="h-1 w-1.5 rounded-full bg-white/35"></span>
                    <span class="h-1 w-1.5 rounded-full bg-white/35"></span>
                </div>
            </div>
        </div>
    </div>


    <script>
        let emailValidated = false;
        let checkEmailController = null;
        let lastVerifiedNormalizedEmail = '';
        let emailCheckInFlight = false;

        function sanitizeEmailDisplay(raw) {
            if (raw == null) return '';
            let s = String(raw);
            s = s.replace(/[\u200B-\u200D\uFEFF\u00AD]/g, '');
            s = s.replace(/\u00A0/g, ' ').replace(/\u202F/g, ' ');
            return s.trim();
        }

        function normalizeLoginEmailJs(raw) {
            return sanitizeEmailDisplay(raw).toLowerCase();
        }

        // Email format validation function
        function isValidEmailFormat(email) {
            if (!email || email.length === 0) return false;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        function validateEmailFormat(email, showErrors = false) {
            const emailInput = document.getElementById('email');
            const validationIcon = document.getElementById('email-validation-icon');
            const validIcon = document.getElementById('email-valid-icon');
            const errorIcon = document.getElementById('email-error-icon');

            if (!email || email.length === 0) {
                validationIcon.classList.add('hidden');
                validIcon.classList.add('hidden');
                errorIcon.classList.add('hidden');
                emailInput.classList.remove('border-red-500', 'border-[#1aae39]');
                emailInput.classList.add('border-black/10');
                hideEmailError();
                return false;
            }

            // Valid shape: stay neutral until the server confirms (avoids green check + autofill false negatives).
            if (isValidEmailFormat(email)) {
                if (!emailValidated) {
                    validationIcon.classList.add('hidden');
                    validIcon.classList.add('hidden');
                    errorIcon.classList.add('hidden');
                    emailInput.classList.remove('border-red-500', 'border-[#1aae39]');
                    emailInput.classList.add('border-black/10');
                }
                hideEmailFormatError();
                return true;
            }

            const hasAtSymbol = email.includes('@');
            const atIndex = email.indexOf('@');
            const afterAtSymbol = hasAtSymbol && atIndex >= 0 ? email.substring(atIndex + 1) : '';
            const hasDomainPattern = hasAtSymbol && afterAtSymbol.length > 0;
            const hasTLDPattern = afterAtSymbol.includes('.') && afterAtSymbol.split('.').pop().length >= 2;
            const emailLooksComplete = hasDomainPattern && hasTLDPattern;
            const emailIsVeryLong = email.length >= 25;
            const shouldShowErrors = showErrors || emailLooksComplete || emailIsVeryLong;

            if (!shouldShowErrors) {
                validationIcon.classList.add('hidden');
                validIcon.classList.add('hidden');
                errorIcon.classList.add('hidden');
                emailInput.classList.remove('border-red-500', 'border-[#1aae39]');
                emailInput.classList.add('border-black/10');
                hideEmailFormatError();
                return false;
            }

            validationIcon.classList.remove('hidden');
            validIcon.classList.add('hidden');
            errorIcon.classList.remove('hidden');
            emailInput.classList.remove('border-[#1aae39]', 'border-black/10');
            emailInput.classList.add('border-red-500');
            showEmailFormatError('Invalid email format');
            return false;
        }

        function resetEmailValidation() {
            const emailInput = document.getElementById('email');
            const validationIcon = document.getElementById('email-validation-icon');
            const validIcon = document.getElementById('email-valid-icon');
            const errorIcon = document.getElementById('email-error-icon');

            validationIcon.classList.add('hidden');
            validIcon.classList.add('hidden');
            errorIcon.classList.add('hidden');
            emailInput.classList.remove('border-red-500', 'border-[#1aae39]');
            emailInput.classList.add('border-black/10');
            hideEmailError();
        }

        function showEmailFormatError(message) {
            const emailError = document.getElementById('email-error');
            if (emailError) {
                emailError.textContent = message;
                emailError.classList.remove('hidden');
            }
        }

        function hideEmailFormatError() {
            const emailError = document.getElementById('email-error');
            if (emailError && emailError.textContent === 'Invalid email format') {
                emailError.classList.add('hidden');
            }
        }

        function syncEmailInputFromSanitize() {
            const emailInput = document.getElementById('email');
            if (!emailInput) return;
            const cleaned = sanitizeEmailDisplay(emailInput.value);
            if (cleaned !== emailInput.value) {
                emailInput.value = cleaned;
            }
        }

        function updateContinueButtonState() {
            const btn = document.getElementById('email-continue-btn');
            const emailInput = document.getElementById('email');
            if (!btn || !emailInput) return;
            const display = sanitizeEmailDisplay(emailInput.value);
            const ok = display.length > 0 && isValidEmailFormat(display);
            btn.disabled = !ok || emailCheckInFlight;
        }

        function setEmailStepVisible(showContinueRow) {
            const btn = document.getElementById('email-continue-btn');
            if (btn) btn.classList.toggle('hidden', !showContinueRow);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('email');
            const loginForm = document.getElementById('login-form');
            const continueBtn = document.getElementById('email-continue-btn');

            function scheduleVerifyAfterAutofill() {
                requestAnimationFrame(function() {
                    setTimeout(function() {
                        syncEmailInputFromSanitize();
                        const display = sanitizeEmailDisplay(emailInput.value);
                        validateEmailFormat(display, false);
                        updateContinueButtonState();
                        const hint = document.getElementById('email-autofill-hint');
                        if (hint && display.length > 0 && isValidEmailFormat(display) && !emailValidated) {
                            hint.classList.remove('hidden');
                        }
                        if (display.length > 0 && isValidEmailFormat(display) && !emailValidated) {
                            const n = normalizeLoginEmailJs(display);
                            if (n !== lastVerifiedNormalizedEmail) {
                                checkAdminEmail();
                            }
                        }
                    }, 120);
                });
            }

            if (emailInput) {
                emailInput.addEventListener('animationstart', function(e) {
                    if (e.animationName === 'admin-login-on-autofill') {
                        scheduleVerifyAfterAutofill();
                    }
                });
            }

            if (continueBtn && emailInput) {
                continueBtn.addEventListener('click', function() {
                    syncEmailInputFromSanitize();
                    const display = sanitizeEmailDisplay(emailInput.value);
                    validateEmailFormat(display, true);
                    if (!isValidEmailFormat(display)) return;
                    checkAdminEmail();
                });
            }

            setTimeout(function() {
                if (!emailInput) return;
                syncEmailInputFromSanitize();
                const display = sanitizeEmailDisplay(emailInput.value);
                if (display.length > 0 && isValidEmailFormat(display) && !emailValidated) {
                    updateContinueButtonState();
                    scheduleVerifyAfterAutofill();
                }
            }, 200);

            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    syncEmailInputFromSanitize();

                    if (!emailValidated) {
                        showEmailError('Verify your email with Continue before signing in.');
                        updateContinueButtonState();
                        return false;
                    }

                    const formData = new FormData(loginForm);
                    const emailField = document.getElementById('email');
                    if (emailField) {
                        formData.set('email', normalizeLoginEmailJs(sanitizeEmailDisplay(emailField.value)));
                    }
                    const loginBtn = document.getElementById('login-btn');
                    const originalBtnText = loginBtn ? loginBtn.textContent : 'Log in';
                    
                    // Disable button and show loading state
                    if (loginBtn) {
                        loginBtn.disabled = true;
                        loginBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        loginBtn.textContent = 'Logging in...';
                    }

                    // Clear previous errors
                    hideEmailError();
                    hideLoginError();

                    // Make AJAX request
                    fetch('{{ route("auth.login", [], false) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    })
                    .then(response => {
                        // Check content type
                        const contentType = response.headers.get('content-type');
                        if (contentType && contentType.includes('application/json')) {
                            return response.json();
                        } else {
                            // If not JSON (shouldn't happen, but handle gracefully)
                            return response.text().then(text => {
                                try {
                                    return JSON.parse(text);
                                } catch (e) {
                                    throw new Error('Invalid response from server');
                                }
                            });
                        }
                    })
                    .then(data => {
                        if (data) {
                            // Handle JSON response (error or success message)
                            if (data.success) {
                                // If success with redirect URL
                                if (data.redirect_url) {
                                    window.location.href = data.redirect_url;
                                    return;
                                } else if (data.redirect) {
                                    window.location.href = data.redirect;
                                    return;
                                } else {
                                    // Default redirect
                                    window.location.href = '/admin/dashboard';
                                    return;
                                }
                            } else {
                                // Show error message
                                if (data.errors) {
                                    // Handle validation errors
                                    let errorMessages = [];
                                    Object.keys(data.errors).forEach(key => {
                                        if (key === 'g-recaptcha-response') {
                                            showRecaptchaError(data.errors[key][0]);
                                        } else if (key === 'email') {
                                            showEmailError(data.errors[key][0]);
                                        } else if (key === 'password') {
                                            showLoginError(data.errors[key][0]);
                                        } else if (key === 'account_status') {
                                            // Handle account status errors (suspended, inactive, etc.)
                                            showLoginError(data.errors[key][0]);
                                        } else {
                                            errorMessages.push(data.errors[key][0]);
                                        }
                                    });
                                    if (errorMessages.length > 0) {
                                        showLoginError(errorMessages.join(', '));
                                    }
                                } else {
                                    // Check if the error is about account suspension
                                    const errorMessage = data.message || 'Login failed. Please check your credentials.';
                                    if (errorMessage.includes('suspended') || errorMessage.includes('Suspended')) {
                                        showLoginError(errorMessage);
                                    } else {
                                        showLoginError(errorMessage);
                                    }
                                }
                                
                                // Re-enable button
                                if (loginBtn) {
                                    loginBtn.disabled = false;
                                    loginBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                                    loginBtn.textContent = originalBtnText;
                                }
                                
                                // Reset reCAPTCHA
                                if (typeof grecaptcha !== 'undefined') {
                                    grecaptcha.reset();
                                    onRecaptchaExpired();
                                }
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Login error:', error);
                        showLoginError('An error occurred during login. Please try again.');
                        
                        // Re-enable button
                        if (loginBtn) {
                            loginBtn.disabled = false;
                            loginBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                            loginBtn.textContent = originalBtnText;
                        }
                        
                        // Reset reCAPTCHA
                        if (typeof grecaptcha !== 'undefined') {
                            grecaptcha.reset();
                            onRecaptchaExpired();
                        }
                    });
                });
            }

            if (emailInput) {
                emailInput.addEventListener('input', function() {
                    if (checkEmailController) {
                        checkEmailController.abort();
                        checkEmailController = null;
                    }
                    emailCheckInFlight = false;
                    const emailCheckingEl = document.getElementById('email-checking');
                    if (emailCheckingEl) emailCheckingEl.classList.add('hidden');

                    syncEmailInputFromSanitize();
                    const display = sanitizeEmailDisplay(this.value);

                    if (emailValidated) {
                        hidePasswordSection();
                        emailValidated = false;
                        lastVerifiedNormalizedEmail = '';
                    }

                    validateEmailFormat(display, false);

                    if (isValidEmailFormat(display)) {
                        hideEmailError();
                    }

                    if (display.length === 0) {
                        resetEmailValidation();
                        lastVerifiedNormalizedEmail = '';
                    }

                    updateContinueButtonState();
                });

                emailInput.addEventListener('change', function() {
                    syncEmailInputFromSanitize();
                    const display = sanitizeEmailDisplay(this.value);
                    validateEmailFormat(display, false);
                    updateContinueButtonState();
                    if (display.length > 0 && isValidEmailFormat(display) && !emailValidated) {
                        if (normalizeLoginEmailJs(display) !== lastVerifiedNormalizedEmail) {
                            checkAdminEmail();
                        }
                    }
                });

                emailInput.addEventListener('blur', function() {
                    syncEmailInputFromSanitize();
                    const display = sanitizeEmailDisplay(this.value);
                    validateEmailFormat(display, true);
                    updateContinueButtonState();

                    if (display.length > 0 && isValidEmailFormat(display) && !emailValidated) {
                        const n = normalizeLoginEmailJs(display);
                        if (n !== lastVerifiedNormalizedEmail) {
                            checkAdminEmail();
                        }
                    }
                });
            }
        });

        function checkAdminEmail() {
            const emailInput = document.getElementById('email');
            if (!emailInput) return;

            syncEmailInputFromSanitize();
            const display = sanitizeEmailDisplay(emailInput.value);

            if (!isValidEmailFormat(display)) {
                validateEmailFormat(display, true);
                emailValidated = false;
                lastVerifiedNormalizedEmail = '';
                hidePasswordSection();
                updateContinueButtonState();
                return;
            }

            const normalized = normalizeLoginEmailJs(display);

            if (checkEmailController) {
                checkEmailController.abort();
            }
            checkEmailController = new AbortController();
            const signal = checkEmailController.signal;

            const emailError = document.getElementById('email-error');
            const emailChecking = document.getElementById('email-checking');

            emailCheckInFlight = true;
            updateContinueButtonState();

            emailChecking.classList.remove('hidden');
            emailError.classList.add('hidden');

            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
            const formBody = new URLSearchParams();
            formBody.set('email', normalized);
            formBody.set('_token', csrfToken);

            const timestamp = Date.now();
            fetch('{{ route("auth.check.admin.email", [], false) }}?_=' + timestamp, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Cache-Control': 'no-cache',
                    'Pragma': 'no-cache'
                },
                cache: 'no-store',
                credentials: 'same-origin',
                signal: signal,
                body: formBody
            })
            .then(async (response) => {
                const text = await response.text();
                try {
                    return text ? JSON.parse(text) : {};
                } catch (e) {
                    throw new Error('Invalid response from server');
                }
            })
            .then(data => {
                if (signal.aborted) return;

                emailChecking.classList.add('hidden');
                emailCheckInFlight = false;
                updateContinueButtonState();

                const validationIcon = document.getElementById('email-validation-icon');
                const validIcon = document.getElementById('email-valid-icon');
                const errorIcon = document.getElementById('email-error-icon');

                if (data.success && data.valid) {
                    emailValidated = true;
                    lastVerifiedNormalizedEmail = normalized;
                    showPasswordSection();
                    hideEmailError();
                    emailInput.setCustomValidity('');
                    if (validationIcon && validIcon && errorIcon) {
                        validationIcon.classList.remove('hidden');
                        validIcon.classList.remove('hidden');
                        errorIcon.classList.add('hidden');
                        emailInput.classList.remove('border-red-500', 'border-black/10');
                        emailInput.classList.add('border-[#1aae39]');
                    }
                } else {
                    emailValidated = false;
                    lastVerifiedNormalizedEmail = '';
                    hidePasswordSection();

                    const notFoundMsg = (data.message || '').toLowerCase().includes('no account found');
                    if (data.suspended) {
                        showEmailError(data.message || 'Your account has been suspended. Please contact the administrator for assistance.');
                    } else if (notFoundMsg) {
                        showEmailError((data.message || 'No account found with this email.') + ' If you use a password manager, clear the field, retype the email, then tap Continue.');
                    } else {
                        showEmailError(data.message || 'This email is not registered for admin access');
                    }

                    emailInput.setCustomValidity(data.message || 'Invalid email for admin login');
                    if (validationIcon && validIcon && errorIcon) {
                        validationIcon.classList.remove('hidden');
                        validIcon.classList.add('hidden');
                        errorIcon.classList.remove('hidden');
                        emailInput.classList.remove('border-[#1aae39]', 'border-black/10');
                        emailInput.classList.add('border-red-500');
                    }
                }
            })
            .catch(error => {
                if (error.name === 'AbortError') return;

                emailChecking.classList.add('hidden');
                emailCheckInFlight = false;
                updateContinueButtonState();

                console.error('Error checking email:', error);
                emailValidated = false;
                lastVerifiedNormalizedEmail = '';
                hidePasswordSection();
                showEmailError('Could not verify your email. Check your connection, disable blockers for this site, or tap Continue to retry.');
                const validIcon = document.getElementById('email-valid-icon');
                const errorIcon = document.getElementById('email-error-icon');
                const validationIcon = document.getElementById('email-validation-icon');
                if (validationIcon && validIcon && errorIcon) {
                    validationIcon.classList.remove('hidden');
                    validIcon.classList.add('hidden');
                    errorIcon.classList.remove('hidden');
                    emailInput.classList.remove('border-[#1aae39]', 'border-black/10');
                    emailInput.classList.add('border-red-500');
                }
            });
        }

        function showPasswordSection() {
            const passwordSection = document.getElementById('password-section');
            const autofillHint = document.getElementById('email-autofill-hint');
            if (autofillHint) autofillHint.classList.add('hidden');
            if (passwordSection) {
                passwordSection.classList.remove('hidden');
                const passwordInput = document.getElementById('password');
                if (passwordInput) {
                    passwordInput.setAttribute('required', 'required');
                }
                setTimeout(function() {
                    if (passwordInput) {
                        passwordInput.focus();
                    }
                }, 100);
            }
            setEmailStepVisible(false);
        }

        function hidePasswordSection() {
            const passwordSection = document.getElementById('password-section');
            if (passwordSection) {
                passwordSection.classList.add('hidden');
                const passwordInput = document.getElementById('password');
                if (passwordInput) {
                    passwordInput.value = '';
                    passwordInput.removeAttribute('required');
                }
                const loginBtn = document.getElementById('login-btn');
                if (loginBtn) {
                    loginBtn.disabled = true;
                    loginBtn.classList.add('opacity-50', 'cursor-not-allowed');
                }
                if (typeof grecaptcha !== 'undefined') {
                    grecaptcha.reset();
                }
            }
            setEmailStepVisible(true);
            updateContinueButtonState();
        }

        function showEmailError(message) {
            const emailError = document.getElementById('email-error');
            if (emailError) {
                emailError.textContent = message;
                emailError.classList.remove('hidden');
            }
        }

        function hideEmailError() {
            const emailError = document.getElementById('email-error');
            const emailInput = document.getElementById('email');

            if (emailError) {
                const currentEmail = emailInput ? sanitizeEmailDisplay(emailInput.value) : '';
                if (currentEmail.length === 0 || isValidEmailFormat(currentEmail)) {
                    emailError.classList.add('hidden');
                }
            }
        }

        function showLoginError(message) {
            const loginError = document.getElementById('login-error');
            const loginErrorMessage = document.getElementById('login-error-message');
            if (loginError && loginErrorMessage) {
                loginErrorMessage.textContent = message;
                loginError.classList.remove('hidden');
                // Scroll to error
                loginError.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        function hideLoginError() {
            const loginError = document.getElementById('login-error');
            if (loginError) {
                loginError.classList.add('hidden');
            }
        }

        function showRecaptchaError(message) {
            const recaptchaError = document.getElementById('recaptcha-error');
            if (recaptchaError) {
                recaptchaError.textContent = message;
                recaptchaError.classList.remove('hidden');
            }
        }

        function hideRecaptchaError() {
            const recaptchaError = document.getElementById('recaptcha-error');
            if (recaptchaError) {
                recaptchaError.classList.add('hidden');
            }
        }

        function onRecaptchaSuccess() {
            const btn = document.getElementById('login-btn');
            if (btn && emailValidated) {
                btn.disabled = false;
                btn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }

        function onRecaptchaExpired() {
            const btn = document.getElementById('login-btn');
            if (btn) {
                btn.disabled = true;
                if (!btn.classList.contains('opacity-50')) btn.classList.add('opacity-50');
                if (!btn.classList.contains('cursor-not-allowed')) btn.classList.add('cursor-not-allowed');
            }
        }

        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById('eye-open');

            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML =
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>';
            } else {
                input.type = 'password';
                icon.innerHTML =
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
            }
        }

    </script>
</body>

</html>