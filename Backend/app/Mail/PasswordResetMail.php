<?php

namespace App\Mail;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $expiresAtLabel;

    public function __construct(
        public User $user,
        public string $otp,
        Carbon $expiresAt,
        public int $expiresInMinutes = 10
    ) {
        $this->expiresAtLabel = $expiresAt->format('M d, Y H:i');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Password Reset OTP Code — SweetBakes · Kenean Cake & Bread',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.password_reset',
        );
    }
}
