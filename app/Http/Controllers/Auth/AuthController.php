<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use App\Services\LoginSessionService;
use App\Support\CustomerLoginMethodSettings;
use App\Support\CustomerPasswordRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Sanctum\TransientToken;

class AuthController extends Controller
{
    protected LoginSessionService $loginSessionService;

    public function __construct(LoginSessionService $loginSessionService)
    {
        $this->loginSessionService = $loginSessionService;
    }

    /**
     * Show login form
     */
    public function showLoginForm(Request $request)
    {
        $role = $request->query('role', 'customer');

        return match ($role) {
            'admin' => view('auth.admin-login', compact('role')),
            default => view('auth.customer-login', compact('role')),
        };
    }

    /**
     * Handle login request (admin User or storefront Customer).
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,customer',
            'g-recaptcha-response' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $role = $request->input('role');

        // Verify reCAPTCHA
        $recaptchaResponse = $request->input('g-recaptcha-response');
        $recaptchaVerify = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.secret_key'),
            'response' => $recaptchaResponse,
            'remoteip' => $request->ip(),
        ]);

        if (! ($recaptchaVerify->json('success') === true)) {
            return response()->json([
                'success' => false,
                'message' => 'reCAPTCHA verification failed',
                'errors' => [
                    'g-recaptcha-response' => ['Invalid reCAPTCHA response'],
                ],
            ], 422);
        }

        $credentials = $request->only('email', 'password');
        $emailNormalized = $this->normalizeLoginEmail($credentials['email']);

        if ($role === 'customer' && ! CustomerLoginMethodSettings::isEnabled(CustomerLoginMethodSettings::METHOD_EMAIL)) {
            return response()->json([
                'success' => false,
                'message' => 'Email login is currently disabled.',
            ], 403);
        }

        if ($role === 'admin') {
            $user = User::whereRaw('LOWER(TRIM(email)) = ?', [$emailNormalized])
                ->where('role', 'admin')
                ->where('is_blacklisted', false)
                ->first();

            return $this->finishCredentialLogin($request, $user, credentials: $credentials, role: $role);
        }

        $customer = Customer::whereRaw('LOWER(TRIM(email)) = ?', [$emailNormalized])
            ->where('is_blacklisted', false)
            ->first();

        return $this->finishCredentialLogin($request, $customer, credentials: $credentials, role: $role);
    }

    /**
     * @param  User|Customer|null  $actor
     */
    private function finishCredentialLogin(Request $request, ?object $actor, array $credentials, string $role)
    {
        if (! $actor) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials or account not found for this role',
            ], 401);
        }

        if ($actor instanceof User && ! in_array($actor->role, ['admin'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials or account not found for this role',
            ], 401);
        }

        if ($actor->account_status === 'suspended') {
            return response()->json([
                'success' => false,
                'message' => 'Your account has been suspended. Please contact the administrator for assistance.',
                'errors' => [
                    'account_status' => ['Your account has been suspended. Please contact the administrator for assistance.'],
                ],
            ], 403);
        }

        if ($actor->account_status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Your account is not active. Please contact the administrator for assistance.',
                'errors' => [
                    'account_status' => ['Your account is not active. Please contact the administrator for assistance.'],
                ],
            ], 403);
        }

        if (! $actor->password || ! Hash::check($credentials['password'], $actor->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        if ($actor instanceof Customer) {
            Auth::guard('customer')->login($actor, $request->boolean('remember'));
        } else {
            Auth::guard('web')->login($actor, $request->boolean('remember'));
        }

        $this->loginSessionService->createLoginSession($actor, $request);

        $token = $actor->createToken('auth-token')->plainTextToken;

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'redirect_url' => $this->getRedirectUrl($role),
                'token' => $token,
            ], 200);
        }

        return redirect($this->getRedirectUrl($role));
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        try {
            $user = $request->user();

            if ($user) {
                try {
                    $activeSession = $this->loginSessionService->getActiveSessionOrLatest($user);
                    if ($activeSession) {
                        $this->loginSessionService->markSessionInactive($activeSession);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Failed to mark session inactive during logout: '.$e->getMessage());
                }

                try {
                    $token = $user->currentAccessToken();
                    if ($token && ! ($token instanceof TransientToken)) {
                        $token->delete();
                    }
                } catch (\Exception $e) {
                    \Log::warning('Failed to delete token during logout: '.$e->getMessage());
                }
            }
        } catch (\Exception $e) {
            \Log::info('Logout attempted with expired session: '.$e->getMessage());
        }

        try {
            foreach (['web', 'customer'] as $guard) {
                if (Auth::guard($guard)->check()) {
                    Auth::guard($guard)->logout();
                }
            }
        } catch (\Exception $e) {
            \Log::info('Guard logout failed (may be expired): '.$e->getMessage());
        }

        try {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        } catch (\Exception $e) {
            \Log::info('Session invalidation failed (may be expired): '.$e->getMessage());
        }

        return redirect('/');
    }

    /**
     * Get user/customer profile
     */
    public function profile(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user(),
        ]);
    }

    /**
     * Update profile (customers use `customers` uniqueness; staff users continue to use `users`).
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $emailRule = $user instanceof Customer
            ? Rule::unique('customers', 'email')->ignore($user->id)
            : Rule::unique('users', 'email')->ignore($user->id);

        if ($user instanceof Customer) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => ['required', 'email', Rule::in([$user->email])],
                'phone' => 'nullable|string|max:20',
                'dob' => 'nullable|date|before:today',
                'username' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('customers', 'username')->ignore($user->id),
                ],
                'gender' => ['nullable', 'string', Rule::in(Customer::allowedGenders())],
            ]);
        } else {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => ['required', 'email', $emailRule],
                'phone' => 'nullable|string|max:20',
                'dob' => 'nullable|date|before:today',
            ]);
        }

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'user' => $user,
        ]);
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => ['required', 'confirmed', CustomerPasswordRules::rule()],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = $request->user();

        if (! $user->password || ! Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect',
            ], 400);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully',
        ]);
    }

    /**
     * Check if email is valid for admin login.
     */
    public function checkAdminEmail(Request $request)
    {
        $emailRaw = $request->input('email');
        if ($emailRaw === null || $emailRaw === '') {
            $emailRaw = $request->json('email');
        }
        $emailNormalized = $this->normalizeLoginEmail($emailRaw);

        $validator = Validator::make(
            ['email' => $emailNormalized],
            ['email' => 'required|email'],
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email format',
                'errors' => $validator->errors(),
            ], 422)->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        if (Customer::whereRaw('LOWER(TRIM(email)) = ?', [$emailNormalized])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This email is registered as a storefront customer. Please use customer login.',
                'valid' => false,
                'role' => 'customer',
            ], 403)->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        $user = User::whereRaw('LOWER(TRIM(email)) = ?', [$emailNormalized])->first();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with this email',
                'valid' => false,
            ], 404)->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        if ($user->account_status === 'suspended') {
            return response()->json([
                'success' => false,
                'message' => 'Your account has been suspended. Please contact the administrator for assistance.',
                'valid' => false,
                'suspended' => true,
            ], 403)->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        if ($user->role === 'vendor') {
            return response()->json([
                'success' => false,
                'message' => 'Vendor portal login has been discontinued.',
                'valid' => false,
                'role' => $user->role,
            ], 403)->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'This email is not an administrator account.',
                'valid' => false,
            ], 403)->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        if ($user->account_status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Your account is not active. Please contact the administrator for assistance.',
                'valid' => false,
            ], 403)->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        return response()->json([
            'success' => true,
            'message' => 'Email is valid for admin login',
            'valid' => true,
        ], 200)->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    private function normalizeLoginEmail(?string $email): string
    {
        $email = (string) $email;
        $email = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}\x{00AD}]/u', '', $email);
        $email = str_replace(["\u{00A0}", "\u{202F}"], ' ', $email);

        return Str::lower(trim($email));
    }

    private function getRedirectUrl(string $role): string
    {
        return match ($role) {
            'admin' => '/admin/dashboard',
            'customer' => '/customer/dashboard',
            default => '/dashboard',
        };
    }
}
