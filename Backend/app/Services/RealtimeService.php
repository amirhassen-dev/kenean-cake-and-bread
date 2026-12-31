<?php

namespace App\Services;

use App\Models\RealtimeEvent;
use Illuminate\Support\Facades\Log;

class RealtimeService
{
    /**
     * Record a system real-time change event.
     *
     * @param string $eventType e.g. 'order.created', 'transfer.approved', 'staff.created'
     * @param string $entityType e.g. 'Order', 'StockTransfer', 'User'
     * @param mixed $entityId ID or Reference number of the entity
     * @param int|null $branchId Primary branch associated with the event
     * @param int|null $destBranchId Destination branch (for transfers/dispatches)
     * @param int|null $userId Target user ID (or null for role/branch broadcast)
     * @param string|null $role Target role (or null for all authorized roles)
     * @param string $action Action description ('created', 'updated', 'approved', etc.)
     * @param array $payload Lightweight metadata for frontend diffing
     * @return RealtimeEvent|null
     */
    public static function record(
        string $eventType,
        string $entityType,
        $entityId = null,
        ?int $branchId = null,
        ?int $destBranchId = null,
        ?int $userId = null,
        ?string $role = null,
        string $action = 'updated',
        array $payload = []
    ): ?RealtimeEvent {
        try {
            // Clean payload of sensitive fields
            unset($payload['password'], $payload['token'], $payload['remember_token']);

            $event = RealtimeEvent::create([
                'event_type' => $eventType,
                'entity_type' => $entityType,
                'entity_id' => $entityId !== null ? (string) $entityId : null,
                'branch_id' => $branchId,
                'destination_branch_id' => $destBranchId,
                'user_id' => $userId,
                'role' => $role,
                'action' => $action,
                'payload' => $payload,
                'created_at' => now(),
            ]);

            // Light probabilistic pruning (1 in 50 calls) to keep table lean without cron
            if (mt_rand(1, 50) === 1) {
                self::pruneOldEvents();
            }

            return $event;
        } catch (\Throwable $e) {
            Log::warning("Failed to record realtime event [{$eventType}]: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Prune events older than 48 hours.
     */
    public static function pruneOldEvents(): void
    {
        try {
            RealtimeEvent::where('created_at', '<', now()->subHours(48))->delete();
        } catch (\Throwable $e) {
            // Fail silently
        }
    }
}
