<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\SessionTimeoutService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleAuthorizationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$allowedRoles): Response
    {
        if ($request->attributes->get('session_expired_inactivity')) {
            return SessionTimeoutService::expiredResponse();
        }

        // 1. Resolve user via Sanctum bearer token or auth guard
        $user = $request->user();

        if (!$user) {
            $resolved = SessionTimeoutService::resolveAndEnforceToken($request);
            if ($resolved['expired']) {
                return SessionTimeoutService::expiredResponse();
            }
            if ($resolved['user']) {
                $user = $resolved['user'];
                $request->setUserResolver(fn () => $user);
            }
        }

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Check if user account is deactivated or suspended
        if ($user->status && in_array(strtolower($user->status), ['inactive', 'suspended', 'deactivated'])) {
            return response()->json([
                'message' => 'Access denied: Your account is currently ' . strtolower($user->status) . '. Please contact the Super Admin.'
            ], 403);
        }

        // Check if customer is attempting to access admin endpoints
        if ($user->role === 'Customer' && $request->is('api/admin*')) {
            return response()->json([
                'message' => 'Access denied: Customers are not permitted to access bakery administration.'
            ], 403);
        }

        // Check specific allowed roles if specified on route
        if (!empty($allowedRoles)) {
            // Flatten comma-separated roles if passed as a single string
            $expandedRoles = [];
            foreach ($allowedRoles as $r) {
                foreach (explode(',', $r) as $subR) {
                    $expandedRoles[] = trim($subR);
                }
            }

            $isAuthorized = in_array($user->role, $expandedRoles);

            if (!$isAuthorized) {
                // Main Branch Manager equivalence (Branch Manager assigned to Main branch)
                if (in_array('Main Branch Manager', $expandedRoles) && in_array($user->role, ['Branch Manager', 'Branch Admin'])) {
                    $branch = $user->branch ?? \App\Models\Branch::where('manager_id', $user->user_id)->first();
                    if ($branch && $branch->branch_type === 'Main') {
                        $isAuthorized = true;
                    }
                }
                // Branch Manager / Branch Admin equivalence
                if (!$isAuthorized && in_array('Branch Admin', $expandedRoles) && $user->role === 'Branch Manager') {
                    $isAuthorized = true;
                }
                elseif (!$isAuthorized && in_array('Branch Manager', $expandedRoles) && $user->role === 'Branch Admin') {
                    $isAuthorized = true;
                }
                // Branch Staff includes specialized branch staff roles
                elseif (!$isAuthorized && in_array('Branch Staff', $expandedRoles) && in_array($user->role, [
                    'Branch Staff',
                    'Branch Seller',
                    'Branch Seller / Cashier',
                    'Cashier',
                    'Servant',
                    'Delivery Staff',
                ])) {
                    $isAuthorized = true;
                }
            }

            if (!$isAuthorized) {
                return response()->json([
                    'message' => "Access denied: This action requires one of the following roles: " . implode(', ', $allowedRoles) . ". Your role is: {$user->role}."
                ], 403);
            }
        }

        return $next($request);
    }
}
