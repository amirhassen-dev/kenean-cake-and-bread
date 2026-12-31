<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\PersonalAccessToken;

class SessionTimeoutService
{
    public const INACTIVITY_MINUTES = 10;
    public const INACTIVITY_SECONDS = 600;
    public const EXPIRED_MESSAGE = 'Your session has expired due to inactivity. Please log in again.';
    public const EXPIRED_CODE = 'SESSION_EXPIRED_INACTIVITY';

    /**
     * Issue a Sanctum token initialized with the 10-minute inactivity window.
     */
    public static function issueToken(User $user, string $name = 'auth_token'): string
    {
        return $user->createToken($name, ['*'], now()->addMinutes(self::INACTIVITY_MINUTES))->plainTextToken;
    }

    /**
     * Background polling / realtime stream calls must NOT extend an idle user's session.
     */
    public static function isBackgroundRequest(Request $request): bool
    {
        if ($request->headers->get('X-Background-Poll') === '1') {
            return true;
        }
        return $request->is('api/realtime/sync', 'api/realtime/stream');
    }

    /**
     * Resolve and enforce inactivity timeout on incoming Sanctum Bearer token.
     *
     * @return array{token: ?PersonalAccessToken, user: ?User, expired: bool}
     */
    public static function resolveAndEnforceToken(Request $request, ?string $rawToken = null): array
    {
        $bearer = $rawToken ?: ($request->bearerToken() ?: $request->query('token'));
        if (!$bearer) {
            return ['token' => null, 'user' => null, 'expired' => false];
        }

        $token = PersonalAccessToken::findToken($bearer);
        if (!$token || !$token->tokenable || !($token->tokenable instanceof User)) {
            return ['token' => null, 'user' => null, 'expired' => false];
        }

        if (self::isTokenExpiredByInactivity($token)) {
            $tokenId = $token->id;
            $token->delete();
            Cache::forget("pat_last_active:{$tokenId}");
            $request->attributes->set('session_expired_inactivity', true);

            return ['token' => null, 'user' => null, 'expired' => true];
        }

        if (!self::isBackgroundRequest($request)) {
            self::touchToken($token);
        }

        $user = $token->tokenable;
        $user->withAccessToken($token);

        return ['token' => $token, 'user' => $user, 'expired' => false];
    }

    public static function isTokenExpiredByInactivity(PersonalAccessToken $token): bool
    {
        if ($token->expires_at !== null) {
            return Carbon::parse($token->expires_at)->lte(now());
        }

        $cached = Cache::get("pat_last_active:{$token->id}");
        $lastActive = $cached
            ? Carbon::parse($cached)
            : ($token->last_used_at
                ? Carbon::parse($token->last_used_at)
                : ($token->created_at ? Carbon::parse($token->created_at) : now()));

        return $lastActive->copy()->addMinutes(self::INACTIVITY_MINUTES)->lte(now());
    }

    public static function touchToken(PersonalAccessToken $token, bool $force = false): void
    {
        $newExpiresAt = now()->addMinutes(self::INACTIVITY_MINUTES);

        if ($force || $token->expires_at === null || Carbon::parse($token->expires_at)->lt($newExpiresAt->copy()->subSeconds(3))) {
            $token->forceFill([
                'expires_at' => $newExpiresAt,
            ])->save();
        }

        Cache::put("pat_last_active:{$token->id}", now()->toIso8601String(), $newExpiresAt);
    }

    public static function expiredResponse(): JsonResponse
    {
        return response()->json([
            'message' => self::EXPIRED_MESSAGE,
            'code' => self::EXPIRED_CODE,
        ], 401);
    }
}

