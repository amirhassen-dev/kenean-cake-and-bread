<?php

namespace App\Services;

use App\Mail\NotificationAlertMail;
use App\Models\AppSetting;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class MailConfigService
{
    /**
     * Apply SMTP/Mail overrides stored in AppSetting when not running unit tests.
     */
    public static function applyRuntimeMailConfig(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        try {
            if (!Schema::hasTable('app_settings')) {
                return;
            }

            $keys = [
                'mail_mailer',
                'mail_host',
                'mail_port',
                'mail_username',
                'mail_password',
                'mail_encryption',
                'mail_from_address',
                'mail_from_name',
            ];

            $settings = AppSetting::whereIn('key', $keys)->pluck('value', 'key');
            $mailer = trim((string) ($settings['mail_mailer'] ?? ''));

            if ($mailer !== '') {
                Config::set('mail.default', $mailer);
                Mail::purge($mailer);
            }

            if (!empty($settings['mail_host'])) {
                Config::set('mail.mailers.smtp.host', trim((string) $settings['mail_host']));
            }
            if (!empty($settings['mail_port'])) {
                Config::set('mail.mailers.smtp.port', (int) $settings['mail_port']);
            }
            if (isset($settings['mail_username']) && $settings['mail_username'] !== '') {
                Config::set('mail.mailers.smtp.username', trim((string) $settings['mail_username']));
            }
            if (isset($settings['mail_password']) && $settings['mail_password'] !== '') {
                Config::set('mail.mailers.smtp.password', (string) $settings['mail_password']);
            }
            if (isset($settings['mail_encryption'])) {
                $enc = strtolower(trim((string) $settings['mail_encryption']));
                Config::set('mail.mailers.smtp.scheme', ($enc === 'none' || $enc === '') ? null : $enc);
            }
            if (!empty($settings['mail_from_address'])) {
                Config::set('mail.from.address', trim((string) $settings['mail_from_address']));
            }
            if (!empty($settings['mail_from_name'])) {
                Config::set('mail.from.name', trim((string) $settings['mail_from_name']));
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to load dynamic mail settings: ' . $e->getMessage());
        }
    }

    /**
     * Best-effort mailable delivery that logs errors instead of crashing checkout or auth flows.
     * Supports Brevo & Resend HTTPS APIs (port 443, works on Render Free where SMTP ports are blocked).
     */
    public static function send(?string $to, Mailable $mailable): bool
    {
        if (!$to || !filter_var(trim($to), FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $recipient = trim($to);

        try {
            self::applyRuntimeMailConfig();

            $httpResult = self::tryHttpApiSend($recipient, $mailable, strict: false);
            if ($httpResult !== null) {
                return $httpResult;
            }

            Mail::to($recipient)->send($mailable);
            return true;
        } catch (\Throwable $e) {
            Log::error('Mail dispatch failed to [' . $recipient . ']: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Strict email send used by Admin Settings test-email button.
     */
    public static function sendStrict(string $to, Mailable $mailable): void
    {
        $recipient = trim($to);
        self::applyRuntimeMailConfig();

        $httpResult = self::tryHttpApiSend($recipient, $mailable, strict: true);
        if ($httpResult !== null) {
            return;
        }

        Mail::to($recipient)->send($mailable);
    }

    /**
     * Send via Brevo or Resend REST API over HTTPS (port 443) when an API key is configured.
     * Skipped during unit tests so Mail::fake() assertions remain unaffected.
     */
    private static function tryHttpApiSend(string $to, Mailable $mailable, bool $strict): ?bool
    {
        if (app()->runningUnitTests()) {
            return null;
        }

        $brevoKey = trim((string) (config('services.brevo.key') ?: env('BREVO_API_KEY', '')));
        $resendKey = trim((string) (config('services.resend.key') ?: env('RESEND_API_KEY', '')));

        if ($brevoKey === '' && $resendKey === '') {
            return null;
        }

        $fromAddress = trim((string) config('mail.from.address', 'hello@example.com'));
        $fromName = trim((string) config('mail.from.name', config('app.name', 'Kenean Cake & Bread')));
        $subject = (string) ($mailable->envelope()->subject ?? 'Notification from ' . $fromName);
        $html = $mailable->render();

        if ($brevoKey !== '') {
            $response = Http::timeout(15)
                ->withHeaders([
                    'api-key' => $brevoKey,
                    'accept' => 'application/json',
                    'content-type' => 'application/json',
                ])
                ->post('https://api.brevo.com/v3/smtp/email', [
                    'sender' => [
                        'name' => $fromName,
                        'email' => $fromAddress,
                    ],
                    'to' => [
                        ['email' => $to],
                    ],
                    'subject' => $subject,
                    'htmlContent' => $html,
                ]);

            if ($response->successful()) {
                return true;
            }

            $message = 'Brevo API error (' . $response->status() . '): ' . $response->body();
            if ($strict) {
                throw new \RuntimeException($message);
            }
            Log::error('Mail dispatch failed to [' . $to . ']: ' . $message);
            return false;
        }

        $fromHeader = $fromName !== '' ? "{$fromName} <{$fromAddress}>" : $fromAddress;
        $response = Http::timeout(15)
            ->withToken($resendKey)
            ->acceptJson()
            ->post('https://api.resend.com/emails', [
                'from' => $fromHeader,
                'to' => [$to],
                'subject' => $subject,
                'html' => $html,
            ]);

        if ($response->successful()) {
            return true;
        }

        $message = 'Resend API error (' . $response->status() . '): ' . $response->body();
        if ($strict) {
            throw new \RuntimeException($message);
        }
        Log::error('Mail dispatch failed to [' . $to . ']: ' . $message);
        return false;
    }

    /**
     * Resolve customer-facing frontend base URL for email CTAs.
     */
    public static function frontendUrl(): string
    {
        try {
            if (Schema::hasTable('app_settings')) {
                $stored = AppSetting::get('frontend_url');
                if (!empty($stored)) {
                    return rtrim((string) $stored, '/');
                }
            }
        } catch (\Throwable $e) {
            // Fall through to env/config
        }

        return rtrim((string) (config('app.frontend_url') ?: config('app.url', 'http://localhost:5173')), '/');
    }

    /**
     * Deliver transactional order email to guest customer_email when user account email didn't already receive it.
     */
    public static function sendGuestOrderAlertIfNeeded(?object $order, string $title, string $message): void
    {
        if (!$order || empty($order->customer_email)) {
            return;
        }

        $guestEmail = trim((string) $order->customer_email);
        if (!filter_var($guestEmail, FILTER_VALIDATE_EMAIL) || str_ends_with(strtolower($guestEmail), '@sweetbakes.local')) {
            return;
        }

        $userEmail = $order->user?->email ?? '';
        $userGotNotified = $order->user_id
            && $userEmail !== ''
            && !str_ends_with(strtolower($userEmail), '@sweetbakes.local')
            && strcasecmp($userEmail, $guestEmail) === 0;

        if ($userGotNotified) {
            return;
        }

        $url = self::frontendUrl() . '/orders/' . ($order->order_number ?? '');
        self::send(
            $guestEmail,
            new NotificationAlertMail(
                title: $title,
                bodyText: $message,
                recipientName: $order->customer_name ?? 'Valued Customer',
                ctaUrl: $url,
                ctaLabel: 'Track Your Order'
            )
        );
    }
}
