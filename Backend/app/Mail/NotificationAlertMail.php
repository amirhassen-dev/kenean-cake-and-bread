<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $title,
        public string $bodyText,
        public ?string $recipientName = null,
        public ?string $ctaUrl = null,
        public string $ctaLabel = 'Track Order'
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->title . ' — Kenean Cake & Bread',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notification_alert',
        );
    }
}
