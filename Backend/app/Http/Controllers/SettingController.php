<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AppSetting;
use App\Models\Banner;
use App\Models\AuditLog;
use App\Mail\NotificationAlertMail;
use App\Services\MailConfigService;
use App\Services\RealtimeService;
use App\Services\WebPushService;

class SettingController extends Controller
{
    public function index()
    {
        $settings = AppSetting::all()->pluck('value', 'key')->toArray();

        $hasMailPassword = !empty($settings['mail_password']);
        $hasVapidKeys = !empty($settings['vapid_public_key']) && !empty($settings['vapid_private_key_pem']);

        unset($settings['vapid_private_key_pem']);
        $settings['mail_password'] = '';
        $settings['mail_password_configured'] = $hasMailPassword;
        $settings['vapid_configured'] = $hasVapidKeys || !empty(WebPushService::getPublicKey());
        if (empty($settings['vapid_public_key'])) {
            $settings['vapid_public_key'] = WebPushService::getPublicKey();
        }

        return response()->json($settings);
    }

    public function update(Request $request)
    {
        $data = $request->except([
            'vapid_private_key_pem',
            'vapid_configured',
            'mail_password_configured',
        ]);

        foreach ($data as $key => $value) {
            // Preserve stored SMTP password if admin left the masked password box empty
            if ($key === 'mail_password' && ($value === null || $value === '' || $value === '••••••••••••')) {
                continue;
            }
            AppSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : $value]
            );
        }

        // Keep Banner 1 (Primary hero banner) synchronized if hero keys are submitted
        $bannerUpdate = [];
        if (isset($data['hero_title_en'])) $bannerUpdate['title_en'] = $data['hero_title_en'];
        if (isset($data['hero_title_am'])) $bannerUpdate['title_am'] = $data['hero_title_am'];
        if (isset($data['hero_subtitle_en'])) $bannerUpdate['subtitle_en'] = $data['hero_subtitle_en'];
        if (isset($data['hero_subtitle_am'])) $bannerUpdate['subtitle_am'] = $data['hero_subtitle_am'];
        if (isset($data['hero_title2_en'])) $bannerUpdate['badge_en'] = $data['hero_title2_en'];
        if (isset($data['hero_title2_am'])) $bannerUpdate['badge_am'] = $data['hero_title2_am'];
        if (isset($data['hero_desc_en'])) $bannerUpdate['description_en'] = $data['hero_desc_en'];
        if (isset($data['hero_desc_am'])) $bannerUpdate['description_am'] = $data['hero_desc_am'];
        if (isset($data['hero_button_text_en'])) $bannerUpdate['button_text_en'] = $data['hero_button_text_en'];
        if (isset($data['hero_button_text_am'])) $bannerUpdate['button_text_am'] = $data['hero_button_text_am'];
        if (isset($data['hero_button_link'])) $bannerUpdate['link_url'] = $data['hero_button_link'];
        if (isset($data['hero_image_url'])) $bannerUpdate['image_url'] = $data['hero_image_url'];

        if (!empty($bannerUpdate)) {
            $banner = Banner::find(1);
            if ($banner) {
                $banner->update($bannerUpdate);
            }
        }

        AuditLog::create([
            'user_id' => $request->user()?->user_id,
            'user_name' => $request->user()?->full_name ?? 'Super Admin',
            'action' => 'Settings updated',
            'record' => 'System & Business Settings',
            'entity_type' => 'AppSetting',
            'entity_id' => 'all',
            'old_value' => '—',
            'new_value' => 'Updated by Super Admin',
            'created_at' => now(),
        ]);

        RealtimeService::record('settings.updated', 'AppSetting', null, null, null, null, null, 'updated');

        $safeSettings = AppSetting::all()->pluck('value', 'key')->toArray();
        $hasMailPassword = !empty($safeSettings['mail_password']);
        unset($safeSettings['vapid_private_key_pem']);
        $safeSettings['mail_password'] = '';
        $safeSettings['mail_password_configured'] = $hasMailPassword;

        return response()->json(['message' => 'Settings saved successfully', 'settings' => $safeSettings]);
    }

    public function sendTestEmail(Request $request)
    {
        $validated = $request->validate([
            'to_email' => 'required|email|max:150',
        ]);

        try {
            MailConfigService::sendStrict(
                $validated['to_email'],
                new NotificationAlertMail(
                    title: 'Kenean Cake & Bread Email Delivery Test',
                    bodyText: 'Your Kenean Cake & Bread SMTP email configuration is working properly. Password resets, email verification OTPs, and order alerts will deliver via this channel.',
                    recipientName: $request->user()?->full_name ?? 'Administrator',
                    ctaUrl: MailConfigService::frontendUrl(),
                    ctaLabel: 'Open Kenean Store'
                )
            );

            return response()->json([
                'success' => true,
                'message' => 'Test email dispatched to ' . $validated['to_email'] . ' using mailer "' . config('mail.default') . '".',
                'mailer' => config('mail.default'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send test email: ' . $e->getMessage(),
            ], 422);
        }
    }
}
