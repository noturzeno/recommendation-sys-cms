<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestSlackChannel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'slack:test-channel {channel?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Slack channel access and send a test message';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $botToken = config('slack.bot_token');
        $channel = $this->argument('channel') ?? config('slack.default_channel', '#general');

        // Ensure channel starts with # if it doesn't already
        if (! str_starts_with($channel, '#')) {
            $channel = '#'.$channel;
        }

        $this->info("Testing channel: {$channel}");

        if (! $botToken) {
            $this->error('SLACK_BOT_TOKEN is not configured');

            return 1;
        }

        // First, let's try to get channel info
        $this->info('Getting channel information...');
        $channelInfoResponse = Http::withToken($botToken)
            ->get('https://slack.com/api/conversations.info', [
                'channel' => $channel,
            ]);

        if ($channelInfoResponse->successful()) {
            $channelData = $channelInfoResponse->json();
            if ($channelData['ok']) {
                $this->info('✅ Channel found: '.$channelData['channel']['name']);
                $this->info('Channel ID: '.$channelData['channel']['id']);
                $this->info('Is Member: '.($channelData['channel']['is_member'] ? 'Yes' : 'No'));

                if (! $channelData['channel']['is_member']) {
                    $this->warn('⚠️  Bot is not a member of this channel. You need to invite the bot.');
                    $this->info('To invite the bot, type in the channel: /invite @keystone_dev');
                }
            } else {
                $this->error('❌ Channel not found or not accessible: '.($channelData['error'] ?? 'Unknown error'));

                return 1;
            }
        } else {
            $this->error('❌ Failed to get channel info: '.$channelInfoResponse->status());
        }

        // Try to send a test message
        $this->info('Sending test message...');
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

                return 0;
            } else {
                $this->error('❌ Message failed: '.($messageData['error'] ?? 'Unknown error'));

                if ($messageData['error'] === 'not_in_channel') {
                    $this->warn('The bot needs to be invited to this channel.');
                    $this->info('To invite the bot, type in the channel: /invite @keystone_dev');
                }

                return 1;
            }
        } else {
            $this->error('❌ Message API request failed: '.$messageResponse->status());

            return 1;
        }
    }
}
