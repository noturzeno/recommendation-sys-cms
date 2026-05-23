<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #374151;
            margin: 0;
            padding: 0;
            background-color: #f9fafb;
        }
        
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .email-header h1 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .email-content {
            padding: 2rem;
        }
        
        .email-content h1,
        .email-content h2,
        .email-content h3 {
            color: #1f2937;
            margin-top: 0;
        }
        
        .email-content p {
            margin-bottom: 1rem;
        }
        
        .email-content ul,
        .email-content ol {
            margin-bottom: 1rem;
            padding-left: 1.5rem;
        }
        
        .email-content li {
            margin-bottom: 0.5rem;
        }
        
        .email-content a {
            color: #FDA203;
            text-decoration: none;
        }
        
        .email-content a:hover {
            text-decoration: underline;
        }
        
        .email-footer {
            background-color: #f9fafb;
            padding: 1.5rem 2rem;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .email-footer a {
            color: #6b7280;
            text-decoration: none;
        }
        
        .email-footer a:hover {
            text-decoration: underline;
        }
        
        .promotion-box {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 1px solid #bae6fd;
            border-radius: 8px;
            padding: 1.5rem;
            margin: 1.5rem 0;
        }
        
        .promotion-box h3 {
            color: #0369a1;
            margin-top: 0;
        }
        
        .code {
            background-color: #1f2937;
            color: #f9fafb;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
        }
        
        @media (max-width: 600px) {
            .email-container {
                margin: 0;
                border-radius: 0;
            }
            
            .email-header,
            .email-content,
            .email-footer {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        @if($template === 'newsletter')
            <div class="email-header">
                <h1>Newsletter</h1>
                <p>Stay updated with our latest news</p>
            </div>
            <div class="email-content">
                <h2>{{ $subject }}</h2>
                <p>Dear {{ $userName ?: 'Valued Customer' }},</p>
                {!! str_replace('[Name]', $userName ?: 'Valued Customer', $content) !!}
                <p>Thank you for being part of our community!</p>
                <p>Best regards,<br>The Team</p>
            </div>
            <div class="email-footer">
                <p>Thank you for subscribing to our newsletter!</p>
                <p>
                    <a href="#">Unsubscribe</a> | 
                    <a href="#">Update Preferences</a>
                </p>
            </div>
        @elseif($template === 'promotion')
            <div class="email-header" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <h1>🎉 Special Offer!</h1>
            </div>
            <div class="email-content">
                <h2>{{ $subject }}</h2>
                <p>Dear {{ $userName ?: 'Valued Customer' }},</p>
                {!! str_replace('[Name]', $userName ?: 'Valued Customer', $content) !!}
                <p>Hurry, this offer expires soon!</p>
                <p>Best regards,<br>The Team</p>
            </div>
            <div class="email-footer">
                <p>Don't miss out on our amazing deals!</p>
                <p>
                    <a href="#">Shop Now</a> | 
                    <a href="#">Unsubscribe</a>
                </p>
            </div>
        @else
            <div class="email-header">
                <h1>{{ $subject }}</h1>
            </div>
            <div class="email-content">
                @if($userName)
                    <p>Dear {{ $userName }},</p>
                @endif
                {!! str_replace('[Name]', $userName ?: 'Valued Customer', $content) !!}
                <p>Best regards,<br>The Team</p>
            </div>
            <div class="email-footer">
                <p>This email was sent from our platform.</p>
                <p>
                    <a href="#">Unsubscribe</a> | 
                    <a href="#">Contact Support</a>
                </p>
            </div>
        @endif
    </div>
</body>
</html>
