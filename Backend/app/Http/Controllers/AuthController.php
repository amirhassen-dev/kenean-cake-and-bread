<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Branch;
use App\Models\AuditLog;
use App\Services\MailConfigService;
use App\Services\SessionTimeoutService;
use App\Mail\EmailVerificationMail;
use App\Mail\PasswordResetMail;

class AuthController extends Controller
{
    private const OTP_EXPIRY_MINUTES = 10;
    private const OTP_MAX_ATTEMPTS = 5;
    private const OTP_RESEND_COOLDOWN_SECONDS = 60;
    private const OTP_WINDOW_MAX_SENDS = 5;
    private const OTP_WINDOW_MINUTES = 15;

    private function resolveAuthenticatedUser(Request $request): ?User
    {
        $user = $request->user() ?? $request->user('sanctum');
        if ($user instanceof User) {
            return $user;
        }
        $bearer = $request->bearerToken();
        if ($bearer) {
            $token = \Laravel\Sanctum\PersonalAccessToken::findToken($bearer);
            if ($token && $token->tokenable instanceof User) {
                return $token->tokenable;
            }
        }
        return null;
    }

    private function generateSecureOtp(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    private function matchesStoredSecret(string $plain, ?string $storedHash, ?string $legacyPlain = null): bool
    {
        if ($plain === '') {
            return false;
        }
        if ($storedHash && $storedHash !== 'VERIFIED' && $storedHash !== 'HASHED') {
            if (str_starts_with($storedHash, '$2y$') || str_starts_with($storedHash, '$2a$') || str_starts_with($storedHash, '$argon2')) {
                return Hash::check($plain, $storedHash);
            }
            if (strlen($storedHash) === 64 && ctype_xdigit($storedHash)) {
                return hash_equals($storedHash, hash('sha256', $plain));
            }
            if (hash_equals($storedHash, $plain)) {
                return true;
            }
        }
        if ($legacyPlain && $legacyPlain !== 'SENT' && $legacyPlain !== 'HASHED') {
            return hash_equals($legacyPlain, $plain);
        }
        return false;
    }

    private function enforceOtpSendLimits(string $purpose, string $email, Request $request, ?string $dbLastSentAt = null): ?\Illuminate\Http\JsonResponse
    {
        $emailKey = sha1(strtolower(trim($email)));
        $ipKey = sha1((string) ($request->ip() ?: 'unknown'));

        $cooldownCacheKey = "otp_last_sent:{$purpose}:{$emailKey}";
        $cachedLastSent = Cache::get($cooldownCacheKey);
        $lastSent = null;

        foreach ([$cachedLastSent, $dbLastSentAt] as $candidate) {
            if ($candidate) {
                try {
                    $parsed = Carbon::parse($candidate);
                    if (!$lastSent || $parsed->gt($lastSent)) {
                        $lastSent = $parsed;
                    }
                } catch (\Throwable $e) {
                }
            }
        }

        if ($lastSent) {
            $nextAllowed = $lastSent->copy()->addSeconds(self::OTP_RESEND_COOLDOWN_SECONDS);
            if (now()->lt($nextAllowed)) {
                $retryAfter = max(1, (int) ceil(now()->diffInSeconds($nextAllowed)));
                return response()->json([
                    'message' => "Please wait {$retryAfter} seconds before requesting another verification code.",
                    'retry_after' => $retryAfter,
                ], 429);
            }
        }

        $windowCutoff = now()->subMinutes(self::OTP_WINDOW_MINUTES);
        foreach (["otp_send_history:{$purpose}:email:{$emailKey}", "otp_send_history:{$purpose}:ip:{$ipKey}"] as $historyKey) {
            $history = Cache::get($historyKey, []);
            $recent = array_values(array_filter(is_array($history) ? $history : [], function ($ts) use ($windowCutoff) {
                try {
                    return Carbon::parse($ts)->gt($windowCutoff);
                } catch (\Throwable $e) {
                    return false;
                }
            }));
            if (count($recent) >= self::OTP_WINDOW_MAX_SENDS) {
                $oldest = Carbon::parse($recent[0]);
                $retryAfter = max(60, (int) ceil(now()->diffInSeconds($oldest->copy()->addMinutes(self::OTP_WINDOW_MINUTES))));
                return response()->json([
                    'message' => 'Too many code requests. Please wait before trying again.',
                    'retry_after' => $retryAfter,
                ], 429);
            }
        }

        return null;
    }

    private function markOtpSent(string $purpose, string $email, Request $request): void
    {
        $emailKey = sha1(strtolower(trim($email)));
        $ipKey = sha1((string) ($request->ip() ?: 'unknown'));
        $nowIso = now()->toIso8601String();
        $windowCutoff = now()->subMinutes(self::OTP_WINDOW_MINUTES);

        Cache::put("otp_last_sent:{$purpose}:{$emailKey}", $nowIso, now()->addMinutes(self::OTP_WINDOW_MINUTES));

        foreach (["otp_send_history:{$purpose}:email:{$emailKey}", "otp_send_history:{$purpose}:ip:{$ipKey}"] as $historyKey) {
            $history = Cache::get($historyKey, []);
            $recent = array_values(array_filter(is_array($history) ? $history : [], function ($ts) use ($windowCutoff) {
                try {
                    return Carbon::parse($ts)->gt($windowCutoff);
                } catch (\Throwable $e) {
                    return false;
                }
            }));
            $recent[] = $nowIso;
            Cache::put($historyKey, $recent, now()->addMinutes(self::OTP_WINDOW_MINUTES));
        }
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            AuditLog::create([
                'user_id' => $user?->user_id,
                'user_name' => $user ? ($user->full_name . ' (' . $user->role . ')') : 'Unknown (' . $validated['email'] . ')',
                'action' => 'Failed login attempt',
                'record' => $validated['email'],
                'entity_type' => 'Auth',
                'entity_id' => (string) ($user?->user_id ?? 0),
                'old_value' => '—',
                'new_value' => 'Invalid credentials',
                'created_at' => now(),
            ]);

            return response()->json([
                'message' => 'Invalid email or password',
            ], 401);
        }

        if ($user->status !== 'Active') {
            return response()->json([
                'message' => 'This account has been deactivated.',
            ], 403);
        }

        $token = SessionTimeoutService::issueToken($user);

        AuditLog::create([
            'user_id' => $user->user_id,
            'user_name' => $user->full_name . ' (' . $user->role . ')',
            'action' => 'Login',
            'record' => $user->role,
            'entity_type' => 'Auth',
            'entity_id' => (string) $user->user_id,
            'old_value' => '—',
            'new_value' => 'Success',
            'created_at' => now(),
        ]);

        return response()->json([
            'token' => $token,
            'user' => $user->load('branch'),
            'session_timeout_seconds' => SessionTimeoutService::INACTIVITY_SECONDS,
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'min:3',
                'max:25',
                'regex:/^[\p{L}\s]+$/u',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^(\+251[\s\-]?[79]\d{2}[\s\-]?\d{3}[\s\-]?\d{3}|0[79]\d{2}[\s\-]?\d{3}[\s\-]?\d{3}|\+251[79]\d{8}|0[79]\d{8})$/'
            ],
            'password' => 'required|string|min:6',
        ], [
            'full_name.required' => 'Full name is required.',
            'full_name.min' => 'Full name must be at least 3 characters.',
            'full_name.max' => 'Full name cannot exceed 25 characters.',
            'full_name.regex' => 'Full name must contain only letters and spaces (no numbers or special characters).',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'phone.regex' => 'Phone numbers must follow valid Ethiopian format: +251 9XX XXX XXX, +251 7XX XXX XXX, or 09XX XXX XXX.',
        ]);

