# Slack Integration Complete Guide

A comprehensive guide for setting up and maintaining Slack integration for the bug report system, including quick setup, detailed configuration, troubleshooting, and advanced features.

## Table of Contents

1. [Quick Setup](#-quick-setup)
2. [Detailed Configuration](#-detailed-configuration)
3. [Environment Variables](#-environment-variables)
4. [Testing & Debugging](#-testing--debugging)
5. [Troubleshooting](#-troubleshooting)
6. [Advanced Configuration](#-advanced-configuration)
7. [Security & Maintenance](#-security--maintenance)
8. [Quick Reference](#-quick-reference)

---

## 🚀 Quick Setup

### For Experienced Users (One-Minute Setup)

1. Create Slack app at [api.slack.com/apps](https://api.slack.com/apps)
2. Add scopes: `chat:write`, `files:write`, `channels:read`
3. Install to workspace, copy bot token
4. Add to `.env`: `SLACK_BOT_TOKEN=xoxb-your-token`
5. Run: `php artisan slack:test`

Done! 🎉

### Quick Setup Checklist

#### 1. Create Slack App
- [ ] Go to [api.slack.com/apps](https://api.slack.com/apps)
- [ ] Click "Create New App" → "From scratch"
- [ ] Name: "Bug Report Bot" (or similar)
- [ ] Select your workspace

#### 2. Configure Bot Permissions
- [ ] Go to "OAuth & Permissions"
- [ ] Add Bot Token Scopes:
  - [ ] `chat:write` (required)
  - [ ] `files:write` (required)
  - [ ] `channels:read` (required)
  - [ ] `groups:read` (optional, for private channels)

#### 3. Install & Get Token
- [ ] Click "Install to Workspace"
- [ ] Click "Allow"
- [ ] Copy "Bot User OAuth Token" (starts with `xoxb-`)

#### 4. Configure Environment
```env
SLACK_BOT_TOKEN=xoxb-your-token-here
SLACK_ENABLED=true
SLACK_BUG_REPORTS_CHANNEL=#bug-reports
SLACK_BUG_REPORTS_ENABLED=true
```

#### 5. Invite Bot to Channel
- [ ] Create channel: `#bug-reports`
- [ ] Type: `/invite @YourBotName`
- [ ] Verify bot appears in member list

#### 6. Test Integration
```bash
# Test basic message
php artisan slack:test

# Test with image
php artisan slack:test --with-image

# Test specific channel
php artisan slack:test --channel=#your-channel

# Test specific severity
php artisan slack:test --severity=critical
```

---

## 📋 Detailed Configuration

### Overview

The bug report system integrates with Slack to send notifications with screenshots when users submit bug reports. The integration includes:

- **Automatic bug report notifications** with severity indicators
- **Screenshot attachments** using multiple upload methods
- **Rich message formatting** with user details and browser information
- **Fallback mechanisms** for reliable delivery

### Prerequisites

Before starting, ensure you have:

- Admin access to a Slack workspace
- Access to the Laravel application's environment configuration
- Basic understanding of Slack apps and bots

### Step 1: Create a Slack App

#### 1.1 Navigate to Slack API

1. Go to [https://api.slack.com/apps](https://api.slack.com/apps)
2. Click **"Create New App"**
3. Select **"From scratch"**

#### 1.2 App Configuration

1. **App Name**: Enter a descriptive name (e.g., "Bug Report Bot", "Keystone Notifications")
2. **Workspace**: Select the Slack workspace where you want to install the bot
3. Click **"Create App"**

#### 1.3 App Settings

After creation, you'll be redirected to the app's settings page. Note the following information:

- **App ID**: Found in the "Basic Information" section
- **Client ID**: Found in the "Basic Information" section
- **Client Secret**: Found in the "Basic Information" section (keep this secure)

### Step 2: Configure Bot Permissions

#### 2.1 Navigate to OAuth & Permissions

1. In your app's settings, click **"OAuth & Permissions"** in the left sidebar
2. Scroll down to the **"Scopes"** section

#### 2.2 Add Bot Token Scopes

Add the following **Bot Token Scopes** (click "Add an OAuth Scope" for each):

##### Required Scopes:
- `chat:write` - Send messages to channels
- `files:write` - Upload files and images
- `channels:read` - Read public channel information
- `groups:read` - Read private channel information (if using private channels)

##### Optional Scopes (for enhanced functionality):
- `files:read` - Read file information
- `users:read` - Read user information
- `team:read` - Read workspace information

#### 2.3 Scope Descriptions

| Scope | Purpose | Required |
|-------|---------|----------|
| `chat:write` | Send bug report messages to Slack channels | ✅ Yes |
| `files:write` | Upload screenshot images to Slack | ✅ Yes |
| `channels:read` | Resolve channel names to IDs | ✅ Yes |
| `groups:read` | Access private channels | Optional |
| `files:read` | Get file metadata and links | Optional |
| `users:read` | Get user information for mentions | Optional |

### Step 3: Install App to Workspace

#### 3.1 Install the App

1. In the **"OAuth & Permissions"** page, scroll to the top
2. Click **"Install to Workspace"**
3. Review the permissions and click **"Allow"**

#### 3.2 Verify Installation

After installation, you should see:
- **Bot User OAuth Token** (starts with `xoxb-`)
- **User OAuth Token** (starts with `xoxp-`) - not needed for this integration

### Step 4: Retrieve Bot Token

#### 4.1 Copy the Bot Token

1. In the **"OAuth & Permissions"** page, find the **"Bot User OAuth Token"**
2. Click **"Copy"** to copy the token
3. The token should start with `xoxb-` (paste the value from Slack; never use a real token in docs or git)

#### 4.2 Token Security

⚠️ **Important Security Notes:**
- Never commit the bot token to version control
- Store the token securely in environment variables
- The token provides access to your Slack workspace
- If compromised, regenerate the token immediately

### Step 5: Invite Bot to Channel

#### 5.1 Create or Select a Channel

1. In Slack, create a new channel for bug reports (e.g., `#bug-reports`)
2. Or use an existing channel like `#general`

#### 5.2 Invite the Bot

1. In the channel, type: `/invite @YourBotName`
2. Or click the channel name → **"Settings"** → **"Integrations"** → **"Add apps"**
3. Search for your bot and add it

#### 5.3 Verify Bot Access

The bot should now appear in the channel member list. You can test by sending a message:

```
@YourBotName hello
```

---

## 🔧 Environment Variables

### Essential Configuration

Add the following variables to your `.env` file:

```env
# Slack Configuration
SLACK_BOT_TOKEN=xoxb-your-bot-token-here
SLACK_ENABLED=true

# Channel Configuration
SLACK_DEFAULT_CHANNEL=#general
SLACK_BUG_REPORTS_CHANNEL=#bug-reports

# Bug Report Settings
SLACK_BUG_REPORTS_ENABLED=true

# Optional: Image Upload Settings
SLACK_IMGUR_CLIENT_ID=your-imgur-client-id
SLACK_MAX_IMAGE_SIZE_DIRECT=1024
SLACK_PREFER_DIRECT_EMBED=true
SLACK_FALLBACK_FILE_UPLOAD=true
```

### Environment Variable Descriptions

| Variable | Required | Description | Example |
|----------|----------|-------------|---------|
| `SLACK_BOT_TOKEN` | ✅ | Bot token (starts with xoxb-) | `xoxb-your-bot-token-here` |
| `SLACK_ENABLED` | No | Enable Slack globally | `true` |
| `SLACK_DEFAULT_CHANNEL` | No | Default channel for notifications | `#general` |
| `SLACK_BUG_REPORTS_CHANNEL` | No | Bug report channel | `#bug-reports` |
| `SLACK_BUG_REPORTS_ENABLED` | No | Enable bug reports | `true` |
| `SLACK_IMGUR_CLIENT_ID` | No | Imgur client ID for image hosting | `your-imgur-id` |

### Clear Configuration Cache

After updating environment variables, clear the configuration cache:

```bash
php artisan config:clear
php artisan config:cache
```

---

## 🧪 Testing & Debugging

### Essential Commands

| Command | Purpose |
|---------|---------|
| `php artisan slack:test` | Test basic Slack integration |
| `php artisan slack:test --with-image` | Test with image upload |
| `php artisan config:clear` | Clear config cache after .env changes |
| `tail -f storage/logs/laravel.log` | Monitor logs for errors |

### Test Bug Report Submission

1. Navigate to the admin panel
2. Go to the bug report section
3. Submit a test bug report with a screenshot
4. Check the configured Slack channel for the notification

### Expected Slack Message Format

A successful bug report should appear in Slack like this:

```
🟡 Bug Report

Severity: MEDIUM
User: John Doe (john@example.com)
Date: 2024-01-15 14:30:00
IP: 192.168.1.100
Browser: Chrome 120.0, Windows 11, 1920x1080

Description:
The login button is not working on mobile devices. When users tap the login button, nothing happens.

📎 Screenshot: [Image attachment or link]
```

### Debug Commands

#### Test Slack Connection

Create a test command to verify the connection:

```bash
php artisan make:command TestSlackConnection
```

```php
<?php

namespace App\Console\Commands;

use App\Services\SlackService;
use Illuminate\Console\Command;

class TestSlackConnection extends Command
{
    protected $signature = 'slack:test';
    protected $description = 'Test Slack integration';

    public function handle()
    {
        $slackService = new SlackService();
        
        $testData = [
            'severity' => 'low',
            'user_name' => 'Test User',
            'user_email' => 'test@example.com',
            'created_at' => now()->format('Y-m-d H:i:s'),
            'ip_address' => '127.0.0.1',
            'browser_info' => 'Test Browser',
            'description' => 'This is a test bug report to verify Slack integration.'
        ];
        
        $success = $slackService->sendBugReportNotification($testData);
        
        if ($success) {
            $this->info('✅ Slack integration test successful!');
        } else {
            $this->error('❌ Slack integration test failed. Check logs for details.');
        }
    }
}
```

Run the test:

```bash
php artisan slack:test
```

### Debugging Steps

1. **Check Configuration**
   ```bash
   php artisan slack:test
   ```

2. **Monitor Logs**
   ```bash
   tail -f storage/logs/laravel.log
   ```

3. **Verify Bot Permissions**
   - Check Slack app settings
   - Ensure bot is in target channel
   - Verify required scopes are added

4. **Test Manually**
   - Submit bug report through admin panel
   - Check Slack channel for message
   - Verify image attachment (if provided)

---

## 🐛 Troubleshooting

### Common Issues & Quick Fixes

#### 1. "Invalid token" Error

**Symptoms:**
- Error: `invalid_auth` or `not_authed`
- Bot token not working

**Solutions:**
- Verify the token starts with `xoxb-`
- Check for extra spaces or characters in the token
- Ensure the token is correctly set in `.env`
- Regenerate the token if necessary

```bash
# Check token format
echo $SLACK_BOT_TOKEN | head -c 10
# Should show: xoxb- (first 10 chars of your token)
```

#### 2. "Channel not found" Error

**Symptoms:**
- Error: `channel_not_found`
- Messages not appearing in channel

**Solutions:**
- Ensure the bot is invited to the channel
- Check channel name format (use `#channel-name` or just `channel-name`)
- Verify the channel exists and is accessible
- For private channels, ensure the bot has `groups:read` scope

```bash
# Invite bot to channel
/invite @YourBotName
```

#### 3. "Missing scope" Error

**Symptoms:**
- Error: `missing_scope`
- Specific functionality not working

**Solutions:**
- Add the required scope in Slack app settings
- Reinstall the app to workspace after adding scopes
- Check the scope requirements in this guide

#### 4. Images Not Uploading

**Symptoms:**
- Bug reports sent without screenshots
- File upload errors

**Solutions:**
- Check file size limits (Slack has 1GB limit per file)
- Verify `files:write` scope is added
- Check Laravel logs for specific error messages
- Ensure image file is valid (JPEG, PNG, GIF)

#### 5. Bot Not Responding

**Symptoms:**
- No messages appearing in Slack
- Integration appears inactive

**Solutions:**
- Check if `SLACK_ENABLED=true` in `.env`
- Verify `SLACK_BUG_REPORTS_ENABLED=true`
- Check Laravel logs for errors
- Test with a simple message first

### Check Logs

Monitor the Laravel logs for any errors:

```bash
tail -f storage/logs/laravel.log
```

Look for messages like:
- `Bug report notification sent to Slack successfully`
- `Slack message API request failed`
- `Exception during Slack message send`

---

## ⚙️ Advanced Configuration

### Image Upload Methods

The system supports multiple image upload methods:

1. **Direct Embed** (preferred): Embeds images directly in Slack messages
2. **File Upload**: Uploads files to Slack's file system
3. **Public Hosting**: Uses external services like Imgur
4. **Local Storage**: Stores images locally and provides public URLs

### Custom Message Formatting

You can customize the bug report message format by modifying the `formatBugReportMessage` method in `SlackService.php`:

```php
private function formatBugReportMessage($bugData)
{
    $severityEmoji = [
        'low' => '🟢',
        'medium' => '🟡',
        'high' => '🟠',
        'critical' => '🔴'
    ];

    $emoji = $severityEmoji[$bugData['severity']] ?? '🟡';
    
    return "{$emoji} *Bug Report* \n\n" .
           "*Severity:* " . strtoupper($bugData['severity']) . "\n" .
           "*User:* {$bugData['user_name']} ({$bugData['user_email']})\n" .
           "*Date:* {$bugData['created_at']}\n" .
           "*IP:* {$bugData['ip_address']}\n" .
           "*Browser:* {$bugData['browser_info']}\n\n" .
           "*Description:*\n{$bugData['description']}";
}
```

### Multiple Channel Support

To send bug reports to different channels based on severity:

```php
private function getChannelForSeverity($severity)
{
    $channels = [
        'critical' => '#critical-bugs',
        'high' => '#high-priority-bugs',
        'medium' => '#medium-bugs',
        'low' => '#low-priority-bugs'
    ];
    
    return $channels[$severity] ?? config('slack.bug_reports.channel');
}
```

### Rate Limiting

Slack has rate limits for API calls. The system includes built-in retry logic, but you can configure additional rate limiting:

```php
// In SlackService constructor
$this->rateLimiter = new RateLimiter(60, 60); // 60 requests per minute
```

---

## 🔒 Security & Maintenance

### Security Best Practices

1. **Token Security:**
   - Never commit tokens to version control
   - Use environment variables for all sensitive data
   - Rotate tokens regularly
   - Use different tokens for different environments

2. **Channel Access:**
   - Use private channels for sensitive bug reports
   - Limit bot access to necessary channels only
   - Regularly audit channel permissions

3. **Data Privacy:**
   - Be mindful of what information is sent to Slack
   - Consider data retention policies
   - Implement user consent for bug reporting

### Regular Maintenance Tasks

1. **Monitor Logs:**
   - Check for failed Slack notifications
   - Monitor API rate limit usage
   - Review error patterns

2. **Token Management:**
   - Rotate tokens quarterly
   - Update environment variables
   - Test integration after changes

3. **Channel Management:**
   - Archive old bug report channels
   - Update channel configurations
   - Clean up unused integrations

### Getting Help

If you encounter issues not covered in this guide:

1. Check the Laravel logs: `storage/logs/laravel.log`
2. Review Slack API documentation: [https://api.slack.com/](https://api.slack.com/)
3. Test with the provided debug commands
4. Verify all configuration steps were completed

---

## 📞 Quick Reference

### Essential Environment Variables
```env
SLACK_BOT_TOKEN=xoxb-your-token-here
SLACK_ENABLED=true
SLACK_BUG_REPORTS_CHANNEL=#bug-reports
SLACK_BUG_REPORTS_ENABLED=true
```

### Required Bot Scopes
- `chat:write`
- `files:write`
- `channels:read`

### Essential Commands
```bash
# Test integration
php artisan slack:test

# Test with image
php artisan slack:test --with-image

# Clear config cache
php artisan config:clear

# Monitor logs
tail -f storage/logs/laravel.log
```

### Support Resources

- **Slack API Docs**: [https://api.slack.com/](https://api.slack.com/)
- **Laravel Logs**: `storage/logs/laravel.log`
- **Test Command**: `php artisan slack:test --help`

---

This comprehensive guide provides everything needed to set up, configure, troubleshoot, and maintain Slack integration for the bug report system. For additional support, refer to the Laravel and Slack API documentation.
