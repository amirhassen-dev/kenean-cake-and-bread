<?php

namespace Tests\Feature;

use App\Mail\EmailVerificationMail;
use App\Mail\NotificationAlertMail;
use App\Mail\PasswordResetMail;
use App\Models\AppSetting;
use App\Models\Branch;
use App\Models\CustomerDeviceToken;
use App\Models\Notification;
use App\Models\User;
use App\Services\WebPushService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EmailAndWebPushSecurityTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kenan_cake_db',
        ]);
    }

    public function test_forgot_password_does_not_leak_token_prevents_enumeration_and_sends_reset_email(): void
    {
        Mail::fake();

        $user = User::create([
            'full_name' => 'Reset Security Customer',
            'email' => 'reset_sec_' . Str::random(8) . '@example.com',
            'phone' => '+251911223399',
            'password' => Hash::make('OldPassword123!'),
            'role' => 'Customer',
            'status' => 'Active',
        ]);
        $existingToken = $user->createToken('old-device');

        // 1. Unknown email still gets generic 200 without enumeration or sending email
        $unknownRes = $this->postJson('/api/auth/forgot-password', [
            'email' => 'nonexistent_' . Str::random(8) . '@example.com',
        ]);
        $unknownRes->assertStatus(200)
            ->assertJsonMissing(['reset_token'])
            ->assertJsonMissing(['otp']);
        Mail::assertNothingSent();

        // 2. Existing user gets generic 200 WITHOUT OTP/token in HTTP response, and receives 6-digit OTP email
        $forgotRes = $this->postJson('/api/auth/forgot-password', [
            'email' => $user->email,
        ]);
        $forgotRes->assertStatus(200)
            ->assertJsonMissing(['reset_token'])
            ->assertJsonMissing(['otp'])
            ->assertJsonMissing(['token']);

        $capturedOtp = null;
        Mail::assertSent(PasswordResetMail::class, function (PasswordResetMail $mail) use ($user, &$capturedOtp) {
            $capturedOtp = $mail->otp;
            return $mail->hasTo($user->email);
        });
        $this->assertMatchesRegularExpression('/^\d{6}$/', (string) $capturedOtp);

        // 3. Stored DB OTP record matches generated OTP for local testing (and HTTP body remains secret-free)
        $dbRow = DB::table('password_reset_tokens')->where('email', $user->email)->first();
        $this->assertNotNull($dbRow);
        $this->assertEquals($capturedOtp, $dbRow->token);
        $this->assertEquals($capturedOtp, $dbRow->token_hash);

        // 4. Resend within cooldown window returns 429 rate-limit with retry_after
        $this->postJson('/api/auth/forgot-password', ['email' => $user->email])
            ->assertStatus(429)
            ->assertJsonStructure(['retry_after']);

        // 5. Direct password reset without verifying OTP is strictly rejected
        $this->postJson('/api/auth/reset-password', [
            'email' => $user->email,
            'reset_token' => 'unverified-forgery-attempt',
            'password' => 'BrandNewPass99!',
            'password_confirmation' => 'BrandNewPass99!',
        ])->assertStatus(422);

        // 6. Five incorrect OTP guesses lock & invalidate the OTP
        for ($i = 1; $i <= 4; $i++) {
            $wrongOtp = $capturedOtp === '000000' ? '111111' : '000000';
            $this->postJson('/api/auth/verify-reset-otp', [
                'email' => $user->email,
                'otp' => $wrongOtp,
            ])->assertStatus(422)
              ->assertJsonPath('attempts_remaining', 5 - $i);
        }
        $wrongOtp = $capturedOtp === '000000' ? '111111' : '000000';
        $this->postJson('/api/auth/verify-reset-otp', [
            'email' => $user->email,
            'otp' => $wrongOtp,
        ])->assertStatus(429);

        // Locked OTP cannot succeed even with previously valid code
        $this->postJson('/api/auth/verify-reset-otp', [
            'email' => $user->email,
            'otp' => $capturedOtp,
        ])->assertStatus(422);

        // 7. Request fresh OTP after cooldown, verify OTP, create new password, revoke sessions, enforce single use
        $this->travel(61)->seconds();
        Mail::fake();
        $this->postJson('/api/auth/forgot-password', ['email' => $user->email])->assertStatus(200);

        $freshOtp = null;
        Mail::assertSent(PasswordResetMail::class, function (PasswordResetMail $mail) use (&$freshOtp) {
            $freshOtp = $mail->otp;
            return true;
        });

        $verifyRes = $this->postJson('/api/auth/verify-reset-otp', [
            'email' => $user->email,
            'otp' => $freshOtp,
        ]);
        $verifyRes->assertStatus(200);
        $resetToken = $verifyRes->json('reset_token');
        $this->assertNotEmpty($resetToken);

        // Replaying OTP on verify-reset-otp after verification must fail
        $this->postJson('/api/auth/verify-reset-otp', [
            'email' => $user->email,
            'otp' => $freshOtp,
        ])->assertStatus(422);

        $resetRes = $this->postJson('/api/auth/reset-password', [
            'email' => $user->email,
            'reset_token' => $resetToken,
            'password' => 'BrandNewPass99!',
            'password_confirmation' => 'BrandNewPass99!',
        ]);
        $resetRes->assertStatus(200);
        $this->assertTrue(Hash::check('BrandNewPass99!', $user->fresh()->password));
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $existingToken->accessToken->id]);

        // Reusing reset_token must fail
        $this->postJson('/api/auth/reset-password', [
            'email' => $user->email,
            'reset_token' => $resetToken,
            'password' => 'AnotherPass99!',
            'password_confirmation' => 'AnotherPass99!',
        ])->assertStatus(422);
    }

    public function test_forgot_password_otp_expires_after_ten_minutes(): void
    {
        Mail::fake();

        $user = User::create([
            'full_name' => 'Expiry Customer',
            'email' => 'expiry_' . Str::random(8) . '@example.com',
            'password' => Hash::make('OldPassword123!'),
            'role' => 'Customer',
            'status' => 'Active',
        ]);

        $this->postJson('/api/auth/forgot-password', ['email' => $user->email])->assertStatus(200);

        $otp = null;
        Mail::assertSent(PasswordResetMail::class, function (PasswordResetMail $mail) use (&$otp) {
            $otp = $mail->otp;
            return true;
        });

        $this->travel(11)->minutes();

        $this->postJson('/api/auth/verify-reset-otp', [
            'email' => $user->email,
            'otp' => $otp,
        ])->assertStatus(422);
    }

    public function test_register_and_send_verification_never_leak_otp_and_deliver_email(): void
    {
        Mail::fake();

        $email = 'verify_' . Str::random(8) . '@example.com';

        $regRes = $this->postJson('/api/auth/register', [
            'full_name' => 'Abebe Bikila',
            'email' => $email,
            'phone' => '+251911445566',
            'password' => 'Password123!',
            'email_verified' => true, // Untrusted flag must NOT bypass verification on HTTP registration
        ]);

        $regRes->assertStatus(201)
            ->assertJsonPath('email_verification_required', true)
            ->assertJsonMissing(['verification_code'])
            ->assertJsonMissing(['otp']);

        $sentMails = Mail::sent(EmailVerificationMail::class);
        $this->assertNotEmpty($sentMails);
        $otp = $sentMails->first()->code;
        $this->assertTrue($sentMails->first()->hasTo($email));
        $this->assertMatchesRegularExpression('/^\d{6}$/', (string) $otp);

        // Verification OTP stored cleanly in email_verifications for testing without leaking in HTTP response
        $verRow = DB::table('email_verifications')->whereRaw('LOWER(email) = ?', [strtolower($email)])->first();
        $this->assertNotNull($verRow);
        $this->assertEquals($otp, $verRow->code);
        $this->assertEquals($otp, $verRow->token);

        $user = User::where('email', $email)->firstOrFail();
        $this->assertNull($user->email_verified_at);

        // Immediate resend blocked by 60s cooldown
        Sanctum::actingAs($user);
        $this->postJson('/api/auth/send-verification-code')
            ->assertStatus(429)
            ->assertJsonStructure(['retry_after']);

        // Resend succeeds after 61s cooldown without leaking OTP
        $this->travel(61)->seconds();
        Mail::fake();
        $resendRes = $this->postJson('/api/auth/send-verification-code');
        $resendRes->assertStatus(200)
            ->assertJsonMissing(['verification_code'])
            ->assertJsonMissing(['otp']);

        $latestOtp = null;
        Mail::assertSent(EmailVerificationMail::class, function (EmailVerificationMail $mail) use ($email, &$latestOtp) {
            $latestOtp = $mail->code;
            return $mail->hasTo(strtolower($email));
        });

        // Wrong attempt decreases remaining count without verifying email
        $badOtp = $latestOtp === '000000' ? '111111' : '000000';
        $this->postJson('/api/auth/verify-email', ['code' => $badOtp])
            ->assertStatus(422)
            ->assertJsonPath('attempts_remaining', 4);
        $this->assertNull($user->fresh()->email_verified_at);

        // Verify with latest emailed OTP succeeds & invalidates OTP for reuse
        $this->postJson('/api/auth/verify-email', [
            'code' => $latestOtp,
        ])->assertStatus(200);

        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertDatabaseMissing('email_verifications', ['email' => strtolower($email)]);

        // Reusing verified OTP must fail
        $this->postJson('/api/auth/verify-email', [
            'code' => $latestOtp,
        ])->assertStatus(422);
    }

    public function test_web_push_subscription_rfc8291_encryption_and_notification_dispatch(): void
    {
        Mail::fake();

        $branch = Branch::first() ?? Branch::create([
            'branch_name' => 'Dessie Push Branch',
            'city' => 'Dessie',
            'status' => 'Active',
        ]);

        $customer = User::create([
            'full_name' => 'Push Customer',
            'email' => 'push_cust_' . Str::random(8) . '@example.com',
            'password' => Hash::make('Secret123!'),
            'role' => 'Customer',
            'status' => 'Active',
        ]);

        // 1. Fetch VAPID public key (65-byte uncompressed P-256 point encoded base64url)
        $vapidRes = $this->getJson('/api/push/vapid-public-key')->assertStatus(200);
        $vapidPubB64 = $vapidRes->json('public_key');
        $rawVapidPub = WebPushService::base64UrlDecode($vapidPubB64);
        $this->assertEquals(65, strlen($rawVapidPub));
        $this->assertEquals("\x04", $rawVapidPub[0]);

        // 2. Generate valid browser ECDH client subscription keys and verify RFC 8291 decryption round-trip
        $clientConfig = [
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
            'config' => is_file('C:\\php\\extras\\ssl\\openssl.cnf') ? 'C:\\php\\extras\\ssl\\openssl.cnf' : (getenv('OPENSSL_CONF') ?: '/etc/ssl/openssl.cnf'),
        ];
        $clientEc = openssl_pkey_new($clientConfig);
        $clientDetails = openssl_pkey_get_details($clientEc);
        $clientPub = "\x04"
            . str_pad($clientDetails['ec']['x'], 32, "\x00", STR_PAD_LEFT)
            . str_pad($clientDetails['ec']['y'], 32, "\x00", STR_PAD_LEFT);
        $clientAuth = random_bytes(16);
        $clientPubB64 = WebPushService::base64UrlEncode($clientPub);
        $clientAuthB64 = WebPushService::base64UrlEncode($clientAuth);

        $sampleJson = json_encode(['title' => 'Cake Ready', 'body' => 'Ready at Dessie Piazza']);
        $encrypted = WebPushService::encryptPayload($sampleJson, $clientPubB64, $clientAuthB64);

        // Parse aes128gcm packet: salt(16) || rs(4) || idlen(1=65) || asPub(65) || ciphertext || tag(16)
        $salt = substr($encrypted, 0, 16);
        $idLen = ord($encrypted[20]);
        $this->assertEquals(65, $idLen);
        $asPub = substr($encrypted, 21, 65);
        $cipherPlusTag = substr($encrypted, 86);
        $ciphertext = substr($cipherPlusTag, 0, -16);
        $tag = substr($cipherPlusTag, -16);

        $spkiPrefix = hex2bin('3059301306072a8648ce3d020106082a8648ce3d030107034200');
        $asPem = "-----BEGIN PUBLIC KEY-----\n" . chunk_split(base64_encode($spkiPrefix . $asPub), 64, "\n") . "-----END PUBLIC KEY-----\n";
        $shared = openssl_pkey_derive(openssl_pkey_get_public($asPem), $clientEc, 256);
        $ikm = hash_hkdf('sha256', $shared, 32, "WebPush: info\x00" . $clientPub . $asPub, $clientAuth);
        $cek = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\x00", $salt);
        $nonce = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\x00", $salt);
        $decrypted = openssl_decrypt($ciphertext, 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag);
        $this->assertEquals($sampleJson . "\x02", $decrypted);

        // 3. Subscribe browser via API endpoint
        Sanctum::actingAs($customer);
        $endpoint = 'https://fcm.googleapis.com/fcm/send/test-sub-' . Str::random(12);
        $this->postJson('/api/push/subscribe', [
            'endpoint' => $endpoint,
            'keys' => [
                'p256dh' => $clientPubB64,
                'auth' => $clientAuthB64,
            ],
            'platform' => 'web',
        ])->assertStatus(200)->assertJsonPath('platform', 'web');

        $this->assertDatabaseHas('customer_device_tokens', [
            'user_id' => $customer->user_id,
            'platform' => 'web',
            'endpoint' => $endpoint,
        ]);

        // 4. Creating an Orders Notification sends BOTH Web Push HTTP POST and NotificationAlertMail
        Http::fake([
            $endpoint => Http::sequence()
                ->push('', 201)
                ->push('', 410),
        ]);

        Notification::create([
            'user_id' => $customer->user_id,
            'branch_id' => $branch->branch_id,
            'category' => 'Orders',
            'title' => 'Order ORD-PUSH-100: Ready',
            'message' => 'Your celebration cake is ready for pickup.',
            'link' => '/orders/ORD-PUSH-100',
        ]);

        Http::assertSent(function ($request) use ($endpoint) {
            return $request->url() === $endpoint
                && $request->hasHeader('Content-Encoding', 'aes128gcm')
                && str_starts_with($request->header('Authorization')[0] ?? '', 'vapid t=');
        });

        Mail::assertSent(NotificationAlertMail::class, function (NotificationAlertMail $mail) use ($customer) {
            return $mail->hasTo($customer->email);
        });

        // 5. Expired 410 Gone subscription (2nd faked response) is automatically pruned
        $this->postJson('/api/push/test')->assertStatus(200);
        $this->assertDatabaseMissing('customer_device_tokens', ['endpoint' => $endpoint]);

        // 6. Re-subscribe then explicit unsubscribe endpoint removes it cleanly
        $this->postJson('/api/push/subscribe', [
            'endpoint' => $endpoint,
            'keys' => ['p256dh' => $clientPubB64, 'auth' => $clientAuthB64],
            'platform' => 'web',
        ])->assertStatus(200);
        $this->assertDatabaseHas('customer_device_tokens', ['endpoint' => $endpoint]);

        $this->postJson('/api/push/unsubscribe', ['endpoint' => $endpoint])
            ->assertStatus(200)
            ->assertJsonPath('deleted', true);
        $this->assertDatabaseMissing('customer_device_tokens', ['endpoint' => $endpoint]);
    }

    public function test_admin_settings_redacts_secrets_and_sends_test_email(): void
    {
        Mail::fake();

        $admin = User::create([
            'full_name' => 'Mail Admin',
            'email' => 'mail_admin_' . Str::random(8) . '@example.com',
            'password' => Hash::make('AdminPass123!'),
            'role' => 'Super Admin',
            'status' => 'Active',
        ]);

        AppSetting::updateOrCreate(['key' => 'mail_password'], ['value' => 'super-secret-smtp-password']);
        WebPushService::getPublicKey(); // Ensure VAPID keypair exists

        Sanctum::actingAs($admin);

        $getRes = $this->getJson('/api/admin/settings')->assertStatus(200);
        $getRes->assertJsonMissing(['vapid_private_key_pem'])
            ->assertJsonPath('mail_password', '')
            ->assertJsonPath('mail_password_configured', true)
            ->assertJsonPath('vapid_configured', true);

        $this->postJson('/api/admin/settings/test-email', [
            'to_email' => 'bakery-owner@example.com',
        ])->assertStatus(200)->assertJsonPath('success', true);

        Mail::assertSent(NotificationAlertMail::class, function (NotificationAlertMail $mail) {
            return $mail->hasTo('bakery-owner@example.com');
        });
    }
}
