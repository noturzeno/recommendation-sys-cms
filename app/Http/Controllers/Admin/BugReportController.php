<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SlackService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BugReportController extends Controller
{
    /**
     * Store a new bug report
     */
    public function store(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'description' => 'required|string|max:5000',
                'severity' => 'required|in:low,medium,high,critical',
                'browser_info' => 'nullable|string|max:500',
                'screenshot' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240', // 10MB max
            ]);

            $data = [
                'description' => $request->description,
                'severity' => $request->severity,
                'browser_info' => $request->browser_info,
                'user_id' => auth()->id(),
                'user_email' => auth()->user()->email,
                'user_name' => auth()->user()->name,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => Carbon::now(),
            ];

            // Handle screenshot upload if provided
            if ($request->hasFile('screenshot')) {
                $screenshot = $request->file('screenshot');
                $filename = 'bug-reports/'.uniqid().'_'.time().'.'.$screenshot->getClientOriginalExtension();
                $path = $screenshot->storeAs('public', $filename);
                $data['screenshot_path'] = $filename;
            }

            // Store the bug report (you can create a model for this later)
            $this->storeBugReport($data);

            // Send notification email to admin
            $this->sendBugReportNotification($data);

            // Send notification to Slack with screenshot
            $this->sendSlackNotification($data, $request->file('screenshot'));

            // Log the bug report
            Log::info('Bug report submitted', [
                'user_id' => auth()->id(),
                'severity' => $request->severity,
                'description_length' => strlen($request->description),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Bug report submitted successfully!',
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Bug report submission failed', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to submit bug report. Please try again.',
            ], 500);
        }
    }

    /**
     * Store bug report data (temporary implementation)
     * You can create a BugReport model and use it here
     */
    private function storeBugReport($data)
    {
        // For now, we'll store it in a JSON file
        // In production, you should create a BugReport model and store in database
        $storagePath = storage_path('app/bug-reports.json');
        $reports = [];

        if (file_exists($storagePath)) {
            $reports = json_decode(file_get_contents($storagePath), true) ?? [];
        }

        $reports[] = $data;
        file_put_contents($storagePath, json_encode($reports, JSON_PRETTY_PRINT));
    }

    /**
     * Send notification email to admin
     */
    private function sendBugReportNotification($data)
    {
        try {
            $adminEmail = config('mail.admin_email', 'admin@keystone.com');

            Mail::raw($this->formatBugReportEmail($data), function ($message) use ($adminEmail, $data) {
                $message->to($adminEmail)
                    ->subject("Bug Report - {$data['severity']} - ".substr($data['description'], 0, 50).'...');

                if (isset($data['screenshot_path'])) {
                    $message->attach(storage_path('app/public/'.$data['screenshot_path']));
                }
            });
        } catch (\Exception $e) {
            Log::error('Failed to send bug report notification email', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Send Slack notification with screenshot
     */
    private function sendSlackNotification($data, $screenshot = null)
    {
        try {
            $slackService = new SlackService;

            // If we have a screenshot, send it to Slack
            if ($screenshot) {
                $success = $slackService->sendBugReportNotification($data, $screenshot);
            } else {
                $success = $slackService->sendBugReportNotification($data);
            }

            if ($success) {
                Log::info('Bug report notification sent to Slack successfully', [
                    'user_id' => auth()->id(),
                    'has_screenshot' => $screenshot ? true : false,
                ]);
            } else {
                Log::warning('Failed to send bug report notification to Slack', [
                    'user_id' => auth()->id(),
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Exception while sending Slack notification', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);
        }
    }

    /**
     * Format bug report email content
     */
    private function formatBugReportEmail($data)
    {
        return '
Bug Report Details:

Severity: '.strtoupper($data['severity'])."
User: {$data['user_name']} ({$data['user_email']})
Date: {$data['created_at']}
IP Address: {$data['ip_address']}
Browser Info: {$data['browser_info']}

Description:
{$data['description']}

User Agent: {$data['user_agent']}
        ";
    }
}
