<?php

namespace App\Console\Commands;

use App\Services\SlackService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TestSlackIntegration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'slack:test 
                            {--with-image : Test with a sample image}
                            {--channel= : Override the default channel}
                            {--severity=medium : Set the severity level (low, medium, high, critical)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Slack integration for bug report notifications';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('🧪 Testing Slack Integration...');
        $this->newLine();

        // Check configuration
        if (! $this->checkConfiguration()) {
            return Command::FAILURE;
        }

        // Test basic message sending
        if (! $this->testBasicMessage()) {
            return Command::FAILURE;
        }

        // Test with image if requested
        if ($this->option('with-image')) {
            if (! $this->testWithImage()) {
                return Command::FAILURE;
            }
        }

        $this->newLine();
        $this->info('✅ All Slack integration tests passed!');
        $this->info('Check your Slack channel for the test messages.');

        return Command::SUCCESS;
    }

    /**
     * Check if Slack configuration is properly set up
     */
    private function checkConfiguration(): bool
    {
        $this->info('📋 Checking configuration...');

        $checks = [
            'SLACK_BOT_TOKEN' => config('slack.bot_token'),
            'SLACK_ENABLED' => config('slack.enabled'),
            'SLACK_BUG_REPORTS_ENABLED' => config('slack.bug_reports.enabled'),
            'SLACK_DEFAULT_CHANNEL' => config('slack.default_channel'),
            'SLACK_BUG_REPORTS_CHANNEL' => config('slack.bug_reports.channel'),
        ];

        $allPassed = true;

        foreach ($checks as $key => $value) {
            if (empty($value) && $value !== false) {
                $this->error("❌ {$key} is not configured");
                $allPassed = false;
            } else {
                $displayValue = $key === 'SLACK_BOT_TOKEN' ?
                    (substr($value, 0, 10).'...') :
                    ($value === true ? 'true' : ($value === false ? 'false' : $value));
                $this->line("✅ {$key}: {$displayValue}");
            }
        }

        if (! $allPassed) {
            $this->newLine();
            $this->error('❌ Configuration check failed. Please check your .env file and config/slack.php');
            $this->info('Run: php artisan config:clear && php artisan config:cache');
        }

        return $allPassed;
    }

    /**
     * Test basic message sending without image
     */
    private function testBasicMessage(): bool
    {
        $this->newLine();
        $this->info('📤 Testing basic message sending...');

        try {
            $slackService = new SlackService;

            $severity = $this->option('severity');
            $channel = $this->option('channel');

            $testData = [
                'severity' => $severity,
                'user_name' => 'Test User (Slack Integration Test)',
                'user_email' => 'test@example.com',
                'created_at' => now()->format('Y-m-d H:i:s'),
                'ip_address' => '127.0.0.1',
                'browser_info' => 'Test Browser - Slack Integration Test',
                'description' => "This is a test bug report to verify Slack integration is working correctly.\n\n".
                               "Test Details:\n".
                               "• Command: php artisan slack:test\n".
                               '• Timestamp: '.now()->toISOString()."\n".
                               '• Severity: '.strtoupper($severity)."\n".
                               '• Channel: '.($channel ?: 'default')."\n\n".
                               'If you see this message, the Slack integration is working properly! 🎉',
            ];

            $success = $slackService->sendBugReportNotification($testData, null, $channel);

            if ($success) {
                $this->info('✅ Basic message test successful!');

                return true;
            } else {
                $this->error('❌ Basic message test failed');
                $this->info('Check the logs for more details: tail -f storage/logs/laravel.log');

                return false;
            }

        } catch (\Exception $e) {
            $this->error('❌ Exception during basic message test: '.$e->getMessage());
            Log::error('Slack test command failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    /**
     * Test message sending with image
     */
    private function testWithImage(): bool
    {
        $this->newLine();
        $this->info('🖼️  Testing message with image...');

        try {
            // Create a test image
            $testImagePath = $this->createTestImage();

            if (! $testImagePath) {
                $this->error('❌ Failed to create test image');

                return false;
            }

            $slackService = new SlackService;

            $severity = $this->option('severity');
            $channel = $this->option('channel');

            $testData = [
                'severity' => $severity,
                'user_name' => 'Test User (Image Test)',
                'user_email' => 'test@example.com',
                'created_at' => now()->format('Y-m-d H:i:s'),
                'ip_address' => '127.0.0.1',
                'browser_info' => 'Test Browser - Image Upload Test',
                'description' => "This is a test bug report with image attachment to verify Slack image upload functionality.\n\n".
                               "Test Details:\n".
                               "• Command: php artisan slack:test --with-image\n".
                               '• Timestamp: '.now()->toISOString()."\n".
                               '• Severity: '.strtoupper($severity)."\n".
                               "• Image: Test screenshot (generated)\n\n".
                               'If you see this message with an image, the Slack image upload is working! 🎉',
            ];

            $success = $slackService->sendBugReportNotification($testData, $testImagePath, $channel);

            // Clean up test image
            if (file_exists($testImagePath)) {
                unlink($testImagePath);
            }

            if ($success) {
                $this->info('✅ Image upload test successful!');

                return true;
            } else {
                $this->error('❌ Image upload test failed');
                $this->info('Check the logs for more details: tail -f storage/logs/laravel.log');

                return false;
            }

        } catch (\Exception $e) {
            $this->error('❌ Exception during image test: '.$e->getMessage());
            Log::error('Slack image test command failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    /**
     * Create a simple test image
     */
    private function createTestImage(): ?string
    {
        try {
            // Create a simple test image using GD
            if (! extension_loaded('gd')) {
                $this->warn('⚠️  GD extension not loaded. Cannot create test image.');

                return null;
            }

            $width = 400;
            $height = 300;
            $image = imagecreate($width, $height);

            // Set colors
            $white = imagecolorallocate($image, 255, 255, 255);
            $black = imagecolorallocate($image, 0, 0, 0);
            $blue = imagecolorallocate($image, 0, 100, 200);

            // Fill background
            imagefill($image, 0, 0, $white);

            // Add border
            imagerectangle($image, 0, 0, $width - 1, $height - 1, $black);

            // Add text
            $text = "SLACK INTEGRATION TEST\n".
                   'Generated: '.now()->format('Y-m-d H:i:s')."\n".
                   'This is a test image for bug report';

            $lines = explode("\n", $text);
            $y = 50;
            foreach ($lines as $line) {
                imagestring($image, 5, 20, $y, $line, $blue);
                $y += 30;
            }

            // Save image
            $filename = 'slack-test-'.uniqid().'.png';
            $filepath = sys_get_temp_dir().'/'.$filename;

            if (imagepng($image, $filepath)) {
                imagedestroy($image);

                return $filepath;
            } else {
                imagedestroy($image);

                return null;
            }

        } catch (\Exception $e) {
            $this->error('Failed to create test image: '.$e->getMessage());

            return null;
        }
    }
}
