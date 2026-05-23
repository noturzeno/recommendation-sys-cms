<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ListSlackChannels extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'slack:list-channels';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List available Slack channels';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $botToken = config('slack.bot_token');

        if (! $botToken) {
            $this->error('SLACK_BOT_TOKEN is not configured');

            return 1;
        }

        $this->info('Fetching available channels...');

        // Get public channels
        $channelsResponse = Http::withToken($botToken)
            ->get('https://slack.com/api/conversations.list', [
                'types' => 'public_channel,private_channel',
                'limit' => 100,
            ]);

        if ($channelsResponse->successful()) {
            $channelsData = $channelsResponse->json();
            if ($channelsData['ok']) {
                $channels = $channelsData['channels'];

                if (empty($channels)) {
                    $this->warn('No channels found. The bot might not have access to any channels.');

                    return 1;
                }

                $this->info('Available channels:');
                $this->table(
                    ['Name', 'ID', 'Type', 'Is Member', 'Is Private'],
                    array_map(function ($channel) {
                        return [
                            '#'.$channel['name'],
                            $channel['id'],
                            $channel['is_private'] ? 'Private' : 'Public',
                            $channel['is_member'] ? 'Yes' : 'No',
                            $channel['is_private'] ? 'Yes' : 'No',
                        ];
                    }, $channels)
                );

                // Show channels where bot is a member
                $memberChannels = array_filter($channels, function ($channel) {
                    return $channel['is_member'];
                });

                if (! empty($memberChannels)) {
                    $this->info('Channels where bot is a member:');
                    foreach ($memberChannels as $channel) {
                        $this->line("  - #{$channel['name']} ({$channel['id']})");
                    }
                } else {
                    $this->warn('⚠️  The bot is not a member of any channels!');
                    $this->info('You need to invite the bot to a channel first.');
                }

            } else {
                $this->error('Failed to get channels: '.($channelsData['error'] ?? 'Unknown error'));

                return 1;
            }
        } else {
            $this->error('Failed to fetch channels: '.$channelsResponse->status());

            return 1;
        }

        return 0;
    }
}
