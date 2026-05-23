<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SlackService
{
    private $botToken;

    private $defaultChannel;

    public function __construct()
    {
        $this->botToken = config('slack.bot_token');
        $this->defaultChannel = config('slack.bug_reports.channel', config('slack.default_channel', '#general'));

        // Ensure channel starts with # if it doesn't already
        if (! empty($this->defaultChannel) && ! str_starts_with($this->defaultChannel, '#')) {
            $this->defaultChannel = '#'.$this->defaultChannel;
        }
    }

    /**
     * Send a message with an image attachment to Slack
     *
     * @param  string  $message
     * @param  string|UploadedFile  $imageFile  Path to image file or UploadedFile instance
     * @param  string|null  $channel
     * @param  string|null  $title
     * @return bool
     */
    public function sendMessageWithImage($message, $imageFile, $channel = null, $title = null)
    {
        if (! $this->botToken) {
            Log::error('Slack bot token not configured');

            return false;
        }

        $channel = $channel ?? $this->defaultChannel;

        Log::info('Attempting to send Slack message with image', [
            'channel' => $channel,
            'has_image' => $imageFile ? true : false,
            'token_prefix' => substr($this->botToken, 0, 10).'...',
        ]);

        try {
            // Store image locally and send public URL to Slack (simplest approach)
            $localStorageResult = $this->sendMessageWithLocalImage($message, $imageFile, $channel, $title);

            if ($localStorageResult) {
                Log::info('Local image storage approach successful');

                return true;
            }

            Log::warning('Local image storage failed, falling back to Slack file upload');

            // Fallback to Slack file upload approach
            $fileUploadResponse = $this->uploadFile($imageFile, $channel, $title);

            if (! $fileUploadResponse) {
                Log::error('File upload to Slack failed');

                return false;
            }

            // Then send a message with the uploaded file information
            $fileInfo = $fileUploadResponse['files'][0] ?? $fileUploadResponse['file'] ?? [];
            $messageWithFile = $message."\n\n📎 *Screenshot uploaded:*\n".
                '• File: '.($fileInfo['name'] ?? 'screenshot.png')."\n".
                '• Size: '.$this->formatFileSize($fileInfo['size'] ?? 0)."\n".
                '• Link: '.($fileInfo['permalink'] ?? 'Not available')."\n".
                '• Public Link: '.($fileInfo['permalink_public'] ?? 'Not available (requires bot permissions)')."\n".
                '• File ID: '.($fileInfo['id'] ?? 'Unknown')."\n".
                '• Access: '.($fileInfo['file_access'] ?? 'Private - visible to workspace members');

            $messageResponse = $this->sendMessage($messageWithFile, $channel);

            return $messageResponse;

        } catch (\Exception $e) {
            Log::error('Failed to send Slack message with image', [
                'error' => $e->getMessage(),
                'channel' => $channel,
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    /**
     * Send message with image stored locally and public URL sent to Slack
     *
     * @param  string  $message
     * @param  string|UploadedFile  $imageFile
     * @param  string  $channel
     * @param  string|null  $title
     * @return bool
     */
    private function sendMessageWithLocalImage($message, $imageFile, $channel, $title = null)
    {
        try {
            // Handle different file types
            if ($imageFile instanceof UploadedFile) {
                $filePath = $imageFile->getPathname();
                $fileName = $imageFile->getClientOriginalName();
            } else {
                $filePath = $imageFile;
                $fileName = basename($filePath);
            }

            if (! file_exists($filePath)) {
                Log::error('Image file not found for local storage', ['path' => $filePath]);

                return false;
            }

            $fileSize = filesize($filePath);
            $mimeType = mime_content_type($filePath);

            Log::info('Attempting local image storage approach', [
                'filename' => $fileName,
                'size' => $fileSize,
                'mime_type' => $mimeType,
            ]);

            // Try to upload to a public hosting service first for embedding
            $publicUrl = $this->uploadToPublicHosting($filePath, $fileName);

            if (! $publicUrl) {
                Log::warning('Failed to upload to public hosting, storing locally');
                // Fallback to local storage
                $publicUrl = $this->storeImageLocally($filePath, $fileName);

                if (! $publicUrl) {
                    Log::warning('Failed to store image locally');

                    return false;
                }
            }

            Log::info('Image stored successfully', ['url' => $publicUrl]);

            // Try to embed the image directly in the conversation
            $embedSuccess = $this->tryEmbedImage($message, $publicUrl, $channel, $title);

            if ($embedSuccess) {
                Log::info('Image embedded successfully in Slack conversation');

                return true;
            }

            // If embedding fails, send message with link
            Log::warning('Image embedding failed, sending message with link');
            $messageWithImage = $message."\n\n📎 *Screenshot:* ".$publicUrl;

            $response = Http::withToken($this->botToken)
                ->post('https://slack.com/api/chat.postMessage', [
                    'channel' => $channel,
                    'text' => $messageWithImage,
                ]);

            Log::info('Local image storage message response', [
                'status' => $response->status(),
                'body' => $response->body(),
                'channel' => $channel,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if ($data['ok']) {
                    Log::info('Local image storage approach successful', [
                        'message_ts' => $data['ts'] ?? null,
                        'channel' => $channel,
                        'image_url' => $publicUrl,
                    ]);

                    return true;
                } else {
                    Log::error('Local image storage message failed', [
                        'error' => $data['error'] ?? 'Unknown error',
                        'response' => $data,
                    ]);

                    return false;
                }
            } else {
                Log::error('Local image storage API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

        } catch (\Exception $e) {
            Log::error('Exception during local image storage approach', [
                'error' => $e->getMessage(),
                'file' => $filePath ?? 'unknown',
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    /**
     * Try to embed image directly in Slack conversation
     *
     * @param  string  $message
     * @param  string  $imageUrl
     * @param  string  $channel
     * @param  string|null  $title
     * @return bool
     */
    private function tryEmbedImage($message, $imageUrl, $channel, $title = null)
    {
        try {
            // Create blocks for the message with embedded image
            $blocks = [
                [
                    'type' => 'section',
                    'text' => [
                        'type' => 'mrkdwn',
                        'text' => $message,
                    ],
                ],
                [
                    'type' => 'image',
                    'image_url' => $imageUrl,
                    'alt_text' => $title ?? 'Bug Report Screenshot',
                    'title' => [
                        'type' => 'plain_text',
                        'text' => $title ?? 'Screenshot',
                    ],
                ],
            ];

            $response = Http::withToken($this->botToken)
                ->post('https://slack.com/api/chat.postMessage', [
                    'channel' => $channel,
                    'text' => $message, // Fallback text
                    'blocks' => json_encode($blocks),
                ]);

            Log::info('Image embed attempt response', [
                'status' => $response->status(),
                'body' => $response->body(),
                'image_url' => $imageUrl,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if ($data['ok']) {
                    Log::info('Image embedded successfully', [
                        'message_ts' => $data['ts'] ?? null,
                        'image_url' => $imageUrl,
                    ]);

                    return true;
                } else {
                    Log::warning('Image embed failed', [
                        'error' => $data['error'] ?? 'Unknown error',
                        'response' => $data,
                    ]);

                    return false;
                }
            } else {
                Log::warning('Image embed API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

        } catch (\Exception $e) {
            Log::error('Exception during image embed attempt', [
                'error' => $e->getMessage(),
                'image_url' => $imageUrl,
            ]);

            return false;
        }
    }

    /**
     * Upload image to a public hosting service for Slack embedding
     *
     * @param  string  $filePath
     * @param  string  $fileName
     * @return string|null
     */
    private function uploadToPublicHosting($filePath, $fileName)
    {
        try {
            // Try Imgur first if configured
            $imgurClientId = config('slack.imgur_client_id');

            if ($imgurClientId) {
                $imgurUrl = $this->uploadToImgur($filePath, $fileName, mime_content_type($filePath), $imgurClientId);
                if ($imgurUrl) {
                    Log::info('Image uploaded to Imgur for Slack embedding', ['url' => $imgurUrl]);

                    return $imgurUrl;
                }
            }

            // Try other public hosting services here if needed
            // For now, return null to fall back to local storage
            return null;

        } catch (\Exception $e) {
            Log::error('Exception during public hosting upload', [
                'error' => $e->getMessage(),
                'file' => $filePath,
            ]);

            return null;
        }
    }

    /**
     * Store image in Laravel's public storage and return public URL
     *
     * @param  string  $filePath
     * @param  string  $fileName
     * @return string|null
     */
    private function storeImageLocally($filePath, $fileName)
    {
        try {
            // Create a unique filename to avoid conflicts
            $extension = pathinfo($fileName, PATHINFO_EXTENSION);
            $uniqueFileName = 'bug-reports/'.uniqid().'_'.time().'.'.$extension;

            // Store in Laravel's public storage
            $fullPath = storage_path('app/public/'.$uniqueFileName);

            // Ensure directory exists
            $dir = dirname($fullPath);
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            // Copy file to public storage
            copy($filePath, $fullPath);

            // Generate public URL
            $baseUrl = config('app.url');
            $publicUrl = rtrim($baseUrl, '/').'/storage/'.$uniqueFileName;

            Log::info('Image stored in Laravel public storage', [
                'path' => $uniqueFileName,
                'url' => $publicUrl,
            ]);

            return $publicUrl;

        } catch (\Exception $e) {
            Log::error('Exception storing image locally', [
                'error' => $e->getMessage(),
                'file' => $filePath,
            ]);

            return null;
        }
    }

    /**
     * Send message with direct image embedding using Slack Blocks
     *
     * @param  string  $message
     * @param  string|UploadedFile  $imageFile
     * @param  string  $channel
     * @param  string|null  $title
     * @return bool
     */
    private function sendMessageWithDirectImageEmbed($message, $imageFile, $channel, $title = null)
    {
        try {
            // Handle different file types
            if ($imageFile instanceof UploadedFile) {
                $filePath = $imageFile->getPathname();
                $fileName = $imageFile->getClientOriginalName();
            } else {
                $filePath = $imageFile;
                $fileName = basename($filePath);
            }

            if (! file_exists($filePath)) {
                Log::error('Image file not found for direct embed', ['path' => $filePath]);

                return false;
            }

            // Get file info
            $fileSize = filesize($filePath);
            $mimeType = mime_content_type($filePath);

            // Check if file is too large for direct embedding (Slack has limits)
            if ($fileSize > 1024 * 1024) { // 1MB limit for direct embedding
                Log::warning('Image too large for direct embedding', [
                    'size' => $fileSize,
                    'limit' => '1MB',
                ]);

                return false;
            }

            Log::info('Attempting direct image embedding', [
                'filename' => $fileName,
                'size' => $fileSize,
                'mime_type' => $mimeType,
            ]);

            // For direct embedding, we need to use a publicly accessible URL
            // Let's try to create a temporary public URL first
            $publicUrl = $this->createTemporaryPublicUrl($filePath, $fileName);

            if (! $publicUrl) {
                Log::warning('Could not create temporary public URL for direct embedding');

                return false;
            }

            // Create blocks for the message with embedded image
            $blocks = [
                [
                    'type' => 'section',
                    'text' => [
                        'type' => 'mrkdwn',
                        'text' => $message,
                    ],
                ],
                [
                    'type' => 'image',
                    'image_url' => $publicUrl,
                    'alt_text' => $title ?? 'Bug Report Screenshot',
                    'title' => [
                        'type' => 'plain_text',
                        'text' => $title ?? 'Screenshot',
                    ],
                ],
            ];

            $response = Http::withToken($this->botToken)
                ->post('https://slack.com/api/chat.postMessage', [
                    'channel' => $channel,
                    'text' => $message, // Fallback text
                    'blocks' => json_encode($blocks),
                ]);

            Log::info('Direct image embed response', [
                'status' => $response->status(),
                'body' => $response->body(),
                'channel' => $channel,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if ($data['ok']) {
                    Log::info('Direct image embedding successful', [
                        'message_ts' => $data['ts'] ?? null,
                        'channel' => $channel,
                    ]);

                    return true;
                } else {
                    Log::error('Direct image embedding failed', [
                        'error' => $data['error'] ?? 'Unknown error',
                        'response' => $data,
                    ]);

                    return false;
                }
            } else {
                Log::error('Direct image embed API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

        } catch (\Exception $e) {
            Log::error('Exception during direct image embedding', [
                'error' => $e->getMessage(),
                'file' => $filePath ?? 'unknown',
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    /**
     * Create a temporary public URL for an image file
     *
     * @param  string  $filePath
     * @param  string  $fileName
     * @return string|null
     */
    private function createTemporaryPublicUrl($filePath, $fileName)
    {
        try {
            // Create a temporary public path
            $publicPath = 'temp-images/'.uniqid().'_'.$fileName;
            $fullPath = storage_path('app/public/'.$publicPath);

            // Ensure directory exists
            $dir = dirname($fullPath);
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            // Copy file to public storage
            copy($filePath, $fullPath);

            // Generate public URL
            $baseUrl = config('app.url');
            $publicUrl = rtrim($baseUrl, '/').'/storage/'.$publicPath;

            Log::info('Created temporary public URL for direct embedding', [
                'path' => $publicPath,
                'url' => $publicUrl,
            ]);

            return $publicUrl;

        } catch (\Exception $e) {
            Log::error('Exception creating temporary public URL', [
                'error' => $e->getMessage(),
                'file' => $filePath,
            ]);

            return null;
        }
    }

    /**
     * Send message with image using temporary hosting service
     *
     * @param  string  $message
     * @param  string|UploadedFile  $imageFile
     * @param  string  $channel
     * @param  string|null  $title
     * @return bool
     */
    private function sendMessageWithTemporaryHosting($message, $imageFile, $channel, $title = null)
    {
        try {
            // Handle different file types
            if ($imageFile instanceof UploadedFile) {
                $filePath = $imageFile->getPathname();
                $fileName = $imageFile->getClientOriginalName();
            } else {
                $filePath = $imageFile;
                $fileName = basename($filePath);
            }

            if (! file_exists($filePath)) {
                Log::error('Image file not found for temporary hosting', ['path' => $filePath]);

                return false;
            }

            // Get file info
            $fileSize = filesize($filePath);
            $mimeType = mime_content_type($filePath);

            Log::info('Attempting temporary hosting approach', [
                'filename' => $fileName,
                'size' => $fileSize,
                'mime_type' => $mimeType,
            ]);

            // Try to upload to a temporary hosting service
            $publicUrl = $this->uploadToTemporaryHosting($filePath, $fileName, $mimeType);

            if (! $publicUrl) {
                Log::warning('Failed to upload to temporary hosting service');

                return false;
            }

            Log::info('Image uploaded to temporary hosting', ['url' => $publicUrl]);

            // Create blocks for the message with hosted image
            $blocks = [
                [
                    'type' => 'section',
                    'text' => [
                        'type' => 'mrkdwn',
                        'text' => $message,
                    ],
                ],
                [
                    'type' => 'image',
                    'image_url' => $publicUrl,
                    'alt_text' => $title ?? 'Bug Report Screenshot',
                    'title' => [
                        'type' => 'plain_text',
                        'text' => $title ?? 'Screenshot',
                    ],
                ],
            ];

            $response = Http::withToken($this->botToken)
                ->post('https://slack.com/api/chat.postMessage', [
                    'channel' => $channel,
                    'text' => $message, // Fallback text
                    'blocks' => json_encode($blocks),
                ]);

            Log::info('Temporary hosting message response', [
                'status' => $response->status(),
                'body' => $response->body(),
                'channel' => $channel,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if ($data['ok']) {
                    Log::info('Temporary hosting approach successful', [
                        'message_ts' => $data['ts'] ?? null,
                        'channel' => $channel,
                        'image_url' => $publicUrl,
                    ]);

                    return true;
                } else {
                    Log::error('Temporary hosting message failed', [
                        'error' => $data['error'] ?? 'Unknown error',
                        'response' => $data,
                    ]);

                    return false;
                }
            } else {
                Log::error('Temporary hosting API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

        } catch (\Exception $e) {
            Log::error('Exception during temporary hosting approach', [
                'error' => $e->getMessage(),
                'file' => $filePath ?? 'unknown',
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    /**
     * Upload image to a temporary hosting service
     *
     * @param  string  $filePath
     * @param  string  $fileName
     * @param  string  $mimeType
     * @return string|null
     */
    private function uploadToTemporaryHosting($filePath, $fileName, $mimeType)
    {
        try {
            // Try imgur.com as a free temporary hosting service
            $imgurClientId = config('slack.imgur_client_id');

            if ($imgurClientId) {
                return $this->uploadToImgur($filePath, $fileName, $mimeType, $imgurClientId);
            }

            // Fallback: try to use a simple image hosting service
            return $this->uploadToSimpleHosting($filePath, $fileName, $mimeType);

        } catch (\Exception $e) {
            Log::error('Exception during temporary hosting upload', [
                'error' => $e->getMessage(),
                'file' => $filePath,
            ]);

            return null;
        }
    }

    /**
     * Upload to Imgur
     *
     * @param  string  $filePath
     * @param  string  $fileName
     * @param  string  $mimeType
     * @param  string  $clientId
     * @return string|null
     */
    private function uploadToImgur($filePath, $fileName, $mimeType, $clientId)
    {
        try {
            $imageData = base64_encode(file_get_contents($filePath));

            $response = Http::withHeaders([
                'Authorization' => 'Client-ID '.$clientId,
                'Content-Type' => 'application/json',
            ])->post('https://api.imgur.com/3/image', [
                'image' => $imageData,
                'type' => 'base64',
                'title' => $fileName,
                'description' => 'Bug report screenshot',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if ($data['success']) {
                    $imageUrl = $data['data']['link'];
                    Log::info('Image uploaded to Imgur successfully', ['url' => $imageUrl]);

                    return $imageUrl;
                }
            }

            Log::warning('Imgur upload failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;

        } catch (\Exception $e) {
            Log::error('Exception during Imgur upload', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Upload to a simple hosting service (fallback)
     *
     * @param  string  $filePath
     * @param  string  $fileName
     * @param  string  $mimeType
     * @return string|null
     */
    private function uploadToSimpleHosting($filePath, $fileName, $mimeType)
    {
        try {
            // For now, we'll use a simple approach - store locally and serve via public URL
            // In production, you might want to use AWS S3, Google Cloud Storage, etc.

            $publicPath = 'temp-images/'.uniqid().'_'.$fileName;
            $fullPath = storage_path('app/public/'.$publicPath);

            // Ensure directory exists
            $dir = dirname($fullPath);
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            // Copy file to public storage
            copy($filePath, $fullPath);

            // Generate public URL (you'll need to configure this based on your setup)
            $baseUrl = config('app.url');
            $publicUrl = rtrim($baseUrl, '/').'/storage/'.$publicPath;

            Log::info('Image stored locally for temporary hosting', [
                'path' => $publicPath,
                'url' => $publicUrl,
            ]);

            return $publicUrl;

        } catch (\Exception $e) {
            Log::error('Exception during simple hosting upload', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Send message with image as attachment (most reliable approach)
     *
     * @param  string  $message
     * @param  string|UploadedFile  $imageFile
     * @param  string  $channel
     * @param  string|null  $title
     * @return bool
     */
    private function sendMessageWithImageAttachment($message, $imageFile, $channel, $title = null)
    {
        try {
            // Handle different file types
            if ($imageFile instanceof UploadedFile) {
                $filePath = $imageFile->getPathname();
                $fileName = $imageFile->getClientOriginalName();
            } else {
                $filePath = $imageFile;
                $fileName = basename($filePath);
            }

            if (! file_exists($filePath)) {
                Log::error('Image file not found for attachment', ['path' => $filePath]);

                return false;
            }

            $fileSize = filesize($filePath);
            $mimeType = mime_content_type($filePath);

            Log::info('Attempting image attachment approach', [
                'filename' => $fileName,
                'size' => $fileSize,
                'mime_type' => $mimeType,
            ]);

            // Use Slack's file upload API but with a simpler approach
            // Upload the file first, then reference it in the message
            $fileUploadResponse = $this->uploadFileSimple($imageFile, $channel, $title);

            if (! $fileUploadResponse) {
                Log::warning('Simple file upload failed for attachment approach');

                return false;
            }

            $fileInfo = $fileUploadResponse['files'][0] ?? $fileUploadResponse['file'] ?? [];

            // Send message with file reference
            $messageWithFile = $message."\n\n📎 *Screenshot attached:* ".($fileInfo['permalink'] ?? 'File uploaded');

            $response = Http::withToken($this->botToken)
                ->post('https://slack.com/api/chat.postMessage', [
                    'channel' => $channel,
                    'text' => $messageWithFile,
                ]);

            Log::info('Image attachment message response', [
                'status' => $response->status(),
                'body' => $response->body(),
                'channel' => $channel,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if ($data['ok']) {
                    Log::info('Image attachment approach successful', [
                        'message_ts' => $data['ts'] ?? null,
                        'file_id' => $fileInfo['id'] ?? null,
                    ]);

                    return true;
                } else {
                    Log::error('Image attachment message failed', [
                        'error' => $data['error'] ?? 'Unknown error',
                        'response' => $data,
                    ]);

                    return false;
                }
            } else {
                Log::error('Image attachment API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

        } catch (\Exception $e) {
            Log::error('Exception during image attachment approach', [
                'error' => $e->getMessage(),
                'file' => $filePath ?? 'unknown',
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    /**
     * Simple file upload without trying to make it public or share to channel
     *
     * @param  string|UploadedFile  $imageFile
     * @param  string  $channel
     * @param  string|null  $title
     * @return array|false
     */
    private function uploadFileSimple($imageFile, $channel, $title = null)
    {
        try {
            // Handle different file types
            if ($imageFile instanceof UploadedFile) {
                $filePath = $imageFile->getPathname();
                $fileName = $imageFile->getClientOriginalName();
                $mimeType = $imageFile->getMimeType();
            } else {
                // Assume it's a file path
                $filePath = $imageFile;
                $fileName = basename($filePath);
                $mimeType = mime_content_type($filePath);
            }

            if (! file_exists($filePath)) {
                Log::error('Image file not found for simple upload', ['path' => $filePath]);

                return false;
            }

            $fileSize = filesize($filePath);
            $fileContents = file_get_contents($filePath);

            Log::info('Starting simple Slack file upload', [
                'filename' => $fileName,
                'size' => $fileSize,
                'mime_type' => $mimeType,
            ]);

            // Step 1: Get upload URL
            $uploadUrlResponse = Http::withToken($this->botToken)
                ->asForm()
                ->post('https://slack.com/api/files.getUploadURLExternal', [
                    'filename' => $fileName,
                    'length' => $fileSize,
                ]);

            if (! $uploadUrlResponse->successful()) {
                Log::error('Failed to get upload URL for simple upload', [
                    'status' => $uploadUrlResponse->status(),
                    'body' => $uploadUrlResponse->body(),
                ]);

                return false;
            }

            $uploadUrlData = $uploadUrlResponse->json();
            if (! $uploadUrlData['ok']) {
                Log::error('Upload URL request failed for simple upload', [
                    'error' => $uploadUrlData['error'] ?? 'Unknown error',
                    'response' => $uploadUrlData,
                ]);

                return false;
            }

            $uploadUrl = $uploadUrlData['upload_url'];
            $fileId = $uploadUrlData['file_id'];

            // Step 2: Upload the file
            $uploadResponse = Http::withHeaders([
                'Content-Type' => $mimeType,
            ])->withBody($fileContents, $mimeType)->put($uploadUrl);

            if (! $uploadResponse->successful()) {
                Log::error('File upload failed for simple upload', [
                    'status' => $uploadResponse->status(),
                    'body' => $uploadResponse->body(),
                ]);

                return false;
            }

            // Step 3: Complete the upload
            $completeResponse = Http::withToken($this->botToken)
                ->asJson()
                ->post('https://slack.com/api/files.completeUploadExternal', [
                    'files' => [
                        [
                            'id' => $fileId,
                            'title' => $title ?? 'Bug Report Screenshot',
                        ],
                    ],
                ]);

            if (! $completeResponse->successful()) {
                Log::error('Failed to complete simple upload', [
                    'status' => $completeResponse->status(),
                    'body' => $completeResponse->body(),
                ]);

                return false;
            }

            $completeData = $completeResponse->json();
            if (! $completeData['ok']) {
                Log::error('Complete simple upload failed', [
                    'error' => $completeData['error'] ?? 'Unknown error',
                    'response' => $completeData,
                ]);

                return false;
            }

            Log::info('Simple Slack file upload completed successfully', [
                'file_id' => $fileId,
                'files' => $completeData['files'] ?? [],
            ]);

            return [
                'ok' => true,
                'files' => $completeData['files'] ?? [],
                'file' => [
                    'id' => $fileId,
                    'permalink' => $completeData['files'][0]['permalink'] ?? null,
                    'name' => $fileName,
                    'size' => $fileSize,
                    'file_access' => $completeData['files'][0]['file_access'] ?? 'private',
                ],
            ];

        } catch (\Exception $e) {
            Log::error('Exception during simple Slack file upload', [
                'error' => $e->getMessage(),
                'file' => $filePath ?? 'unknown',
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    /**
     * Upload a file to Slack using the new 3-step process
     *
     * @param  string|UploadedFile  $imageFile
     * @param  string  $channel
     * @param  string|null  $title
     * @return array|false
     */
    private function uploadFile($imageFile, $channel, $title = null)
    {
        try {
            // Handle different file types
            if ($imageFile instanceof UploadedFile) {
                $filePath = $imageFile->getPathname();
                $fileName = $imageFile->getClientOriginalName();
                $mimeType = $imageFile->getMimeType();
            } else {
                // Assume it's a file path
                $filePath = $imageFile;
                $fileName = basename($filePath);
                $mimeType = mime_content_type($filePath);
            }

            if (! file_exists($filePath)) {
                Log::error('Image file not found', ['path' => $filePath]);

                return false;
            }

            $fileSize = filesize($filePath);
            $fileContents = file_get_contents($filePath);

            Log::info('Starting Slack file upload process', [
                'filename' => $fileName,
                'size' => $fileSize,
                'mime_type' => $mimeType,
                'channel' => $channel,
            ]);

            // Step 1: Get upload URL
            $uploadUrlResponse = Http::withToken($this->botToken)
                ->asForm()
                ->post('https://slack.com/api/files.getUploadURLExternal', [
                    'filename' => $fileName,
                    'length' => $fileSize,
                ]);

            if (! $uploadUrlResponse->successful()) {
                Log::error('Failed to get upload URL', [
                    'status' => $uploadUrlResponse->status(),
                    'body' => $uploadUrlResponse->body(),
                ]);

                return false;
            }

            $uploadUrlData = $uploadUrlResponse->json();
            if (! $uploadUrlData['ok']) {
                Log::error('Upload URL request failed', [
                    'error' => $uploadUrlData['error'] ?? 'Unknown error',
                    'response' => $uploadUrlData,
                ]);

                return false;
            }

            $uploadUrl = $uploadUrlData['upload_url'];
            $fileId = $uploadUrlData['file_id'];

            Log::info('Got upload URL', [
                'file_id' => $fileId,
                'upload_url' => substr($uploadUrl, 0, 50).'...',
            ]);

            // Step 2: Upload the file
            $uploadResponse = Http::withHeaders([
                'Content-Type' => $mimeType,
            ])->withBody($fileContents, $mimeType)->put($uploadUrl);

            if (! $uploadResponse->successful()) {
                Log::error('File upload failed', [
                    'status' => $uploadResponse->status(),
                    'body' => $uploadResponse->body(),
                ]);

                return false;
            }

            Log::info('File uploaded successfully');

            // Step 3: Complete the upload (without channel_id first)
            $completeResponse = Http::withToken($this->botToken)
                ->asJson()
                ->post('https://slack.com/api/files.completeUploadExternal', [
                    'files' => [
                        [
                            'id' => $fileId,
                            'title' => $title ?? 'Bug Report Screenshot',
                        ],
                    ],
                ]);

            if (! $completeResponse->successful()) {
                Log::error('Failed to complete upload', [
                    'status' => $completeResponse->status(),
                    'body' => $completeResponse->body(),
                ]);

                return false;
            }

            $completeData = $completeResponse->json();
            if (! $completeData['ok']) {
                Log::error('Complete upload failed', [
                    'error' => $completeData['error'] ?? 'Unknown error',
                    'response' => $completeData,
                ]);

                return false;
            }

            Log::info('Slack file upload completed successfully', [
                'file_id' => $fileId,
                'files' => $completeData['files'] ?? [],
            ]);

            // Try to make the file publicly accessible and share to channel
            $this->makeFilePublic($fileId, $channel);

            return [
                'ok' => true,
                'files' => $completeData['files'] ?? [],
                'file' => [
                    'id' => $fileId,
                    'permalink' => $completeData['files'][0]['permalink'] ?? null,
                    'name' => $fileName,
                    'size' => $fileSize,
                    'file_access' => $completeData['files'][0]['file_access'] ?? 'private',
                ],
            ];

        } catch (\Exception $e) {
            Log::error('Exception during Slack file upload', [
                'error' => $e->getMessage(),
                'file' => $filePath ?? 'unknown',
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    /**
     * Format file size in human readable format
     *
     * @param  int  $bytes
     * @return string
     */
    private function formatFileSize($bytes)
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2).' MB';
        } elseif ($bytes >= 1024) {
            return round($bytes / 1024, 2).' KB';
        } else {
            return $bytes.' bytes';
        }
    }

    /**
     * Make a file publicly accessible and share to channel
     *
     * @param  string  $fileId
     * @param  string  $channel
     * @return void
     */
    private function makeFilePublic($fileId, $channel)
    {
        try {
            // First, try to make the file publicly accessible
            $response = Http::withToken($this->botToken)
                ->asForm()
                ->post('https://slack.com/api/files.sharedPublicURL', [
                    'file' => $fileId,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                if ($data['ok']) {
                    Log::info('File made publicly accessible', [
                        'file_id' => $fileId,
                        'public_url' => $data['file']['permalink_public'] ?? null,
                    ]);
                } else {
                    Log::warning('Failed to make file public', [
                        'file_id' => $fileId,
                        'error' => $data['error'] ?? 'Unknown error',
                    ]);

                    // If it's a permission error, log helpful information
                    if (isset($data['error']) && $data['error'] === 'not_allowed_token_type') {
                        Log::warning('Bot token lacks permissions to make files public. Consider adding "files:write" scope to your bot.', [
                            'file_id' => $fileId,
                            'suggestion' => 'Update bot permissions in Slack app settings',
                        ]);
                    }
                }
            } else {
                Log::warning('Failed to make file public - API request failed', [
                    'file_id' => $fileId,
                    'status' => $response->status(),
                ]);
            }

            // Try to share the file to the channel using files.sharedPublicURL with channel
            $shareResponse = Http::withToken($this->botToken)
                ->asForm()
                ->post('https://slack.com/api/files.sharedPublicURL', [
                    'file' => $fileId,
                    'channels' => $channel,
                ]);

            if ($shareResponse->successful()) {
                $shareData = $shareResponse->json();
                if ($shareData['ok']) {
                    Log::info('File shared to channel', [
                        'file_id' => $fileId,
                        'channel' => $channel,
                    ]);
                } else {
                    Log::warning('Failed to share file to channel', [
                        'file_id' => $fileId,
                        'channel' => $channel,
                        'error' => $shareData['error'] ?? 'Unknown error',
                    ]);

                    // If it's a permission error, log helpful information
                    if (isset($shareData['error']) && $shareData['error'] === 'not_allowed_token_type') {
                        Log::warning('Bot token lacks permissions to share files to channels. Consider adding "files:write" scope to your bot.', [
                            'file_id' => $fileId,
                            'channel' => $channel,
                            'suggestion' => 'Update bot permissions in Slack app settings',
                        ]);
                    }
                }
            }

        } catch (\Exception $e) {
            Log::warning('Exception while making file public and sharing', [
                'file_id' => $fileId,
                'channel' => $channel,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get channel ID from channel name
     *
     * @param  string  $channel
     * @return string
     */
    private function getChannelId($channel)
    {
        // If it's already a channel ID (starts with C), return as is
        if (str_starts_with($channel, 'C')) {
            return $channel;
        }

        // Remove # prefix if present
        $channelName = ltrim($channel, '#');

        // Try to get the channel ID from Slack
        try {
            $response = Http::withToken($this->botToken)
                ->get('https://slack.com/api/conversations.list', [
                    'types' => 'public_channel,private_channel',
                    'limit' => 1000,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                if ($data['ok']) {
                    foreach ($data['channels'] as $ch) {
                        if ($ch['name'] === $channelName) {
                            Log::info('Found channel ID', [
                                'channel_name' => $channelName,
                                'channel_id' => $ch['id'],
                            ]);

                            return $ch['id'];
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to resolve channel ID', [
                'channel' => $channel,
                'error' => $e->getMessage(),
            ]);
        }

        // Fallback: return the channel name (this might not work for file uploads)
        Log::warning('Using channel name as fallback', ['channel' => $channelName]);

        return $channelName;
    }

    /**
     * Send a simple message to Slack
     *
     * @param  string  $message
     * @param  string  $channel
     * @param  string|null  $filePermalink
     * @return bool
     */
    private function sendMessage($message, $channel, $filePermalink = null)
    {
        try {
            $payload = [
                'channel' => $channel,
                'text' => $message,
            ];

            // If we have a file permalink, we can reference it in the message
            if ($filePermalink) {
                $payload['text'] .= "\n\n📎 Screenshot: {$filePermalink}";
            }

            $response = Http::withToken($this->botToken)
                ->post('https://slack.com/api/chat.postMessage', $payload);

            if ($response->successful()) {
                $data = $response->json();

                return $data['ok'] ?? false;
            } else {
                Log::error('Slack message API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

        } catch (\Exception $e) {
            Log::error('Exception during Slack message send', [
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Send a bug report notification to Slack with image
     *
     * @param  array  $bugData
     * @param  string|UploadedFile  $screenshot
     * @param  string|null  $channel  Override default channel
     * @return bool
     */
    public function sendBugReportNotification($bugData, $screenshot = null, $channel = null)
    {
        // Check if Slack is enabled
        if (! config('slack.enabled') || ! config('slack.bug_reports.enabled')) {
            Log::info('Slack notifications are disabled');

            return false;
        }

        $targetChannel = $channel ?? $this->defaultChannel;
        $message = $this->formatBugReportMessage($bugData);

        if ($screenshot) {
            // Try to upload the file using the new 3-step process
            $success = $this->sendMessageWithImage($message, $screenshot, $targetChannel, "Bug Report - {$bugData['severity']} - ".substr($bugData['description'], 0, 50));

            if (! $success) {
                // Fallback: send message with screenshot info
                $messageWithScreenshot = $message."\n\n📎 *Screenshot attached* (Image upload failed - check logs for details)";

                return $this->sendMessage($messageWithScreenshot, $targetChannel);
            }

            return $success;
        } else {
            return $this->sendMessage($message, $targetChannel);
        }
    }

    /**
     * Format bug report message for Slack
     *
     * @param  array  $bugData
     * @return string
     */
    private function formatBugReportMessage($bugData)
    {
        $severityEmoji = [
            'low' => '🟢',
            'medium' => '🟡',
            'high' => '🟠',
            'critical' => '🔴',
        ];

        $emoji = $severityEmoji[$bugData['severity']] ?? '🟡';

        return "{$emoji} *Bug Report* \n\n".
               '*Severity:* '.strtoupper($bugData['severity'])."\n".
               "*User:* {$bugData['user_name']} ({$bugData['user_email']})\n".
               "*Date:* {$bugData['created_at']}\n".
               "*IP:* {$bugData['ip_address']}\n".
               "*Browser:* {$bugData['browser_info']}\n\n".
               "*Description:*\n{$bugData['description']}";
    }
}
