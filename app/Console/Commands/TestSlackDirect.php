<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestSlackDirect extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'slack:test-direct {channel}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test sending a message to a specific Slack channel';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $botToken = config('slack.bot_token');
        $channel = $this->argument('channel');

        // Ensure channel starts with # if it doesn't already
        if (! str_starts_with($channel, '#')) {
            $channel = '#'.$channel;
        }

        $this->info("Testing direct message to: {$channel}");

        if (! $botToken) {
            $this->error('SLACK_BOT_TOKEN is not configured');

            return 1;
        }

        // Try to send a test message directly
        $this->info('Sending test message...');
        $messageResponse = Http::withToken($botToken)
            ->post('https://slack.com/api/chat.postMessage', [
                'channel' => $channel,
                'text' => '🧪 Test message from Laravel - '.now()->format('Y-m-d H:i:s')."\n\nThis is a test to verify the bot can send messages to this channel.",
            ]);

        if ($messageResponse->successful()) {
            $messageData = $messageResponse->json();
            if ($messageData['ok']) {
                $this->info('✅ Test message sent successfully!');
                $this->info('Check your Slack channel: '.$channel);
                $this->info('Message timestamp: '.$messageData['ts']);

                return 0;
            } else {
                $this->error('❌ Message failed: '.($messageData['error'] ?? 'Unknown error'));

                switch ($messageData['error']) {
                    case 'not_in_channel':
                        $this->warn('The bot needs to be invited to this channel.');
                        $this->info('To invite the bot, type in the channel: /invite @keystone_dev');
                        break;
                    case 'channel_not_found':
                        $this->warn('Channel not found. Make sure the channel exists and the bot has access.');
                        break;
                    case 'missing_scope':
                        $this->warn('Bot is missing required scopes.');
                        break;
                    default:
                        $this->warn('Unknown error: '.$messageData['error']);
                }

                return 1;
            }
        } else {
            $this->error('❌ Message API request failed: '.$messageResponse->status());
            $this->error('Response body: '.$messageResponse->body());

            return 1;
        }
    }
}
