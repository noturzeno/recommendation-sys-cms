<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Slack Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Slack integration including bot token and default
    | channel settings.
    |
    */

    'bot_token' => env('SLACK_BOT_TOKEN'),

    'default_channel' => env('SLACK_DEFAULT_CHANNEL', '#general'),

    'enabled' => env('SLACK_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Bug Report Settings
    |--------------------------------------------------------------------------
    |
    | Specific settings for bug report notifications to Slack.
    |
    */

    'bug_reports' => [
        'channel' => env('SLACK_BUG_REPORTS_CHANNEL', env('SLACK_DEFAULT_CHANNEL', '#general')),
        'enabled' => env('SLACK_BUG_REPORTS_ENABLED', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Image Upload Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for image upload methods and hosting services.
    |
    */

    'imgur_client_id' => env('SLACK_IMGUR_CLIENT_ID'),

    'image_upload' => [
        'max_size_direct_embed' => env('SLACK_MAX_IMAGE_SIZE_DIRECT', 1024), // KB
        'prefer_direct_embed' => env('SLACK_PREFER_DIRECT_EMBED', true),
        'fallback_to_file_upload' => env('SLACK_FALLBACK_FILE_UPLOAD', true),
    ],
];
