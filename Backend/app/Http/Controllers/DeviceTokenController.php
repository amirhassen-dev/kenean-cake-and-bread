<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\CustomerDeviceToken;
use App\Services\WebPushService;
use Illuminate\Http\Request;

class DeviceTokenController extends Controller
{
    /**
     * Expose the server VAPID public key for browser PushManager.subscribe().
     */
    public function vapidPublicKey()
    {
        return response()->json([
            'public_key' => WebPushService::getPublicKey(),
        ]);
    }

    /**
     * Register or update a Web Push subscription OR mobile FCM device token.
     */
    public function store(Request $request)
    {
        $user = $request->user();
        $subscription = $request->input('subscription');
        $endpoint = $request->input('endpoint') ?? ($subscription['endpoint'] ?? null);
        $keys = $request->input('keys') ?? ($subscription['keys'] ?? []);
        $p256dh = $request->input('p256dh') ?? ($keys['p256dh'] ?? null);
        $authToken = $request->input('auth_token') ?? ($keys['auth'] ?? null);

        $rawToken = $request->input('device_token') ?? $request->input('fcm_token');
        $requestedPlatform = strtolower((string) ($request->input('platform') ?? $request->input('device_os') ?? ($endpoint ? 'web' : 'android')));

        if ($endpoint && (!$p256dh || !$authToken)) {
            return response()->json([
                'message' => 'Web push subscription keys (p256dh and auth) are required with endpoint.',
            ], 422);
        }

        if (!$endpoint && !$rawToken) {
            return response()->json([
                'message' => 'Either a Web Push subscription endpoint+keys or mobile device_token/fcm_token is required.',
            ], 422);
        }

        $platform = in_array($requestedPlatform, ['web', 'android', 'ios'], true) ? $requestedPlatform : 'web';
        $deviceTokenKey = $endpoint ? hash('sha256', trim((string) $endpoint)) : substr((string) $rawToken, 0, 512);

        $branchId = $user?->branch_id;
        if (!$branchId && $user && in_array($user->role, ['Main Branch Manager', 'Branch Manager', 'Branch Admin'], true)) {
            $branchId = Branch::where('manager_id', $user->user_id)->value('branch_id');
        }

        $tokenRecord = CustomerDeviceToken::updateOrCreate(
            ['device_token' => $deviceTokenKey],
            [
                'user_id' => $user?->user_id,
                'branch_id' => $branchId,
                'endpoint' => $endpoint ? trim((string) $endpoint) : null,
                'p256dh' => $p256dh ? trim((string) $p256dh) : null,
                'auth_token' => $authToken ? trim((string) $authToken) : null,
                'platform' => $platform,
                'app_version' => $request->input('app_version', '2.0.0-web'),
                'user_agent' => substr((string) ($request->userAgent() ?? ''), 0, 255),
                'last_used_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Device registered successfully for push notifications.',
            'token_id' => $tokenRecord->token_id,
            'platform' => $tokenRecord->platform,
        ], 200);
    }

    /**
     * Unregister a device token or Web Push endpoint.
     */
    public function destroy(Request $request, ?string $token = null)
    {
        $endpoint = $request->input('endpoint');
        $lookup = $endpoint ? hash('sha256', trim((string) $endpoint)) : $token;

        if (!$lookup) {
            return response()->json(['message' => 'Endpoint or token is required.'], 422);
        }

        $deleted = CustomerDeviceToken::where('device_token', $lookup)
            ->orWhere('endpoint', $endpoint ?: $lookup)
            ->delete();

        return response()->json([
            'success' => true,
            'deleted' => $deleted > 0,
            'message' => 'Push subscription unregistered successfully.',
        ], 200);
    }

    /**
     * Check push registration status and send a test Web Push alert for the authenticated user.
     */
    public function status(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['subscribed' => false, 'count' => 0]);
        }

        $count = CustomerDeviceToken::where('user_id', $user->user_id)
            ->where('platform', 'web')
            ->count();

        return response()->json([
            'subscribed' => $count > 0,
            'count' => $count,
        ]);
    }

    public function sendTest(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Authentication required.'], 401);
        }

        $sent = WebPushService::sendToUser($user->user_id, [
            'title' => 'Kenean Cake & Bread Alerts Active',
            'body' => 'You will receive real-time order, custom cake, and delivery notifications here!',
            'url' => $user->role === 'Customer' ? '/account' : '/admin/notifications',
            'tag' => 'kenean-push-test',
        ]);

        return response()->json([
            'success' => $sent > 0,
            'sent_count' => $sent,
            'message' => $sent > 0
                ? "Test push notification delivered to {$sent} browser device(s)."
                : 'No active web push subscriptions reached. Make sure browser notifications are permitted.',
        ]);
    }
}
