<?php

namespace App\Http\Middleware;

use App\Services\SessionTimeoutService;
use Closure;
use Illuminate\Http\Request;

class AuthenticateBearerToken
{
    /**
     * Resolve Sanctum bearer token and enforce the 10-minute inactivity timeout.
     */
    public function handle(Request $request, Closure $next)
    {
        $rawToken = $request->bearerToken() ?: ($request->is('api/realtime/stream') ? $request->query('token') : null);

        if ($rawToken) {
            $resolved = SessionTimeoutService::resolveAndEnforceToken($request, $rawToken);

            if ($resolved['expired']) {
                if (method_exists(auth(), 'forgetGuards')) {
                    auth()->forgetGuards();
                }

                // Force immediate 401 on any protected endpoint or background poll carrying an expired token
                $isGuestOnlyPublic = $request->is(
                    'api/health',
                    'api/auth/login',
                    'api/auth/register',
                    'api/auth/forgot-password',
                    'api/auth/verify-reset-otp',
                    'api/auth/reset-password',
                    'api/branches*',
                    'api/categories*',
                    'api/products*',
                    'api/catalog/*',
                    'api/reviews/*',
                    'api/business-info',
                    'api/banners',
                    'api/promotions/*'
                );

                if (!$isGuestOnlyPublic) {
                    return SessionTimeoutService::expiredResponse();
                }
            } elseif ($resolved['user']) {
                $user = $resolved['user'];
                $request->setUserResolver(fn () => $user);
            }
        }

        return $next($request);
    }
}
