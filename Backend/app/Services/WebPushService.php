<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\CustomerDeviceToken;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class WebPushService
{
    /**
     * Get or auto-generate the VAPID P-256 keypair.
     *
     * @return array{public_key: string, private_key_pem: string, subject: string}
     */
    public static function getVapidConfig(): array
    {
        $publicKey = trim((string) env('VAPID_PUBLIC_KEY', ''));
        $privateKeyPem = trim((string) env('VAPID_PRIVATE_KEY_PEM', ''));
        $subject = trim((string) env('VAPID_SUBJECT', 'mailto:info@sweetbakes.com'));

        if ($publicKey === '' || $privateKeyPem === '') {
            try {
                if (Schema::hasTable('app_settings')) {
                    $storedPub = trim((string) AppSetting::get('vapid_public_key', ''));
                    $storedPriv = trim((string) AppSetting::get('vapid_private_key_pem', ''));
                    $storedSub = trim((string) AppSetting::get('business_email', ''));

                    if ($storedPub !== '' && $storedPriv !== '') {
                        $publicKey = $storedPub;
                        $privateKeyPem = $storedPriv;
                    }
                    if ($storedSub !== '' && filter_var($storedSub, FILTER_VALIDATE_EMAIL)) {
                        $subject = 'mailto:' . $storedSub;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Failed to read VAPID keys from AppSetting: ' . $e->getMessage());
            }
        }

        if ($publicKey === '' || $privateKeyPem === '') {
            $generated = self::generateVapidKeyPair();
            $publicKey = $generated['public_key'];
            $privateKeyPem = $generated['private_key_pem'];

            try {
                if (Schema::hasTable('app_settings')) {
                    AppSetting::updateOrCreate(['key' => 'vapid_public_key'], ['value' => $publicKey, 'group' => 'notifications']);
                    AppSetting::updateOrCreate(['key' => 'vapid_private_key_pem'], ['value' => $privateKeyPem, 'group' => 'notifications']);
                }
            } catch (\Throwable $e) {
                Log::warning('Failed to persist generated VAPID keys: ' . $e->getMessage());
            }
        }

        return [
            'public_key' => $publicKey,
            'private_key_pem' => $privateKeyPem,
            'subject' => $subject,
        ];
    }

    public static function getPublicKey(): string
    {
        return self::getVapidConfig()['public_key'];
    }

    /**
     * Generate a NIST P-256 (prime256v1) ECDSA VAPID keypair via native OpenSSL.
     */
    public static function generateVapidKeyPair(): array
    {
        $sslConfig = self::openSslOptions([
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ]);

        $key = openssl_pkey_new($sslConfig);

        if (!$key) {
            throw new \RuntimeException('OpenSSL failed to generate P-256 VAPID keypair.');
        }

        openssl_pkey_export($key, $privatePem, null, $sslConfig);
        $details = openssl_pkey_get_details($key);
        $x = str_pad($details['ec']['x'], 32, "\x00", STR_PAD_LEFT);
        $y = str_pad($details['ec']['y'], 32, "\x00", STR_PAD_LEFT);
        $uncompressedPub = "\x04" . $x . $y;

        return [
            'public_key' => self::base64UrlEncode($uncompressedPub),
            'private_key_pem' => $privatePem,
        ];
    }

    /**
     * Resolve valid OpenSSL config arguments across Windows (XAMPP/PHP) and Linux environments.
     */
    private static function openSslOptions(array $extra = []): array
    {
        $candidates = array_filter([
            getenv('OPENSSL_CONF') ?: null,
            dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'ssl' . DIRECTORY_SEPARATOR . 'openssl.cnf',
            'C:\\php\\extras\\ssl\\openssl.cnf',
            'C:\\xampp\\php\\extras\\ssl\\openssl.cnf',
            'C:\\xampp\\apache\\conf\\openssl.cnf',
            '/etc/ssl/openssl.cnf',
            '/usr/lib/ssl/openssl.cnf',
        ]);

        foreach ($candidates as $path) {
            if (is_file($path)) {
                $extra['config'] = $path;
                return $extra;
            }
        }

        // Fallback: write minimal OpenSSL config so EC key generation works even if OPENSSL_CONF is unset
        $fallbackPath = storage_path('app/openssl-ec.cnf');
        if (!is_file($fallbackPath)) {
            @file_put_contents($fallbackPath, "openssl_conf = openssl_init\n[openssl_init]\n[req]\ndistinguished_name = req_dn\n[req_dn]\n");
        }
        if (is_file($fallbackPath)) {
            $extra['config'] = $fallbackPath;
        }

        return $extra;
    }

    /**
     * Send a Web Push notification to all active web subscriptions belonging to a user.
     */
    public static function sendToUser(int $userId, array $payload): int
    {
        if (!Schema::hasTable('customer_device_tokens')) {
            return 0;
        }

        $subscriptions = CustomerDeviceToken::where('user_id', $userId)
            ->where('platform', 'web')
            ->whereNotNull('endpoint')
            ->whereNotNull('p256dh')
            ->whereNotNull('auth_token')
            ->get();

        $sent = 0;
        foreach ($subscriptions as $sub) {
            if (self::sendToSubscription($sub, $payload)) {
                $sent++;
            }
        }

        return $sent;
    }

    /**
     * Send a Web Push notification to branch staff web subscriptions (e.g. Sellers/Managers).
     */
    public static function sendToBranch(int $branchId, array $payload): int
    {
        if (!Schema::hasTable('customer_device_tokens')) {
            return 0;
        }

        $subscriptions = CustomerDeviceToken::where('branch_id', $branchId)
            ->where('platform', 'web')
            ->whereNotNull('endpoint')
            ->whereNotNull('p256dh')
            ->whereNotNull('auth_token')
            ->get();

        $sent = 0;
        foreach ($subscriptions as $sub) {
            if (self::sendToSubscription($sub, $payload)) {
                $sent++;
            }
        }

        return $sent;
    }

    /**
     * Encrypt and push payload to a single Web Push subscription per RFC 8291 (aes128gcm) + RFC 8292 (VAPID).
     */
    public static function sendToSubscription(CustomerDeviceToken $subscription, array $payload): bool
    {
        if ($subscription->platform !== 'web' || empty($subscription->endpoint) || empty($subscription->p256dh) || empty($subscription->auth_token)) {
            return false;
        }

        // Skip external network calls inside unit tests unless Http::fake() is active
        if (app()->runningUnitTests() && !self::isHttpFaked()) {
            return false;
        }

        try {
            $vapid = self::getVapidConfig();
            $parsed = parse_url($subscription->endpoint);
            if (!$parsed || empty($parsed['scheme']) || empty($parsed['host'])) {
                return false;
            }

            $audience = $parsed['scheme'] . '://' . $parsed['host'] . (isset($parsed['port']) ? ':' . $parsed['port'] : '');
            $jwt = self::createVapidJwt($audience, $vapid['subject'], $vapid['private_key_pem']);

            $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $encryptedBody = self::encryptPayload(
                $jsonPayload,
                $subscription->p256dh,
                $subscription->auth_token
            );

            $response = Http::timeout(4)
                ->withHeaders([
                    'TTL' => '86400',
                    'Urgency' => 'normal',
                    'Content-Encoding' => 'aes128gcm',
                    'Authorization' => 'vapid t=' . $jwt . ', k=' . $vapid['public_key'],
                ])
                ->withBody($encryptedBody, 'application/octet-stream')
                ->post($subscription->endpoint);

            if ($response->successful()) {
                $subscription->forceFill(['last_used_at' => now()])->save();
                return true;
            }

            // 404 or 410 indicates the browser push subscription is expired/unsubscribed
            if (in_array($response->status(), [404, 410], true)) {
                $subscription->delete();
            }

            Log::info('WebPush delivery returned HTTP ' . $response->status() . ' for token #' . $subscription->token_id);
            return false;
        } catch (\Throwable $e) {
            Log::warning('WebPush send error for token #' . $subscription->token_id . ': ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Encrypt payload string using RFC 8291 (aes128gcm).
     */
    public static function encryptPayload(string $plaintext, string $userPublicKeyB64, string $userAuthB64): string
    {
        $uaPublic = self::base64UrlDecode($userPublicKeyB64);
        $authSecret = self::base64UrlDecode($userAuthB64);

        if (strlen($uaPublic) !== 65 || $uaPublic[0] !== "\x04") {
            throw new \InvalidArgumentException('Invalid client P-256 public key.');
        }
        if (strlen($authSecret) !== 16) {
            throw new \InvalidArgumentException('Invalid client push auth secret.');
        }

        // Convert raw uncompressed EC point to SubjectPublicKeyInfo (SPKI) PEM
        $spkiPrefix = hex2bin('3059301306072a8648ce3d020106082a8648ce3d030107034200');
        $uaPem = "-----BEGIN PUBLIC KEY-----\n"
            . chunk_split(base64_encode($spkiPrefix . $uaPublic), 64, "\n")
            . "-----END PUBLIC KEY-----\n";

        $uaKey = openssl_pkey_get_public($uaPem);
        if (!$uaKey) {
            throw new \RuntimeException('Unable to parse client Web Push public key.');
        }

        // Ephemeral server P-256 keypair
        $asKey = openssl_pkey_new(self::openSslOptions([
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ]));
        if (!$asKey) {
            throw new \RuntimeException('OpenSSL failed to generate ephemeral P-256 key.');
        }
        $asDetails = openssl_pkey_get_details($asKey);
        $asPublic = "\x04"
            . str_pad($asDetails['ec']['x'], 32, "\x00", STR_PAD_LEFT)
            . str_pad($asDetails['ec']['y'], 32, "\x00", STR_PAD_LEFT);

        $sharedSecret = openssl_pkey_derive($uaKey, $asKey, 256);
        if ($sharedSecret === false) {
            throw new \RuntimeException('ECDH key derivation failed.');
        }

        $salt = random_bytes(16);

        // RFC 8291 Section 3.3 & 3.4 key schedule
        $keyInfo = "WebPush: info\x00" . $uaPublic . $asPublic;
        $ikm = hash_hkdf('sha256', $sharedSecret, 32, $keyInfo, $authSecret);
        $cek = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\x00", $salt);
        $nonce = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\x00", $salt);

        $tag = '';
        $ciphertext = openssl_encrypt($plaintext . "\x02", 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag, '', 16);
        if ($ciphertext === false) {
            throw new \RuntimeException('AES-128-GCM encryption failed.');
        }

        // aes128gcm header: salt (16) || rs (4, uint32BE=4096) || idlen (1=65) || keyid (65)
        $header = $salt . pack('N', 4096) . chr(65) . $asPublic;

        return $header . $ciphertext . $tag;
    }

    /**
     * Sign an ES256 VAPID JWT per RFC 8292.
     */
    public static function createVapidJwt(string $audience, string $subject, string $privateKeyPem): string
    {
        $header = self::base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'ES256']));
        $claims = self::base64UrlEncode(json_encode([
            'aud' => $audience,
            'exp' => time() + 43200,
            'sub' => $subject,
        ]));

        $signingInput = $header . '.' . $claims;
        if (!openssl_sign($signingInput, $derSignature, $privateKeyPem, OPENSSL_ALGO_SHA256)) {
            throw new \RuntimeException('Failed to sign VAPID JWT.');
        }

        $rawSignature = self::derToP1363($derSignature);
        return $signingInput . '.' . self::base64UrlEncode($rawSignature);
    }

    /**
     * Convert OpenSSL ASN.1 DER ECDSA signature into raw 64-byte IEEE P1363 (R || S) format.
     */
    private static function derToP1363(string $der): string
    {
        $offset = 2; // Skip 0x30 + seqLen
        if (ord($der[1]) & 0x80) {
            $offset += (ord($der[1]) & 0x7f);
        }

        // R integer
        $offset++; // 0x02
        $rLen = ord($der[$offset++]);
        $r = substr($der, $offset, $rLen);
        $offset += $rLen;

        // S integer
        $offset++; // 0x02
        $sLen = ord($der[$offset++]);
        $s = substr($der, $offset, $sLen);

        $r = ltrim($r, "\x00");
        $s = ltrim($s, "\x00");

        return str_pad($r, 32, "\x00", STR_PAD_LEFT) . str_pad($s, 32, "\x00", STR_PAD_LEFT);
    }

    private static function isHttpFaked(): bool
    {
        try {
            $factory = Http::getFacadeRoot();
            if (!$factory || !property_exists($factory, 'recording')) {
                return false;
            }
            $recordingProp = new \ReflectionProperty($factory, 'recording');
            if ($recordingProp->getValue($factory)) {
                return true;
            }
            $stubsProp = new \ReflectionProperty($factory, 'stubCallbacks');
            $stubs = $stubsProp->getValue($factory);
            return method_exists($stubs, 'isNotEmpty') ? $stubs->isNotEmpty() : !empty($stubs);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public static function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return (string) base64_decode(strtr($data, '-_', '+/'));
    }
}