        $user = User::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'Customer',
            'branch_id' => null,
            'status' => 'Active',
        ]);

        // Email ownership verification & guest linking check
        $verificationCode = $request->input('verification_code') ?? $request->input('code');
        $isVerified = false;

        if ($verificationCode && Schema::hasTable('email_verifications')) {
            $trimmedCode = preg_replace('/\s+/', '', (string) $verificationCode);
            $record = DB::table('email_verifications')
                ->whereRaw('LOWER(email) = ?', [strtolower($user->email)])
                ->where('expires_at', '>=', now())
                ->first();
            if ($record && $this->matchesStoredSecret($trimmedCode, $record->token ?? null, $record->code ?? null)) {
                $isVerified = true;
                DB::table('email_verifications')->whereRaw('LOWER(email) = ?', [strtolower($user->email)])->delete();
            }
        }

        if ($isVerified) {
            $user->email_verified_at = now();
            $user->save();
            $this->linkGuestHistory($user);
        } else {
            // Generate a random 6-digit verification OTP (stored plain while testing locally)
            $otp = $this->generateSecureOtp();
            if (Schema::hasTable('email_verifications')) {
                $payload = [
                    'code' => $otp,
                    'token' => $otp,
                    'expires_at' => now()->addMinutes(self::OTP_EXPIRY_MINUTES),
                    'updated_at' => now(),
                    'created_at' => now(),
                ];
                if (Schema::hasColumn('email_verifications', 'attempts')) {
                    $payload['attempts'] = 0;
                }
                if (Schema::hasColumn('email_verifications', 'last_sent_at')) {
                    $payload['last_sent_at'] = now();
                }
                DB::table('email_verifications')->updateOrInsert(
                    ['email' => strtolower($user->email)],
                    $payload
                );
            }
            $this->markOtpSent('email_verification', $user->email, $request);
            MailConfigService::send($user->email, new EmailVerificationMail($otp, $user->full_name, self::OTP_EXPIRY_MINUTES));
        }

        $token = SessionTimeoutService::issueToken($user);

        return response()->json([
            'token' => $token,
            'user' => $user->fresh(),
            'email_verification_required' => !$isVerified,
            'cooldown_seconds' => $isVerified ? 0 : self::OTP_RESEND_COOLDOWN_SECONDS,
            'expires_in_minutes' => self::OTP_EXPIRY_MINUTES,
            'session_timeout_seconds' => SessionTimeoutService::INACTIVITY_SECONDS,
        ], 201);
    }

    /**
     * Send email verification code (OTP) to user's email.
     * POST /api/auth/send-verification-code
     */
    public function sendEmailVerification(Request $request)
    {
        $currentUser = $this->resolveAuthenticatedUser($request);
        $rawEmail = $request->input('email') ?: ($currentUser?->email ?? '');
        $email = strtolower(trim((string) $rawEmail));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            return response()->json([
                'message' => 'A valid email address is required.',
                'errors' => ['email' => ['A valid email address is required.']],
            ], 422);
        }

        if ($currentUser && strcasecmp($currentUser->email, $email) === 0 && $currentUser->email_verified_at !== null) {
            return response()->json([
                'message' => 'Your email address is already verified.',
                'already_verified' => true,
            ], 200);
        }

        $existingRow = Schema::hasTable('email_verifications')
            ? DB::table('email_verifications')->whereRaw('LOWER(email) = ?', [$email])->first()
            : null;

        if ($limitResponse = $this->enforceOtpSendLimits('email_verification', $email, $request, $existingRow?->last_sent_at ?? null)) {
            return $limitResponse;
        }

        $recipientUser = ($currentUser && strcasecmp($currentUser->email, $email) === 0)
            ? $currentUser
            : User::whereRaw('LOWER(email) = ?', [$email])->first();

        // Only issue & dispatch OTP if an active unverified account exists (or explicit verification context)
        if ($recipientUser && $recipientUser->email_verified_at === null) {
            $otp = $this->generateSecureOtp();

            $payload = [
                'code' => $otp,
                'token' => $otp,
                'expires_at' => now()->addMinutes(self::OTP_EXPIRY_MINUTES),
                'updated_at' => now(),
                'created_at' => now(),
            ];
            if (Schema::hasColumn('email_verifications', 'attempts')) {
                $payload['attempts'] = 0;
            }
            if (Schema::hasColumn('email_verifications', 'last_sent_at')) {
                $payload['last_sent_at'] = now();
            }

            DB::table('email_verifications')->updateOrInsert(
                ['email' => $email],
                $payload
            );

            MailConfigService::send($email, new EmailVerificationMail($otp, $recipientUser->full_name, self::OTP_EXPIRY_MINUTES));
        }

        $this->markOtpSent('email_verification', $email, $request);

        return response()->json([
            'message' => 'Verification code sent to your email address. Please check your inbox.',
            'cooldown_seconds' => self::OTP_RESEND_COOLDOWN_SECONDS,
            'expires_in_minutes' => self::OTP_EXPIRY_MINUTES,
        ], 200);
    }

    /**
     * Verify email ownership using 6-digit OTP and link historical guest records.
     * POST /api/auth/verify-email
     */
    public function verifyEmail(Request $request)
    {
        if (!$request->has('code') && $request->has('otp')) {
            $request->merge(['code' => $request->input('otp')]);
        }

        $validated = $request->validate([
            'email' => 'nullable|email|max:150',
            'code' => 'required|string|max:20',
        ]);

        $currentUser = $this->resolveAuthenticatedUser($request);
        $email = strtolower(trim($validated['email'] ?? ($currentUser?->email ?? '')));

        if (empty($email)) {
            return response()->json(['message' => 'Email address is required.'], 422);
        }

        $trimmedCode = preg_replace('/\s+/', '', trim($validated['code']));
        $verification = DB::table('email_verifications')
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if (!$verification) {
            return response()->json([
                'message' => 'No active verification code found. Please request a new code.',
            ], 422);
        }

        if (Carbon::parse($verification->expires_at)->isPast()) {
            DB::table('email_verifications')->whereRaw('LOWER(email) = ?', [$email])->delete();
            return response()->json([
                'message' => 'Your verification code has expired. Please request a new code.',
            ], 422);
        }

        $attemptCacheKey = "otp_attempts:email_verification:" . sha1($email . '|' . ($verification->id ?? $verification->created_at ?? ''));
        $currentAttempts = max((int) ($verification->attempts ?? 0), (int) Cache::get($attemptCacheKey, 0));

        if ($currentAttempts >= self::OTP_MAX_ATTEMPTS) {
            DB::table('email_verifications')->whereRaw('LOWER(email) = ?', [$email])->delete();
            Cache::forget($attemptCacheKey);
            return response()->json([
                'message' => 'Too many incorrect verification attempts. Please request a new code.',
            ], 429);
        }

        if (!$this->matchesStoredSecret($trimmedCode, $verification->token ?? null, $verification->code ?? null)) {
            $newAttempts = $currentAttempts + 1;
            Cache::put($attemptCacheKey, $newAttempts, now()->addMinutes(self::OTP_EXPIRY_MINUTES));

            if ($newAttempts >= self::OTP_MAX_ATTEMPTS) {
                DB::table('email_verifications')->whereRaw('LOWER(email) = ?', [$email])->delete();
                Cache::forget($attemptCacheKey);
                return response()->json([
                    'message' => 'Too many incorrect verification attempts. For your security, this code has been invalidated. Please request a new code.',
                    'attempts_remaining' => 0,
                ], 429);
            }

            if (Schema::hasColumn('email_verifications', 'attempts')) {
                DB::table('email_verifications')
                    ->whereRaw('LOWER(email) = ?', [$email])
                    ->update(['attempts' => $newAttempts]);
            }

            $remaining = self::OTP_MAX_ATTEMPTS - $newAttempts;
            return response()->json([
                'message' => "Incorrect verification code. {$remaining} attempt(s) remaining.",
                'attempts_remaining' => $remaining,
            ], 422);
        }

        // Single-use invalidation
        DB::table('email_verifications')->whereRaw('LOWER(email) = ?', [$email])->delete();
        Cache::forget($attemptCacheKey);

        $user = ($currentUser && strcasecmp($currentUser->email, $email) === 0)
            ? $currentUser
            : User::whereRaw('LOWER(email) = ?', [$email])->first();
        if (!$user) {
            return response()->json(['message' => 'No account found with this email address.'], 404);
        }

        $user->email_verified_at = now();
        $user->save();

        $linkedStats = $this->linkGuestHistory($user);

        AuditLog::create([
            'user_id' => $user->user_id,
            'user_name' => $user->full_name . ' (' . $user->role . ')',
            'action' => 'Email verified via OTP',
            'record' => $user->email,
            'entity_type' => 'Auth',
            'entity_id' => (string) $user->user_id,
            'old_value' => 'Unverified',
            'new_value' => 'Verified',
            'created_at' => now(),
        ]);

        return response()->json([
            'message' => 'Email address verified successfully!',
            'user' => $user->fresh()->load('branch'),
            'linked_orders' => $linkedStats['orders'],
            'linked_custom_cakes' => $linkedStats['custom_cakes'],
        ], 200);
    }

    /**
     * Link historical guest orders and custom cake requests to verified customer account.
     * Strict Rule: Only runs when user->email_verified_at is verified.
     */
    public function linkGuestHistory(User $user): array
    {
        // Strict Security Guard: Only link if email ownership is verified
        if (!$user->email_verified_at) {
            return ['orders' => 0, 'custom_cakes' => 0];
        }

        $email = strtolower(trim($user->email));

        // 1. Link historical guest orders matching customer_email
        // Prevent duplicate linking or taking over another real registered customer's records:
        // only link if current user is guest_% or customer_% or cake_% or null
        $linkedOrders = \App\Models\Order::whereRaw('LOWER(customer_email) = ?', [$email])
            ->where(function ($q) use ($user) {
                $q->where('user_id', '!=', $user->user_id)
                  ->whereHas('user', function ($uq) {
                      $uq->where('email', 'like', 'guest_%@sweetbakes.local')
                         ->orWhere('email', 'like', 'customer_%@sweetbakes.local')
                         ->orWhere('email', 'like', 'cake_%@sweetbakes.local');
                  })->orWhereNull('user_id');
            })
            ->update(['user_id' => $user->user_id]);

        // 2. Link historical guest custom cake requests matching customer_email
        $linkedCakes = \App\Models\CustomCakeRequest::whereRaw('LOWER(customer_email) = ?', [$email])
            ->where(function ($q) use ($user) {
                $q->where('user_id', '!=', $user->user_id)
                  ->whereHas('user', function ($uq) {
                      $uq->where('email', 'like', 'guest_%@sweetbakes.local')
                         ->orWhere('email', 'like', 'customer_%@sweetbakes.local')
                         ->orWhere('email', 'like', 'cake_%@sweetbakes.local');
                  })->orWhereNull('user_id');
            })
            ->update(['user_id' => $user->user_id]);

        // 3. Backwards compatibility: Also link historical records where phone matches and customer_email is null/empty
        if (!empty($user->phone)) {
            $phoneLinkedOrders = \App\Models\Order::where('customer_phone', $user->phone)
                ->where(function ($q) {
                    $q->whereNull('customer_email')->orWhere('customer_email', '');
                })
                ->where('user_id', '!=', $user->user_id)
                ->whereHas('user', function ($uq) {
                    $uq->where('email', 'like', 'guest_%@sweetbakes.local')
                       ->orWhere('email', 'like', 'customer_%@sweetbakes.local');
                })
                ->update(['user_id' => $user->user_id]);

            $phoneLinkedCakes = \App\Models\CustomCakeRequest::where('customer_phone', $user->phone)
                ->where(function ($q) {
                    $q->whereNull('customer_email')->orWhere('customer_email', '');
                })
                ->where('user_id', '!=', $user->user_id)
                ->whereHas('user', function ($uq) {
                    $uq->where('email', 'like', 'guest_%@sweetbakes.local')
                       ->orWhere('email', 'like', 'customer_%@sweetbakes.local');
                })
                ->update(['user_id' => $user->user_id]);

            $linkedOrders += $phoneLinkedOrders;
            $linkedCakes += $phoneLinkedCakes;
        }

        if ($linkedOrders > 0 || $linkedCakes > 0) {
            \App\Models\AuditLog::create([
                'user_id' => $user->user_id,
                'user_name' => $user->full_name . ' (' . $user->role . ')',
                'action' => 'Guest order linking',
                'record' => $user->email,
                'entity_type' => 'User',
                'entity_id' => (string) $user->user_id,
                'new_value' => "Linked {$linkedOrders} historical orders and {$linkedCakes} custom cake requests",
                'created_at' => now(),
            ]);
        }

        return ['orders' => $linkedOrders, 'custom_cakes' => $linkedCakes];
    }

    public function user(Request $request)
    {
        $user = $request->user();
        if ($user && $user->status !== 'Active') {
            if (method_exists($user, 'currentAccessToken') && $user->currentAccessToken()) {
                $user->currentAccessToken()->delete();
            }
            return response()->json(['message' => 'Account is inactive or suspended. Please contact the Super Admin.'], 403);
        }
        return response()->json($user ? $user->load('branch') : null);
    }

    public function keepAlive(Request $request)
    {
        $user = $this->resolveAuthenticatedUser($request);
        if (!$user) {
            return SessionTimeoutService::expiredResponse();
        }

        $token = $user->currentAccessToken();
        if ($token instanceof \Laravel\Sanctum\PersonalAccessToken) {
            SessionTimeoutService::touchToken($token, true);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Session extended.',
            'expires_in_seconds' => SessionTimeoutService::INACTIVITY_SECONDS,
            'expires_at' => now()->addMinutes(SessionTimeoutService::INACTIVITY_MINUTES)->toIso8601String(),
        ]);
    }

    public function logout(Request $request)
    {
        $bearer = $request->bearerToken();
        if ($bearer) {
            \Laravel\Sanctum\PersonalAccessToken::findToken($bearer)?->delete();
        }

        if ($request->user() && method_exists($request->user(), 'currentAccessToken') && $request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        return response()->json(['message' => 'Logged out successfully']);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Branch Managers and users cannot change their account status or role via profile endpoint
        if ($request->has('status') || $request->has('employment_status') || $request->has('role')) {
            if ($user->role !== 'Super Admin') {
                return response()->json([
                    'message' => 'Access denied: You cannot modify account status or role via profile update. Account status is controlled by administrators.'
                ], 403);
            }
        }

        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'avatar_url' => 'nullable|string|max:500',
            'phone' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^(\+251[\s\-]?[79]\d{2}[\s\-]?\d{3}[\s\-]?\d{3}|0[79]\d{2}[\s\-]?\d{3}[\s\-]?\d{3}|\+251[79]\d{8}|0[79]\d{8})$/'
            ],
        ], [
            'phone.regex' => 'Phone numbers must follow valid Ethiopian format: +251 9XX XXX XXX, +251 7XX XXX XXX, or 09XX XXX XXX.',
        ]);

        $oldName = $user->full_name;
        $user->full_name = $validated['full_name'];
        if (array_key_exists('phone', $validated)) {
            $user->phone = $validated['phone'];
        }
        if (array_key_exists('avatar_url', $validated)) {
            $user->avatar_url = $validated['avatar_url'];
        }
        $user->save();

        AuditLog::create([
            'user_id' => $user->user_id,
            'user_name' => $user->full_name . ' (' . $user->role . ')',
            'action' => 'Profile updated',
            'record' => $user->email,
            'entity_type' => 'User',
            'entity_id' => (string) $user->user_id,
            'old_value' => $oldName,
            'new_value' => $user->full_name,
            'created_at' => now(),
        ]);

        return response()->json([
            'message' => 'Profile details updated successfully.',
            'user' => $user->fresh()->load('branch'),
        ]);
    }

    public function changePassword(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $validated = $request->validate([
            'current_password' => 'nullable|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!empty($validated['current_password'])) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return response()->json([
                    'message' => 'The provided current password does not match our records.',
                    'errors' => ['current_password' => ['Incorrect current password.']],
                ], 422);
            }
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        AuditLog::create([
            'user_id' => $user->user_id,
            'user_name' => $user->full_name . ' (' . $user->role . ')',
            'action' => 'Password changed',
            'record' => $user->email,
            'entity_type' => 'User',
            'entity_id' => (string) $user->user_id,
            'old_value' => '—',
            'new_value' => 'Password securely updated',
            'created_at' => now(),
        ]);

        return response()->json([
            'message' => 'Your password has been changed successfully.',
        ]);
    }

    /**
     * Upload and update user profile photo.
     * POST /api/auth/profile-photo
     */
    public function uploadProfilePhoto(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $photoFile = null;
        if ($request->hasFile('photo')) {
            $photoFile = $request->file('photo');
        } elseif ($request->hasFile('avatar')) {
            $photoFile = $request->file('avatar');
        } elseif ($request->hasFile('image')) {
            $photoFile = $request->file('image');
        } elseif ($request->hasFile('file')) {
            $photoFile = $request->file('file');
        }

        $avatarUrl = null;

        if ($photoFile) {
            $request->validate([
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
                'file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            ]);

            $uploadDir = public_path('uploads/avatars');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Remove old local avatar if present
            if ($user->avatar_url && str_starts_with($user->avatar_url, '/uploads/avatars/')) {
                $oldFile = public_path(ltrim($user->avatar_url, '/'));
                if (file_exists($oldFile)) {
                    @unlink($oldFile);
                }
            }

            $ext = $photoFile->getClientOriginalExtension() ?: 'jpg';
            $fileName = 'avatar_' . $user->user_id . '_' . time() . '_' . substr(bin2hex(random_bytes(4)), 0, 8) . '.' . $ext;
            $photoFile->move($uploadDir, $fileName);
            $avatarUrl = '/uploads/avatars/' . $fileName;
        } elseif ($request->filled('avatar_url') || $request->filled('photo')) {
            // Support direct URL or base64 data string
            $rawInput = $request->input('avatar_url') ?: $request->input('photo');
            if (preg_match('/^data:image\/(\w+);base64,/', $rawInput, $type)) {
                $uploadDir = public_path('uploads/avatars');
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $data = substr($rawInput, strpos($rawInput, ',') + 1);
                $decoded = base64_decode($data);
                if ($decoded === false) {
                    return response()->json(['message' => 'Invalid base64 image data.'], 422);
                }
                $ext = strtolower($type[1]);
                $fileName = 'avatar_' . $user->user_id . '_' . time() . '_' . substr(bin2hex(random_bytes(4)), 0, 8) . '.' . $ext;
                file_put_contents($uploadDir . '/' . $fileName, $decoded);
                $avatarUrl = '/uploads/avatars/' . $fileName;
            } else {
                $avatarUrl = $rawInput;
            }
        } else {
            return response()->json(['message' => 'No photo image was provided for upload.'], 422);
        }

        $oldAvatar = $user->avatar_url;
        $user->avatar_url = $avatarUrl;
        $user->save();

        AuditLog::create([
            'user_id' => $user->user_id,
            'user_name' => $user->full_name . ' (' . $user->role . ')',
            'action' => 'Profile photo updated',
            'record' => $user->email,
            'entity_type' => 'User',
            'entity_id' => (string) $user->user_id,
            'old_value' => $oldAvatar ?: '—',
            'new_value' => $avatarUrl,
            'created_at' => now(),
        ]);

        return response()->json([
            'message' => 'Profile photo updated successfully.',
            'avatar_url' => $avatarUrl,
            'user' => $user->fresh()->load('branch'),
        ], 200);
    }

    /**
     * Remove user profile photo.
     * DELETE /api/auth/profile-photo
     */
    public function deleteProfilePhoto(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if ($user->avatar_url && str_starts_with($user->avatar_url, '/uploads/avatars/')) {
            $oldFile = public_path(ltrim($user->avatar_url, '/'));
            if (file_exists($oldFile)) {
                @unlink($oldFile);
            }
        }

        $oldAvatar = $user->avatar_url;
        $user->avatar_url = null;
        $user->save();

        AuditLog::create([
            'user_id' => $user->user_id,
            'user_name' => $user->full_name . ' (' . $user->role . ')',
            'action' => 'Profile photo removed',
            'record' => $user->email,
            'entity_type' => 'User',
            'entity_id' => (string) $user->user_id,
            'old_value' => $oldAvatar ?: '—',
            'new_value' => 'None',
            'created_at' => now(),
        ]);

        return response()->json([
            'message' => 'Profile photo removed successfully.',
            'user' => $user->fresh()->load('branch'),
        ], 200);
    }

    // Role switcher helper for authenticated Super Admin persona simulation
    public function switchRole(Request $request)
    {
        $currentUser = $request->user();
        if (!$currentUser) {
            $tokenString = $request->bearerToken();
            if ($tokenString) {
                $token = \Laravel\Sanctum\PersonalAccessToken::findToken($tokenString);
                $currentUser = $token?->tokenable;
            }
        }
        if (!$currentUser || $currentUser->role !== 'Super Admin' || $currentUser->status !== 'Active') {
            return response()->json(['message' => 'Unauthorized persona simulation.'], 403);
        }

        $validated = $request->validate([
            'role' => 'required|string',
            'branch_code' => 'nullable|string',
        ]);

        $query = User::where('role', $validated['role']);
        if (!empty($validated['branch_code'])) {
            $branch = Branch::where('branch_code', $validated['branch_code'])->first();
            if ($branch) {
                $query->where('branch_id', $branch->branch_id);
            }
        }

        $user = $query->first();

        if (!$user) {
            // fallback to first of that role
            $user = User::where('role', $validated['role'])->first();
        }

        if (!$user) {
            return response()->json(['message' => 'Role user not found'], 404);
        }

        $token = SessionTimeoutService::issueToken($user);

        return response()->json([
            'token' => $token,
            'user' => $user->load('branch'),
            'session_timeout_seconds' => SessionTimeoutService::INACTIVITY_SECONDS,
        ]);
    }

    public function listUsers()
    {
        $users = User::with('branch')->get();
        return response()->json($users);
    }

    public function forgotPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $email = strtolower(trim($validated['email']));

        $latestRow = DB::table('password_reset_tokens')
            ->whereRaw('LOWER(email) = ?', [$email])
            ->whereNull('used_at')
            ->orderByDesc('token_id')
            ->first();

        if ($limitResponse = $this->enforceOtpSendLimits('password_reset', $email, $request, $latestRow?->last_sent_at ?? null)) {
            return $limitResponse;
        }

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        // Anti-enumeration: identical 200 response whether email exists or not;
        // OTP is stored plain right now for local testing (never returned in HTTP responses).
        if ($user && $user->status === 'Active') {
            $otp = $this->generateSecureOtp();
            $expiresAt = now()->addMinutes(self::OTP_EXPIRY_MINUTES);

            DB::table('password_reset_tokens')
                ->whereRaw('LOWER(email) = ?', [$email])
                ->whereNull('used_at')
                ->delete();

            $insertPayload = [
                'user_id' => $user->user_id,
                'email' => $user->email,
                'token' => $otp,
                'token_hash' => $otp,
                'expires_at' => $expiresAt,
                'created_at' => now(),
            ];
            if (Schema::hasColumn('password_reset_tokens', 'attempts')) {
                $insertPayload['attempts'] = 0;
            }
            if (Schema::hasColumn('password_reset_tokens', 'last_sent_at')) {
                $insertPayload['last_sent_at'] = now();
            }

            DB::table('password_reset_tokens')->insert($insertPayload);

            MailConfigService::send($user->email, new PasswordResetMail($user, $otp, $expiresAt, self::OTP_EXPIRY_MINUTES));

            AuditLog::create([
                'user_id' => $user->user_id,
                'user_name' => $user->full_name . ' (' . $user->role . ')',
                'action' => 'Password reset OTP requested',
                'record' => $user->email,
                'entity_type' => 'Auth',
                'entity_id' => (string) $user->user_id,
                'old_value' => 'Active',
                'new_value' => '6-digit OTP Emailed (Expires in ' . self::OTP_EXPIRY_MINUTES . ' mins)',
                'created_at' => now(),
            ]);
        }

        $this->markOtpSent('password_reset', $email, $request);

        return response()->json([
            'message' => 'If an account matches that email address, a 6-digit password reset code has been sent to your inbox.',
            'cooldown_seconds' => self::OTP_RESEND_COOLDOWN_SECONDS,
            'expires_in_minutes' => self::OTP_EXPIRY_MINUTES,
        ], 200);
    }

    /**
     * Step 2 of Forgot Password: verify 6-digit OTP before allowing password creation.
     * POST /api/auth/verify-reset-otp
     */
    public function verifyResetOtp(Request $request)
    {
        if (!$request->has('otp') && $request->has('code')) {
            $request->merge(['otp' => $request->input('code')]);
        }

        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'otp' => 'required|string|max:20',
        ]);

        $email = strtolower(trim($validated['email']));
        $otp = preg_replace('/\s+/', '', trim($validated['otp']));

        $query = DB::table('password_reset_tokens')
            ->whereRaw('LOWER(email) = ?', [$email])
            ->whereNull('used_at')
            ->orderByDesc('token_id');

        if (Schema::hasColumn('password_reset_tokens', 'verified_at')) {
            $query->whereNull('verified_at');
        }

        $resetRecord = $query->first();

        if (!$resetRecord) {
            return response()->json([
                'message' => 'Invalid or expired OTP code. Please request a new reset code.',
            ], 422);
        }

        if (Carbon::parse($resetRecord->expires_at)->isPast()) {
            DB::table('password_reset_tokens')
                ->where('token_id', $resetRecord->token_id)
                ->update(['used_at' => now()]);
            return response()->json([
                'message' => 'This OTP code has expired. Please request a new code.',
            ], 422);
        }

        $attemptCacheKey = "otp_attempts:password_reset:" . sha1($email . '|' . $resetRecord->token_id);
        $currentAttempts = max((int) ($resetRecord->attempts ?? 0), (int) Cache::get($attemptCacheKey, 0));

        if ($currentAttempts >= self::OTP_MAX_ATTEMPTS) {
            DB::table('password_reset_tokens')
                ->where('token_id', $resetRecord->token_id)
                ->update(['used_at' => now()]);
            Cache::forget($attemptCacheKey);
            return response()->json([
                'message' => 'Too many incorrect OTP attempts. Please request a new code.',
            ], 429);
        }

        $storedSecret = $resetRecord->token_hash ?: $resetRecord->token;
        if (!$this->matchesStoredSecret($otp, $storedSecret)) {
            $newAttempts = $currentAttempts + 1;
            Cache::put($attemptCacheKey, $newAttempts, now()->addMinutes(self::OTP_EXPIRY_MINUTES));

            if ($newAttempts >= self::OTP_MAX_ATTEMPTS) {
                $updateLock = ['used_at' => now()];
                if (Schema::hasColumn('password_reset_tokens', 'attempts')) {
                    $updateLock['attempts'] = $newAttempts;
                }
                DB::table('password_reset_tokens')
                    ->where('token_id', $resetRecord->token_id)
                    ->update($updateLock);
                Cache::forget($attemptCacheKey);

                return response()->json([
                    'message' => 'Too many incorrect OTP attempts. For your security, this code has been invalidated. Please request a new code.',
                    'attempts_remaining' => 0,
                ], 429);
            }

            if (Schema::hasColumn('password_reset_tokens', 'attempts')) {
                DB::table('password_reset_tokens')
                    ->where('token_id', $resetRecord->token_id)
                    ->update(['attempts' => $newAttempts]);
            }

            $remaining = self::OTP_MAX_ATTEMPTS - $newAttempts;
            return response()->json([
                'message' => "Incorrect OTP code. {$remaining} attempt(s) remaining.",
                'attempts_remaining' => $remaining,
            ], 422);
        }

        // OTP valid: invalidate the OTP itself and issue a short-lived single-use reset authorization token
        $resetGrantToken = bin2hex(random_bytes(24));
        $updatePayload = [
            'token' => 'VERIFIED',
            'token_hash' => 'VERIFIED',
            'expires_at' => now()->addMinutes(self::OTP_EXPIRY_MINUTES),
        ];
        if (Schema::hasColumn('password_reset_tokens', 'verified_at')) {
            $updatePayload['verified_at'] = now();
        }
        if (Schema::hasColumn('password_reset_tokens', 'verified_token_hash')) {
            $updatePayload['verified_token_hash'] = hash('sha256', $resetGrantToken);
        }

        DB::table('password_reset_tokens')
            ->where('token_id', $resetRecord->token_id)
            ->update($updatePayload);
        Cache::forget($attemptCacheKey);

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
        if ($user) {
            AuditLog::create([
                'user_id' => $user->user_id,
                'user_name' => $user->full_name . ' (' . $user->role . ')',
                'action' => 'Password reset OTP verified',
                'record' => $user->email,
                'entity_type' => 'Auth',
                'entity_id' => (string) $user->user_id,
                'old_value' => 'OTP Pending',
                'new_value' => 'OTP Verified',
                'created_at' => now(),
            ]);
        }

        return response()->json([
            'message' => 'OTP verified. Please create and confirm your new password.',
            'reset_token' => $resetGrantToken,
        ], 200);
    }

    public function resetPassword(Request $request)
    {
        if (!$request->has('reset_token') && $request->has('token')) {
            $request->merge(['reset_token' => $request->input('token')]);
        }

        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'reset_token' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $email = strtolower(trim($validated['email']));
        $providedSecret = preg_replace('/\s+/', '', trim($validated['reset_token']));
        $providedGrantHash = hash('sha256', $providedSecret);

        $resetRecord = DB::table('password_reset_tokens')
            ->whereRaw('LOWER(email) = ?', [$email])
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->orderByDesc('token_id')
            ->first();

        if (!$resetRecord) {
            return response()->json([
                'message' => 'Your reset session has expired or is invalid. Please request a new OTP.',
            ], 422);
        }

        // Strict verification: require either verified grant token from verifyResetOtp OR valid unverified OTP
        $authorized = false;
        if (!empty($resetRecord->verified_at) && !empty($resetRecord->verified_token_hash)) {
            $authorized = hash_equals($resetRecord->verified_token_hash, $providedGrantHash);
        } elseif (($resetRecord->attempts ?? 0) < self::OTP_MAX_ATTEMPTS) {
            $authorized = $this->matchesStoredSecret($providedSecret, $resetRecord->token_hash ?: $resetRecord->token);
        }

        if (!$authorized) {
            return response()->json([
                'message' => 'OTP verification is invalid or expired. Please request a new reset code.',
            ], 422);
        }

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
        if (!$user || $user->status !== 'Active') {
            return response()->json([
                'message' => 'Unable to reset password for this account.',
            ], 422);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        // Mark token as used, clear secrets, and revoke all existing API sessions
        $usedUpdate = ['used_at' => now()];
        if (Schema::hasColumn('password_reset_tokens', 'verified_token_hash')) {
            $usedUpdate['verified_token_hash'] = null;
        }
        DB::table('password_reset_tokens')
            ->where('token_id', $resetRecord->token_id)
            ->update($usedUpdate);

        $user->tokens()->delete();

        $emailKey = sha1($email);
        Cache::forget("otp_last_sent:password_reset:{$emailKey}");

        AuditLog::create([
            'user_id' => $user->user_id,
            'user_name' => $user->full_name . ' (' . $user->role . ')',
            'action' => 'Password reset completed',
            'record' => $user->email,
            'entity_type' => 'Auth',
            'entity_id' => (string) $user->user_id,
            'old_value' => 'OTP Verified',
            'new_value' => 'Password Updated',
            'created_at' => now(),
        ]);

        return response()->json([
            'message' => 'Your password has been successfully reset. You may now log in with your new password.',
        ], 200);
    }
}
