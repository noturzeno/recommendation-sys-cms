<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminEmail;
use App\Models\Customer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class MailingController extends Controller
{
    /**
     * Display the mailing interface
     */
    public function index()
    {
        return view('admin.promote.mailing');
    }

    /**
     * Search users for email suggestions
     */
    public function searchUsers(Request $request): JsonResponse
    {
        try {
            $query = $request->get('q', '');

            if (empty($query)) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                ]);
            }

            $users = User::where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%");
            })
                ->where('email_notifications', true) // Only users who have email notifications enabled
                ->select('id', 'name', 'email', 'role', 'account_status')
                ->limit(10)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $users,
            ]);
        } catch (\Exception $e) {
            Log::error('Error searching users for mailing: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to search users',
            ], 500);
        }
    }

    /**
     * Filter users based on criteria
     */
    public function filterUsers(Request $request): JsonResponse
    {
        try {
            $filters = $request->only([
                'role',
                'status',
                'email_notifications',
                'date_range',
            ]);

            $query = User::query();

            // Apply filters
            if (! empty($filters['role'])) {
                $query->where('role', $filters['role']);
            }

            if (! empty($filters['status'])) {
                $query->where('account_status', $filters['status']);
            }

            if (! empty($filters['email_notifications'])) {
                $query->where('email_notifications', $filters['email_notifications'] === 'enabled');
            }

            if (! empty($filters['date_range'])) {
                $this->applyDateRangeFilter($query, $filters['date_range']);
            }

            // Only include users with email notifications enabled
            $query->where('email_notifications', true);

            $users = $query->select('id', 'name', 'email', 'role', 'account_status')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $users,
            ]);
        } catch (\Exception $e) {
            Log::error('Error filtering users for mailing: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to filter users',
            ], 500);
        }
    }

    /**
     * Save email draft
     */
    public function saveDraft(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'subject' => 'nullable|string|max:255',
                'content' => 'nullable|string',
                'template' => 'nullable|string',
                'recipients' => 'nullable|array',
                'filters' => 'nullable|array',
                'send_schedule' => 'nullable|string',
                'schedule_datetime' => 'nullable|array',
                'track_opens' => 'nullable|boolean',
                'track_clicks' => 'nullable|boolean',
                'send_copy_to_admin' => 'nullable|boolean',
            ]);

            // Store draft in storage
            $draftId = 'draft_'.time().'_'.auth()->id();
            $draftData = array_merge($data, [
                'created_by' => auth()->id(),
                'created_at' => now()->toISOString(),
                'updated_at' => now()->toISOString(),
            ]);

            Storage::put("mailing/drafts/{$draftId}.json", json_encode($draftData));

            return response()->json([
                'success' => true,
                'message' => 'Draft saved successfully',
                'draft_id' => $draftId,
            ]);
        } catch (\Exception $e) {
            Log::error('Error saving mailing draft: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to save draft',
            ], 500);
        }
    }

    /**
     * Send test email
     */
    public function sendTest(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'test_email' => 'required|email',
                'subject' => 'required|string|max:255',
                'content' => 'required|string',
                'template' => 'nullable|string',
            ]);

            $testEmail = $data['test_email'];
            $subject = $data['subject'];
            $content = $data['content'];
            $template = $data['template'] ?? 'blank';

            // Send test email using Mailable
            Mail::to($testEmail)->send(new AdminEmail(
                '[TEST] '.$subject,
                $content,
                'Test User',
                $template
            ));

            Log::info('Test email sent', [
                'to' => $testEmail,
                'subject' => $subject,
                'sent_by' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Test email sent successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('Error sending test email: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to send test email: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send email to recipients
     */
    public function send(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'recipients' => 'required|array|min:1',
                'subject' => 'required|string|max:255',
                'content' => 'required|string',
                'template' => 'nullable|string',
                'send_schedule' => 'required|string|in:now,scheduled',
                'schedule_datetime' => 'nullable|array',
                'track_opens' => 'nullable|boolean',
                'track_clicks' => 'nullable|boolean',
                'send_copy_to_admin' => 'nullable|boolean',
            ]);

            $recipients = $data['recipients'];
            $subject = $data['subject'];
            $content = $data['content'];
            $trackOpens = $data['track_opens'] ?? true;
            $trackClicks = $data['track_clicks'] ?? true;
            $sendCopyToAdmin = $data['send_copy_to_admin'] ?? false;

            // Validate recipients
            $userIds = collect($recipients)->pluck('id')->toArray();
            $validUsers = User::whereIn('id', $userIds)
                ->where('email_notifications', true)
                ->get();

            if ($validUsers->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid recipients found',
                ], 400);
            }

            // Handle scheduling
            if ($data['send_schedule'] === 'scheduled' && ! empty($data['schedule_datetime'])) {
                return $this->scheduleEmail($validUsers, $subject, $content, $data['schedule_datetime'], $trackOpens, $trackClicks, $sendCopyToAdmin);
            }

            // Send emails immediately
            $sentCount = 0;
            $template = $data['template'] ?? 'blank';

            foreach ($validUsers as $user) {
                try {
                    // Send email using Mailable
                    Mail::to($user->email)->send(new AdminEmail(
                        $subject,
                        $content,
                        $user->name,
                        $template
                    ));

                    $sentCount++;

                    // Send copy to admin if requested
                    if ($sendCopyToAdmin) {
                        Mail::to(config('mail.from.address'))->send(new AdminEmail(
                            '[COPY] '.$subject.' - Sent to '.$user->email,
                            $content,
                            'Admin',
                            $template
                        ));
                    }

                } catch (\Exception $e) {
                    Log::error('Error sending email to user', [
                        'user_id' => $user->id,
                        'email' => $user->email,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            // Log the email campaign
            Log::info('Email campaign sent', [
                'sent_by' => auth()->id(),
                'recipient_count' => $sentCount,
                'subject' => $subject,
                'track_opens' => $trackOpens,
                'track_clicks' => $trackClicks,
            ]);

            return response()->json([
                'success' => true,
                'message' => "Email sent successfully to {$sentCount} recipients",
                'recipient_count' => $sentCount,
            ]);
        } catch (\Exception $e) {
            Log::error('Error sending email campaign: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to send email: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get email statistics
     */
    public function statistics(): JsonResponse
    {
        try {
            $stats = [
                'total_users' => User::count(),
                'email_enabled_users' => User::where('email_notifications', true)->count(),
                'admin_users' => User::where('role', 'admin')->count(),
                'vendor_users' => User::where('role', 'vendor')->count(),
                'customer_users' => Customer::count(),
                'active_users' => User::where('account_status', 'active')->count(),
                'inactive_users' => User::where('account_status', 'inactive')->count(),
                'suspended_users' => User::where('account_status', 'suspended')->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting email statistics: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to get statistics',
            ], 500);
        }
    }

    /**
     * Apply date range filter to query
     */
    private function applyDateRangeFilter($query, string $dateRange): void
    {
        switch ($dateRange) {
            case 'last_7_days':
                $query->where('created_at', '>=', now()->subDays(7));
                break;
            case 'last_30_days':
                $query->where('created_at', '>=', now()->subDays(30));
                break;
            case 'last_90_days':
                $query->where('created_at', '>=', now()->subDays(90));
                break;
            case 'last_year':
                $query->where('created_at', '>=', now()->subYear());
                break;
        }
    }

    /**
     * Schedule email for later sending
     */
    private function scheduleEmail($users, string $subject, string $content, array $scheduleData, bool $trackOpens, bool $trackClicks, bool $sendCopyToAdmin): JsonResponse
    {
        try {
            $scheduledTime = Carbon::parse($scheduleData['date'].' '.$scheduleData['time']);

            if ($scheduledTime->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Scheduled time must be in the future',
                ], 400);
            }

            // Store scheduled email data
            $scheduledEmailId = 'scheduled_'.time().'_'.auth()->id();
            $scheduledData = [
                'users' => $users->toArray(),
                'subject' => $subject,
                'content' => $content,
                'scheduled_at' => $scheduledTime->toISOString(),
                'track_opens' => $trackOpens,
                'track_clicks' => $trackClicks,
                'send_copy_to_admin' => $sendCopyToAdmin,
                'created_by' => auth()->id(),
                'created_at' => now()->toISOString(),
            ];

            Storage::put("mailing/scheduled/{$scheduledEmailId}.json", json_encode($scheduledData));

            return response()->json([
                'success' => true,
                'message' => "Email scheduled for {$scheduledTime->format('M j, Y g:i A')}",
                'scheduled_at' => $scheduledTime->toISOString(),
            ]);
        } catch (\Exception $e) {
            Log::error('Error scheduling email: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to schedule email',
            ], 500);
        }
    }
}
