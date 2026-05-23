<?php

namespace App\Console\Commands;

use App\Services\SlackService;
use Illuminate\Console\Command;

class TestSlackPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'slack:test-permissions {--with-image : Test with a sample image}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Slack bot permissions and file upload capabilities';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Testing Slack Bot Permissions...');

        $slackService = new SlackService;

        // Test basic message sending
        $this->info('📤 Testing basic message sending...');
        $message = "🧪 *Permission Test*\n\nTesting Slack bot permissions and file upload capabilities.\n\nTime: ".now()->format('Y-m-d H:i:s');

        try {
            $success = $slackService->sendBugReportNotification([
                'description' => 'Permission test message',
                'severity' => 'low',
                'user_name' => 'Test User',
                'user_email' => 'test@example.com',
                'created_at' => now()->format('Y-m-d H:i:s'),
                'ip_address' => '127.0.0.1',
                'browser_info' => 'Test Browser',
            ]);

            if ($success) {
                $this->info('✅ Basic message sent successfully!');
            } else {
                $this->error('❌ Failed to send basic message');

                return 1;
            }
        } catch (\Exception $e) {
            $this->error('❌ Exception during basic message test: '.$e->getMessage());

            return 1;
        }

        // Test with image if requested
        if ($this->option('with-image')) {
            $this->info('📷 Testing local image storage...');

            // Create a simple test image
            $testImagePath = $this->createTestImage();

            if ($testImagePath) {
                try {
                    $success = $slackService->sendMessageWithImage(
                        "🧪 *Local Image Storage Test*\n\nTesting new local image storage approach with a sample image.\n\nTime: ".now()->format('Y-m-d H:i:s'),
                        $testImagePath,
                        null,
                        'Local Storage Test Image'
                    );

                    if ($success) {
                        $this->info('✅ Local image storage test completed!');
                        $this->info('📋 Check your Slack channel and logs for detailed results.');
                        $this->info('🔍 The image should now appear directly in the message!');
                        $this->info('💾 Image is stored in Laravel public storage and accessible via public URL.');
                    } else {
                        $this->error('❌ Local image storage test failed');
                    }

                    // Clean up test image
                    unlink($testImagePath);

                } catch (\Exception $e) {
                    $this->error('❌ Exception during local image storage test: '.$e->getMessage());
                    // Clean up test image
                    if (file_exists($testImagePath)) {
                        unlink($testImagePath);
                    }
                }
            } else {
                $this->error('❌ Failed to create test image');
            }
        }

        $this->info('📋 Check the Laravel logs for detailed permission information:');
        $this->info('   tail -f storage/logs/laravel.log');

        $this->info('🔧 If you see "not_allowed_token_type" errors, update your bot permissions:');
        $this->info('   1. Go to api.slack.com/apps');
        $this->info('   2. Select your app → OAuth & Permissions');
        $this->info('   3. Add scopes: files:write, files:read, channels:read');
        $this->info('   4. Reinstall to workspace');
        $this->info('   5. Update SLACK_BOT_TOKEN in .env');

        return 0;
    }

    /**
     * Create a simple test image
     */
    private function createTestImage()
    {
        try {
            // Create a simple 100x100 red square
            $image = imagecreate(100, 100);
            $red = imagecolorallocate($image, 255, 0, 0);
            imagefill($image, 0, 0, $red);

            // Add some text
            $white = imagecolorallocate($image, 255, 255, 255);
            imagestring($image, 2, 10, 40, 'TEST', $white);

            $path = storage_path('app/test-image.png');
            imagepng($image, $path);
            imagedestroy($image);

            return $path;
        } catch (\Exception $e) {
            $this->error('Failed to create test image: '.$e->getMessage());

            return null;
        }
    }
}
