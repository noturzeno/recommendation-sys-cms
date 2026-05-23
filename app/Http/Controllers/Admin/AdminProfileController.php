<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Profile\PasswordChangeRequest;
use App\Http\Requests\Admin\Profile\PreferenceUpdateRequest;
use App\Http\Requests\Admin\Profile\ProfileUpdateRequest;
use App\Models\User;
use App\Models\UserLoginSession;
use App\Services\ActivityLogService;
use App\Services\LoginSessionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminProfileController extends Controller
{
    protected LoginSessionService $loginSessionService;

    protected ActivityLogService $activityLogService;

    public function __construct(LoginSessionService $loginSessionService, ActivityLogService $activityLogService)
    {
        $this->loginSessionService = $loginSessionService;
        $this->activityLogService = $activityLogService;
    }

    /**
     * Display the admin profile page
     */
    public function index()
    {
        $user = Auth::user();
        $recentSessions = $this->loginSessionService->getUserRecentSessions($user, 5);
        $sessionStats = $this->loginSessionService->getUserSessionStatistics($user);

        // Get onboarding progress data
        $onboardingProgress = $this->getOnboardingProgress($user);

        $response = response()->view('admin.account.profile', compact('user', 'recentSessions', 'sessionStats', 'onboardingProgress'));

        // Disable caching to ensure fresh data on every load
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
        $response->headers->set('ETag', md5($user->id.$user->updated_at));

        return $response;
    }

    /**
     * Update the admin profile
     */
    public function update(ProfileUpdateRequest $request)
    {
        try {
            $user = Auth::user();
            $validated = $request->validated();

            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                if ($user->profile_image && ! preg_match('#^https?://#i', $user->profile_image)) {
                    Storage::disk('public')->delete($user->profile_image);
                }

                $validated['profile_image'] = $request->file('profile_image')->store('profile-images', 'public');
            }

            $user->update($validated);

            // Log activity
            $this->activityLogService->logAction(
                $user,
                'profile_updated',
                'Updated profile information',
                $user,
                ['changes' => $validated],
                $request
            );

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'user' => $user->fresh(),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Verify current password
     */
    public function verifyCurrentPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
        ]);

        try {
            $user = Auth::user();

            if (! Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect',
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Current password verified successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify password: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Change admin password
     */
    public function changePassword(PasswordChangeRequest $request)
    {
        try {
            $user = Auth::user();

            // Verify current password
            if (! Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect',
                ], 400);
            }

            // Update password
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            // Log activity
            $this->activityLogService->logAction(
                $user,
                'password_changed',
                'Changed account password',
                $user,
                null,
                $request
            );

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to change password: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get admin profile data for API
     */
    public function getProfile()
    {
        $user = Auth::user();
        $recentSessions = $this->loginSessionService->getUserRecentSessions($user, 10);
        $sessionStats = $this->loginSessionService->getUserSessionStatistics($user);

        return response()->json([
            'success' => true,
            'user' => $user,
            'recentSessions' => $recentSessions,
            'sessionStats' => $sessionStats,
        ]);
    }

    /**
     * Update profile image only
     */
    public function updateProfileImage(Request $request)
    {
        $request->validate([
            'profile_image' => 'required_without:profile_image_url|image|mimes:jpeg,png,jpg,gif|max:2048',
            'profile_image_url' => 'required_without:profile_image|url|max:2048',
        ]);

        try {
            $user = Auth::user();

            if ($user->profile_image && ! preg_match('#^https?://#i', $user->profile_image)) {
                Storage::disk('public')->delete($user->profile_image);
            }

            if ($request->hasFile('profile_image')) {
                $imagePath = $request->file('profile_image')->store('profile-images', 'public');
                $user->update(['profile_image' => $imagePath]);
                $displayUrl = asset('storage/'.$imagePath);
                $stored = $imagePath;
                $this->activityLogService->logAction(
                    $user,
                    'file_uploaded',
                    'Uploaded new profile image',
                    $user,
                    ['file_path' => $imagePath],
                    $request
                );
            } else {
                $url = $request->input('profile_image_url');
                $user->update(['profile_image' => $url]);
                $displayUrl = $url;
                $stored = $url;
                $this->activityLogService->logAction(
                    $user,
                    'file_uploaded',
                    'Set profile image from library URL',
                    $user,
                    ['image_url' => $url],
                    $request
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Profile image updated successfully',
                'image_url' => $displayUrl,
                'image_path' => $stored,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile image: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete profile image
     */
    public function deleteProfileImage()
    {
        try {
            $user = Auth::user();

            if ($user->profile_image) {
                if (! preg_match('#^https?://#i', $user->profile_image)) {
                    Storage::disk('public')->delete($user->profile_image);
                }
                $user->update(['profile_image' => null]);

                // Log activity
                $this->activityLogService->logAction(
                    $user,
                    'file_deleted',
                    'Deleted profile image',
                    $user,
                    null,
                    request()
                );

                return response()->json([
                    'success' => true,
                    'message' => 'Profile image deleted successfully',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'No profile image to delete',
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete profile image: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the admin activity log page
     */
    public function activityLog()
    {
        $user = Auth::user();
        $activityStats = $this->activityLogService->getUserActivityStatistics($user);

        // Log activity
        $this->activityLogService->logAction(
            $user,
            'viewed',
            'Viewed activity log',
            null,
            null,
            request()
        );

        $response = response()->view('admin.account.activity-log', compact('user', 'activityStats'));

        // Disable caching to ensure fresh data on every load
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
        $response->headers->set('ETag', md5($user->id.$user->updated_at));

        return $response;
    }

    /**
     * Get admin activity log
     */
    public function getActivityLog(Request $request)
    {
        $user = Auth::user();
        $perPage = $request->get('per_page', 15);

        // Check if export is requested
        if ($request->has('export')) {
            return $this->exportActivityLog($user, $request);
        }

        $filters = [
            'user_id' => $user->id,
            'action' => $request->get('action'),
            'model_type' => $request->get('model_type'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'search' => $request->get('search'),
        ];

        // Remove empty filters
        $filters = array_filter($filters, function ($value) {
            return $value !== null && $value !== '';
        });

        $activities = $this->activityLogService->getActivities($filters, $perPage);

        return response()->json([
            'success' => true,
            'activities' => $activities,
        ]);
    }

    /**
     * Export activity log as CSV
     */
    private function exportActivityLog(User $user, Request $request)
    {
        $filters = [
            'user_id' => $user->id,
            'action' => $request->get('action'),
            'model_type' => $request->get('model_type'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'search' => $request->get('search'),
        ];

        // Remove empty filters
        $filters = array_filter($filters, function ($value) {
            return $value !== null && $value !== '';
        });

        $csvData = $this->activityLogService->exportActivities($filters);
        $filename = 'activity_log_'.now()->format('Y-m-d_H-i-s').'.csv';

        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }

    /**
     * Force logout from all other sessions
     */
    public function forceLogoutOtherSessions()
    {
        try {
            $user = Auth::user();
            $currentSessionId = $this->loginSessionService->getCurrentSessionId();

            // Count sessions that will be logged out
            $sessionsToLogout = UserLoginSession::where('user_id', $user->id)
                ->where('session_id', '!=', $currentSessionId)
                ->where('is_active', true)
                ->count();

            // Mark all other sessions as inactive
            UserLoginSession::where('user_id', $user->id)
                ->where('session_id', '!=', $currentSessionId)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            // Log activity
            $this->activityLogService->logAction(
                $user,
                'sessions_logged_out',
                "Logged out {$sessionsToLogout} other active session(s)",
                $user,
                ['sessions_logged_out' => $sessionsToLogout],
                request()
            );

            return response()->json([
                'success' => true,
                'message' => 'All other sessions have been logged out',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to logout other sessions: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the admin preferences page
     */
    public function preferences()
    {
        $user = Auth::user();

        // Get available timezones
        $timezones = timezone_identifiers_list();

        // Get available languages
        $languages = [
            'en' => 'English',
            'es' => 'Español',
            'fr' => 'Français',
            'de' => 'Deutsch',
            'it' => 'Italiano',
            'pt' => 'Português',
            'ru' => 'Русский',
            'ja' => '日本語',
            'ko' => '한국어',
            'zh' => '中文',
        ];

        // Get available date formats
        $dateFormats = [
            'Y-m-d' => '2024-01-15 (ISO)',
            'd/m/Y' => '15/01/2024 (DD/MM/YYYY)',
            'm/d/Y' => '01/15/2024 (MM/DD/YYYY)',
            'd-m-Y' => '15-01-2024 (DD-MM-YYYY)',
            'm-d-Y' => '01-15-2024 (MM-DD-YYYY)',
        ];

        $response = response()->view('admin.account.preference', compact('user', 'timezones', 'languages', 'dateFormats'));

        // Disable caching to ensure fresh data on every load
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
        $response->headers->set('ETag', md5($user->id.$user->updated_at));

        return $response;
    }

    /**
     * Update admin preferences
     */
    public function updatePreferences(PreferenceUpdateRequest $request)
    {
        try {
            $user = Auth::user();
            $validated = $request->validated();

            // Update user preferences
            $user->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Preferences updated successfully',
                'user' => $user->fresh(),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update preferences: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reset preferences to default
     */
    public function resetPreferences()
    {
        try {
            $user = Auth::user();

            // Reset to default values
            $user->update([
                'timezone' => 'UTC',
                'language' => 'en',
                'date_format' => 'Y-m-d',
                'time_format' => '24h',
                'email_notifications' => true,
                'push_notifications' => true,
                'sms_notifications' => false,
                'theme' => 'light',
                'items_per_page' => 15,
                'auto_save' => true,
                'show_tooltips' => true,
                'compact_mode' => false,
                'preferences' => null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Preferences reset to default successfully',
                'user' => $user->fresh(),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reset preferences: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get user's onboarding progress data
     */
    private function getOnboardingProgress($user)
    {
        $progress = DB::table('user_onboarding_progress')
            ->where('user_id', $user->id)
            ->get()
            ->mapWithKeys(function ($record) {
                $data = json_decode($record->progress_data, true);

                return [$record->flow_name => $data];
            });

        return [
            'flows' => $progress->toArray(),
            'user_id' => $user->id,
        ];
    }
}
