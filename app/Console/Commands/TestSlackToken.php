<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestSlackToken extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'slack:test-token';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Slack bot token and permissions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Slack bot token...');

        $botToken = config('slack.bot_token');

        if (! $botToken) {
            $this->error('SLACK_BOT_TOKEN is not configured in your .env file');

            return 1;
        }

        $this->info('Token found: '.substr($botToken, 0, 10).'...');

        // Test auth.test endpoint
        $this->info('Testing authentication...');
        $authResponse = Http::withToken($botToken)
            ->get('https://slack.com/api/auth.test');

        if ($authResponse->successful()) {
            $authData = $authResponse->json();
            if ($authData['ok']) {
                $this->info('✅ Authentication successful!');
                $this->info('Bot User: '.$authData['user']);
                $this->info('Team: '.$authData['team']);
            } else {
                $this->error('❌ Authentication failed: '.($authData['error'] ?? 'Unknown error'));

                return 1;
            }
        } else {
            $this->error('❌ Auth API request failed: '.$authResponse->status());

            return 1;
        }

        // Test bot info
        $this->info('Testing bot info...');
        $botInfoResponse = Http::withToken($botToken)
            ->get('https://slack.com/api/bots.info', [
                'bot' => $authData['user_id'],
            ]);

        if ($botInfoResponse->successful()) {
            $botData = $botInfoResponse->json();
            if ($botData['ok']) {
                $this->info('✅ Bot info retrieved successfully!');
                $this->info('Bot Name: '.$botData['bot']['name']);
                $this->info('Bot ID: '.$botData['bot']['id']);
            } else {
                $this->error('❌ Bot info failed: '.($botData['error'] ?? 'Unknown error'));
            }
        }

        // Test simple message
        $this->info('Testing simple message...');
        $channel = config('slack.default_channel', '#general');
        if (! str_starts_with($channel, '#')) {
            $channel = '#'.$channel;
        }

        $messageResponse = Http::withToken($botToken)
            ->post('https://slack.com/api/chat.postMessage', [
                'channel' => $channel,
                'text' => '🧪 Test message from Laravel - '.now()->format('Y-m-d H:i:s'),
            ]);

        if ($messageResponse->successful()) {
            $messageData = $messageResponse->json();
            if ($messageData['ok']) {
                $this->info('✅ Test message sent successfully!');
                $this->info('Check your Slack channel: '.$channel);
            } else {
                $this->error('❌ Message failed: '.($messageData['error'] ?? 'Unknown error'));
                if (isset($messageData['needed'])) {
                    $needed = is_array($messageData['needed']) ? $messageData['needed'] : [$messageData['needed']];
                    $this->error('Missing scopes: '.implode(', ', $needed));
                }

                return 1;
            }
        } else {
            $this->error('❌ Message API request failed: '.$messageResponse->status());

            return 1;
        }

        $this->info('🎉 All tests passed! Your Slack integration should work.');

        return 0;
    }
}
