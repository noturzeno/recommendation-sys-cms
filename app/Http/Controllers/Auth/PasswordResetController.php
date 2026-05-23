<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Services\ActivityLogService;
use App\Support\CustomerLoginMethodSettings;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService,
    ) {}

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function showResetPasswordForm(Request $request, $token = null)
    {
        $email = $request->email;

        if (! $token || ! $email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Invalid password reset link. Please request a new one.']);
        }

        $passwordReset = DB::table('customer_password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (! $passwordReset) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'This password reset link has already been used or has expired. Please request a new one.']);
        }

        if (! Hash::check($token, $passwordReset->token)) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Invalid password reset link. Please request a new one.']);
        }

        $expireMinutes = config('auth.passwords.customers.expire', 60);
        $tokenAge = now()->diffInMinutes($passwordReset->created_at);
        if ($tokenAge > $expireMinutes) {
            DB::table('customer_password_reset_tokens')->where('email', $email)->delete();

            return redirect()->route('password.request')
                ->withErrors(['email' => 'This password reset link has expired. Please request a new one.']);
        }

        return view('auth.reset-password', ['token' => $token, 'email' => $email]);
    }

    public function sendResetLinkEmail(Request $request)
    {
        if (! CustomerLoginMethodSettings::isEnabled(CustomerLoginMethodSettings::METHOD_EMAIL)) {
            return $this->sendResetLinkResponse($request, false, 'Password reset via email is currently disabled.', 403);
        }

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:customers,email',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $customer = Customer::where('email', $request->email)->first();
        if (! $customer) {
            $errorMessage = 'We could not find a customer with that email address.';

            return $this->sendResetLinkResponse($request, false, $errorMessage);
        }

        $status = Password::broker('customers')->sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            $this->activityLogService->logAction(
                $customer,
                'password_reset_requested',
                'Requested password reset link',
                $customer,
                ['email' => $customer->email],
                $request
            );

            return $this->sendResetLinkResponse($request, true, 'Password reset link has been sent to your email address. Please check your inbox.');
        }

        $this->activityLogService->logAction(
            $customer,
            'password_reset_failed',
            'Failed to send password reset link',
            $customer,
            ['email' => $customer->email, 'reason' => 'send_failed', 'status' => $status],
            $request
        );

        return $this->sendResetLinkResponse($request, false, 'Unable to send password reset link. Please try again later.', 400);
    }

    protected function sendResetLinkResponse(Request $request, bool $success, string $message, int $errorCode = 422)
    {
        if ($request->expectsJson() || $request->wantsJson()) {
            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $message,
                'errors' => ['email' => [$message]],
            ], $errorCode);
        }

        return $success
            ? back()->with('status', $message)
            : back()->withErrors(['email' => $message])->withInput();
    }

    public function reset(Request $request)
    {
        if (! CustomerLoginMethodSettings::isEnabled(CustomerLoginMethodSettings::METHOD_EMAIL)) {
            return $this->resetFailureResponse($request, 'Password reset via email is currently disabled.', 403);
        }

        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*?&]/',
            ],
        ], [
            'password.regex' => 'The password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (@$!%*?&).',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $email = $request->email;
        $customer = Customer::where('email', $email)->first();

        $passwordReset = DB::table('customer_password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (! $passwordReset) {
            if ($customer) {
                $this->activityLogService->logAction(
                    $customer,
                    'password_reset_failed',
                    'Attempted password reset with invalid or already used token',
                    $customer,
                    ['email' => $email, 'reason' => 'token_not_found'],
                    $request
                );
            }

            return $this->resetFailureResponse($request, 'This password reset link has already been used or has expired. Please request a new one.');
        }

        if (! Hash::check($request->token, $passwordReset->token)) {
            if ($customer) {
                $this->activityLogService->logAction(
                    $customer,
                    'password_reset_failed',
                    'Attempted password reset with invalid token',
                    $customer,
                    ['email' => $email, 'reason' => 'token_mismatch'],
                    $request
                );
            }

            return $this->resetFailureResponse($request, 'Invalid password reset link. Please request a new one.');
        }

        $status = Password::broker('customers')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (CanResetPassword $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            DB::table('customer_password_reset_tokens')->where('email', $email)->delete();

            if ($customer) {
                $this->activityLogService->logAction(
                    $customer,
                    'password_reset',
                    'Password reset successfully',
                    $customer,
                    ['email' => $customer->email],
                    $request
                );
            }

            $successMessage = 'Password reset successfully! You can now login with your new password.';

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMessage,
                ]);
            }

            return redirect()->route('login')->with('success', $successMessage);
        }

        if ($customer) {
            $this->activityLogService->logAction(
                $customer,
                'password_reset_failed',
                'Password reset failed',
                $customer,
                ['email' => $email, 'reason' => 'reset_failed', 'status' => $status],
                $request
            );
        }

        return $this->resetFailureResponse($request, 'Password reset failed. The reset link may have expired. Please request a new one.', 400);
    }

    protected function resetFailureResponse(Request $request, string $message, int $code = 400)
    {
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $code);
        }

        return back()->withErrors(['email' => $message])->withInput();
    }
}
