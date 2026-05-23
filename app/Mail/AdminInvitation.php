<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;

    public $userEmail;

    public $invitationToken;

    public $appName;

    /**
     * Create a new message instance.
     */
    public function __construct(string $userName, string $userEmail, string $invitationToken)
    {
        $this->userName = $userName;
        $this->userEmail = $userEmail;
        $this->invitationToken = $invitationToken;
        $this->appName = config('app.name', 'Keystone');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Admin Account Invitation - '.$this->appName,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-invitation',
            with: [
                'userName' => $this->userName,
                'userEmail' => $this->userEmail,
                'invitationToken' => $this->invitationToken,
                'appName' => $this->appName,
                'invitationUrl' => url('/admin/setup-password?token='.$this->invitationToken.'&email='.urlencode($this->userEmail)),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->withSymfonyMessage(function ($message) {
            // Add custom header
            $message->getHeaders()->addTextHeader('X-Tags', 'ClassConnect');
        });
    }
}
