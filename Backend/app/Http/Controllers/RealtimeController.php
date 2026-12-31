<?php

namespace App\Http\Controllers;

use App\Models\RealtimeEvent;
use App\Services\SessionTimeoutService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RealtimeController extends Controller
{
    /**
     * Incremental sync of realtime events via lightweight REST.
     */
    public function sync(Request $request)
    {
        if ($request->attributes->get('session_expired_inactivity')) {
            return SessionTimeoutService::expiredResponse();
        }

        $sinceId = (int) $request->query('since_id', 0);
        $user = $request->user() ?? auth('sanctum')->user();

        $query = RealtimeEvent::where('id', '>', $sinceId);

        if ($user) {
            $role = $user->role;
            if ($role === 'Super Admin') {
                // Super Admin has multi-branch visibility
            } elseif (in_array($role, [
                'Main Branch Manager',
                'Branch Manager',
                'Branch Admin',
                'Branch Staff',
                'Branch Seller / Cashier',
                'Branch Seller',
                'Cashier',
                'Servant',
                'Delivery Staff',
            ])) {
                $branchId = $user->branch_id;
                $query->where(function ($q) use ($branchId, $user) {
                    $q->whereNull('branch_id')
                      ->orWhere('branch_id', $branchId)
                      ->orWhere('destination_branch_id', $branchId)
                      ->orWhere('user_id', $user->user_id)
                      ->orWhereNull('user_id');
                });
            } elseif ($role === 'Customer') {
                $query->where(function ($q) use ($user) {
                    $q->where('user_id', $user->user_id)
                      ->orWhereIn('event_type', [
                          'product.created', 'product.updated', 'product.deleted',
                          'category.created', 'category.deleted',
                          'branch.created', 'branch.updated',
                          'inventory.updated', 'settings.updated',
                      ]);
                });
            }
        } else {
            // Unauthenticated guest customer catalog events
            $query->whereIn('event_type', [
                'product.created', 'product.updated', 'product.deleted',
                'category.created', 'category.deleted',
                'branch.created', 'branch.updated',
                'inventory.updated', 'settings.updated',
            ]);
        }

        $events = $query->orderBy('id', 'asc')->take(100)->get();
        $latestId = $events->isNotEmpty() 
            ? (int) $events->last()->id 
            : ($sinceId > 0 ? $sinceId : (int) (RealtimeEvent::max('id') ?? 0));

        return response()->json([
            'success' => true,
            'latest_id' => $latestId,
            'events' => $events,
        ]);
    }

    /**
     * SSE Server-Sent Events stream with graceful timeout for fast non-blocking operation.
     */
    public function stream(Request $request)
    {
        $sinceId = (int) $request->query('since_id', 0);
        $token = $request->query('token');

        // Allow token authentication via query parameter for SSE EventSource
        if ($token && !auth('sanctum')->check() && !$request->user()) {
            $resolved = SessionTimeoutService::resolveAndEnforceToken($request, $token);
            if ($resolved['expired']) {
                return SessionTimeoutService::expiredResponse();
            }
            if ($resolved['user']) {
                auth('sanctum')->setUser($resolved['user']);
            }
        }

        $user = $request->user() ?? auth('sanctum')->user();

        $response = new StreamedResponse(function () use ($sinceId, $user) {
            // Set stream headers
            if (ob_get_level() > 0) {
                ob_end_clean();
            }

            $currentSince = $sinceId;
            $maxId = (int) (RealtimeEvent::max('id') ?? 0);

            // Emit connected acknowledgment
            echo "event: connected\n";
            echo 'data: ' . json_encode(['cursor' => max($currentSince, $maxId), 'status' => 'connected']) . "\n\n";
            flush();

            // Fetch any events that occurred since sinceId
            $query = RealtimeEvent::where('id', '>', $currentSince);

            if ($user && $user->role !== 'Super Admin') {
                $branchId = $user->branch_id;
                $query->where(function ($q) use ($branchId, $user) {
                    $q->whereNull('branch_id')
                      ->orWhere('branch_id', $branchId)
                      ->orWhere('destination_branch_id', $branchId)
                      ->orWhere('user_id', $user->user_id)
                      ->orWhereNull('user_id');
                });
            }

            $events = $query->orderBy('id', 'asc')->take(50)->get();
            foreach ($events as $ev) {
                echo "data: " . json_encode($ev) . "\n\n";
                flush();
            }

            // Signal stream cycle completion so client can cleanly reconnect or poll
            echo "event: close\n";
            echo "data: {}\n\n";
            flush();
        });

        $response->headers->set('Content-Type', 'text/event-stream');
        $response->headers->set('Cache-Control', 'no-cache, no-transform');
        $response->headers->set('Connection', 'keep-alive');
        $response->headers->set('X-Accel-Buffering', 'no');

        return $response;
    }
}
